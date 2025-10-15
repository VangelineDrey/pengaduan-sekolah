<?php

namespace App\Http\Controllers;

use App\Models\Pelaporan;
use Illuminate\Http\Request;

class PelaporanController extends Controller
{
    public function search()
    {
        $pelaporans = Pelaporan::latest()->get();
        return view('search', compact('pelaporans'));
    }

    public function profile()
    {
        return view('profile');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pelaporans = Pelaporan::latest()->get();
        return view('pelaporan.index', compact('pelaporans'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pelaporan.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'siswa_id' => 'required',
            'kategori_id' => 'required',
            'lokasi' => 'required',
            'keterangan' => 'required',
            'foto' => 'required|mimes:png,jpeg,jpg'
        ]);

        $foto = $request->file('foto');
        $name = time() . '.' . $foto->getClientOriginalExtension();
        $destinationPath = public_path('/image');
        $foto->move($destinationPath, $name);

        $kode = time() . '-' . $request->get('siswa_id');

        Pelaporan::create([
            'siswa_id' => $request->get('siswa_id'),
            'kategori_id' => $request->get('kategori_id'),
            'lokasi' => $request->get('lokasi'),
            'keterangan' => $request->get('keterangan'),
            'foto' => $name,
            'kode' => $kode,
        ]);

        return redirect('/#contact')->with('message', $kode);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $pelaporan = Pelaporan::find($id);
        return view('pelaporan.detail', compact('pelaporan'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pelaporan = Pelaporan::find($id);
        return view('pelaporan.edit', compact('pelaporan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'lokasi' => 'required',
            'keterangan' => 'required',
            'foto' => 'required'
        ]);

        $pelaporan = Pelaporan::find($id);
        $name = $pelaporan->foto;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $name = time() . '.' . $foto->getClientOriginalExtension();
            $destinationPath = public_path('/image');
            $foto->move($destinationPath, $name);
        }
        $pelaporan->lokasi = $request->get('lokasi');
        $pelaporan->keterangan = $request->get('keterangan');
        $pelaporan->foto = $name;
        $pelaporan->save();

        return redirect()->route('pelaporan.index')->with('message', 'Laporan berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $pelaporan = Pelaporan::find($id);
        $pelaporan->delete();
        return redirect()->back()->with('message', 'Laporan berhasil dihapus!');
    }
}
