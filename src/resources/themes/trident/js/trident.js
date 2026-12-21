/**
 * Trident Theme - Bootstrap 5.3 compatible Vanilla JavaScript Components (Modal, Dropdown, Toast, Tab, Collapse)
 *
 * Implements full modal and dropdown functionality compatible with Bootstrap 5.3 markup & data attributes:
 * - data-bs-toggle="modal" / data-bs-toggle="dropdown" / data-bs-toggle="tab|pill" / data-bs-toggle="collapse"
 * - data-bs-parent="#accordion" (collapse)
 * - data-bs-target="#id" / href="#id"
 * - data-bs-dismiss="modal"
 * - data-bs-backdrop="true|false|static"
 * - data-bs-keyboard="true|false"
 * - data-bs-focus="true|false"
 * - data-bs-auto-close="true|false|inside|outside"
 * - data-bs-dismiss="toast"
 * - data-bs-animation="true|false" / data-bs-autohide="true|false" / data-bs-delay="5000" (toast; autohide defaults to false)
 *
 * Events:
 * - show.bs.modal / shown.bs.modal / hide.bs.modal / hidden.bs.modal / hidePrevented.bs.modal
 * - show.bs.dropdown / shown.bs.dropdown / hide.bs.dropdown / hidden.bs.dropdown
 * - show.bs.toast / shown.bs.toast / hide.bs.toast / hidden.bs.toast
 * - show.bs.tab / shown.bs.tab / hide.bs.tab / hidden.bs.tab
 * - show.bs.collapse / shown.bs.collapse / hide.bs.collapse / hidden.bs.collapse
 */

