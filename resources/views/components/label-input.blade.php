@props(['label', 'name', 'value' => '', 'type' => 'text', 'options' => []])

@php
    $readonly = $attributes->get('readonly') !== null;
    $isRequired = !$readonly && (isset($attributes['required']) || (isset($required) && $required));
@endphp

<div class="mb-2">
    <label for="{{ $name }}" class="block text-gray-700 font-medium mb-1">
        {{ $label }}
        @if ($isRequired)
            <span class="text-red-500">*</span>
        @endif
    </label>

    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" @if ($readonly) disabled @endif
            @if ($isRequired) required @endif
            {{ $attributes->merge([
                'class' =>
                    'block w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition ' .
                    ($isRequired && $errors->has($name) ? 'border-red-500' : ''),
            ]) }}>
            <option value="">-- Select --</option>
            @foreach ($options as $option)
                <option value="{{ is_array($option) ? $option['id'] : $option->id }}"
                    @if (old($name, $value) == (is_array($option) ? $option['id'] : $option->id)) selected @endif>
                    {{ is_array($option) ? $option['label'] : $option->name . (isset($option->track) && $option->track ? ' (' . $option->track . ')' : '') }}
                </option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
            value="{{ old($name, $value) }}" @if ($readonly) readonly @endif
            @if ($isRequired) required @endif
            {{ $attributes->merge([
                'class' =>
                    'block w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition ' .
                    ($isRequired && $errors->has($name) ? 'border-red-500' : ''),
            ]) }}
            autocomplete="off" />
    @endif

    @if (!$readonly)
        @error($name)
            <span class="text-red-600 text-sm">{{ $message }}</span>
        @enderror
    @endif
</div>
