<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\SparepartStockAdjustment;
use App\Models\SparepartUsage;
use App\Services\StockAdjustmentService;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        $spareparts = Sparepart::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->q . '%';
                $query->where(fn ($w) => $w->where('code', 'like', $term)->orWhere('name', 'like', $term));
            })
            ->when($request->filled('criticality'), fn ($query) => $query->where('criticality', $request->criticality))
            ->orderBy('code')
            ->paginate(25)
            ->withQueryString();
        return view('spareparts.index', compact('spareparts'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $data = $request->validate([
            'code'        => 'required|string|max:100|unique:spareparts,code',
            'name'        => 'required|string|max:255',
            'category'    => 'nullable|string|max:255',
            'criticality' => 'nullable|in:CRITICAL,MAJOR,MINOR',
            'stock'       => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'unit'        => 'required|string|max:50',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
        ]);

        // Hanya field tervalidasi yang disimpan (bukan $request->all()).
        Sparepart::create($data);
        return redirect()->back()->with('success', 'Sparepart berhasil ditambahkan!');
    }

    /**
     * Mengubah katalog/stok hanya untuk SUPERADMIN/ADMIN (dicek di server).
     */
    private function authorizeWrite(): void
    {
        abort_unless(
            in_array(auth()->user()?->role, ['SUPERADMIN', 'ADMIN'], true),
            403,
            'Anda tidak berwenang mengubah data sparepart.'
        );
    }

    /**
     * Restock atau koreksi stok manual, selalu dengan alasan dan jejak audit.
     */
    public function adjust(Request $request, Sparepart $sparepart, StockAdjustmentService $service)
    {
        $this->authorizeWrite();

        $data = $request->validate([
            'type'     => 'required|in:RESTOCK,CORRECTION',
            'quantity' => 'required|integer|not_in:0|between:-100000,100000',
            'reason'   => 'required|string|min:5|max:500',
        ]);

        $change = (int) $data['quantity'];

        if ($data['type'] === SparepartStockAdjustment::TYPE_RESTOCK && $change < 0) {
            return redirect()->back()->withInput()->with('error', 'Jumlah restock harus positif. Gunakan "Koreksi" untuk mengurangi stok.');
        }

        try {
            $service->adjust($sparepart, $data['type'], $change, $data['reason'], auth()->user());
        } catch (\DomainException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', "Stok {$sparepart->name} berhasil diperbarui.");
    }

    public function destroy(Sparepart $sparepart)
    {
        $this->authorizeWrite();

        // Sparepart yang pernah dipakai/disesuaikan tidak boleh dihapus (menjaga riwayat & FK).
        if (
            SparepartUsage::where('sparepart_id', $sparepart->id)->exists()
            || SparepartStockAdjustment::where('sparepart_id', $sparepart->id)->exists()
        ) {
            return redirect()->back()->with(
                'error',
                'Sparepart tidak dapat dihapus karena sudah memiliki riwayat pemakaian.'
            );
        }

        $sparepart->delete();
        return redirect()->back()->with('success', 'Sparepart berhasil dihapus!');
    } 
}
