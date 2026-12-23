<?php

namespace App\Data;

class HomeCareCatalog
{
    public static function conditions(): array
    {
        return [
            [
                'slug' => 'demam-ringan',
                'title' => 'Demam Ringan',
                'urgency' => 'LOW',
                'summary' => 'Suhu tubuh sedikit di atas normal; fokus pada hidrasi, istirahat, dan pemantauan tren suhu.',
                'first_steps' => [
                    'Minum air putih atau larutan elektrolit sedikit demi sedikit setiap 15–30 menit.',
                    'Gunakan pakaian tipis dan jaga ventilasi ruangan tetap sejuk.',
                    'Catat suhu tubuh tiap 4 jam beserta jamnya di Log Pemantauan.',
                ],
                'home_supports' => [
                    ['name' => 'Kompres Hangat', 'prep' => 'Basahi kain bersih dengan air hangat suam-suam kuku, letakkan di dahi/ketiak/lipatan paha.', 'caution' => 'Hindari air es karena bisa memicu menggigil dan menaikkan suhu inti.'],
                    ['name' => 'Sup Kaldu Hangat', 'prep' => 'Konsumsi kuah hangat rendah garam untuk membantu cairan dan kenyamanan tenggorokan.', 'caution' => 'Hentikan jika disertai muntah berulang.'],
                ],
                'avoid' => ['Menumpuk selimut tebal saat menggigil', 'Aktivitas fisik berat', 'Mengombinasikan beberapa obat penurun panas tanpa arahan medis'],
                'red_flags' => 'Suhu >= 39.5°C tidak turun, kaku kuduk, kejang, ruam keunguan, atau kesadaran menurun.',
            ],
            [
                'slug' => 'pusing-mual',
                'title' => 'Pusing & Mual Ringan',
                'urgency' => 'LOW',
                'summary' => 'Sering dipicu kurang tidur, dehidrasi, gula darah turun, atau perubahan posisi mendadak.',
                'first_steps' => [
                    'Duduk atau berbaring perlahan, hindari berdiri tiba-tiba.',
                    'Tarik napas pelan 4 detik lalu hembuskan 6 detik selama 3 menit.',
                    'Konsumsi makanan tawar porsi kecil (roti/pisang/krakers).',
                ],
                'home_supports' => [
                    ['name' => 'Air Jahe Hangat', 'prep' => 'Seduh irisan jahe segar dengan air panas, biarkan hangat lalu sruput perlahan.', 'caution' => 'Batasi bila ada riwayat nyeri ulu hati berat.'],
                    ['name' => 'Pencahayaan Redup', 'prep' => 'Istirahatkan mata dari layar HP/monitor selama 20–30 menit.', 'caution' => 'Pastikan ruangan tetap punya sirkulasi udara.'],
                ],
                'avoid' => ['Kopi/minuman berkafein saat perut kosong', 'Makanan berminyak/pedas', 'Berkendara saat kepala masih berputar'],
                'red_flags' => 'Pusing disertai kelemahan satu sisi tubuh, bicara pelo, pandangan ganda, atau pingsan.',
            ],
            [
                'slug' => 'diare-awal',
                'title' => 'Diare Awal',
                'urgency' => 'MEDIUM',
                'summary' => 'Prioritas utama adalah mencegah dehidrasi dan memantau frekuensi BAB serta tanda kekurangan cairan.',
                'first_steps' => [
                    'Siapkan cairan rehidrasi (oralit sesuai takaran) setelah tiap episode BAB cair.',
                    'Cuci tangan dengan sabun dan air mengalir sebelum makan/menyiapkan makanan.',
                    'Catat frekuensi BAB dan skala nyeri perut di Log Pemantauan.',
                ],
                'home_supports' => [
                    ['name' => 'Diet BRAT Modifikasi', 'prep' => 'Pisang, nasi putih lembek, roti panggang, atau bubur ayam tanpa santan.', 'caution' => 'Kembali ke pola makan normal bertahap setelah BAB membaik.'],
                    ['name' => 'Larutan Elektrolit', 'prep' => 'Minum teguk demi teguk agar tidak memicu mual.', 'caution' => 'Jangan mengganti oralit dengan minuman bersoda atau jus manis pekat.'],
                ],
                'avoid' => ['Susu tinggi laktosa sementara', 'Makanan pedas, asam, dan santan kental', 'Jajanan yang tidak terjamin kebersihannya'],
                'red_flags' => 'BAB berdarah atau hitam pekat, muntah terus-menerus, mata cekung, lemas ekstrem, atau tidak BAK > 8 jam.',
            ],
            [
                'slug' => 'batuk-pilek',
                'title' => 'Batuk & Pilek Ringan',
                'urgency' => 'LOW',
                'summary' => 'Umumnya berkaitan dengan iritasi saluran napas atas; fokus pada kelembapan udara dan pemulihan daya tahan tubuh.',
                'first_steps' => [
                    'Perbanyak minum air hangat untuk membantu mengencerkan lendir.',
                    'Gunakan masker saat berinteraksi agar tidak menularkan ke sekitar.',
                    'Tidur dengan posisi kepala sedikit lebih tinggi.',
                ],
                'home_supports' => [
                    ['name' => 'Uap Hangat / Mandi Air Hangat', 'prep' => 'Hirup uap dari air hangat secukupnya untuk melegakan hidung tersumbat.', 'caution' => 'Jaga jarak wajah agar tidak melepuh.'],
                    ['name' => 'Kumur Air Garam Hangat', 'prep' => 'Larutkan 1/2 sdt garam ke segelas air hangat, kumur 15–30 detik lalu buang.', 'caution' => 'Tidak disarankan untuk anak kecil yang belum bisa berkumur.'],
                ],
                'avoid' => ['Asap rokok dan polusi udara', 'Minuman sangat dingin bila tenggorokan perih', 'Aktivitas luar ruangan berlebihan'],
                'red_flags' => 'Sesak napas, napas berbunyi mengi berat, nyeri dada, atau batuk darah.',
            ],
            [
                'slug' => 'keseleo-ringan',
                'title' => 'Keseleo / Nyeri Otot',
                'urgency' => 'LOW',
                'summary' => 'Cedera jaringan lunak ringan akibat salah gerak atau olahraga; gunakan pendekatan proteksi dan istirahat.',
                'first_steps' => [
                    'Hentikan aktivitas yang memicu nyeri dan istirahatkan area terdampak.',
                    'Ganjal bagian kaki/tangan yang bengkak lebih tinggi dari posisi jantung saat duduk/berbaring.',
                    'Nilai tingkat nyeri (0–10) di Log Pemantauan.',
                ],
                'home_supports' => [
                    ['name' => 'Kompres Dingin 48 Jam Pertama', 'prep' => 'Bungkus es dengan kain, tempel 15–20 menit tiap 2–3 jam.', 'caution' => 'Jangan menempelkan es langsung ke kulit.'],
                    ['name' => 'Balut Elastis Ringan', 'prep' => 'Topang sendi secukupnya tanpa mengikat terlalu ketat.', 'caution' => 'Longgarkan bila jari kesemutan, dingin, atau membiru.'],
                ],
                'avoid' => ['Urut keras pada area yang baru bengkak', 'Memaksa tumpuan penuh pada sendi cedera', 'Pemanasan/kompres hangat di 24 jam awal'],
                'red_flags' => 'Bentuk sendi berubah/tampak patah, mati rasa total, atau tidak bisa menapak sama sekali.',
            ],
            [
                'slug' => 'nyeri-dada-sesak',
                'title' => 'Nyeri Dada / Sesak',
                'urgency' => 'HIGH',
                'summary' => 'Termasuk red flag utama; prioritas mutlak adalah evaluasi medis darurat secepat mungkin.',
                'first_steps' => [
                    'Hentikan seluruh aktivitas dan duduk tegak atau setengah bersandar.',
                    'Longgarkan pakaian ketat di leher dan dada.',
                    'Segera menuju IGD atau hubungi layanan darurat 119.',
                ],
                'home_supports' => [
                    ['name' => 'Posisi Nyaman & Pendampingan', 'prep' => 'Pastikan ada pendamping yang menemani selama perjalanan ke faskes.', 'caution' => 'Jangan menyetir sendiri jika dada terasa tertekan atau pusing hebat.'],
                ],
                'avoid' => ['Menunggu keluhan hilang sendiri di rumah', 'Mengabaikan nyeri yang menjalar ke lengan/rahang/punggung', 'Konsumsi zat stimulan'],
                'red_flags' => 'Nyeri dada seperti tertindih beban, keringat dingin, sesak berat, atau pingsan.',
            ],
            [
                'slug' => 'migrain-sakit-kepala',
                'title' => 'Migrain / Sakit Kepala',
                'urgency' => 'LOW',
                'summary' => 'Nyeri kepala berdenyut (sering satu sisi) yang memburuk oleh cahaya, suara, atau stres.',
                'first_steps' => [
                    'Pindah ke ruangan gelap dan tenang, tutup mata 20–30 menit.',
                    'Minum air putih untuk menyingkirkan pemicu dehidrasi ringan.',
                    'Catat pemicu (kurang tidur, telat makan, layar) agar mudah dikenali.',
                ],
                'home_supports' => [
                    ['name' => 'Kompres Dingin di Dahi/Pelipis', 'prep' => 'Tempelkan kain dingin selama 10–15 menit.', 'caution' => 'Hentikan bila memicu kaku otot leher.'],
                ],
                'avoid' => ['Menatap layar terang tanpa istirahat', 'Melewatkan jam makan', 'Paparan bau menyengat'],
                'red_flags' => 'Sakit kepala paling hebat seumur hidup muncul mendadak, demam tinggi + kaku leher, atau gangguan bicara.',
            ],
            [
                'slug' => 'asam-lambung-gerd',
                'title' => 'Asam Lambung / GERD',
                'urgency' => 'LOW',
                'summary' => 'Sensasi panas di dada bagian bawah atau mual asam setelah makan.',
                'first_steps' => [
                    'Tegakkan posisi tubuh; hindari langsung rebahan setelah makan.',
                    'Makan dalam porsi kecil tetapi lebih sering.',
                    'Catat makanan pemicu terakhir.',
                ],
                'home_supports' => [
                    ['name' => 'Posisi Tidur Miring Kiri & Kepala Naik', 'prep' => 'Gunakan bantal tambahan agar refluks berkurang.', 'caution' => 'Beri jeda 2–3 jam setelah makan sebelum tidur.'],
                ],
                'avoid' => ['Makanan asam, pedas, berlemak tinggi', 'Kopi, alkohol, dan minuman bersoda', 'Merokok'],
                'red_flags' => 'Muntah darah/ampas kopi, BAB hitam, nyeri tembus ke punggung, atau sulit menelan.',
            ],
            [
                'slug' => 'radang-tenggorokan',
                'title' => 'Radang Tenggorokan',
                'urgency' => 'LOW',
                'summary' => 'Iritasi atau peradangan ringan pada mukosa tenggorokan.',
                'first_steps' => [
                    'Jaga tenggorokan tetap lembap dengan air hangat.',
                    'Kurangi berbicara keras atau berteriak.',
                    'Pantau apakah muncul demam tinggi atau pembengkakan leher.',
                ],
                'home_supports' => [
                    ['name' => 'Kumur Larutan Garam', 'prep' => 'Kumur air garam hangat 2–3 kali sehari.', 'caution' => 'Jangan menelan air kumur.'],
                    ['name' => 'Madu Hangat (Usia > 1 Tahun)', 'prep' => 'Campurkan sedikit madu ke air hangat/teh non-kafein.', 'caution' => 'Dilarang untuk bayi di bawah 1 tahun.'],
                ],
                'avoid' => ['Udara kering/AC terlalu dingin langsung ke wajah', 'Rokok dan vape', 'Makanan yang menggores tenggorokan'],
                'red_flags' => 'Sulit menelan air liur, air liur menetes terus, suara menghilang disertai sesak, atau bengkak satu sisi berat.',
            ],
            [
                'slug' => 'alergi-kulit-gatal',
                'title' => 'Alergi Kulit / Biduran',
                'urgency' => 'MEDIUM',
                'summary' => 'Reaksi kulit lokal seperti biduran atau kemerahan setelah kontak zat/makanan tertentu.',
                'first_steps' => [
                    'Hentikan paparan pemicu (sabun baru, makanan laut, debu).',
                    'Hindari menggaruk agar tidak memicu infeksi kulit sekunder.',
                    'Foto/catat pola ruam untuk ditunjukkan ke konsultan.',
                ],
                'home_supports' => [
                    ['name' => 'Kompres Sejuk & Pelembap Polos', 'prep' => 'Kompres area gatal lalu oleskan pelembap tanpa pewangi.', 'caution' => 'Segera ke IGD bila bengkak mengenai bibir, lidah, atau kelopak mata.'],
                ],
                'avoid' => ['Menggaruk dengan kuku panjang', 'Lotion berparfum/alkohol', 'Paparan panas berlebih'],
                'red_flags' => 'Bengkak bibir/lidah/wajah, suara serak mendadak, mengi, atau pusing seperti mau pingsan.',
            ],
            [
                'slug' => 'nyeri-haid',
                'title' => 'Kram / Nyeri Haid',
                'urgency' => 'LOW',
                'summary' => 'Kontraksi rahim saat menstruasi yang umumnya membaik dengan hangat dan istirahat.',
                'first_steps' => [
                    'Kompres hangat di perut bagian bawah selama 15–20 menit.',
                    'Lakukan peregangan ringan atau jalan santai bila memungkinkan.',
                    'Catat skala nyeri di Log Pemantauan.',
                ],
                'home_supports' => [
                    ['name' => 'Botol Air Hangat / Heating Pad', 'prep' => 'Tempelkan di atas kain tipis di perut bawah.', 'caution' => 'Hindari suhu terlalu panas agar kulit tidak melepuh.'],
                ],
                'avoid' => ['Begadang berlebihan', 'Kafein berlebih saat kram memuncak', 'Mengabaikan pingsan atau perdarahan sangat deras'],
                'red_flags' => 'Nyeri tidak tertahankan mendadak, demam tinggi, pingsan, atau ganti pembalut tiap < 1 jam.',
            ],
            [
                'slug' => 'dehidrasi-lemas',
                'title' => 'Lemas & Dehidrasi',
                'urgency' => 'MEDIUM',
                'summary' => 'Kekurangan cairan/elektrolit akibat panas, olahraga, atau kurang asupan.',
                'first_steps' => [
                    'Pindah ke tempat teduh dan rehidrasi bertahap.',
                    'Periksa warna urine (target kuning pucat).',
                    'Catat suhu dan keluhan penyerta.',
                ],
                'home_supports' => [
                    ['name' => 'Rehidrasi Bertahap', 'prep' => 'Minum air putih/oralit sedikit demi sedikit setiap beberapa menit.', 'caution' => 'Minum terlalu banyak sekaligus bisa memicu muntah.'],
                ],
                'avoid' => ['Minuman berenergi/alkohol', 'Berjemur di bawah terik matahari'],
                'red_flags' => 'Bingung/disorientasi, napas sangat cepat, tidak sadar, atau suhu sangat tinggi.',
            ],
            [
                'slug' => 'sinusitis-ringan',
                'title' => 'Hidung Tersumbat / Sinus',
                'urgency' => 'LOW',
                'summary' => 'Tekanan di sekitar dahi, pipi, atau pangkal hidung akibat penumpukan lendir.',
                'first_steps' => [
                    'Bilas hidung dengan larutan salin steril (NaCl 0.9%) bila tersedia.',
                    'Hirup uap hangat untuk membantu drainase sinus.',
                    'Gunakan bantal tambahan saat tidur.',
                ],
                'home_supports' => [
                    ['name' => 'Kompres Hangat Area Pipi/Dahi', 'prep' => 'Tempelkan kain hangat 10 menit untuk mengurangi rasa tertekan.', 'caution' => 'Hentikan bila memicu nyeri tajam di mata.'],
                ],
                'avoid' => ['Membuang ingus terlalu keras sekaligus', 'Paparan asap dan debu'],
                'red_flags' => 'Bengkak/kemerahan di sekitar mata, gangguan penglihatan, atau demam tinggi persisten.',
            ],
            [
                'slug' => 'sariawan-gigi',
                'title' => 'Sariawan / Nyeri Gigi',
                'urgency' => 'LOW',
                'summary' => 'Luka mukosa mulut atau nyeri lokal pada gigi/gusi.',
                'first_steps' => [
                    'Kumur air garam hangat setelah makan untuk menjaga kebersihan mulut.',
                    'Sikat gigi dengan bulu lembut dan hindari menyikat langsung di atas luka.',
                    'Catat bila muncul bengkak pipi atau demam.',
                ],
                'home_supports' => [
                    ['name' => 'Kompres Dingin Pipi Luar', 'prep' => 'Tempelkan kompres dingin di pipi luar untuk nyeri gigi ringan.', 'caution' => 'Hindari menaruh aspirin/obat langsung ke gusi.'],
                ],
                'avoid' => ['Makanan terlalu asam, pedas, atau keras/renyah', 'Minuman sangat panas'],
                'red_flags' => 'Bengkak rahang/leher menyebar, demam tinggi, sulit membuka mulut, atau nanah.',
            ],
            [
                'slug' => 'mata-lelah-kering',
                'title' => 'Mata Lelah & Kering',
                'urgency' => 'LOW',
                'summary' => 'Iritasi mata akibat menatap layar lama, AC, atau kurang tidur.',
                'first_steps' => [
                    'Terapkan aturan 20-20-20: tiap 20 menit, lihat objek jauh (20 kaki) selama 20 detik.',
                    'Kedipkan mata lebih sering dan istirahatkan layar.',
                    'Lepas lensa kontak sementara jika terasa perih.',
                ],
                'home_supports' => [
                    ['name' => 'Tetes Air Mata Buatan (Preservative-Free)', 'prep' => 'Gunakan sesuai petunjuk kemasan untuk melembapkan permukaan mata.', 'caution' => 'Jangan gunakan obat tetes pemutih/vasokonstriktor rutin tanpa anjuran.'],
                ],
                'avoid' => ['Mengucek mata', 'Memakai tetes mata yang sudah terbuka > 1 bulan'],
                'red_flags' => 'Nyeri mata hebat, penurunan penglihatan mendadak, silau ekstrem, atau sekret kuning kental.',
            ],
            [
                'slug' => 'insomnia-ringan',
                'title' => 'Sulit Tidur / Insomnia',
                'urgency' => 'LOW',
                'summary' => 'Kesulitan memulai atau mempertahankan tidur akibat stres atau jadwal tidak teratur.',
                'first_steps' => [
                    'Matikan layar 45–60 menit sebelum tidur dan redupkan lampu kamar.',
                    'Jaga jam bangun konsisten meski tidur kurang.',
                    'Jika > 20 menit belum tidur, bangun sebentar dan baca buku ringan.',
                ],
                'home_supports' => [
                    ['name' => 'Teh Herbal Non-Kafein Hangat', 'prep' => 'Minum chamomile atau air hangat 60 menit sebelum tidur.', 'caution' => 'Hindari konsumsi cairan berlebih tepat sebelum tidur bila sering terbangun BAK.'],
                ],
                'avoid' => ['Kafein setelah siang hari', 'Tidur siang terlalu lama (> 30 menit)'],
                'red_flags' => 'Mengantuk berat hingga berisiko kecelakaan, mendengkur disertai henti napas, atau depresi berat.',
            ],
            [
                'slug' => 'gigitan-serangga',
                'title' => 'Gigitan Serangga Ringan',
                'urgency' => 'LOW',
                'summary' => 'Bentol dan gatal lokal akibat nyamuk atau serangga kecil.',
                'first_steps' => [
                    'Cuci area gigitan dengan sabun dan air mengalir.',
                    'Kompres dingin untuk mengurangi bentol dan gatal.',
                    'Pantau apakah bentol meluas atau muncul demam.',
                ],
                'home_supports' => [
                    ['name' => 'Losion Calamine / Kompres Dingin', 'prep' => 'Oleskan tipis pada area bentol.', 'caution' => 'Hindari area mata dan luka terbuka.'],
                ],
                'avoid' => ['Menggaruk hingga lecet', 'Mengoleskan minyak panas pada kulit iritasi'],
                'red_flags' => 'Sesak napas, bengkak wajah/tenggorokan, pusing, atau ruam seluruh tubuh.',
            ],
            [
                'slug' => 'kembung-masuk-angin',
                'title' => 'Kembung / Begah',
                'urgency' => 'LOW',
                'summary' => 'Penumpukan gas di saluran cerna yang memicu rasa penuh atau sering bersendawa.',
                'first_steps' => [
                    'Jalan santai ringan 5–10 menit untuk membantu pergerakan usus.',
                    'Makan perlahan dan hindari menelan udara berlebih.',
                    'Kompres hangat di perut bagian atas.',
                ],
                'home_supports' => [
                    ['name' => 'Minuman Hangat Jahe/Peppermint', 'prep' => 'Sruput perlahan setelah makan.', 'caution' => 'Hati-hati bila peppermint memicu heartburn pada penderita refluks.'],
                ],
                'avoid' => ['Minuman bersoda & permen karet', 'Porsi makan terlalu besar sekaligus'],
                'red_flags' => 'Perut keras/nyeri hebat mendadak, muntah hijau/berdarah, atau tidak bisa flatus/BAB sama sekali.',
            ],
        ];
    }

