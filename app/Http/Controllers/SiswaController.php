<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // Menampilkan data siswa
    public function index()
    {
        $siswas = Siswa::all();
        $deletedSiswas = Siswa::onlyTrashed()->get();

        return view('siswa.index', compact(
            'siswas',
            'deletedSiswas'
        ));
    }

    // Menambahkan data
    public function store(Request $request)
    {
        Siswa::create($request->only([
            'nama',
            'kelas',
            'jurusan'
        ]));

        return redirect('/siswa');
    }

    // Update satu data
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update($request->only([
            'nama',
            'kelas',
            'jurusan'
        ]));

        return redirect('/siswa');
    }

    // DELETE PERMANEN
    public function destroy($id)
    {
        $siswa = Siswa::withTrashed()->findOrFail($id);

        $siswa->forceDelete();

        return redirect('/siswa');
    }

    // Mass Update
    public function massUpdate()
    {
        Siswa::whereIn('id', [1, 2])
            ->update([
                'kelas' => 'XII RPL 1'
            ]);

        return redirect('/siswa');
    }

    // Mass Delete PERMANEN
    public function massDelete()
    {
        Siswa::whereIn('id', [1, 2])
            ->forceDelete();

        return redirect('/siswa');
    }

    // SOFT DELETE
    public function softDelete($id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->delete();

        return redirect('/siswa');
    }

    // Restore data
    public function restore($id)
    {
        $siswa = Siswa::onlyTrashed()->findOrFail($id);

        $siswa->restore();

        return redirect('/siswa');
    }
}
