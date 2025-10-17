@extends('Layout.main')

@section('title')
    Categories
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function() {
                    let categoryId = this.getAttribute('data-id'); // جلب ID الفئة
                    let deleteUrl = "{{ route('categories.destroy', ':id') }}".replace(':id',
                        categoryId);

                    Swal.fire({
                        title: "Are you sure?",
                        text: "Do you really want to delete the selected categories?",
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
                <a href="{{ route('categories.index') }}">Categories</a>
            </li>
        </ul>
    </div>

    <div class="card" style="background-color: #222224;">
        <div class="card-header">
            <div class="d-flex align-items-center flex-column flex-md-row justify-content-between">
                <!-- Title -->
                <h4 class="card-title mb-3 mb-md-0" style="color: #ffffff; margin: 0;">Categories</h4>

                <!-- Search Field -->
                <form action="{{ route('categories.index') }}" method="GET" class="mb-3 mb-md-0"
                    style="width: 100%; max-width: 300px;">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by Title..."
                            value="{{ $query }}" aria-label="Search"
                            style="background-color: #2e2e30; color: #ffffff; border: 1px solid #444; height: 40px; font-size: 14px;">
                        <button type="submit" class="btn "
                            style="border-radius: 0; font-size: 14px;background-color:#b5872c">
                            <i class="fa fa-search" style="color: #ffffff"></i>
                        </button>
                    </div>
                </form>

                <!-- Add Button -->
                <a class="btn btn-success" href="{{ route('categories.create') }}"
                    style="border-radius: 12px; white-space: nowrap;">
                    <i class="fa fa-plus"></i> Add Category
                </a>
            </div>
        </div>
    </div>

    <br>
    <div class="container">
        <div class="row">

            @if ($categories->isEmpty())
                <div class="col-12 text-center">
                    <p style=" color: #222224 "> No categories found.</p>
                </div>
            @else
                @foreach ($categories as $category)
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">{{ $category->title }}</div>
                            </div>
                            <div class="card-body" >
                                <div class="row g-3">
                                    @foreach ($category->images as $image)
                                        <!-- Image 1 -->
                                        <div class="col">
                                            <div class="card shadow-sm" >
                                                <a href="{{ asset('storage/' . $image->path) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $image->path) }}"
                                                        class="card-img-top rounded" alt="Image 1" height="100"
                                                        width="90">
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="card-action d-flex justify-content-center align-items-center gap-2">
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary "
                                    style="border-radius: 12px"> <i class="fa fa-edit"></i> Edit</a>
                                <button type="button" class="btn btn-danger delete-btn" data-id="{{ $category->id }}"
                                    style="border-radius: 12px;">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>
    </div>
@endsection
