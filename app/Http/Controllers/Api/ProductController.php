<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // NOMOR 3: Pagination (Menampilkan 5 data per halaman)
    public function index()
    {
        $products = Product::paginate(5);

        // Membungkus data dengan ProductResource dan menambahkan informasi pagination
        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'sku' => 'required|unique:products',
            'name' => 'required|string',
            'brand' => 'required|string',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'category' => 'required|string',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data yang dikirim tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }


        $product = Product::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data'    => $product
        ], 201);
    }
    public function show($id)
    {

        $product = Product::find($id);


        if ($product) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Produk',
                'data'    => $product
            ], 200);
        }


        return response()->json([
            'success' => false,
            'message' => 'Data Produk Tidak Ditemukan!',
        ], 404);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data Produk Tidak Ditemukan!',
            ], 404);
        }


        $validator = Validator::make($request->all(), [
            'sku' => 'sometimes|required|unique:products,sku,' . $id,
            'name' => 'sometimes|required|string',
            'brand' => 'sometimes|required|string',
            'price' => 'sometimes|required|integer',
            'stock' => 'sometimes|required|integer',
            'category' => 'sometimes|required|string',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data yang dikirim tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }


        $product->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diperbarui',
            'data'    => $product
        ], 200);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data Produk Tidak Ditemukan!',
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ], 200);
    }
}
