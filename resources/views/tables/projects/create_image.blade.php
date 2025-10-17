@extends('Layout.main')

@section('title')
   Add Image
@endsection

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
                <a href="{{ route('projects.index') }}">Project</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('projects.show' ,$project->id) }}"> {{ $project->title }} </a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('images.create',$project->id ) }}">Add Image to project  {  {{ $project->title }}  }</a>
            </li>

        </ul>
    </div>


    <div class="container">
        <div class="page-inner">
            <form action="{{ route('images.store', $project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h1 class="modal-title" id="addImageModalLabel{{ $project->id }}">Add Image to project {  {{ $project->title }} }
                    </h1>
                 
                </div>
                <div class="modal-body">
                    <br>
                    <div class="mb-3">
                    
                        <input type="file" class="form-control" id="image" name="image" required>
                    </div>
                </div>
               
                    <button type="submit" class="btn btn-primary">Add Image</button>
            </form>

        </div>
    </div>
@endsection
