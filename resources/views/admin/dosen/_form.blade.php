@php $d = $dosen ?? null; @endphp

<label for="nidn">NIDN</label>
<input id="nidn" name="nidn" value="{{ old('nidn', $d?->nidn) }}" class="{{ $errors->has('nidn') ? 'salah' : '' }}">
@error('nidn') <div class="galat">{{ $message }}</div> @enderror

<label for="nama">Nama</label>
<input id="nama" name="nama" value="{{ old('nama', $d?->nama) }}" class="{{ $errors->has('nama') ? 'salah' : '' }}">
@error('nama') <div class="galat">{{ $message }}</div> @enderror
