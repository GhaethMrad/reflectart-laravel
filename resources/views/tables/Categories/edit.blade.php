@extends('Layout.main')

@section('title')
    Edit Category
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
                <a href="{{ route('categories.index') }}">Categories</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('categories.edit', $category->id) }}">Edit Category { {{$category->title  }} }</a>
            </li>
        </ul>
    </div>
    <div class="container">
        <div class="page-inner">




            {{-- tables --}}

            <div class="container">
                <h1>Edit Category  { {{$category->title  }} }</h1>
                <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')


                    <div class="mb-3">
                        <label for="title" class="form-label">Category Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                            value="{{ old('title', $category->title) }}" required>
                        @error('title')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

            
                    <div class="mb-3">
                        <label>Current Images:</label>
                        <div class="d-flex gap-2">
                            @foreach ($category->images as $image)
                            <a href="{{ asset('storage/' . $image->path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $image->path) }}" alt="Category Image" width="100"
                                    class="rounded">
                            </a>
                            @endforeach
                        </div>
                    </div>

    
                    <div class="mb-3">
                        <label for="images" class="form-label">Upload New Images (Exactly 3)</label>
                        <input type="file" class="form-control @error('images.*') is-invalid @enderror" id="images" name="images[]" multiple accept="image/*">
                        @error('images.*')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- زر التحديث -->
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>

            </div>



        </div>
    </div>
@endsection
