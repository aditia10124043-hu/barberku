@extends('layouts.sharpcut')

@section('title', 'Transaksi Baru')

@section('content')
    @php
        $defaultItem = ['service_id' => '', 'barber_id' => '', 'qty' => 1];
        $oldItems = array_values(old('items', [$defaultItem]));
    @endphp

    <h3 class="mb-3">Transaksi Baru</h3>

    @if ($services->isEmpty() || $barbers->isEmpty())
        <div class="alert alert-warning">
            Belum ada layanan atau barber aktif. Minta admin menambahkannya terlebih dahulu.
        </div>
    @else
    <form action="{{ route('transactions.store') }}" method="POST" id="trx-form">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <label for="customer_id" class="form-label">Pelanggan <span class="text-muted">(kosongkan untuk walk-in)</span></label>
                <select name="customer_id" id="customer_id" class="form-select">
                    <option value="">Walk-in</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                            {{ $customer->name }} - {{ $customer->phone }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-2 text-muted small mb-1 d-none d-md-flex">
                    <div class="col-md-4">Layanan</div>
                    <div class="col-md-3">Barber</div>
                    <div class="col-md-2">Jumlah</div>
                    <div class="col-md-2 text-end">Subtotal</div>
                    <div class="col-md-1"></div>
                </div>
                <div id="rows"></div>
                <button type="button" class="btn btn-outline-dark btn-sm mt-2" id="add-row">+ Tambah layanan</button>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <label for="payment_method" class="form-label">Metode bayar</label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        @foreach (['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_method', 'cash') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="text-end">
                    <div class="text-muted small">Total</div>
                    <div class="fs-3 fw-bold" id="grand-total">Rp 0</div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-dark">Simpan transaksi</button>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
    </form>

    <template id="row-template">
        <div class="row g-2 align-items-center mb-2 trx-row">
            <div class="col-md-4">
                <select class="form-select svc" required>
                    <option value="">Pilih layanan</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select brb" required>
                    <option value="">Pilih barber</option>
                    @foreach ($barbers as $barber)
                        <option value="{{ $barber->id }}">{{ $barber->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control qty" min="1" max="20" value="1" required>
            </div>
            <div class="col-md-2 text-md-end subtotal">Rp 0</div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-row" aria-label="Hapus baris">&times;</button>
            </div>
        </div>
    </template>

    <script>
        const prices = @json($services->pluck('price', 'id'));
        const oldItems = @json($oldItems);
        const rowsEl = document.getElementById('rows');
        const tpl = document.getElementById('row-template');
        let counter = 0;

        const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');

        function recalc() {
            let total = 0;
            rowsEl.querySelectorAll('.trx-row').forEach(row => {
                const price = prices[row.querySelector('.svc').value] || 0;
                const qty = parseInt(row.querySelector('.qty').value) || 0;
                const sub = price * qty;
                row.querySelector('.subtotal').textContent = rupiah(sub);
                total += sub;
            });
            document.getElementById('grand-total').textContent = rupiah(total);
        }

        function addRow(item) {
            const node = tpl.content.cloneNode(true);
            const row = node.querySelector('.trx-row');
            const i = counter++;
            const svc = row.querySelector('.svc');
            const brb = row.querySelector('.brb');
            const qty = row.querySelector('.qty');
            svc.name = `items[${i}][service_id]`;
            brb.name = `items[${i}][barber_id]`;
            qty.name = `items[${i}][qty]`;
            svc.value = item.service_id ?? '';
            brb.value = item.barber_id ?? '';
            qty.value = item.qty ?? 1;
            rowsEl.appendChild(node);
            recalc();
        }

        rowsEl.addEventListener('input', recalc);
        rowsEl.addEventListener('change', recalc);
        rowsEl.addEventListener('click', e => {
            if (e.target.closest('.remove-row') && rowsEl.querySelectorAll('.trx-row').length > 1) {
                e.target.closest('.trx-row').remove();
                recalc();
            }
        });
        document.getElementById('add-row').addEventListener('click', () => addRow({}));

        oldItems.forEach(addRow);
    </script>
    @endif
@endsection
