@php $mk = $mataKuliah ?? null; @endphp

<label for="kode">Kode</label>
<input id="kode" name="kode" value="{{ old('kode', $mk?->kode) }}" class="{{ $errors->has('kode') ? 'salah' : '' }}" placeholder="Contoh: IF501">
@error('kode') <div class="galat">{{ $message }}</div> @enderror

<label for="nama">Nama</label>
<input id="nama" name="nama" value="{{ old('nama', $mk?->nama) }}" class="{{ $errors->has('nama') ? 'salah' : '' }}">
@error('nama') <div class="galat">{{ $message }}</div> @enderror

<label for="sks">SKS</label>
<input id="sks" name="sks" type="number" min="1" max="6" value="{{ old('sks', $mk?->sks) }}" class="{{ $errors->has('sks') ? 'salah' : '' }}">
@error('sks') <div class="galat">{{ $message }}</div> @enderror
