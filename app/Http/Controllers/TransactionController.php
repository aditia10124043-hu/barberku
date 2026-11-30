<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Barber;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function create()
    {
        $services = Service::orderBy('name')->get(['id', 'name', 'price']);
        $barbers = Barber::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $customers = Customer::orderBy('name')->get(['id', 'name', 'phone']);

        return view('transactions.create', compact('services', 'barbers', 'customers'));
    }

    public function store(TransactionRequest $request)
    {
        $data = $request->validated();

        $transaction = DB::transaction(function () use ($data) {
            // Harga selalu diambil dari database, bukan dari input form.
            $services = Service::whereIn('id', collect($data['items'])->pluck('service_id'))
                ->get()
                ->keyBy('id');

            $total = 0;
            $rows = [];

            foreach ($data['items'] as $item) {
                $service = $services[$item['service_id']];
                $qty = (int) $item['qty'];
                $total += $service->price * $qty;

                $rows[] = [
                    'service_id' => $service->id,
                    'barber_id' => $item['barber_id'],
                    'price' => $service->price,
                    'qty' => $qty,
                ];
            }

            $transaction = Transaction::create([
                'invoice_no' => $this->nextInvoiceNumber(),
                'user_id' => Auth::id(),
                'customer_id' => $data['customer_id'] ?? null,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'paid_at' => now(),
            ]);

            $transaction->items()->createMany($rows);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['items.service', 'items.barber', 'customer', 'user']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Format: INV-YYYYMMDD-0001. Dipanggil di dalam DB::transaction()
     * dengan lockForUpdate supaya dua kasir tidak mendapat nomor yang sama.
     */
    private function nextInvoiceNumber(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';

        $last = Transaction::where('invoice_no', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('invoice_no')
            ->value('invoice_no');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
