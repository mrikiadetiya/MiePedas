<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('category');

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menus = $query->latest()->get();
        $categories = Category::all();

        return view('admin.menu', compact('menus', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menus', 'public');
            $imagePath = '/storage/' . $path;
        }

        Menu::create([
            'name'         => $validated['name'],
            'category_id'  => $validated['category_id'],
            'description'  => $validated['description'] ?? null,
            'price'        => $validated['price'],
            'image'        => $imagePath,
            'is_available' => $request->has('is_available') ? 1 : 0,
        ]);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $validated['name'] . '" berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menus', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $validated['is_available'] = $request->has('is_available') ? 1 : 0;

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $name = $menu->name;
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $name . '" berhasil dihapus!');
    }
}
