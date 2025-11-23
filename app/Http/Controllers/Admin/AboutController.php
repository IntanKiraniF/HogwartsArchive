<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::latest()->get();
        return view('admin.about.index', compact('about'));
    }

    public function create()
    {
        return view('admin.about.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'vision'      => 'nullable|string',
            'mission'     => 'nullable|string',
            'contact_info'=> 'nullable|array',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $data = $request->only(['title', 'description', 'vision', 'mission', 'contact_info']);
            $data['is_active'] = $request->has('is_active');

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('about', 'public');
            }

            About::create($data);

            return redirect()->route('admin.about.index')->with('success', 'About berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan About: '.$e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menambahkan About.']);
        }
    }

    public function show(About $about)
    {
        return view('admin.about.show', compact('about'));
    }

    public function edit(About $about)
    {
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request, About $about)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'vision'      => 'nullable|string',
            'mission'     => 'nullable|string',
            'contact_info'=> 'nullable|array',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $data = $request->only(['title', 'description', 'vision', 'mission', 'contact_info']);
            $data['is_active'] = $request->has('is_active');

            if ($request->hasFile('image')) {
                if ($about->image) {
                    Storage::disk('public')->delete($about->image);
                }
                $data['image'] = $request->file('image')->store('about', 'public');
            }

            $about->update($data);

            return redirect()->route('admin.about.index')->with('success', 'About berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Gagal update About: '.$e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat update About.']);
        }
    }

    public function destroy(About $about)
    {
        try {
            if ($about->image) {
                Storage::disk('public')->delete($about->image);
            }
            $about->delete();

            return redirect()->route('admin.about.index')->with('success', 'About berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Gagal hapus About: '.$e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus About.']);
        }
    }

    public function activate(About $about)
    {
        About::where('id', '!=', $about->id)->update(['is_active' => false]);
        $about->update(['is_active' => true]);

        return redirect()->route('admin.about.index')->with('success', 'About berhasil diaktifkan');
    }
}
