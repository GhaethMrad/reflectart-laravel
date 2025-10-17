@extends('Layout.main')

@section('title')
    Services
@endsection


@push('h')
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
                <a href="{{ route('services.index') }}">Services</a>
            </li>
        </ul>
    </div>
    {{-- tables --}}




    <div class="card" style="background-color: #222224; color: #ffffff;">
        <div class="card-header">
            <div class="d-flex align-items-center ">
                <h4 class="card-title" style="color: #ffffff;">All Service</h4>

                {{-- <a class="btn btn-success btn-round ms-auto" href="{{ route('services.create') }}">
                    <i class="fa fa-plus"></i>
                    Add Service
                </a> --}}
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="add-row" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th style="width: 10%">Image</th>
                                    <th style="width: 10%">Action</th>
                                </tr>
                            </thead>
                            @if ($services->isNotEmpty())
                                @foreach ($services as $service)
                                    <tbody>
                                        <tr>
                                            <td>{{ $service->title }}</td>
                                            <td>{{ $service->description }}</td>

                                            <!-- Image Column -->
                                            <td style="text-align: center; vertical-align: middle;">
                                                @if ($service->image_path != '')
                                                    <a href="{{ asset('storage/' . $service->image_path) }}" target="_blank">
                                                        <img height="150"  
                                                            src="{{ asset('storage/' . $service->image_path) }}"
                                                            alt="Service Image"
                                                            style="object-fit: cover; border-radius: 8px;">
                                                    </a>
                                                @else
                                                    <span class="text-muted">No Image</span>
                                                @endif
                                            </td>

                                            <!-- Action Column -->
                                            <td>
                                                <div class="form-button-action">
                                                    <a type="button" data-bs-toggle="tooltip"
                                                        class="btn btn-primary btn-lg" data-original-title="Edit Task"
                                                        href="{{ route('services.edit', $service->id) }}">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                @endforeach
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
