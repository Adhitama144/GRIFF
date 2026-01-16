<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumpulan Film Lomba</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .preview-container {
            width: 100%;
            height: 300px;
            /* Tinggi maksimal area preview */
            border: 2px dashed #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            overflow: hidden;
            background-color: #f8f9fa;
            position: relative;
        }

        .preview-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: none;
            /* Sembunyikan default */
        }

        .preview-placeholder {
            color: #aaa;
            text-align: center;
        }
    </style>
</head>

<body class="bg-light py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0">Formulir Pengumpulan Film</h4>
                    </div>
                    <div class="card-body p-4">

                        {{-- Tampilkan pesan sukses jika ada --}}
                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                        @endif

                        <form action="{{ route('film.submission.post') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="title" class="form-label">Judul Film <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Masukkan judul film">
                                    @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="team_name" class="form-label">Nama Tim <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('team_name') is-invalid @enderror" id="team_name" name="team_name" value="{{ old('team_name') }}" placeholder="Nama tim produksi">
                                    @error('team_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="members" class="form-label">Anggota Tim <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('members') is-invalid @enderror" id="members" name="members" value="{{ old('members') }}" placeholder="Contoh: Budi (Sutradara), Ani (Editor)...">
                                    <div class="form-text">Pisahkan nama dengan koma.</div>
                                    @error('members')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label">Sinopsis / Deskripsi <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Jelaskan secara singkat tentang film ini">{{ old('description') }}</textarea>
                                    @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="trailer_url" class="form-label">Link Trailer (YouTube/Drive) <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control @error('trailer_url') is-invalid @enderror" id="trailer_url" name="trailer_url" value="{{ old('trailer_url') }}" placeholder="https://...">
                                    @error('trailer_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="poster" class="form-label">Upload Poster <span class="text-danger">*</span></label>

                                    <div class="preview-container mb-3" onclick="document.getElementById('poster').click()" style="cursor: pointer;">
                                        <div class="preview-placeholder" id="placeholder-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-image mb-2" viewBox="0 0 16 16">
                                                <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0" />
                                                <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12" />
                                            </svg>
                                            <br>
                                            Klik untuk pilih gambar
                                        </div>
                                        <img id="poster-preview" src="#" alt="Poster Preview">
                                    </div>

                                    <input type="file" class="form-control @error('poster') is-invalid @enderror" id="poster" name="poster" accept="image/png, image/jpeg, image/webp" onchange="previewImage(event)">
                                    <div class="form-text">Format: JPG, PNG, WEBP. Maks 2MB.</div>
                                    @error('poster')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Kumpulkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function previewImage(event) {
            var input = event.target;
            var preview = document.getElementById('poster-preview');
            var placeholder = document.getElementById('placeholder-text');

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block'; // Tampilkan gambar
                    placeholder.style.display = 'none'; // Sembunyikan placeholder text
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                // Reset jika user membatalkan pilihan
                preview.src = '#';
                preview.style.display = 'none';
                placeholder.style.display = 'block';
            }
        }
    </script>

</body>

</html>