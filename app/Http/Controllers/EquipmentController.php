<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\SparepartUsage;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class EquipmentController extends Controller
{
    
    
    private function filteredEquipmentQuery(Request $request)
    {
        return Equipment::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->q . '%';
    
                $query->where(function ($w) use ($term) {
                    $w->where('equipment_code', 'like', $term)
                        ->orWhere('name', 'like', $term)
                        ->orWhere('specification', 'like', $term)
                        ->orWhere('location', 'like', $term);
                });
            })
            ->when($request->filled('group'), function ($query) use ($request) {
                $query->where('asset_group', $request->group);
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->filled('division'), function ($query) use ($request) {
                $query->where('division', $request->division);
            })
            ->when($request->filled('floor'), function ($query) use ($request) {
                $query->where('floor', $request->floor);
            })
            ->orderBy('equipment_code');
    }

    /**
     * Menampilkan daftar equipment.
     */
   
    public function index(Request $request)
    {
        $equipment = $this->filteredEquipmentQuery($request)
            ->paginate(25)
            ->withQueryString();
    
        return view('equipment.index', [
            'equipment' => $equipment,
            'divisions' => $this->distinctValues('division'),
            'floors' => $this->distinctValues('floor'),
        ]);
    }

    
    public function exportPdf(Request $request)
    {
        $equipment = $this->filteredEquipmentQuery($request)->get();
    
        $pdf = Pdf::loadView('equipment.pdf', [
            'equipment' => $equipment,
            'search' => $request->q,
            'group' => $request->group,
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');
    
        return $pdf->download(
            'daftar-equipment-' . now()->format('Ymd-His') . '.pdf'
        );
    }

    /**
     * Menampilkan detail equipment.
     *
     * Halaman ini menjadi tujuan QR Code.
     */
    public function show(Equipment $equipment)
    {
        $equipment->load([
            'currentWorkOrder.technician',
            'ongoingDowntime',
            'preventiveMaintenances.technician',
        ]);

        $workOrders = WorkOrder::with('technician')
            ->where('equipment_id', $equipment->id)
            ->latest()
            ->limit(10)
            ->get();

        $downtimes = $equipment->downtimes()->latest('started_at')->limit(10)->get();

        $maintenanceRequests = $equipment->maintenanceRequests()
            ->with('workOrder')
            ->latest()
            ->limit(5)
            ->get();

        $sparepartUsages = SparepartUsage::with(['sparepart', 'workOrder'])
            ->whereHas('workOrder', fn ($q) => $q->where('equipment_id', $equipment->id))
            ->latest('used_at')
            ->limit(8)
            ->get();

        $totalDowntimeMinutes = (int) $equipment->downtimes()
            ->get()
            ->sum(fn ($d) => $d->started_at->diffInMinutes($d->ended_at ?? now()));

        return view('equipment.show', compact(
            'equipment',
            'workOrders',
            'downtimes',
            'maintenanceRequests',
            'sparepartUsages',
            'totalDowntimeMinutes'
        ));
    }

    /**
     * Form edit equipment.
     */
    public function edit(Equipment $equipment)
    {
        return view('equipment.edit', [
            'equipment'     => $equipment,
            'hasActiveWork' => $this->hasActiveWork($equipment),
        ]);
    }

    /**
     * Memperbarui equipment.
     *
     * Status tidak boleh bertentangan dengan Work Order yang sedang berjalan:
     * selama ada WO IN_PROGRESS/ON_HOLD, status harus MAINTENANCE.
     */
    /**
     * Mengubah master data equipment hanya untuk SUPERADMIN/ADMIN
     * (role lain cukup melihat); dicek di server, bukan sekadar menyembunyikan tombol.
     */
    private function authorizeWrite(): void
    {
        abort_unless(
            in_array(auth()->user()?->role, ['SUPERADMIN', 'ADMIN'], true),
            403,
            'Anda tidak berwenang mengubah data equipment.'
        );
    }

    public function update(Request $request, Equipment $equipment)
    {
        $this->authorizeWrite();

        $data = $request->validate([
            'equipment_code' => ['required', 'string', 'max:100', Rule::unique('equipment', 'equipment_code')->ignore($equipment->id)],
            'name'           => ['required', 'string', 'max:255'],
            'location'       => ['nullable', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'status'         => ['required', Rule::in(['ACTIVE', 'MAINTENANCE', 'INACTIVE'])],
        ] + $this->assetRules());

        $data = $this->normalizeAsset($data);

        if ($data['status'] !== 'MAINTENANCE' && $this->hasActiveWork($equipment)) {
            return back()
                ->withInput()
                ->withErrors(['status' => 'Equipment sedang dikerjakan melalui Work Order. Status akan kembali otomatis setelah Work Order selesai atau dibatalkan.']);
        }

        $equipment->update($data);

        return redirect()
            ->route('equipment.show', $equipment)
            ->with('success', 'Equipment berhasil diperbarui.');
    }

    /**
     * Aturan validasi untuk data aset (semua opsional).
     * Kondisi diisi dalam persen (0-100) dan disimpan sebagai 0-1.
     */
    private function assetRules(): array
    {
        return [
            'division'          => ['nullable', 'string', 'max:100'],
            'floor'             => ['nullable', 'string', 'max:30'],
            'category'          => ['nullable', Rule::in(['UTILITY', 'NON_UTILITY'])],
            'asset_group'       => ['nullable', 'string', 'max:30'],
            'specification'     => ['nullable', 'string', 'max:150'],
            'year_acquired'     => ['nullable', 'integer', 'between:1900,2100'],
            'condition_percent' => ['nullable', 'numeric', 'between:0,100'],
            'quantity'          => ['nullable', 'integer', 'min:0'],
            'unit_price'        => ['nullable', 'numeric', 'min:0'],
            'total_value'       => ['nullable', 'numeric', 'min:0'],
            'estimated_value'   => ['nullable', 'numeric', 'min:0'],
        ];
    }

    private function normalizeAsset(array $data): array
    {
        $percent = $data['condition_percent'] ?? null;
        $data['condition_rate'] = $percent !== null ? round($percent / 100, 2) : null;
        unset($data['condition_percent']);

        return $data;
    }

    /** Nilai unik (tanpa yang kosong) untuk pilihan filter divisi / lantai. */
    private function distinctValues(string $column)
    {
        return Equipment::whereNotNull($column)->where($column, '!=', '')
            ->distinct()->orderBy($column)->pluck($column);
    }

    /**
     * Halaman Lokasi Peralatan: nama item beserta divisi, lantai, dan lokasi detail,
     * lengkap dengan pengisian massal.
     */
    public function locations(Request $request)
    {
        $items = Equipment::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->q . '%';

                $query->where(function ($w) use ($term) {
                    $w->where('equipment_code', 'like', $term)
                        ->orWhere('name', 'like', $term)
                        ->orWhere('location', 'like', $term)
                        ->orWhere('division', 'like', $term);
                });
            })
            ->when($request->filled('group'), fn ($q) => $q->where('asset_group', $request->group))
            ->when($request->filled('division'), fn ($q) => $q->where('division', $request->division))
            ->when($request->filled('floor'), fn ($q) => $q->where('floor', $request->floor))
            ->when($request->boolean('unset'), function ($q) {
                $q->where(function ($w) {
                    $w->whereNull('division')->orWhere('division', '')
                        ->orWhereNull('floor')->orWhere('floor', '');
                });
            })
            ->orderBy('equipment_code')
            ->paginate(50)
            ->withQueryString();

        $summary = Equipment::selectRaw("COALESCE(NULLIF(division, ''), '(Belum diisi)') as divisi, COALESCE(NULLIF(floor, ''), '-') as lantai, COUNT(*) as jumlah")
            ->groupByRaw("COALESCE(NULLIF(division, ''), '(Belum diisi)'), COALESCE(NULLIF(floor, ''), '-')")
            ->orderBy('divisi')
            ->orderBy('lantai')
            ->get();

        return view('equipment.locations', [
            'items'     => $items,
            'summary'   => $summary,
            'divisions' => $this->distinctValues('division'),
            'floors'    => $this->distinctValues('floor'),
            'canWrite'  => in_array(auth()->user()?->role, ['SUPERADMIN', 'ADMIN'], true),
        ]);
    }

    /** Mengisi divisi / lantai / lokasi detail untuk banyak peralatan sekaligus. */
    public function updateLocations(Request $request)
    {
        $this->authorizeWrite();

        $data = $request->validate([
            'ids'      => ['required', 'array', 'min:1', 'max:500'],
            'ids.*'    => ['integer', 'exists:equipment,id'],
            'division' => ['nullable', 'string', 'max:100'],
            'floor'    => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:255'],
        ], [
            'ids.required' => 'Pilih minimal satu peralatan.',
        ]);

        $values = array_filter([
            'division' => $data['division'] ?? null,
            'floor'    => $data['floor'] ?? null,
            'location' => $data['location'] ?? null,
        ], fn ($v) => $v !== null && trim($v) !== '');

        if (! $values) {
            return back()->with('error', 'Isi minimal satu: Divisi, Lantai, atau Lokasi detail.');
        }

        $count = Equipment::whereIn('id', $data['ids'])->update($values + ['updated_at' => now()]);

        activity('equipment')
            ->causedBy($request->user())
            ->withProperties(['ids' => $data['ids'], 'values' => $values])
            ->log("Lokasi {$count} peralatan diperbarui");

        return back()->with('success', "Lokasi {$count} peralatan berhasil diperbarui.");
    }

    private function hasActiveWork(Equipment $equipment): bool
    {
        return WorkOrder::where('equipment_id', $equipment->id)
            ->whereIn('status', ['IN_PROGRESS', 'ON_HOLD'])
            ->exists();
    }

    /**
     * Generate QR Code equipment.
     *
     * QR Code berisi URL menuju halaman
     * detail equipment.
     */
   public function qr(Equipment $equipment)
    {
        $url = route('equipment.show', $equipment);
    
        $svg = QrCode::format('svg')
            ->size(400)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($url);
    
        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Menyimpan equipment baru.
     */
    public function store(Request $request)
    {
        $this->authorizeWrite();

        $data = $request->validate([
            'equipment_code' => [
                'required',
                'string',
                'max:100',
                'unique:equipment,equipment_code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    'ACTIVE',
                    'MAINTENANCE',
                    'INACTIVE',
                ]),
            ],
        ] + $this->assetRules());

        $data = $this->normalizeAsset($data);

        Equipment::create($data);

        return back()->with(
            'success',
            'Equipment berhasil ditambahkan.'
        );
    }

    /**
     * Menghapus equipment.
     */
    public function destroy(Equipment $equipment)
    {
        $this->authorizeWrite();

        if (
            $equipment->maintenanceRequests()->exists()
            || WorkOrder::where('equipment_id', $equipment->id)->exists()
            || $equipment->downtimes()->exists()
            || $equipment->preventiveMaintenances()->exists()
        ) {
            return back()->with(
                'error',
                'Equipment tidak dapat dihapus karena memiliki riwayat maintenance, Work Order, downtime, atau jadwal preventive. Ubah status menjadi INACTIVE.'
            );
        }

        $equipment->delete();

        return back()->with(
            'success',
            'Equipment berhasil dihapus.'
        );
    }
}