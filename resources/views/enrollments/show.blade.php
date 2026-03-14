@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Enrollment Summary: {{ $student->name }}</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="mb-3">
        <a href="{{ route('enrollments.create', ['student_id' => $student->id]) }}" class="btn btn-primary">Manage</a>
        <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Back</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Units</th>
                    <th>Instructor</th>
                    <th>Schedule</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrolledSubjects as $subject)
                <tr>
                    <td>{{ $subject->subject_code }}</td>
                    <td>{{ $subject->subject_name }}</td>
                    <td>{{ $subject->units }}</td>
                    <td>{{ $subject->instructor }}</td>
                    <td>{{ $subject->schedule }}</td>
                    <td class="text-end">
                        @php
                            $enrollment = $subject->enrollments->where('student_id', $student->id)->first();
                        @endphp
                        @if($enrollment)
                        <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" onsubmit="return confirm('Remove subject?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Remove</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No subjects enrolled.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3"><strong>Total Units:</strong> {{ $totalUnits }}</div>
</div>
@endsection