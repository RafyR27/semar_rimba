<?php

namespace App\Http\Controllers\Private;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class DivisiController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $divisis = Divisi::query()
            ->withCount('pengurus')
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';
                $query->whereRaw('LOWER(nama) LIKE ?', [$pattern]);
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('private.divisi.index', compact('divisis', 'search'));
    }

    public function create(): View
    {
        return view('private.divisi.create');
    }

    protected function routePrefix(Request $request): string
    {
        return $request->user()?->role === 'staff' ? 'staff' : 'admin';
    }

    public function store(Request $request, CloudinaryService $cloudinary): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:divisis,nama'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'is_active' => ['required', 'boolean'],
        ]);

        unset($validated['image']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if ($file !== null) {
                try {
                    $upload = $cloudinary->upload($file, 'divisi');
                } catch (RuntimeException $e) {
                    return back()->withInput()->with('error', $e->getMessage());
                }

                $validated['image_url'] = $upload['secure_url'];
                $validated['image_public_id'] = $upload['public_id'];
            }
        }

        Divisi::create($validated);

        return redirect()->route($this->routePrefix($request).'.divisi.index')->with('status', 'Divisi berhasil ditambahkan.');
    }

    public function edit(Divisi $divisi): View
    {
        return view('private.divisi.edit', compact('divisi'));
    }

    public function update(Request $request, Divisi $divisi, CloudinaryService $cloudinary): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:divisis,nama,'.$divisi->id],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'is_active' => ['required', 'boolean'],
        ]);

        unset($validated['image']);

        $previousPublicId = $divisi->image_public_id;
        $uploadedPublicId = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if ($file !== null) {
                try {
                    $upload = $cloudinary->upload($file, 'divisi');
                } catch (RuntimeException $e) {
                    return back()->withInput()->with('error', $e->getMessage());
                }

                $validated['image_url'] = $upload['secure_url'];
                $validated['image_public_id'] = $upload['public_id'];
                $uploadedPublicId = $upload['public_id'];
            }
        }

        $divisi->update($validated);

        if ($uploadedPublicId !== null && ! empty($previousPublicId) && $previousPublicId !== $uploadedPublicId) {
            $cloudinary->destroy($previousPublicId);
        }

        return redirect()->route($this->routePrefix($request).'.divisi.index')->with('status', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Request $request, Divisi $divisi, CloudinaryService $cloudinary): RedirectResponse
    {
        $publicId = $divisi->image_public_id;

        $divisi->delete();

        if (! empty($publicId)) {
            $cloudinary->destroy($publicId);
        }

        return redirect()->route($this->routePrefix($request).'.divisi.index')->with('status', 'Divisi berhasil dihapus. Data pengurus tetap tersimpan, tetapi tidak lagi terhubung ke divisi tersebut.');
    }

    public function toggleActive(Divisi $divisi): RedirectResponse
    {
        $divisi->update(['is_active' => ! $divisi->is_active]);

        return back()->with('status', $divisi->is_active ? 'Divisi berhasil diaktifkan.' : 'Divisi berhasil dinonaktifkan.');
    }
}
