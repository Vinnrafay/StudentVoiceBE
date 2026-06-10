<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; 

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return response()->json([
            'success' => true,
            'data' => $students
        ], 200);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'nama'    => 'required|string|max:255',
            'kelas'   => 'required|integer|min:1|max:12',
            'jurusan' => 'required|string',
            'hobi'    => 'required|in:Membaca,Olahraga,Coding,Kesenian,Lainnya'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data yang dikirim tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        // 3. Jika lolos validasi, baru simpan data
        $student = Student::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data'    => $student
        ], 201);
    }

    public function show($id)
    {

        $student = Student::find($id);


        if ($student) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Siswa',
                'data'    => $student
            ], 200);
        }


        return response()->json([
            'success' => false,
            'message' => 'Data Siswa Tidak Ditemukan!',
        ], 404);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan!',
            ], 404);
        }


        $validator = Validator::make($request->all(), [
            'nama'    => 'sometimes|required|string|max:255',
            'kelas'   => 'sometimes|required|integer|min:1|max:12',
            'jurusan' => 'sometimes|required|string',
            'hobi'    => 'sometimes|required|in:Membaca,Olahraga,Coding,Kesenian,Lainnya'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data yang dikirim tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }


        $student->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diperbarui',
            'data'    => $student
        ], 200);
    }

    function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan!',
            ], 404);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ], 200);
    }
}
