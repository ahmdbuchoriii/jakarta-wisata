<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DestinationController extends Controller
{
    /**
     * Tampilkan daftar seluruh tempat wisata dengan pencarian & filter.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $status = $request->input('status');

        $query = Destination::with(['category', 'tickets']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $destinations = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.destinations.index', compact(
            'destinations',
            'categories',
            'search',
            'categoryId',
            'status'
        ));
    }

    /**
     * Tampilkan form penambahan tempat wisata baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.destinations.create', compact('categories'));
    }

    /**
     * Simpan data tempat wisata baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'category_id'   => ['required', 'exists:categories,id'],
            'description'   => ['required', 'string'],
            'address'       => ['required', 'string'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'        => ['required', 'in:active,inactive'],
        ], [
            'name.required'        => 'Nama tempat wisata wajib diisi.',
            'category_id.required' => 'Kategori wisata wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'description.required' => 'Deskripsi tempat wisata wajib diisi.',
            'address.required'     => 'Alamat tempat wisata wajib diisi.',
            'image.image'          => 'File yang diunggah harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus berupa JPG, JPEG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal adalah 2 MB.',
            'status.required'      => 'Status tempat wisata wajib ditentukan.',
        ]);

        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $counter = 1;

        while (Destination::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('destinations', 'public');
        }

        $destination = Destination::create([
            'category_id'   => $request->category_id,
            'name'          => $request->name,
            'slug'          => $slug,
            'description'   => $request->description,
            'address'       => $request->address,
            'opening_hours' => $request->opening_hours,
            'image'         => $imagePath,
            'status'        => $request->status,
        ]);

        return redirect()->route('admin.destinations.index')
            ->with('success', "Tempat wisata '{$destination->name}' berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail lengkap tempat wisata.
     */
    public function show(Destination $destination): View
    {
        $destination->load(['category', 'tickets']);
        return view('admin.destinations.show', compact('destination'));
    }

    /**
     * Tampilkan form untuk mengedit data tempat wisata.
     */
    public function edit(Destination $destination): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.destinations.edit', compact('destination', 'categories'));
    }

    /**
     * Perbarui data tempat wisata di database.
     */
    public function update(Request $request, Destination $destination): RedirectResponse
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'category_id'   => ['required', 'exists:categories,id'],
            'description'   => ['required', 'string'],
            'address'       => ['required', 'string'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'        => ['required', 'in:active,inactive'],
        ], [
            'name.required'        => 'Nama tempat wisata wajib diisi.',
            'category_id.required' => 'Kategori wisata wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'description.required' => 'Deskripsi tempat wisata wajib diisi.',
            'address.required'     => 'Alamat tempat wisata wajib diisi.',
            'image.image'          => 'File yang diunggah harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus berupa JPG, JPEG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal adalah 2 MB.',
            'status.required'      => 'Status tempat wisata wajib ditentukan.',
        ]);

        // Perbarui slug jika nama berubah
        if ($destination->name !== $request->name) {
            $baseSlug = Str::slug($request->name);
            $slug = $baseSlug;
            $counter = 1;

            while (Destination::where('slug', $slug)->where('id', '!=', $destination->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $destination->slug = $slug;
        }

        // Tangani upload gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage jika bukan URL eksternal
            if (!empty($destination->image) && !str_starts_with($destination->image, 'http')) {
                if (Storage::disk('public')->exists($destination->image)) {
                    Storage::disk('public')->delete($destination->image);
                }
            }
            $destination->image = $request->file('image')->store('destinations', 'public');
        }

        $destination->category_id   = $request->category_id;
        $destination->name          = $request->name;
        $destination->description   = $request->description;
        $destination->address       = $request->address;
        $destination->opening_hours = $request->opening_hours;
        $destination->status        = $request->status;
        $destination->save();

        return redirect()->route('admin.destinations.index')
            ->with('success', "Tempat wisata '{$destination->name}' berhasil diperbarui.");
    }

    /**
     * Hapus tempat wisata dan tiket terkait.
     */
    public function destroy(Destination $destination): RedirectResponse
    {
        // Pastikan tidak ada transaksi terkait
        $hasOrderDetails = $destination->tickets()->whereHas('orderDetails')->exists();
        if ($hasOrderDetails) {
            return redirect()->route('admin.destinations.index')
                ->with('error', "Tempat wisata '{$destination->name}' tidak dapat dihapus karena memiliki riwayat transaksi pemesanan tiket.");
        }

        // Hapus file gambar jika ada di public storage
        if (!empty($destination->image) && !str_starts_with($destination->image, 'http')) {
            if (Storage::disk('public')->exists($destination->image)) {
                Storage::disk('public')->delete($destination->image);
            }
        }

        $name = $destination->name;

        // Hapus tiket terkait terlebih dahulu
        $destination->tickets()->delete();

        // Hapus tempat wisata
        $destination->delete();

        return redirect()->route('admin.destinations.index')
            ->with('success', "Tempat wisata '{$name}' dan tiket terkait berhasil dihapus.");
    }
}
