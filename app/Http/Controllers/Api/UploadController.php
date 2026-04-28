<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Pastikan ini ada untuk memanggil Database langsung

class UploadController
{
    public function storeFromMobile(Request $request) 
    {
        set_time_limit(300);

        // 1. Validasi Data (Tambahkan name dan address agar aman)
        $request->validate([
            'firebase_uid' => 'required',
            'name' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
            'caption' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'category' => 'required|string'
        ]);

        try {
            // 2. Upload Foto ke Folder Lokal (Bypass Cloudinary)
            $file = $request->file('photo');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $nama_file);
            $uploadedFileUrl = url('uploads/' . $nama_file);

            // 3. Simpan Titik Peta (Tabel Places)
            // Gunakan insertGetId agar kita tahu ID tempat yang baru saja dibuat
            $placeId = DB::table('places')->insertGetId([
                'name' => $request->name,             // Menggunakan Nama Tempat dari HP
                'address' => $request->address,       // Menggunakan Alamat dari HP
                'category' => $request->category,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'image' => $uploadedFileUrl,          // PENTING: Simpan foto di sini untuk peta
                'avg_rating' => $request->rating,
            ]);

            // 4. Simpan Data Unggahan User (Tabel Reviews)
            DB::table('reviews')->insert([
                'place_id' => $placeId,
                'firebase_uid' => $request->firebase_uid,
                'photo_url' => $uploadedFileUrl,
                'caption' => $request->caption,
                'rating' => $request->rating
            ]);

            // 5. Beri Jawaban Sukses ke Flutter
            return response()->json([
                'success' => true,
                'message' => 'Unggahan berhasil disimpan!', 
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPlaces()
    {
        // 6. PENTING: Gabungkan (JOIN) tabel places dan reviews 
        // Agar Javascript Peta bisa membaca "caption" milik user!
        $data = DB::table('places')
            ->leftJoin('reviews', 'places.id', '=', 'reviews.place_id')
            ->select('places.*', 'reviews.caption') // Ambil semua dari places, dan khusus caption dari reviews
            ->orderBy('places.id', 'desc') // Tampilkan yang paling baru ditambahkan
            ->get();
        
        return response()->json($data);
    }

    public function destroy($id)
    {
        try {
            // Hapus data review (anaknya) terlebih dahulu agar tidak error
            \Illuminate\Support\Facades\DB::table('reviews')->where('place_id', $id)->delete();
            
            // Baru kemudian hapus tempat utamanya
            \Illuminate\Support\Facades\DB::table('places')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Titik berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: ' . $e->getMessage()
            ], 500);
        }
    }
}