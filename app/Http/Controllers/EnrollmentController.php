<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subject;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(10);

        return view('enrollments.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id'
        ]);

        foreach ($validated['subject_ids'] as $subjectId) {
            Enrollment::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'subject_id' => $subjectId,
                ],
                [
                    'enrollment_status' => 'enrolled',
                    'enrolled_by' => auth()->id(),
                    'enrollment_at' => now(),
                ]
            );
        }

        return redirect()->route('enrollments.show', $user)->with('success', 'Subjects enrolled successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $enrolledSubjects = $user->enrollments()->with('subject')->get()->pluck('subject');
        $availableSubjects = Subject::whereDoesntHave('enrollments', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->get();
        $totalUnits = $enrolledSubjects->sum('units');

        return view('enrollments.show', compact('user', 'enrolledSubjects', 'availableSubjects', 'totalUnits'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.show', $enrollment->user)->with('success', 'Subject unenrolled successfully.');
    }
}
