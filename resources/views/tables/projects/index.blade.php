@extends('Layout.main')

@section('title')
    Projects
@endsection


@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function() {
                    let categoryId = this.getAttribute('data-id'); // جلب ID الفئة
                    let deleteUrl = "{{ route('projects.destroy', ':id') }}".replace(':id',
                        categoryId);

                    Swal.fire({
                        title: "Are you sure?",
                        text: "Do you really want to delete the selected project?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Yes, delete!",
                        cancelButtonText: "cancel"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // إنشاء وإرسال نموذج حذف ديناميكي
                            let form = document.createElement("form");
                            form.method = "POST";
                            form.action = deleteUrl;

                            let csrf = document.createElement("input");
                            csrf.type = "hidden";
                            csrf.name = "_token";
                            csrf.value = "{{ csrf_token() }}";
                            form.appendChild(csrf);

                            let method = document.createElement("input");
                            method.type = "hidden";
                            method.name = "_method";
                            method.value = "DELETE";
                            form.appendChild(method);

                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush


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

        </ul>
    </div>







    <div class="card" style="background-color: #222224;">
        <div class="card-header">
            <div class="d-flex align-items-center flex-column flex-md-row justify-content-between">
                <!-- Title -->
                <h4 class="card-title mb-3 mb-md-0" style="color: #ffffff;">All Project</h4>

                <!-- Search Field -->
                <form action="{{ route('projects.index') }}" method="GET" class="mb-3 mb-md-0"
                    style="width: 100%; max-width: 300px;">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" value="{{ $query ?? '' }}"
                            placeholder="Search by Title..." aria-label="Search"
                            style="background-color: #2e2e30; color: #ffffff; border: 1px solid #444; height: 40px; font-size: 14px;">
                        <button type="submit" class="btn "
                            style="border-radius: 0; font-size: 14px;background-color:#b5872c">
                            <i class="fa fa-search" style="color:#fff"></i>
                        </button>
                    </div>
                </form>

                <!-- Add Button -->
                <a class="btn btn-success" style="border-radius: 12px; white-space: nowrap;"
                    href="{{ route('projects.create') }}">
                    <i class="fa fa-plus"></i>
                    Add Project
                </a>
            </div>
        </div>
    </div>


    <div class="container mt-4">
        <div class="row">
            @if ($projects->isEmpty())
                <div class="col-12 text-center">
                    <p style=" color: #222224 "> No projects found.</p>
                </div>
            @else
                @foreach ($projects as $project)
                    <div class="col-md-4 mb-4">
                        <div class="card" style="width: 100%; height: 400px;  border-radius: 12px; overflow: hidden;">
                            <div class="card-header" style=" color: #fff; height: 50px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title me-auto text-truncate" style="margin: 0;">
                                        {{ $project->title }}
                                    </h5>
                                    {{-- <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                        class="ms-auto ">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm " style="border-radius: 8px">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form> --}}
                                    <button type="button" class="btn btn-danger  delete-btn  btn-sm"
                                        data-id="{{ $project->id }}" style="border-radius: 12px;">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column justify-content-center" style="overflow-y: auto;">
                                <div class="row">
                                    @forelse ($project->images as $image)
                                        <div class="col-6 mb-2">
                                            <a href="{{ asset('storage/' . $image->path) }}" target="_blank"
                                                data-lightbox="project-{{ $project->id }}" data-title="Image">
                                                <img class="img-fluid rounded" src="{{ asset('storage/' . $image->path) }}"
                                                    alt="Image"
                                                    style="max-height: 100px; object-fit: cover; width: 100%;">
                                            </a>
                                        </div>
                                    @empty
                                        <div class="col-12 text-center">
                                            <p style="font-weight: 400; color: #242424;">No Images Found</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                            <div class="card-footer" style=" color: #fff; height: 50px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <a class="btn btn-link btn-sm" href="{{ route('projects.show', $project->id) }}">
                                        Show All Images
                                    </a>
                                    <span class="text-muted small">{{ $project->created_at->format('d M, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>





@endsection
