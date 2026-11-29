 <div class="row">
    <!-- Kolom 1 -->
    <div class="col-md-6">
        <div class="mb-3">
            <label for="no_induk" class="form-label fw-medium">No. Induk <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('no_induk') is-invalid @enderror" id="no_induk" name="no_induk" value="{{ old('no_induk', $guru->no_induk ?? '') }}" placeholder="Masukkan No. Induk" required>
            @error('no_induk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $guru->nama ?? '') }}" placeholder="Masukkan Nama Guru" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label fw-medium">Username <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $guru->username ?? '') }}" placeholder="Masukkan Username" required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-medium">Password {!! isset($guru) ? '<span class="text-muted fw-normal" style="font-size:12px;">(Biarkan kosong jika tidak diubah)</span>' : '<span class="text-danger">*</span>' !!}</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan Password" {{ isset($guru) ? '' : 'required' }}>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="gender" class="form-label fw-medium">Gender <span class="text-danger">*</span></label>
            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                <option value="" disabled selected>Pilih Gender</option>
                <option value="Laki-laki" {{ old('gender', $guru->gender ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('gender', $guru->gender ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Kolom 2 -->
    <div class="col-md-6">
        <div class="mb-3">
            <label for="status" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                <option value="" disabled selected>Pilih Status</option>
                <option value="PNS" {{ old('status', $guru->status ?? '') == 'PNS' ? 'selected' : '' }}>PNS</option>
                <option value="Honorer" {{ old('status', $guru->status ?? '') == 'Honorer' ? 'selected' : '' }}>Honorer</option>
                <option value="Kontrak" {{ old('status', $guru->status ?? '') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label fw-medium">No. Telepon <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $guru->telepon ?? '') }}" placeholder="08xxxxxxxx" required>
            @error('telepon')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label fw-medium">Alamat</label>
            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" placeholder="Masukkan Alamat Lengkap">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label fw-medium">Foto Profil <span class="text-muted fw-normal" style="font-size:12px;">(Opsional, Maks 2MB)</span></label>
            <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*">
            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            
            @if(isset($guru) && $guru->foto)
                <div class="mt-2">
                    <p class="mb-1" style="font-size: 13px;">Foto saat ini:</p>
                    <img src="{{ asset('uploads/guru/' . $guru->foto) }}" alt="Foto Guru" class="img-thumbnail" style="max-height: 100px;">
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12 text-end">
        <a href="{{ route('guru.index') }}" class="btn btn-secondary px-4 me-2"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        <button type="reset" class="btn btn-warning px-4 me-2 text-white"><i class="fas fa-undo me-1"></i> Reset</button>
        <button type="submit" class="btn btn-primary-custom px-4"><i class="fas fa-save me-1"></i> Simpan</button>
    </div>
</div>
