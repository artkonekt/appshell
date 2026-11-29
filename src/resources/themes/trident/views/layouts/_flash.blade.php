@php
    $flashMessages = collect(session('flash_notification', []));
    [$flashOverlays, $flashToasts] = $flashMessages->partition(fn ($message) => $message['overlay']);
@endphp
@foreach ($flashOverlays as $message)
    @include('flash::modal', [
        'modalClass' => 'flash-modal',
        'title'      => $message['title'],
        'body'       => $message['message']
    ])
@endforeach
@if($flashToasts->isNotEmpty())
<div class="toast-container" id="appshell-toasts">
@foreach ($flashToasts as $message)
    @php $isDanger = 'danger' === $message['level']; @endphp
    <div class="toast toast-{{ $message['level'] }} bg-{{ $message['level'] }}-gradient" role="{{ $isDanger ? 'alert' : 'status' }}"
         aria-live="{{ $isDanger ? 'assertive' : 'polite' }}" aria-atomic="true"
         @unless($isDanger) data-bs-autohide="true" data-bs-delay="5000" @endunless
    >
        <div class="d-flex">
            <div class="toast-body">{!! $message['message'] !!}</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="{{ __('Close') }}"></button>
        </div>
    </div>
@endforeach
</div>
<script>
    document.querySelectorAll('#appshell-toasts > .toast').forEach((el) => window.bootstrap.Toast.getOrCreateInstance(el).show());
</script>
@endif
@php session()->forget('flash_notification'); @endphp
