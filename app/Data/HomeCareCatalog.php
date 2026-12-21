<?php

namespace App\Data;

class HomeCareCatalog
{
    /**
     * Katalog kondisi umum & dukungan rumah aman (tanpa pemanggilan AI Agent).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function conditions(): array
    {
        return [
            [
                'slug' => 'demam-ringan',
                'title' => 'Demam Ringan & Badan Lemas',
                'urgency' => 'LOW',
                'summary' => 'Kondisi awal saat jauh dari klinik; fokus cegah dehidrasi dan pantau tren suhu.',
                'first_steps' => [
                    'Longgarkan pakaian dan pindah ke ruangan bersirkulasi baik.',
                    'Minum air putih atau cairan elektrolit sedikit demi sedikit tapi sering.',
                    'Catat suhu tubuh tiap 4–6 jam.',
                ],
                'home_supports' => [
                    [
                        'name' => 'Kompres Air Hangat (Bukan Es)',
                        'prep' => 'Basahi kain bersih dengan air hangat suam-suam kuku, peras, lalu letakkan di dahi/ketiak 10–15 menit.',
                        'caution' => 'Hindari air es karena bisa memicu menggigil dan menaikkan suhu inti.',
                    ],
                    [
                        'name' => 'Sup Kaldu Hangat / Air Kelapa Murni',
                        'prep' => 'Sajikan hangat/segar secukupnya untuk membantu asupan cairan dan energi ringan.',
                        'caution' => 'Batasi bila ada riwayat diet ketat tertentu atau muntah hebat.',
                    ],
                ],
                'avoid' => [
                    'Menumpuk selimut tebal saat suhu naik.',
                    'Menggabungkan beberapa obat penurun panas tanpa arahan tenaga medis.',
                ],
                'red_flags' => 'Suhu 39,5°C atau lebih, kaku kuduk, kejang, ruam keunguan, atau demam lebih dari 3 hari.',
            ],
            [
                'slug' => 'diare-dehidrasi',
                'title' => 'Diare & Risiko Dehidrasi',
                'urgency' => 'MEDIUM',
                'summary' => 'Prioritas utama saat jauh dari RS adalah mengganti cairan dan elektrolit, bukan langsung menghentikan buang air.',
                'first_steps' => [
                    'Mulai rehidrasi oral segera setelah BAB cair.',
                    'Konsumsi makanan hambar porsi kecil (pisang, nasi lembek, roti tawar).',
                    'Cuci tangan dengan sabun/air mengalir atau sanitizer.',
                ],
                'home_supports' => [
                    [
                        'name' => 'Larutan Rehidrasi Oral (Oralit / Standar WHO)',
                        'prep' => 'Larutkan 1 sachet oralit sesuai takaran air matang pada kemasan; minum perlahan tiap beberapa menit.',
                        'caution' => 'Jangan mengganti takaran gula/garam sembarangan di rumah jika ada oralit siap pakai.',
                    ],
                    [
                        'name' => 'Air Tajin / Bubur Encer Hangat',
                        'prep' => 'Rebus beras dengan air berlebih hingga mengental, saring, beri sejumput garam bila perlu.',
                        'caution' => 'Hentikan sementara bila memicu mual/muntah berulang.',
                    ],
                ],
                'avoid' => [
                    'Kopi, alkohol, minuman tinggi gula, dan susu penuh saat diare aktif.',
                    'Obat anti-diare bebas bila ada demam tinggi atau tinja berdarah.',
                ],
                'red_flags' => 'BAB berdarah/hitam, lemas berat, mata cekung, jarang BAK lebih dari 8 jam, atau tidak bisa menahan cairan.',
            ],
            [
                'slug' => 'mual-kembung',
                'title' => 'Mual, Kembung & Asam Lambung Naik',
                'urgency' => 'LOW',
                'summary' => 'Keluhan pencernaan ringan yang sering memburuk akibat telat makan atau perjalanan jauh.',
                'first_steps' => [
                    'Duduk tegak 30–60 menit setelah makan; hindari langsung rebahan.',
                    'Atur napas pelan dan beri jeda sebelum minum banyak.',
                ],
                'home_supports' => [
                    [
                        'name' => 'Seduhan Jahe Hangat Tipis',
                        'prep' => 'Iris 2–3 ruas jahe geprek, seduh air panas 5–10 menit, saring, minum hangat.',
                        'caution' => 'Kurangi/hentikan bila memicu perih ulu hati atau interaksi obat pengencer darah.',
                    ],
                    [
                        'name' => 'Teh Peppermint Hangat (Opsional)',
                        'prep' => 'Seduh 1 kantong teh peppermint dalam air panas beberapa menit.',
                        'caution' => 'Dapat memperburuk refluks/GERD pada sebagian orang.',
                    ],
                ],
                'avoid' => [
                    'Makanan sangat pedas, berminyak, asam, dan porsi besar sekaligus.',
                ],
                'red_flags' => 'Nyeri perut hebat terlokalisasi, muntah proyektil/berwarna gelap, atau nyeri dada.',
            ],
            [
                'slug' => 'batuk-tenggorokan',
                'title' => 'Batuk Ringan & Iritasi Tenggorokan',
                'urgency' => 'LOW',
                'summary' => 'Fokus melembapkan saluran napas atas dan mengurangi iritasi.',
                'first_steps' => [
                    'Perbanyak minum air hangat dan hindari asap rokok/debu.',
                    'Gunakan uap hangat dari baskom air panas (jaga jarak aman).',
                ],
                'home_supports' => [
                    [
                        'name' => 'Air Hangat + Madu (Usia > 1 Tahun)',
                        'prep' => 'Campurkan 1 sdt madu ke segelas air hangat; konsumsi sebelum tidur bila perlu.',
                        'caution' => 'Dilarang keras untuk bayi di bawah 1 tahun (risiko botulisme).',
                    ],
                    [
                        'name' => 'Kumur Air Garam Hangat',
                        'prep' => 'Larutkan 1/2 sdt garam dalam 1 gelas air hangat, kumur 15–30 detik lalu buang.',
                        'caution' => 'Jangan ditelan.',
                    ],
                ],
                'avoid' => [
                    'Paparan udara dingin langsung dan rokok/vape.',
                ],
                'red_flags' => 'Sesak napas, mengi berat, bibir kebiruan, atau batuk berdarah.',
            ],
            [
                'slug' => 'keseleo-cedera',
                'title' => 'Keseleo & Memar Ringan',
                'urgency' => 'MEDIUM',
                'summary' => 'Penanganan awal cedera otot/ligamen saat olahraga atau perjalanan sebelum evaluasi medis.',
                'first_steps' => [
                    'Hentikan aktivitas dan istirahatkan bagian yang cedera.',
                    'Posisikan anggota tubuh lebih tinggi dari jantung bila memungkinkan.',
                ],
                'home_supports' => [
                    [
                        'name' => 'Kompres Dingin Terbungkus (48 Jam Pertama)',
                        'prep' => 'Bungkus es batu dengan kain tipis, tempelkan 15–20 menit tiap 2–3 jam.',
                        'caution' => 'Jangan tempelkan es langsung ke kulit untuk mencegah frostbite.',
                    ],
                    [
                        'name' => 'Balut Elastis Ringan',
                        'prep' => 'Balut nyaman untuk menopang sendi tanpa menghambat aliran darah.',
                        'caution' => 'Kendurkan segera jika jari kesemutan, mati rasa, atau membiru.',
                    ],
                ],
                'avoid' => [
                    'Urut keras atau pemanasan langsung pada area bengkak baru.',
                    'Memaksa menumpu berat badan penuh pada sendi yang nyeri.',
                ],
                'red_flags' => 'Bentuk tulang berubah/tampak bengkok, mati rasa total, kulit pucat/dingin, atau tidak bisa digerakkan sama sekali.',
            ],
            [
                'slug' => 'pusing-panas',
                'title' => 'Pusing & Kelelahan Akibat Panas',
                'urgency' => 'HIGH',
                'summary' => 'Waspadai tanda awal heat exhaustion saat beraktivitas di luar ruangan atau ruang pengap.',
                'first_steps' => [
                    'Segera pindah ke tempat teduh/berpendingin dan rebahkan tubuh.',
                    'Longgarkan pakaian dan kipasi area leher, ketiak, serta lipatan paha.',
                ],
                'home_supports' => [
                    [
                        'name' => 'Rehidrasi Dingin Bertahap',
                        'prep' => 'Minum air dingin atau larutan elektrolit perlahan bila sadar penuh dan tidak muntah.',
                        'caution' => 'Jangan paksa minum jika penderita mengantuk berat atau setengah sadar.',
                    ],
                    [
                        'name' => 'Lap Basah Sejuk',
                        'prep' => 'Usap wajah, tengkuk, dan lengan dengan handuk basah secara berkala.',
                        'caution' => 'Segera cari bantuan darurat bila suhu terus naik atau muncul kebingungan.',
                    ],
                ],
                'avoid' => [
                    'Melanjutkan olahraga/perjalanan di bawah terik matahari.',
                    'Minuman berkafein tinggi atau beralkohol.',
                ],
                'red_flags' => 'Kebingungan, bicara meracau, pingsan, muntah terus-menerus, atau kulit panas kering tanpa keringat.',
            ],
        ];
    }

    /**
     * Checklist kit mandiri saat jauh dari fasilitas kesehatan.
     *
     * @return array<int, array{id: string, label: string, note: string}>
     */
    public static function emergencyKit(): array
    {
        return [
            ['id' => 'ors', 'label' => 'Oralit / paket elektrolit', 'note' => 'Cek tanggal kedaluwarsa'],
            ['id' => 'thermo', 'label' => 'Termometer digital + baterai cadangan', 'note' => 'Untuk pantauan objektif'],
            ['id' => 'gauze', 'label' => 'Kasa steril, plester luka & antiseptik', 'note' => 'Perawatan luka awal'],
            ['id' => 'compress', 'label' => 'Kain kompres / kantong kompres', 'note' => 'Bisa diisi air hangat atau es'],
            ['id' => 'water', 'label' => 'Air minum kemasan / botol bersih', 'note' => 'Minimal cadangan harian'],
            ['id' => 'notes', 'label' => 'Catatan alergi, obat rutin & kontak darurat', 'note' => 'Mudah dibaca saat panik'],
        ];
    }
}
