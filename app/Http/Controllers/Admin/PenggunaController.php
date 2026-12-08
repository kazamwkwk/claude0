<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->query('q');

        $pengguna = User::withCount('pembelian')
            ->where('user_level', 'Pengguna')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('user_fullname', 'like', '%'.$keyword.'%')
                        ->orWhere('user_username', 'like', '%'.$keyword.'%')
                        ->orWhere('user_email', 'like', '%'.$keyword.'%');
                });
            })
            ->orderByDesc('user_id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.pengguna.index', ['pengguna' => $pengguna]);
    }
}
