<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Société active : en-tête X-Company-Id. Refus par défaut : sans en-tête, 400 ; société non
// rattachée à l'utilisateur, 403. La société active est posée sur la requête (activeCompany()).
class EnsureActiveCompany
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->header('X-Company-Id');
        if (! is_string($id) || ! ctype_digit($id)) {
            return response()->json(['message' => 'En-tête X-Company-Id requis.'], 400);
        }

        $company = $request->user()->companies()->whereKey((int) $id)->first();
        if (! $company) {
            return response()->json(['message' => 'Accès refusé à cette société.'], 403);
        }

        $request->attributes->set('active_company', $company);

        return $next($request);
    }
}
