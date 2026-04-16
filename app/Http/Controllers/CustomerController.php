<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function checkMember(Request $request)
{
    $phone = $request->query('phone');
    $customer = Customer::where('phone', $phone)->first();

    if ($customer) {
        return response()->json([
            'exists' => true,
            'name' => $customer->name,
            'poin_balance' => $customer->points 
        ]);
    }

    return response()->json([
        'exists' => false
    ]);
}
}
