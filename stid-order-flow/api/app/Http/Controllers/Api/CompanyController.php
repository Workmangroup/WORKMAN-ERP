<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    // Ne liste que les sociétés auxquelles l'utilisateur est rattaché (refus par défaut).
    public function index(Request $request): JsonResponse
    {
        $companies = $request->user()->companies()
            ->orderBy('code')
            ->get(['companies.id', 'companies.code', 'companies.name']);

        return response()->json(['data' => $companies]);
    }

    public function sites(Request $request, Company $company): JsonResponse
    {
        // Contrôle côté serveur : l'utilisateur doit être rattaché à la société demandée.
        abort_unless($request->user()->companies()->whereKey($company->id)->exists(), 403);

        return response()->json([
            'data' => $company->sites()->orderBy('code')->get(['id', 'code', 'name']),
        ]);
    }

    // Sites de la société active (en-tête X-Company-Id), sans identifiant dans l'URL.
    public function activeSites(Request $request): JsonResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('active_company');

        return response()->json([
            'company' => ['id' => $company->id, 'code' => $company->code],
            'data' => $company->sites()->orderBy('code')->get(['id', 'code', 'name']),
        ]);
    }
}
