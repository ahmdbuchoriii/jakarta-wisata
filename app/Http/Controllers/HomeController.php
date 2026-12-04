<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik dengan pendekatan editorial.
     */
    public function index(): View
    {
        $categories = Category::withCount(['destinations' => function ($query) {
            $query->where('status', 'active');
        }])->orderBy('name')->get();

        $featuredDestinations = Destination::with(['category', 'tickets'])
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        $totalDestinations = Destination::where('status', 'active')->count();

        return view('home.index', compact('categories', 'featuredDestinations', 'totalDestinations'));
    }
}
