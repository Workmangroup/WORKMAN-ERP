<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// À placer après active.company. Exige un droit précis sur la société active, sinon 403.
class RequireCompanyRight
{
    public function handle(Request $request, Closure $next, string $right): Response
    {
        $company = $request->attributes->get('active_company');
        if (! $company instanceof Company || ! $request->user()->hasCompanyRight($company, $right)) {
            return response()->json(['message' => 'Droit insuffisant pour cette société.'], 403);
        }

        return $next($request);
    }
}
