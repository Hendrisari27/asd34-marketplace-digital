<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // response validasi gagal
    private function validationErrorResponse($validator)
    {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors'  => $validator->errors()
        ], 422);
    }

    // response data tidak ditemukan
    private function notFoundResponse()
    {
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    // Helper untuk menentukan rating class
    private function getRatingClass($rating)
    {
        $rating = (float) $rating;
        return $rating >= 8.5 ? "Top Rated" : ($rating >= 7.0 ? "Popular" : "Regular");
    }

    public function index(Request $request)
    {
        $products = Product::with(['category', 'seller'])
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%$s%"))
            ->when($request->category_id, fn($q, $c) => $q->where('category_id', $c))
            ->get();

        $data = $products->map(fn($p) => array_merge($p->toArray(), [
            'rating_class' => $this->getRatingClass($p->rating)
        ]));

        return response()->json(['success' => true, 'message' => 'Data berhasil diambil', 'data' => $data], 200);
    }

    public function show($id)
    {
        $p = Product::with(['category', 'seller'])->find($id);
        if (!$p) return $this->notFoundResponse();

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data' => array_merge($p->toArray(), ['rating_class' => $this->getRatingClass($p->rating)])
        ], 200);
    }

    public function store(Request $request)
    {
        // Validasi semua field yang diperlukan
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'rating'      => 'required|numeric|min:0|max:10',
            'category_id' => 'required|exists:product_categories,id',
            'file_path'   => 'required|string',
            'status'      => 'in:active,inactive'
        ]);

        if ($validator->fails()) return $this->validationErrorResponse($validator);

        // Menambahkan seller_id 
        $data = $request->all();
        $data['seller_id'] = auth()->id() ?? 1;

        $product = Product::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $product
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) return $this->notFoundResponse();

        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|required|string|max:255',
            'price'       => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:product_categories,id',
        ]);

        if ($validator->fails()) return $this->validationErrorResponse($validator);

        $product->update($request->all());
        return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui', 'data' => $product], 200);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) return $this->notFoundResponse();
        
        $product->delete();
        return response()->json(['success' => true, 'message' => 'Produk berhasil dihapus'], 200);
    }
}