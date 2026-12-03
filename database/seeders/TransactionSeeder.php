<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Data pendukung tambahan supaya laporan terlihat bervariasi.
        foreach ([['Dimas', '081200000003'], ['Rafi', '081200000004']] as [$name, $phone]) {
            Barber::firstOrCreate(['name' => $name], ['phone' => $phone]);
        }

        foreach ([['Andi', '081300000002'], ['Citra', '081300000003'], ['Eko', '081300000004']] as [$name, $phone]) {
            Customer::firstOrCreate(['name' => $name], ['phone' => $phone]);
        }

        $services = Service::all();
        $barbers = Barber::all();
        $customers = Customer::all();
        $kasir = User::where('role', 'kasir')->first() ?? User::first();
        $methods = ['cash', 'qris', 'transfer'];

        // Angka acak dibuat tetap supaya hasil seeder sama di setiap komputer.
        mt_srand(2026);

        DB::transaction(function () use ($services, $barbers, $customers, $kasir, $methods) {
            // 14 hari terakhir, 1-4 transaksi per hari.
            for ($d = 13; $d >= 0; $d--) {
                $date = now()->subDays($d)->startOfDay();
                $count = mt_rand(1, 4);

                for ($n = 1; $n <= $count; $n++) {
                    $paidAt = $date->copy()->setTime(mt_rand(9, 20), mt_rand(0, 59));

                    $rows = [];
                    $total = 0;
                    foreach (range(1, mt_rand(1, 3)) as $i) {
                        $service = $services->random();
                        $qty = mt_rand(1, 2);
                        $total += $service->price * $qty;
                        $rows[] = [
                            'service_id' => $service->id,
                            'barber_id' => $barbers->random()->id,
                            'price' => $service->price,
                            'qty' => $qty,
                        ];
                    }

                    $transaction = Transaction::create([
                        'invoice_no' => sprintf('INV-%s-%04d', $date->format('Ymd'), $n),
                        'user_id' => $kasir->id,
                        'customer_id' => mt_rand(0, 3) === 0 ? null : $customers->random()->id,
                        'total' => $total,
                        'payment_method' => $methods[mt_rand(0, 2)],
                        'paid_at' => $paidAt,
                    ]);

                    $transaction->items()->createMany($rows);
                }
            }
        });
    }
}