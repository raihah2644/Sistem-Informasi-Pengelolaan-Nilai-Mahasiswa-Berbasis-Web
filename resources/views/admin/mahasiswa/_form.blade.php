@php $m = $mahasiswa ?? null; @endphp

<label for="nim">NIM</label>
<input id="nim" name="nim" value="{{ old('nim', $m?->nim) }}" class="{{ $errors->has('nim') ? 'salah' : '' }}">
@error('nim') <div class="galat">{{ $message }}</div> @enderror

<label for="nama">Nama</label>
<input id="nama" name="nama" value="{{ old('nama', $m?->nama) }}" class="{{ $errors->has('nama') ? 'salah' : '' }}">
@error('nama') <div class="galat">{{ $message }}</div> @enderror

<label for="prodi">Program studi</label>
<input id="prodi" name="prodi" value="{{ old('prodi', $m?->prodi) }}" class="{{ $errors->has('prodi') ? 'salah' : '' }}">
@error('prodi') <div class="galat">{{ $message }}</div> @enderror

<label for="angkatan">Angkatan</label>
<input id="angkatan" name="angkatan" type="number" value="{{ old('angkatan', $m?->angkatan) }}" class="{{ $errors->has('angkatan') ? 'salah' : '' }}">
@error('angkatan') <div class="galat">{{ $message }}</div> @enderror
