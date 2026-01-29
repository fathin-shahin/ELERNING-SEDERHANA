<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Project Campus')</title>

    <!-- STYLE -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <div class="nav-left">
        <a href="/pendaftaran" class="brand">UAS PW</a>
    </div>

    <div class="nav-right">

        <a href="/pendaftaran" class="nav-link">Pendaftaran</a>

        @auth
            <a href="/dashboard" class="nav-link">Dashboard</a>

            <form action="/logout" method="GET" style="display:inline;margin-right:32px;">
                <button type="submit" class="nav-btn-danger">Logout</button>
            </form>
        @else
            <a href="/login" class="nav-link">Login Admin</a>
        @endauth

    </div>
</header>


    {{-- MAIN PAGE CONTENT --}}
    <main class="mt-8">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <div class="footer">
        © {{ date('Y') }} Sistem Pendaftaran Mahasiswa
    </div>

    {{-- SCRIPTS GLOBAL --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Konfirmasi hapus data mahasiswa
        document.addEventListener('DOMContentLoaded', function () {
            const deleteMhsLinks = document.querySelectorAll('.btn-delete-mhs');
            deleteMhsLinks.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    const nama = this.getAttribute('data-nama') || 'mahasiswa';

                    Swal.fire({
                        title: 'Hapus data?',
                        text: 'Data ' + nama + ' akan dihapus permanen. Lanjutkan?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e63946',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    });
                });
            });

            // Konfirmasi hapus artikel
            const deleteArtikelLinks = document.querySelectorAll('.btn-delete-artikel');
            deleteArtikelLinks.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    const judul = this.getAttribute('data-judul') || 'artikel';

                    Swal.fire({
                        title: 'Hapus artikel?',
                        text: 'Artikel "' + judul + '" akan dihapus permanen. Lanjutkan?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e63946',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    });
                });
            });
        });
    </script>

</body>
</html>
