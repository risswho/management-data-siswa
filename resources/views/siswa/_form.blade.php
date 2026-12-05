@php($siswa = $siswa ?? null)
@php($jenisKelamin = old('jenis_kelamin', $siswa?->jenis_kelamin))

<div>
    <label for="nomor_induk">Nomor Induk</label>
    <input type="text" id="nomor_induk" name="nomor_induk"
        value="{{ old('nomor_induk', $siswa?->nomor_induk) }}" required>

    @error('nomor_induk')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="nama_lengkap">Nama Lengkap</label>
    <input type="text" id="nama_lengkap" name="nama_lengkap"
        value="{{ old('nama_lengkap', $siswa?->nama_lengkap) }}" required>

    @error('nama_lengkap')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<fieldset>
    <legend>Jenis Kelamin</legend>

    <label>
        <input type="radio" name="jenis_kelamin" value="L" @checked($jenisKelamin === 'L') required>
        Laki-laki
    </label>

    <label>
        <input type="radio" name="jenis_kelamin" value="P" @checked($jenisKelamin === 'P') required>
        Perempuan
    </label>

    @error('jenis_kelamin')
        <p>{{ $message }}</p>
    @enderror
</fieldset>

<br>

<div>
    <label for="tempat_lahir">Tempat Lahir</label>
    <input type="text" id="tempat_lahir" name="tempat_lahir"
        value="{{ old('tempat_lahir', $siswa?->tempat_lahir) }}" required>

    @error('tempat_lahir')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="tanggal_lahir">Tanggal Lahir</label>
    <input type="date" id="tanggal_lahir" name="tanggal_lahir"
        value="{{ old('tanggal_lahir', $siswa?->tanggal_lahir?->format('Y-m-d')) }}" required>

    @error('tanggal_lahir')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat" rows="4" required>{{ old('alamat', $siswa?->alamat) }}</textarea>

    @error('alamat')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="nomor_telepon">Nomor Telepon</label>
    <input type="text" id="nomor_telepon" name="nomor_telepon"
        value="{{ old('nomor_telepon', $siswa?->nomor_telepon) }}" required>
        
    @error('nomor_telepon')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="email">Email</label>
    <input type="email" id="email" name="email"
        value="{{ old('email', $siswa?->email) }}" required>
        
    @error('email')
        <p>{{ $message }}</p>
    @enderror
</div>
