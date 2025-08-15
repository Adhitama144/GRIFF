@extends('layouts.template-dashboard')

@section('title', 'User Checker')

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

<!-- Modal Create New User -->
<div class="modal fade" id="CreateNewUser" tabindex="-1" role="dialog" aria-labelledby="CreateNewUser" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New User Checker</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('user.create') }}">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control" type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input class="form-control" type="text" name="whatsapp" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input class="form-control" type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <input id="password" class="form-control" type="password" name="password" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', 'password-icon')">
                                    <i id="password-icon" class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                        function togglePassword(inputId, iconId) {
                            const input = document.getElementById(inputId);
                            const icon = document.getElementById(iconId);

                            if (input.type === "password") {
                                input.type = "text";
                                icon.classList.remove("fa-eye");
                                icon.classList.add("fa-eye-slash");
                            } else {
                                input.type = "password";
                                icon.classList.remove("fa-eye-slash");
                                icon.classList.add("fa-eye");
                            }
                        }
                    </script>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Create</button>
                        <button class="btn btn-secondary ml-2" type="button" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="EditUserModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5> <button class="close" type="button" data-dismiss="modal"> <span>&times;</span> </button>
            </div>
            <div class="modal-body">
                <div class="loading-spinner text-center py-4" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Memuat data...</p>
                </div>

                <form method="post" action="{{ route('user.update') }}">
                    @csrf
                    <input type="hidden" name="edit_id" id="edit_id">
                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control" type="text" name="edit_name" id="edit_name" required>
                    </div>
                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input class="form-control" type="text" name="edit_whatsapp" id="edit_whatsapp" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input class="form-control" type="email" name="edit_email" id="edit_email" required>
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

<!-- Modal Delete User -->
<div class="modal fade" id="DeleteUserModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete User</h5>
                <button class="close" type="button" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure want to delete this user?
            </div>
            <div class="modal-footer">
                <form action="{{ route('user.delete') }}" method="post">
                    @csrf
                    <input type="hidden" name="delete_id" id="delete_id">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" type="submit">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-end">
            <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#CreateNewUser">Create New User Checker</button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="user-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAME</th>
                        <th>WHATSAPP</th>
                        <th>EMAIL</th>
                        <th>ROLE</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<script>
    $(function() {
        $('#user-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('user.data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name'
                },
                {
                    data: 'whatsapp'
                },
                {
                    data: 'email'
                },
                {
                    data: 'role'
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });

    $(document).on('click', '[data-target="#EditUserModal"]', function() {
        let id = $(this).data('id');

        $('#EditUserModal form').hide();
        $('.loading-spinner').show();

        $('#EditUserModal').modal('show');

        $.get(`/user/data/${id}`, function(data) {
            $('#edit_id').val(data.id);
            $('#edit_name').val(data.name);
            $('#edit_whatsapp').val(data.whatsapp);
            $('#edit_email').val(data.email);
            $('#edit_role').val(data.role);

            $('.loading-spinner').hide();
            $('#EditUserModal form').fadeIn();
        });
    });

    $(document).on('click', '[data-target="#DeleteUserModal"]', function() {
        $('#delete_id').val($(this).data('id'));
    });
</script>
@endsection