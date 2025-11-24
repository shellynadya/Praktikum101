<?php

namespace Modules\Pendaftaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Pendaftaran\Models\Daftar; // Asumsi model Daftar berada di sini

class PendaftaranController extends Controller
{
    /**
     * Menampilkan halaman index pendaftaran.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengarahkan ke view 'pendaftaran::index' yang ada di dalam modul
        return view('pendaftaran::index');
    }

    /**
     * Mengambil data pendaftaran untuk DataTables/API.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getData()
    {
        // Mengambil semua data dari model Daftar, diurutkan berdasarkan yang terbaru
        $pendaftarans = Daftar::latest()->get();
        
        // Mengembalikan data sebagai JSON
        return response()->json($pendaftarans);
    }

    /**
     * Menyimpan data pendaftaran baru atau memperbarui data yang sudah ada.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validasi input data yang wajib diisi
        $request->validate([
            'nama'           => 'required|string|max:255',
            'asal_sekolah'   => 'required|string|max:255',
            'prodi_tujuan'   => 'required|string|max:255',
        ]);

        // Mencari data berdasarkan 'id' jika ada, jika tidak ada maka membuat data baru
        // Data akan diperbarui atau dibuat berdasarkan field 'id'
        Daftar::updateOrCreate(
            ['id' => $request->id],
            $request->all() // Menggunakan semua data dari request untuk diisi ke model
        );

        // Mengembalikan respons sukses
        return response()->json(['success' => 'Data berhasil disimpan.']);
    }

    /**
     * Mengambil data pendaftaran tertentu untuk ditampilkan di form edit.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        // Mencari data pendaftaran berdasarkan ID
        $pendaftaran = Daftar::find($id);

        // Mengembalikan data pendaftaran sebagai JSON
        return response()->json($pendaftaran);
    }

    /**
     * Menghapus data pendaftaran.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        // Mencari data dan menghapusnya
        Daftar::find($id)->delete();

        // Mengembalikan respons sukses
        return response()->json(['success' => 'Data berhasil dihapus.']);
    }
}