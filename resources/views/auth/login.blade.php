
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Management Siswa</title>
</head>
<body>

    <h1>Login Management Siswa</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('proses.login') }}" method="POST">
        @csrf

        <div>
            <label>Username</label>
            <input type="text" name="username"
                value="{{ old('username') }}" required>
        </div>

        <br>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
