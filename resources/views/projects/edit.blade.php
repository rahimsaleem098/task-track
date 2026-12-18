@extends('layouts.app')

@section('title', 'Edit project')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Edit project</h1>

                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @csrf
                    @method('PUT')
                    @include('projects._form', ['project' => $project])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
