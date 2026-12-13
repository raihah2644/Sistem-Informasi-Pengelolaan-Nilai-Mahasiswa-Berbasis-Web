@php $p=$pengumuman??null; @endphp
<label for="judul">Judul</label><input id="judul" name="judul" maxlength="150" value="{{ old('judul',$p?->judul) }}">@error('judul')<div class="galat">{{ $message }}</div>@enderror
<label for="isi">Isi</label><textarea id="isi" name="isi" rows="6" style="width:100%;padding:10px;border:1px solid #CBD5E1;border-radius:8px;font:inherit">{{ old('isi',$p?->isi) }}</textarea>@error('isi')<div class="galat">{{ $message }}</div>@enderror
<label for="tanggal">Tanggal</label><input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal',$p?->tanggal?->format('Y-m-d')??now()->toDateString()) }}">@error('tanggal')<div class="galat">{{ $message }}</div>@enderror
