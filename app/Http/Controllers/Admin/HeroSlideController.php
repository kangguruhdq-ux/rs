<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'tag' => ['nullable', 'string', 'max:100'],
            'badge' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:25600'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul slide hero wajib diisi.',
            'image.required' => 'Foto slide hero wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar yang valid.',
            'image.max' => 'Ukuran foto maksimal adalah 25 MB.',
        ]);

        $imagePath = $request->file('image')->store('hero-slides', 'public');

        $slide = HeroSlide::create([
            'title' => $validated['title'],
            'tag' => $validated['tag'] ?? 'Informasi RS',
            'badge' => $validated['badge'] ?? 'Layanan Rumah Sakit',
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'button_text' => $validated['button_text'] ?? 'Pendaftaran Pasien Online',
            'button_url' => $validated['button_url'] ?? '/patient/appointments/create',
            'sort_order' => $validated['sort_order'] ?? (HeroSlide::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::record('HERO_SLIDE_CREATED', $slide, null, ['title' => $slide->title], Auth::id());

        return redirect()->route('admin.web-settings.index', ['tab' => 'hero'])
            ->with('success', "Slide hero \"{$slide->title}\" berhasil ditambahkan dan langsung aktif di beranda.");
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'tag' => ['nullable', 'string', 'max:100'],
            'badge' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:25600'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul slide hero wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar yang valid.',
            'image.max' => 'Ukuran foto maksimal adalah 25 MB.',
        ]);

        $imagePath = $heroSlide->image;
        if ($request->hasFile('image')) {
            if ($heroSlide->image && !str_starts_with($heroSlide->image, 'images/') && Storage::disk('public')->exists($heroSlide->image)) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $imagePath = $request->file('image')->store('hero-slides', 'public');
        }

        $heroSlide->update([
            'title' => $validated['title'],
            'tag' => $validated['tag'] ?? $heroSlide->tag,
            'badge' => $validated['badge'] ?? $heroSlide->badge,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'button_text' => $validated['button_text'] ?? $heroSlide->button_text,
            'button_url' => $validated['button_url'] ?? $heroSlide->button_url,
            'sort_order' => $validated['sort_order'] ?? $heroSlide->sort_order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::record('HERO_SLIDE_UPDATED', $heroSlide, null, ['title' => $heroSlide->title], Auth::id());

        return redirect()->route('admin.web-settings.index', ['tab' => 'hero'])
            ->with('success', "Slide hero \"{$heroSlide->title}\" berhasil diperbarui.");
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $title = $heroSlide->title;

        if ($heroSlide->image && !str_starts_with($heroSlide->image, 'images/') && Storage::disk('public')->exists($heroSlide->image)) {
            Storage::disk('public')->delete($heroSlide->image);
        }

        $heroSlide->delete();

        AuditLog::record('HERO_SLIDE_DELETED', null, null, ['title' => $title], Auth::id());

        return redirect()->route('admin.web-settings.index', ['tab' => 'hero'])
            ->with('success', "Slide hero \"{$title}\" berhasil dihapus.");
    }

    public function toggle(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->update(['is_active' => ! $heroSlide->is_active]);

        $status = $heroSlide->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.web-settings.index', ['tab' => 'hero'])
            ->with('success', "Slide \"{$heroSlide->title}\" berhasil {$status}.");
    }
}
