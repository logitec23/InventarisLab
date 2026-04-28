{{-- resources/views/admin/barang/form.blade.php --}}
{{-- Di-include oleh create.blade.php dan edit.blade.php --}}

@if($errors->any())
    @foreach($errors->all() as $error)
        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
            <i class="ti ti-alert-circle me-1"></i>{{ $error }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endforeach
@endif

<div class="row g-4">

    {{-- Kolom Kiri --}}
    <div class="col-md-8">

        {{-- Informasi Dasar --}}
        <div class="card border shadow-none mb-4">
            <div class="card-header bg-light py-2">
                <h6 class="mb-0 text-muted"><i class="ti ti-info-circle me-1"></i>Informasi Dasar</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control"
                            value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
                            placeholder="Masukkan nama barang..." required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
                        <input type="text" name="jenis" class="form-control"
                            value="{{ old('jenis', $barang->jenis ?? '') }}"
                            placeholder="Contoh: Alat Ukur" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="id_kategori" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}"
                                    {{ old('id_kategori', $barang->id_kategori ?? '') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                            placeholder="Deskripsi singkat tentang barang...">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Lokasi & Denda --}}
        <div class="card border shadow-none mb-4">
            <div class="card-header bg-light py-2">
                <h6 class="mb-0 text-muted"><i class="ti ti-map-pin me-1"></i>Detail Tambahan</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi" class="form-control"
                            value="{{ old('lokasi', $barang->lokasi ?? '') }}"
                            placeholder="Contoh: Rak A-2, Lemari B">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Denda per Hari <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="denda" class="form-control"
                                value="{{ old('denda', $barang->denda ?? 0) }}"
                                min="0" step="500" required>
                        </div>
                        <div class="form-text">Denda yang dikenakan per hari keterlambatan.</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Kolom Kanan --}}
    <div class="col-md-4">

        {{-- Stok & Kondisi --}}
        <div class="card border shadow-none mb-4">
            <div class="card-header bg-light py-2">
                <h6 class="mb-0 text-muted"><i class="ti ti-stack me-1"></i>Stok & Kondisi</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Stok <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah" class="form-control"
                        value="{{ old('jumlah', $barang->jumlah ?? 0) }}"
                        min="0" required>
                    @isset($barang)
                        <div class="form-text">Stok awal: <strong>{{ $barang->jumlah_awal }}</strong> unit.</div>
                    @endisset
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                    <select name="kondisi" class="form-select" required>
                        @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                            <option value="{{ $k }}"
                                {{ old('kondisi', $barang->kondisi ?? 'Baik') == $k ? 'selected' : '' }}>
                                {{ $k }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Foto --}}
        <div class="card border shadow-none">
            <div class="card-header bg-light py-2">
                <h6 class="mb-0 text-muted"><i class="ti ti-photo me-1"></i>Foto Barang</h6>
            </div>
            <div class="card-body text-center">
                <div id="fotoPreviewWrap" class="mb-3 {{ isset($barang) && $barang->foto ? '' : 'd-none' }}">
                    <img id="fotoPreview"
                        src="{{ isset($barang) && $barang->foto ? asset('storage/'.$barang->foto) : '' }}"
                        class="img-fluid rounded" style="max-height: 180px; object-fit: cover;" alt="Preview">
                </div>
                <label for="fotoInput" class="btn btn-outline-primary btn-sm w-100">
                    <i class="ti ti-upload me-1"></i>
                    {{ isset($barang) && $barang->foto ? 'Ganti Foto' : 'Pilih Foto' }}
                </label>
                <input type="file" id="fotoInput" name="foto" class="d-none" accept="image/*">
                <div class="form-text mt-2">Maks. 2MB, format JPG/PNG.</div>
            </div>
        </div>

    </div>
</div>

@push('script')
<script>
document.getElementById('fotoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('fotoPreview').src = e.target.result;
        document.getElementById('fotoPreviewWrap').classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
</script>
@endpush