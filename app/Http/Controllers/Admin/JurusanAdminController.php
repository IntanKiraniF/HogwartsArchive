<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Jurusan;
use App\Models\Category;

class JurusanAdminController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::with('category')->get();
        return view('admin.jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.jurusan.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/jurusan'), $imageName);
        }

        Jurusan::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image'       => $imageName
        ]);

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil ditambahkan');
    }

    public function edit(Jurusan $jurusan)
    {
        $categories = Category::all();
        return view('admin.jurusan.edit', compact('jurusan', 'categories'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($jurusan->image && file_exists(public_path('uploads/jurusan/' . $jurusan->image))) {
                unlink(public_path('uploads/jurusan/' . $jurusan->image));
            }
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/jurusan'), $imageName);
            $jurusan->image = $imageName;
        }

        $jurusan->name        = $request->name;
        $jurusan->slug        = Str::slug($request->name);
        $jurusan->category_id = $request->category_id;
        $jurusan->description = $request->description;
        $jurusan->save();

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil diupdate');
    }

    public function destroy(Jurusan $jurusan)
    {
        if ($jurusan->image && file_exists(public_path('uploads/jurusan/' . $jurusan->image))) {
            unlink(public_path('uploads/jurusan/' . $jurusan->image));
        }
        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil dihapus');
    }
}
