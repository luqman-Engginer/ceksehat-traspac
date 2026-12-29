<?php

namespace App\Services;

class TriageService
{
    private const RED_FLAG_KEYWORDS = [
        'sesak napas',
        'sulit bernapas',
        'nyeri dada',
        'dada tertekan',
        'dada sakit',
        'pingsan',
        'tidak sadar',
        'kejang',
        'pendarahan hebat',
        'perdarahan hebat',
        'muntah darah',
        'kelumpuhan',
        'bicara pelo',
        'bibir biru',
    ];

    private const MEDIUM_KEYWORDS = [
        'demam 3 hari',
        'demam tinggi',
        'muntah terus',
        'diare cair',
        'nyeri perut hebat',
        'pusing berputar',
    ];

    public function evaluate(string $text): array
    {
        $normalized = $this->normalizeText($text);

        $matchedRed = array_values(array_filter(
            self::RED_FLAG_KEYWORDS,
            fn (string $kw) => str_contains($normalized,$kw)
        ));

        if (! empty($matchedRed)) {
            return [
                'level' => 'HIGH',
                'label' => 'Segera ke Fasilitas Kesehatan / IGD',
                'matched_keywords' => $matchedRed,
                'should_escalate' => true,
            ];
        }

        $matchedMedium = array_values(array_filter(
            self::MEDIUM_KEYWORDS,
            fn (string $kw) => str_contains($normalized,$kw)
        ));

        if (! empty($matchedMedium)) {
            return [
                'level' => 'MEDIUM',
                'label' => 'Pantau Ketat & Pertimbangkan Konsultasi',
                'matched_keywords' => $matchedMedium,
                'should_escalate' => true,
            ];
        }

        return [
            'level' => 'LOW',
            'label' => 'Keluhan Awal — Pencegahan & Perawatan Mandiri',
            'matched_keywords' => [],
            'should_escalate' => false,
        ];
    }

    private function normalizeText(string $text): string
    {
        $normalized = mb_strtolower(trim($text));$normalized = preg_replace('/[^a-z0-9\s]/u', ' ', $normalized) ?? $normalized;
        $normalized = preg_replace('/\s+/', ' ', $normalized) ?? $normalized;

        $replacements = [
            '/\b(seaak|sesaq|sesek|ssesak)\b/u' => 'sesak',
            '/\bnafas\b/u' => 'napas',
            '/\b(dokk|doku|dokterrr)\b/u' => 'dok',
            '/\bsakit\s+dada\b/u' => 'nyeri dada',
            '/\bdada\s+(sakit|nyeri|berat)\b/u' => 'nyeri dada',
            '/\bga\s+sadar\b/u' => 'tidak sadar',
            '/\bpingsan\b/u' => 'pingsan',
        ];

        foreach ($replacements as$pattern => $replacement) {$normalized = preg_replace($pattern,$replacement, $normalized) ?? $normalized;
        }

        return trim($normalized);
    }
}
