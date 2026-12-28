@php
    $type = $type ?? 'text';
    $required = $required ?? false;
    $id = $bag.'_'.$name;
    $error = $errors->getBag($bag)->first($name);
    $value = old('_form') === $bag ? old($name) : null;
@endphp
<div class="field {{ ($wide ?? false) ? 'field--wide' : '' }} {{ $error ? 'is-invalid' : '' }}">
    <label for="{{ $id }}">{{ $label }} @if($required)<span class="req" aria-hidden="true">*</span>@endif</label>
    @if($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="4" placeholder="{{ $placeholder ?? '' }}" @if($required) required @endif>{{ $value }}</textarea>
    @elseif($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @if($required) required @endif>
            <option value="">Select…</option>
            @foreach($options as $option)
                <option value="{{ $option }}" @selected($value === $option)>{{ $option }}</option>
            @endforeach
        </select>
    @elseif($type === 'file')
        <input id="{{ $id }}" name="{{ $name }}" type="file" accept=".pdf,.doc,.docx" @if($required) required @endif @isset($maxMb) data-max-mb="{{ $maxMb }}" @endisset>
        @isset($maxMb)<p class="field__error" data-size-error hidden>This file is larger than {{ $maxMb }} MB. Please compress the PDF or upload your CV and key certificates only.</p>@endisset
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" placeholder="{{ $placeholder ?? '' }}" @if($required) required @endif @if($type === 'number') min="0" @endif>
    @endif
    @if($error)<p class="field__error">{{ $error }}</p>@endif
</div>
