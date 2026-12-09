@foreach($control->hiddenFields as $field)
    <input type="hidden" name="{{ $field[0] }}" value="{{ $field[1] }}">
@endforeach
