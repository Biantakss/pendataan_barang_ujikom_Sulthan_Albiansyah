<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class admin_barangController extends Controller
{
    public function index()
    {
     $data = User::select('id','nama_barang', 'jenis_barang', 'berat_barang', 'jumlah_barang',)
        ->orderBy('id','DESC')
        ->get();

        return view('admin');
    }

        public function tambahDataBarang(Request $request)
        {
            $validated = $request->validate([
                'nama_barang' => '$required|string|max:255',
                'jenis_barang' => '$required|in:kendaraan,furniture,elektronik',
                'berat_barang' => '$required|integer|min:1',
                'jumlah_barang' => '$required|integer|min:1',
            ]);


        DB::beginTransaction();
        try {
            User::create([
                'name'           => $validated['name'],
                'email'          => $validated['email'],
                'jenis_kelamin'  => $validated['jenis_kelamin'],
                'umur'           => $validated['umur'],
                'nomor_telepon'  => $validated['nomor_telepon'],
                'password'       => Hash::make($validated['password']),
            ]);

            
            
            DB::commit();
            return redirect()->back()->with('success', 'barang berhasil di tambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'terjadi kesalahan saat menambahkan barang' . $e->getMessage());
     }
  }
     
}

        public function hapusDataBarang(Request $request)
        {
            DB::beginTransaction();
            try {
                $barang = 
            }
        }




