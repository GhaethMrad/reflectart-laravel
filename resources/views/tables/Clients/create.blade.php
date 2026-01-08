@extends('Layout.main')

@section('title', 'Add Client')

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
                <a href="{{ route('clients.index') }}">Clients</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('clients.create') }}">Create Client</a>
            </li>
        </ul>
    </div>
<br>
    <div class="container">
        
        <h1>Create Clients</h1>
        <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
    
            <div class="mb-3">
                <label for="name" class="form-label">Clients Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter clients name"
                    value="{{ old('name') }}" required>
                @error('name')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

     
            <div class="mb-3">
                <label for="image_path" class="form-label">Upload Client Logo</label>
                <input type="file" class="form-control @error('image_path') is-invalid @enderror" id="image_path" name="image_path" accept="image/*" required>
                @error('image_path')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>


            <button type="submit" class="btn btn-primary">Create Client</button>
        </form>
    </div>

@endsection
