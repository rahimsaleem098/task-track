@extends('layouts.app')

@section('title', 'Create project')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Create project</h1>

                <form method="POST" action="{{ route('projects.store') }}">
                    @csrf
                    @include('projects._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
