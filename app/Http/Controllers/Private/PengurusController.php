<?php

namespace App\Http\Controllers\Private;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\Pengurus;
use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class PengurusController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $divisiId = $request->query('divisi_id');

        $penguruses = Pengurus::query()
            ->with('divisi')
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';
                $query->where(function ($subQuery) use ($pattern): void {
                    $subQuery->whereRaw('LOWER(nama) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(nim) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(jabatan) LIKE ?', [$pattern]);
                });
            })
            ->when($divisiId, fn ($query) => $query->where('divisi_id', $divisiId))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $divisis = Divisi::query()->orderBy('nama')->get();

        return view('private.pengurus.index', compact('penguruses', 'divisis', 'search', 'divisiId'));
    }

    public function create(): View
    {
        $divisis = Divisi::query()->where('is_active', true)->orderBy('nama')->get();

        return view('private.pengurus.create', compact('divisis'));
    }

    protected function routePrefix(Request $request): string
    {
        return $request->user()?->role === 'staff' ? 'staff' : 'admin';
    }

    public function store(Request $request, CloudinaryService $cloudinary): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nim' => ['nullable', 'string', 'max:30', 'unique:pengurus,nim'],
            'jabatan' => ['required', 'string', 'max:100'],
            'divisi_id' => ['nullable', 'integer', 'exists:divisis,id'],
            'angkatan' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'is_active' => ['required', 'boolean'],
        ]);

        unset($validated['image']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if ($file !== null) {
                try {
                    $upload = $cloudinary->upload($file, 'pengurus');
                } catch (RuntimeException $e) {
                    return back()->withInput()->with('error', $e->getMessage());
                }

                $validated['image_url'] = $upload['secure_url'];
                $validated['image_public_id'] = $upload['public_id'];
            }
        }

        Pengurus::create($validated);

        return redirect()->route($this->routePrefix($request).'.pengurus.index')->with('status', 'Data pengurus berhasil ditambahkan.');
    }

    public function edit(Pengurus $pengurus): View
    {
        $divisis = Divisi::query()->orderBy('nama')->get();

        return view('private.pengurus.edit', compact('pengurus', 'divisis'));
    }

    public function update(Request $request, Pengurus $pengurus, CloudinaryService $cloudinary): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nim' => ['nullable', 'string', 'max:30', Rule::unique('pengurus', 'nim')->ignore($pengurus->id)],
            'jabatan' => ['required', 'string', 'max:100'],
            'divisi_id' => ['nullable', 'integer', 'exists:divisis,id'],
            'angkatan' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'is_active' => ['required', 'boolean'],
        ]);

        unset($validated['image']);

        $previousPublicId = $pengurus->image_public_id;
        $uploadedPublicId = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if ($file !== null) {
                try {
                    $upload = $cloudinary->upload($file, 'pengurus');
                } catch (RuntimeException $e) {
                    return back()->withInput()->with('error', $e->getMessage());
                }

                $validated['image_url'] = $upload['secure_url'];
                $validated['image_public_id'] = $upload['public_id'];
                $uploadedPublicId = $upload['public_id'];
            }
        }

        $pengurus->update($validated);

        if ($uploadedPublicId !== null && ! empty($previousPublicId) && $previousPublicId !== $uploadedPublicId) {
            $cloudinary->destroy($previousPublicId);
        }

        return redirect()->route($this->routePrefix($request).'.pengurus.index')->with('status', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengurus $pengurus, CloudinaryService $cloudinary): RedirectResponse
    {
        $publicId = $pengurus->image_public_id;

        $pengurus->delete();

        if (! empty($publicId)) {
            $cloudinary->destroy($publicId);
        }

        return redirect()->route($this->routePrefix($request).'.pengurus.index')->with('status', 'Data pengurus berhasil dihapus.');
    }

    public function toggleActive(Pengurus $pengurus): RedirectResponse
    {
        $pengurus->update(['is_active' => ! $pengurus->is_active]);

        return back()->with('status', $pengurus->is_active ? 'Pengurus berhasil diaktifkan.' : 'Pengurus berhasil dinonaktifkan.');
    }
}
