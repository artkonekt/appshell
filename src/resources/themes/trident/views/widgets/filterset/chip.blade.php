@if($control->isToggle())
    <a href="{{ $control->toggleUrl }}" @class(['filter-chip', 'active' => $control->isActive]) aria-pressed="{{ $control->isActive ? 'true' : 'false' }}"
       data-filterset-chip="{{ $control->id }}" @if($control->isOverflown) hidden @endif
    >
        <span class="filter-chip-toggle">{{ $control->label }}</span>
    </a>
@else
    <div @class(['dropdown', 'filter-chip', 'active' => $control->isActive]) data-filterset-chip="{{ $control->id }}" @if($control->isOverflown) hidden @endif>
        <button type="button" class="filter-chip-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
            @if($control->isActive)
                <span class="filter-chip-label">{{ $control->label }}:</span>
                <span class="filter-chip-value">{{ $control->valueLabel() }}</span>
            @else
                <span class="filter-chip-label">{{ $control->label }}</span>
            @endif
            <span class="filter-chip-caret" aria-hidden="true"></span>
        </button>
        @if($control->isActive)
            <a href="{{ $control->clearUrl }}" class="filter-chip-clear" title="{{ __('Clear') }}" aria-label="{{ __('Clear :filter', ['filter' => $control->label]) }}">&times;</a>
        @endif

        <div class="dropdown-menu filter-popover">
            @if($control->isText())
                <form method="get" action="{{ $control->formAction }}" class="filter-popover-form" data-filterset-form>
                    @include('trident::widgets.filterset.hidden_fields')
                    <input type="search" name="{{ $control->id }}" value="{{ $control->criteria }}" class="form-control form-control-sm"
                           placeholder="{{ $control->placeholder ?: $control->label }}" aria-label="{{ $control->label }}" autocomplete="off" data-filterset-autofocus>
                    <div class="filter-popover-footer">
                        <a href="{{ $control->clearUrl }}">{{ __('Clear') }}</a>
                        <button type="submit" class="btn btn-sm btn-primary">{{ __('Apply') }}</button>
                    </div>
                </form>
            @elseif($control->isMultiple())
                <form method="get" action="{{ $control->formAction }}" class="filter-popover-form" data-filterset-form>
                    @include('trident::widgets.filterset.hidden_fields')
                    @if($control->hasSearchField())
                        <input type="search" class="form-control form-control-sm filter-popover-search" placeholder="{{ __('Search') }}…"
                               aria-label="{{ __('Search :filter', ['filter' => $control->label]) }}" autocomplete="off" data-filterset-option-search data-filterset-autofocus>
                    @endif
                    <div class="filter-popover-options">
                        @foreach($control->groupedOptions() as $group => $options)
                            <div class="filter-popover-group" data-filterset-option-group>
                                @if('' !== $group)
                                    <h6 class="dropdown-header">{{ $group }}</h6>
                                @endif
                                @foreach($options as $option)
                                    <label class="dropdown-item filter-popover-option" data-filterset-option>
                                        <input type="checkbox" name="{{ $control->id }}[]" value="{{ $option->value }}" @checked($option->isSelected)>
                                        <span>{{ $option->label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                        <div class="filter-popover-empty" hidden data-filterset-no-match>{{ __('No matches') }}</div>
                    </div>
                    <div class="filter-popover-footer">
                        <a href="{{ $control->clearUrl }}">{{ __('Clear') }}</a>
                        <button type="submit" class="btn btn-sm btn-primary">{{ __('Apply') }}</button>
                    </div>
                </form>
            @else
                @if($control->hasSearchField())
                    <input type="search" class="form-control form-control-sm filter-popover-search" placeholder="{{ __('Search') }}…"
                           aria-label="{{ __('Search :filter', ['filter' => $control->label]) }}" autocomplete="off" data-filterset-option-search data-filterset-autofocus>
                @endif
                <div class="filter-popover-options">
                    @foreach($control->groupedOptions() as $group => $options)
                        <div class="filter-popover-group" data-filterset-option-group>
                            @if('' !== $group)
                                <h6 class="dropdown-header">{{ $group }}</h6>
                            @endif
                            @foreach($options as $option)
                                <a href="{{ $option->url }}" @class(['dropdown-item', 'filter-popover-option', 'active' => $option->isSelected])
                                   @if($option->isSelected) aria-current="true" @endif data-filterset-option
                                >{{ $option->label }}</a>
                            @endforeach
                        </div>
                    @endforeach
                    <div class="filter-popover-empty" hidden data-filterset-no-match>{{ __('No matches') }}</div>
                </div>
                @if($control->isActive)
                    <div class="dropdown-divider"></div>
                    <a href="{{ $control->clearUrl }}" class="dropdown-item filter-popover-clear">{{ __('Clear') }}</a>
                @endif
            @endif
        </div>
    </div>
@endif
