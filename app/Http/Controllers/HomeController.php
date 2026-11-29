<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'barbers' => Barber::count(),
            'customers' => Customer::count(),
            'transactions_today' => Transaction::whereDate('created_at', today())->count(),
        ];

        return view('home', compact('stats'));
    }
}
