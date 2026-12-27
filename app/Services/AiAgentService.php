<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAgentService
{
    public function generateGuidance(
        string $symptom,
        array $urgency,
        string $guidesContext,
        array $vitalLogs = [],
        array $historyMessages = []
    ): string {
        $apiKey = trim((string) config('services.gemini.api_key', env('GEMINI_API_KEY', '')));
        $isPlaceholder = $apiKey === '' || str_contains(strtoupper($apiKey), 'GANTI_DENGAN');

        $vitalSummary = empty($vitalLogs)
            ? 'Belum ada log vital.'
            : collect($vitalLogs)->map(
                fn ($v) => "- [{$v['time']}] Suhu: {$v['temp']}, Nyeri: {$v['pain']}, Catatan: {$v['note']}"
            )->implode("\n");

        $recentChat = empty($historyMessages)
            ? 'Belum ada riwayat pesan sebelumnya.'
            : collect($historyMessages)->take(-6)->map(
                fn ($m) => strtoupper((string) $m->sender_role) . ': ' . (string) $m->content
            )->implode("\n");

        if (! $isPlaceholder) {
            try {
                $model = (string) config('services.gemini.model', env('GEMINI_MODEL', 'gemini-2.5-flash'));
                $prompt = implode("\n\n", [
                    'Kamu adalah CekSehat AI, asisten triase preventif berbahasa Indonesia. JANGAN mendiagnosis penyakit pasti.',
                    'Format jawaban ringkas dengan bagian: 1) Penilaian Awal, 2) Langkah Menghadapi Gejala (0-24 jam), 3) Tanda Bahaya (Red Flags), 4) Pertanyaan Lanjutan.',
                    "Urgensi server: {$urgency['level']} ({$urgency['label']})",
                    "Keluhan terbaru: {$symptom}",
                    "Log vital sesi:\n{$vitalSummary}",
                    "Konteks percakapan terakhir:\n{$recentChat}",
                    "Referensi panduan:\n{$guidesContext}",
                ]);

                $response = Http::withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])
                    ->connectTimeout(5)
                    ->timeout(15)
                    ->post(
                        "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                        [
                            'contents' => [
                                ['parts' => [['text' => $prompt]]],
                            ],
                        ]
                    );

                if ($response->successful()) {
                    $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if (is_string($text) && trim($text) !== '') {
                        return trim($text);
                    }
                } else {
                    Log::warning('AiAgentService non-200 response', [
                        'status' => $response->status(),
                        'model' => $model,
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('AiAgentService fallback triggered: ' . $e->getMessage());
            }
        }

        return $this->buildStructuredFallback($symptom, $urgency, $vitalLogs);
    }

    private function buildStructuredFallback(string $symptom, array $urgency, array $vitalLogs): string
    {
        $level = $urgency['level'] ?? 'LOW';
        $lower = mb_strtolower($symptom);

        $steps = match (true) {
            str_contains($lower, 'demam') || str_contains($lower, 'panas') => [
                'Minum air putih/elektrolit sedikit demi sedikit dan gunakan kompres hangat.',
                'Pantau suhu tiap 4 jam; hindari selimut tebal saat menggigil.',
            ],
            str_contains($lower, 'diare') || str_contains($lower, 'mencret') => [
                'Prioritaskan oralit/cairan rehidrasi tiap selesai BAB cair.',
                'Pilih makanan lunak rendah minyak dan hindari susu/pedas sementara.',
            ],
            str_contains($lower, 'lambung') || str_contains($lower, 'ulu hati') || str_contains($lower, 'mual') => [
                'Makan porsi kecil teratur, hindari rebahan langsung setelah makan.',
                'Kurangi kopi, soda, dan makanan asam/pedas.',
            ],
            str_contains($lower, 'sesak') || str_contains($lower, 'dada') => [
                'Hentikan aktivitas, duduk tegak, longgarkan pakaian, dan segera ke IGD/119.',
            ],
            default => [
                'Istirahatkan tubuh, jaga hidrasi, dan catat durasi serta pemicu keluhan.',
                'Gunakan tab Panduan Obat untuk cek aturan pakai aman jika perlu pereda gejala.',
            ],
        };

        $vitalNote = '';
        if (! empty($vitalLogs)) {
            $last = end($vitalLogs);
            $vitalNote = "\nData vital terakhir: Suhu {$last['temp']}, Nyeri {$last['pain']} ({$last['time']}).";
        }

        $followUp = match ($level) {
            'HIGH' => 'Apakah nyeri menjalar, disertai pingsan, atau bibir/jari membiru? Segera ke IGD.',
            'MEDIUM' => 'Sudah berapa lama keluhan berlangsung, dan apakah cairan masih bisa masuk tanpa muntah?',
            default => 'Apakah ada gejala penyerta (ruam, batuk, nyeri lokal) dan berapa suhu terakhir Anda?',
        };

        $lines = [
            "1) Penilaian Awal [{$level}]: {$urgency['label']}.{$vitalNote}",
            "2) Cara Menghadapi Gejala:\n- " . implode("\n- ", $steps),
            '3) Red Flags: Sesak berat, nyeri dada, pingsan, perdarahan, atau penurunan kesadaran -> segera ke IGD.',
            "4) Pertanyaan Lanjutan: {$followUp}",
        ];

        return implode("\n", $lines);
    }
}
