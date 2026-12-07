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
use App\Models\HospitalAgenda;
use App\Models\HospitalFacility;
use App\Models\HospitalService;
use App\Models\InsurancePartner;
use App\Models\McuPackage;
use App\Models\Medicine;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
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
        $agendas = HospitalAgenda::where('is_active', true)->orderBy('event_date', 'asc')->take(3)->get();
        $partners = InsurancePartner::where('is_active', true)->orderBy('sort_order')->take(8)->get();

        $bedSummary = [
            'total' => Bed::count(),
            'available' => Bed::where('status', Bed::STATUS_AVAILABLE)->count(),
            'vip' => Bed::whereHas('room', fn($q) => $q->whereIn('room_class', ['VVIP', 'VIP']))->where('status', Bed::STATUS_AVAILABLE)->count(),
            'standard' => Bed::whereHas('room', fn($q) => $q->whereIn('room_class', ['KELAS_1', 'KELAS_2']))->where('status', Bed::STATUS_AVAILABLE)->count(),
            'bpjs' => Bed::whereHas('room', fn($q) => $q->where('room_class', 'KELAS_3'))->where('status', Bed::STATUS_AVAILABLE)->count(),
            'icu' => Bed::whereHas('room', fn($q) => $q->where('room_class', 'ICU'))->where('status', Bed::STATUS_AVAILABLE)->count(),
        ];

        return view('public.home', compact(
            'clinics',
            'doctors',
            'services',
            'facilities',
            'articles',
            'mcuPackages',
            'agendas',
            'partners',
            'bedSummary'
        ));
    }

    public function about(): View
    {
        $facilities = HospitalFacility::where('is_active', true)->orderBy('sort_order')->get();
        return view('public.about', compact('facilities'));
    }

    public function history(): View
    {
        $historyText = Setting::get('hospital_history');
        $visionText = Setting::get('hospital_vision');
        $missionText = Setting::get('hospital_mission');

        return view('public.history', compact('historyText', 'visionText', 'missionText'));
    }

    public function excellence(): View
    {
        $doctors = Doctor::where('status', 'ACTIVE')->with('clinic')->take(6)->get();
        return view('public.center-of-excellence', compact('doctors'));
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

        $doctors = $query->paginate(12)->withQueryString();
        $clinics = Clinic::where('is_active', true)->get();

        return view('public.doctors', compact('doctors', 'clinics'));
    }

    public function doctorDetail(Doctor $doctor): View
    {
        $doctor->load(['clinic', 'schedules' => fn($q) => $q->where('status', 'ACTIVE')]);

        $otherDoctors = Doctor::where('status', 'ACTIVE')
            ->where('id', '!=', $doctor->id)
            ->where('clinic_id', $doctor->clinic_id)
            ->take(3)
            ->get();

        if ($otherDoctors->isEmpty()) {
            $otherDoctors = Doctor::where('status', 'ACTIVE')
                ->where('id', '!=', $doctor->id)
                ->take(3)
                ->get();
        }

        return view('public.doctor-detail', compact('doctor', 'otherDoctors'));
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

    public function mcu(): View
    {
        $packages = McuPackage::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $categories = $packages->pluck('category')->unique()->values();

        return view('public.mcu', compact('packages', 'categories'));
    }

    public function medicines(Request $request): View
    {
        $query = Medicine::where('is_active', true)->orderBy('name');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $medicines = $query->paginate(16)->withQueryString();
        $categories = Medicine::where('is_active', true)->distinct()->pluck('category')->filter();

        return view('public.medicines', compact('medicines', 'categories'));
    }

    public function agendas(Request $request): View
    {
        $query = HospitalAgenda::where('is_active', true)->orderBy('event_date', 'asc');

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $agendas = $query->paginate(9)->withQueryString();
        $categories = HospitalAgenda::where('is_active', true)->distinct()->pluck('category')->filter();

        return view('public.agendas', compact('agendas', 'categories'));
    }

    public function agendaDetail(string $slug): View
    {
        $agenda = HospitalAgenda::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $otherAgendas = HospitalAgenda::where('id', '!=', $agenda->id)
            ->where('is_active', true)
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        return view('public.agenda-detail', compact('agenda', 'otherAgendas'));
    }

    public function visitingHours(): View
    {
        $visitingInfo = Setting::get('visiting_hours_info');
        return view('public.visiting-hours', compact('visitingInfo'));
    }

    public function patientFlow(): View
    {
        return view('public.patient-flow');
    }

    public function partners(Request $request): View
    {
        $query = InsurancePartner::where('is_active', true)->orderBy('sort_order');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $partners = $query->paginate(15)->withQueryString();

        return view('public.partners', compact('partners'));
    }

    public function bedAvailability(): View
    {
        $classes = ['VVIP', 'VIP', 'KELAS_1', 'KELAS_2', 'KELAS_3', 'ICU'];
        $bedStats = [];

        $rooms = Room::with('beds')->get();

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

    public function emergency(): View
    {
        return view('public.emergency');
    }

    public function articles(Request $request): View
    {
        $query = Article::where('status', Article::STATUS_PUBLISHED)->with('category')->latest('published_at');

        if ($search = $request->input('search')) {
            $query->where('title', 'LIKE', "%{$search}%");
        }

        $articles = $query->paginate(9)->withQueryString();

        return view('public.articles', compact('articles'));
    }

    public function articleDetail(string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->where('status', Article::STATUS_PUBLISHED)
            ->firstOrFail();

        $related = Article::where('id', '!=', $article->id)
            ->where('status', Article::STATUS_PUBLISHED)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.article-detail', compact('article', 'related'));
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

    public function globalSearch(Request $request): JsonResponse
    {
        $q = trim($request->input('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([
                'doctors' => [],
                'clinics' => [],
                'medicines' => [],
                'services' => [],
                'mcu' => [],
                'articles' => [],
            ]);
        }

        $doctors = Doctor::where('status', 'ACTIVE')
            ->where(function ($query) use ($q) {
                $query->where('full_name', 'LIKE', "%{$q}%")
                      ->orWhere('specialization', 'LIKE', "%{$q}%");
            })
            ->take(4)
            ->get(['id', 'full_name', 'specialization'])
            ->map(fn($d) => [
                'title' => $d->full_name,
                'subtitle' => $d->specialization,
                'url' => route('doctors.index', ['search' => $d->full_name]),
                'badge' => 'Dokter',
            ]);

        $clinics = Clinic::where('is_active', true)
            ->where('name', 'LIKE', "%{$q}%")
            ->take(3)
            ->get(['id', 'name', 'code'])
            ->map(fn($c) => [
                'title' => $c->name,
                'subtitle' => 'Kode: ' . $c->code,
                'url' => route('clinics.index'),
                'badge' => 'Poliklinik',
            ]);

        $medicines = Medicine::where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                      ->orWhere('category', 'LIKE', "%{$q}%");
            })
            ->take(4)
            ->get(['id', 'name', 'category', 'price'])
            ->map(fn($m) => [
                'title' => $m->name,
                'subtitle' => $m->category . ' • Rp ' . number_format($m->price, 0, ',', '.'),
                'url' => route('public.medicines', ['search' => $m->name]),
                'badge' => 'Obat & Farmasi',
            ]);

        $mcu = McuPackage::where('is_active', true)
            ->where('name', 'LIKE', "%{$q}%")
            ->take(3)
            ->get(['id', 'name', 'price'])
            ->map(fn($p) => [
                'title' => $p->name,
                'subtitle' => 'Tarif: Rp ' . number_format($p->price, 0, ',', '.'),
                'url' => route('public.mcu'),
                'badge' => 'Paket MCU',
            ]);

        $articles = Article::where('status', Article::STATUS_PUBLISHED)
            ->where('title', 'LIKE', "%{$q}%")
            ->take(3)
            ->get(['id', 'title', 'slug'])
            ->map(fn($a) => [
                'title' => $a->title,
                'subtitle' => 'Artikel Kesehatan',
                'url' => route('articles.show', $a->slug),
                'badge' => 'Edukasi',
            ]);

        return response()->json([
            'doctors' => $doctors,
            'clinics' => $clinics,
            'medicines' => $medicines,
            'mcu' => $mcu,
            'articles' => $articles,
        ]);
    }
}
