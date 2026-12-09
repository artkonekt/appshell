@fragment($name)
<{{ $tag }} {{ $attributes->merge(['data-filtered-list' => $name]) }}>
    {{ $slot }}
</{{ $tag }}>
@endfragment
