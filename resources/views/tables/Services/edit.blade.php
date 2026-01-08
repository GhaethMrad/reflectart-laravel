@extends('Layout.main')

@section('title', 'Edit Service')

@section('body')

    <div class="page-header">
        <h3 class="fw-bold mb-3">Tables</h3>
        <ul class="breadcrumbs mb-3">
            <li class="nav-home">
                <a href="{{ route('home') }}">
                    <i class="bi bi-house"></i>
                </a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}">Home</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('services.index') }}">Services</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('services.edit', $service->id ) }}">Edit Service  { {{ $service->title }} }</a>
            </li>
        </ul>
    </div>
    <div class="container ">


        <h1>Edit Service    { {{ $service->title }} } </h1>
        <form action="{{ route('services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')


            <div class="mb-3">
                <label for="title" class="form-label"><b>Service Title</b></label>
                <input type="text" name="title" id="title"
                    class="form-control @error('title') is-invalid @enderror" placeholder="Enter service title"
                    value="{{ old('title', $service->title) }}">
                @error('title')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>


            <div class="mb-3">
                <label for="description" class="form-label"><b>Description</b></label>
                <textarea name="description" id="description" rows="5"
                    class="form-control @error('description') is-invalid @enderror" placeholder="Enter a brief description">{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>Current Images:</label>
                <div class="d-flex gap-2">
                    <a href="{{ asset('storage/' . $service->image_path) }}" target="_blank">
                        <img src="{{ asset('storage/' . $service->image_path) }}" alt="Service Image"
                            class="img-fluid rounded mb-3" style="max-height: 200px; object-fit: cover;">
                    </a>
                </div>
            </div>


            <div class="mb-3">
                <label for="image" class="form-label"><b>Service Image</b></label>
                <input type="file" name="image" id="image"
                    class="form-control @error('image') is-invalid @enderror"  >
                @error('image')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary"> Update Service </button>

        </form>
    </div>


@endsection
