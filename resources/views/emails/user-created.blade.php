<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Akun Berhasil Dibuat</title>
</head>
<body>
    <h2>Halo, {{ $user->name }}</h2>
    <p>Akun Anda berhasil dibuat.</p>
    <p>Email: {{ $user->email }}</p>
</body>
</html>
