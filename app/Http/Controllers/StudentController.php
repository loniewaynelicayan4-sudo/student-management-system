<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Sortable columns mapped to their database order expressions.
     *
     * @var array<string, string>
     */
    private const SORTABLE_COLUMNS = [
        'id' => 'id',
        'student_id' => 'student_id',
        'full_name' => 'full_name',
        'course' => 'course',
        'year' => 'year + 0',
        'section' => 'section',
        'status' => 'status',
        'created_at' => 'created_at',
    ];

    /**
     * Sort options accepted from the request, session, or cookie.
     *
     * @var list<string>
     */
    private const SORT_OPTIONS = [
        'created_at:desc',
        'created_at:asc',
        'full_name:asc',
        'full_name:desc',
        'student_id:asc',
        'student_id:desc',
        'course:asc',
        'course:desc',
        'year:asc',
        'year:desc',
        'section:asc',
        'section:desc',
        'status:asc',
        'status:desc',
    ];

    private const DEFAULT_SORT = 'created_at:desc';

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->boolean('reset')) {
            $request->session()->forget(['students.search', 'students.sort']);
            Cookie::queue(Cookie::forget('students_sort'));

            return redirect()->route('students.index');
        }

        $this->rememberFilters($request);

        $filters = $this->filters($request);

        $students = $this->studentsQuery($filters)
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Student::count(),
            'active' => Student::where('status', 'Active')->count(),
            'inactive' => Student::where('status', 'Inactive')->count(),
            'courses' => Student::distinct()->count('course'),
        ];

        return view('students.index', $filters + ['students' => $students, 'stats' => $stats]);
    }

    /**
     * Persist submitted search and sort values for later visits.
     */
    private function rememberFilters(Request $request): void
    {
        if ($request->has('q')) {
            $request->session()->put('students.search', trim((string) $request->query('q')));
        }

        $sortOption = $this->requestSortOption($request);

        if ($sortOption !== null) {
            $request->session()->put('students.sort', $sortOption);
            Cookie::queue('students_sort', $sortOption, 60 * 24 * 30);
        }
    }

    /**
     * Resolve the filters using request -> session -> cookie -> default priority.
     *
     * @return array{search: string, sort: string, direction: string, status: string}
     */
    private function filters(Request $request): array
    {
        $sortOption = $this->requestSortOption($request)
            ?? $this->validSortOption($request->session()->get('students.sort'))
            ?? $this->validSortOption($request->cookie('students_sort'))
            ?? self::DEFAULT_SORT;

        [$sort, $direction] = explode(':', $sortOption, 2);

        $search = $request->has('q')
            ? trim((string) $request->query('q'))
            : (string) $request->session()->get('students.search', '');

        $status = (string) $request->query('status', '');

        return [
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
            'status' => in_array($status, ['Active', 'Inactive'], true) ? $status : '',
        ];
    }

    /**
     * Validate a sort option supplied by the request.
     */
    private function requestSortOption(Request $request): ?string
    {
        $sort = $request->query('sort');

        if (! is_string($sort) || $sort === '') {
            return null;
        }

        if (! str_contains($sort, ':')) {
            $direction = $request->query('direction');
            $sort .= ':'.(is_string($direction) ? strtolower($direction) : 'desc');
        }

        return $this->validSortOption($sort);
    }

    /**
     * Check a stored value against the sort whitelist.
     */
    private function validSortOption(mixed $value): ?string
    {
        return is_string($value) && in_array($value, self::SORT_OPTIONS, true) ? $value : null;
    }

    /**
     * Build the filtered and sorted student query.
     *
     * @param  array{search: string, sort: string, direction: string, status: string}  $filters
     */
    private function studentsQuery(array $filters): Builder
    {
        $term = $filters['search'] !== ''
            ? '%'.addcslashes($filters['search'], '\\%_').'%'
            : null;

        return Student::query()
            ->select(['id', 'student_id', 'full_name', 'course', 'year', 'section', 'status', 'created_at'])
            ->when($term !== null, function (Builder $query) use ($term) {
                $query->where(function (Builder $query) use ($term) {
                    $query->where('student_id', 'like', $term)
                        ->orWhere('full_name', 'like', $term)
                        ->orWhere('course', 'like', $term)
                        ->orWhere('year', 'like', $term)
                        ->orWhere('section', 'like', $term)
                        ->orWhere('status', 'like', $term);
                });
            })
            ->when($filters['status'] !== '', fn (Builder $query) => $query->where('status', $filters['status']))
            ->orderByRaw(self::SORTABLE_COLUMNS[$filters['sort']].' '.$filters['direction'])
            ->when($filters['sort'] !== 'id', fn (Builder $query) => $query->orderBy('id'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:50', 'unique:students,student_id'],
            'full_name' => ['required', 'string', 'max:255'],
            'course' => ['required', 'string', 'max:100'],
            'year' => ['required', 'string', 'max:20'],
            'section' => ['required', 'string', 'max:20'],
            'status' => ['required', 'string', 'in:Active,Inactive'],
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:50', 'unique:students,student_id,'.$student->id],
            'full_name' => ['required', 'string', 'max:255'],
            'course' => ['required', 'string', 'max:100'],
            'year' => ['required', 'string', 'max:20'],
            'section' => ['required', 'string', 'max:20'],
            'status' => ['required', 'string', 'in:Active,Inactive'],
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
