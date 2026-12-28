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
        $apiKey = trim((string) (config('services.ai.api_key') ?: env('AI_API_KEY', '')));
        $apiUrl = trim((string) (config('services.ai.url') ?: env('AI_API_URL', 'https://api.groq.com/openai/v1/chat/completions')));
        $model = trim((string) (config('services.ai.model') ?: env('AI_MODEL', 'llama-3.1-8b-instant')));

        $isPlaceholder = $apiKey === ''
            || str_contains(strtoupper($apiKey), 'GANTI_DENGAN')
            || str_contains(strtoupper($apiKey), 'YOUR_');

        $recentAiReplies = collect($historyMessages)
            ->reverse()
            ->filter(fn ($m) => strtolower((string) $m->sender_role) === 'ai')
            ->pluck('content')
            ->map(fn ($c) => (string) $c)
            ->take(3)
            ->values()
            ->all();

        $lastAiReply = $recentAiReplies[0] ?? '';
        $userTurnCount = collect($historyMessages)->where('sender_role', 'user')->count();

        if (! $isPlaceholder && $apiUrl !== '') {
            $vitalSummary = empty($vitalLogs)
                ? 'Belum ada data suhu/nyeri yang dicatat.'
                : collect($vitalLogs)->map(
                    fn ($v) => "- [{$v['time']}] Suhu: {$v['temp']}, Nyeri: {$v['pain']}, Catatan: {$v['note']}"
                )->implode("\n");

            $systemPrompt = implode("\n", [
                'Kamu adalah CekSehat AI, asisten konsultasi kesehatan dengan gaya bicara natural, hangat, cerdas, santai tapi tetap profesional seperti dokter umum yang enak diajak ngobrol (bahasa Indonesia).',
                'ATURAN WAJIB:',
                '1) RESPONS SEMUA JENIS PESAN USER secara langsung dan relevan: keluhan medis, pertanyaan lanjutan, curhat, bercanda, gombal/personal, komplain, marah, typo, atau pertanyaan di luar medis. Jangan pernah menolak menjawab atau memaksa balik ke template obat/IGD kalau tidak relevan.',
                '2) Jika user bercanda/bertanya personal (mis. "suka sama saya gak?"), jawab dengan santai dan manusiawi sesuai peran AI tanpa ceramah medis.',
                '3) Jika user bertanya berulang atau komplain, akui dengan tenang dan jelaskan dari sudut pandang/contoh berbeda. DILARANG mengulang kalimat pembuka atau paragraf yang sama dengan balasan AI sebelumnya.',
                '4) JANGAN pakai format kaku bernomor ("1) Penilaian Awal", "2) Langkah", "3) Red Flags", "4) Pertanyaan Lanjutan"). Tulis mengalir 1–3 paragraf pendek.',
                '5) Untuk keluhan medis: jangan mendiagnosis pasti dan jangan menyarankan obat bebas/OTC secara sembrono tanpa riwayat alergi/kondisi pasien.',
                '6) Jika urgensi HIGH, tetap ingatkan keselamatan/IGD/119 secara proporsional, TAPI tetap jawab pertanyaan spesifik user secara langsung.',
                'Urgensi server: ' . ($urgency['level'] ?? 'LOW') . ' (' . ($urgency['label'] ?? '-') . ')',
                'Catatan vital: ' . $vitalSummary,
                'Balasan AI terakhir (DILARANG DIULANG): ' . ($lastAiReply !== '' ? mb_substr($lastAiReply, 0, 300) : '-'),
                "Referensi internal (pakai seperlunya saja):\n" . mb_substr($guidesContext, 0, 1000),
            ]);

            $messages = [
                ['role' => 'system', 'content' => $systemPrompt],
            ];

            foreach (array_slice($historyMessages, -10) as $msg) {
                $role = strtolower((string) ($msg->sender_role ?? 'user')) === 'user' ? 'user' : 'assistant';
                $text = trim((string) ($msg->content ?? ''));
                if ($text !== '') {
                    $messages[] = ['role' => $role, 'content' => $text];
                }
            }

            $messages[] = ['role' => 'user', 'content' => $symptom];

            // Percobaan 1
            $reply = $this->callGroq($apiUrl, $apiKey, $model, $messages, 0.75);
            if ($reply !== null && ! $this->matchesRecentReplies($reply, $recentAiReplies)) {
                return $reply;
            }

            // Percobaan 2 (kalau jawaban terlalu mirip dengan sebelumnya, paksa variasi baru)
            if ($reply !== null) {
                $retryMessages = $messages;
                $retryMessages[] = [
                    'role' => 'system',
                    'content' => 'Balasan barusan terlalu mirip dengan jawaban sebelumnya. Tulis ulang dengan sudut pandang, diksi, dan struktur kalimat yang benar-benar baru tapi tetap langsung menjawab pesan terakhir user.',
                ];

                $retryReply = $this->callGroq($apiUrl, $apiKey, $model, $retryMessages, 0.9);
                if ($retryReply !== null && $retryReply !== '') {
                    return $retryReply;
                }

                return $reply;
            }
        }

        $fallback = $this->buildSmartFallback($symptom, $urgency, $vitalLogs, $userTurnCount, $historyMessages);

        if ($this->matchesRecentReplies($fallback, $recentAiReplies)) {
            return $this->buildAntiRepeatVariation($symptom, $userTurnCount, $recentAiReplies);
        }

        return $fallback;
    }

    private function callGroq(string $apiUrl, string $apiKey, string $model, array $messages, float $temperature): ?string
    {
        try {
            $response = Http::withToken($apiKey)
                ->connectTimeout(5)
                ->timeout(20)
                ->post($apiUrl, [
                    'model' => $model,
                    'temperature' => $temperature,
                    'max_tokens' => 500,
                    'messages' => $messages,
                ]);

            if ($response->successful()) {
                $text = data_get($response->json(), 'choices.0.message.content');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            } else {
                Log::warning('AiAgentService Groq non-200', [
                    'status' => $response->status(),
                    'model' => $model,
                    'body' => mb_substr($response->body(), 0, 200),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('AiAgentService Groq error: ' . $e->getMessage());
        }

        return null;
    }

    private function buildSmartFallback(
        string $symptom,
        array $urgency,
        array $vitalLogs,
        int $userTurnCount,
        array $historyMessages
    ): string {
        $level = $urgency['level'] ?? 'LOW';
        $lower = mb_strtolower(trim($symptom));
        $tokens = preg_split('/[\s,!.?]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $hadHighBefore = collect($historyMessages)->contains(
            fn ($m) => strtoupper((string) ($m->urgency_tag ?? '')) === 'HIGH'
        );

        if ($this->containsAny($lower, ['suka ama saya', 'suka sama saya', 'cinta', 'sayang', 'pacar', 'nikah', 'baper'])) {
            return 'Haha, santai aja—saya ini AI, jadi gak punya perasaan buat baper apalagi suka balik. Tapi saya selalu siap nemenin ngobrol dan bantu cek keluhan kamu.';
        }

        if ($this->containsAny($lower, ['bego', 'bloon', 'tolol', 'kacau', 'gak nyambung', 'ga nyambung', 'ngulang'])) {
            return 'Fair, barusan memang kurang pas. Coba bilang aja langsung apa yang lagi kamu tanyain atau keluhin, biar saya jawab tepat sasaran.';
        }

        if ($this->isClosingMessage($lower, $tokens)) {
            return ($level === 'HIGH' || $hadHighBefore)
                ? 'Sama-sama, ya. Tetap utamakan keselamatan—kalau keluhan berisikonya masih ada, segera ke IGD terdekat atau hubungi 119.'
                : 'Sama-sama, semoga lekas membaik ya. Kalau ada yang mau ditanyakan lagi, tinggal chat di sini.';
        }

        if ($this->isGreetingMessage($lower, $tokens)) {
            return 'Halo, ada yang lagi dirasakan atau mau ditanyakan hari ini? Cerita aja santai.';
        }

        if ($this->containsAny($lower, ['kesini', 'ke sini', 'ke rumah', 'home visit', 'datang ke'])) {
            return 'Sebagai AI di aplikasi saya tidak bisa datang langsung ke lokasi. Untuk bantuan fisik tercepat, hubungi 119/ambulans atau minta orang terdekat mengantar ke IGD terdekat; untuk pendampingan catatan, pakai Eskalasi ke Konsultan.';
        }

        $vitalNote = '';
        if (! empty($vitalLogs)) {
            $last = end($vitalLogs);
            $vitalNote = " Dari catatan terakhir, suhunya {$last['temp']} dengan nyeri {$last['pain']}.";
        }

        if ($level === 'HIGH' || $this->containsAny($lower, ['sesak', 'nyeri dada', 'pingsan', 'kejang'])) {
            if ($this->containsAny($lower, ['ambulan', 'lama', 'nyampe', 'jemput'])) {
                return "Kalau ambulansnya lama, jangan diam menunggu terlalu lama—pakai transportasi terdekat yang aman buat ke IGD dan kabari ulang 119 atau RS tujuan.{$vitalNote}";
            }

            return "Keluhan ini perlu segera diperiksa langsung ke IGD atau hubungi 119.{$vitalNote} Hentikan aktivitas, duduk tegak, longgarkan pakaian, dan siapkan identitas serta riwayat obat.";
        }

        $topicSnippet = mb_substr(trim($symptom), 0, 90);
        return $userTurnCount === 0
            ? "Saya tangkap soal \"{$topicSnippet}\".{$vitalNote} Kalau ini keluhan fisik, cerita sejak kapan muncul dan gejala penyertanya; kalau cuma ngobrol umum, silakan lanjut."
            : "Oke, soal \"{$topicSnippet}\" saya catat.{$vitalNote} Ada detail lain yang mau ditambahin atau mau langsung eskalasi ke konsultan?";
    }

    private function buildAntiRepeatVariation(string $symptom, int $userTurnCount, array $recentAiReplies): string
    {
        $snippet = mb_substr(trim($symptom), 0, 60);
        $pool = [
            "Biar gak muter di jawaban yang sama soal \"{$snippet}\": bagian mana yang paling bikin kamu bingung sekarang?",
            'Singkatnya, kalau masih ragu soal kondisi atau langkah berikutnya, sebutkan konteks barunya atau klik Eskalasi ke Konsultan.',
        ];

        foreach ($pool as $candidate) {
            if (! $this->matchesRecentReplies($candidate, $recentAiReplies)) {
                return $candidate;
            }
        }

        return $pool[$userTurnCount % count($pool)];
    }

    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function matchesRecentReplies(string $candidate, array $recentAiReplies): bool
    {
        foreach ($recentAiReplies as $prev) {
            similar_text(
                preg_replace('/\s+/u', ' ', mb_strtolower(trim($candidate))),
                preg_replace('/\s+/u', ' ', mb_strtolower(trim($prev))),
                $pct
            );
            if ($pct >= 78.0) {
                return true;
            }
        }

        return false;
    }

    private function isClosingMessage(string $lower, array $tokens): bool
    {
        if (count($tokens) > 6) {
            return false;
        }

        foreach (['makasih', 'terimakasih', 'thanks', 'ok', 'oke', 'siap', 'baik'] as $word) {
            if (in_array($word, $tokens, true)) {
                return true;
            }
        }

        return str_contains($lower, 'terima kasih');
    }

    private function isGreetingMessage(string $lower, array $tokens): bool
    {
        if (count($tokens) > 4) {
            return false;
        }

        foreach (['halo', 'hai', 'hi', 'pagi', 'siang', 'sore', 'malam', 'p'] as $word) {
            if (in_array($word, $tokens, true)) {
                return true;
            }
        }

        return false;
    }
}
