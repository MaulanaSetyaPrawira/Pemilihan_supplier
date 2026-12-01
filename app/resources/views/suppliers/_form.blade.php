<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="kode_supplier" class="form-label fw-semibold">Kode Supplier <span class="text-danger">*</span></label>
        <input type="text"
               id="kode_supplier"
               name="kode_supplier"
               value="{{ old('kode_supplier', $supplier->kode_supplier ?? '') }}"
               class="form-control @error('kode_supplier') is-invalid @enderror"
               placeholder="S26"
               maxlength="10"
               required>
        @error('kode_supplier')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-8">
        <label for="nama_supplier" class="form-label fw-semibold">Nama Supplier / Gudang <span class="text-danger">*</span></label>
        <input type="text"
               id="nama_supplier"
               name="nama_supplier"
               value="{{ old('nama_supplier', $supplier->nama_supplier ?? '') }}"
               class="form-control @error('nama_supplier') is-invalid @enderror"
               placeholder="Nama gudang atau perusahaan supplier"
               required>
        @error('nama_supplier')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="no_telepon" class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
        <input type="text"
               id="no_telepon"
               name="no_telepon"
               value="{{ old('no_telepon', $supplier->no_telepon ?? '') }}"
               class="form-control @error('no_telepon') is-invalid @enderror"
               placeholder="+62 812-xxxx-xxxx"
               required>
        @error('no_telepon')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="status" class="form-label fw-semibold">Status Operasional <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="aktif" @selected(old('status', $supplier->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $supplier->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label fw-semibold">Alamat Gudang <span class="text-danger">*</span></label>
        <input type="text"
               id="alamat"
               name="alamat"
               value="{{ old('alamat', $supplier->alamat ?? '') }}"
               class="form-control @error('alamat') is-invalid @enderror"
               placeholder="Alamat lengkap gudang Muara Baru"
               required>
        @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold d-block">Ketersediaan Jenis Ikan <span class="text-danger">*</span></label>
        @php
            $selectedIkans = old('jenis_ikan_ids', isset($supplier) ? $supplier->jenisIkans->pluck('id')->all() : []);
        @endphp
        <div class="row g-2 p-3 border rounded bg-light">
            @foreach ($jenisIkans as $ikan)
                <div class="col-6 col-md-3">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="jenis_ikan_ids[]"
                               value="{{ $ikan->id }}"
                               id="ikan_{{ $ikan->id }}"
                               @checked(in_array($ikan->id, $selectedIkans))>
                        <label class="form-check-label" for="ikan_{{ $ikan->id }}">
                            {{ $ikan->nama_ikan }}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
        @error('jenis_ikan_ids')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
