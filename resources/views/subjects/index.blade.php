@extends('layouts.master')
@section('title')
    Subject Management | Index
@endsection
@section('content')
    <div class="xl:col-span-6 col-span-12">
        <div class="md:flex block items-center justify-between mb-6 mt-[2rem]  page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Subjects</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]"> <a class="flex items-center  text-primary hover:text-primary" href="{{ route('subjects.index') }}">
                                Subjects</a> </li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="box custom-box">
            <div class="box-header flex justify-between">
                <div class="box-title">
                    Subjects List
                </div>
                <div class="prism-toggle">
                    <a href="{{ route('subjects.create') }}" class="ti-btn !py-1 !px-2 ti-btn-primary !font-medium !text-[0.75rem]">Add Subject
                        <i class="ri-add-line ms-2 inline-block align-middle"></i>
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                    <span class="font-medium">Success!</span> {{ session('success') }}
                </div>
            @endif

            @if (isset($subjects) && $subjects->count())
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table whitespace-nowrap table-bordered min-w-full">
                            <thead>
                                <tr class="border-b border-defaultborder">
                                    <th scope="col" class="text-start">Curriculum Name</th>
                                    <th scope="col" class="text-start">Name</th>
                                    <th scope="col" class="text-start">Code</th>
                                    <th scope="col" class="text-start">Description</th>
                                    <th scope="col" class="text-start">Status</th>
                                    <th scope="col" class="text-start">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subjects as $subject)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->curriculum_name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->code }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ Str::limit($subject->description, 50) }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if($subject->is_active)
                                                <span class="badge badge-success/10 text-success">Active</span>
                                            @else
                                                <span class="badge badge-danger/10 text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 flex-wrap">
                                                <a href="{{ route('subjects.edit', $subject->id) }}"
                                                    class="text-info text-[.875rem] leading-none border-0 bg-transparent"><i
                                                        class="ri-edit-line"></i></a>
                                                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="inline-block form-delete-subject">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" aria-label="anchor" class="text-danger text-[.875rem] leading-none border-0 bg-transparent btn-delete-subject"><i
                                                            class="ri-delete-bin-5-line"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="box-body">
                    <p class="text-gray-500">No subjects found.</p>
                </div>
            @endif
            <div class="box-footer hidden border-t-0">
            </div>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.btn-delete-subject');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    })
                });
            });
        });
    </script>
@endsection
