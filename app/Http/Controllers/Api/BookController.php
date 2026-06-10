<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; 

class BookController extends Controller
{
    public function index()
    {
        // Logika untuk menampilkan daftar buku
        $books = Book::all();

        return response()->json([
            'success' => true,
            'data' => $books
        ], 200);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'stock'    => 'required|integer|min:0'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data yang dikirim tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        // 3. Jika lolos validasi, baru simpan data
        $book = Book::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data'    => $book
        ], 201);
    }
    public function show($id)
    {

        $book = Book::find($id);


        if ($book) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Buku',
                'data'    => $book
            ], 200);
        }


        return response()->json([
            'success' => false,
            'message' => 'Data Buku Tidak Ditemukan!',
        ], 404);
    }
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Data Buku Tidak Ditemukan!',
            ], 404);
        }


        $validator = Validator::make($request->all(), [
            'title'    => 'sometimes|required|string|max:255',
            'author'   => 'sometimes|required|string|max:255',
            'stock'    => 'sometimes|required|integer|min:0'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data yang dikirim tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }


        $book->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diperbarui',
            'data'    => $book
        ], 200);
    }
    function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Data Buku Tidak Ditemukan!',
            ], 404);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ], 200);
    }
}
