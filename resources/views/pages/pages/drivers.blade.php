@extends('layouts.master')

@section('styles')
    {{-- Using modern CDN links that you provided --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
@endsection

@section('content')
    <div class="page-header-breadcrumb mb-3">
        <div class="d-flex align-center justify-content-between flex-wrap">
            <h1 class="page-title fw-medium fs-18 mb-0">{{ __('messages.drivers') }}</h1>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="javascript:void(0);">{{ __('messages.dashboard_menu') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('messages.drivers') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="card-title">{{ __('messages.drivers') }}</div>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-danger d-none" id="delete-selected-btn">
                            <i
                                class="ri-delete-bin-line me-1 fw-medium align-middle"></i>{{ __('messages.delete_selected') }}
                            (<span id="selected-count">0</span>)
                        </button>

                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#create-driver-modal">
                            <i class="ri-add-line me-1 fw-medium align-middle"></i>{{ __('messages.add_driver_btn') }}
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <div class="col-12" id="custom-search-wrapper">
                            <div class="input-group">
                                <div class="input-group-text text-muted"> <i class="ri-search-line"></i> </div>
                                <input type="text" class="form-control" id="custom-search-input"
                                    placeholder="{{ __('messages.search_placeholder') }}">
                            </div>
                        </div>
                        <table id="drivers-table" class="table text-nowrap table-hover table-striped">
                            <thead>
                                <tr>
                                    <th scope="col" id="checkCol" class="no-sort"><input class="form-check-input"
                                            type="checkbox" id="selectAllDrivers" aria-label="Select All"></th>
                                    <th scope="col" id="driverCol">{{ __('messages.driver') }}</th>
                                    <th scope="col" id="percentageCol">{{ __('messages.default_percentage') }}</th>
                                    <th scope="col" id="rentalCol">{{ __('messages.default_rental_price') }}</th>
                                    <th scope="col" id="byCol">{{ __('messages.added_by') }}</th>
                                    <th scope="col" id="actionCol">{{ __('messages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <td id="checkResult"><input class="form-check-input" type="checkbox" id="checkboxResult"
                                        value="" aria-label="..."></td>
                                <td id="driverResult">test</td>
                                <td id="percentageResult">25%</td>
                                <td id="rentalResult">60$</td>
                                <td id="byResult">Ismail Merdjaoui</td>
                                <td id="actionResult">
                                    <div class="hstack gap-2 fs-15">
                                        <a aria-label="anchor" href="javascript:void(0);"
                                            class="btn btn-icon waves-effect waves-light btn-sm btn-success-light rounded-circle"><i
                                                class="ri-phone-line"></i></a>
                                        <a aria-label="anchor" href="javascript:void(0);"
                                            class="btn btn-icon waves-effect waves-light btn-sm btn-primary-light rounded-circle"><i
                                                class="ri-edit-line"></i></a>
                                        <a aria-label="anchor" href="javascript:void(0);"
                                            class="btn btn-icon btn-wave waves-effect waves-light btn-sm btn-danger-light rounded-circle"><i
                                                class="ri-delete-bin-line"></i></a>
                                    </div>
                                </td>
                            </tbody>
                        </table>
                        <!-- Pagination -->
                        <div class="col-12" id="tableFooterpagination">
                            <nav id="pagenums" aria-label="Page navigation">
                                <ul class="pagination mb-0">
                                    <li class="page-item">
                                        <a class="page-link" href="javascript:void(0);" aria-label="Previous">
                                            <span aria-hidden="true"><i class="bx bx-chevron-left"></i></span>
                                        </a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0);">1</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="javascript:void(0);" aria-label="Next">
                                            <span aria-hidden="true"><i class="bx bx-chevron-right"></i></span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="edit-driver-modal" tabindex="-1" aria-labelledby="editDriverModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDriverModalLabel">{{ __('messages.edit_driver') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-driver-form">
                        <div class="mb-3">
                            <label for="edit-driver-name" class="form-label">{{ __('messages.driver_name') }}</label>
                            <input type="text" class="form-control" id="edit-driver-name" name="full_name">
                        </div>
                        <div class="mb-3">
                            <label for="edit-driver-id" class="form-label">{{ __('messages.driver_id') }}</label>
                            <input type="text" class="form-control" id="edit-driver-id" name="driver_id">
                        </div>
                        <div class="mb-3">
                            <label for="edit-driver-phone" class="form-label">{{ __('messages.driver_phone') }}</label>
                            <input type="text" class="form-control" id="edit-driver-phone" name="phone_number">
                        </div>
                        <div class="mb-3">
                            <label for="edit-driver-ssn" class="form-label">{{ __('messages.driver_ssn') }}</label>
                            <input type="text" class="form-control" id="edit-driver-ssn" name="ssn">
                        </div>
                        <div class="mb-3">
                            <label for="edit-driver-license"
                                class="form-label">{{ __('messages.driver_license') }}</label>
                            <input type="text" class="form-control" id="edit-driver-license" name="license_number">
                        </div>
                        <div class="mb-3">
                            <label for="edit-driver-percentage"
                                class="form-label">{{ __('messages.driver_percentage') }}</label>
                            <input type="number" class="form-control" id="edit-driver-percentage"
                                name="default_percentage">
                        </div>
                        <div class="mb-3">
                            <label for="edit-driver-rental" class="form-label">{{ __('messages.driver_rental') }}</label>
                            <input type="number" class="form-control" id="edit-driver-rental"
                                name="default_rental_price">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="edit-driver-active" name="active">
                            <label class="form-check-label"
                                for="edit-driver-active">{{ __('messages.driver_active') }}</label>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('messages.save_changes') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Ensure no sorting arrow appears for no-sort class */
        th.no-sort::after {
            display: none !important;
        }
    </style>
@endsection

@section('scripts')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            const table = $('#drivers-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('drivers.data') }}',
                columns: [{
                        data: 'checkbox',
                        name: 'checkbox',
                        orderable: false, // Disable sorting for checkCol
                        searchable: false
                    },
                    {
                        data: 'driver_name',
                        name: 'driver_name',
                        orderable: false
                    },
                    {
                        data: 'default_percentage',
                        name: 'default_percentage',
                        orderable: false
                    },
                    {
                        data: 'default_rental_price',
                        name: 'default_rental_price',
                        orderable: false
                    },
                    {
                        data: 'added_by_name',
                        name: 'added_by_name',
                        orderable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                dom: 't', // Remove default search and pagination
            });

            // Custom search
            $('#custom-search-input').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Custom pagination
            $('#tableFooterpagination').on('click', '.page-link', function(e) {
                e.preventDefault();
                const pageLink = $(this);
                if (pageLink.attr('aria-label') === 'Previous') {
                    table.page('previous').draw('page');
                } else if (pageLink.attr('aria-label') === 'Next') {
                    table.page('next').draw('page');
                } else {
                    const page = parseInt(pageLink.text());
                    if (!isNaN(page)) {
                        table.page(page - 1).draw('page');
                    }
                }
            });

            // Select all checkboxes
            $('#selectAllDrivers').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('.select-driver-checkbox').prop('checked', isChecked);
                toggleDeleteSelectedButton();
            });

            // Toggle delete button visibility
            $('#drivers-table').on('change', '.select-driver-checkbox', function() {
                toggleDeleteSelectedButton();
            });

            function toggleDeleteSelectedButton() {
                const selectedCount = $('.select-driver-checkbox:checked').length;
                $('#selected-count').text(selectedCount);
                if (selectedCount > 0) {
                    $('#delete-selected-btn').removeClass('d-none');
                } else {
                    $('#delete-selected-btn').addClass('d-none');
                }
            }

            // Edit button functionality
            $('#drivers-table').on('click', '.edit-driver-btn', function() {
                const driverId = $(this).data('id');
                $.get(`{{ url('drivers') }}/${driverId}/edit`, function(data) {
                    // Populate modal with driver data
                    $('#edit-driver-name').val(data.full_name);
                    $('#edit-driver-id').val(data.driver_id);
                    $('#edit-driver-phone').val(data.phone_number);
                    $('#edit-driver-ssn').val(data.ssn);
                    $('#edit-driver-license').val(data.license_number);
                    $('#edit-driver-percentage').val(data.default_percentage);
                    $('#edit-driver-rental').val(data.default_rental_price);
                    $('#edit-driver-active').prop('checked', data.active);

                    // Show the modal
                    $('#edit-driver-modal').modal('show');
                });
            });

            // Delete button functionality
            $('#drivers-table').on('click', '.delete-driver-btn', function() {
                const driverId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ url('drivers') }}/${driverId}`,
                            type: 'DELETE',
                            success: function(response) {
                                Swal.fire('Deleted!', response.message, 'success');
                                table.ajax.reload();
                            },
                            error: function() {
                                Swal.fire('Error!',
                                    'There was an error deleting the driver.',
                                    'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
