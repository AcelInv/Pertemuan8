<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\PegawaiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    protected PegawaiService $pegawaiService;

    public function __construct(PegawaiService $pegawaiService)
    {
        $this->pegawaiService = $pegawaiService;
    }

    public function index()
    {
        return response()->json(
            $this->pegawaiService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->pegawaiService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|digits_between:8,18|numeric|unique:pegawais,nip',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:pegawais,email'
        ]);

        return response()->json(
            $this->pegawaiService->create($validated),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nip' => [
                'required',
                'numeric',
                'digits_between:8,18',
                Rule::unique('pegawais')->ignore($id)
            ],
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => [
                'required',
                'email',
                Rule::unique('pegawais')->ignore($id)
            ]
        ]);

        return response()->json(
            $this->pegawaiService->update($id, $validated)
        );
    }

    public function destroy(int $id)
    {
        $this->pegawaiService->delete($id);

        return response()->json([
            'message' => 'Data pegawai berhasil dihapus'
        ]);
    }
}