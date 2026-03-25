<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<link rel="icon" href="{{ asset('images/y.png') }}">
<link rel="stylesheet" href="{{ asset('css/dispen.css') }}">
</head>

<body>

<!-- HEADER -->
<div class="header">
    <img src="{{ asset('images/y.png') }}" alt="Logo E-Wallet">
    <h1>Si WALET</h1>
</div>

<!-- FORM -->
<div class="container">

<h2>Form Register</h2>
<hr>

@if ($errors->any())
<div class="error-box">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="/register">
    @csrf

    <div id="nisField" style="display:none;">
        <label>NIS</label>
        <input type="number" name="nis">
    </div>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Konfirmasi Password</label>
    <input type="password" name="password_confirmation" required>

    <label>Role</label>
    <select name="role" id="roleSelect" class="custom-select" required>
        <option value="" disabled selected>Pilih Role</option>
        <option value="admin">Admin</option>
        <option value="guru">Guru</option>
        <option value="siswa">Murid</option>
    </select>

    <div class="form-group" id="guruSelectBox" style="display:none;">
    <label>Pilih Guru</label>
    <select name="guru_id" class="custom-select">
        <option value="">-- Pilih Guru --</option>
        @foreach($gurus as $g)
            <option value="{{ $g->id }}">{{ $g->nama }}</option>
        @endforeach
    </select>
</div>

    <div class="klas">
        <button type="submit">Register</button>
    </div>
</form>

<script>

const roleSelect = document.getElementById('roleSelect');
const nisField = document.getElementById('nisField');
const guruSelectBox = document.getElementById('guruSelectBox'); // dropdown guru

roleSelect.addEventListener('change', function(){
    if(this.value === 'siswa'){
        nisField.style.display = 'block';
        guruSelectBox.style.display = 'none';
    } else if(this.value === 'guru'){
        guruSelectBox.style.display = 'block';
        nisField.style.display = 'none';
    } else {
        nisField.style.display = 'none';
        guruSelectBox.style.display = 'none';
    }
});
</script>
</body>
</html>