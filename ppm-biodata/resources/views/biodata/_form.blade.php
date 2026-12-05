@csrf
@if ($method !== 'POST') @method($method) @endif

<div class="grid2">
    <div class="field">
        <label class="lbl" for="nim">NIM</label>
        <input class="in @error('nim') err @enderror" id="nim" name="nim" inputmode="numeric" maxlength="20"
               value="{{ old('nim', $biodata->nim) }}" placeholder="Nomor Induk Mahasiswa">
        @error('nim') <span class="msg">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label class="lbl" for="nama_lengkap">Nama lengkap</label>
        <input class="in @error('nama_lengkap') err @enderror" id="nama_lengkap" name="nama_lengkap" maxlength="100"
               value="{{ old('nama_lengkap', $biodata->nama_lengkap) }}" placeholder="Sesuai KTP">
        @error('nama_lengkap') <span class="msg">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label class="lbl" for="program_studi">Program studi</label>
        <select class="in @error('program_studi') err @enderror" id="program_studi" name="program_studi">
            <option value="">— Pilih program studi —</option>
            @foreach (\App\Models\Biodata::PRODI as $kode => $nama)
                <option value="{{ $kode }}" @selected(old('program_studi', $biodata->program_studi) === $kode)>{{ $nama }} ({{ $kode }})</option>
            @endforeach
        </select>
        @error('program_studi') <span class="msg">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <span class="lbl">Jenis kelamin</span>
        <div class="radios">
            <label><input type="radio" name="jenis_kelamin" value="L" @checked(old('jenis_kelamin', $biodata->jenis_kelamin) === 'L')> Laki-laki</label>
            <label><input type="radio" name="jenis_kelamin" value="P" @checked(old('jenis_kelamin', $biodata->jenis_kelamin) === 'P')> Perempuan</label>
        </div>
        @error('jenis_kelamin') <span class="msg">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label class="lbl" for="tanggal_lahir">Tanggal lahir</label>
        <input class="in @error('tanggal_lahir') err @enderror" id="tanggal_lahir" name="tanggal_lahir" type="date"
               value="{{ old('tanggal_lahir', $biodata->tanggal_lahir?->format('Y-m-d')) }}">
        @error('tanggal_lahir') <span class="msg">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label class="lbl" for="no_hp">Nomor HP</label>
        <input class="in @error('no_hp') err @enderror" id="no_hp" name="no_hp" inputmode="tel" maxlength="15"
               value="{{ old('no_hp', $biodata->no_hp) }}" placeholder="08xxxxxxxxxx">
        @error('no_hp') <span class="msg">{{ $message }}</span> @enderror
    </div>
</div>

<div class="field">
    <label class="lbl" for="alamat">Alamat</label>
    <textarea class="in @error('alamat') err @enderror" id="alamat" name="alamat" placeholder="Jalan, kelurahan, kota">{{ old('alamat', $biodata->alamat) }}</textarea>
    @error('alamat') <span class="msg">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label class="lbl" for="foto">Foto profil</label>
    <div class="drop">
        @if ($biodata->foto_url)
            <img class="av av-lg" src="{{ $biodata->foto_url }}" alt="Foto saat ini">
            <span class="cap">Foto saat ini. Pilih berkas baru untuk menggantinya.</span>
        @endif
        <input class="@error('foto') err @enderror" id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
        <span class="cap">JPG, JPEG, atau PNG, maksimal 2 MB.</span>
    </div>
    @error('foto') <span class="msg">{{ $message }}</span> @enderror
</div>

<div class="foot">
    <a class="btn btn-secondary" href="{{ route('biodata.index') }}">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan biodata</button>
</div>
