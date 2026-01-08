@extends('Layout.main')

@section('title')
    Briefs
@endsection

@push('script')


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const selectAllCheckbox = document.getElementById("select-all");
            const checkboxes = document.querySelectorAll(".delete-checkbox");

            // عند النقر على "تحديد الكل"
            selectAllCheckbox.addEventListener("change", function() {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });

            // تحديث حالة "تحديد الكل" عند تغيير أي checkbox فردي
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener("change", function() {
                    const allChecked = document.querySelectorAll(".delete-checkbox:checked")
                        .length === checkboxes.length;
                    selectAllCheckbox.checked = allChecked;
                });
            });
        });

        function openDeleteModal() {
            const selectedBriefs = [];
            document.querySelectorAll('.delete-checkbox:checked').forEach(checkbox => {
                selectedBriefs.push(checkbox.getAttribute('data-row-id'));
            });

            if (selectedBriefs.length === 0) {
                Swal.fire({
                    title: "No Selection!",
                    text: "Please select at least one brief to delete.",
                    icon: "warning",
                    confirmButtonColor: "#242422",
                });
                return;
            }

            Swal.fire({
                title: "Are you sure?",
                text: "Do you really want to delete the selected briefs?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteSelected(selectedBriefs);
                }
            });
        }

        function deleteSelected(selectedBriefs) {
            fetch("{{ route('briefs.delete') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        ids: selectedBriefs // تغيير message_ids إلى ids لتطابق الـ BriefController
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        selectedBriefs.forEach(id => {
                            document.querySelector(`[data-row-id="${id}"]`).remove();
                        });

                        Swal.fire({
                            title: "Deleted!",
                            text: "The selected briefs have been deleted.",
                            icon: "success",
                            confirmButtonColor: "#242422",
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to delete briefs. Try again later.",
                            icon: "error",
                            confirmButtonColor: "#242422",
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: "Error!",
                        text: "Something went wrong.",
                        icon: "error",
                        confirmButtonColor: "#242422",
                    });
                });
        }
    </script>
@endpush

@section('body')
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    html: `@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach`,
                    confirmButtonText: 'OK!',
                    confirmButtonColor: "#242422",
                });
            });
        </script>
    @endif
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    html: `<p>{{ session('success') }}</p>`,
                    confirmButtonText: 'OK!',
                    confirmButtonColor: "#242422",
                });
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    html: `<p>{{ session('error') }}</p>`,
                    confirmButtonText: 'OK!',
                    confirmButtonColor: "#242422",
                });
            });
        </script>
    @endif

    <div class="page-header">
        <h3 class="fw-bold mb-3">Tables</h3>
        <ul class="breadcrumbs mb-3">
            <li class="nav-home">
                <a href="{{ route('home') }}"><i class="bi bi-house"></i></a>
            </li>
            <li class="separator"><i class="bi bi-chevron-right"></i></li>
            <li class="nav-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="separator"><i class="bi bi-chevron-right"></i></li>
            <li class="nav-item"><a href="{{ route('briefs.index') }}">Briefs</a></li>
        </ul>
    </div>

    <div class="card" style="background-color: #222224; color: #ffffff;">
        <div class="card-header">
            <div class="card-title">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 style="color: #ffffff;">Briefs List</h1>
                    <a class="btn btn-danger ms-auto" style="border-radius: 12px; color: #ffffff"
                        onclick="openDeleteModal()">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>
    </div>

    <br>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th>Is new</th>
                                    <th>Client Name</th>
                                    <th>Company Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Website URL</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($briefs as $brief)
                                    <tr data-row-id="{{ $brief->id }}">
                                        <td><input type="checkbox" class="delete-checkbox"
                                                data-row-id="{{ $brief->id }}"></td>
                                        <td>
                                            @if ($brief->is_new)
                                                <span class="rounded-circle"
                                                    style="display: inline-block;width: 8px; height: 8px; background-color: red; border: 2px solid red; box-shadow: 0 0 4px rgba(255, 0, 0, 0.6); vertical-align: middle; margin-left: 5px;">
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $brief->client_name }}</td>
                                        <td>{{ $brief->company_name }}</td>
                                        <td>{{ $brief->phone }}</td>
                                        <td>{{ $brief->email }}</td>
                                        <td><a href="{{ $brief->website_url }}"
                                                target="_blank">{{ $brief->website_url }}</a></td>
                                        <td>
                                            <a href="{{ route('briefs.show', $brief->id) }}" class="btn btn-info"
                                                style="border-radius: 12px">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No briefs found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
