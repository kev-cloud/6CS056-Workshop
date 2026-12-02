<div class="form-grid">
    <div class="field">
        <label for="name">Full name <span class="required-mark">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $student->name ?? '') }}"
            maxlength="255" autocomplete="name" required @error('name') aria-invalid="true" @enderror>
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="email">Email address <span class="required-mark">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $student->email ?? '') }}"
            maxlength="255" autocomplete="email" required @error('email') aria-invalid="true" @enderror>
        @error('email') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="phone">Phone number <span class="required-mark">*</span></label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $student->phone ?? '') }}"
            maxlength="20" autocomplete="tel" required @error('phone') aria-invalid="true" @enderror>
        @error('phone') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="date_of_birth">Date of birth</label>
        <input id="date_of_birth" name="date_of_birth" type="date"
            value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}"
            max="{{ now()->toDateString() }}" @error('date_of_birth') aria-invalid="true" @enderror>
        @error('date_of_birth') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field field-wide">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3" maxlength="500"
            autocomplete="street-address" @error('address') aria-invalid="true" @enderror>{{ old('address', $student->address ?? '') }}</textarea>
        @error('address') <span class="field-error">{{ $message }}</span> @enderror
    </div>
</div>
<div class="form-actions">
    <button class="button button-primary" type="submit">{{ isset($student) ? 'Save changes' : 'Create student' }}</button>
    <a class="button button-quiet" href="{{ isset($student) ? route('students.show', $student) : route('students.index') }}">Cancel</a>
</div>
