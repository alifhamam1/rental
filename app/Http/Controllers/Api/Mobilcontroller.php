<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mobil\CreateRequest;
use App\Http\Requests\Mobil\GetAllRequest;
use App\Http\Requests\Mobil\UpdateRequest;
use App\Models\Mobil;

class MobilController extends Controller
{
    /**
     * GET /api/mobil (public): listing dengan filter/sort/pagination.
     */
    public function index(GetAllRequest $request)
    {
        $data = $request->validated();
        $filter = $data['filter'] ?? [];

        $query = Mobil::query();

        // Pencarian kata kunci (merk, model, nomor_polisi)
        if (!empty($data['q'])) {
            $q = $data['q'];
            $query->where(function ($qb) use ($q) {
                $qb->where('merk', 'like', "%{$q}%")
                    ->orWhere('model', 'like', "%{$q}%")
                    ->orWhere('nomor_polisi', 'like', "%{$q}%");
            });
        }

        // Filter status jika ada
        if (!empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        // Catatan: filter kategori belum diimplementasikan karena belum ada relasi

        $sort = $data['sort'] ?? 'created_at';
        $order = $data['order'] ?? 'desc';

        $query->orderBy($sort, $order);

        $perPage = $data['per_page'] ?? 15;
        $items = $query->paginate($perPage)->appends($request->query());

        return response()->json($items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        $data = $request->validated();
        $mobil = Mobil::create($data);

        return response()->json([
            'message' => 'Mobil berhasil dibuat',
            'data' => $mobil,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Mobil $mobil)
    {
        return response()->json($mobil);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Mobil $mobil)
    {
        $data = $request->validated();
        $mobil->fill($data);
        $mobil->save();

        return response()->json([
            'message' => 'Mobil berhasil diperbarui',
            'data' => $mobil,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mobil $mobil)
    {
        $mobil->delete();

        return response()->json([
            'message' => 'Mobil berhasil dihapus',
        ], 200);
    }
}
