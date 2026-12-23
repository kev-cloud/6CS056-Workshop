<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Course name <span class="text-red-600">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $course->name ?? '') }}"
            maxlength="255" required @error('name') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('name') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Description <span class="text-red-600">*</span></label>
        <textarea id="description" name="description" rows="4" maxlength="2000" required
            @error('description') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('description') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">{{ old('description', $course->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="duration" class="mb-1 block text-sm font-medium text-gray-700">Duration (weeks) <span class="text-red-600">*</span></label>
        <input id="duration" name="duration" type="number" min="1" max="520"
            value="{{ old('duration', $course->duration ?? '') }}" required @error('duration') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('duration') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('duration') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="fee" class="mb-1 block text-sm font-medium text-gray-700">Fee <span class="text-red-600">*</span></label>
        <input id="fee" name="fee" type="number" min="0" max="99999999.99" step="0.01"
            value="{{ old('fee', $course->fee ?? '') }}" required @error('fee') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('fee') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('fee') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">Difficulty <span class="text-red-600">*</span></label>
        <select id="difficulty" name="difficulty" required @error('difficulty') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('difficulty') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
            <option value="">Choose a level</option>
            @foreach ($difficulties as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-start gap-3 self-end rounded-md border border-gray-200 bg-gray-50 px-4 py-3">
        <input type="hidden" name="is_active" value="0">
        <input id="is_active" name="is_active" type="checkbox" value="1"
            @checked((bool) old('is_active', $course->is_active ?? true))
            class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
        <div>
            <label for="is_active" class="text-sm font-medium text-gray-700">This course is currently available</label>
            @error('is_active') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
</div>

<div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:items-center">
    <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto" type="submit">
        {{ isset($course) ? 'Save changes' : 'Create course' }}
    </button>
    <a class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto" href="{{ isset($course) ? route('courses.show', $course) : route('courses.index') }}">
        Cancel
    </a>
</div>
