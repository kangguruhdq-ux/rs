<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Icd10Controller extends Controller
{
    private static array $dataset = [
        ['code' => 'I10', 'name' => 'Essential (primary) hypertension', 'category' => 'Cardiovascular', 'indo' => 'Hipertensi Primer / Tekanan Darah Tinggi'],
        ['code' => 'E11.9', 'name' => 'Type 2 diabetes mellitus without complications', 'category' => 'Endocrine', 'indo' => 'Diabetes Melitus Tipe 2 Tanpa Komplikasi'],
        ['code' => 'E11.8', 'name' => 'Type 2 diabetes mellitus with unspecified complications', 'category' => 'Endocrine', 'indo' => 'Diabetes Melitus Tipe 2 dengan Komplikasi'],
        ['code' => 'K30', 'name' => 'Functional dyspepsia', 'category' => 'Digestive', 'indo' => 'Dispepsia / Sakit Maag Fungsional'],
        ['code' => 'K29.7', 'name' => 'Gastritis, unspecified', 'category' => 'Digestive', 'indo' => 'Gastritis Akut / Radang Lambung'],
        ['code' => 'K21.9', 'name' => 'Gastro-esophageal reflux disease without esophagitis', 'category' => 'Digestive', 'indo' => 'GERD / Refluks Asam Lambung'],
        ['code' => 'J00', 'name' => 'Acute nasopharyngitis (common cold)', 'category' => 'Respiratory', 'indo' => 'Nasofaringitis Akut (Flu / Batuk Pilek)'],
        ['code' => 'J02.9', 'name' => 'Acute pharyngitis, unspecified', 'category' => 'Respiratory', 'indo' => 'Faringitis Akut / Radang Tenggorokan'],
        ['code' => 'J03.9', 'name' => 'Acute tonsillitis, unspecified', 'category' => 'Respiratory', 'indo' => 'Tonsilitis Akut / Amandel'],
        ['code' => 'J18.9', 'name' => 'Pneumonia, unspecified', 'category' => 'Respiratory', 'indo' => 'Pneumonia / Radang Paru'],
        ['code' => 'J45.9', 'name' => 'Asthma, unspecified', 'category' => 'Respiratory', 'indo' => 'Asma Bronkial'],
        ['code' => 'J06.9', 'name' => 'Acute upper respiratory infection, unspecified', 'category' => 'Respiratory', 'indo' => 'ISPA (Infeksi Saluran Pernapasan Akut)'],
        ['code' => 'A09', 'name' => 'Infectious gastroenteritis and colitis, unspecified', 'category' => 'Infectious', 'indo' => 'Gastroenteritis Akut (Diare / Muntaber)'],
        ['code' => 'A01.0', 'name' => 'Typhoid fever', 'category' => 'Infectious', 'indo' => 'Demam Tifoid / Tipes'],
        ['code' => 'A90', 'name' => 'Dengue fever (classical dengue)', 'category' => 'Infectious', 'indo' => 'Demam Berdarah Dengue (DBD)'],
        ['code' => 'A91', 'name' => 'Dengue hemorrhagic fever', 'category' => 'Infectious', 'indo' => 'DHF (Demam Berdarah dengan Syok/Pendarahan)'],
        ['code' => 'R50.9', 'name' => 'Fever, unspecified', 'category' => 'Symptoms', 'indo' => 'Febris / Demam Tanpa Sebab Spesifik'],
        ['code' => 'R51', 'name' => 'Headache', 'category' => 'Symptoms', 'indo' => 'Sefalea / Sakit Kepala'],
        ['code' => 'G43.9', 'name' => 'Migraine, unspecified', 'category' => 'Nervous', 'indo' => 'Migrain / Sakit Kepala Sebelah'],
        ['code' => 'G44.2', 'name' => 'Tension-type headache', 'category' => 'Nervous', 'indo' => 'Tension Headache / Sakit Kepala Tegang'],
        ['code' => 'M54.5', 'name' => 'Low back pain', 'category' => 'Musculoskeletal', 'indo' => 'Nyeri Punggung Bawah (LBP / Encok)'],
        ['code' => 'M79.1', 'name' => 'Myalgia', 'category' => 'Musculoskeletal', 'indo' => 'Mialgia / Nyeri Otot'],
        ['code' => 'N39.0', 'name' => 'Urinary tract infection, site not specified', 'category' => 'Genitourinary', 'indo' => 'ISK (Infeksi Saluran Kemih)'],
        ['code' => 'I20.9', 'name' => 'Angina pectoris, unspecified', 'category' => 'Cardiovascular', 'indo' => 'Angina Pektoris / Nyeri Dada Jantung'],
        ['code' => 'I25.9', 'name' => 'Chronic ischemic heart disease, unspecified', 'category' => 'Cardiovascular', 'indo' => 'Penyakit Jantung Koroner Kronik'],
        ['code' => 'I50.9', 'name' => 'Heart failure, unspecified', 'category' => 'Cardiovascular', 'indo' => 'Gagal Jantung'],
        ['code' => 'H10.9', 'name' => 'Conjunctivitis, unspecified', 'category' => 'Eye', 'indo' => 'Konjungtivitis / Sakit Mata Merah'],
        ['code' => 'H66.9', 'name' => 'Otitis media, unspecified', 'category' => 'Ear', 'indo' => 'Otitis Media / Infeksi Telinga Tengah'],
        ['code' => 'L20.9', 'name' => 'Atopic dermatitis, unspecified', 'category' => 'Skin', 'indo' => 'Dermatitis Atopik / Eksim Kulit'],
        ['code' => 'L50.9', 'name' => 'Urticaria, unspecified', 'category' => 'Skin', 'indo' => 'Urtikaria / Biduran'],
        ['code' => 'Z00.0', 'name' => 'General medical examination', 'category' => 'General', 'indo' => 'Medical Check-Up Umum'],
    ];

    public function search(Request $request): JsonResponse
    {
        $q = strtolower(trim((string)$request->input('q', '')));

        if (empty($q)) {
            return response()->json(array_slice(self::$dataset, 0, 10));
        }

        $results = array_filter(self::$dataset, function ($item) use ($q) {
            return str_contains(strtolower($item['code']), $q)
                || str_contains(strtolower($item['name']), $q)
                || str_contains(strtolower($item['indo']), $q)
                || str_contains(strtolower($item['category']), $q);
        });

        return response()->json(array_values(array_slice($results, 0, 15)));
    }
}
