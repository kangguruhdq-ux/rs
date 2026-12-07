<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting_{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            if (! $setting) {
                return $default;
            }

            return match ($setting->type) {
                'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                'json' => json_decode($setting->value, true),
                default => $setting->value ?? $default,
            };
        });
    }

    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'string'): static
    {
        $storedValue = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => is_string($value) ? $value : json_encode($value),
            default => (string) $value,
        };

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $storedValue,
                'group' => $group,
                'type' => $type,
            ]
        );

        Cache::forget("setting_{$key}");

        return $setting;
    }

    /**
     * Resolve image URL from storage path, public images path, or external URL
     */
    public static function resolveImageUrl(?string $val, string $fallback = 'images/hero-nurse.jpg'): string
    {
        if (! $val) {
            return asset($fallback);
        }
        if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
            return $val;
        }
        if (Storage::disk('public')->exists($val) || file_exists(public_path('storage/' . $val))) {
            return asset('storage/' . $val);
        }
        if (file_exists(public_path('images/' . $val))) {
            return asset('images/' . $val);
        }
        if (file_exists(public_path($val))) {
            return asset($val);
        }
        return asset('storage/' . $val);
    }

    public static function getLogoUrl(): ?string
    {
        $logo = static::get('hospital_logo');
        if ($logo) {
            return static::resolveImageUrl($logo, 'images/logo.png');
        }
        return null;
    }

    public static function getFaviconUrl(): ?string
    {
        $favicon = static::get('hospital_favicon');
        if ($favicon) {
            return static::resolveImageUrl($favicon, 'images/favicon.png');
        }
        return static::getLogoUrl();
    }

    public static function getExteriorImageUrl(): string
    {
        return static::resolveImageUrl(static::get('hospital_exterior_image'), 'images/hero-hospital-building.jpg');
    }

    public static function getHistoryImageUrl(): string
    {
        return static::resolveImageUrl(static::get('hospital_history_image') ?: static::get('hospital_exterior_image'), 'images/hero-hospital-building.jpg');
    }

    public static function getEmergencyHeroImageUrl(): string
    {
        return static::resolveImageUrl(static::get('emergency_hero_image'), 'images/facility-emergency.jpg');
    }

    public static function getEmergencyFacilityImageUrl(): string
    {
        return static::resolveImageUrl(static::get('emergency_facility_image'), 'images/facility-ward.jpg');
    }

    public static function getCardiologyImageUrl(): string
    {
        return static::resolveImageUrl(static::get('cardiology_image'), 'images/facility-radiology.jpg');
    }

    public static function getStrokeImageUrl(): string
    {
        return static::resolveImageUrl(static::get('stroke_image'), 'images/facility-ward.jpg');
    }

    public static function getDirectorImageUrl(): string
    {
        return static::resolveImageUrl(static::get('hospital_director_image'), 'images/hero-doctors.jpg');
    }

    public static function getHeroImageUrl(): string
    {
        return static::resolveImageUrl(static::get('hospital_hero_image'), 'images/hero-nurse.jpg');
    }

    /**
     * Get all slides for the Homepage Hero Carousel with database overrides
     */
    public static function getHeroSlides(): array
    {
        try {
            $slides = HeroSlide::where('is_active', true)->orderBy('sort_order')->get();
            if ($slides->isNotEmpty()) {
                return $slides->values()->map(function ($s, $idx) {
                    $num = $idx + 1;
                    $overrideImg = static::get("hero_slide_{$num}_image");
                    $image = $overrideImg ? static::resolveImageUrl($overrideImg) : $s->image_url;

                    return [
                        'id' => $s->id,
                        'image' => $image,
                        'badge' => static::get("hero_slide_{$num}_badge") ?: ($s->badge ?: 'Layanan Rumah Sakit'),
                        'title' => static::get("hero_slide_{$num}_title") ?: $s->title,
                        'description' => static::get("hero_slide_{$num}_description") ?: $s->description,
                        'tag' => static::get("hero_slide_{$num}_tag") ?: ($s->tag ?: 'Informasi RS'),
                        'button_text' => $s->button_text,
                        'button_url' => $s->button_url,
                    ];
                })->all();
            }
        } catch (\Throwable $e) {
            // fallback if table does not exist
        }

        return [
            [
                'image' => static::resolveImageUrl(
                    static::get('hero_slide_1_image') ?: static::get('hospital_hero_image'),
                    'images/hero-nurse.jpg'
                ),
                'badge' => static::get('hero_slide_1_badge', 'Asuhan Keperawatan & Paramedis Berdedikasi'),
                'title' => static::get('hero_slide_1_title', 'Pelayanan Penuh Kasih & Kesembuhan Pasien'),
                'description' => static::get('hero_slide_1_description', 'Tenaga perawat dan suster bersertifikasi siap mendampingi proses perawatan Anda dengan empati, keramahan, dan standar keselamatan pasien internasional.'),
                'tag' => static::get('hero_slide_1_tag', 'Perawat & Suster Siaga 24 Jam'),
            ],
            [
                'image' => static::resolveImageUrl(
                    static::get('hero_slide_2_image'),
                    'images/hero-doctors.jpg'
                ),
                'badge' => static::get('hero_slide_2_badge', 'Tim Dokter Spesialis & Sub-Spesialis Ahli'),
                'title' => static::get('hero_slide_2_title', 'Keahlian Medis & Akurasi Diagnostik Modern'),
                'description' => static::get('hero_slide_2_description', 'Didukung puluhan dokter spesialis berpengalaman di bidang Penyakit Dalam, Jantung, Anak, Bedah, dan Saraf dengan komitmen pemulihan paripurna.'),
                'tag' => static::get('hero_slide_2_tag', 'Konsultasi Spesialis Paripurna'),
            ],
            [
                'image' => static::resolveImageUrl(
                    static::get('hero_slide_3_image'),
                    'images/hero-operation.jpg'
                ),
                'badge' => static::get('hero_slide_3_badge', 'Fasilitas Bedah Steril & Cath Lab 24 Jam'),
                'title' => static::get('hero_slide_3_title', 'Teknologi Penyelamatan Nyawa Terdepan'),
                'description' => static::get('hero_slide_3_description', 'Kamar operasi berstandar HEPA filter laminar air flow, laboratorium kateterisasi jantung (Cath Lab), dan unit perawatan intensif (ICU/ICCU) steril.'),
                'tag' => static::get('hero_slide_3_tag', 'Peralatan Medis Mutakhir'),
            ],
            [
                'image' => static::resolveImageUrl(
                    static::get('hero_slide_4_image'),
                    'images/hero-hospital-building.jpg'
                ),
                'badge' => static::get('hero_slide_4_badge', 'Instalasi Gawat Darurat & Trauma Center 24 Jam'),
                'title' => static::get('hero_slide_4_title', 'Respon Medis Darurat Siaga Tanpa Penundaan'),
                'description' => static::get('hero_slide_4_description', 'Akses ambulans cepat, triase darurat terpadu, dan tim medis tanggap darurat 24 jam non-stop mengutamakan keselamatan jiwa pasien.'),
                'tag' => static::get('hero_slide_4_tag', 'IGD & Trauma Center 24 Jam'),
            ],
        ];
    }
}
