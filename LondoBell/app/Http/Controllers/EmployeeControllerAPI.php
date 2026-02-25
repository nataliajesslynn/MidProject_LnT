<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeControllerAPI extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return response()->json($employees);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|min:5|max:20',
            'age'          => 'required|integer|min:21',
            'address'      => 'required|min:10|max:40',
            'phone_number' => ['required', 'min:9', 'max:12', 'regex:/^08[0-9]{7,10}$/'],
        ], [
            'name.required'         => 'Nama karyawan wajib diisi.',
            'name.min'              => 'Nama karyawan minimal 5 karakter.',
            'name.max'              => 'Nama karyawan maksimal 20 karakter.',
            'age.required'          => 'Umur karyawan wajib diisi.',
            'age.integer'           => 'Umur harus berupa angka.',
            'age.min'               => 'Umur karyawan harus lebih dari 20 tahun.',
            'address.required'      => 'Alamat karyawan wajib diisi.',
            'address.min'           => 'Alamat karyawan minimal 10 karakter.',
            'address.max'           => 'Alamat karyawan maksimal 40 karakter.',
            'phone_number.required' => 'Nomor telp. karyawan wajib diisi.',
            'phone_number.min'      => 'Nomor telp. minimal 9 karakter.',
            'phone_number.max'      => 'Nomor telp. maksimal 12 karakter.',
            'phone_number.regex'    => 'Nomor telp. harus dimulai dari 08.',
        ]);

        $isEmployeeExists = Employee::get()->where('name', $request->name)->where('age', $request->age)->first();
        if ($isEmployeeExists) {
            return response()->json([
                'message' => 'Karyawan dengan nama dan umur ini sudah terdaftar.',
            ], 409);
        }

        Employee::create($request->only('name', 'age', 'address', 'phone_number'));

        return response()->json([
            'message' => 'Karyawan berhasil ditambahkan.',
        ], 201);
    }

    Public function create()
    {
        return response()->json(['message' => 'Display form to create a new employee']);
    }
}
