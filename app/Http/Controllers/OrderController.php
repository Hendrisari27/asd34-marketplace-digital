<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input sesuai dengan field yang ada di model Order
        $validator = Validator::make($request->all(), [
            'pembeli_id'        => 'required|exists:users,id',
            'product_id'        => 'required|exists:products,id',
            'total_bayar'       => 'required|numeric|min:0',
            'status_pembayaran' => 'required|in:pending,paid,failed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Simpan order
        $order = Order::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat',
            'data'    => $order
        ], 201);
    }
}