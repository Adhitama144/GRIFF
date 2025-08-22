@extends('layouts.template-dashboard')

@section('title', 'Session')

@section('content')
@if (session('success'))
<div class="mb-3 alert alert-success">
    {{ session('success') }}
</div>
@endif
@if (session('error'))
<div class="mb-3 alert alert-danger">
    {{ session('error') }}
</div>
@endif

<!-- Modal Create New Session -->
<div class="modal fade" id="CreateNewSession" tabindex="-1" role="dialog" aria-labelledby="CreateNewSession" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="NewModalLabel">Create New Session</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('session.create') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="name">Session Name</label>
                        <input class="form-control" type="text" name="name" id="name" placeholder="Enter Session Name" required>
                    </div>
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input class="form-control" type="text" name="location" id="location" placeholder="Enter Location" required>
                    </div>
                    <div class="form-group">
                        <label for="room">Room</label>
                        <input class="form-control" type="text" name="room" id="room" placeholder="Enter Room" required>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input class="form-control" type="number" min="1" name="quantity" id="quantity" placeholder="Enter Quantity" required>
                    </div>
                    <label class="form-label">Start Date & Time</label>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <input class="form-control" type="date" name="start_date" id="start_date">
                        </div>
                        <div class="col">
                            <input class="form-control" type="time" name="start_time" id="start_time">
                        </div>
                    </div>
                    <label class="form-label">End Date & Time</label>
                    <div class="row g-2 mb-4">
                        <div class="col">
                            <input class="form-control" type="date" name="end_date" id="end_date">
                        </div>
                        <div class="col">
                            <input class="form-control" type="time" name="end_time" id="end_time">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Poster</label>
                        <input class="form-control-file" type="file" name="poster" required accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Create</button>
                        <button class="btn btn-secondary ml-2" type="button" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Poster Session -->
<div class="modal fade" id="PosterSessionModal" tabindex="-1" role="dialog" aria-labelledby="PosterSessionModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="PosterModalLabel">Poster Session</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="" alt="" id="poster" class="img-fluid" loading="lazy">
            </div>
        </div>
    </div>
</div>

<!-- Modal Create Edit Session -->
<div class="modal fade" id="EditSessionModal" tabindex="-1" role="dialog" aria-labelledby="EditSessionModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditModalLabel">Edit Session</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('session.update') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="edit_id" id="edit_id">
                    <div class="form-group">
                        <label for="name">Session Name</label>
                        <input class="form-control" type="text" name="edit_name" id="edit_name" placeholder="Enter Session Name" required>
                    </div>
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input class="form-control" type="text" name="edit_location" id="edit_location" placeholder="Enter Location" required>
                    </div>
                    <div class="form-group">
                        <label for="room">Room</label>
                        <input class="form-control" type="text" name="edit_room" id="edit_room" placeholder="Enter Room" required>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input class="form-control" type="number" min="1" name="edit_quantity" id="edit_quantity" placeholder="Enter Quantity" required>
                    </div>
                    <label class="form-label">Start Date & Time</label>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <input class="form-control" type="date" name="edit_start_date" id="edit_start_date">
                        </div>
                        <div class="col">
                            <input class="form-control" type="time" name="edit_start_time" id="edit_start_time">
                        </div>
                    </div>
                    <label class="form-label">End Date & Time</label>
                    <div class="row g-2 mb-4">
                        <div class="col">
                            <input class="form-control" type="date" name="edit_end_date" id="edit_end_date">
                        </div>
                        <div class="col">
                            <input class="form-control" type="time" name="edit_end_time" id="edit_end_time">
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label>Status</label>
                        <select class="form-control" name="edit_status" id="edit_status" required>
                            <option value="active">Active</option>
                            <option value="non_active">Non Active</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Poster (Optional)</label>
                        <input class="form-control-file" type="file" name="edit_poster" accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Update</button>
                        <button class="btn btn-secondary ml-2" type="button" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Delete Session -->
<div class="modal fade" id="DeleteSessionModal" tabindex="-1" role="dialog" aria-labelledby="DeleteSessionModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DeleteModalLabel">Delete Session</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure want to delete this session?</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <form action="{{ route('session.delete') }}" method="post">
                    @csrf
                    <input type="hidden" name="delete_id" id="delete_id">
                    <button class="btn btn-danger" type="submit">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-end">
            <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#CreateNewSession">Create New Session</button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="session-table" class="table table-bordered table-striped mg-b-0">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAME</th>
                        <th>LOCATION</th>
                        <th>ROOM</th>
                        <th>QUANTITY</th>
                        <th>START TIME</th>
                        <th>END TIME</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(function() {
        $('#session-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('session.data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'location',
                    name: 'location'
                },
                {
                    data: 'room',
                    name: 'room'
                },
                {
                    data: 'qty',
                    name: 'qty'
                },
                {
                    data: 'start_time',
                    name: 'start_time'
                },
                {
                    data: 'end_time',
                    name: 'end_time'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'id',
                    visible: false,
                    searchable: false
                }
            ]

        });
    });

    $(document).on('click', '[data-target="#PosterSessionModal"]', function() {
        let id = $(this).data('id');
        $('#poster').attr('src', `${id}`);
        $('#PosterSessionModal').modal('show');
    });

    $(document).on('click', '[data-target="#EditSessionModal"]', function() {
        let id = $(this).data('id');

        $('#EditSessionModal form').hide();
        if (!$('#EditSessionModal .loading-spinner').length) {
            $('#EditSessionModal .modal-body').prepend(`
            <div class="loading-spinner text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2 mb-0">Memuat data...</p>
            </div>
        `);
        } else {
            $('#EditSessionModal .loading-spinner').show();
        }

        $('#EditSessionModal').modal('show');

        $.get(`/session/data/${id}`, function(data) {
            $('#edit_id').val(data.id);
            $('#edit_name').val(data.name);
            $('#edit_location').val(data.location);
            $('#edit_room').val(data.room);
            $('#edit_quantity').val(data.qty);
            $('#edit_start_date').val(data.start_time.split('T')[0]);
            $('#edit_start_time').val(data.start_time.split('T')[1].substring(0, 5));
            $('#edit_end_date').val(data.end_time.split('T')[0]);
            $('#edit_end_time').val(data.end_time.split('T')[1].substring(0, 5));
            $('#edit_status').val(data.status);
            $('#EditSessionModal .loading-spinner').hide();
            $('#EditSessionModal form').fadeIn();
        });
    });

    $(document).on('click', '[data-target="#DeleteSessionModal"]', function() {
        let id = $(this).data('id');
        $('#delete_id').val(id);
    });
</script>
@endsection