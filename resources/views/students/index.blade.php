@extends('layouts.app')
@section('title', 'Students List')
@section('content')

<div class="container mt-4">

    <h2 class="mb-4 text-white">Students List</h2>
    <a href="{{ route('students.create') }}" class="btn btn-outline-info mb-3">Add Student</a>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <table class="table table-bordered table-dark table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

            @forelse ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>
                    <a href="{{route('students.show', $student->id)}}" class="btn btn-outline-warning">View</a>
                    <a href="{{route('students.edit', $student->id)}}" class="btn btn-outline-info">Edit</a>
                    <form action="{{route('students.destroy', $student->id)}}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are You Sure?')">Delete</button>
                    </form>

                    <!-- <button type="button" class="btn btn-outline-danger delete-btn"
                        data-bs-toggle="model"
                        data-bs-target="#deleteStudentModel"
                        data-id="{{ $student->id }}"
                        >Delete
                    </button> -->
                    <!-- <button type="button" class="btn btn-outline-danger delete-btn"
                        data-bs-toggle="model"
                        data-bs-target="#deleteStudentModel"
                        data-route="{{ route('students.destroy', $student->id) }}"
                        >Delete
                    </button> -->
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No Student Found!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{--  pagination  --}}
    <div class="d-flex justify-content-end mt-4">{{$students->links('pagination::bootstrap-5-dark')}}</div>
</div>

<!-- <div class="model fade" id="deleteStudentModel" tabindex="-1">
    <div class="model-dialog">
        <div class="model-content bg-dark text-white">
            <div class="model-header border-0">
                <h5 class="model-title">Delete Student?</h5>
                <button
                type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="model"
                aria-label="Close"
                ></button>
            </div>
            <div class="model-body">
                <p>You're about to delete this project</p>
                <p>This action cannot be reversed.</p>
            </div>
            <div class="model-footer border-0">
                <button
                type="button"
                class="btn btn-outline-light"
                data-bs-dismiss="model"
                >Cancel</button>
                <form method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Student</button>
                </form>
            </div>
        </div>
    </div>
</div> -->
@endsection
@section('scripts')
<!-- <script>
    document.addEventListener('DOMContentLoaded', function(){
        const deleteButton = document.querySelectorAll('.delete-btn');
        const deleteForm = document.getElementById('deleteForm');

        deleteButtons.forEach(button =>{
            button.addEventListener('click', function(){
                const studentId = this.dataset.id;
                deleteForm.action = `/students/${studentId}`;
            });
        });
    });
</script> -->
<!-- <script>
    document.addEventListener('DOMContentLoaded', function(){
        const deleteButtons = document.querySelectorAll('.delete-btn');
        const deleteForm = document.getElementById('deleteForm');

        deleteButtons.forEach(button =>{
            button.addEventListener('click', function(){
                const deleteUrl = this.dataset.route;
                deleteForm.action = deleteUrl;
            });
        });
    });
</script> -->

@endsection
