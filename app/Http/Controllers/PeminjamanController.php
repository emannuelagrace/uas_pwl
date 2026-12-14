<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peralatan = Peralatan::with('user')
            ->withCount('registrations')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%' . mb_strtolower(trim((string) $request->input('q'))) . '%';
                $query->whereRaw('LOWER(title) LIKE ?', [$keyword]);
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category'));
            })
            ->latest('date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('peralatan'));
    }
}
