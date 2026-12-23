<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Full name <span class="text-red-600">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $student->name ?? '') }}"
            maxlength="255" autocomplete="name" required @error('name') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('name') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email address <span class="text-red-600">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $student->email ?? '') }}"
            maxlength="255" autocomplete="email" required @error('email') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('email') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">Phone number <span class="text-red-600">*</span></label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $student->phone ?? '') }}"
            maxlength="20" autocomplete="tel" required @error('phone') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('phone') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="date_of_birth" class="mb-1 block text-sm font-medium text-gray-700">Date of birth</label>
        <input id="date_of_birth" name="date_of_birth" type="date"
            value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}"
            max="{{ now()->toDateString() }}" @error('date_of_birth') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('date_of_birth') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('date_of_birth') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="address" class="mb-1 block text-sm font-medium text-gray-700">Address</label>
        <textarea id="address" name="address" rows="3" maxlength="500"
            autocomplete="street-address" @error('address') aria-invalid="true" @enderror
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 @error('address') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">{{ old('address', $student->address ?? '') }}</textarea>
        @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:items-center">
    <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto" type="submit">
        {{ isset($student) ? 'Save changes' : 'Create student' }}
    </button>
    <a class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto" href="{{ isset($student) ? route('students.show', $student) : route('students.index') }}">
        Cancel
    </a>
</div>
