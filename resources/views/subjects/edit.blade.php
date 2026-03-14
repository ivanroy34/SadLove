@extends('layouts.master')
@section('title')
    Subject Management | Edit
@endsection
@section('content')
    <div class="xl:col-span-6 col-span-12">
        <div class="md:flex block items-center justify-between mb-6 mt-[2rem]  page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Subjects</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]"> <a class="flex items-center " href="{{ route('subjects.index') }}">
                                Subjects <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a> </li>
                        <li class="text-[12px]"> <a class="flex items-center text-primary hover:text-primary " href="{{ route('subjects.edit', $subject->id) }}">Edit
                            </a> </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6 text-defaultsize">
            <div class="xl:col-span-12 col-span-12">
                <div class="box">
                    <div class="box-header flex justify-between">
                        <div class="box-title">
                            Edit Subject
                        </div>
                    </div>
                    @if ($errors->any())
                        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('subjects.update', $subject) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="box-body">
                            <div class="grid grid-cols-12 sm:gap-6">
                                <div class="xl:col-span-4 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                    <label for="curriculum_name" class="form-label !font-normal">Curriculum Name</label>
                                    <input type="text" class="form-control" id="curriculum_name" name="curriculum_name" value="{{ old('curriculum_name', $subject->curriculum_name) }}" required>
                                </div>
                                <div class="xl:col-span-4 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                    <label for="name" class="form-label !mb-2">Subject Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $subject->name) }}" required>
                                </div>
                                <div class="xl:col-span-4 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                    <label for="code" class="form-label">Subject Code</label>
                                    <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $subject->code) }}" required>
                                </div>
                                <div class="xl:col-span-12 lf:col-span-12 md:col-span-12 sm:col-span-12 col-span-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $subject->description) }}</textarea>
                                </div>
                                <div class="xl:col-span-12 lf:col-span-12 md:col-span-12 sm:col-span-12 col-span-12">
                                    <label class="inline-flex items-center mt-3">
                                        <input type="checkbox" class="form-checkbox" name="is_active" value="1" {{ old('is_active', $subject->is_active) ? 'checked' : '' }}>
                                        <span class="ml-2">Active</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer border-t-0">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('subjects.index') }}" class="ti-btn ti-btn-secondary">Cancel</a>
                                <button type="submit" class="ti-btn ti-btn-primary">Update Subject</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
