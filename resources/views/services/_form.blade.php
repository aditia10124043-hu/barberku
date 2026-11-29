@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama Layanan</label>
    <input type="text" id="name" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $service->name ?? '') }}" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Harga (Rp)</label>
        <input type="number" id="price" name="price" min="0"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $service->price ?? '') }}" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="duration_minutes" class="form-label">Durasi (menit)</label>
        <input type="number" id="duration_minutes" name="duration_minutes" min="5"
               class="form-control @error('duration_minutes') is-invalid @enderror"
               value="{{ old('duration_minutes', $service->duration_minutes ?? 30) }}" required>
        @error('duration_minutes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn btn-dark">Simpan</button>
<a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Batal</a>
