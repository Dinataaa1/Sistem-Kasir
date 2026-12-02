<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('nama')->paginate(10);

        return CustomerResource::collection($customers);
    }

    public function show(string $id)
    {
        $customer = Customer::find($id);

        if (! $customer) {
            return response()->json([
                'message' => 'Pelanggan tidak ditemukan.',
            ], 404);
        }

        return new CustomerResource($customer);
    }
}
