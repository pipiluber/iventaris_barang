<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('login.index');
});

Route::post('/login', function (Request $request) {

    $username = $request->username;
    $password = $request->password;

    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN
    |--------------------------------------------------------------------------
    */

    if ($username == 'admin' && $password == 'admin123') {

        session()->flush();

        session([
            'login' => true,
            'role' => 'admin',
            'username' => 'admin'
        ]);

        return redirect('/dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN USER
    |--------------------------------------------------------------------------
    */

    elseif ($username == 'user' && $password == 'user123') {

        session()->flush();

        session([
            'login' => true,
            'role' => 'user',
            'username' => 'user'
        ]);

        return redirect('/dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN GAGAL
    |--------------------------------------------------------------------------
    */

    return back()->with(
        'error',
        'Username atau password salah'
    );

});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (!session('login')) {
        return redirect('/login');
    }

    $totalBarang = DB::table('barangs')->count();

    $totalStok = DB::table('barangs')->sum('stok');

    $barangBaik = DB::table('barangs')
        ->where('kondisi', 'Baik')
        ->count();

    $barangRusak = DB::table('barangs')
        ->where('kondisi', 'Rusak')
        ->count();
        $barang = DB::table('barangs')->get();

   return view('dashboard', compact(
    'totalBarang',
    'totalStok',
    'barangBaik',
    'barangRusak',
    'barang'
));
});

/*
|--------------------------------------------------------------------------
| DATA BARANG
|--------------------------------------------------------------------------
*/

Route::get('/barang', function (Request $request) {

    if (!session('login')) {
        return redirect('/login');
    }

    $search = $request->search;

    $barang = DB::table('barangs')

        ->when($search, function ($query, $search) {

            return $query
                ->where('nama_barang', 'like', "%{$search}%")
                ->orWhere('kode_barang', 'like', "%{$search}%");

        })

        ->get();

    return view('barang.index', compact(
        'barang',
        'search'
    ));

});

/*
|--------------------------------------------------------------------------
| TAMBAH BARANG
|--------------------------------------------------------------------------
*/

Route::get('/barang/tambah', function () {

    if (!session('login')) {
        return redirect('/login');
    }

   

    return view('barang.tambah');

});
Route::post('/barang/tambah', function (Request $request) {

    DB::table('barangs')->insert([

        'nama_barang' => $request->nama_barang,
        'kode_barang' => $request->kode_barang,
        'kategori' => $request->kategori,
        'stok' => $request->stok,
        'harga' => $request->harga,

        'total_harga' =>
            $request->stok * $request->harga,

        'kondisi' => $request->kondisi,

        'created_at' => now(),
        'updated_at' => now()

    ]);

    $barang = DB::table('barangs')
        ->latest()
        ->first();

  return redirect('/dashboard')->with('success', [
    'nama_barang' => $barang->nama_barang,
    'kode_barang' => $barang->kode_barang,
    'total_harga' => $barang->total_harga
]);

});



/*
|--------------------------------------------------------------------------
| EDIT BARANG
|--------------------------------------------------------------------------
*/

Route::get('/barang/edit/{id}', function ($id) {

    if (session('role') != 'admin') {
        return redirect('/barang');
    }

    $barang = DB::table('barangs')
        ->where('id', $id)
        ->first();

    return view('barang.edit', compact('barang'));

});

Route::post('/barang/edit/{id}', function (
    Request $request,
    $id
) {

    if (session('role') != 'admin') {
        return redirect('/barang');
    }

    DB::table('barangs')
        ->where('id', $id)
        ->update([

            'nama_barang' =>
                $request->nama_barang,

            'kode_barang' =>
                $request->kode_barang,

            'kategori' =>
                $request->kategori,

            'stok' =>
                $request->stok,

            'harga' =>
                $request->harga,

            'total_harga' =>
                $request->stok *
                $request->harga,

            'kondisi' =>
                $request->kondisi,

            'updated_at' =>
                now()

        ]);

    return redirect('/barang');

});

/*
|--------------------------------------------------------------------------
| HAPUS BARANG
|--------------------------------------------------------------------------
*/

Route::get('/barang/hapus/{id}', function ($id) {

    if (session('role') != 'admin') {
        return redirect('/barang');
    }

    DB::table('barangs')
        ->where('id', $id)
        ->delete();

    return redirect('/barang');

});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::get('/logout', function () {

    session()->flush();

    return redirect('/login');

});