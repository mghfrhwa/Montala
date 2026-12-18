<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit User — SITALANG</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/sitalang.css') }}">
</head>
<body>
<div style="max-width:480px;margin:40px auto;padding:0 20px;">
  <p class="eyebrow">Panel Admin</p>
  <h2>Edit User</h2>

  @if ($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('admin.users.update', $user->id_user) }}">
    @csrf
    @method('PUT')

    <div class="field">
      <label for="nama">Nama</label>
      <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}">
    </div>
    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}">
    </div>
    <div class="field">
      <label for="password">Password baru (kosongkan jika tidak diubah)</label>
      <input type="password" id="password" name="password">
    </div>
    <div class="field">
      <label for="role">Role</label>
      <select id="role" name="role" onchange="toggleRph(this.value)">
        <option value="KRPH" {{ old('role', $user->role) === 'KRPH' ? 'selected' : '' }}>KRPH / Asper</option>
        <option value="KPH" {{ old('role', $user->role) === 'KPH' ? 'selected' : '' }}>KPH</option>
        <option value="ADMIN" {{ old('role', $user->role) === 'ADMIN' ? 'selected' : '' }}>Admin</option>
      </select>
    </div>
    <div class="field" id="rphField">
      <label for="id_rph">Wilayah Kerja (RPH)</label>
      <select id="id_rph" name="id_rph">
        <option value="">— pilih RPH —</option>
        @foreach ($rphList as $rph)
          <option value="{{ $rph->id_rph }}" {{ old('id_rph', $user->id_rph) == $rph->id_rph ? 'selected' : '' }}>{{ $rph->nama_rph }}</option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label><input type="checkbox" name="status_aktif" value="1" {{ $user->status_aktif ? 'checked' : '' }}> Aktif</label>
    </div>

    <button class="btn-primary" type="submit">Update</button>
    <a href="{{ route('admin.users.index') }}">Batal</a>
  </form>
</div>

<script>
  function toggleRph(role) {
    document.getElementById('rphField').style.display = (role === 'KRPH') ? 'block' : 'none';
  }
  toggleRph(document.getElementById('role').value);
</script>
</body>
</html>