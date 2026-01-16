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
<div class="modal fade" id="CreateNewFilm" tabindex="-1" role="dialog" aria-labelledby="CreateNewFilm"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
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
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="form-group mb-3">
                                <label>Session</label>
                                <select class="form-control" name="session_id" id="session_id">
                                    @foreach ($sessions as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Title</label>
                                <input class="form-control" type="text" name="title" required placeholder="Enter Title">
                            </div>
                            <div class="form-group">
                                <label>Trailer URL</label>
                                <input class="form-control" type="text" name="trailer_url" required
                                    placeholder="Enter Trailer URL">
                            </div>
                            <div class="form-group">
                                <label>Poster</label>
                                <input class="form-control-file" type="file" name="poster" required
                                    accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
                            </div>
                            <div class="form-group">
                                <label>Team Name</label>
                                <input class="form-control" type="text" name="team_name" required placeholder="Enter Team Name">
                            </div>
                            <div class="form-group">
                                <label>Member</label>
                                <input class="form-control" type="text" name="members" required placeholder="Enter Team Member">
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" id="description" name="description" required
                                    placeholder="Enter Description" rows="4"></textarea>
                            </div>
                        </div>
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
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Film</h5> <button class="close" type="button" data-dismiss="modal">
                    <span>&times;</span> </button>
            </div>
            <div class="modal-body">
                <div class="loading-spinner text-center py-2" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Memuat data...</p>
                </div>

                <form method="post" action="{{ route('film.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-lg-5">
                            <input type="hidden" id="edit_id" name="edit_id">
                            <div class="form-group mb-3">
                                <label>Session</label>
                                <select class="form-control" name="edit_session_id" id="edit_session_id">
                                    @foreach ($sessions as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Title</label>
                                <input class="form-control" type="text" id="edit_title" name="edit_title" required
                                    placeholder="Enter Title">
                            </div>
                            <div class="form-group">
                                <label>Trailer URL</label>
                                <input class="form-control" type="text" id="edit_trailer_url" name="edit_trailer_url"
                                    required placeholder="Enter Trailer URL">
                            </div>
                            <div class="form-group">
                                <label>Poster (Optional)</label>
                                <input class="form-control-file" type="file" name="edit_poster"
                                    accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
                            </div>
                            <div class="form-group">
                                <label>Team Name</label>
                                <input class="form-control" type="text" id="edit_team_name" name="edit_team_name" required placeholder="Enter Team Name">
                            </div>
                            <div class="form-group">
                                <label>Member</label>
                                <input class="form-control" type="text" id="edit_members" name="edit_members" required placeholder="Enter Team Member">
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" id="edit_description" name="edit_description" required
                                    placeholder="Enter Description" rows="4"></textarea>
                            </div>
                        </div>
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
            <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#CreateNewFilm">Create New
                Film</button>
        </div>
    </div>
    <div class="card-body px-4">
        <div class="mb-3">
            <input type="text" id="search" class="form-control" placeholder="Search...">
        </div>
        <div id="film-cards" class="row"></div>
        <div class="d-flex justify-content-center mt-3 ml-3" id="pagination"></div>
    </div>
</div>

<script>
    CKEDITOR.replace('description');
    CKEDITOR.replace('edit_description');

    let currentPage = 1;

    function formatIndo(datetime) {
        const date = new Date(datetime);

        const bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const day = String(date.getDate()).padStart(2, '0');
        const month = bulan[date.getMonth()];
        const year = date.getFullYear();
        const hour = String(date.getHours()).padStart(2, '0');
        const minute = String(date.getMinutes()).padStart(2, '0');

        return `${day} ${month} ${year} | ${hour}:${minute}`;
    }

    function loadFilms(page = 1, search = '') {
        $.get('/film/cards', {
            page: page,
            search: search
        }, function(data) {
            let cards = '';
            data.data.forEach(film => {
                cards += `
                <div class="col-12 col-md-6 col-lg-3 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body d-flex flex-column">
                            <span class="text-dark mb-3"><b>${film.session ? film.session.name : 'No Session'}</b></span>
                            <img class="card-img-top mb-3" src="${film.poster_url}" alt="${film.title}" style="width:100%;" loading="lazy">
                            <h6 class="mb-3 font-weight-bold text-primary">${film.title}</h6>
                            
                            <div class="mt-auto d-flex justify-content-end">
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#EditFilmModal" data-id="${film.id}" style="margin-right: 10px"><i class="fa fa-edit"></i></button>
                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#DeleteFilmModal" data-id="${film.id}"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            });

            $('#film-cards').html(cards);

            let pagination = '';
            if (data.last_page > 1) {
                for (let i = 1; i <= data.last_page; i++) {
                    pagination +=
                        `<button class="btn btn-sm btn-${i == data.current_page ? 'primary' : 'light'} mx-1" onclick="loadFilms(${i}, '${search}')">${i}</button>`;
                }
            }
            $('#pagination').html(pagination);
        });
    }

    loadFilms();

    $('#search').on('input', function() {
        let search = $(this).val();
        loadFilms(1, search);
    });

    $(document).on('click', '[data-target="#EditFilmModal"]', function() {
        let id = $(this).data('id');

        $('#EditFilmModal form').hide();
        $('.loading-spinner').show();

        $('#EditFilmModal').modal('show');

        $.get(`/film/data/${id}`, function(data) {
            $('#edit_id').val(data.id);
            $('#edit_title').val(data.title);
            CKEDITOR.instances.edit_description.setData(data.description);
            $('#edit_trailer_url').val(data.trailer_url);
            $('#edit_session_id').val(data.session_id);
            $('#edit_team_name').val(data.team_name);
            $('#edit_members').val(data.members);

            $('.loading-spinner').hide();
            $('#EditFilmModal form').fadeIn();
        });
    });

    $(document).on('click', '[data-target="#DeleteFilmModal"]', function() {
        $('#delete_id').val($(this).data('id'));
    });
</script>
@endsection