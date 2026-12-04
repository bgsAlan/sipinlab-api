<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KondisiResource;
use App\Models\Kondisi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KondisiController extends Controller
{
    /** GET /api/Kondisi */
    public function index()
    {
        return KondisiResource::collection(
            Kondisi::withCount("alat")->orderBy("nama")->get(),
        );
    }

    /** POST /api/Kondisi */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            "nama" => ["required", "string", "max:100", "unique:Kondisi,nama"],
            "deskripsi" => ["nullable", "string", "max:500"],
        ]);

        $Kondisi = Kondisi::create($data);

        return (new KondisiResource($Kondisi))
            ->additional(["message" => "Kondisi berhasil ditambahkan."])
            ->response()
            ->setStatusCode(201);
    }

    /** GET /api/Kondisi/{Kondisi} */
    public function show(Kondisi $Kondisi): KondisiResource
    {
        return new KondisiResource($Kondisi->loadCount("alat"));
    }

    /** PUT /api/Kondisi/{Kondisi} */
    public function update(Request $request, Kondisi $Kondisi): KondisiResource
    {
        $data = $request->validate([
            "nama" => [
                "required",
                "string",
                "max:100",
                Rule::unique("Kondisi", "nama")->ignore($Kondisi->id),
            ],
            "deskripsi" => ["nullable", "string", "max:500"],
        ]);

        $Kondisi->update($data);

        return (new KondisiResource($Kondisi))->additional([
            "message" => "Kondisi berhasil diperbarui.",
        ]);
    }

    /** DELETE /api/Kondisi/{Kondisi} (khusus admin) */
    public function destroy(Request $request, Kondisi $Kondisi): JsonResponse
    {
        abort_unless(
            $request->user()->isAdmin(),
            403,
            "Hanya admin yang boleh menghapus data.",
        );

        if ($Kondisi->alat()->exists()) {
            return response()->json(
                [
                    "message" =>
                        "Kondisi tidak dapat dihapus karena masih memiliki data alat.",
                ],
                422,
            );
        }

        $Kondisi->delete();

        return response()->json(["message" => "Kondisi berhasil dihapus."]);
    }
}
