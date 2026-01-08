@extends('Layout.main')

@section('title')
    Project {{ $project->title }}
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
                <a href="{{ route('projects.index') }}">All Project</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('projects.show', $project->id) }}"> All Images In project { {{ $project->title }} }</a>
            </li>

        </ul>
    </div>



    <div class="card" style="background-color: #222224;">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <h4 class="card-title" style="color: #fff">All Images In project { {{ $project->title }} }</h4>
                <a class="btn btn-success  ms-auto" style="border-radius: 12px"
                    href="{{ route('projects.images.create', $project->id) }}">
                    <i class="fa fa-plus"></i>
                    Add Image
                </a>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            @foreach ($project->images as $image)
                <div class="col-md-4 mb-4">
                    <div class="card" style="min-height: 300px;"> <!-- ارتفاع ثابت للكارد -->
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">

                                <!-- زر الحذف -->
                                <form action="{{ route('projects.images.destroy', $image) }}" method="POST" class="ms-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 8px">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="row">
                                <div class="col-12">
                                    <!-- صورة داخل الكارد -->
                                    <center> <img class="img-fluid rounded shadow-sm"
                                            src="{{ asset('storage/' . $image->path) }}" alt="Image"
                                            style="height: 200px; object-fit: cover;">
                                    </center>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <a class="btn btn-link btn-sm" href="{{ asset('storage/' . $image->path) }}"
                                    target="_blank">
                                    View Full Image
                                </a>
                                <span class="text-muted small">{{ $image->created_at->format('d M, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- إذا لم يكن هناك صور -->
        @if ($project->images->isEmpty())
            <div class="text-center">
                <p style="font-weight: 400;">No images found.</p>
            </div>
        @endif
    </div>
@endsection
