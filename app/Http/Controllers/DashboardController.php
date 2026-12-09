<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response|\Illuminate\Contracts\View\View
    {
        $user = $request->user();

        return match ($user->role) {
            User::ROLE_ADMIN => view('dashboards.admin'),
            User::ROLE_FLORIST => view('dashboards.florist'),
            User::ROLE_COURIER => view('dashboards.courier'),
            User::ROLE_CUSTOMER => view('dashboards.customer'),

            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    }
}