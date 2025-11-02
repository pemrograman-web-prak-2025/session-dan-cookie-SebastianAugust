<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller {
    public function index() {
        $bukus = Buku::all();
        return view( 'buku.index', compact( 'bukus' ) );
    }

    public function create() {
        return view( 'buku.create' );
    }

    public function store( Request $request ) {
        $request->validate( [
            'judul' => 'required',
            'penulis' => 'required',
            'tahun' => 'required|integer',
        ] );

        Buku::create( $request->only( [ 'judul', 'penulis', 'tahun' ] ) );

        return redirect()->route( 'buku.index' )->with( 'success', 'Buku berhasil ditambahkan!' );
    }

    public function edit( Buku $buku ) {
        return view( 'buku.edit', compact( 'buku' ) );
    }

    public function update( Request $request, Buku $buku ) {
        $request->validate( [
            'judul' => 'required',
            'penulis' => 'required',
            'tahun' => 'required|integer',
        ] );

        $buku->update( $request->only( [ 'judul', 'penulis', 'tahun' ] ) );

        return redirect()->route( 'buku.index' )->with( 'success', 'Data buku berhasil diperbarui!' );
    }

    public function destroy( Buku $buku ) {
        $buku->delete();
        return redirect()->route( 'buku.index' )->with( 'success', 'Buku berhasil dihapus!' );
    }
}
