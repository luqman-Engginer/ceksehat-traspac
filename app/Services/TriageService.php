<?php

namespace App\Services;

class TriageService
{
    private const RED_FLAG_KEYWORDS = [
        'sesak napas',
        'sulit bernapas',
        'nyeri dada',
        'dada tertekan',
        'pingsan',
        'tidak sadar',
        'kejang',
        'pendarahan hebat',
        'perdarahan hebat',
        'muntah darah',
        'kelumpuhan',
        'bicara pelo',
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
        $normalized = mb_strtolower(trim($text));

        $matchedRed = array_values(array_filter(
            self::RED_FLAG_KEYWORDS,
            fn (string $kw) => str_contains($normalized, $kw)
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
            fn (string $kw) => str_contains($normalized, $kw)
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
}
