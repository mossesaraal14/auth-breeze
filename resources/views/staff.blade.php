<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Staff Test</title>
</head>
<body>
    <h1>Selamat datang di Halaman Staff</h1>
    
    <p>Halo, {{ Auth::user()->name }}</p>

    <!-- Tombol Logout -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">
            Logout
        </button>
    </form>
</body>
</html>