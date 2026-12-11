<?php
// Contoh layout UGM. Aktifkan dengan menambah baris ini di routes/web.php: require __DIR__."/ugm-contoh.php"; Hapus setelah tidak dipakai.
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/ugm-contoh', 'ugm-contoh');
Route::post('/ugm-contoh', function (Request $request) {
    $request->validate([
        'nama' => 'required|max:100',
        'email' => ['required', 'email', 'regex:/@(mail\.)?ugm\.ac\.id$/i'],
    ], ['email.regex' => 'Gunakan alamat @ugm.ac.id atau @mail.ugm.ac.id.']);
    return back()->with('status', 'Data tersimpan.');
});
