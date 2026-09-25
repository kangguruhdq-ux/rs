<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageRequest;
use App\Models\Article;
use App\Models\Clinic;
use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\Document;
use App\Models\HospitalFacility;
use App\Models\HospitalService;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $clinics = Clinic::where('is_active', true)->withCount('doctors')->take(6)->get();
        $doctors = Doctor::where('status', 'ACTIVE')->with('clinic')->take(4)->get();
        $services = HospitalService::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $facilities = HospitalFacility::where('is_active', true)->orderBy('sort_order')->take(4)->get();
        $articles = Article::where('status', Article::STATUS_PUBLISHED)->latest('published_at')->take(3)->get();

        return view('public.home', compact('clinics', 'doctors', 'services', 'facilities', 'articles'));
    }

    public function about(): View
    {
        $facilities = HospitalFacility::where('is_active', true)->orderBy('sort_order')->get();
        return view('public.about', compact('facilities'));
    }

    public function clinics(): View
    {
        $clinics = Clinic::where('is_active', true)
            ->with(['doctors' => fn($q) => $q->where('status', 'ACTIVE')])
            ->get();

        return view('public.clinics', compact('clinics'));
    }

    public function doctors(Request $request): View
    {
        $query = Doctor::where('status', 'ACTIVE')->with(['clinic', 'schedules']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('specialization', 'LIKE', "%{$search}%");
            });
        }

        if ($clinicId = $request->input('clinic_id')) {
            $query->where('clinic_id', $clinicId);
        }

        $doctors = $query->paginate(8)->withQueryString();
        $clinics = Clinic::where('is_active', true)->get();

        return view('public.doctors', compact('doctors', 'clinics'));
    }

    public function services(): View
    {
        $services = HospitalService::where('is_active', true)->orderBy('sort_order')->get();
        return view('public.services', compact('services'));
    }

    public function facilities(): View
    {
        $facilities = HospitalFacility::where('is_active', true)->orderBy('sort_order')->get();
        return view('public.facilities', compact('facilities'));
    }

    public function emergency(): View
    {
        return view('public.emergency');
    }

    public function articles(Request $request): View
    {
        $query = Article::where('status', Article::STATUS_PUBLISHED)->with('category')->latest('published_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('excerpt', 'LIKE', "%{$search}%");
            });
        }

        $articles = $query->paginate(6)->withQueryString();

        return view('public.articles.index', compact('articles'));
    }

    public function articleDetail(string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->where('status', Article::STATUS_PUBLISHED)
            ->with(['category', 'author'])
            ->firstOrFail();

        $recentArticles = Article::where('status', Article::STATUS_PUBLISHED)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('public.articles.show', compact('article', 'recentArticles'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function submitContact(ContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => ContactMessage::STATUS_NEW,
        ]);

        return back()->with('success', 'Pesan Anda telah berhasil dikirimkan. Tim kami akan segera menindaklanjuti pertanyaan Anda.');
    }

    public function verifyDocument(string $documentCode): View
    {
        $document = Document::where('document_code', $documentCode)->first();

        // Mask patient name for data privacy
        $maskedName = null;
        if ($document && $document->patient) {
            $fullName = $document->patient->full_name;
            $words = explode(' ', $fullName);
            $maskedWords = array_map(function ($w) {
                return mb_substr($w, 0, 1) . str_repeat('*', max(1, mb_strlen($w) - 1));
            }, $words);
            $maskedName = implode(' ', $maskedWords);
        }

        return view('public.verify-document', compact('document', 'documentCode', 'maskedName'));
    }
}
