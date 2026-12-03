@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'opsional' => false,
    'hint' => null,
    'placeholder' => null,
    'autocomplete' => null,
    'inputmode' => null,
    'min' => null,
    'max' => null,
    'step' => null,
])

@php
    $id = $attributes->get('id') ?? 'field-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
    $namaTitik = str_replace(['[', ']'], ['.', ''], $name);
    $punyaError = $errors->has($namaTitik);
    $requiredBind = $attributes->get('x-bind:required');
@endphp

<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label">
        {{ $label }}
        @if ($opsional)
            <span class="font-normal text-ink-muted">(boleh dikosongkan)</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            rows="3"
            placeholder="{{ $placeholder }}"
            @required($required)
            @if ($requiredBind) x-bind:required="{{ $requiredBind }}" @endif
            @class(['input', 'input-error' => $punyaError])
        >{{ old($namaTitik, $value) }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $id }}"
            name="{{ $name }}"
            @required($required)
            @if ($requiredBind) x-bind:required="{{ $requiredBind }}" @endif
            @class(['input', 'input-error' => $punyaError])
        >
            {{ $slot }}
        </select>
    @else
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($namaTitik, $value) }}"
            placeholder="{{ $placeholder }}"
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($inputmode) inputmode="{{ $inputmode }}" @endif
            @if (! is_null($min)) min="{{ $min }}" @endif
            @if (! is_null($max)) max="{{ $max }}" @endif
            @if (! is_null($step)) step="{{ $step }}" @endif
            @required($required)
            @if ($requiredBind) x-bind:required="{{ $requiredBind }}" @endif
            @class(['input', 'input-error' => $punyaError])
        >
    @endif

    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif

    @error($namaTitik)
        <p class="field-error">
            <x-icon name="alert" :size="16" />
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
