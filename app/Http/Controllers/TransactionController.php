<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Barber;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
{
    $filters = $request->validate([
        'search' => ['nullable', 'string', 'max:100'],
        'payment_method' => [
            'nullable',
            Rule::in(['cash', 'qris', 'transfer']),
        ],
        'status' => [
            'nullable',
            Rule::in(['completed', 'cancelled']),
        ],
        'date_from' => ['nullable', 'date'],
        'date_to' => ['nullable', 'date'],
    ]);

    // Validasi perbandingan hanya jika kedua tanggal diisi.
    if (
        !empty($filters['date_from']) &&
        !empty($filters['date_to']) &&
        $filters['date_to'] < $filters['date_from']
    ) {
        throw ValidationException::withMessages([
            'date_to' => 'Tanggal sampai harus sama atau setelah tanggal dari.',
        ]);
    }

    $transactions = Transaction::with([
        'customer:id,name',
        'user:id,name',
    ])
        ->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('invoice_no', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        })
        ->when($filters['payment_method'] ?? null, function ($query, $method) {
            $query->where('payment_method', $method);
        })
        ->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('status', $status);
        })
        ->when($filters['date_from'] ?? null, function ($query, $date) {
            $query->whereDate('created_at', '>=', $date);
        })
        ->when($filters['date_to'] ?? null, function ($query, $date) {
            $query->whereDate('created_at', '<=', $date);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('transactions.index', compact('transactions'));
}

    public function create()
    {
        $services = Service::orderBy('name')
            ->get(['id', 'name', 'price']);

        $barbers = Barber::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $customers = Customer::orderBy('name')
            ->get(['id', 'name', 'phone']);

        return view('transactions.create', compact(
            'services',
            'barbers',
            'customers'
        ));
    }

    public function store(TransactionRequest $request)
    {
        $data = $request->validated();

        $transaction = DB::transaction(function () use ($data) {
            $services = Service::whereIn(
                'id',
                collect($data['items'])->pluck('service_id')
            )->get()->keyBy('id');

            $total = 0;
            $rows = [];

            foreach ($data['items'] as $item) {
                $service = $services[$item['service_id']];
                $qty = (int) $item['qty'];

                $subtotal = (int) $service->price * $qty;
                $total += $subtotal;

                $rows[] = [
                    'service_id' => $service->id,
                    'service_name_snapshot' => $service->name,
                    'barber_id' => $item['barber_id'],
                    'price' => $service->price,
                    'qty' => $qty,
                ];
            }

            $paidAmount = isset($data['paid_amount'])
                ? (int) $data['paid_amount']
                : $total;

            if ($data['payment_method'] === 'cash' && $paidAmount < $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Uang pembayaran kurang dari total transaksi.',
                ]);
            }

            if ($data['payment_method'] === 'qris' && $paidAmount !== $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Pembayaran QRIS harus sama dengan total transaksi.',
                ]);
            }

            $changeAmount = $data['payment_method'] === 'cash'
                ? $paidAmount - $total
                : 0;

            $transaction = Transaction::create([
                'invoice_no' => $this->nextInvoiceNumber(),
                'user_id' => Auth::id(),
                'customer_id' => $data['customer_id'],
                'total' => $total,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_method' => $data['payment_method'],
                'status' => 'completed',
                'haircut_notes' => $data['haircut_notes'] ?? null,
                'paid_at' => now(),
            ]);

            $transaction->items()->createMany($rows);

            return $transaction;
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load([
            'items.service',
            'items.barber',
            'customer',
            'user',
            'cancelledBy',
        ]);

        return view('transactions.show', compact('transaction'));
    }

    public function cancel(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'cancellation_reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($transaction, $data) {
            $lockedTransaction = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTransaction->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'Transaksi ini sudah dibatalkan.',
                ]);
            }

            $lockedTransaction->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => Auth::id(),
                'cancellation_reason' => $data['cancellation_reason'],
            ]);
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dibatalkan.');
    }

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