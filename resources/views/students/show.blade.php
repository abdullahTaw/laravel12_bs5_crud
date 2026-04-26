@extends('layouts.app')
@section('title', 'Student Details')
@section('content')

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 offset-3">
            <h1 class="mb-4 text-white">Student Details</h1>
            <div class="card bg-dark text-white mt-4">
                <div class="card-body border border-success rounded">
                    <h5 class="card-title"><strong>Name: {{$student->name}}</strong></h5>
                    <p class="card-text"><strong>Email: {{$student->email}}</strong></p>
                    <p class="card-text"><strong>Phone: {{$student->phone}}</strong></p>
                    <a href="{{ route('students.index') }}" class="btn btn-outline-info mb-3">Back To List</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
