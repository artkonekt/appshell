<html><body>
<header>
    @fragment('new-button')<a id="new-button" data-filtered-list-oob href="/new?status={{ $status }}">New</a>@endfragment
</header>
<x-appshell::filtered-list :name="$fragmentName ?? 'filtered-list'">
    <p>Status: {{ $status }}</p>
</x-appshell::filtered-list>
</body></html>
