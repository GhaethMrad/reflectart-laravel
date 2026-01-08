@extends('Layout.main')

@section('title')
     Add Project
@endsection

@section('body')
  


         {{-- path --}}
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
                    <a href="{{ route('projects.index') }}">Project</a>
                </li>
                <li class="separator">
                    <i class="bi bi-chevron-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('projects.create') }}">Create Project</a>
                </li>

            </ul>
        </div>
 

    <div class="container">
        <div class="page-inner">

           

            {{-- tables --}}
         

            <div class="container">
                <h1>Create Project</h1>
                <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- إدخال عنوان الصنف -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Project Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                            placeholder="Enter project title" value="{{ old('title') }}" required>
                        @error('title')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- إدخال الصور -->
                    <div class="mb-3">
                        <label for="images" class="form-label">Upload Images </label>
                        <input type="file" class="form-control @error('images.*') is-invalid @enderror" id="images" name="images[]" multiple accept="image/*"
                            required>
                        @error('images.*')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    
                    <!-- زر الإرسال -->
                    <button type="submit" class="btn btn-primary">Create Project</button>
                </form>
            </div>

        </div>
    </div>
@endsection
