<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AiAgentService
{
    public function generateGuidance(string $userMessage, array $urgency, string $guidesContext = ''): string
    {
        $systemPrompt = implode("\n", [
            'Kamu adalah Asisten Kesehatan Preventif untuk edukasi awal masyarakat Indonesia.',
            'Aturan ketat:',
            '1. Jangan mendiagnosis penyakit secara pasti atau meresepkan obat keras.',
            '2. Jelaskan kemungkinan umum secara tenang agar pengguna tidak panik berlebihan.',
            '3. Berikan langkah pencegahan agar kondisi tidak memburuk dan perawatan awal aman di rumah.',
            '4. Selalu ingatkan tanda bahaya (red flags) kapan harus ke dokter/IGD.',
            '5. Gunakan bahasa Indonesia yang jelas, empatik, dan ringkas.',
            $guidesContext !== '' ? "Referensi panduan internal:\n{$guidesContext}" : '',
        ]);

        $apiKey = (string) env('AI_API_KEY', '');
        $apiUrl = (string) env('AI_API_URL', 'https://api.groq.com/openai/v1/chat/completions');
        $model = (string) env('AI_MODEL', 'llama-3.3-70b-versatile');

        if ($apiKey === '') {
            return implode("\n\n", [
                "Tingkat perhatian awal: {$urgency['label']}.",
                "Untuk keluhan \"{$userMessage}\", mulai dengan istirahat cukup, minum air putih yang memadai, dan catat kapan gejala muncul.",
                'Pencegahan: jaga pola tidur, makan teratur, dan hindari aktivitas berat saat tubuh kurang fit.',
                'Segera cari pertolongan medis jika muncul sesak napas, nyeri dada, pingsan, atau gejala memburuk cepat.',
                'Catatan: Informasi ini bersifat edukasi awal, bukan pengganti pemeriksaan dokter.',
            ]);
        }

        try {
            $response = Http::timeout(20)
                ->withToken($apiKey)
                ->post($apiUrl, [
                    'model' => $model,
                    'temperature' => 0.3,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        [
                            'role' => 'user',
                            'content' => "Urgensi terdeteksi: {$urgency['level']}. Keluhan pengguna: {$userMessage}",
                        ],
                    ],
                ]);

            if (! $response->successful()) {
                return $this->fallbackReply($urgency, $userMessage);
            }

            $content = data_get($response->json(), 'choices.0.message.content');

            return is_string($content) && trim($content) !== ''
                ? trim($content)
                : $this->fallbackReply($urgency, $userMessage);
        } catch (\Throwable) {
            return $this->fallbackReply($urgency, $userMessage);
        }
    }

    private function fallbackReply(array $urgency, string $userMessage): string
    {
        return implode("\n\n", [
            "Tingkat perhatian awal: {$urgency['label']}.",
            "Keluhan tercatat: \"{$userMessage}\". Utamakan istirahat, hidrasi, dan pemantauan suhu/gejala.",
            'Segera ke fasilitas kesehatan terdekat bila muncul tanda bahaya seperti sesak napas, nyeri dada, pingsan, atau keluhan memburuk cepat.',
            'Catatan: Informasi ini bersifat edukasi awal, bukan pengganti pemeriksaan dokter.',
        ]);
    }
}
