
@extends('layouts.sharpcut')

@section('title', 'Transaksi Baru')

@section('content')
    @php
        $defaultItem = [
            'service_id' => '',
            'barber_id' => '',
            'qty' => 1,
        ];

        $oldItems = array_values(old('items', [$defaultItem]));

        // Metode pembayaran hanya cash dan qris.
        $oldPaymentMethod = old('payment_method', 'cash');

        $selectedPaymentMethod = in_array(
            $oldPaymentMethod,
            ['cash', 'qris'],
            true
        ) ? $oldPaymentMethod : 'cash';
    @endphp

    <h3 class="mb-3">Transaksi Baru</h3>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data transaksi:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PEMERIKSAAN DATA MASTER --}}
    @if ($services->isEmpty() || $barbers->isEmpty() || $customers->isEmpty())

        <div class="alert alert-warning">
            Data belum lengkap. Admin harus menyediakan:
            <ul class="mb-0">
                <li>Minimal satu layanan.</li>
                <li>Minimal satu barber aktif.</li>
                <li>Minimal satu pelanggan terdaftar.</li>
            </ul>
        </div>

    @else

        <form
            action="{{ route('transactions.store') }}"
            method="POST"
            id="trx-form"
        >
            @csrf

            {{-- PELANGGAN --}}
            <div class="card shadow-sm mb-3">
                <div class="card-body">

                    <label for="customer_id" class="form-label">
                        Pelanggan <span class="text-danger">*</span>
                    </label>

                    <select
                        name="customer_id"
                        id="customer_id"
                        class="form-select"
                        required
                    >
                        <option value="">Pilih pelanggan terdaftar</option>

                        @foreach ($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                @selected(old('customer_id') == $customer->id)
                            >
                                {{ $customer->name }} - {{ $customer->phone }}
                            </option>
                        @endforeach
                    </select>

                    @error('customer_id')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>
            </div>

            {{-- DAFTAR LAYANAN --}}
            <div class="card shadow-sm mb-3">
                <div class="card-body">

                    <div class="row g-2 text-muted small mb-2 d-none d-md-flex">
                        <div class="col-md-4">Layanan</div>
                        <div class="col-md-3">Barber</div>
                        <div class="col-md-2">Jumlah</div>
                        <div class="col-md-2 text-end">Subtotal</div>
                        <div class="col-md-1"></div>
                    </div>

                    <div id="rows"></div>

                    <button
                        type="button"
                        class="btn btn-outline-dark btn-sm mt-2"
                        id="add-row"
                    >
                        + Tambah layanan
                    </button>

                </div>
            </div>

            {{-- PEMBAYARAN --}}
            <div class="card shadow-sm mb-3">
                <div class="card-body">

                    <div class="row g-3 align-items-end">

                        <div class="col-md-3">
                            <label for="payment_method" class="form-label">
                                Metode pembayaran
                            </label>

                            <select
                                name="payment_method"
                                id="payment_method"
                                class="form-select"
                                required
                            >
                                <option
                                    value="cash"
                                    @selected($selectedPaymentMethod === 'cash')
                                >
                                    Tunai (Cash)
                                </option>

                                <option
                                    value="qris"
                                    @selected($selectedPaymentMethod === 'qris')
                                >
                                    QRIS
                                </option>
                            </select>

                            @error('payment_method')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="paid_amount" class="form-label">
                                Uang diterima
                            </label>

                            <input
                                type="number"
                                name="paid_amount"
                                id="paid_amount"
                                class="form-control"
                                min="0"
                                step="1"
                                value="{{ old('paid_amount') }}"
                                placeholder="Masukkan nominal"
                                required
                            >

                            @error('paid_amount')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kembalian</label>

                            <div
                                class="form-control bg-light"
                                id="change-display"
                            >
                                Belum diisi
                            </div>
                        </div>

                        <div class="col-md-3 text-md-end">
                            <div class="text-muted small">
                                Total transaksi
                            </div>

                            <div
                                class="fs-3 fw-bold"
                                id="grand-total"
                            >
                                Rp 0
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- CATATAN POTONGAN RAMBUT --}}
            <div class="card shadow-sm mb-3">
                <div class="card-body">

                    <label for="haircut_notes" class="form-label">
                        Catatan potongan rambut
                    </label>

                    <textarea
                        name="haircut_notes"
                        id="haircut_notes"
                        class="form-control"
                        rows="3"
                        maxlength="1000"
                        placeholder="Contoh: Low fade, bagian atas jangan terlalu pendek..."
                    >{{ old('haircut_notes') }}</textarea>

                    @error('haircut_notes')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>
            </div>

            {{-- TOMBOL --}}
            <button type="submit" class="btn btn-dark">
                Simpan transaksi
            </button>

            <a
                href="{{ route('transactions.index') }}"
                class="btn btn-outline-secondary"
            >
                Batal
            </a>

        </form>

        {{-- TEMPLATE LAYANAN --}}
        <template id="row-template">
            <div class="row g-2 align-items-center mb-2 trx-row">

                <div class="col-md-4">
                    <select class="form-select svc" required>
                        <option value="">Pilih layanan</option>

                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->name }}
                                (Rp {{ number_format($service->price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select class="form-select brb" required>
                        <option value="">Pilih barber</option>

                        @foreach ($barbers as $barber)
                            <option value="{{ $barber->id }}">
                                {{ $barber->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <input
                        type="number"
                        class="form-control qty"
                        min="1"
                        max="20"
                        step="1"
                        value="1"
                        required
                    >
                </div>

                <div class="col-md-2 text-md-end subtotal">
                    Rp 0
                </div>

                <div class="col-md-1 text-end">
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger remove-row"
                        aria-label="Hapus layanan"
                    >
                        &times;
                    </button>
                </div>

            </div>
        </template>

        {{-- JAVASCRIPT --}}
        <script>
            const prices = @json($services->pluck('price', 'id'));
            const oldItems = @json($oldItems);

            const rowsEl = document.getElementById('rows');
            const template = document.getElementById('row-template');

            const paymentMethod = document.getElementById('payment_method');
            const paidInput = document.getElementById('paid_amount');

            const totalDisplay = document.getElementById('grand-total');
            const changeDisplay = document.getElementById('change-display');

            const form = document.getElementById('trx-form');

            let counter = 0;

            const rupiah = value =>
                'Rp ' + Number(value).toLocaleString('id-ID');

            // Menghitung subtotal dan total transaksi.
            function calculateTotal() {
                let total = 0;

                rowsEl.querySelectorAll('.trx-row').forEach(row => {
                    const serviceId = row.querySelector('.svc').value;
                    const qty = Number(row.querySelector('.qty').value) || 0;
                    const price = Number(prices[serviceId] || 0);

                    const subtotal = price * qty;

                    row.querySelector('.subtotal').textContent =
                        rupiah(subtotal);

                    total += subtotal;
                });

                return total;
            }

            // Menghitung uang diterima dan kembalian.
            function updatePayment(total) {

                if (paymentMethod.value === 'qris') {
                    paidInput.value = total;
                    paidInput.readOnly = true;

                    changeDisplay.textContent = rupiah(0);
                    changeDisplay.classList.remove('text-danger');

                    return;
                }

                paidInput.readOnly = false;

                const rawAmount = paidInput.value.trim();

                if (rawAmount === '') {
                    changeDisplay.textContent = 'Belum diisi';
                    changeDisplay.classList.remove('text-danger');
                    return;
                }

                const paid = Number(rawAmount);

                if (!Number.isFinite(paid)) {
                    changeDisplay.textContent = 'Nominal tidak valid';
                    changeDisplay.classList.add('text-danger');
                    return;
                }

                const difference = paid - total;

                if (difference < 0) {
                    changeDisplay.textContent =
                        'Kurang ' + rupiah(Math.abs(difference));

                    changeDisplay.classList.add('text-danger');
                } else {
                    changeDisplay.textContent = rupiah(difference);

                    changeDisplay.classList.remove('text-danger');
                }
            }

            // Memperbarui tampilan transaksi.
            function recalc() {
                const total = calculateTotal();

                totalDisplay.textContent = rupiah(total);

                updatePayment(total);
            }

            // Membuat baris layanan baru.
            function addRow(item = {}) {
                const fragment = template.content.cloneNode(true);
                const row = fragment.querySelector('.trx-row');

                const index = counter++;

                const service = row.querySelector('.svc');
                const barber = row.querySelector('.brb');
                const qty = row.querySelector('.qty');

                service.name = `items[${index}][service_id]`;
                barber.name = `items[${index}][barber_id]`;
                qty.name = `items[${index}][qty]`;

                service.value = item.service_id ?? '';
                barber.value = item.barber_id ?? '';
                qty.value = item.qty ?? 1;

                rowsEl.appendChild(fragment);

                recalc();
            }

            // Perubahan layanan dan jumlah.
            rowsEl.addEventListener('input', recalc);
            rowsEl.addEventListener('change', recalc);

            // Menghapus layanan.
            rowsEl.addEventListener('click', event => {
                const button = event.target.closest('.remove-row');

                if (!button) return;

                if (rowsEl.querySelectorAll('.trx-row').length <= 1) {
                    return;
                }

                button.closest('.trx-row').remove();

                recalc();
            });

            // Menambahkan layanan.
            document.getElementById('add-row').addEventListener('click', () => {
                addRow({});
            });

            // Perubahan pembayaran.
            paymentMethod.addEventListener('change', recalc);
            paidInput.addEventListener('input', recalc);
            paidInput.addEventListener('change', recalc);

            // Validasi sebelum transaksi dikirim.
            form.addEventListener('submit', event => {
                const total = calculateTotal();
                const rawAmount = paidInput.value.trim();
                const paid = Number(rawAmount);

                if (total <= 0) {
                    event.preventDefault();
                    alert('Pilih minimal satu layanan yang valid.');
                    return;
                }

                if (
                    paymentMethod.value === 'cash' &&
                    (!rawAmount || !Number.isFinite(paid) || paid < total)
                ) {
                    event.preventDefault();
                    alert('Uang pembayaran kurang dari total transaksi.');
                    paidInput.focus();
                    return;
                }

                if (paymentMethod.value === 'qris') {
                    paidInput.value = total;
                }
            });

            // Memuat kembali data setelah validasi gagal.
            oldItems.forEach(item => addRow(item));

            recalc();
        </script>

    @endif
@endsection
