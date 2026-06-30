<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::all();
        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.campaigns.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_campaign' => 'required|unique:campaigns',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nama_produk' => 'required',
            'platform' => 'required',
            'durasi' => 'required',
            'biaya' => 'required|numeric',
        ]);

        $imagePath = $request->file('gambar')->store('campaigns', 'public');

        Campaign::create([
            'id_campaign' => $request->id_campaign,
            'gambar' => $imagePath,
            'nama_produk' => $request->nama_produk,
            'platform' => $request->platform,
            'durasi' => $request->durasi,
            'biaya' => $request->biaya,
        ]);

        return redirect()->route('admin.campaigns.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('admin.campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);
        $request->validate([
            'nama_produk' => 'required',
            'platform' => 'required',
            'durasi' => 'required',
            'biaya' => 'required|numeric',
        ]);

        if ($request->hasFile('gambar')) {
            $request->validate(['gambar' => 'image|mimes:jpeg,png,jpg|max:2048']);
            Storage::disk('public')->delete($campaign->gambar);
            $campaign->gambar = $request->file('gambar')->store('campaigns', 'public');
        }

        $campaign->update([
            'nama_produk' => $request->nama_produk,
            'platform' => $request->platform,
            'durasi' => $request->durasi,
            'biaya' => $request->biaya,
        ]);

        return redirect()->route('admin.campaigns.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        Storage::disk('public')->delete($campaign->gambar);
        $campaign->delete();

        return redirect()->route('admin.campaigns.index')->with('success', 'Data berhasil dihapus');
    }

    public function exportPdf()
    {
        $campaigns = Campaign::all();
        $pdf = Pdf::loadView('admin.campaigns.pdf', compact('campaigns'));
        return $pdf->download('laporan-campaign.pdf');
    }
}
