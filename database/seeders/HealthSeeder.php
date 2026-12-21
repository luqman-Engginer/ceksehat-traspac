<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HealthSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'pasien@demo.id'],
            [
                'name' => 'Demo Pasien',
                'password' => Hash::make('password123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'konsultan@demo.id'],
            [
                'name' => 'Konsultan Kesehatan',
                'password' => Hash::make('password123'),
            ]
        );

        $guides = [
            [
                'slug' => 'demam-ringan',
                'title' => 'Demam Ringan & Pencegahan Komplikasi',
                'common_symptoms' => 'Suhu tubuh di atas 37.5°C, badan terasa hangat, lemas ringan',
                'prevention_steps' => 'Cukup minum air putih, istirahat cukup, jaga kebersihan tangan, hindari paparan cuaca ekstrem mendadak',
                'home_care_steps' => 'Kompres hangat, pakai pakaian tipis menyerap keringat, pantau suhu berkala, hidrasi teratur',
                'red_flags' => 'Demam tinggi lebih dari 39.5°C, kejang, kaku kuduk, sesak napas, lemas berat atau tidak sadar',
            ],
            [
                'slug' => 'sakit-kepala-mual',
                'title' => 'Pusing, Sakit Kepala Ringan & Mual',
                'common_symptoms' => 'Kepala terasa berdenyut ringan, mual tanpa muntah hebat, kurang tidur atau dehidrasi',
                'prevention_steps' => 'Jaga jam tidur teratur, jangan melewatkan makan, kurangi menatap layar terlalu lama, minum air cukup',
                'home_care_steps' => 'Istirahat di ruangan tenang dan redup, minum air hangat atau jahe hangat, makan porsi kecil dan tawar',
                'red_flags' => 'Sakit kepala mendadak sangat hebat, pandangan kabur atau ganda, bicara pelo, kelemahan satu sisi tubuh, muntah terus-menerus',
            ],
        ];

        foreach ($guides as $guide) {
            DB::table('health_guides')->updateOrInsert(
                ['slug' => $guide['slug']],
                array_merge($guide, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
