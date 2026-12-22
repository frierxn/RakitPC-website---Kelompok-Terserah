<div class="row">
    {{-- Kolom Kiri: Data Utama --}}
    <div class="col-md-8">
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $produk->nama ?? '') }}" required placeholder="Contoh: Intel Core i5-13400F">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $produk->category_id ?? '') == $c->id)>{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', $produk->stok ?? '') }}" required min="0" placeholder="0">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga (Rp)</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="harga" class="form-control" value="{{ old('harga', $produk->harga ?? '') }}" required min="0" placeholder="3299000">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Spesifikasi (Opsional)</label>
            <textarea name="spek" class="form-control" rows="4" placeholder="Tuliskan spesifikasi singkat...">{{ old('spek', $produk->spek ?? '') }}</textarea>
        </div>
    </div>

    {{-- Kolom Kanan: Upload Gambar --}}
    <div class="col-md-4">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Gambar Produk</h3>
            </div>
            <div class="card-body text-center">
                {{-- Preview Gambar --}}
                <div class="mb-3">
                    @if($produk && $produk->img)
                        <img id="img-preview" src="{{ Storage::url($produk->img) }}" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                    @else
                        <img id="img-preview" src="https://placehold.co/300x200?text=Belum+Ada+Gambar" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                    @endif
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Pilih File</label>
                    <input type="file" name="img" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <small class="text-muted d-block mt-2">Maks. 2MB (JPG, PNG)</small>
                </div>
            </div>
        </div>
    </div>
</div>

<hr>

<div class="d-flex justify-content-between mt-3">
    <a href="{{ route('admin.produk.index') }}" class="btn btn-default">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan Produk
    </button>
</div>

{{-- Script untuk Preview Gambar sebelum diupload --}}
@push('js')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('img-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush