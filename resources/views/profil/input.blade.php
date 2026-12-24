<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-bold text-secondary">{{ $label }} @if($required ?? false)<span class="text-danger">*</span>@endif</label>
    <input type="{{ $type ?? 'text' }}" id="{{ $name }}" name="{{ $name }}" class="form-control bg-light @error($name) is-invalid @enderror"
        @if(($type ?? '') === 'password') autocomplete="{{ $name === 'password_lama' ? 'current-password' : 'new-password' }}" @else value="{{ old($name, $value ?? '') }}" @endif
        {{ ($required ?? false) ? 'required' : '' }}>
    @error($name) <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    @isset($hint) <small class="text-muted">{{ $hint }}</small> @endisset
</div>
