<div class="row g-4">
    <!-- Kolom Kiri -->
    <div class="col-md-6">
        <div class="mb-3">
            <label for="nis" class="form-label fw-medium text-dark"><i class="fas fa-id-card text-secondary me-1"></i> NIS <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-light @error('nis') is-invalid @enderror" id="nis" name="nis" value="{{ old('nis', $siswa->nis ?? '') }}" required placeholder="Masukkan Nomor Induk Siswa">
            @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label fw-medium text-dark"><i class="fas fa-user text-secondary me-1"></i> Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-light @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $siswa->nama ?? '') }}" required placeholder="Masukkan Nama Lengkap">
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label fw-medium text-dark"><i class="fas fa-at text-secondary me-1"></i> Username <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-light @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $siswa->username ?? '') }}" required placeholder="Buat Username">
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-medium text-dark"><i class="fas fa-lock text-secondary me-1"></i> Password {!! isset($siswa) ? '' : '<span class="text-danger">*</span>' !!}</label>
            <input type="password" class="form-control bg-light @error('password') is-invalid @enderror" id="password" name="password" {{ isset($siswa) ? '' : 'required' }} placeholder="{{ isset($siswa) ? 'Kosongkan jika tidak ingin mengubah password' : 'Buat Password (min. 6 karakter)' }}">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <!-- Kolom Kanan -->
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label fw-medium text-dark"><i class="fas fa-venus-mars text-secondary me-1"></i> Jenis Kelamin <span class="text-danger">*</span></label>
            <div class="d-flex gap-4 mt-2">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" id="genderL" value="Laki-laki" {{ old('gender', $siswa->gender ?? '') == 'Laki-laki' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="genderL">Laki-laki</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" id="genderP" value="Perempuan" {{ old('gender', $siswa->gender ?? '') == 'Perempuan' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="genderP">Perempuan</label>
                </div>
            </div>
            @error('gender') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="kelas" class="form-label fw-medium text-dark"><i class="fas fa-chalkboard text-secondary me-1"></i> Kelas <span class="text-danger">*</span></label>
            <select class="form-select bg-light @error('kelas') is-invalid @enderror" id="kelas" name="kelas" required>
                <option value="">-- Pilih Kelas --</option>
                @php $kelasTerpilih = old('kelas', $siswa->kelas ?? ''); @endphp
                @foreach($kelases as $nama)
                    <option value="{{ $nama }}" @selected($kelasTerpilih === $nama)>{{ $nama }}</option>
                @endforeach
                @if($kelasTerpilih && !$kelases->contains($kelasTerpilih))
                    <option value="{{ $kelasTerpilih }}" selected>{{ $kelasTerpilih }} (belum ada di Data Kelas)</option>
                @endif
            </select>
            @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label fw-medium text-dark"><i class="fas fa-phone-alt text-secondary me-1"></i> Telepon <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-light @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $siswa->telepon ?? '') }}" required placeholder="Contoh: 08123456789">
            @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label fw-medium text-dark"><i class="fas fa-image text-secondary me-1"></i> Foto Profil</label>
            <input type="file" class="form-control bg-light @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*">
            <div class="form-text">Format: JPG, JPEG, PNG. Maks: 2MB.</div>
            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            
            @if(isset($siswa) && $siswa->foto)
                <div class="mt-3 p-2 border rounded d-inline-block bg-white shadow-sm">
                    <img src="{{ asset('uploads/siswa/' . $siswa->foto) }}" alt="Foto Siswa" width="100" class="rounded object-fit-cover" style="height: 100px;">
                </div>
            @endif
        </div>
    </div>
</div>
