{{-- lugar_imagenes field --}}
@php
    $imagenes = [];

    if (isset($entry)) {
        $imagenes = $entry->imagenes->map(function ($imagen) {
            return [
                'id' => $imagen->id,
                'titulo' => $imagen->titulo,
                'descripcion' => $imagen->descripcion,
                'imagen' => $imagen->imagen,
                'orden' => $imagen->orden,
            ];
        })->values()->all();
    }

    $oldValue = old($field['name']);
    if ($oldValue !== null) {
        if (is_string($oldValue)) {
            $decoded = json_decode($oldValue, true);
            if (is_array($decoded)) {
                $imagenes = $decoded;
            }
        } elseif (is_array($oldValue)) {
            $imagenes = $oldValue;
        }
    }
@endphp

@include('crud::fields.inc.wrapper_start')
    <label>{!! $field['label'] !!}</label>
    @include('crud::fields.inc.translatable_icon')

    <lugarimagenesfield
        name="{{ $field['name'] }}"
        folder="{{ $field['attributes']['folder'] ?? 'medios' }}"
        :initial-images='@json($imagenes)'
    ></lugarimagenesfield>

    {{-- HINT --}}
    @if (isset($field['hint']))
        <p class="help-block">{!! $field['hint'] !!}</p>
    @endif
@include('crud::fields.inc.wrapper_end')
