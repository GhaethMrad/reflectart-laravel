@extends('Layout.main')

@section('title', 'Add Service')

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
                <a href="{{ route('services.create') }}">Create Services</a>
            </li>
        </ul>
    </div>
<br>
    <div class="container">
        

        <h1>Create Service</h1>
        <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- إدخال عنوان الخدمة -->
            <div class="mb-3">
                <label for="title" class="form-label">Service Title</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Enter service title"
                    required>
                @error('title')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <!-- إدخال وصف الخدمة -->
            <div class="mb-3">
                <label for="description" class="form-label">Service Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"
                    placeholder="Enter service description" required></textarea>
                @error('description')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <!-- إدخال صورة الخدمة -->
            <div class="mb-3">
                <label for="image" class="form-label">Upload Service Image</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                @error('image')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <!-- زر الإرسال -->
            <button type="submit" class="btn btn-primary">Create Service</button>
        </form>
    </div>

@endsection
