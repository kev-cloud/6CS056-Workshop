<div class="form-grid">
    <div class="field field-wide">
        <label for="name">Course name <span class="required-mark">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $course->name ?? '') }}"
            maxlength="255" required @error('name') aria-invalid="true" @enderror>
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field field-wide">
        <label for="description">Description <span class="required-mark">*</span></label>
        <textarea id="description" name="description" rows="4" maxlength="2000" required
            @error('description') aria-invalid="true" @enderror>{{ old('description', $course->description ?? '') }}</textarea>
        @error('description') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="duration">Duration (weeks) <span class="required-mark">*</span></label>
        <input id="duration" name="duration" type="number" min="1" max="520"
            value="{{ old('duration', $course->duration ?? '') }}" required @error('duration') aria-invalid="true" @enderror>
        @error('duration') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="fee">Fee <span class="required-mark">*</span></label>
        <input id="fee" name="fee" type="number" min="0" max="99999999.99" step="0.01"
            value="{{ old('fee', $course->fee ?? '') }}" required @error('fee') aria-invalid="true" @enderror>
        @error('fee') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="difficulty">Difficulty <span class="required-mark">*</span></label>
        <select id="difficulty" name="difficulty" required @error('difficulty') aria-invalid="true" @enderror>
            <option value="">Choose a level</option>
            @foreach ($difficulties as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div class="field checkbox-field">
        <input type="hidden" name="is_active" value="0">
        <input id="is_active" name="is_active" type="checkbox" value="1"
            @checked((bool) old('is_active', $course->is_active ?? true))>
        <label for="is_active">This course is currently available</label>
        @error('is_active') <span class="field-error">{{ $message }}</span> @enderror
    </div>
</div>
<div class="form-actions">
    <button class="button button-primary" type="submit">{{ isset($course) ? 'Save changes' : 'Create course' }}</button>
    <a class="button button-quiet" href="{{ isset($course) ? route('courses.show', $course) : route('courses.index') }}">Cancel</a>
</div>
