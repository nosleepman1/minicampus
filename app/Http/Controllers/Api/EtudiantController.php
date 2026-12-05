<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\etudiants\StoreEtudiantRequest;
use App\Http\Requests\etudiants\UpdateEtudiantRequest;
use App\Http\Resources\EtudiantResource;
use App\Models\Etudiant;
use App\Models\User;
use App\Utils\ApiResponse;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Etudiant::with('user')->paginate(10);
        $response = EtudiantResource::collection($etudiants);

        return ApiResponse::success($response, 'Etudiants retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEtudiantRequest $request)
    {
        $data = $request->validated();

        $user = User::find($data['user_id']);

        if(!$user) {
            return ApiResponse::error('User not found', 404);
        }

        $etudiant = Etudiant::create($data);
        
        return ApiResponse::success($etudiant, 'Etudiant created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etudiant = Etudiant::with('user')->find($id);

        if(!$etudiant) {
            return ApiResponse::error('Etudiant not found', 404);
        }

        return ApiResponse::success($etudiant, 'Etudiant retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEtudiantRequest $request, string $id)
    {
        $etudiant = Etudiant::find($id);

        if(!$etudiant) {
            return ApiResponse::error('Etudiant not found', 404);
        }

        $data = $request->validated();

        $etudiant->update($data);

        return ApiResponse::success($etudiant, 'Etudiant updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etudiant = Etudiant::find($id);

        if(!$etudiant) {
            return ApiResponse::error('Etudiant not found', 404);
        }

        $etudiant->delete();
        return ApiResponse::success(null, 'Etudiant deleted successfully');
    }
}
