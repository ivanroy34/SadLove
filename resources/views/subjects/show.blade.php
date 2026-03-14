@extends('layouts.master')
@section('title')
    Subject Management | Show
@endsection
@section('content')
    <div class="xl:col-span-6 col-span-12">
        <div class="md:flex block items-center justify-between mb-6 mt-[2rem]  page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Subject Details</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]"> <a class="flex items-center " href="{{ route('subjects.index') }}">Subjects</a> </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="box">
            <div class="box-body">
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-6"><strong>Curriculum:</strong> {{ $subject->curriculum_name }}</div>
                    <div class="col-span-6"><strong>Name:</strong> {{ $subject->name }}</div>
                    <div class="col-span-6"><strong>Code:</strong> {{ $subject->code }}</div>
                    <div class="col-span-6"><strong>Status:</strong> {{ $subject->is_active ? 'Active' : 'Inactive' }}</div>
                    <div class="col-span-12"><strong>Description:</strong><p>{{ $subject->description }}</p></div>
                </div>
            </div>
            <div class="box-footer border-t-0">
                <a href="{{ route('subjects.index') }}" class="ti-btn ti-btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection
