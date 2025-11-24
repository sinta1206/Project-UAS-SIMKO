<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - SIMKO</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- css custom di public/asset/css -->
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}">
</head>
<body>

    <!-- include sidebar -->
    @include('components.sidebar')

    <div class="main-content">
        <div class="px-4 pt-4">
             @include('components.navbar')
        </div>

        <div class="container-fluid px-4 pb-5">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT PERBAIKAN TOMBOL HAPUS (GLOBAL FIX) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mencari semua elemen yang berpotensi menjadi tombol hapus
            // Kita targetkan tombol di dalam form, atau yang memiliki class text-danger/btn-danger
            var deleteElements = document.querySelectorAll('form button, .btn-danger, .text-danger, form');

            deleteElements.forEach(function(element) {
                element.addEventListener('click', function(e) {
                    // Stop Propagation adalah kuncinya.
                    // Ini mencegah klik "naik" ke elemen pembungkus (seperti baris tabel <tr>)
                    e.stopPropagation();
                });
            });
        });
    </script>

</body>
</html>
