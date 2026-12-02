<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'difficulty' => ['nullable', Rule::in(Course::DIFFICULTIES)],
            'active' => ['nullable', Rule::in(['0', '1'])],
        ]);
        $search = trim($filters['search'] ?? '');

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['difficulty'] ?? null, fn ($query, $difficulty) => $query->where('difficulty', $difficulty))
            ->when(
                array_key_exists('active', $filters) && $filters['active'] !== null,
                fn ($query) => $query->where('is_active', (bool) $filters['active']),
            )
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', [
            'courses' => $courses,
            'search' => $search,
            'difficulty' => $filters['difficulty'] ?? '',
            'active' => $filters['active'] ?? '',
            'difficulties' => Course::DIFFICULTIES,
        ]);
    }

    public function create(): View
    {
        return view('courses.create', ['difficulties' => Course::DIFFICULTIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $course = Course::create($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', [
            'course' => $course,
            'difficulties' => Course::DIFFICULTIES,
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'duration' => ['required', 'integer', 'min:1', 'max:520'],
            'fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'difficulty' => ['required', Rule::in(Course::DIFFICULTIES)],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
