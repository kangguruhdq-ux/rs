<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageRequest;
use App\Models\Article;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Document;
use App\Models\HospitalFacility;
use App\Models\HospitalService;
use App\Models\McuPackage;
use App\Models\Room;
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
        $mcuPackages = McuPackage::where('is_active', true)->orderBy('sort_order')->take(3)->get();

        return view('public.home', compact('clinics', 'doctors', 'services', 'facilities', 'articles', 'mcuPackages'));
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

    public function mcu(Request $request): View
    {
        $query = McuPackage::where('is_active', true)->orderBy('sort_order');

        if ($cat = $request->input('category')) {
            $query->where('category', $cat);
        }

        $packages = $query->get();
        $categories = McuPackage::where('is_active', true)->distinct()->pluck('category')->filter();

        return view('public.mcu', compact('packages', 'categories'));
    }

    public function bedAvailability(): View
    {
        $classes = ['VVIP', 'VIP', 'KELAS_1', 'KELAS_2', 'KELAS_3', 'ICU'];

        $rooms = Room::with('beds')->get();
        $bedStats = [];

        foreach ($classes as $cls) {
            $matchingRooms = $rooms->where('room_class', $cls);
            $allBeds = $matchingRooms->flatMap->beds;
            $total = $allBeds->count();
            $available = $allBeds->where('status', Bed::STATUS_AVAILABLE)->count();
            $occupied = $allBeds->where('status', Bed::STATUS_OCCUPIED)->count();
            $maintenance = $allBeds->whereIn('status', [Bed::STATUS_MAINTENANCE, Bed::STATUS_RESERVED])->count();

            $bedStats[$cls] = [
                'name' => match ($cls) {
                    'VVIP' => 'Super VIP (VVIP)',
                    'VIP' => 'Kamar VIP',
                    'KELAS_1' => 'Kelas I',
                    'KELAS_2' => 'Kelas II',
                    'KELAS_3' => 'Kelas III',
                    'ICU' => 'Intensive Care Unit (ICU / ICCU)',
                    default => $cls,
                },
                'total' => $total,
                'available' => $available,
                'occupied' => $occupied,
                'maintenance' => $maintenance,
                'avg_price' => $matchingRooms->avg('price_per_day') ?? 0,
            ];
        }

        $overall = [
            'total' => Bed::count(),
            'available' => Bed::where('status', Bed::STATUS_AVAILABLE)->count(),
            'occupied' => Bed::where('status', Bed::STATUS_OCCUPIED)->count(),
        ];

        return view('public.bed-availability', compact('bedStats', 'overall'));
    }

    public function schedules(Request $request): View
    {
        $clinics = Clinic::where('is_active', true)->get();
        $query = DoctorSchedule::where('status', 'ACTIVE')
            ->with(['doctor.clinic', 'clinic'])
            ->whereHas('doctor', fn ($q) => $q->where('status', 'ACTIVE'));

        if ($day = $request->input('day')) {
            $query->where('day_of_week', $day);
        }

        if ($clinicId = $request->input('clinic_id')) {
            $query->where('clinic_id', $clinicId);
        }

        $schedules = $query->orderBy('day_of_week')->orderBy('start_time')->get();

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        return view('public.schedules', compact('schedules', 'clinics', 'dayNames'));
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
