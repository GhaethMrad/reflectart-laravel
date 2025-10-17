@extends('Layout.main')

@section('title')
    Clients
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
            const selectedMessages = [];
            document.querySelectorAll('.delete-checkbox:checked').forEach(checkbox => {
                selectedMessages.push(checkbox.getAttribute('data-row-id'));
            });

            if (selectedMessages.length === 0) {
                Swal.fire({
                    title: "No Selection!",
                    text: "Please select at least one message to delete.",
                    icon: "warning",
                    confirmButtonColor: "#242422",
                });
                return;
            }

            Swal.fire({
                title: "Are you sure?",
                text: "Do you really want to delete the selected messages?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteSelected(selectedMessages);
                }
            });
        }

        function deleteSelected(selectedMessages) {
            fetch("{{ route('clients.destroy') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        client_ids: selectedMessages
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        selectedMessages.forEach(id => {
                            document.querySelector(`[data-row-id="${id}"]`).remove();
                        });

                        Swal.fire({
                            title: "Deleted!",
                            text: "The selected clients have been deleted.",
                            icon: "success",
                            confirmButtonColor: "#242422",
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to delete client. Try again later.",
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
    <div class="page-header">
        <h3 class="fw-bold mb-3">Tables</h3>
        <ul class="breadcrumbs mb-3">
            <li class="nav-home">
                <a href="{{ route('home') }}">
                    <i class="bi bi-house"></i>
                </a>
            </li>
            <li class="separator"><i class="bi bi-chevron-right"></i></li>
            <li class="nav-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="separator"><i class="bi bi-chevron-right"></i></li>
            <li class="nav-item"><a href="{{ route('clients.index') }}">Clients</a></li>
        </ul>
    </div>

    <div class="card" style="color: white; background-color: #222224; border-radius: 12px">
        <div class="card-header">
            <div class="d-flex align-items-center ms-auto">
                <h2>Client</h2>
                <a class="btn btn-danger ms-auto me-2" style="border-radius: 12px; color: #ffffff"
                    onclick="openDeleteModal()">
                    <i class="fa fa-trash"></i> Delete
                </a>
                <div class="d-flex align-items-center ">

                    <a class="btn btn-success ms-auto" style="border-radius: 12px; white-space: nowrap; "
                        href="{{ route('clients.create') }}">
                        <i class="fa fa-plus"></i> Add 
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
          
          
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th>Client Name </th>
                                    <th>His logo </th>
                                    <th>At</th>
                                </tr>
                            </thead>
                          
                            <tbody>
                                @forelse ($clients as $client)
                                    <tr data-row-id="{{ $client->id }}">
                                        <td><input type="checkbox" class="delete-checkbox"
                                                data-row-id="{{ $client->id }}"></td>
                                        <td>{{ $client->name }}</td>
                                        <td style="text-align: center; vertical-align: middle;">
                                 
                                                <a href="{{ asset('clients/' . $client->image_path) }}" target="_blank">
                                                    <img height="120" 
                                                        src="{{ asset('clients/' . $client->image_path) }}"
                                                        alt="Client Image" style="object-fit: cover; border-radius: 8px; background-color:#222224">
                                                </a>
                                       
                                        </td>
                                        <td>{{ $client->created_at->format('d-m-Y ') }}</td>
                                    </tr>
                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center">No Clients Found.</td>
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
