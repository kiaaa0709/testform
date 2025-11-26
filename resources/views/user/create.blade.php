<!DOCTYPE html>
<html>
<head>
    <title>Form User</title>
</head>
<body>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ route('user.store') }}" method="POST">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="name" placeholder="Masukkan nama"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" placeholder="Masukkan email"><br><br>

    <button type="submit" style="padding: 8px 15px; background: blue; color: white; border:none;">
        Simpan
    </button>
</form>

</body>
</html>
