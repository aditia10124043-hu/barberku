<div class="mb-3">
    <label for="name" class="form-label">Nama Pelanggan</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $customer->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Nomor Telepon</label>
    <input type="text" id="phone" name="phone"
           value="{{ old('phone', $customer->phone ?? '') }}"
           class="form-control @error('phone') is-invalid @enderror"
           placeholder="Contoh: 081234567890">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>