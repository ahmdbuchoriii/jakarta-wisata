<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    /**
     * Tampilkan daftar seluruh destinasi wisata aktif dengan pencarian & filter.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $categorySlug = $request->input('category');

        $query = Destination::with(['category', 'tickets'])
            ->where('status', 'active');

        // Filter pencarian berdasarkan nama atau alamat wisata
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori (slug)
        if (!empty($categorySlug) && $categorySlug !== 'all') {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $destinations = $query->latest()->paginate(9)->withQueryString();

        $categories = Category::withCount(['destinations' => function ($q) {
            $q->where('status', 'active');
        }])->get();

        $selectedCategory = $categorySlug ? Category::where('slug', $categorySlug)->first() : null;

        return view('destinations.index', compact('destinations', 'categories', 'search', 'categorySlug', 'selectedCategory'));
    }

    /**
     * Tampilkan detail destinasi wisata.
     */
    public function show(string $slug): View
    {
        $destination = Destination::with(['category', 'activeTickets'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        // Rekomendasi destinasi lain dalam kategori yang sama
        $relatedDestinations = Destination::with(['category', 'tickets'])
            ->where('category_id', $destination->category_id)
            ->where('id', '!=', $destination->id)
            ->where('status', 'active')
            ->take(3)
            ->get();

        return view('destinations.show', compact('destination', 'relatedDestinations'));
    }
}
