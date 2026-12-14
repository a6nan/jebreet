<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = SportCategory::withCount('courts')->latest()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:100', 'unique:sport_categories,slug'],
            'icon' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = ! empty($data['slug']) ? Str::slug($data['slug'], '_') : Str::slug($data['name'], '_');
        if (SportCategory::where('slug', $slug)->exists()) {
            return back()->withErrors(['slug' => 'Slug kategori sudah digunakan.'])->withInput();
        }

        SportCategory::create([
            'name' => $data['name'],
            'slug' => $slug,
            'icon' => $data['icon'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return back()->with('status', 'Kategori olahraga berhasil ditambahkan.');
    }

    public function update(Request $request, SportCategory $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('sport_categories', 'slug')->ignore($category->id)],
            'icon' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = ! empty($data['slug']) ? Str::slug($data['slug'], '_') : Str::slug($data['name'], '_');
        if (SportCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            return back()->withErrors(['slug' => 'Slug kategori sudah digunakan.'])->withInput();
        }

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'icon' => $data['icon'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Kategori olahraga berhasil diperbarui.');
    }

    public function destroy(SportCategory $category)
    {
        $category->delete();

        return back()->with('status', 'Kategori olahraga berhasil dihapus.');
    }
}
