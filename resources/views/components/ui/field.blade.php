@props([
    'name',
    'label' => null,
    'type' => 'text',
    'id' => null,
    'value' => null,
    'placeholder' => '',
    'hint' => null,
    'required' => false,
    'options' => [],
    'rows' => 4,
    'error' => null,
])

@php
    $fieldId = $id ?? 'field-' . str_replace(['[', ']', '.'], '-', $name);
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $resolvedError = $error ?? ($errors->has($errorKey) ? $errors->first($errorKey) : null);
    $hintId = $hint ? "{$fieldId}-hint" : null;
    $errorId = $resolvedError ? "{$fieldId}-error" : null;
    $describedBy = implode(' ', array_filter([$hintId, $errorId]));

    $baseInputClass = implode(' ', [
        'w-full rounded-lg bg-bg px-3.5 py-2.5 text-base sm:text-sm text-ink placeholder:text-muted',
        'border transition-colors duration-200 min-h-[44px]',
        'focus:outline-none focus:border-ink',
        $resolvedError ? 'border-danger' : 'border-line/70',
    ]);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $fieldId }}" class="block text-sm font-semibold text-ink">
            {{ $label }}
            @if ($required)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'label', 'hint', 'error', 'options']) }}
            class="{{ $baseInputClass }} min-h-[104px]"
        >{{ old($errorKey, $value) }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if ($required) required @endif
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'label', 'hint', 'error', 'options']) }}
            class="{{ $baseInputClass }}"
        >
            @if ($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) old($errorKey, $value) === (string) $optionValue)>
                    {{ $optionLabel }}
                </option>
            @endforeach
            {{ $slot }}
        </select>
    @else
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($errorKey, $value) }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'label', 'hint', 'error', 'options']) }}
            class="{{ $baseInputClass }}"
        >
    @endif

    @if ($hint)
        <p id="{{ $hintId }}" class="text-xs text-muted">{{ $hint }}</p>
    @endif

    @if ($resolvedError)
        <p id="{{ $errorId }}" class="flex items-center gap-1.5 text-xs font-semibold text-danger" role="alert">
            <x-ui.icon name="alert-circle" class="w-4 h-4 shrink-0" />
            <span>{{ $resolvedError }}</span>
        </p>
    @endif
</div>
