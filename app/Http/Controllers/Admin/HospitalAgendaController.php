<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HospitalAgenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HospitalAgendaController extends Controller
{
    public function index(Request $request): View
    {
        $query = HospitalAgenda::orderBy('event_date', 'desc');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('speaker', 'LIKE', "%{$search}%")
                  ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $agendas = $query->paginate(10)->withQueryString();
        $categories = HospitalAgenda::distinct()->pluck('category')->filter();

        return view('admin.agendas.index', compact('agendas', 'categories'));
    }

    public function create(): View
    {
        return view('admin.agendas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date'],
            'time_start' => ['nullable', 'date_format:H:i'],
            'time_end' => ['nullable', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:200'],
            'speaker' => ['nullable', 'string', 'max:200'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'registration_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'max:25600'], // max 25MB
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('agendas', 'public');
        }

        $agenda = HospitalAgenda::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(5),
            'category' => $validated['category'],
            'event_date' => $validated['event_date'],
            'time_start' => $validated['time_start'] ?? null,
            'time_end' => $validated['time_end'] ?? null,
            'location' => $validated['location'],
            'speaker' => $validated['speaker'] ?? null,
            'quota' => $validated['quota'] ?? 50,
            'description' => $validated['description'] ?? null,
            'registration_url' => $validated['registration_url'] ?? null,
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditLog::record('AGENDA_CREATED', $agenda, null, ['title' => $agenda->title], Auth::id());

        return redirect()->route('admin.agendas.index')->with('success', "Agenda {$agenda->title} berhasil ditambahkan.");
    }

    public function edit(HospitalAgenda $agenda): View
    {
        return view('admin.agendas.edit', compact('agenda'));
    }

    public function update(Request $request, HospitalAgenda $agenda): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date'],
            'time_start' => ['nullable'],
            'time_end' => ['nullable'],
            'location' => ['required', 'string', 'max:200'],
            'speaker' => ['nullable', 'string', 'max:200'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'registration_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'max:25600'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $old = $agenda->toArray();
        $imagePath = $agenda->image;

        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('agendas', 'public');
        }

        $agenda->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'event_date' => $validated['event_date'],
            'time_start' => $validated['time_start'] ?? null,
            'time_end' => $validated['time_end'] ?? null,
            'location' => $validated['location'],
            'speaker' => $validated['speaker'] ?? null,
            'quota' => $validated['quota'] ?? 50,
            'description' => $validated['description'] ?? null,
            'registration_url' => $validated['registration_url'] ?? null,
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditLog::record('AGENDA_UPDATED', $agenda, $old, $validated, Auth::id());

        return redirect()->route('admin.agendas.index')->with('success', "Agenda {$agenda->title} berhasil diperbarui.");
    }

    public function destroy(HospitalAgenda $agenda): RedirectResponse
    {
        if ($agenda->image && Storage::disk('public')->exists($agenda->image)) {
            Storage::disk('public')->delete($agenda->image);
        }

        $title = $agenda->title;
        $agenda->delete();

        AuditLog::record('AGENDA_DELETED', null, ['title' => $title], null, Auth::id());

        return redirect()->route('admin.agendas.index')->with('success', "Agenda {$title} berhasil dihapus.");
    }
}
