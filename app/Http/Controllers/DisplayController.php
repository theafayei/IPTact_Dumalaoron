<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Stock;

class DisplayController extends Controller
{
    public function customers()
    {
        $customers = Customer::paginate(5);
        return view('pages.customers', compact('customers'));
    }

    public function deliveries()
    {
        $deliveries = Delivery::with('customer')->paginate(5);
        return view('pages.deliveries', compact('deliveries'));
    }

    public function stocks()
    {
        $stocks = Stock::with('delivery')->paginate(5);
        return view('pages.stocks', compact('stocks'));
    }
}
