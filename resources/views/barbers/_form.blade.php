@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama Barber</label>
    <input type="text" id="name" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $barber->name ?? '') }}" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Nomor Telepon <span class="text-muted">(opsional)</span></label>
    <input type="text" id="phone" name="phone"
           class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $barber->phone ?? '') }}" placeholder="08xxxxxxxxxx">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-check form-switch mb-4">
    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
           @checked(old('is_active', $barber->is_active ?? true))>
    <label class="form-check-label" for="is_active">Barber aktif (bisa dipilih saat transaksi)</label>
</div>

<button type="submit" class="btn btn-dark">Simpan</button>
<a href="{{ route('barbers.index') }}" class="btn btn-outline-secondary">Batal</a>
