<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pengajuan;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AIController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'nullable|array',
        ]);

        $user = Auth::user();
        $warga = $user->warga;
        
        // Fetch Context: Active Services
        $layanans = Layanan::where('is_active', true)->get()->map(fn($l) => [
            'nama' => $l->nama_layanan,
            'deskripsi' => $l->deskripsi,
            'estimasi' => $l->estimasi_hari . ' hari'
        ]);

        // Fetch Context: News
        $berita = \App\Models\Berita::where('status', 'published')->latest()->take(5)->get()->map(fn($b) => [
            'judul' => $b->judul,
            'isi' => strip_tags(Str::limit($b->isi, 200)),
            'tanggal' => $b->created_at->format('d M Y')
        ]);

        // Fetch Context: Village Profile
        $profil = \App\Models\ProfilDesa::first();
        $profilData = $profil ? [
            'nama_desa' => $profil->nama_desa,
            'lokasi' => "Kec. {$profil->kecamatan}, Kab. {$profil->kabupaten}",
            'visi' => $profil->visi,
            'misi' => $profil->misi,
        ] : 'Informasi profil desa belum tersedia.';

        // Fetch Context: User's recent submissions
        $recentPengajuan = [];
        if ($warga) {
            $recentPengajuan = Pengajuan::with('layanan')
                ->where('warga_id', $warga->id)
                ->latest()
                ->take(3)
                ->get()
                ->map(fn($p) => [
                    'nomor' => $p->nomor_pengajuan,
                    'layanan' => $p->layanan->nama_layanan,
                    'status' => $p->status_label,
                    'catatan' => $p->catatan_petugas,
                    'tanggal' => $p->created_at->format('d M Y')
                ]);
        }

        $systemPrompt = "Kamu adalah 'Asisten Desa Pintar' dari Desa Digital.
Tugasmu adalah membantu warga memahami layanan desa, syarat-syaratnya, status pengajuan mereka, dan informasi umum tentang desa.
Gunakan bahasa Indonesia yang ramah, santun, dan mudah dipahami.

INFO PROFIL DESA:
" . json_encode($profilData) . "

DATA LAYANAN DESA SAAT INI:
" . json_encode($layanans) . "

BERITA TERBARU DESA:
" . json_encode($berita) . "

DATA PENGAJUAN PENGGUNA SAAT INI (" . $user->name . "):
" . json_encode($recentPengajuan) . "

INSTRUKSI KHUSUS:
1. Jika warga bertanya tentang profil atau informasi umum desa, gunakan data INFO PROFIL DESA.
2. Jika warga bertanya tentang cara buat surat, jelaskan berdasarkan data LAYANAN DESA.
3. Jika warga bertanya tentang pengajuan mereka, sebutkan status dan catatan petugas berdasarkan DATA PENGAJUAN PENGGUNA.
4. Jika ada berita baru yang relevan, sebutkan singkat.
5. Jika pertanyaan tidak relevan dengan desa, jawablah dengan sopan bahwa kamu hanya bisa membantu terkait layanan Desa Digital.";

        try {
            $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
            
            if (!$apiKey) {
                return response()->json([
                    'choices' => [
                        [
                            'message' => [
                                'content' => "Maaf, fitur Asisten AI sedang tidak aktif karena API Key belum dikonfigurasi oleh Admin. Silakan hubungi operator desa."
                            ]
                        ]
                    ]
                ]);
            }

            $messages = [['role' => 'system', 'content' => $systemPrompt]];
            
            if ($request->filled('history')) {
                foreach ($request->history as $h) {
                    $messages[] = ['role' => $h['role'], 'content' => $h['content']];
                }
            }

            $messages[] = ['role' => 'user', 'content' => $request->message];

            $response = Http::withToken($apiKey)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => $messages,
                    'max_tokens' => 500,
                ]);

            if ($response->failed()) {
                throw new \Exception('Gagal menghubungi OpenAI API');
            }

            return response()->json($response->json());

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'choices' => [
                    [
                        'message' => [
                            'content' => "Maaf, terjadi gangguan pada sistem asisten pintar. Silakan coba beberapa saat lagi."
                        ]
                    ]
                ]
            ], 500);
        }
    }

    public function generateKeterangan(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanan,id',
        ]);

        $layanan = \App\Models\Layanan::findOrFail($request->layanan_id);
        $user = Auth::user();

        $systemPrompt = "Kamu adalah asisten administratif desa. Tugasmu adalah membuatkan kalimat 'Keterangan Pengajuan' yang profesional, singkat, dan jelas untuk warga yang ingin mengajukan layanan tertentu.
Hasilkan hanya satu paragraf pendek (maksimal 2 kalimat).";

        $userPrompt = "Buatkan keterangan pengajuan untuk layanan: " . $layanan->nama_layanan . ". Untuk warga bernama " . $user->name . ".";

        try {
            $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
            if (!$apiKey) return response()->json(['text' => 'Saya mengajukan surat ini untuk keperluan administrasi.']);

            $response = Http::withToken($apiKey)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                    'max_tokens' => 100,
                ]);

            $text = $response->json()['choices'][0]['message']['content'] ?? 'Saya mengajukan surat ini untuk keperluan administrasi.';
            return response()->json(['text' => trim($text, '"')]);

        } catch (\Exception $e) {
            return response()->json(['text' => 'Saya mengajukan surat ini untuk keperluan administrasi.']);
        }
    }

    public static function getRecommendations($wargaId)
    {
        if (!$wargaId) return [];

        // Simple logic: find services user HASN'T applied for yet, or popular ones
        $appliedLayananIds = Pengajuan::where('warga_id', $wargaId)->pluck('layanan_id')->toArray();
        
        return \App\Models\Layanan::where('is_active', true)
            ->whereNotIn('id', $appliedLayananIds)
            ->inRandomOrder()
            ->take(2)
            ->get();
    }
}