    public static function medications(): array
    {
        return [
            [
                'slug' => 'paracetamol',
                'name' => 'Paracetamol',
                'group' => 'Analgesik & Antipiretik OTC',
                'uses' => 'Menurunkan demam dan meredakan nyeri ringan–sedang (sakit kepala, nyeri otot, nyeri haid).',
                'safe_guidance' => 'Ikuti dosis pada kemasan sesuai berat badan/usia. Beri jeda minimal 4–6 jam antar dosis dan patuhi batas maksimal harian.',
                'warnings' => ['Waspada overdosis tersembunyi karena obat flu kombinasi sering mengandung paracetamol.', 'Hati-hati pada gangguan fungsi hati atau konsumsi alkohol rutin.'],
                'when_consult' => 'Demam > 3 hari atau nyeri tidak membaik setelah dosis anjuran.',
            ],
            [
                'slug' => 'oralit',
                'name' => 'Oralit (Elektrolit)',
                'group' => 'Rehidrasi Oral',
                'uses' => 'Mengganti cairan dan elektrolit yang hilang akibat diare atau muntah.',
                'safe_guidance' => 'Larutkan 1 sachet sesuai takaran air matang pada kemasan. Minum sedikit-sedikit tapi sering.',
                'warnings' => ['Jangan mengganti takaran air sembarangan.', 'Buang larutan sisa yang sudah lewat 24 jam.'],
                'when_consult' => 'Muntah terus-menerus, BAB berdarah, atau tanda dehidrasi berat.',
            ],
            [
                'slug' => 'antasida',
                'name' => 'Antasida',
                'group' => 'Penetral Asam Lambung OTC',
                'uses' => 'Meredakan perih ulu hati, kembung, dan rasa panas akibat asam lambung.',
                'safe_guidance' => 'Umumnya diminum 1–2 jam setelah makan atau menjelang tidur sesuai label.',
                'warnings' => ['Beri jeda ± 2 jam dengan obat lain (antibiotik/zat besi).', 'Magnesium berlebih bisa memicu diare; aluminium bisa memicu konstipasi.'],
                'when_consult' => 'Nyeri dada seperti tekanan jantung, muntah hitam, atau kambuh > 2 minggu.',
            ],
            [
                'slug' => 'antihistamin-oral',
                'name' => 'Cetirizine / Loratadine',
                'group' => 'Anti-Alergi OTC',
                'uses' => 'Meredakan biduran/gatal alergi ringan, bersin, dan pilek alergi.',
                'safe_guidance' => 'Konsumsi 1 kali sehari sesuai aturan kemasan; cek potensi kantuk.',
                'warnings' => ['Hindari menyetir bila muncul kantuk.', 'Konsultasikan pada kehamilan, menyusui, atau gangguan ginjal.'],
                'when_consult' => 'Bengkak bibir/lidah, sesak napas, atau ruam melepuh luas.',
            ],
            [
                'slug' => 'zinc-diare',
                'name' => 'Suplemen Zinc',
                'group' => 'Pendamping Diare',
                'uses' => 'Membantu pemulihan mukosa usus dan menurunkan durasi diare sesuai anjuran tenaga kesehatan.',
                'safe_guidance' => 'Minum sesuai dosis usia; dapat memicu mual jika perut kosong.',
                'warnings' => ['Bukan pengganti oralit/cairan.', 'Beri jarak waktu dengan antibiotik tertentu.'],
                'when_consult' => 'Diare tidak membaik dalam 48 jam atau disertai demam tinggi.',
            ],
            [
                'slug' => 'nsaid-ibuprofen',
                'name' => 'Ibuprofen',
                'group' => 'NSAID Anti-Inflamasi',
                'uses' => 'Nyeri inflamasi (nyeri haid, nyeri gigi, keseleo) dan demam tertentu.',
                'safe_guidance' => 'Sebaiknya diminum sesudah makan untuk mengurangi iritasi lambung.',
                'warnings' => ['Hindari pada tukak lambung aktif, asma sensitif NSAID, atau trimester akhir kehamilan.', 'Hati-hati pada gangguan ginjal atau dehidrasi berat.'],
                'when_consult' => 'Nyeri perut hebat, feses kehitaman, atau bengkak tungkai.',
            ],
            [
                'slug' => 'loperamide',
                'name' => 'Loperamide (Edukasi)',
                'group' => 'Antimotilitas Usus',
                'uses' => 'Mengurangi frekuensi BAB cair pada diare akut dewasa tertentu.',
                'safe_guidance' => 'Gunakan hanya sesuai label/anjuran apoteker dan tetap utamakan oralit.',
                'warnings' => ['Hindari jika ada demam tinggi atau BAB berdarah/lendir (risiko menahan infeksi).', 'Tidak untuk anak kecil tanpa arahan dokter.'],
                'when_consult' => 'Nyeri perut memburuk atau perut kembung keras setelah minum.',
            ],
            [
                'slug' => 'salin-hidung',
                'name' => 'Semprot/Tetes Salin NaCl 0.9%',
                'group' => 'Dekongestan Non-Obat',
                'uses' => 'Mengencerkan lendir dan membilas saluran hidung tersumbat atau sinus.',
                'safe_guidance' => 'Gunakan sesuai petunjuk; bersihkan ujung aplikator setelah dipakai.',
                'warnings' => ['Gunakan botol terpisah antar anggota keluarga untuk mencegah kontaminasi.'],
                'when_consult' => 'Nyeri wajah hebat, demam tinggi, atau keluhan > 10 hari.',
            ],
            [
                'slug' => 'air-mata-buatan',
                'name' => 'Air Mata Buatan',
                'group' => 'Pelumas Mata',
                'uses' => 'Meredakan mata kering, perih ringan, dan iritasi akibat layar/AC.',
                'safe_guidance' => 'Teteskan sesuai aturan; pilih sediaan bebas pengawet bila sering dipakai.',
                'warnings' => ['Hindari menyentuhkan ujung botol ke mata.', 'Lepas softlens kecuali produk memang kompatibel.'],
                'when_consult' => 'Nyeri mata tajam, pandangan kabur mendadak, atau sensitif cahaya berat.',
            ],
            [
                'slug' => 'calamine-lotion',
                'name' => 'Losion Calamine',
                'group' => 'Topikal Penenang Kulit',
                'uses' => 'Meredakan gatal ringan akibat gigitan serangga atau biang keringat.',
                'safe_guidance' => 'Kocok botol lalu oleskan tipis pada kulit yang utuh.',
                'warnings' => ['Hindari mata, mulut, dan luka terbuka berair.'],
                'when_consult' => 'Ruam menyebar cepat, bernanah, atau disertai demam.',
            ],
            [
                'slug' => 'topikal-nyeri',
                'name' => 'Gel / Krim Pereda Nyeri Otot',
                'group' => 'Analgesik Topikal',
                'uses' => 'Membantu meredakan nyeri otot/sendi lokal ringan.',
                'safe_guidance' => 'Oleskan tipis tanpa memijat keras pada cedera baru.',
                'warnings' => ['Jangan ditutup perban kedap panas kecuali diinstruksikan.', 'Cuci tangan setelah mengoles.'],
                'when_consult' => 'Bengkak tidak turun atau sendi tidak bisa digerakkan.',
            ],
            [
                'slug' => 'probiotik',
                'name' => 'Probiotik (Suplemen)',
                'group' => 'Mikrobiota Pendukung',
                'uses' => 'Membantu keseimbangan flora usus setelah gangguan cerna atau antibiotik.',
                'safe_guidance' => 'Ikuti aturan pakai produk; perhatikan suhu penyimpanan.',
                'warnings' => ['Konsultasikan pada kondisi imun sangat lemah atau pemasangan kateter sentral.'],
                'when_consult' => 'Diare berat berkepanjangan atau nyeri perut hebat.',
            ],
        ];
    }

    public static function emergencyKit(): array
    {
        return [
            ['id' => 'thermometer', 'label' => 'Termometer digital', 'note' => 'Pastikan baterai aktif & ujung bersih'],
            ['id' => 'ors', 'label' => 'Oralit / cairan elektrolit', 'note' => 'Cek tanggal kedaluwarsa'],
            ['id' => 'gauze', 'label' => 'Kasa steril & plester luka', 'note' => 'Untuk luka lecet atau menutup kompres'],
            ['id' => 'antiseptic', 'label' => 'Cairan antiseptik / NaCl 0.9%', 'note' => 'Membersihkan luka luar'],
            ['id' => 'compress', 'label' => 'Kantong kompres (panas/dingin)', 'note' => 'Demam vs cedera otot'],
            ['id' => 'mask', 'label' => 'Masker medis cadangan', 'note' => 'Isolasi awal gejala napas'],
            ['id' => 'contacts', 'label' => 'Daftar kontak darurat (119 & keluarga)', 'note' => 'Simpan juga di catatan fisik'],
            ['id' => 'med_list', 'label' => 'Catatan alergi & obat rutin', 'note' => 'Mempercepat triase di IGD'],
        ];
    }
}