(() => {
    'use strict';

    const NAME = 'modal';
    const DATA_KEY = 'bs.modal';
    const EVENT_KEY = `.${DATA_KEY}`;

    const EVENT_SHOW = `show${EVENT_KEY}`;
    const EVENT_SHOWN = `shown${EVENT_KEY}`;
    const EVENT_HIDE = `hide${EVENT_KEY}`;
    const EVENT_HIDDEN = `hidden${EVENT_KEY}`;
    const EVENT_HIDE_PREVENTED = `hidePrevented${EVENT_KEY}`;

    const CLASS_NAME_FADE = 'fade';
    const CLASS_NAME_SHOW = 'show';
    const CLASS_NAME_STATIC = 'modal-static';
    const CLASS_NAME_OPEN = 'modal-open';
    const CLASS_NAME_BACKDROP = 'modal-backdrop';

    const SELECTOR_DIALOG = '.modal-dialog';
    const SELECTOR_DATA_TOGGLE = '[data-bs-toggle="modal"]';
    const SELECTOR_DATA_DISMISS = '[data-bs-dismiss="modal"]';

    const Default = {
        backdrop: true,
        keyboard: true,
        focus: true
    };

    const modalInstances = new Map();

    const parseConfigValue = (value) => {
        if (value === 'true' || value === true) return true;
        if (value === 'false' || value === false) return false;
        if (value === 'static') return 'static';
        return value;
    };

    const getSelectorFromElement = (element) => {
        let selector = element.getAttribute('data-bs-target');
        if (!selector || selector === '#') {
            let hrefAttr = element.getAttribute('href');
            if (!hrefAttr || (!hrefAttr.includes('#') && !hrefAttr.startsWith('.'))) {
                return null;
            }
            if (hrefAttr.includes('#') && !hrefAttr.startsWith('#')) {
                hrefAttr = `#${hrefAttr.split('#')[1]}`;
            }
            selector = hrefAttr && hrefAttr !== '#' ? hrefAttr.trim() : null;
        }
        return selector;
    };

    const getElementFromSelector = (element) => {
        const selector = getSelectorFromElement(element);
        return selector ? document.querySelector(selector) : null;
    };

    const getTransitionDuration = (element) => {
        if (!element) return 0;
        const style = window.getComputedStyle(element);
        const duration = Number.parseFloat(style.transitionDuration) || 0;
        const delay = Number.parseFloat(style.transitionDelay) || 0;
        return (duration + delay) * 1000;
    };

    const executeAfterTransition = (element, callback) => {
        if (!element || !element.classList.contains(CLASS_NAME_FADE)) {
            callback();
            return;
        }

        const dialog = element.querySelector(SELECTOR_DIALOG) || element;
        const duration = Math.max(getTransitionDuration(dialog), getTransitionDuration(element)) + 50;
        let called = false;

        const onTransitionEnd = (event) => {
            if (event.target !== dialog && event.target !== element) return;
            if (called) return;
            called = true;
            element.removeEventListener('transitionend', onTransitionEnd);
            callback();
        };

        element.addEventListener('transitionend', onTransitionEnd);
        setTimeout(() => {
            if (!called) {
                called = true;
                element.removeEventListener('transitionend', onTransitionEnd);
                callback();
            }
        }, Math.max(duration, 350));
    };

    const dispatchEvent = (element, eventType, detail = {}) => {
        const event = new CustomEvent(eventType, {
            bubbles: true,
            cancelable: true,
            detail
        });
        // Bootstrap compatibility: attach relatedTarget directly to the event object
        if (detail.relatedTarget) {
            Object.defineProperty(event, 'relatedTarget', {
                value: detail.relatedTarget,
                enumerable: true
            });
        }
        element.dispatchEvent(event);
        return event;
    };

    class Modal {
        constructor(element, config = {}) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            if (!targetElement) {
                throw new TypeError(`Modal target element not found: ${element}`);
            }

            this._element = targetElement;
            this._config = this._getConfig(config);
            this._isShown = false;
            this._isTransitioning = false;
            this._backdropElement = null;
            this._relatedTarget = null;
            this._ignoreBackdropClick = false;

            this._onKeyDown = this._handleKeyDown.bind(this);
            this._onMouseDown = this._handleMouseDown.bind(this);
            this._onClick = this._handleClick.bind(this);

            modalInstances.set(this._element, this);
        }

        static getInstance(element) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            return modalInstances.get(targetElement) || null;
        }

        static getOrCreateInstance(element, config = {}) {
            return this.getInstance(element) || new this(element, config);
        }

        get isShown() {
            return this._isShown;
        }

        _getConfig(config) {
            const dataset = this._element.dataset;
            const dataConfig = {};

            if ('bsBackdrop' in dataset) dataConfig.backdrop = parseConfigValue(dataset.bsBackdrop);
            if ('bsKeyboard' in dataset) dataConfig.keyboard = parseConfigValue(dataset.bsKeyboard);
            if ('bsFocus' in dataset) dataConfig.focus = parseConfigValue(dataset.bsFocus);

            return {
                ...Default,
                ...dataConfig,
                ...config
            };
        }

        toggle(relatedTarget) {
            return this._isShown ? this.hide() : this.show(relatedTarget);
        }

        show(relatedTarget) {
            if (this._isShown || this._isTransitioning) {
                return;
            }

            const showEvent = dispatchEvent(this._element, EVENT_SHOW, { relatedTarget });
            if (showEvent.defaultPrevented) {
                return;
            }

            this._isShown = true;
            this._isTransitioning = true;
            this._relatedTarget = relatedTarget || null;

            document.body.classList.add(CLASS_NAME_OPEN);

            this._showBackdrop(() => {
                this._showElement();
            });
        }

        hide() {
            if (!this._isShown || this._isTransitioning) {
                return;
            }

            const hideEvent = dispatchEvent(this._element, EVENT_HIDE, { relatedTarget: this._relatedTarget });
            if (hideEvent.defaultPrevented) {
                return;
            }

            this._isShown = false;
            this._isTransitioning = true;

            this._removeEventListeners();

            this._element.classList.remove(CLASS_NAME_SHOW);

            executeAfterTransition(this._element, () => {
                this._hideElement();
            });
        }

        dispose() {
            if (this._isShown) {
                this.hide();
            }
            this._removeEventListeners();
            modalInstances.delete(this._element);
            this._element = null;
            this._config = null;
            this._backdropElement = null;
        }

        handleUpdate() {
            // Placeholder for dynamic repositioning/scrollbar adjustment
        }

        _showElement() {
            this._element.style.display = 'block';
            this._element.removeAttribute('aria-hidden');
            this._element.setAttribute('aria-modal', 'true');
            this._element.setAttribute('role', 'dialog');

            // Force reflow
            void this._element.offsetHeight;

            this._element.classList.add(CLASS_NAME_SHOW);

            this._addEventListeners();

            executeAfterTransition(this._element, () => {
                this._isTransitioning = false;

                if (this._config.focus) {
                    this._enforceFocus();
                }

                dispatchEvent(this._element, EVENT_SHOWN, { relatedTarget: this._relatedTarget });
            });
        }

        _hideElement() {
            this._element.style.display = 'none';
            this._element.setAttribute('aria-hidden', 'true');
            this._element.removeAttribute('aria-modal');
            this._element.removeAttribute('role');

            this._hideBackdrop(() => {
                if (document.querySelectorAll(`.modal.${CLASS_NAME_SHOW}`).length === 0) {
                    document.body.classList.remove(CLASS_NAME_OPEN);
                }

                this._isTransitioning = false;

                if (this._relatedTarget && typeof this._relatedTarget.focus === 'function') {
                    this._relatedTarget.focus();
                }

                dispatchEvent(this._element, EVENT_HIDDEN, { relatedTarget: this._relatedTarget });
            });
        }

        _showBackdrop(callback) {
            if (!this._config.backdrop) {
                callback();
                return;
            }

            this._backdropElement = document.createElement('div');
            this._backdropElement.className = CLASS_NAME_BACKDROP;

            if (this._element.classList.contains(CLASS_NAME_FADE)) {
                this._backdropElement.classList.add(CLASS_NAME_FADE);
            }

            document.body.appendChild(this._backdropElement);

            // Force reflow
            void this._backdropElement.offsetHeight;

            this._backdropElement.classList.add(CLASS_NAME_SHOW);

            if (this._element.classList.contains(CLASS_NAME_FADE)) {
                const duration = getTransitionDuration(this._backdropElement) + 50;
                setTimeout(callback, Math.max(duration, 150));
            } else {
                callback();
            }
        }

        _hideBackdrop(callback) {
            if (!this._backdropElement) {
                callback();
                return;
            }

            this._backdropElement.classList.remove(CLASS_NAME_SHOW);

            const removeBackdrop = () => {
                if (this._backdropElement && this._backdropElement.parentNode) {
                    this._backdropElement.parentNode.removeChild(this._backdropElement);
                }
                this._backdropElement = null;
                callback();
            };

            if (this._backdropElement.classList.contains(CLASS_NAME_FADE)) {
                const duration = getTransitionDuration(this._backdropElement) + 50;
                setTimeout(removeBackdrop, Math.max(duration, 150));
            } else {
                removeBackdrop();
            }
        }

        _triggerBackdropTransition() {
            const hidePreventedEvent = dispatchEvent(this._element, EVENT_HIDE_PREVENTED);
            if (hidePreventedEvent.defaultPrevented) {
                return;
            }

            this._element.classList.add(CLASS_NAME_STATIC);

            const dialog = this._element.querySelector(SELECTOR_DIALOG) || this._element;
            const duration = getTransitionDuration(dialog) + 50;

            setTimeout(() => {
                this._element.classList.remove(CLASS_NAME_STATIC);
            }, Math.max(duration, 300));
        }

        _addEventListeners() {
            document.addEventListener('keydown', this._onKeyDown);
            this._element.addEventListener('mousedown', this._onMouseDown);
            this._element.addEventListener('click', this._onClick);
        }

        _removeEventListeners() {
            document.removeEventListener('keydown', this._onKeyDown);
            if (this._element) {
                this._element.removeEventListener('mousedown', this._onMouseDown);
                this._element.removeEventListener('click', this._onClick);
            }
        }

        _handleKeyDown(event) {
            if (event.key === 'Escape' || event.keyCode === 27) {
                if (this._config.keyboard) {
                    event.preventDefault();
                    this.hide();
                } else if (this._config.backdrop === 'static') {
                    event.preventDefault();
                    this._triggerBackdropTransition();
                }
            }
        }

        _handleMouseDown(event) {
            // Track if mousedown happened inside the modal dialog
            const dialog = this._element.querySelector(SELECTOR_DIALOG);
            if (dialog && dialog.contains(event.target)) {
                this._ignoreBackdropClick = true;
            } else {
                this._ignoreBackdropClick = false;
            }
        }

        _handleClick(event) {
            if (this._ignoreBackdropClick) {
                this._ignoreBackdropClick = false;
                return;
            }

            // If clicked directly on the modal container (backdrop area)
            if (event.target === this._element) {
                if (this._config.backdrop === 'static') {
                    this._triggerBackdropTransition();
                } else if (this._config.backdrop) {
                    this.hide();
                }
            }
        }

        _enforceFocus() {
            const autoFocusElement = this._element.querySelector('[autofocus]');
            if (autoFocusElement) {
                autoFocusElement.focus();
            } else {
                this._element.focus();
            }
        }
    }

    // ==========================================
    // Bootstrap 5.3 Dropdown Implementation
    // ==========================================

    const DROPDOWN_NAME = 'dropdown';
    const DROPDOWN_DATA_KEY = 'bs.dropdown';
    const DROPDOWN_EVENT_KEY = `.${DROPDOWN_DATA_KEY}`;

    const EVENT_DROPDOWN_SHOW = `show${DROPDOWN_EVENT_KEY}`;
    const EVENT_DROPDOWN_SHOWN = `shown${DROPDOWN_EVENT_KEY}`;
    const EVENT_DROPDOWN_HIDE = `hide${DROPDOWN_EVENT_KEY}`;
    const EVENT_DROPDOWN_HIDDEN = `hidden${DROPDOWN_EVENT_KEY}`;

    const SELECTOR_DROPDOWN_TOGGLE = '[data-bs-toggle="dropdown"]';
    const SELECTOR_DROPDOWN_MENU = '.dropdown-menu';
    const SELECTOR_DROPDOWN_ITEM = '.dropdown-item:not(.disabled):not(:disabled):not([hidden])';

    const DropdownDefault = {
        autoClose: true,
        boundary: 'clippingParents',
        display: 'dynamic',
        offset: [0, 2],
        popperConfig: null,
        reference: 'toggle'
    };

    const dropdownInstances = new Map();

    class Dropdown {
        constructor(element, config = {}) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            if (!targetElement) {
                throw new TypeError(`Dropdown target element not found: ${element}`);
            }

            this._element = targetElement;
            this._config = this._getConfig(config);
            this._isShown = this._element.classList.contains(CLASS_NAME_SHOW);

            dropdownInstances.set(this._element, this);
        }

        static getInstance(element) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            return dropdownInstances.get(targetElement) || null;
        }

        static getOrCreateInstance(element, config = {}) {
            return this.getInstance(element) || new this(element, config);
        }

        static clearMenus(event) {
            for (const instance of dropdownInstances.values()) {
                if (!instance.isShown) {
                    continue;
                }

                if (event) {
                    const toggle = instance._element;
                    const menu = instance._getMenuElement();

                    // If clicked on the toggle button itself, skip as toggle click handler manages it
                    if (toggle && (toggle === event.target || toggle.contains(event.target))) {
                        continue;
                    }

                    const isClickInsideMenu = menu && (menu === event.target || menu.contains(event.target));
                    const isClickInsideForm = isClickInsideMenu && (event.target.closest('form') && !event.target.classList.contains('dropdown-item'));

                    const autoClose = instance._config.autoClose;

                    if (autoClose === false) {
                        continue;
                    }

                    if (autoClose === 'inside') {
                        if (!isClickInsideMenu || isClickInsideForm) {
                            continue;
                        }
                    } else if (autoClose === 'outside') {
                        if (isClickInsideMenu) {
                            continue;
                        }
                    } else { // autoClose === true / 'default'
                        if (isClickInsideForm) {
                            continue;
                        }
                    }
                }

                instance.hide();
            }
        }

        get isShown() {
            return this._isShown;
        }

        _getConfig(config) {
            const dataset = this._element.dataset || {};
            const dataConfig = {};

            const autoClose = this._element.getAttribute('data-bs-auto-close') ?? dataset.bsAutoClose;
            if (autoClose !== undefined && autoClose !== null) {
                if (autoClose === 'true' || autoClose === true) dataConfig.autoClose = true;
                else if (autoClose === 'false' || autoClose === false) dataConfig.autoClose = false;
                else if (autoClose === 'inside') dataConfig.autoClose = 'inside';
                else if (autoClose === 'outside') dataConfig.autoClose = 'outside';
                else if (autoClose === 'default') dataConfig.autoClose = true;
                else dataConfig.autoClose = autoClose;
            }

            const display = this._element.getAttribute('data-bs-display') ?? dataset.bsDisplay;
            if (display) dataConfig.display = display;

            const offset = this._element.getAttribute('data-bs-offset') ?? dataset.bsOffset;
            if (offset) dataConfig.offset = offset;

            const reference = this._element.getAttribute('data-bs-reference') ?? dataset.bsReference;
            if (reference) dataConfig.reference = reference;

            return {
                ...DropdownDefault,
                ...dataConfig,
                ...config
            };
        }

        _getParentFromElement() {
            return getElementFromSelector(this._element) || this._element.closest('.dropdown, .dropup, .dropend, .dropstart, .dropdown-center, .dropup-center, .btn-group, .input-group') || this._element.parentNode;
        }

        _getMenuElement() {
            // Check data-bs-target or href
            const target = getElementFromSelector(this._element);
            if (target) {
                if (target.classList.contains('dropdown-menu')) {
                    return target;
                }
                const menu = target.querySelector(SELECTOR_DROPDOWN_MENU);
                if (menu) return menu;
            }

            // Check next siblings
            let sibling = this._element.nextElementSibling;
            while (sibling) {
                if (sibling.classList.contains('dropdown-menu')) {
                    return sibling;
                }
                sibling = sibling.nextElementSibling;
            }

            // Check parent
            const parent = this._getParentFromElement();
            if (parent) {
                return parent.querySelector(SELECTOR_DROPDOWN_MENU);
            }

            return null;
        }

        show() {
            if (this._element.disabled || this._element.classList.contains('disabled') || this._element.getAttribute('aria-disabled') === 'true' || this._isShown) {
                return;
            }

            const menu = this._getMenuElement();
            if (!menu) {
                return;
            }

            const showEvent = dispatchEvent(this._element, EVENT_DROPDOWN_SHOW, { relatedTarget: this._element });
            if (showEvent.defaultPrevented) {
                return;
            }

            // Close other open dropdowns
            Dropdown.clearMenus();

            menu.setAttribute('data-bs-popper', 'static');
            menu.classList.add(CLASS_NAME_SHOW);
            this._element.classList.add(CLASS_NAME_SHOW);
            this._element.setAttribute('aria-expanded', 'true');

            this._isShown = true;

            dispatchEvent(this._element, EVENT_DROPDOWN_SHOWN, { relatedTarget: this._element });
        }

        hide() {
            if (this._element.disabled || this._element.classList.contains('disabled') || this._element.getAttribute('aria-disabled') === 'true' || !this._isShown) {
                return;
            }

            const menu = this._getMenuElement();

            const hideEvent = dispatchEvent(this._element, EVENT_DROPDOWN_HIDE, { relatedTarget: this._element });
            if (hideEvent.defaultPrevented) {
                return;
            }

            if (menu) {
                menu.classList.remove(CLASS_NAME_SHOW);
                menu.removeAttribute('data-bs-popper');
            }

            this._element.classList.remove(CLASS_NAME_SHOW);
            this._element.setAttribute('aria-expanded', 'false');

            this._isShown = false;

            dispatchEvent(this._element, EVENT_DROPDOWN_HIDDEN, { relatedTarget: this._element });
        }

        toggle() {
            if (this._element.disabled || this._element.classList.contains('disabled') || this._element.getAttribute('aria-disabled') === 'true') {
                return;
            }

            return this._isShown ? this.hide() : this.show();
        }

        update() {
            // Placeholder for positioning recalculation
        }

        dispose() {
            if (this._isShown) {
                this.hide();
            }
            dropdownInstances.delete(this._element);
            this._element = null;
            this._config = null;
        }
    }

    // If the genuine Bootstrap JS is also loaded on the page (eg. bundled by the host app),
    // it binds its own data-api handlers to [data-bs-toggle="dropdown"]. Handling the same
    // events here too would toggle the menu twice per click (Trident opens it, Bootstrap
    // closes it right away), so in that case the dropdown data-api is left to Bootstrap.
    const isDropdownDataApiHandledByBootstrap = () => {
        const BootstrapDropdown = typeof window !== 'undefined' ? window.bootstrap?.Dropdown : undefined;

        return typeof BootstrapDropdown === 'function'
            && BootstrapDropdown !== Dropdown
            && typeof BootstrapDropdown.VERSION === 'string';
    };

    // Global Event Delegation for Bootstrap 5.3 modal & dropdown data attributes
    document.addEventListener('click', (event) => {
        if (!isDropdownDataApiHandledByBootstrap()) {
            // Toggle dropdown button clicked
            const dropdownToggleBtn = event.target.closest(SELECTOR_DROPDOWN_TOGGLE);
            if (dropdownToggleBtn) {
                if (dropdownToggleBtn.tagName === 'A' || dropdownToggleBtn.tagName === 'BUTTON') {
                    event.preventDefault();
                }

                if (!dropdownToggleBtn.disabled && !dropdownToggleBtn.classList.contains('disabled') && dropdownToggleBtn.getAttribute('aria-disabled') !== 'true') {
                    const dropdown = Dropdown.getOrCreateInstance(dropdownToggleBtn);
                    dropdown.toggle();
                }
            }

            // Close dropdowns according to autoClose rules
            Dropdown.clearMenus(event);
        }

        // Toggle modal button clicked
        const toggleBtn = event.target.closest(SELECTOR_DATA_TOGGLE);
        if (toggleBtn) {
            if (['A', 'AREA'].includes(toggleBtn.tagName)) {
                event.preventDefault();
            }

            const targetModal = getElementFromSelector(toggleBtn);
            if (!targetModal) return;

            const modal = Modal.getOrCreateInstance(targetModal);
            modal.toggle(toggleBtn);
            return;
        }

        // Dismiss modal button clicked
        const dismissBtn = event.target.closest(SELECTOR_DATA_DISMISS);
        if (dismissBtn) {
            if (['A', 'AREA'].includes(dismissBtn.tagName)) {
                event.preventDefault();
            }

            const targetModal = dismissBtn.closest('.modal') || getElementFromSelector(dismissBtn);
            if (!targetModal) return;

            const modal = Modal.getOrCreateInstance(targetModal);
            modal.hide();
        }
    });

    // Keyboard navigation for dropdowns
    document.addEventListener('keydown', (event) => {
        if (isDropdownDataApiHandledByBootstrap()) {
            return;
        }

        // Escape closes open dropdowns
        if (event.key === 'Escape' || event.keyCode === 27) {
            let closedAny = false;
            for (const instance of dropdownInstances.values()) {
                if (instance.isShown) {
                    instance.hide();
                    if (instance._element && typeof instance._element.focus === 'function') {
                        instance._element.focus();
                    }
                    closedAny = true;
                }
            }
            if (closedAny) {
                event.preventDefault();
            }
            return;
        }

        // Arrow navigation, Home, End
        const isArrowUp = event.key === 'ArrowUp' || event.keyCode === 38 || event.key === 'Up';
        const isArrowDown = event.key === 'ArrowDown' || event.keyCode === 40 || event.key === 'Down';
        const isHome = event.key === 'Home' || event.keyCode === 36;
        const isEnd = event.key === 'End' || event.keyCode === 35;

        if (isArrowUp || isArrowDown || isHome || isEnd) {
            // Home & End move the caret in text fields (eg. the search field of a filter popover)
            if ((isHome || isEnd) && event.target.matches?.('input, textarea')) return;

            const toggleBtn = event.target.closest(SELECTOR_DROPDOWN_TOGGLE);
            const menu = event.target.closest(SELECTOR_DROPDOWN_MENU);

            if (!toggleBtn && !menu) return;

            let instance = null;
            if (toggleBtn) {
                instance = Dropdown.getOrCreateInstance(toggleBtn);
            } else if (menu) {
                for (const inst of dropdownInstances.values()) {
                    if (inst._getMenuElement() === menu) {
                        instance = inst;
                        break;
                    }
                }
            }

            if (!instance) return;

            const menuEl = instance._getMenuElement();
            if (!menuEl) return;

            if (!instance.isShown) {
                if (isArrowDown || isArrowUp) {
                    event.preventDefault();
                    instance.show();
                    const items = Array.from(menuEl.querySelectorAll(SELECTOR_DROPDOWN_ITEM));
                    if (items.length > 0) {
                        const targetItem = isArrowUp ? items[items.length - 1] : items[0];
                        targetItem.focus();
                    }
                }
                return;
            }

            const items = Array.from(menuEl.querySelectorAll(SELECTOR_DROPDOWN_ITEM));
            if (items.length === 0) return;

            event.preventDefault();

            if (isHome) {
                items[0].focus();
                return;
            }
            if (isEnd) {
                items[items.length - 1].focus();
                return;
            }

            const activeIndex = items.indexOf(document.activeElement);
            if (activeIndex === -1) {
                if (isArrowUp) {
                    items[items.length - 1].focus();
                } else {
                    items[0].focus();
                }
            } else {
                let nextIndex;
                if (isArrowUp) {
                    nextIndex = activeIndex > 0 ? activeIndex - 1 : items.length - 1;
                } else {
                    nextIndex = activeIndex < items.length - 1 ? activeIndex + 1 : 0;
                }
                items[nextIndex].focus();
            }
        }
    });

    // ------------------------------------------------------------------------
    // Toast
    // ------------------------------------------------------------------------

    const TOAST_EVENT_KEY = '.bs.toast';
    const TOAST_EVENT_SHOW = `show${TOAST_EVENT_KEY}`;
    const TOAST_EVENT_SHOWN = `shown${TOAST_EVENT_KEY}`;
    const TOAST_EVENT_HIDE = `hide${TOAST_EVENT_KEY}`;
    const TOAST_EVENT_HIDDEN = `hidden${TOAST_EVENT_KEY}`;

    const TOAST_CLASS_NAME_HIDE = 'hide'; // Deprecated in Bootstrap, kept for compatibility
    const TOAST_CLASS_NAME_SHOWING = 'showing';
    const TOAST_SELECTOR_DATA_DISMISS = '[data-bs-dismiss="toast"]';

    const ToastDefault = {
        animation: true,
        autohide: false, // Differs from Bootstrap: toasts remain visible unless autohide is requested
        delay: 5000
    };

    const toastInstances = new Map();

    class Toast {
        constructor(element, config = {}) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            if (!targetElement) {
                throw new TypeError(`Toast target element not found: ${element}`);
            }

            this._element = targetElement;
            this._config = this._getConfig(config);
            this._timeout = null;
            this._hasMouseInteraction = false;
            this._hasKeyboardInteraction = false;

            this._onInteraction = this._handleInteraction.bind(this);
            this._element.addEventListener('mouseover', this._onInteraction);
            this._element.addEventListener('mouseout', this._onInteraction);
            this._element.addEventListener('focusin', this._onInteraction);
            this._element.addEventListener('focusout', this._onInteraction);

            toastInstances.set(this._element, this);
        }

        static get Default() {
            return ToastDefault;
        }

        static getInstance(element) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            return toastInstances.get(targetElement) || null;
        }

        static getOrCreateInstance(element, config = {}) {
            return this.getInstance(element) || new this(element, typeof config === 'object' ? config : {});
        }

        _getConfig(config) {
            const dataset = this._element.dataset;
            const dataConfig = {};

            if ('bsAnimation' in dataset) dataConfig.animation = parseConfigValue(dataset.bsAnimation);
            if ('bsAutohide' in dataset) dataConfig.autohide = parseConfigValue(dataset.bsAutohide);
            if ('bsDelay' in dataset) dataConfig.delay = Number.parseInt(dataset.bsDelay, 10);

            const result = {...ToastDefault, ...dataConfig, ...config};
            result.delay = Number.isFinite(Number(result.delay)) ? Number(result.delay) : ToastDefault.delay;

            return result;
        }

        show() {
            const showEvent = dispatchEvent(this._element, TOAST_EVENT_SHOW);
            if (showEvent.defaultPrevented) {
                return;
            }

            this._clearTimeout();

            if (this._config.animation) {
                this._element.classList.add(CLASS_NAME_FADE);
            }

            this._element.classList.remove(TOAST_CLASS_NAME_HIDE);
            void this._element.offsetHeight; // Force reflow
            this._element.classList.add(CLASS_NAME_SHOW, TOAST_CLASS_NAME_SHOWING);

            // Let the browser paint the initial (opacity: 0) state before transitioning
            requestAnimationFrame(() => {
                if (!this._element) return;
                void this._element.offsetHeight; // Make sure the opacity: 0 state is computed
                this._element.classList.remove(TOAST_CLASS_NAME_SHOWING);
                executeAfterTransition(this._element, () => {
                    if (!this._element) return;
                    dispatchEvent(this._element, TOAST_EVENT_SHOWN);
                    this._maybeScheduleHide();
                });
            });
        }

        hide() {
            if (!this.isShown()) {
                return;
            }

            const hideEvent = dispatchEvent(this._element, TOAST_EVENT_HIDE);
            if (hideEvent.defaultPrevented) {
                return;
            }

            this._clearTimeout();
            this._element.classList.add(TOAST_CLASS_NAME_SHOWING);

            executeAfterTransition(this._element, () => {
                if (!this._element) return;
                this._element.classList.add(TOAST_CLASS_NAME_HIDE);
                this._element.classList.remove(TOAST_CLASS_NAME_SHOWING, CLASS_NAME_SHOW);
                dispatchEvent(this._element, TOAST_EVENT_HIDDEN);
            });
        }

        isShown() {
            return this._element.classList.contains(CLASS_NAME_SHOW);
        }

        dispose() {
            this._clearTimeout();
            if (this.isShown()) {
                this._element.classList.remove(CLASS_NAME_SHOW);
            }
            this._element.removeEventListener('mouseover', this._onInteraction);
            this._element.removeEventListener('mouseout', this._onInteraction);
            this._element.removeEventListener('focusin', this._onInteraction);
            this._element.removeEventListener('focusout', this._onInteraction);
            toastInstances.delete(this._element);
            this._element = null;
            this._config = null;
        }

        _maybeScheduleHide() {
            if (!this._config.autohide) {
                return;
            }

            if (this._hasMouseInteraction || this._hasKeyboardInteraction) {
                return;
            }

            this._timeout = setTimeout(() => {
                this.hide();
            }, this._config.delay);
        }

        // Pause the autohide timer while the user hovers or focuses the toast (same as Bootstrap)
        _handleInteraction(event) {
            const isInteracting = event.type === 'mouseover' || event.type === 'focusin';

            if (event.type === 'mouseover' || event.type === 'mouseout') {
                this._hasMouseInteraction = isInteracting;
            } else {
                this._hasKeyboardInteraction = isInteracting;
            }

            if (isInteracting) {
                this._clearTimeout();
                return;
            }

            const nextElement = event.relatedTarget;
            if (this._element === nextElement || this._element.contains(nextElement)) {
                return;
            }

            this._maybeScheduleHide();
        }

        _clearTimeout() {
            clearTimeout(this._timeout);
            this._timeout = null;
        }
    }

    // Dismiss buttons: data-bs-dismiss="toast" (closest .toast or data-bs-target)
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest(TOAST_SELECTOR_DATA_DISMISS);
        if (!trigger) {
            return;
        }

        if (['A', 'AREA'].includes(trigger.tagName)) {
            event.preventDefault();
        }

        if (trigger.disabled || trigger.classList.contains('disabled')) {
            return;
        }

        const target = getElementFromSelector(trigger) || trigger.closest('.toast');
        if (target) {
            Toast.getOrCreateInstance(target).hide();
        }
    });

    // ------------------------------------------------------------------------
    // Tab
    // ------------------------------------------------------------------------

    const TAB_EVENT_KEY = '.bs.tab';
    const TAB_EVENT_SHOW = `show${TAB_EVENT_KEY}`;
    const TAB_EVENT_SHOWN = `shown${TAB_EVENT_KEY}`;
    const TAB_EVENT_HIDE = `hide${TAB_EVENT_KEY}`;
    const TAB_EVENT_HIDDEN = `hidden${TAB_EVENT_KEY}`;

    const TAB_CLASS_NAME_ACTIVE = 'active';
    const TAB_SELECTOR_DATA_TOGGLE = '[data-bs-toggle="tab"], [data-bs-toggle="pill"]';
    const TAB_SELECTOR_TABLIST = '.nav, .list-group, [role="tablist"]';
    const TAB_SELECTOR_ACTIVE = `.${TAB_CLASS_NAME_ACTIVE}[data-bs-toggle="tab"], .${TAB_CLASS_NAME_ACTIVE}[data-bs-toggle="pill"]`;

    const tabInstances = new Map();

    class Tab {
        constructor(element) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            if (!targetElement) {
                throw new TypeError(`Tab trigger element not found: ${element}`);
            }

            this._element = targetElement;
            this._parent = this._element.closest(TAB_SELECTOR_TABLIST);

            tabInstances.set(this._element, this);
        }

        static getInstance(element) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            return tabInstances.get(targetElement) || null;
        }

        static getOrCreateInstance(element) {
            return this.getInstance(element) || new this(element);
        }

        show() {
            const innerElem = this._element;
            if (this._isActive(innerElem)) {
                return;
            }

            const active = this._getActiveElem();
            const hideEvent = active ? dispatchEvent(active, TAB_EVENT_HIDE, { relatedTarget: innerElem }) : null;
            const showEvent = dispatchEvent(innerElem, TAB_EVENT_SHOW, { relatedTarget: active });

            if (showEvent.defaultPrevented || (hideEvent && hideEvent.defaultPrevented)) {
                return;
            }

            this._deactivate(active, innerElem);
            this._activate(innerElem, active);
        }

        dispose() {
            tabInstances.delete(this._element);
            this._element = null;
            this._parent = null;
        }

        _activate(element, relatedElem) {
            if (!element) return;

            element.classList.add(TAB_CLASS_NAME_ACTIVE, CLASS_NAME_SHOW);
            element.removeAttribute('tabindex');
            element.setAttribute('aria-selected', 'true');

            const pane = getElementFromSelector(element);
            if (pane) {
                pane.classList.add(TAB_CLASS_NAME_ACTIVE, CLASS_NAME_SHOW);
            }

            dispatchEvent(element, TAB_EVENT_SHOWN, { relatedTarget: relatedElem });
        }

        _deactivate(element, relatedElem) {
            if (!element) return;

            element.classList.remove(TAB_CLASS_NAME_ACTIVE, CLASS_NAME_SHOW);
            element.blur();
            element.setAttribute('tabindex', '-1');
            element.setAttribute('aria-selected', 'false');

            const pane = getElementFromSelector(element);
            if (pane) {
                pane.classList.remove(TAB_CLASS_NAME_ACTIVE, CLASS_NAME_SHOW);
            }

            dispatchEvent(element, TAB_EVENT_HIDDEN, { relatedTarget: relatedElem });
        }

        _getChildren() {
            if (!this._parent) return [this._element];

            return Array.from(this._parent.querySelectorAll(TAB_SELECTOR_DATA_TOGGLE))
                .filter((el) => el.closest(TAB_SELECTOR_TABLIST) === this._parent);
        }

        _getActiveElem() {
            return this._getChildren().find((el) => el !== this._element && el.matches(TAB_SELECTOR_ACTIVE)) || null;
        }

        _isActive(element) {
            return element.classList.contains(TAB_CLASS_NAME_ACTIVE);
        }

        // Arrow/Home/End keys move between tabs of the same tablist (WAI-ARIA tabs pattern, as in Bootstrap)
        _keydown(event) {
            if (!['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(event.key)) {
                return;
            }

            event.stopPropagation();
            event.preventDefault();

            const children = this._getChildren().filter((el) => !el.disabled && !el.classList.contains('disabled'));
            if (children.length === 0) return;

            let next;
            if (event.key === 'Home') {
                next = children[0];
            } else if (event.key === 'End') {
                next = children[children.length - 1];
            } else {
                const isNext = ['ArrowRight', 'ArrowDown'].includes(event.key);
                const index = children.indexOf(event.target);
                const nextIndex = (index + (isNext ? 1 : -1) + children.length) % children.length;
                next = children[nextIndex];
            }

            if (next) {
                next.focus({ preventScroll: true });
                Tab.getOrCreateInstance(next).show();
            }
        }
    }

    // Same rationale as with the dropdown: if the genuine Bootstrap JS is present, let it handle the tab data-api
    const isTabDataApiHandledByBootstrap = () => {
        const BootstrapTab = typeof window !== 'undefined' ? window.bootstrap?.Tab : undefined;

        return typeof BootstrapTab === 'function'
            && BootstrapTab !== Tab
            && typeof BootstrapTab.VERSION === 'string';
    };

    document.addEventListener('click', (event) => {
        if (isTabDataApiHandledByBootstrap()) return;

        const trigger = event.target.closest(TAB_SELECTOR_DATA_TOGGLE);
        if (!trigger) return;

        if (['A', 'AREA'].includes(trigger.tagName)) {
            event.preventDefault();
        }

        if (trigger.disabled || trigger.classList.contains('disabled')) {
            return;
        }

        Tab.getOrCreateInstance(trigger).show();
    });

    document.addEventListener('keydown', (event) => {
        if (isTabDataApiHandledByBootstrap()) return;

        const trigger = event.target.closest?.(TAB_SELECTOR_DATA_TOGGLE);
        if (!trigger) return;

        Tab.getOrCreateInstance(trigger)._keydown(event);
    });

    // ------------------------------------------------------------------------
    // Collapse
    // ------------------------------------------------------------------------

    const COLLAPSE_EVENT_KEY = '.bs.collapse';
    const COLLAPSE_EVENT_SHOW = `show${COLLAPSE_EVENT_KEY}`;
    const COLLAPSE_EVENT_SHOWN = `shown${COLLAPSE_EVENT_KEY}`;
    const COLLAPSE_EVENT_HIDE = `hide${COLLAPSE_EVENT_KEY}`;
    const COLLAPSE_EVENT_HIDDEN = `hidden${COLLAPSE_EVENT_KEY}`;

    const COLLAPSE_CLASS_NAME_COLLAPSE = 'collapse';
    const COLLAPSE_CLASS_NAME_COLLAPSING = 'collapsing';
    const COLLAPSE_CLASS_NAME_COLLAPSED = 'collapsed';
    const COLLAPSE_CLASS_NAME_DEEPER_CHILDREN = `:scope .${COLLAPSE_CLASS_NAME_COLLAPSE} .${COLLAPSE_CLASS_NAME_COLLAPSE}`;
    const COLLAPSE_CLASS_NAME_HORIZONTAL = 'collapse-horizontal';

    const COLLAPSE_SELECTOR_ACTIVES = '.collapse.show, .collapse.collapsing';
    const COLLAPSE_SELECTOR_DATA_TOGGLE = '[data-bs-toggle="collapse"]';

    const CollapseDefault = {
        parent: null,
        toggle: true
    };

    const collapseInstances = new Map();

    const queryAll = (selector, root = document) => {
        if (!selector) return [];
        try {
            return Array.from(root.querySelectorAll(selector));
        } catch (e) {
            return [];
        }
    };

    // A collapse trigger may target multiple elements (eg. data-bs-target=".multi-collapse")
    const getMultipleElementsFromSelector = (element) => queryAll(getSelectorFromElement(element));

    // Unlike executeAfterTransition() above, this one doesn't depend on the .fade class
    const executeAfterCollapseTransition = (element, callback) => {
        const duration = getTransitionDuration(element);
        if (duration <= 0) {
            callback();
            return;
        }

        let called = false;
        const handler = (event) => {
            if (event.target !== element) return;
            done();
        };
        const done = () => {
            if (called) return;
            called = true;
            element.removeEventListener('transitionend', handler);
            callback();
        };

        element.addEventListener('transitionend', handler);
        setTimeout(done, duration + 5);
    };

    class Collapse {
        constructor(element, config = {}) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            if (!targetElement) {
                throw new TypeError(`Collapse target element not found: ${element}`);
            }

            this._element = targetElement;
            this._config = this._getConfig(config);
            this._isTransitioning = false;
            this._triggerArray = [];

            for (const trigger of queryAll(COLLAPSE_SELECTOR_DATA_TOGGLE)) {
                if (getMultipleElementsFromSelector(trigger).includes(this._element)) {
                    this._triggerArray.push(trigger);
                }
            }

            collapseInstances.set(this._element, this);

            this._initializeChildren();

            if (!this._config.parent) {
                this._addAriaAndCollapsedClass(this._triggerArray, this._isShown());
            }

            if (this._config.toggle) {
                this.toggle();
            }
        }

        static getInstance(element) {
            const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
            return collapseInstances.get(targetElement) || null;
        }

        static getOrCreateInstance(element, config = {}) {
            return this.getInstance(element) || new this(element, config);
        }

        toggle() {
            if (this._isShown()) {
                this.hide();
            } else {
                this.show();
            }
        }

        show() {
            if (this._isTransitioning || this._isShown()) {
                return;
            }

            let activeChildren = [];

            // Accordion behavior: find the open siblings under the same parent that need to be closed
            if (this._config.parent) {
                activeChildren = this._getFirstLevelChildren(COLLAPSE_SELECTOR_ACTIVES)
                    .filter((el) => el !== this._element)
                    .map((el) => Collapse.getOrCreateInstance(el, { toggle: false }));
            }

            if (activeChildren.length && activeChildren[0]._isTransitioning) {
                return;
            }

            if (dispatchEvent(this._element, COLLAPSE_EVENT_SHOW).defaultPrevented) {
                return;
            }

            for (const activeInstance of activeChildren) {
                activeInstance.hide();
            }

            const dimension = this._getDimension();

            this._element.classList.remove(COLLAPSE_CLASS_NAME_COLLAPSE);
            this._element.classList.add(COLLAPSE_CLASS_NAME_COLLAPSING);
            this._element.style[dimension] = 0;

            this._addAriaAndCollapsedClass(this._triggerArray, true);
            this._isTransitioning = true;

            const complete = () => {
                this._isTransitioning = false;

                this._element.classList.remove(COLLAPSE_CLASS_NAME_COLLAPSING);
                this._element.classList.add(COLLAPSE_CLASS_NAME_COLLAPSE, CLASS_NAME_SHOW);
                this._element.style[dimension] = '';

                dispatchEvent(this._element, COLLAPSE_EVENT_SHOWN);
            };

            // Reading the scroll size forces a reflow, so the transition starts from 0
            const scrollSize = `scroll${dimension[0].toUpperCase()}${dimension.slice(1)}`;
            this._element.style[dimension] = `${this._element[scrollSize]}px`;

            executeAfterCollapseTransition(this._element, complete);
        }

        hide() {
            if (this._isTransitioning || !this._isShown()) {
                return;
            }

            if (dispatchEvent(this._element, COLLAPSE_EVENT_HIDE).defaultPrevented) {
                return;
            }

            const dimension = this._getDimension();

            this._element.style[dimension] = `${this._element.getBoundingClientRect()[dimension]}px`;
            this._element.offsetHeight; // force reflow

            this._element.classList.add(COLLAPSE_CLASS_NAME_COLLAPSING);
            this._element.classList.remove(COLLAPSE_CLASS_NAME_COLLAPSE, CLASS_NAME_SHOW);

            for (const trigger of this._triggerArray) {
                const target = getElementFromSelector(trigger);
                if (target && !this._isShown(target)) {
                    this._addAriaAndCollapsedClass([trigger], false);
                }
            }

            this._isTransitioning = true;

            const complete = () => {
                this._isTransitioning = false;
                this._element.classList.remove(COLLAPSE_CLASS_NAME_COLLAPSING);
                this._element.classList.add(COLLAPSE_CLASS_NAME_COLLAPSE);

                dispatchEvent(this._element, COLLAPSE_EVENT_HIDDEN);
            };

            this._element.style[dimension] = '';

            executeAfterCollapseTransition(this._element, complete);
        }

        dispose() {
            collapseInstances.delete(this._element);
            this._element = null;
            this._config = null;
            this._triggerArray = [];
        }

        _isShown(element = this._element) {
            return element.classList.contains(CLASS_NAME_SHOW);
        }

        _getConfig(config) {
            const dataConfig = {};
            if ('bsParent' in this._element.dataset) dataConfig.parent = this._element.dataset.bsParent;
            if ('bsToggle' in this._element.dataset) dataConfig.toggle = parseConfigValue(this._element.dataset.bsToggle);

            const merged = { ...CollapseDefault, ...dataConfig, ...config };
            merged.toggle = Boolean(merged.toggle);
            merged.parent = typeof merged.parent === 'string' ? document.querySelector(merged.parent) : (merged.parent || null);

            return merged;
        }

        _getDimension() {
            return this._element.classList.contains(COLLAPSE_CLASS_NAME_HORIZONTAL) ? 'width' : 'height';
        }

        _initializeChildren() {
            if (!this._config.parent) {
                return;
            }

            for (const trigger of this._getFirstLevelChildren(COLLAPSE_SELECTOR_DATA_TOGGLE)) {
                const selected = getElementFromSelector(trigger);
                if (selected) {
                    this._addAriaAndCollapsedClass([trigger], this._isShown(selected));
                }
            }
        }

        // Elements matching the selector within the parent, excluding those inside nested collapses
        _getFirstLevelChildren(selector) {
            const nested = queryAll(COLLAPSE_CLASS_NAME_DEEPER_CHILDREN, this._config.parent);

            return queryAll(selector, this._config.parent).filter((el) => !nested.includes(el));
        }

        _addAriaAndCollapsedClass(triggerArray, isOpen) {
            for (const trigger of triggerArray) {
                trigger.classList.toggle(COLLAPSE_CLASS_NAME_COLLAPSED, !isOpen);
                trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        }
    }

    // Same rationale as with the dropdown: if the genuine Bootstrap JS is present, let it handle the collapse data-api
    const isCollapseDataApiHandledByBootstrap = () => {
        const BootstrapCollapse = typeof window !== 'undefined' ? window.bootstrap?.Collapse : undefined;

        return typeof BootstrapCollapse === 'function'
            && BootstrapCollapse !== Collapse
            && typeof BootstrapCollapse.VERSION === 'string';
    };

    document.addEventListener('click', (event) => {
        if (isCollapseDataApiHandledByBootstrap()) return;

        const trigger = event.target.closest(COLLAPSE_SELECTOR_DATA_TOGGLE);
        if (!trigger) return;

        // preventDefault only for <a> elements (which would change the URL)
        if (trigger.tagName === 'A' || event.target.tagName === 'A') {
            event.preventDefault();
        }

        for (const element of getMultipleElementsFromSelector(trigger)) {
            Collapse.getOrCreateInstance(element, { toggle: false }).toggle();
        }
    });

    // Responsive sidebar
    //  - Desktop (lg and up): the apps bar and the menu are side by side
    //  - Tablet (md): the apps bar stays, the menu is a drawer that the app icons open
    //  - Phone (below md): the apps bar and the menu slide in together as a drawer, opened by the hamburger
    //  - Desktop with the sidebar collapsed (body.sidebar-collapsed): like on tablets
    // [data-trident-toggle="sidebar"] opens/closes the drawer, [data-trident-dismiss="sidebar"] closes it.
    const SIDEBAR_OPEN_CLASS = 'sidebar-open';
    // A "peek" is the drawer opened by hovering an app icon (tablet): no scroll lock, no dimming
    const SIDEBAR_PEEK_CLASS = 'sidebar-peek';
    const SIDEBAR_TOGGLE = '[data-trident-toggle="sidebar"]';
    const SIDEBAR_DISMISS = '[data-trident-dismiss="sidebar"]';
    const SIDEBAR_PANELS = '#sidebar-apps, #sidebar-menu';
    // Keep these in sync with the breakpoints in _sidebar.sass
    const PHONE_QUERY = '(max-width: 767.98px)';
    const DRAWER_QUERY = '(max-width: 991.98px)';
    const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    const mediaMatches = (query) => typeof window !== 'undefined' && typeof window.matchMedia === 'function' && window.matchMedia(query).matches;
    const isPhone = () => mediaMatches(PHONE_QUERY);
    const isTablet = () => mediaMatches(DRAWER_QUERY) && !isPhone();
    const SIDEBAR_COLLAPSED_CLASS = 'sidebar-collapsed';
    const isCollapsedDesktop = () => document.body.classList.contains(SIDEBAR_COLLAPSED_CLASS) && !mediaMatches(DRAWER_QUERY);
    // Whether the menu is a drawer next to the apps bar, that the app icons open
    const isMenuDrawer = () => isTablet() || isCollapsedDesktop();

    let sidebarReturnFocus = null;

    const isSidebarOpen = () => document.body.classList.contains(SIDEBAR_OPEN_CLASS);
    const isSidebarPeek = () => document.body.classList.contains(SIDEBAR_PEEK_CLASS);

    const sidebarFocusables = () => Array.from(document.querySelectorAll(SIDEBAR_PANELS))
        .flatMap((panel) => Array.from(panel.querySelectorAll(FOCUSABLE)))
        .filter((el) => el.offsetParent !== null);

    // Focuses the current page's link of the visible menu, or its first link, rather than the drawer's close button
    const focusMenuPanel = () => {
        const panel = document.querySelector('#sidebar-menu .sidebar-menu-panel:not([hidden])');
        const target = panel?.querySelector('a.active, .active > a')
            ?? panel?.querySelector(`.sidebar-menu :is(${FOCUSABLE})`)
            ?? panel?.querySelector(FOCUSABLE);
        target?.focus({ preventScroll: true });
    };

    const setSidebarOpen = (open, { focus = true, peek = false } = {}) => {
        // A peek can be turned into a proper open (eg. tapping while hovering), but not the other way around
        document.body.classList.toggle(SIDEBAR_PEEK_CLASS, open && peek && (!isSidebarOpen() || isSidebarPeek()));
        if (open === isSidebarOpen()) return;

        document.body.classList.toggle(SIDEBAR_OPEN_CLASS, open);
        document.querySelectorAll(SIDEBAR_TOGGLE).forEach((toggle) => toggle.setAttribute('aria-expanded', String(open)));

        if (open) {
            sidebarReturnFocus = document.activeElement;
            if (focus) focusMenuPanel();
        } else {
            const focusWasInside = document.activeElement?.closest(SIDEBAR_PANELS);
            if (focusWasInside && sidebarReturnFocus instanceof HTMLElement) {
                sidebarReturnFocus.focus({ preventScroll: true });
            }
            sidebarReturnFocus = null;
            // The drawer opens with the current app's menu next time
            showAppMenu(null);
        }
    };

    document.addEventListener('click', (event) => {
        if (event.target.closest(SIDEBAR_TOGGLE)) {
            event.preventDefault();
            setSidebarOpen(!isSidebarOpen());
        } else if (event.target.closest(SIDEBAR_DISMISS)) {
            event.preventDefault();
            setSidebarOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (!isSidebarOpen()) return;

        if (event.key === 'Escape') {
            // Let an open dropdown inside the drawer (e.g. the account menu) close first
            if (document.querySelector('#sidebar-apps .dropdown-menu.show')) return;
            setSidebarOpen(false);
        } else if (event.key === 'Tab' && !isSidebarPeek()) {
            // Keep the focus within the drawer while it's open
            const focusables = sidebarFocusables();
            if (!focusables.length) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            const inside = document.activeElement?.closest(SIDEBAR_PANELS);
            if (event.shiftKey && (document.activeElement === first || !inside)) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && (document.activeElement === last || !inside)) {
                event.preventDefault();
                first.focus();
            }
        }
    }, { capture: true }); // Capture: runs before the dropdown's own Escape handler closes the account menu

    if (typeof window !== 'undefined' && typeof window.matchMedia === 'function') {
        // Switching layouts (rotation, resize) must not leave a stale drawer or a scroll-locked page behind
        [PHONE_QUERY, DRAWER_QUERY].forEach((query) => window.matchMedia(query).addEventListener('change', () => {
            setSidebarOpen(false);
            showAppMenu(null);
        }));
        // Coming back via the browser's back button (bfcache) should show the page, not the open drawer
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                setSidebarOpen(false);
                showAppMenu(null);
            }
        });
    }

    // Topbar search on phones: the search icon opens the search field over the topbar,
    // [data-trident-toggle="search"] opens it, [data-trident-dismiss="search"] or Escape closes it.
    const SEARCH_OPEN_CLASS = 'search-open';
    const SEARCH_BAR = '.page-header-titlebar';
    const SEARCH_TOGGLE = '[data-trident-toggle="search"]';
    const SEARCH_DISMISS = '[data-trident-dismiss="search"]';

    const setSearchOpen = (bar, open) => {
        if (!bar || open === bar.classList.contains(SEARCH_OPEN_CLASS)) return;

        bar.classList.toggle(SEARCH_OPEN_CLASS, open);
        bar.querySelectorAll(SEARCH_TOGGLE).forEach((toggle) => toggle.setAttribute('aria-expanded', String(open)));
        if (open) {
            bar.querySelector('input[type="search"]')?.focus();
        } else if (bar.contains(document.activeElement)) {
            bar.querySelector(SEARCH_TOGGLE)?.focus({ preventScroll: true });
        }
    };

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest(SEARCH_TOGGLE);
        if (toggle) {
            event.preventDefault();
            setSearchOpen(toggle.closest(SEARCH_BAR), true);
            return;
        }

        const dismiss = event.target.closest(SEARCH_DISMISS);
        if (dismiss) {
            event.preventDefault();
            setSearchOpen(dismiss.closest(SEARCH_BAR), false);
        }
    });

    document.addEventListener('keydown', (event) => {
        // The class has no effect on wider screens, where the search field is always visible
        if (event.key !== 'Escape' || isSidebarOpen() || !isPhone()) return;

        const bar = event.target.closest?.(`${SEARCH_BAR}.${SEARCH_OPEN_CLASS}`);
        if (bar) setSearchOpen(bar, false);
    });

    // App menus: hovering an app in the apps bar (mouse), tapping it (touch), or pressing the
    // right arrow on it (keyboard) shows its menu without navigating away. On desktop and in the
    // phone drawer the sidebar column switches to that app's menu, on tablets (and on desktops with
    // the sidebar collapsed) the drawer opens with it. Clicking the app icon (or tapping it once more) goes to the app's home.
    // The sidebar returns to the current page's app when the pointer (or the keyboard focus)
    // leaves the sidebar, on tapping elsewhere, or when the drawer gets closed.
    const APP_LINK = '#sidebar-apps a[data-app]';
    const APP_PANEL = '#sidebar-menu .sidebar-menu-panel[data-app]';
    const APP_HOVER_INTENT_MS = 120; // Passing over the icons on the way somewhere else shouldn't switch the menu
    const APP_REVERT_DELAY_MS = 400; // Forgives briefly overshooting the sidebar's edge

    let appHoverTimer = null;
    let appRevertTimer = null;
    let lastInputType = 'mouse';

    const activeAppName = () => document.getElementById('sidebar-menu')?.dataset.activeApp || null;
    const shownAppName = () => document.querySelector(`${APP_PANEL}:not([hidden])`)?.dataset.app ?? null;
    // On tablets (and collapsed desktops) the menu is only visible while the drawer is open
    const isAppMenuVisible = () => !isMenuDrawer() || isSidebarOpen();

    const clearAppMenuTimers = () => {
        clearTimeout(appHoverTimer);
        clearTimeout(appRevertTimer);
    };

    // Switches the visible menu panel. Pass null to return to the current page's app
    function showAppMenu(name) {
        const target = name ?? activeAppName();
        const panels = Array.from(document.querySelectorAll(APP_PANEL));
        if (!target || !panels.some((panel) => panel.dataset.app === target)) return;

        panels.forEach((panel) => { panel.hidden = panel.dataset.app !== target; });
        document.querySelectorAll(APP_LINK).forEach((link) => link.classList.toggle('app-selected', link.dataset.app === target));
    }

    // Shows an app's menu, opening the drawer on tablets (and collapsed desktops)
    const openAppMenu = (name, { focus = false, peek = false } = {}) => {
        showAppMenu(name);
        if (isMenuDrawer()) {
            setSidebarOpen(true, { focus, peek });
        } else if (focus) {
            focusMenuPanel();
        }
    };

    // Returns to the current page's app, closing a hover-opened drawer on tablets (and collapsed desktops)
    const closeAppMenu = () => {
        if (isMenuDrawer() && isSidebarPeek()) {
            setSidebarOpen(false);
        } else if (!isMenuDrawer() || !isSidebarOpen()) {
            showAppMenu(null);
        }
    };

    document.addEventListener('pointerdown', (event) => { lastInputType = event.pointerType || 'mouse'; }, { capture: true });
    document.addEventListener('keydown', () => { lastInputType = 'keyboard'; }, { capture: true });

    document.addEventListener('pointerover', (event) => {
        if (event.pointerType !== 'mouse' || !event.target.closest?.(SIDEBAR_PANELS)) return;

        clearAppMenuTimers();
        const link = event.target.closest(APP_LINK);
        if (link && (link.dataset.app !== shownAppName() || !isAppMenuVisible())) {
            appHoverTimer = setTimeout(() => openAppMenu(link.dataset.app, { peek: true }), APP_HOVER_INTENT_MS);
        }
    });

    document.addEventListener('pointerout', (event) => {
        if (event.pointerType !== 'mouse' || !event.target.closest?.(SIDEBAR_PANELS)) return;
        if (event.relatedTarget?.closest?.(SIDEBAR_PANELS)) return; // Moving within the sidebar, eg. from the apps bar to the menu

        clearAppMenuTimers();
        appRevertTimer = setTimeout(closeAppMenu, APP_REVERT_DELAY_MS);
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest(APP_LINK);
        if (link) {
            const isTouch = 'touch' === lastInputType || 'pen' === lastInputType;
            const hasModifier = event.ctrlKey || event.metaKey || event.shiftKey || event.altKey;
            if (isTouch && !hasModifier && (link.dataset.app !== shownAppName() || !isAppMenuVisible())) {
                event.preventDefault();
                clearAppMenuTimers();
                openAppMenu(link.dataset.app, { focus: false });
            }
            return;
        }

        if (!event.target.closest(SIDEBAR_PANELS) && !isSidebarOpen() && shownAppName() !== activeAppName()) {
            clearAppMenuTimers();
            showAppMenu(null);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowRight') return;

        const link = event.target.closest?.(APP_LINK);
        if (link) {
            event.preventDefault();
            clearAppMenuTimers();
            openAppMenu(link.dataset.app, { focus: true });
        }
    });

    document.addEventListener('focusout', (event) => {
        if ('keyboard' !== lastInputType || isSidebarOpen()) return; // The open drawer keeps the focus, closing it reverts the menu
        if (!event.target.closest?.(SIDEBAR_PANELS) || event.relatedTarget?.closest?.(SIDEBAR_PANELS)) return;

        showAppMenu(null);
    });

    // Collapsible sidebar on desktops: the [data-trident-toggle="sidebar-collapse"][data-url="<url>"] buttons
    // at the bottom of the menu hide the menu column (body.sidebar-collapsed), which then opens as a drawer
    // when hovering the apps, like on tablets; or they bring the column back when clicked in the drawer.
    // The state gets saved as the user's preference by PUTting it to the url.
    const SIDEBAR_COLLAPSE_TOGGLE = '[data-trident-toggle="sidebar-collapse"]';

    // The saves run one after the other, so that the last state is the one that remains saved
    let sidebarCollapseSaves = Promise.resolve();

    const saveSidebarCollapsed = (url, collapsed) => {
        sidebarCollapseSaves = sidebarCollapseSaves
            .then(() => fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '',
                },
                body: JSON.stringify({ collapsed }),
            }))
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`The server responded with HTTP ${response.status}`);
                }
            })
            .catch((error) => console.error('Failed to save the sidebar state', error));
    };

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest?.(SIDEBAR_COLLAPSE_TOGGLE);
        if (!toggle) return;

        event.preventDefault();
        const collapsed = !document.body.classList.contains(SIDEBAR_COLLAPSED_CLASS);
        const hadKeyboardFocus = 'keyboard' === lastInputType && toggle === document.activeElement;
        clearAppMenuTimers();
        // Close the drawer before the menu turns back into a column, it shows the current page's app then
        setSidebarOpen(false);
        document.body.classList.toggle(SIDEBAR_COLLAPSED_CLASS, collapsed);
        if (hadKeyboardFocus) {
            // Keyboard users: stay on the toggle (its other button), or return to the apps bar if the menu got hidden
            const target = collapsed
                ? document.querySelector(`${APP_LINK}.app-selected`) ?? document.querySelector(APP_LINK)
                : document.querySelector(`#sidebar-menu .sidebar-menu-footer ${SIDEBAR_COLLAPSE_TOGGLE}.sidebar-collapse-hide`);
            target?.focus({ preventScroll: true });
        }
        saveSidebarCollapsed(toggle.dataset.url, collapsed);
    });

    // ------------------------------------------------------------------------
    // Filter set (see the trident filterset widget)
    //  - [data-filterset-form] forms leave the empty fields out of the URL
    //  - The search field in the header gets focused by "/", Escape clears it
    //  - [data-filterset-option-search] fields narrow down the options of a chip popover
    //  - [data-filterset-reveal="id"] items of the "+ Filter" menu show the chip and open its popover
    //
    // Async filter sets ([data-filterset-async="name"], see FilterSet::useAsyncLoader()):
    //  - The links & forms of the filter set, and the pagination links of the [data-filtered-list="name"]
    //    element only reload that element (fetched with the X-AppShell-Filtered-List: name header)
    //  - The URL gets updated via the history API, back/forward reload the list for the given URL
    //  - Falls back to a regular page load if the list can't be loaded (eg. error, expired session)
    //  - The elements of the response with an id and [data-filtered-list-oob] replace the ones with the same id
    //  - The `appshell:filtered-list-loaded` event gets fired on the new list element
    //  - Changes made with the chips & segmented controls are delayed: the list gets loaded once none of
    //    the filter set's dropdowns is open, and the filter set hasn't been interacted with for
    //    FILTERSET_APPLY_DELAY ms. Until then, the filter set shows the pending state & has [data-filterset-pending]
    //  - Submitting the search field in the header and the [data-filterset-apply-now] links (eg. "Clear all")
    //    apply the pending changes right away
    //  - If the filter set has a single filter only, there's nothing to wait for, so its changes apply right away
    // ------------------------------------------------------------------------

    const isEditable = (element) => !!element && (element.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(element.tagName));

    const FILTERED_LIST_HISTORY_KEY = 'appshellFilteredList';
    const FILTERED_LIST_REQUEST_HEADER = 'X-AppShell-Filtered-List';
    const EVENT_FILTERED_LIST_LOADED = 'appshell:filtered-list-loaded';
    const FILTERSET_APPLY_DELAY = 800;
    const filteredListRequests = new Map();
    const pendingFilterChanges = new Map(); // list name => { url: URL, timer, mustLoad }
    const filtersetBaseUrls = new WeakMap(); // filter set element => the URL it was rendered for

    const findFilteredList = (name) => document.querySelector(`[data-filtered-list="${CSS.escape(name)}"]`);

    const findAsyncFilterset = (name) => document.querySelector(`[data-filterset-async="${CSS.escape(name)}"]`);

    const hasAsyncFilterset = (name) => null !== findAsyncFilterset(name);

    const hasSingleFilter = (filterset) => 1 === filterset
        .querySelectorAll('[data-filterset-chip], [data-filterset-segmented], [data-filterset-search-field]').length;

    const canonicalUrl = (url) => {
        const result = new URL(url, window.location.href);
        result.searchParams.sort();
        result.hash = '';

        return result.href;
    };

    const isSamePage = (url) => url.origin === window.location.origin && url.pathname === window.location.pathname;

    // The name of the filtered list that the element (a link or a form) reloads, or null
    const filteredListNameOf = (element) => {
        const filterset = element.closest('[data-filterset-async]');
        if (filterset) {
            return filterset.dataset.filtersetAsync;
        }

        return element.closest('.pagination') ? (element.closest('[data-filtered-list]')?.dataset.filteredList ?? null) : null;
    };

    const disposeDropdowns = (element) => {
        element.querySelectorAll(SELECTOR_DROPDOWN_TOGGLE).forEach((toggle) => {
            Dropdown.getInstance(toggle)?.dispose();
            window.bootstrap?.Dropdown?.getInstance?.(toggle)?.dispose?.();
        });
    };

    const swapFilteredList = (current, received, name) => {
        const fresh = received.querySelector(`[data-filtered-list="${CSS.escape(name)}"]`);
        if (!fresh) {
            throw new Error(`The response has no [data-filtered-list="${name}"] element`);
        }

        const hadSearchFocus = current.contains(document.activeElement) && document.activeElement.matches('[data-filterset-search-field]');
        disposeDropdowns(current);
        current.replaceWith(fresh);

        const swapped = [fresh];
        received.querySelectorAll('[data-filtered-list-oob][id]').forEach((element) => {
            const target = document.getElementById(element.id);
            if (target) {
                disposeDropdowns(target);
                target.replaceWith(element);
                swapped.push(element);
            }
        });
        // Let htmx pick up the hx-* attributes of the new content, if it's present on the page (Alpine does it by itself)
        swapped.forEach((element) => window.htmx?.process?.(element));

        if (hadSearchFocus) {
            const field = fresh.querySelector('[data-filterset-search-field]');
            field?.focus();
            field?.setSelectionRange?.(field.value.length, field.value.length);
        }

        // Eg. after clicking on the pagination at the bottom of the list
        if (fresh.getBoundingClientRect().top < 0) {
            fresh.scrollIntoView({ block: 'start' });
        }

        return fresh;
    };

    // Aborts the ongoing load of the list, returns whether there was one
    const abortFilteredListRequest = (name) => {
        const controller = filteredListRequests.get(name);
        if (!controller) return false;

        filteredListRequests.delete(name);
        controller.abort();
        findFilteredList(name)?.removeAttribute('aria-busy');

        return true;
    };

    const loadFilteredList = (name, url, pushToHistory = true) => {
        cancelFilterChanges(name);
        const list = findFilteredList(name);
        if (!list) {
            window.location.assign(url);
            return;
        }

        if (pushToHistory && canonicalUrl(url) !== canonicalUrl(window.location.href)) {
            window.history.pushState({ [FILTERED_LIST_HISTORY_KEY]: name }, '', url);
        }

        // The last change wins
        abortFilteredListRequest(name);
        const controller = new AbortController();
        filteredListRequests.set(name, controller);
        list.setAttribute('aria-busy', 'true');

        fetch(url, {
            headers: { [FILTERED_LIST_REQUEST_HEADER]: name, Accept: 'text/html' },
            credentials: 'same-origin',
            signal: controller.signal,
        })
            .then((response) => {
                // A redirect is most likely to the login page due to an expired session
                if (!response.ok || response.redirected) {
                    throw new Error(`The filtered list could not be loaded (HTTP ${response.status})`);
                }

                return response.text();
            })
            .then((html) => {
                const received = new DOMParser().parseFromString(html, 'text/html');
                const fresh = swapFilteredList(list, received, name);
                const filterset = findAsyncFilterset(name);
                if (filterset && !filtersetBaseUrls.has(filterset)) { // Unless it's an old one that didn't get replaced
                    filtersetBaseUrls.set(filterset, url);
                }
                fresh.dispatchEvent(new CustomEvent(EVENT_FILTERED_LIST_LOADED, { bubbles: true, detail: { name, url, response: received } }));
            })
            .catch((error) => {
                if ('AbortError' === error.name) {
                    return;
                }
                console.error(error);
                window.location.assign(url);
            })
            .finally(() => {
                if (filteredListRequests.get(name) === controller) {
                    filteredListRequests.delete(name);
                    list.removeAttribute('aria-busy');
                }
            });
    };

    // Pending (delayed) changes of async filter sets
    // The links & forms of a filter set point to the URL the filter set was rendered for + their own change,
    // so instead of following them, their changes get merged into the pending URL of the list.

    const sameValues = (a, b) => a.length === b.length && a.every((value, index) => value === b[index]);

    const setParamValues = (url, key, values) => {
        url.searchParams.delete(key);
        values.forEach((value) => url.searchParams.append(key, value));
    };

    const baseUrlOf = (filterset) => new URL(filtersetBaseUrls.get(filterset) ?? window.location.href, window.location.href);

    const formParamsOf = (form, keys = new Set()) => {
        for (const field of form.elements) {
            if (field.name && 'hidden' !== field.type) keys.add(field.name);
        }

        return keys;
    };

    // The query params that a control of the filter set (a link or a form) is in charge of
    const ownedParamsOf = (element) => {
        const id = element.closest('[data-filterset-chip]')?.dataset.filtersetChip
            ?? element.closest('[data-filterset-segmented]')?.dataset.filtersetSegmented;
        const keys = new Set(id ? [id, `${id}[]`] : []);
        if ('FORM' === element.tagName) {
            return formParamsOf(element, keys);
        }

        // The links of the filter set itself (eg. "Clear all") are in charge of all of its filters
        const filterset = id ? null : element.closest('[data-filterset]');
        filterset?.querySelectorAll('[data-filterset-chip], [data-filterset-segmented]').forEach((control) => {
            const controlId = control.dataset.filtersetChip ?? control.dataset.filtersetSegmented;
            keys.add(controlId).add(`${controlId}[]`);
        });
        filterset?.querySelectorAll('form').forEach((form) => formParamsOf(form, keys));

        return keys;
    };

    const isSatisfiedBy = (pending, target, keys) => keys.size > 0
        && [...keys].every((key) => sameValues(pending.searchParams.getAll(key), target.searchParams.getAll(key)));

    // Applies the change that the target URL (of a link or a submitted form) makes, onto the pending URL
    const mergeFilterChange = (pending, base, target, element) => {
        const keys = ownedParamsOf(element);

        // The URL of a toggle chip always turns it over, compared to the rendered state, so clicking it again reverts it
        if (element.matches('a.filter-chip') && isSatisfiedBy(pending, target, keys)) {
            keys.forEach((key) => setParamValues(pending, key, base.searchParams.getAll(key)));
            return;
        }

        // Besides its own params, eg. resetting the page or clearing all the filters
        new Set([...base.searchParams.keys(), ...target.searchParams.keys()]).forEach((key) => {
            if (!sameValues(base.searchParams.getAll(key), target.searchParams.getAll(key))) keys.add(key);
        });
        keys.forEach((key) => setParamValues(pending, key, target.searchParams.getAll(key)));
    };

    const chipValueLabel = (chip, pending, keys) => {
        const labels = [...chip.querySelectorAll('a[data-filterset-option].active, [data-filterset-option] input:checked')]
            .map((element) => element.closest('[data-filterset-option]').textContent.trim());
        if (labels.length > 0) {
            return 1 === labels.length ? labels[0] : `${labels[0]} +${labels.length - 1}`;
        }

        return [...keys].flatMap((key) => pending.searchParams.getAll(key)).filter((value) => '' !== value).join(', ');
    };

    const updateChipLabel = (chip, valueLabel) => {
        const toggle = chip.querySelector('.filter-chip-toggle');
        const label = toggle?.querySelector('.filter-chip-label');
        if (!label) return;

        label.dataset.label ??= label.textContent.trim().replace(/:$/, '');
        let value = toggle.querySelector('.filter-chip-value');
        if (null === valueLabel) {
            label.textContent = label.dataset.label;
            value?.remove();
            return;
        }

        label.textContent = `${label.dataset.label}:`;
        if (!value) {
            value = document.createElement('span');
            value.className = 'filter-chip-value';
            label.after(value);
        }
        value.textContent = valueLabel;
    };

    // Shows the pending state on the filter set, until it gets replaced by the reloaded one
    const reflectFilterChanges = (filterset, pending) => {
        filterset.querySelectorAll('a[data-filterset-option], [data-filterset-segmented] a').forEach((link) => {
            const isSelected = isSatisfiedBy(pending, new URL(link.href, window.location.href), ownedParamsOf(link));
            link.classList.toggle('active', isSelected);
            isSelected ? link.setAttribute('aria-current', 'true') : link.removeAttribute('aria-current');
        });

        filterset.querySelectorAll('[data-filterset-chip]').forEach((chip) => {
            const keys = ownedParamsOf(chip);
            const isActive = [...keys].some((key) => pending.searchParams.getAll(key).some((value) => '' !== value));
            chip.classList.toggle('active', isActive);
            if (chip.matches('a')) { // Toggle chip
                chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                return;
            }

            chip.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
                checkbox.checked = pending.searchParams.getAll(checkbox.name).includes(checkbox.value);
            });
            chip.querySelectorAll('form input[type="search"][name]').forEach((field) => {
                if (field !== document.activeElement) field.value = pending.searchParams.get(field.name) ?? '';
            });
            chip.querySelectorAll('.filter-chip-clear, .filter-popover-clear').forEach((clear) => {
                clear.hidden = !isActive;
                if (clear.previousElementSibling?.matches('.dropdown-divider')) clear.previousElementSibling.hidden = !isActive;
            });
            updateChipLabel(chip, isActive ? chipValueLabel(chip, pending, keys) : null);
        });
    };

    const startFilterChanges = (name) => {
        // An ongoing load would replace the filter set that's being used, so it gets restarted later
        const pending = { url: new URL(window.location.href), timer: null, mustLoad: abortFilteredListRequest(name) };
        pendingFilterChanges.set(name, pending);
        findAsyncFilterset(name)?.setAttribute('data-filterset-pending', '');

        return pending;
    };

    const cancelFilterChanges = (name) => {
        const pending = pendingFilterChanges.get(name);
        if (!pending) return null;

        clearTimeout(pending.timer);
        pendingFilterChanges.delete(name);
        findAsyncFilterset(name)?.removeAttribute('data-filterset-pending');

        return pending;
    };

    const applyFilterChanges = (name) => {
        const pending = cancelFilterChanges(name);
        if (pending && (pending.mustLoad || canonicalUrl(pending.url) !== canonicalUrl(window.location.href))) {
            loadFilteredList(name, pending.url.toString());
        }
    };

    // (Re)starts the countdown of applying the pending changes, unless a dropdown of the filter set is open
    const scheduleFilterChanges = (name) => {
        const pending = pendingFilterChanges.get(name);
        if (!pending) return;

        clearTimeout(pending.timer);
        pending.timer = null;
        const filterset = findAsyncFilterset(name);
        if (!filterset?.querySelector(`${SELECTOR_DROPDOWN_TOGGLE}[aria-expanded="true"]`)) {
            pending.timer = setTimeout(() => applyFilterChanges(name), filterset && hasSingleFilter(filterset) ? 0 : FILTERSET_APPLY_DELAY);
        }
    };

    const closeDropdownOf = (element) => {
        const toggle = element.closest(SELECTOR_DROPDOWN_MENU)?.closest('.dropdown')?.querySelector(SELECTOR_DROPDOWN_TOGGLE);
        if (toggle) {
            const hadFocus = toggle.parentElement.contains(document.activeElement);
            (window.bootstrap?.Dropdown ?? Dropdown).getOrCreateInstance(toggle).hide();
            if (hadFocus) toggle.focus();
        }
    };

    const changeFilters = (name, filterset, element, url, applyNow) => {
        const pending = pendingFilterChanges.get(name) ?? startFilterChanges(name);
        mergeFilterChange(pending.url, baseUrlOf(filterset), url, element);
        reflectFilterChanges(filterset, pending.url);

        closeDropdownOf(element); // Picking an option closes its popover
        if (applyNow || hasSingleFilter(filterset)) {
            applyFilterChanges(name);
            return;
        }

        scheduleFilterChanges(name);
    };

    // Loads the URL as the filtered list the element belongs to; returns false if it's not an async one
    // The changes made with the filter set are delayed, unless applyNow is given
    const navigateFilteredList = (element, url, applyNow = false) => {
        const name = filteredListNameOf(element);
        if (!name || !isSamePage(url) || !hasAsyncFilterset(name) || !findFilteredList(name)) {
            return false;
        }

        const filterset = element.closest('[data-filterset-async]');
        if (filterset) {
            changeFilters(name, filterset, element, url, applyNow);
        } else { // Eg. the pagination of the list
            loadFilteredList(name, url.toString());
        }

        return true;
    };

    const submitFilterForm = (form) => {
        const url = new URL(form.getAttribute('action') || window.location.href, window.location.href);
        url.search = '';
        for (const [name, value] of new FormData(form)) {
            if ('' !== name && '' !== value) {
                url.searchParams.append(name, value);
            }
        }

        // The forms of the chips' popovers are delayed, the search field in the header applies right away
        if (!navigateFilteredList(form, url, !form.closest(SELECTOR_DROPDOWN_MENU))) {
            window.location.assign(url.toString());
        }
    };

    const narrowFilterOptions = (field) => {
        const menu = field.closest(SELECTOR_DROPDOWN_MENU);
        if (!menu) return;

        const term = field.value.trim().toLocaleLowerCase();
        let matches = 0;
        menu.querySelectorAll('[data-filterset-option]').forEach((option) => {
            const isMatch = '' === term || option.textContent.toLocaleLowerCase().includes(term);
            option.hidden = !isMatch;
            matches += isMatch ? 1 : 0;
        });

        const noMatch = menu.querySelector('[data-filterset-no-match]');
        if (noMatch) noMatch.hidden = matches > 0;
    };

    document.addEventListener('submit', (event) => {
        const form = event.target.closest?.('[data-filterset-form]');
        if (!form) return;

        event.preventDefault();
        submitFilterForm(form);
    });

    document.addEventListener('input', (event) => {
        if (event.target.matches?.('[data-filterset-option-search]')) {
            narrowFilterOptions(event.target);
        }
    });

    document.addEventListener('keydown', (event) => {
        const target = event.target;

        if ('/' === event.key && !event.ctrlKey && !event.metaKey && !event.altKey && !isEditable(target)) {
            const search = document.querySelector('[data-filterset-search-field]');
            if (search && null !== search.offsetParent) {
                event.preventDefault();
                search.focus();
                search.select();
            }
            return;
        }

        if (target.matches?.('[data-filterset-search-field]') && 'Escape' === event.key) {
            const hadValue = '' !== target.value;
            target.value = '';
            if (target.hasAttribute('data-active')) {
                submitFilterForm(target.form);
            } else if (!hadValue) {
                target.blur();
            }
            return;
        }

        // Enter in the option search picks the first matching option instead of submitting the form
        if (target.matches?.('[data-filterset-option-search]') && 'Enter' === event.key) {
            event.preventDefault();
            const menu = target.closest(SELECTOR_DROPDOWN_MENU);
            const first = menu?.querySelector('[data-filterset-option]:not([hidden])');
            if (!first) return;

            const checkbox = first.querySelector('input[type="checkbox"]');
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
            } else {
                first.click();
            }
        }
    });

    // Focus the first field of a chip popover once it opens
    document.addEventListener(EVENT_DROPDOWN_SHOWN, (event) => {
        const chip = event.target.closest?.('[data-filterset-chip]');
        const field = chip?.querySelector('[data-filterset-autofocus]');
        if (field) {
            field.focus();
            field.select?.();
        }
    });

    document.addEventListener('click', (event) => {
        const item = event.target.closest?.('[data-filterset-reveal]');
        if (!item) return;

        const filterset = item.closest('[data-filterset]');
        const chip = filterset?.querySelector(`[data-filterset-chip="${CSS.escape(item.dataset.filtersetReveal)}"]`);
        if (!chip) return;

        chip.hidden = false;
        item.hidden = true;
        if (!item.parentElement.querySelector('[data-filterset-reveal]:not([hidden])')) {
            item.closest('.dropdown')?.setAttribute('hidden', '');
        }

        // Deferred, so that the click closing the "+ Filter" menu doesn't close the chip's popover right away
        const toggle = chip.querySelector('[data-bs-toggle="dropdown"]');
        if (toggle) {
            setTimeout(() => (window.bootstrap?.Dropdown ?? Dropdown).getOrCreateInstance(toggle).show(), 0);
        }
    });

    // The links of async filter sets and the pagination of their lists
    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || 0 !== event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest?.('a[href]');
        if (!link || link.target || link.hasAttribute('download') || link.getAttribute('href').startsWith('#')) {
            return;
        }

        if (navigateFilteredList(link, new URL(link.href, window.location.href), link.hasAttribute('data-filterset-apply-now'))) {
            event.preventDefault();
        }
    });

    // Interacting with an async filter set postpones applying its pending changes (and restarts an ongoing load later)
    // Captured, so that it happens before the handlers that change the filters (eg. Escape in the search field)
    const postponeFilterChanges = (event) => {
        const name = event.target.closest?.('[data-filterset-async]')?.dataset.filtersetAsync;
        if (!name) return;

        if (!pendingFilterChanges.has(name) && filteredListRequests.has(name)) {
            startFilterChanges(name);
        }
        scheduleFilterChanges(name);
    };
    ['pointerdown', 'keydown', 'input'].forEach((type) => document.addEventListener(type, postponeFilterChanges, true));

    // The pending changes wait while a dropdown of the filter set is open, the countdown restarts once it gets closed
    [EVENT_DROPDOWN_SHOWN, EVENT_DROPDOWN_HIDDEN].forEach((type) => document.addEventListener(type, (event) => {
        const name = event.target.closest?.('[data-filterset-async]')?.dataset.filtersetAsync;
        if (name) scheduleFilterChanges(name);
    }));

    // Back/forward between the states of a filtered list: reload it for the URL we've landed on
    window.addEventListener('popstate', (event) => {
        const name = event.state?.[FILTERED_LIST_HISTORY_KEY];
        if (name && findFilteredList(name)) {
            loadFilteredList(name, window.location.href, false);
        }
    });

    // The entry of the initial page load gets marked as well, so that coming back to it reloads the list
    // + The filter sets of the page get the URL they were rendered for
    const markInitialFilteredListHistoryEntry = () => {
        document.querySelectorAll('[data-filterset-async]').forEach((element) => filtersetBaseUrls.set(element, window.location.href));
        const filterset = document.querySelector('[data-filterset-async]');
        if (filterset && !window.history.state?.[FILTERED_LIST_HISTORY_KEY]) {
            window.history.replaceState({ ...(window.history.state || {}), [FILTERED_LIST_HISTORY_KEY]: filterset.dataset.filtersetAsync }, '');
        }
    };
    if ('loading' === document.readyState) {
        document.addEventListener('DOMContentLoaded', markInitialFilteredListHistoryEntry);
    } else {
        markInitialFilteredListHistoryEntry();
    }

    // ------------------------------------------------------------------------
    // Color schemes
    //  - The [data-trident-color-scheme="<id>"] dots of a [data-trident-color-scheme-picker="<url>"] (account menu)
    //    switch the page to their color scheme right away, and save it as the user's preference by PUTting it to the url.
    //    The previous color scheme comes back if saving fails.
    //  - [data-trident-color-scheme-select] is the color scheme field of the preferences page: its
    //    [data-trident-color-scheme-option="<id>"] items set its hidden input, and what its toggle button shows
    // ------------------------------------------------------------------------
    const COLOR_SCHEME_ATTRIBUTE = 'data-trident-scheme';
    const SELECTOR_COLOR_SCHEME_PICKER = '[data-trident-color-scheme-picker]';
    const SELECTOR_COLOR_SCHEME_DOT = `${SELECTOR_COLOR_SCHEME_PICKER} [data-trident-color-scheme]`;
    const SELECTOR_COLOR_SCHEME_SELECT = '[data-trident-color-scheme-select]';
    const SELECTOR_COLOR_SCHEME_OPTION = `${SELECTOR_COLOR_SCHEME_SELECT} [data-trident-color-scheme-option]`;

    const currentColorScheme = () => document.documentElement.getAttribute(COLOR_SCHEME_ATTRIBUTE);

    const selectColorSchemeOption = (select, id) => {
        const options = Array.from(select.querySelectorAll('[data-trident-color-scheme-option]'));
        const option = options.find((item) => item.dataset.tridentColorSchemeOption === id);
        if (!option) return;

        select.querySelector('input[type="hidden"]').value = id;
        options.forEach((item) => item.setAttribute('aria-selected', item === option ? 'true' : 'false'));
        const selected = select.querySelector('[data-trident-color-scheme-selected]');
        if (selected) selected.innerHTML = option.innerHTML;
    };

    // Switches the page to a color scheme: its colors, its logo, the selected dot, and the preferences field
    const showColorScheme = (id) => {
        document.documentElement.setAttribute(COLOR_SCHEME_ATTRIBUTE, id);
        document.querySelectorAll(SELECTOR_COLOR_SCHEME_DOT).forEach((dot) => {
            const isCurrent = dot.dataset.tridentColorScheme === id;
            dot.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
            if (isCurrent && dot.dataset.logo) {
                document.querySelectorAll('[data-trident-logo]').forEach((logo) => logo.setAttribute('src', dot.dataset.logo));
            }
        });
        document.querySelectorAll(SELECTOR_COLOR_SCHEME_SELECT).forEach((select) => selectColorSchemeOption(select, id));
    };

    // The saves run one after the other, so that the last picked color scheme is the one that remains saved
    let colorSchemeSaves = Promise.resolve();
    let savedColorScheme = null;
    let pickedColorScheme = null;

    const saveColorScheme = (url, id) => {
        colorSchemeSaves = colorSchemeSaves
            .then(() => fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '',
                },
                body: JSON.stringify({ color_scheme: id }),
            }))
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`The server responded with HTTP ${response.status}`);
                }
                savedColorScheme = id;
            })
            .catch((error) => {
                console.error(`Failed to save the "${id}" color scheme`, error);
                if (pickedColorScheme === id) {
                    pickedColorScheme = savedColorScheme;
                    showColorScheme(savedColorScheme);
                }
            });
    };

    document.addEventListener('click', (event) => {
        // The account dropdown stays open (data-bs-auto-close="outside"), so that the color schemes can be tried one after the other
        const dot = event.target.closest?.(SELECTOR_COLOR_SCHEME_DOT);
        if (dot) {
            const id = dot.dataset.tridentColorScheme;
            savedColorScheme ??= currentColorScheme();
            if (id === currentColorScheme()) return;

            pickedColorScheme = id;
            showColorScheme(id);
            saveColorScheme(dot.closest(SELECTOR_COLOR_SCHEME_PICKER).dataset.tridentColorSchemePicker, id);
            return;
        }

        const option = event.target.closest?.(SELECTOR_COLOR_SCHEME_OPTION);
        if (option) {
            selectColorSchemeOption(option.closest(SELECTOR_COLOR_SCHEME_SELECT), option.dataset.tridentColorSchemeOption);
        }
    });

    // Expose Modal, Dropdown, Toast, Tab & Collapse to global namespace for both standalone usage & Bootstrap compatibility
    if (typeof window !== 'undefined') {
        window.bootstrap = window.bootstrap || {};
        window.bootstrap.Modal = Modal;
        window.bootstrap.Dropdown = Dropdown;
        window.bootstrap.Toast = Toast;
        window.bootstrap.Tab = Tab;
        window.bootstrap.Collapse = Collapse;
        window.Modal = Modal;
        window.Dropdown = Dropdown;
        window.Toast = Toast;
        window.Tab = Tab;
        window.Collapse = Collapse;
    }

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = {
            Modal,
            Dropdown,
            Toast,
            Tab,
            Collapse,
            default: { Modal, Dropdown, Toast, Tab, Collapse }
        };
        module.exports.Modal = Modal;
        module.exports.Dropdown = Dropdown;
        module.exports.Toast = Toast;
        module.exports.Tab = Tab;
        module.exports.Collapse = Collapse;
        module.exports.default = module.exports;
    }
})();
