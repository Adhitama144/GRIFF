@extends('layouts.template-dashboard')

@section('title', 'Film')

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

<!-- Modal Create New Film -->
<div class="modal fade" id="CreateNewFilm" tabindex="-1" role="dialog" aria-labelledby="CreateNewFilm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Film</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('film.create') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Title</label>
                        <input class="form-control" type="text" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input class="form-control" type="text" name="description" required>
                    </div>
                    <div class="form-group">
                        <label>Poster</label>
                        <input class="form-control-file" type="file" name="poster" required accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
                    </div>
                    <div class="form-group mb-3">
                        <label>Session</label>
                        <select class="form-control" name="session_id" id="session_id">
                            @foreach ($sessions as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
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

<!-- Modal Edit Film -->
<div class="modal fade" id="EditFilmModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Film</h5> <button class="close" type="button" data-dismiss="modal"> <span>&times;</span> </button>
            </div>
            <div class="modal-body">
                <div class="loading-spinner text-center py-4" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Memuat data...</p>
                </div>

                <form method="post" action="{{ route('film.update') }}">
                    @csrf
                    <div class="form-group">
                        <label>Title</label>
                        <input class="form-control" type="text" name="edit_title" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input class="form-control" type="text" name="edit_description" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Session</label>
                        <select class="form-control" name="edit_session_id" id="edit_session_id">
                            @foreach ($sessions as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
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

<!-- Modal Delete Film -->
<div class="modal fade" id="DeleteFilmModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Film</h5>
                <button class="close" type="button" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure want to delete this film?
            </div>
            <div class="modal-footer">
                <form action="{{ route('film.delete') }}" method="post">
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
            <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#CreateNewFilm">Create New Film</button>
        </div>
    </div>
    <div class="card-body">

    </div>
</div>

<script>
    $(document).on('click', '[data-target="#EditFilmModal"]', function() {
        let id = $(this).data('id');

        $('#EditFilmModal form').hide();
        $('.loading-spinner').show();

        $('#EditFilmModal').modal('show');

        $.get(`/film/data/${id}`, function(data) {
            $('#edit_id').val(data.id);
            $('#edit_title').val(data.title);
            $('#edit_description').val(data.description);

            $('.loading-spinner').hide();
            $('#EditUserModal form').fadeIn();
        });
    });

    $(document).on('click', '[data-target="#DeleteFilmModal"]', function() {
        $('#delete_id').val($(this).data('id'));
    });
</script>
@endsection