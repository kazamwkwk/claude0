<?php

namespace App\Http\Controllers;

use App\Http\Requests\MetodePembayaranRequest;
use App\Models\MetodePembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MetodePembayaranController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.metode-pembayaran.index', [
            'metode' => $request->user()->metodePembayaran()->get(),
            'jenis' => MetodePembayaran::JENIS,
        ]);
    }

    public function store(MetodePembayaranRequest $request): RedirectResponse
    {
        $data = $request->validated();

        MetodePembayaran::create([
            'metode_pembayaran_user_id' => $request->user()->user_id,
            'metode_pembayaran_jenis' => $data['jenis'],
            'metode_pembayaran_nomor' => $data['jenis'] === 'COD' ? null : $data['nomor'],
        ]);

        return redirect()->route('metode-pembayaran.index')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit(Request $request, MetodePembayaran $metode): View
    {
        $this->pastikanMilikSendiri($request, $metode);

        return view('pages.metode-pembayaran.edit', [
            'metode' => $metode,
            'jenis' => MetodePembayaran::JENIS,
        ]);
    }

    public function update(MetodePembayaranRequest $request, MetodePembayaran $metode): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $metode);

        $data = $request->validated();

        $metode->update([
            'metode_pembayaran_jenis' => $data['jenis'],
            'metode_pembayaran_nomor' => $data['jenis'] === 'COD' ? null : $data['nomor'],
        ]);

        return redirect()->route('metode-pembayaran.index')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(Request $request, MetodePembayaran $metode): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $metode);

        if ($metode->pembelian()->exists()) {
            return back()->with('error', 'Metode ini sudah dipakai pada riwayat pembelian sehingga tidak bisa dihapus.');
        }

        $metode->delete();

        return redirect()->route('metode-pembayaran.index')->with('success', 'Metode pembayaran berhasil dihapus.');
    }

    private function pastikanMilikSendiri(Request $request, MetodePembayaran $metode): void
    {
        abort_unless((int) $metode->metode_pembayaran_user_id === (int) $request->user()->user_id, 404);
    }
}
