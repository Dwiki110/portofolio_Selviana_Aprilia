<?php
// =========================================================================
// 1. DATA PROFIL, PENGALAMAN, SERTIFIKAT, PENDIDIKAN & KEMAMPUAN
// =========================================================================
$profile = [
    'name' => 'Selviana Aprilia',
    'title' => 'Sarjana Farmasi (S.Farm) — Universitas Esa Unggul',
    'subtitle' => 'Pelayanan Kefarmasian Rumah Sakit',
    'badge' => 'PELAYANAN KEFARMASIAN & FARMASI KLINIS',
    'status' => 'Siap Berkarier di Farmasi RS',
    'photo' => 'assets/profile-selvi.jpeg',
    'phone' => '0817-5240-424',
    'whatsapp' => '628175240424',
    'email' => 'selvianaaprilia04@gmail.com',
    'city' => 'Jatiasih, Kota Bekasi',
    'address' => 'Jl. Yudhistira Raya, Kelurahan Jatiasih, Kecamatan Jatiasih, Kota Bekasi, Jawa Barat 17423',
    'hero_summary' => 'Berdedikasi tinggi dalam menjamin keamanan, ketepatan dosis, dan mutu sediaan farmasi di rumah sakit. Berpengalaman dalam penyiapan obat, penataan penyimpanan berbasis standar mutu, serta proses peracikan dan formulasi sediaan yang teliti dan bertanggung jawab.',
    'about_text' => 'Saya merupakan lulusan <strong class="font-semibold text-slate-900">S1 Farmasi Universitas Esa Unggul</strong> yang memiliki minat untuk berkarier di bidang pelayanan kefarmasian, khususnya di rumah sakit. Memiliki pengalaman dalam penyiapan dan pengelolaan obat, penataan penyimpanan obat, serta proses peracikan dan formulasi berbagai sediaan farmasi. Dengan latar belakang pendidikan dan pengalaman tersebut, saya memiliki pemahaman mengenai sediaan farmasi, penggunaan obat, serta prinsip keamanan dan ketepatan dalam pelayanan kefarmasian. Berkomitmen untuk menjalankan tugas secara profesional, teliti, dan bertanggung jawab, serta terus mengembangkan pengetahuan dan keterampilan guna memberikan kontribusi positif bagi rumah sakit.'
];

$experiences = [
    [
        'id' => 1,
        'category' => 'pelayanan',
        'badge' => 'Pelayanan RS • PKL RSUD Cengkareng',
        'institution' => 'PKL RSUD Cengkareng — Instalasi Farmasi',
        'title' => 'Pelayanan & Dispensing Obat RSUD Cengkareng',
        'shortDesc' => 'Membantu menyiapkan dan mengambil obat sesuai kebutuhan pelayanan resep rumah sakit berdasarkan instruksi tenaga kefarmasian.',
        'tags' => ['Dispensing Obat', 'Pelayanan Resep', 'Ketepatan Dosis', 'SOP Rumah Sakit'],
        'tasks' => [
            'Membantu menyiapkan dan mengambil sediaan obat sesuai resep dokter dan kebutuhan pelayanan pasien rumah sakit.',
            'Melakukan pengecekan ulang kesesuaian nama obat, kekuatan sediaan, dan jumlah sebelum penyerahan.',
            'Melaksanakan kegiatan pelayanan kefarmasian sesuai arahan apoteker dan tenaga teknis kefarmasian.'
        ],
        'images' => [
            'assets/pkl/1.jpeg',
            'assets/pkl/2.jpeg',
            'assets/pkl/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/3 • PELAYANAN & DISPENSING OBAT', 'c1' => '#065f46', 'c2' => '#0d9488', 'type' => 'capsules'],
            ['label' => '2/3 • VERIFIKASI RESEP & ETIKET', 'c1' => '#047857', 'c2' => '#06b6d4', 'type' => 'seminar'],
            ['label' => '3/3 • DEPO FARMASI RAWAT JALAN', 'c1' => '#0f766e', 'c2' => '#10b981', 'type' => 'storage']
        ]
    ],
    [
        'id' => 2,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Kosmetika',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Pembuatan Sediaan Parfum',
        'shortDesc' => 'Melaksanakan formulasi sediaan parfum meliputi pencampuran bibit parfum dengan pelarut etanol, proses maserasi, penyaringan, hingga evaluasi mutu fisik.',
        'tags' => ['Sediaan Parfum', 'Maserasi', 'Evaluasi Organoleptik', 'Stabilitas Fisik'],
        'tasks' => [
            'Menyiapkan alat dan bahan yang diperlukan sesuai formula.',
            'Menimbang dan mengukur bahan sesuai konsentrasi yang telah ditentukan.',
            'Mencampurkan bibit parfum dengan etanol sebagai pelarut.',
            'Mengaduk campuran hingga homogen.',
            'Mendiamkan sediaan dalam wadah tertutup melalui proses maserasi.',
            'Menyaring sediaan untuk memisahkan partikel atau endapan.',
            'Memasukkan sediaan parfum ke dalam botol dan melakukan pengemasan.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, kejernihan, dan stabilitas fisik.'
        ],
        'images' => [
            'assets/parfurm/1.jpeg',
            'assets/parfurm/2.jpeg',
            'assets/parfurm/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • FORMULASI & MASERASI PARFUM', 'c1' => '#0e7490', 'c2' => '#14b8a6', 'type' => 'compounding'],
            ['label' => '2/2 • EVALUASI KEJERNIHAN & STABILITAS', 'c1' => '#065f46', 'c2' => '#06b6d4', 'type' => 'seminar']
        ]
    ],
    [
        'id' => 3,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Semisolid',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Salep',
        'shortDesc' => 'Melaksanakan pembuatan sediaan salep mulai dari penghalusan bahan aktif, penyiapan basis salep, homogenisasi, hingga uji daya sebar dan daya lekat.',
        'tags' => ['Sediaan Salep', 'Basis Salep', 'Daya Sebar & Lekat', 'Semisolid'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Menimbang seluruh bahan menggunakan timbangan sesuai jumlah yang dibutuhkan.',
            'Menghaluskan bahan aktif hingga diperoleh serbuk dengan ukuran partikel yang sesuai.',
            'Menyiapkan basis salep sesuai karakteristik bahan yang digunakan.',
            'Mencampurkan bahan aktif dengan basis salep secara bertahap.',
            'Mengaduk dan menghomogenkan campuran hingga terbentuk massa salep yang merata.',
            'Memasukkan sediaan ke dalam pot salep yang telah disiapkan.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, daya sebar, daya lekat, dan pH apabila diperlukan.'
        ],
        'images' => [
            'assets/salep/1.jpeg',
            'assets/salep/2.jpeg',
            'assets/salep/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • PERACIKAN & HOMOGENISASI SALEP', 'c1' => '#047857', 'c2' => '#0d9488', 'type' => 'compounding'],
            ['label' => '2/2 • UJI DAYA SEBAR & DAYA LEKAT', 'c1' => '#0f766e', 'c2' => '#10b981', 'type' => 'capsules']
        ]
    ],
    [
        'id' => 4,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Semisolid',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Pasta',
        'shortDesc' => 'Melaksanakan formulasi sediaan pasta berkadar serbuk padat tinggi meliputi pengayakan serbuk, pencampuran basis pasta, serta evaluasi konsistensi dan daya sebar.',
        'tags' => ['Sediaan Pasta', 'Pengayakan Serbuk', 'Uji Konsistensi', 'Homogenitas'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Menimbang masing-masing bahan sesuai perhitungan formula.',
            'Menghaluskan bahan padat hingga menjadi serbuk halus.',
            'Mengayak serbuk apabila diperlukan untuk memperoleh ukuran partikel yang lebih seragam.',
            'Mencampurkan bahan padat secara bertahap hingga merata.',
            'Menambahkan basis pasta sedikit demi sedikit sambil diaduk hingga terbentuk massa pasta yang homogen.',
            'Mengaduk kembali hingga diperoleh konsistensi pasta yang sesuai.',
            'Memasukkan sediaan ke dalam wadah yang bersih dan tertutup.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, konsistensi, daya sebar, dan pH apabila diperlukan.'
        ],
        'images' => [
            'assets/pasta/1.jpeg',
            'assets/pasta/2.jpeg',
            'assets/pasta/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • FORMULASI & PENGAYAKAN SERBUK PASTA', 'c1' => '#115e59', 'c2' => '#06b6d4', 'type' => 'compounding'],
            ['label' => '2/2 • EVALUASI KONSISTENSI & DAYA SEBAR', 'c1' => '#064e3b', 'c2' => '#14b8a6', 'type' => 'storage']
        ]
    ],
    [
        'id' => 5,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Kosmetika Gel',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Gel Sabun Wajah',
        'shortDesc' => 'Mengembangkan gelling agent, mencampurkan surfaktan dan humektan secara bertahap, menyesuaikan pH, serta mengevaluasi viskositas dan tinggi busa.',
        'tags' => ['Gel Sabun Wajah', 'Gelling Agent', 'Uji Viskositas', 'Tinggi Busa'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Menimbang seluruh bahan sesuai dengan konsentrasi dalam formula.',
            'Mengembangkan bahan pembentuk gel (gelling agent) menggunakan pelarut sesuai prosedur hingga terbentuk basis gel.',
            'Melarutkan bahan-bahan yang mudah larut secara terpisah sesuai karakteristik masing-masing.',
            'Menambahkan surfaktan sebagai bahan pembersih ke dalam campuran secara bertahap sambil diaduk perlahan.',
            'Mencampurkan bahan tambahan lainnya sesuai formula, seperti humektan, pengawet, dan pewangi.',
            'Menambahkan basis gel ke dalam campuran, kemudian mengaduk hingga homogen.',
            'Melakukan penyesuaian pH sesuai rentang yang ditetapkan dalam formula.',
            'Mendiamkan sediaan hingga gelembung udara berkurang dan konsistensi gel terbentuk.',
            'Memasukkan sediaan ke dalam wadah yang bersih dan tertutup.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, pH, viskositas, daya sebar, dan tinggi busa.'
        ],
        'images' => [
            'assets/gel/1.jpeg',
            'assets/gel/2.jpeg',
            'assets/gel/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • PENGEMBANGAN BASIS GEL & SURFAKTAN', 'c1' => '#0891b2', 'c2' => '#10b981', 'type' => 'compounding'],
            ['label' => '2/2 • PENYESUAIAN PH & UJI TINGGI BUSA', 'c1' => '#0f766e', 'c2' => '#06b6d4', 'type' => 'workshop']
        ]
    ],
    [
        'id' => 6,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Emulsi Semisolid',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Krim',
        'shortDesc' => 'Melakukan pemisahan dan peleburan fase minyak serta fase air, emulsifikasi bertahap, hingga pengujian tipe emulsi, pH, viskositas, dan daya sebar.',
        'tags' => ['Sediaan Krim', 'Fase Minyak & Air', 'Tipe Emulsi', 'Evaluasi Mutu'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Menimbang masing-masing bahan sesuai perhitungan formula.',
            'Memisahkan bahan menjadi fase minyak dan fase air berdasarkan kelarutannya.',
            'Memanaskan fase minyak dan fase air secara terpisah hingga bahan-bahan yang perlu dilebur larut.',
            'Mencampurkan fase minyak ke dalam fase air secara bertahap sambil diaduk hingga terbentuk emulsi.',
            'Melanjutkan pengadukan hingga terbentuk sediaan krim yang homogen.',
            'Menambahkan bahan yang tidak tahan panas setelah suhu campuran menurun, sesuai karakteristik bahan.',
            'Melakukan pengadukan hingga diperoleh konsistensi krim yang sesuai.',
            'Memasukkan sediaan ke dalam wadah yang bersih dan tertutup.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, pH, viskositas, daya sebar, dan tipe emulsi.'
        ],
        'images' => [
            'assets/krim/1.jpeg',
            'assets/krim/2.jpeg',
            'assets/krim/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • PELEBURAN FASE MINYAK & FASE AIR', 'c1' => '#065f46', 'c2' => '#0891b2', 'type' => 'compounding'],
            ['label' => '2/2 • HOMOGENISASI & UJI TIPE EMULSI KRIM', 'c1' => '#047857', 'c2' => '#14b8a6', 'type' => 'capsules']
        ]
    ],
    [
        'id' => 7,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Sediaan Cair',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Suspensi',
        'shortDesc' => 'Membuat sediaan suspensi melalui pembasahan serbuk bahan aktif, pengembangan suspending agent, serta pengujian volume sedimentasi dan redispersi.',
        'tags' => ['Sediaan Suspensi', 'Suspending Agent', 'Volume Sedimentasi', 'Redispersi'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Menimbang masing-masing bahan sesuai perhitungan formula.',
            'Menghaluskan bahan aktif hingga diperoleh serbuk dengan ukuran partikel yang sesuai.',
            'Membasahi serbuk bahan aktif menggunakan zat pembasah atau sebagian bahan pembawa hingga terbentuk massa yang homogen.',
            'Mengembangkan bahan pensuspensi sesuai prosedur penggunaan.',
            'Mencampurkan bahan aktif dengan basis suspensi secara bertahap sambil diaduk hingga merata.',
            'Menambahkan bahan tambahan lainnya, seperti pemanis, pengawet, dan perasa sesuai formula.',
            'Menambahkan sisa bahan pembawa hingga mencapai volume yang ditentukan.',
            'Mengaduk kembali hingga diperoleh suspensi yang merata.',
            'Memasukkan sediaan ke dalam wadah yang bersih dan tertutup.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, pH, viskositas, volume sedimentasi, dan kemudahan redispersi.'
        ],
        'images' => [
            'assets/suspensi/1.jpeg',
            'assets/suspensi/2.jpeg',
            'assets/suspensi/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • PEMBASAHAN SERBUK & SUSPENDING AGENT', 'c1' => '#0f766e', 'c2' => '#0d9488', 'type' => 'compounding'],
            ['label' => '2/2 • UJI VOLUME SEDIMENTASI & REDISPERSI', 'c1' => '#115e59', 'c2' => '#10b981', 'type' => 'storage']
        ]
    ],
    [
        'id' => 8,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Sediaan Cair',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Emulsi',
        'shortDesc' => 'Melaksanakan formulasi sistem dispersi cair-cair menggunakan emulgator, homogenisasi dua fase, serta evaluasi tipe emulsi, viskositas, dan stabilitas fisik.',
        'tags' => ['Sediaan Emulsi', 'Emulgator', 'Homogenisasi', 'Stabilitas Fisik'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Menimbang masing-masing bahan sesuai perhitungan formula.',
            'Memisahkan bahan ke dalam fase minyak dan fase air berdasarkan sifat kelarutannya.',
            'Melarutkan bahan yang larut dalam minyak pada fase minyak dan bahan yang larut dalam air pada fase air.',
            'Memanaskan kedua fase secara terpisah apabila diperlukan, hingga bahan yang perlu dilebur larut sempurna.',
            'Mencampurkan kedua fase secara bertahap dengan penambahan fase sesuai metode dan jenis emulsi yang dibuat.',
            'Menambahkan emulgator sesuai formula sambil diaduk hingga terbentuk emulsi.',
            'Melanjutkan pengadukan atau homogenisasi hingga diperoleh emulsi yang merata.',
            'Menambahkan bahan tambahan yang tidak tahan panas setelah suhu sediaan menurun.',
            'Memasukkan sediaan ke dalam wadah yang bersih dan tertutup.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, tipe emulsi, pH, viskositas, dan stabilitas fisik.'
        ],
        'images' => [
            'assets/emulsi/1.jpeg',
            'assets/emulsi/2.jpeg',
            'assets/emulsi/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • EMULSIFIKASI FASE MINYAK & AIR', 'c1' => '#0e7490', 'c2' => '#06b6d4', 'type' => 'compounding'],
            ['label' => '2/2 • EVALUASI TIPE EMULSI & VISKOSITAS', 'c1' => '#064e3b', 'c2' => '#0d9488', 'type' => 'seminar']
        ]
    ],
    [
        'id' => 9,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Sediaan Steril',
        'institution' => 'Laboratorium Teknologi Sediaan Steril — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Larutan Irigasi',
        'shortDesc' => 'Melaksanakan formulasi sediaan steril larutan irigasi volume besar mulai dari pelarutan, penyaringan, pengisian aseptik, sterilisasi akhir, hingga evaluasi mutu.',
        'tags' => ['Larutan Irigasi', 'Sediaan Steril', 'Teknik Aseptik', 'Sterilisasi Akhir'],
        'tasks' => [
            'Menyiapkan alat, bahan, dan wadah yang diperlukan sesuai formula.',
            'Melakukan perhitungan dan penimbangan bahan sesuai konsentrasi yang telah ditentukan.',
            'Melarutkan bahan aktif ke dalam sebagian pelarut yang sesuai sambil diaduk hingga larut.',
            'Melarutkan bahan tambahan secara terpisah apabila diperlukan.',
            'Mencampurkan seluruh larutan secara bertahap hingga homogen.',
            'Menambahkan pelarut hingga mencapai volume yang ditentukan.',
            'Melakukan pemeriksaan awal terhadap kejernihan, warna, dan pH larutan.',
            'Melakukan penyaringan menggunakan metode dan media yang sesuai dengan persyaratan sediaan.',
            'Melakukan pengisian ke dalam wadah yang sesuai melalui prosedur aseptik.',
            'Melakukan sterilisasi menggunakan metode yang telah divalidasi dan sesuai dengan stabilitas bahan, apabila formulanya memerlukan sterilisasi akhir.',
            'Melakukan evaluasi mutu sediaan sesuai persyaratan sediaan steril.'
        ],
        'images' => [
            'assets/larutan/1.jpeg',
            'assets/larutan/2.jpeg',
            'assets/larutan/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • FORMULASI & PENYARINGAN LARUTAN IRIGASI', 'c1' => '#065f46', 'c2' => '#06b6d4', 'type' => 'compounding'],
            ['label' => '2/2 • STERILISASI AKHIR & EVALUASI SEDIAAN STERIL', 'c1' => '#0e7490', 'c2' => '#10b981', 'type' => 'capsules']
        ]
    ],
    [
        'id' => 10,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Parenteral Steril',
        'institution' => 'Laboratorium Teknologi Sediaan Steril — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Injeksi Ampul',
        'shortDesc' => 'Membuat sediaan parenteral dosis tunggal dalam ampul meliputi pelarutan, penyaringan, pengisian, penyegelan ampul, sterilisasi, dan uji kebocoran serta sterilitas.',
        'tags' => ['Injeksi Ampul', 'Sediaan Parenteral', 'Uji Kebocoran', 'Uji Sterilitas'],
        'tasks' => [
            'Menyiapkan alat, bahan, dan wadah ampul sesuai formula.',
            'Melakukan perhitungan dan penimbangan bahan sesuai konsentrasi yang ditentukan.',
            'Melarutkan bahan aktif menggunakan pelarut yang sesuai hingga larut sempurna.',
            'Menambahkan bahan tambahan sesuai formula, seperti pengatur pH atau bahan penunjang lainnya.',
            'Menambahkan pelarut hingga mencapai volume yang ditentukan.',
            'Mengaduk larutan hingga homogen dan memeriksa kejernihan serta pH.',
            'Melakukan penyaringan menggunakan media penyaring yang sesuai.',
            'Mengisi larutan ke dalam ampul dengan volume yang telah ditentukan.',
            'Melakukan penutupan ampul menggunakan metode yang sesuai.',
            'Melakukan sterilisasi sesuai metode yang telah divalidasi dan karakteristik formula.',
            'Melakukan evaluasi mutu sediaan, meliputi kejernihan, pH, volume terpindahkan, kebocoran, dan sterilitas.'
        ],
        'images' => [
            'assets/injeksi/1.jpeg',
            'assets/injeksi/2.jpeg',
            'assets/injeksi/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • PENGISIAN & PENYEGELAN INJEKSI AMPUL', 'c1' => '#047857', 'c2' => '#0891b2', 'type' => 'capsules'],
            ['label' => '2/2 • UJI KEJERNIHAN, KEBOCORAN & STERILITAS', 'c1' => '#064e3b', 'c2' => '#14b8a6', 'type' => 'compounding']
        ]
    ],
    [
        'id' => 11,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Sediaan Nasal',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Tetes Hidung',
        'shortDesc' => 'Melakukan formulasi larutan tetes hidung dengan penyesuaian pH dan tonisitas (isotonis), penyaringan, pengisian higienis, serta evaluasi mutu sediaan.',
        'tags' => ['Tetes Hidung', 'Penyesuaian Tonisitas', 'Pengatur pH', 'Volume Terpindahkan'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Melakukan perhitungan dan penimbangan bahan sesuai konsentrasi formula.',
            'Melarutkan bahan aktif menggunakan sebagian pelarut yang sesuai hingga larut sempurna.',
            'Melarutkan bahan tambahan secara terpisah, seperti pengatur pH, pengisotonis, dan pengawet apabila digunakan.',
            'Mencampurkan seluruh bahan secara bertahap sambil diaduk hingga homogen.',
            'Menambahkan pelarut hingga mencapai volume yang ditentukan.',
            'Melakukan penyesuaian pH dan tonisitas sesuai persyaratan sediaan tetes hidung.',
            'Melakukan penyaringan menggunakan media yang sesuai.',
            'Mengisi larutan ke dalam botol tetes hidung yang sesuai melalui prosedur yang memenuhi persyaratan kebersihan dan sterilitas.',
            'Menutup wadah dan memberikan etiket sesuai ketentuan.',
            'Melakukan evaluasi sediaan meliputi organoleptik, kejernihan, pH, volume terpindahkan, dan sterilitas sesuai persyaratan produk.'
        ],
        'images' => [
            'assets/tetes_hidung/1.jpeg',
            'assets/tetes_hidung/2.jpeg',
            'assets/tetes_hidung/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • FORMULASI & PENYESUAIAN ISOTONIS NASAL', 'c1' => '#0f766e', 'c2' => '#06b6d4', 'type' => 'compounding'],
            ['label' => '2/2 • EVALUASI PH, KEJERNIHAN & STERILITAS', 'c1' => '#115e59', 'c2' => '#10b981', 'type' => 'seminar']
        ]
    ],
    [
        'id' => 12,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Sediaan Otic',
        'institution' => 'Laboratorium Teknologi Sediaan Farmasi — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Salep Telinga',
        'shortDesc' => 'Membuat sediaan semisolid untuk penggunaan telinga melalui peleburan basis, pencampuran bahan aktif bertahap, serta pengujian daya sebar dan stabilitas fisik.',
        'tags' => ['Salep Telinga', 'Peleburan Basis', 'Homogenitas', 'Stabilitas Fisik'],
        'tasks' => [
            'Menyiapkan alat dan bahan sesuai formula yang telah ditentukan.',
            'Menimbang masing-masing bahan sesuai perhitungan formula.',
            'Menghaluskan bahan aktif apabila berbentuk serbuk hingga diperoleh ukuran partikel yang sesuai.',
            'Menyiapkan basis salep sesuai karakteristik bahan yang digunakan.',
            'Melebur basis salep apabila diperlukan dengan pemanasan yang sesuai.',
            'Mencampurkan bahan aktif ke dalam basis secara bertahap menggunakan metode pencampuran yang sesuai.',
            'Mengaduk campuran hingga terbentuk sediaan salep yang homogen.',
            'Membiarkan sediaan mencapai konsistensi yang sesuai.',
            'Memasukkan salep ke dalam wadah yang bersih dan tertutup.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, konsistensi, daya sebar, dan stabilitas fisik.'
        ],
        'images' => [
            'assets/salep_telinga/1.jpeg',
            'assets/salep_telinga/2.jpeg',
            'assets/salep_telinga/3.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • PELEBURAN BASIS & PERACIKAN SALEP TELINGA', 'c1' => '#047857', 'c2' => '#14b8a6', 'type' => 'compounding'],
            ['label' => '2/2 • UJI KONSISTENSI, DAYA SEBAR & STABILITAS', 'c1' => '#065f46', 'c2' => '#0d9488', 'type' => 'storage']
        ]
    ],
    [
        'id' => 13,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Oftalmik Steril',
        'institution' => 'Laboratorium Teknologi Sediaan Steril — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Salep Mata Steril',
        'shortDesc' => 'Melaksanakan peracikan aseptik salep mata steril menggunakan basis oftalmik, dispersi serbuk halus merata, serta evaluasi ukuran partikel dan sterilitas.',
        'tags' => ['Salep Mata Steril', 'Sediaan Oftalmik', 'Teknik Aseptik', 'Ukuran Partikel'],
        'tasks' => [
            'Menyiapkan alat, bahan, dan wadah salep mata sesuai formula.',
            'Melakukan perhitungan dan penimbangan bahan sesuai konsentrasi yang telah ditentukan.',
            'Menyiapkan basis salep mata yang sesuai dan memenuhi persyaratan untuk penggunaan oftalmik.',
            'Menghaluskan bahan aktif apabila berbentuk serbuk hingga diperoleh ukuran partikel yang sesuai.',
            'Mencampurkan bahan aktif dengan sebagian basis salep secara bertahap hingga terdispersi merata.',
            'Menambahkan sisa basis salep sambil diaduk hingga terbentuk massa salep yang homogen.',
            'Melakukan proses pembuatan dengan memperhatikan persyaratan sterilitas dan teknik aseptik.',
            'Mengisi sediaan ke dalam wadah salep mata steril.',
            'Menutup wadah dan memberikan etiket sesuai ketentuan.',
            'Melakukan evaluasi sediaan meliputi organoleptik, homogenitas, keseragaman kandungan, ukuran partikel, dan sterilitas sesuai persyaratan sediaan mata.'
        ],
        'images' => [
            'assets/salep_mata/1.jpeg'
        ],
        'svg_configs' => [
            ['label' => '1/2 • PERACIKAN ASEPTIK SALEP MATA STERIL', 'c1' => '#0e7490', 'c2' => '#0d9488', 'type' => 'compounding'],
            ['label' => '2/2 • EVALUASI UKURAN PARTIKEL & STERILITAS', 'c1' => '#064e3b', 'c2' => '#06b6d4', 'type' => 'capsules']
        ]
    ],
    [
        'id' => 14,
        'category' => 'praktikum',
        'badge' => 'Praktikum Formulasi • Oftalmik Steril',
        'institution' => 'Laboratorium Teknologi Sediaan Steril — Universitas Esa Unggul',
        'title' => 'Praktikum Formulasi Sediaan Tetes Mata Steril',
        'shortDesc' => 'Membuat larutan tetes mata steril dengan penyesuaian pH dan tonisitas, sterilisasi tervalidasi, pengisian aseptik ke botol tetes, serta uji kejernihan dan sterilitas.',
        'tags' => ['Tetes Mata Steril', 'Isotonis Oftalmik', 'Pengisian Aseptik', 'Uji Sterilitas'],
        'tasks' => [
            'Menyiapkan alat, bahan, dan wadah tetes mata sesuai formula.',
            'Melakukan perhitungan dan penimbangan bahan sesuai konsentrasi yang ditentukan.',
            'Melarutkan bahan aktif menggunakan pelarut yang sesuai hingga larut sempurna.',
            'Melarutkan bahan tambahan, seperti pengatur pH dan pengisotonis, sesuai formula.',
            'Mencampurkan seluruh bahan secara bertahap sambil diaduk hingga homogen.',
            'Menambahkan pelarut hingga mencapai volume yang ditentukan.',
            'Melakukan penyesuaian pH dan tonisitas sesuai persyaratan sediaan mata.',
            'Melakukan proses sterilisasi sesuai metode yang digunakan dan karakteristik formula.',
            'Mengisi sediaan ke dalam wadah tetes mata secara aseptik.',
            'Menutup wadah dan memberikan etiket sesuai ketentuan.',
            'Melakukan evaluasi sediaan meliputi organoleptik, kejernihan, pH, volume, dan sterilitas.'
        ],
        'images' => [
            'assets/tetes_mata/1.jpeg'
        ],
        'svg_configs' => [
            ['label' => '1/2 • FORMULASI & ISOTONIS TETES MATA STERIL', 'c1' => '#0f766e', 'c2' => '#0891b2', 'type' => 'capsules'],
            ['label' => '2/2 • PENGISIAN ASEPTIK & UJI KEJERNIHAN', 'c1' => '#047857', 'c2' => '#10b981', 'type' => 'seminar']
        ]
    ],
    [
        'id' => 15,
        'category' => 'praktikum',
        'badge' => 'Praktikum Farmakologi • Eksperimental',
        'institution' => 'Laboratorium Farmakologi & Toksikologi — Universitas Esa Unggul',
        'title' => 'Praktikum Pembedahan dan Pengamatan Organ Mencit',
        'shortDesc' => 'Melaksanakan prosedur bedah hewan uji sesuai protokol etik penelitian untuk mengamati karakteristik makroskopis organ dalam (hati, lambung, usus, ginjal, limpa).',
        'tags' => ['Farmakologi Eksperimental', 'Protokol Etik Hewan', 'Pengamatan Makroskopis', 'Anatomi Organ'],
        'tasks' => [
            'Menyiapkan alat bedah, perlengkapan laboratorium, dan mencit sesuai prosedur praktikum.',
            'Melakukan penanganan dan anestesi atau eutanasia mencit sesuai protokol etik penelitian.',
            'Memposisikan mencit pada meja bedah sesuai prosedur.',
            'Melakukan pembedahan pada bagian abdomen secara hati-hati untuk membuka rongga perut.',
            'Mengamati organ-organ dalam, seperti hati, lambung, usus, ginjal, limpa, dan organ lainnya.',
            'Mengidentifikasi bentuk, warna, ukuran, serta kondisi organ secara makroskopis.',
            'Melakukan pengambilan organ apabila diperlukan sesuai tujuan praktikum.',
            'Mendokumentasikan hasil pengamatan dan mencatat karakteristik organ yang ditemukan.',
            'Membersihkan area kerja dan membuang limbah biologis sesuai prosedur laboratorium.'
        ],
        'images' => [
            'assets/mencit/1.jpeg',
            'assets/mencit/2.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/2 • PROSEDUR ETIK & PEMBEDAHAN ABDOMEN', 'c1' => '#115e59', 'c2' => '#0d9488', 'type' => 'workshop'],
            ['label' => '2/2 • IDENTIFIKASI MAKROSKOPIS ORGAN DALAM', 'c1' => '#065f46', 'c2' => '#14b8a6', 'type' => 'seminar']
        ]
    ],
    [
        'id' => 16,
        'category' => 'riset',
        'badge' => 'Penelitian Skripsi • Mikrobiologi Farmasi',
        'institution' => 'Tugas Akhir Sarjana Farmasi — Universitas Esa Unggul',
        'title' => 'Skripsi: Fermentasi Sari Buah Anggur Menjadi Vinegar & Uji Antibakteri',
        'shortDesc' => 'Penelitian fermentasi dua tahap (Saccharomyces cerevisiae & Acetobacter aceti) menghasilkan vinegar sari buah anggur serta pengujian daya hambat terhadap E. coli dan S. aureus.',
        'tags' => ['Penelitian Skripsi', 'Fermentasi Vinegar', 'Uji Antibakteri', 'E. coli & S. aureus'],
        'tasks' => [
            'Persiapan Sampel Buah Anggur: Pemilihan, pencucian, penimbangan, penghalusan, dan penyaringan buah anggur untuk memperoleh sari buah.',
            'Persiapan Media dan Inokulum: Pembuatan media PDA, NA, MHA, PDB, dan NB, dilanjutkan dengan peremajaan serta pembuatan inokulum Saccharomyces cerevisiae dan Acetobacter aceti.',
            'Fermentasi Alkohol: Fermentasi sari buah anggur menggunakan Saccharomyces cerevisiae selama 10 hari dalam kondisi anaerob.',
            'Fermentasi Asam Asetat: Melanjutkan fermentasi menggunakan Acetobacter aceti selama 7 hari dalam kondisi aerob hingga menghasilkan vinegar.',
            'Pengujian Karakteristik dan Aktivitas Antibakteri: Melakukan pengukuran pH, skrining fitokimia, serta pengujian aktivitas antibakteri terhadap E. coli dan S. aureus menggunakan metode difusi cakram.',
            'Pengamatan dan Analisis Hasil: Mengukur diameter zona hambat yang terbentuk, mencatat hasil pengujian, dan melakukan analisis data.'
        ],
        'images' => [
            'assets/skripsi/1.jpeg',
            'assets/skripsi/2.jpeg',
            'assets/skripsi/3.jpeg',
            'assets/skripsi/4.jpeg',
            'assets/skripsi/5.jpeg',
            'assets/skripsi/6.jpeg',
            'assets/skripsi/7.jpeg',
            'assets/skripsi/8.jpeg',
            'assets/skripsi/9.jpeg',
            'assets/skripsi/10.jpeg',
            'assets/skripsi/11.jpeg',
            'assets/skripsi/12.jpeg',
        ],
        'svg_configs' => [
            ['label' => '1/3 • FERMENTASI S. CEREVISIAE & A. ACETI', 'c1' => '#064e3b', 'c2' => '#0d9488', 'type' => 'compounding'],
            ['label' => '2/3 • UJI DIFUSI CAKRAM E. COLI & S. AUREUS', 'c1' => '#0e7490', 'c2' => '#10b981', 'type' => 'workshop'],
            ['label' => '3/3 • SKRINING FITOKIMIA & ANALISIS ZONA HAMBAT', 'c1' => '#0f766e', 'c2' => '#06b6d4', 'type' => 'seminar']
        ]
    ],
];

$certificates = [
    [
        'id' => 1,
        'category' => 'klinis',
        'badge' => 'Workshop IAI • Mei 2026',
        'year' => '2026',
        'credentialId' => 'IAI PC Jakarta Barat • 22–25 Mei 2026',
        'title' => 'Workshop Manajemen & Pelayanan Kefarmasian',
        'issuer' => 'Ikatan Apoteker Indonesia (IAI) PC Jakarta Barat & Universitas Esa Unggul',
        'description' => 'Sertifikat partisipasi sebagai Peserta dalam kegiatan Workshop Manajemen & Pelayanan Kefarmasian yang diselenggarakan oleh Ikatan Apoteker Indonesia (IAI) Pengurus Cabang Jakarta Barat bekerja sama dengan Universitas Esa Unggul pada 22, 23, dan 25 Mei 2026.',
        'highlights' => [
            'Mendalami tata kelola manajemen perbekalan farmasi dan standar mutu pelayanan kefarmasian terkini.',
            'Diselenggarakan oleh IAI PC Jakarta Barat bersama Program Studi Farmasi Universitas Esa Unggul.',
            'Memperkuat kesiapan praktik pelayanan obat yang aman, efektif, dan berorientasi pada keselamatan pasien.'
        ],
        'image' => 'assets/sertifikat/1.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT WORKSHOP IAI',
            'issuer' => 'IAI PC Jakarta Barat • Universitas Esa Unggul',
            'subtitle' => 'Workshop Manajemen & Pelayanan Kefarmasian',
            'year' => '2026',
            'c1' => '#064e3b',
            'c2' => '#0d9488'
        ]
    ],
    [
        'id' => 2,
        'category' => 'klinis',
        'badge' => 'Panitia Semnas • SKP IAI',
        'year' => '2024',
        'credentialId' => '99/PSF/SERTIF/FIKES/VII/2024 • SKP IAI: 4730/F.V/REG-KT.03.02/2024',
        'title' => 'Panitia Seminar Nasional Farmasi: Preventing Diabetes Early',
        'issuer' => 'Program Studi Farmasi FIKES — Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Panitia dalam kegiatan Seminar Nasional Farmasi bertema “Healthy Life Choice: Preventing Diabetes Early” yang diselenggarakan oleh Program Studi Farmasi Universitas Esa Unggul pada 18 Juli 2024 (Terakreditasi SKP IAI).',
        'highlights' => [
            'Berkontribusi aktif sebagai panitia pelaksana seminar nasional terakreditasi Ikatan Apoteker Indonesia (IAI).',
            'Mendalami wawasan klinis mengenai pencegahan dini diabetes melitus dan pemilihan gaya hidup sehat.',
            'Mengasah koordinasi tim lintas divisi dan manajemen acara ilmiah kefarmasian.'
        ],
        'image' => 'assets/sertifikat/2.jpeg',
        'svg_config' => [
            'header' => 'SERTIFIKAT PANITIA SEMINAR NASIONAL',
            'issuer' => 'Program Studi Farmasi • Universitas Esa Unggul',
            'subtitle' => 'Healthy Life Choice: Preventing Diabetes Early',
            'year' => '2024',
            'c1' => '#0f766e',
            'c2' => '#0891b2'
        ]
    ],
    [
        'id' => 3,
        'category' => 'klinis',
        'badge' => 'Webinar Farmasi • SKP IAI',
        'year' => '2023',
        'credentialId' => '45/PSF/SERTIF/FIKES/XI/2023 • SKP IAI: Kep-250/SKP/PD.IAI/DKI.JKT/2226/XI/2023',
        'title' => 'Webinar Farmasi: Green Isolate and Extraction',
        'issuer' => 'Program Studi Farmasi FIKES — Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta (2 SKP IAI) dalam kegiatan Webinar Farmasi bertopik “Green Isolate and Extraction: Pengembangan Ekstraksi Hijau & Metode Analisis Senyawa Hasil Isolasi Bahan Alam” pada 25 November 2023.',
        'highlights' => [
            'Mempelajari metode ekstraksi ramah lingkungan (green extraction) untuk bahan alam farmasi.',
            'Memahami teknik pemisahan dan analisis senyawa aktif hasil isolasi bahan alam.',
            'Terakreditasi SKP Ikatan Apoteker Indonesia (IAI) PD DKI Jakarta.'
        ],
        'image' => 'assets/sertifikat/3.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT WEBINAR FARMASI',
            'issuer' => 'Program Studi Farmasi • Universitas Esa Unggul',
            'subtitle' => 'Green Isolate and Extraction (2 SKP IAI)',
            'year' => '2023',
            'c1' => '#047857',
            'c2' => '#10b981'
        ]
    ],
    [
        'id' => 4,
        'category' => 'klinis',
        'badge' => 'Semnas Pharmavaganza • SKP IAI & PAFI',
        'year' => '2023',
        'credentialId' => '21/PSF/FIKES-SEMNAS/VII/2023 • SKP IAI & PAFI DKI Jakarta',
        'title' => 'Seminar Nasional Pharmavaganza 2023: High Cholesterol',
        'issuer' => 'Program Studi Farmasi FIKES — Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta dalam Seminar Nasional Dies Natalis Ke-6 Farmasi Universitas Esa Unggul (Pharmavaganza 2023) bertopik “High Cholesterol: Prevention and Treatment” pada 7 Juli 2023 (Terakreditasi SKP IAI & PAFI).',
        'highlights' => [
            'Mendalami tata laksana terapi farmakologis dan non-farmakologis untuk pencegahan serta pengobatan hiperkolesterolemia.',
            'Terakreditasi 2 SKP IAI (Kep-133/SKP/PD.IAI/DKI.JKT/2226/VII/2023) dan 2 SKP PAFI (01.040/SK.SKP/PAFI/PD.DKI/VII/2023).',
            'Memperkuat pemahaman farmakoterapi klinis penyakit kardiovaskular dan metabolik.'
        ],
        'image' => 'assets/sertifikat/4.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT PHARMAVAGANZA 2023',
            'issuer' => 'Program Studi Farmasi • Universitas Esa Unggul',
            'subtitle' => 'High Cholesterol: Prevention and Treatment',
            'year' => '2023',
            'c1' => '#065f46',
            'c2' => '#06b6d4'
        ]
    ],
    [
        'id' => 5,
        'category' => 'seminar',
        'badge' => 'Webinar Kesehatan • Yapindo',
        'year' => '2023',
        'credentialId' => 'Yapindo Leap Ahead • Virtual Learning',
        'title' => 'Webinar Series ICT Ilmu Kedokteran dan Kesehatan',
        'issuer' => 'Yapindo (Leap Ahead)',
        'description' => 'E-Sertifikat sebagai Peserta Webinar dalam kegiatan Virtual Learning Series ICT Ilmu Kedokteran dan Kesehatan dengan tema “Platform Pembelajaran dan Pelatihan Digital” melalui Zoom Cloud Meeting.',
        'highlights' => [
            'Mengikuti pemanfaatan teknologi informasi dan komunikasi (ICT) untuk pembelajaran serta pelatihan tenaga kesehatan.',
            'Adaptif terhadap pemanfaatan platform digital dalam pengembangan kompetensi kefarmasian.'
        ],
        'image' => 'assets/sertifikat/5.jpg',
        'svg_config' => [
            'header' => 'E-SERTIFIKAT WEBINAR KESEHATAN',
            'issuer' => 'Yapindo — Leap Ahead',
            'subtitle' => 'Series ICT Ilmu Kedokteran dan Kesehatan',
            'year' => '2023',
            'c1' => '#0e7490',
            'c2' => '#14b8a6'
        ]
    ],
    [
        'id' => 6,
        'category' => 'umum',
        'badge' => 'Kepemimpinan Farmasi • ISMAFARSI',
        'year' => '2022',
        'credentialId' => 'LK 1 ISMAFARSI • HMJ Farmasi UEU',
        'title' => 'Latihan Kepemimpinan 1 ISMAFARSI',
        'issuer' => 'HMJ Farmasi Universitas Esa Unggul & ISMAFARSI Jabodelata',
        'description' => 'Sertifikat partisipasi sebagai Peserta dalam acara Latihan Kepemimpinan 1 ISMAFARSI bertema “Membentuk Sikap dan Etika Kepemimpinan Mahasiswa Farmasi yang Responsif dan Kompeten” pada 19–20 September 2022.',
        'highlights' => [
            'Membangun sikap kepemimpinan, etika profesi, dan kepekaan sosial sebagai calon tenaga kefarmasian.',
            'Diselenggarakan oleh Himpunan Mahasiswa Jurusan (HMJ) Farmasi Universitas Esa Unggul bersama Koordinator Wilayah ISMAFARSI Jabodelata.'
        ],
        'image' => 'assets/sertifikat/6.jpeg',
        'svg_config' => [
            'header' => 'LATIHAN KEPEMIMPINAN 1 ISMAFARSI',
            'issuer' => 'HMJ Farmasi UEU • ISMAFARSI Jabodelata',
            'subtitle' => 'Etika Kepemimpinan Mahasiswa Farmasi',
            'year' => '2022',
            'c1' => '#115e59',
            'c2' => '#0d9488'
        ]
    ],
    [
        'id' => 7,
        'category' => 'seminar',
        'badge' => 'Seminar Kewirausahaan • 2023',
        'year' => '2023',
        'credentialId' => 'PAMU UEU • 8 Desember 2023',
        'title' => 'Seminar Kewirausahaan: Membangun Ide Bisnis dari Nol',
        'issuer' => 'PAMU — Universitas Esa Unggul',
        'description' => 'Sertifikat partisipasi dalam Seminar Kewirausahaan bertema “Membangun Ide Bisnis dari Nol” yang diselenggarakan oleh Pusat Aktivitas Mahasiswa dan Umum (PAMU) Universitas Esa Unggul pada 8 Desember 2023.',
        'highlights' => [
            'Mempelajari perencanaan model bisnis, inovasi produk, dan pengelolaan usaha dari tahap awal.',
            'Menunjang wawasan kewirausahaan di bidang pengelolaan apotek maupun produk kesehatan.'
        ],
        'image' => 'assets/sertifikat/7.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT SEMINAR KEWIRAUSAHAAN',
            'issuer' => 'PAMU • Universitas Esa Unggul',
            'subtitle' => 'Membangun Ide Bisnis dari Nol',
            'year' => '2023',
            'c1' => '#0f766e',
            'c2' => '#10b981'
        ]
    ],
    [
        'id' => 8,
        'category' => 'seminar',
        'badge' => 'Kuliah Umum • Oktober 2023',
        'year' => '2023',
        'credentialId' => 'PAMU UEU • 27 Oktober 2023',
        'title' => 'Kuliah Umum Kewirausahaan: Wirausaha Unggul',
        'issuer' => 'PAMU — Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta pada kegiatan Kuliah Umum Kewirausahaan bertema “Membangun dan Mengembangkan Wirausaha Unggul” yang diselenggarakan di Universitas Esa Unggul pada 27 Oktober 2023.',
        'highlights' => [
            'Mengembangkan pola pikir inovatif, kemandirian profesional, dan strategi pengembangan usaha.',
            'Bagian dari rangkaian kegiatan Dies Natalis Universitas Esa Unggul.'
        ],
        'image' => 'assets/sertifikat/8.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT KULIAH UMUM',
            'issuer' => 'PAMU • Universitas Esa Unggul',
            'subtitle' => 'Membangun dan Mengembangkan Wirausaha Unggul',
            'year' => '2023',
            'c1' => '#047857',
            'c2' => '#0891b2'
        ]
    ],
    [
        'id' => 9,
        'category' => 'umum',
        'badge' => 'Pengabdian Masyarakat • 2023',
        'year' => '2023',
        'credentialId' => 'LDK IKMI UEU KHI • Ramadhan 1444 H',
        'title' => 'Kegiatan Sosial Pembagian Takjil Ramadhan 1444 H',
        'issuer' => 'LDK IKMI UEU — Kampus Bekasi',
        'description' => 'Certificate of Participation sebagai Peserta dalam kegiatan sosial pembagian takjil yang diselenggarakan oleh LDK IKMI Universitas Esa Unggul Kampus Bekasi dalam rangkaian acara Bulan Ramadhan 1444 H / 2023 M.',
        'highlights' => [
            'Berpartisipasi aktif dalam kegiatan pengabdian dan kepedulian sosial kepada masyarakat sekitar.',
            'Melatih kerja sama tim dan komunikasi lapangan dalam kegiatan kemahasiswaan.'
        ],
        'image' => 'assets/sertifikat/9.jpg',
        'svg_config' => [
            'header' => 'CERTIFICATE OF PARTICIPATION',
            'issuer' => 'LDK IKMI • Universitas Esa Unggul Bekasi',
            'subtitle' => 'Kegiatan Sosial Ramadhan 1444 H / 2023 M',
            'year' => '2023',
            'c1' => '#065f46',
            'c2' => '#14b8a6'
        ]
    ],
    [
        'id' => 10,
        'category' => 'umum',
        'badge' => 'Pre-University Program • 2022',
        'year' => '2022',
        'credentialId' => 'UEU Pre-University TA 2022/2023 • 26 Juli 2022',
        'title' => 'Pre-University Program: How to Prepare Yourself in Digital World',
        'issuer' => 'Bidang Kemahasiswaan & Alumni — Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta Pre-University Program TA 2022/2023 bertema “How to Prepare Yourself in Digital World” yang diselenggarakan oleh Wakil Rektor Bidang Kemahasiswaan & Alumni Universitas Esa Unggul pada 26 Juli 2022.',
        'highlights' => [
            'Mempersiapkan kesiapan literasi digital, etika profesional, dan adaptasi teknologi di lingkungan akademik maupun dunia kerja.',
            'Pelatihan dibawakan oleh Coach & Trainer Hanif Thamrin, M.A.'
        ],
        'image' => 'assets/sertifikat/10.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT PRE-UNIVERSITY PROGRAM',
            'issuer' => 'Universitas Esa Unggul • TA 2022/2023',
            'subtitle' => 'How to Prepare Yourself in Digital World',
            'year' => '2022',
            'c1' => '#0e7490',
            'c2' => '#06b6d4'
        ]
    ],
    [
        'id' => 11,
        'category' => 'klinis',
        'badge' => 'Training Medis • Juni 2024',
        'year' => '2024',
        'credentialId' => 'Perpustakaan UEU • 7 Juni 2024',
        'title' => 'Training Access Medicine McGraw Hill Medical',
        'issuer' => 'Perpustakaan Universitas Esa Unggul',
        'description' => 'Sertifikat partisipasi sebagai Peserta dalam kegiatan pelatihan “Training Access Medicine McGraw Hill Medical” yang diselenggarakan oleh Perpustakaan Universitas Esa Unggul pada 7 Juni 2024.',
        'highlights' => [
            'Menguasai penelusuran literatur klinis, referensi obat, dan jurnal medis berbasis bukti (evidence-based medicine) melalui platform McGraw Hill Medical.',
            'Mendukung akurasi pencarian informasi obat (PIO) dan referensi farmakoterapi klinis.'
        ],
        'image' => 'assets/sertifikat/11.jpeg',
        'svg_config' => [
            'header' => 'SERTIFIKAT TRAINING LITERATUR MEDIS',
            'issuer' => 'Perpustakaan • Universitas Esa Unggul',
            'subtitle' => 'Access Medicine McGraw Hill Medical',
            'year' => '2024',
            'c1' => '#065f46',
            'c2' => '#0d9488'
        ]
    ],
    [
        'id' => 12,
        'category' => 'umum',
        'badge' => 'Sertifikasi Bahasa • TOEFL PBT',
        'year' => '2023',
        'credentialId' => 'eli-ueu-20220311167 • Skor 470',
        'title' => 'TOEFL PBT Prediction Certificate (Score: 470)',
        'issuer' => 'English Language Institute GMU Indonesia & Universitas Esa Unggul',
        'description' => 'Sertifikat kelulusan tes TOEFL PBT Prediction yang diselenggarakan oleh English Language Institute GMU Indonesia bekerja sama dengan Universitas Esa Unggul pada 1 Februari 2023 dengan perolehan skor 470.',
        'highlights' => [
            'Memiliki kemampuan pemahaman literatur ilmiah, jurnal farmasi internasional, dan monografi obat berbahasa Inggris.',
            'Terverifikasi resmi dengan nomor seri eli-ueu-20220311167.'
        ],
        'image' => 'assets/sertifikat/12.jpg',
        'svg_config' => [
            'header' => 'TOEFL PREDICTION CERTIFICATE',
            'issuer' => 'ELI GMU Indonesia • Universitas Esa Unggul',
            'subtitle' => 'TOEFL PBT Prediction Score: 470',
            'year' => '2023',
            'c1' => '#0e7490',
            'c2' => '#0891b2'
        ]
    ],
    [
        'id' => 13,
        'category' => 'umum',
        'badge' => 'Pelatihan ESQ • 30 Episode',
        'year' => '2023',
        'credentialId' => 'Ruang Pelatihan by ESQ • 300 Menit',
        'title' => 'E-Certificate Pelatihan ESQ: Inner Power',
        'issuer' => 'Ruang Pelatihan by ESQ — Dr. (H.C.) Ary Ginanjar Agustian',
        'description' => 'E-Certificate penyelesaian 30 episode program Ruang Pelatihan by ESQ bertema “Inner Power” dengan total durasi pembelajaran 300 menit.',
        'highlights' => [
            'Membangun kecerdasan emosional, integritas pribadi, dan ketangguhan mental dalam menghadapi tekanan kerja.',
            'Menunjang sikap profesional dan pelayanan empatik di lingkungan rumah sakit.'
        ],
        'image' => 'assets/sertifikat/13.jpg',
        'svg_config' => [
            'header' => 'E-CERTIFICATE RUANG PELATIHAN ESQ',
            'issuer' => 'ESQ Leadership Center',
            'subtitle' => 'Inner Power (30 Episode • 300 Menit)',
            'year' => '2023',
            'c1' => '#047857',
            'c2' => '#10b981'
        ]
    ],
    [
        'id' => 14,
        'category' => 'umum',
        'badge' => 'Pelatihan ESQ • 10 Episode',
        'year' => '2023',
        'credentialId' => 'Ruang Pelatihan by ESQ • 100 Menit',
        'title' => 'E-Certificate Pelatihan ESQ: Outstanding Mentality 1',
        'issuer' => 'Ruang Pelatihan by ESQ — Dr. (H.C.) Ary Ginanjar Agustian',
        'description' => 'E-Certificate penyelesaian 10 episode program Ruang Pelatihan by ESQ bertema “Outstanding Mentality 1” dengan total durasi pembelajaran 100 menit.',
        'highlights' => [
            'Membentuk mentalitas unggul, proaktif, dan berorientasi pada kualitas hasil kerja.',
            'Memperkuat etos kerja disiplin dan tanggung jawab tinggi.'
        ],
        'image' => 'assets/sertifikat/14.jpg',
        'svg_config' => [
            'header' => 'E-CERTIFICATE RUANG PELATIHAN ESQ',
            'issuer' => 'ESQ Leadership Center',
            'subtitle' => 'Outstanding Mentality 1 (10 Episode)',
            'year' => '2023',
            'c1' => '#115e59',
            'c2' => '#14b8a6'
        ]
    ],
    [
        'id' => 15,
        'category' => 'seminar',
        'badge' => 'Career Development • Maret 2023',
        'year' => '2023',
        'credentialId' => 'UEU Career Webinar • 9 Maret 2023',
        'title' => 'Webinar Pengembangan Diri: How to Learn Anything',
        'issuer' => 'Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta dalam webinar bertema “How to Learn Anything: Don\'t be Irrelevant” bersama Caecilia Marshela Sutanto, S.Psi (Senior HRBP Manager Kredit Pintar Indonesia) pada 9 Maret 2023.',
        'highlights' => [
            'Mengasah kemampuan belajar cepat (agile learning) dalam memahami prosedur baru dan perkembangan ilmu kefarmasian.',
            'Memahami kesiapan kompetensi yang dibutuhkan oleh rekruter dan HRD profesional.'
        ],
        'image' => 'assets/sertifikat/15.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT PENGEMBANGAN DIRI',
            'issuer' => 'Universitas Esa Unggul',
            'subtitle' => 'How to Learn Anything: Don\'t be Irrelevant',
            'year' => '2023',
            'c1' => '#0f766e',
            'c2' => '#06b6d4'
        ]
    ],
    [
        'id' => 16,
        'category' => 'seminar',
        'badge' => 'Networking & Karier • Maret 2023',
        'year' => '2023',
        'credentialId' => 'UEU Career Webinar • 3 Maret 2023',
        'title' => 'Webinar: Networking — Why It Matters and How To Do It Better',
        'issuer' => 'Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta dalam webinar bertema “Networking: Why It Matters and How To Do It Better” bersama Trio Danito (MNC Bank Customer Experience Manager) pada 3 Maret 2023.',
        'highlights' => [
            'Membangun jejaring komunikasi profesional lintas profesi dan berorientasi pada pelayanan prima (customer experience).',
            'Mendukung keterampilan koordinasi dengan sesama tenaga kesehatan di lingkungan kerja.'
        ],
        'image' => 'assets/sertifikat/16.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT WEBINAR PROFESIONAL',
            'issuer' => 'Universitas Esa Unggul',
            'subtitle' => 'Networking: Why It Matters & How To Do It Better',
            'year' => '2023',
            'c1' => '#064e3b',
            'c2' => '#0d9488'
        ]
    ],
    [
        'id' => 17,
        'category' => 'seminar',
        'badge' => 'Public Speaking • Maret 2023',
        'year' => '2023',
        'credentialId' => 'UEU Communication Webinar • 1 Maret 2023',
        'title' => 'Webinar: How To Speak So That People Want To Listen',
        'issuer' => 'Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta dalam webinar bertema “How To Speak So That People Want To Listen” bersama Ahsanul Bisri, S.Ag (Public Speaking Mentor) pada 1 Maret 2023.',
        'highlights' => [
            'Meningkatkan teknik komunikasi verbal yang jelas, terstruktur, dan persuasif.',
            'Sangat relevan untuk penyampaian informasi penggunaan obat (PIO) dan edukasi kepada pasien.'
        ],
        'image' => 'assets/sertifikat/17.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT PUBLIC SPEAKING',
            'issuer' => 'Universitas Esa Unggul',
            'subtitle' => 'How To Speak So That People Want To Listen',
            'year' => '2023',
            'c1' => '#0e7490',
            'c2' => '#10b981'
        ]
    ],
    [
        'id' => 18,
        'category' => 'seminar',
        'badge' => 'Seminar Kewirausahaan • Oktober 2023',
        'year' => '2023',
        'credentialId' => 'LKKPK UEU • 6 Oktober 2023',
        'title' => 'Seminar Kewirausahaan: Sukses Berwirausaha Dengan Waralaba',
        'issuer' => 'LKKPK — Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Peserta dalam Seminar Kewirausahaan bertema “Sukses Berwirausaha Dengan Waralaba” yang diselenggarakan oleh LKKPK Universitas Esa Unggul pada 6 Oktober 2023.',
        'highlights' => [
            'Memahami sistem operasional standar dan manajemen bisnis berbasis waralaba (franchise).',
            'Menambah wawasan terkait pengelolaan jaringan ritel farmasi atau apotek waralaba.'
        ],
        'image' => 'assets/sertifikat/18.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT SEMINAR KEWIRAUSAHAAN',
            'issuer' => 'LKKPK • Universitas Esa Unggul',
            'subtitle' => 'Sukses Berwirausaha Dengan Waralaba',
            'year' => '2023',
            'c1' => '#047857',
            'c2' => '#0891b2'
        ]
    ],
    [
        'id' => 19,
        'category' => 'umum',
        'badge' => 'Literasi Digital Nasional • Kominfo',
        'year' => '2021',
        'credentialId' => '9570589/6-14461/LITDIG/2021 • 14 Oktober 2021',
        'title' => 'Literasi Digital Nasional: Indonesia Makin Cakap Digital',
        'issuer' => 'Kementerian Komunikasi dan Informatika RI & Siberkreasi',
        'description' => 'Sertifikat partisipasi sebagai Peserta dalam kegiatan Literasi Digital Nasional “Untuk Indonesia #MakinCakapDigital” berdurasi 3 Jam Pelajaran yang diselenggarakan oleh Kemenkominfo RI dan Siberkreasi pada 14 Oktober 2021.',
        'highlights' => [
            'Menguasai etika digital, keamanan data, dan kecakapan pemanfaatan teknologi informasi secara bertanggung jawab.',
            'Mendukung ketelitian dalam pengoperasian sistem informasi manajemen farmasi dan pencatatan digital.'
        ],
        'image' => 'assets/sertifikat/19.jpg',
        'svg_config' => [
            'header' => 'SERTIFIKAT LITERASI DIGITAL NASIONAL',
            'issuer' => 'Kemenkominfo RI • Siberkreasi',
            'subtitle' => 'Untuk Indonesia #MakinCakapDigital',
            'year' => '2021',
            'c1' => '#065f46',
            'c2' => '#06b6d4'
        ]
    ],
    [
        'id' => 20,
        'category' => 'klinis',
        'badge' => 'Panitia Webinar & Workshop • SKP IAI',
        'year' => '2023',
        'credentialId' => '06/PSF/SERTIF/FIKES/VIII/2023 • SKP IAI: Kep-57/SKP/PD.IAI/DKI.JKT/2226/VII/2023',
        'title' => 'Panitia Webinar & Workshop: The Importance Of Communication In Pharmacy Service',
        'issuer' => 'Program Studi Farmasi FIKES — Universitas Esa Unggul',
        'description' => 'Sertifikat sebagai Panitia dalam kegiatan Webinar dan Workshop bertema “The Importance Of Communication In Pharmacy Service” yang diselenggarakan oleh Program Studi Farmasi Universitas Esa Unggul pada 5 Agustus 2023 (Terakreditasi SKP IAI).',
        'highlights' => [
            'Berkontribusi aktif sebagai panitia pelaksana kegiatan ilmiah kefarmasian yang terakreditasi Ikatan Apoteker Indonesia (IAI).',
            'Mendalami pentingnya komunikasi terapeutik yang efektif dan empatik dalam pelayanan informasi obat (PIO) kepada pasien.',
            'Melatih koordinasi tim serta pengelolaan teknis acara webinar dan workshop.'
        ],
        'image' => 'assets/sertifikat/20.jpeg',
        'svg_config' => [
            'header' => 'SERTIFIKAT PANITIA WEBINAR & WORKSHOP',
            'issuer' => 'Program Studi Farmasi • Universitas Esa Unggul',
            'subtitle' => 'The Importance Of Communication In Pharmacy Service',
            'year' => '2023',
            'c1' => '#047857',
            'c2' => '#06b6d4'
        ]
    ]
];

$educations = [
    ['period' => '2022 – 2026', 'institution' => 'Universitas Esa Unggul', 'major' => 'Program Studi S1 Farmasi', 'level' => 'Sarjana Farmasi', 'highlight' => true],
    ['period' => '2019 – 2022', 'institution' => 'SMA Negeri 6 Bekasi', 'major' => 'Jurusan Ilmu Pengetahuan Alam (IPA)', 'level' => 'Pendidikan Menengah Atas', 'highlight' => false],
    ['period' => '2016 – 2019', 'institution' => 'SMP Negeri 9 Bekasi', 'major' => 'Pendidikan Menengah Pertama', 'level' => '', 'highlight' => false],
    ['period' => '2010 – 2016', 'institution' => 'SD Negeri Jatiasih X', 'major' => 'Pendidikan Dasar', 'level' => '', 'highlight' => false]
];

$skills = [
    ['category' => 'hard', 'icon' => 'pipette', 'title' => 'Dispensing dan Peracikan Obat', 'desc' => 'Penghitungan dosis akurat, pencampuran, dan pengemasan sediaan racikan sesuai resep dokter.'],
    ['category' => 'hard', 'icon' => 'flask-conical', 'title' => 'Formulasi & Evaluasi Sediaan Farmasi', 'desc' => 'Pembuatan sediaan salep, pasta, krim, gel, suspensi, emulsi, parfum serta uji mutu fisik sediaan.'],
    ['category' => 'hard', 'icon' => 'pills', 'title' => 'Penyiapan Obat', 'desc' => 'Pengambilan, pengecekan etiket, dan penyiapan sediaan farmasi sesuai kebutuhan pelayanan.'],
    ['category' => 'hard', 'icon' => 'boxes', 'title' => 'Pengelolaan Persediaan Obat', 'desc' => 'Pemantauan ketersediaan obat, masa kedaluwarsa (FEFO/FIFO), dan kontrol mutu perbekalan.'],
    ['category' => 'hard', 'icon' => 'archive', 'title' => 'Penataan dan Penyimpanan Obat', 'desc' => 'Klasifikasi berdasarkan bentuk sediaan, alfabetis, stabilitas suhu, dan pelabelan LASA/High Alert.'],
    ['category' => 'hard', 'icon' => 'heart-pulse', 'title' => 'Pelayanan Kefarmasian', 'desc' => 'Pelaksanaan pelayanan obat di rumah sakit yang berorientasi pada keselamatan pasien (Patient Safety).'],
    ['category' => 'hard', 'icon' => 'clipboard-list', 'title' => 'Pencatatan dan Pengelolaan Stok Obat', 'desc' => 'Dokumentasi kartu stok, mutasi barang masuk/keluar, dan pelaporan logistik farmasi.'],
    ['category' => 'hard', 'icon' => 'file-spreadsheet', 'title' => 'Microsoft Office', 'desc' => 'Pengolahan data inventaris obat (Excel), penyusunan laporan (Word), dan presentasi (PowerPoint).'],
    ['category' => 'soft', 'icon' => 'messages-square', 'title' => 'Komunikasi Efektif', 'desc' => 'Menyampaikan informasi secara jelas, empatik, dan profesional kepada rekan sejawat maupun pasien.'],
    ['category' => 'soft', 'icon' => 'clock', 'title' => 'Manajemen Waktu', 'desc' => 'Mampu memprioritaskan tugas pelayanan resep dan administrasi secara efisien dan tepat waktu.'],
    ['category' => 'soft', 'icon' => 'users-round', 'title' => 'Kerja Sama Tim & Individu', 'desc' => 'Mampu bekerja dalam tim instalasi farmasi maupun individu dengan baik dan konsisten.'],
    ['category' => 'soft', 'icon' => 'badge-check', 'title' => 'Tanggung Jawab', 'desc' => 'Menjunjung tinggi etika profesi farmasi, integritas kerja, dan ketelitian dalam setiap tindakan.'],
    ['category' => 'soft', 'icon' => 'refresh-cw', 'title' => 'Adaptif dan Fleksibilitas', 'desc' => 'Cepat beradaptasi dengan alur sistem pelayanan rumah sakit maupun dinamika beban kerja.']
];

$hard_count = count(array_filter($skills, fn($s) => $s['category'] === 'hard'));
$soft_count = count(array_filter($skills, fn($s) => $s['category'] === 'soft'));

// Handler Form Kontak
$form_submitted = false;
$sender_name = '';
$sender_inst = '';
$sender_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name = trim($_POST['nama'] ?? '');
    $sender_inst = trim($_POST['instansi'] ?? '');
    $sender_msg  = trim($_POST['pesan'] ?? '');
    if ($sender_name !== '' && $sender_msg !== '') {
        $form_submitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['name']) ?> | Portofolio Farmasi & Pelayanan Kefarmasian</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter, Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        emeraldmed: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        tealmed: {
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        },
                        cyanmed: {
                            400: '#22d3ee',
                            500: '#06b6d4',
                            600: '#0891b2',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #f8fafc;
            background-image: radial-gradient(rgba(15, 118, 110, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        .bg-pharmacy-hero {
            background: linear-gradient(135deg, #064e3b 0%, #0f766e 55%, #0e7490 100%);
            position: relative;
        }

        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: all 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes floatCapsuleSlow {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
            33% { transform: translate3d(14px, -20px, 0) rotate(12deg); }
            66% { transform: translate3d(-12px, -10px, 0) rotate(-8deg); }
        }

        @keyframes floatCapsuleReverse {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
            50% { transform: translate3d(-16px, -22px, 0) rotate(-16deg); }
        }

        @keyframes spinMolecule {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.05); }
            100% { transform: rotate(360deg) scale(1); }
        }

        @keyframes ecgPulse {
            0% { stroke-dashoffset: 320; }
            100% { stroke-dashoffset: 0; }
        }

        .anim-float-1 { animation: floatCapsuleSlow 9s ease-in-out infinite; }
        .anim-float-2 { animation: floatCapsuleReverse 11s ease-in-out infinite; }
        .anim-float-3 { animation: floatCapsuleSlow 13s ease-in-out infinite 1.5s; }
        .anim-spin-slow { animation: spinMolecule 28s linear infinite; }
        .ecg-line {
            stroke-dasharray: 320;
            stroke-dashoffset: 320;
            animation: ecgPulse 3.5s linear infinite;
        }

        .showcase-card {
            background-color: #ffffff;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, border-color 0.35s ease;
        }
        .showcase-card:hover {
            transform: translateY(-6px);
            border-color: rgba(13, 148, 136, 0.45);
            box-shadow: 0 20px 35px -12px rgba(6, 78, 59, 0.14), 0 4px 12px -2px rgba(6, 182, 212, 0.08);
        }

        .exp-slider-track {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.42s cubic-bezier(0.25, 1, 0.5, 1);
            touch-action: pan-y;
        }
        .exp-slide {
            flex: 0 0 100%;
            width: 100%;
            height: 100%;
        }

        @media print {
            body {
                background: white !important;
                background-image: none !important;
                color: #0f172a !important;
                font-size: 10pt;
            }
            .no-print { display: none !important; }
            .reveal { opacity: 1 !important; transform: none !important; }
            .bg-pharmacy-hero {
                background: #064e3b !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .showcase-card {
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body class="text-slate-700 font-sans antialiased selection:bg-tealmed-600 selection:text-white overflow-x-hidden flex flex-col min-h-screen">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2 pointer-events-none no-print"></div>

    <!-- ===================================================================== -->
    <!-- NAVIGASI UTAMA                                                        -->
    <!-- ===================================================================== -->
    <header id="navbar" class="fixed top-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-xl border-b border-slate-200/80 transition-all duration-300 no-print">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <a href="#beranda" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emeraldmed-700 to-cyanmed-600 flex items-center justify-center text-white shadow-md shadow-tealmed-700/20 group-hover:scale-105 transition-transform">
                        <i data-lucide="pill" class="w-5 h-5 stroke-[2.3]"></i>
                    </div>
                    <div>
                        <span class="font-display font-bold text-slate-900 text-lg tracking-tight block leading-none">Selviana Aprilia, <span class="text-tealmed-700">S.Farm</span></span>
                        <span class="font-mono text-[10px] font-semibold text-tealmed-600 tracking-wider uppercase">Clinical Pharmacy</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1.5">
                    <a href="#tentang" class="nav-link px-3.5 py-2 rounded-lg text-sm text-slate-600 hover:text-tealmed-700 hover:bg-emeraldmed-50/60 font-medium transition-colors">Tentang</a>
                    <a href="#pengalaman" class="nav-link px-3.5 py-2 rounded-lg text-sm text-slate-600 hover:text-tealmed-700 hover:bg-emeraldmed-50/60 font-medium transition-colors">Pengalaman</a>
                    <a href="#sertifikat" class="nav-link px-3.5 py-2 rounded-lg text-sm text-slate-600 hover:text-tealmed-700 hover:bg-emeraldmed-50/60 font-medium transition-colors">Sertifikat</a>
                    <a href="#pendidikan" class="nav-link px-3.5 py-2 rounded-lg text-sm text-slate-600 hover:text-tealmed-700 hover:bg-emeraldmed-50/60 font-medium transition-colors">Pendidikan</a>
                    <a href="#kemampuan" class="nav-link px-3.5 py-2 rounded-lg text-sm text-slate-600 hover:text-tealmed-700 hover:bg-emeraldmed-50/60 font-medium transition-colors">Kemampuan</a>
                    <a href="#kontak" class="nav-link px-3.5 py-2 rounded-lg text-sm text-slate-600 hover:text-tealmed-700 hover:bg-emeraldmed-50/60 font-medium transition-colors">Kontak</a>
                </nav>

                    <button id="mobile-menu-btn" class="lg:hidden p-2.5 rounded-xl text-slate-600 hover:text-tealmed-700 hover:bg-emeraldmed-50 focus:outline-none" aria-label="Buka Menu">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white/95 backdrop-blur-xl border-b border-slate-200 px-4 pt-2 pb-4 space-y-1 shadow-xl">
            <a href="#beranda" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-bold bg-emeraldmed-50 text-tealmed-700">Beranda</a>
            <a href="#tentang" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-emeraldmed-50 hover:text-tealmed-700">Tentang</a>
            <a href="#pengalaman" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-emeraldmed-50 hover:text-tealmed-700">Pengalaman</a>
            <a href="#sertifikat" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-emeraldmed-50 hover:text-tealmed-700">Sertifikat</a>
            <a href="#pendidikan" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-emeraldmed-50 hover:text-tealmed-700">Pendidikan</a>
            <a href="#kemampuan" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-emeraldmed-50 hover:text-tealmed-700">Kemampuan</a>
            <a href="#kontak" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-emeraldmed-50 hover:text-tealmed-700">Kontak</a>
        </div>
    </header>

    <!-- ===================================================================== -->
    <!-- 1. HERO SECTION (BERANDA)                                             -->
    <!-- ===================================================================== -->
    <section id="beranda" class="pt-28 pb-16 sm:pt-36 sm:pb-24 bg-pharmacy-hero text-white relative overflow-hidden">
        <!-- Layer Animasi Partikel Obat -->
        <div id="pharmacy-particles-layer" class="absolute inset-0 pointer-events-none overflow-hidden no-print" aria-hidden="true">
            <div class="parallax-el anim-float-1 absolute top-24 left-[5%] sm:left-[7%] opacity-25" data-speed="0.04">
                <svg width="68" height="68" viewBox="0 0 80 80" fill="none">
                    <g transform="rotate(-35 40 40)">
                        <rect x="24" y="10" width="32" height="60" rx="16" stroke="#a7f3d0" stroke-width="2.5" fill="rgba(255,255,255,0.1)"/>
                        <path d="M24 40H56V54C56 62.8366 48.8366 70 40 70C31.1634 70 24 62.8366 24 54V40Z" fill="#6ee7b7"/>
                        <line x1="31" y1="20" x2="31" y2="33" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                    </g>
                </svg>
            </div>
            <div class="parallax-el anim-spin-slow absolute top-24 right-[4%] sm:right-[9%] opacity-20" data-speed="-0.03">
                <svg width="115" height="115" viewBox="0 0 120 120" fill="none">
                    <polygon points="60,20 95,40 95,80 60,100 25,80 25,40" stroke="#a5f3fc" stroke-width="2" fill="none"/>
                    <polygon points="60,30 86,45 86,75 60,90 34,75 34,45" stroke="#a7f3d0" stroke-width="1.5" stroke-dasharray="4 4" fill="none"/>
                    <circle cx="60" cy="5" r="4" fill="#a5f3fc"/>
                    <circle cx="110" cy="31" r="4" fill="#6ee7b7"/>
                </svg>
            </div>
            <div class="parallax-el anim-float-2 absolute bottom-14 left-[12%] sm:left-[28%] opacity-20" data-speed="0.05">
                <svg width="56" height="56" viewBox="0 0 64 64" fill="none">
                    <circle cx="32" cy="32" r="24" fill="rgba(255,255,255,0.12)" stroke="#a7f3d0" stroke-width="2.5"/>
                    <line x1="15" y1="32" x2="49" y2="32" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="parallax-el anim-float-3 absolute bottom-12 right-[8%] sm:right-[13%] opacity-20" data-speed="-0.04">
                <svg width="64" height="64" viewBox="0 0 72 72" fill="none">
                    <rect x="26" y="10" width="20" height="8" rx="2" fill="#6ee7b7"/>
                    <path d="M22 22C22 19.7909 23.7909 18 26 18H46C48.2091 18 50 19.7909 50 22V56C50 60.4183 46.4183 64 42 64H30C25.5817 64 22 60.4183 22 56V22Z" fill="rgba(255,255,255,0.12)" stroke="#a7f3d0" stroke-width="2.2"/>
                    <path d="M36 35V47M30 41H42" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-14">
                <!-- Kolom Foto Profil -->
                <div class="flex-shrink-0 flex flex-col items-center">
                    <div class="relative group">
                        <div class="absolute -inset-2 bg-gradient-to-tr from-emeraldmed-200 via-white to-cyanmed-400 rounded-3xl blur-md opacity-30 group-hover:opacity-55 transition duration-500 no-print"></div>
                        <div class="relative w-52 h-64 sm:w-60 sm:h-72 rounded-2xl overflow-hidden bg-red-700 border-4 border-white/90 shadow-2xl">
                            <img id="profile-photo" src="<?= htmlspecialchars($profile['photo']) ?>" alt="Pas Foto <?= htmlspecialchars($profile['name']) ?>" class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="absolute -bottom-3.5 left-1/2 -translate-x-1/2 bg-white px-4 py-1.5 rounded-full shadow-lg border border-emeraldmed-100 flex items-center gap-2 whitespace-nowrap">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emeraldmed-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emeraldmed-500"></span>
                            </span>
                            <span class="text-xs font-bold text-slate-800"><?= htmlspecialchars($profile['status']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Informasi Utama -->
                <div class="flex-1 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-emeraldmed-100 font-mono text-xs font-semibold mb-4">
                        <i data-lucide="activity" class="w-4 h-4 text-cyanmed-400"></i>
                        <span><?= htmlspecialchars($profile['badge']) ?></span>
                        <svg class="w-12 h-4 text-emeraldmed-200 hidden sm:inline" viewBox="0 0 80 24" fill="none">
                            <path class="ecg-line" d="M0 12 H20 L26 4 L34 20 L40 8 L45 12 H80" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl lg:text-[3.4rem] font-extrabold text-white tracking-tight mb-3 leading-tight">
                        <?= htmlspecialchars($profile['name']) ?>
                    </h1>
                    
                    <p class="text-base sm:text-xl font-semibold text-emeraldmed-100 mb-5">
                        <?= htmlspecialchars($profile['title']) ?> <span class="text-emeraldmed-200/70 mx-1.5 hidden sm:inline">|</span><br class="sm:hidden"> <?= htmlspecialchars($profile['subtitle']) ?>
                    </p>

                    <p class="text-emeraldmed-50/90 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto lg:mx-0 mb-7">
                        <?= htmlspecialchars($profile['hero_summary']) ?>
                    </p>

                    <!-- Quick Action Buttons -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 mb-7 no-print">
                        <a href="https://wa.me/<?= $profile['whatsapp'] ?>?text=Halo%20Selviana%20Aprilia,%20saya%20tertarik%20dengan%20portofolio%20kefarmasian%20Anda." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-emeraldmed-50 text-emeraldmed-900 text-sm font-bold shadow-lg transition-all hover:-translate-y-0.5">
                            <i data-lucide="message-circle" class="w-4 h-4 text-emeraldmed-600 stroke-[2.3]"></i>
                            <span>Hubungi via WhatsApp</span>
                        </a>
                        
                        <a href="#pengalaman" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/30 backdrop-blur-sm text-sm font-semibold transition-all hover:-translate-y-0.5">
                            <i data-lucide="briefcase-medical" class="w-4 h-4 text-cyanmed-400"></i>
                            <span>Lihat Pengalaman Kefarmasian</span>
                        </a>
                    </div>

                    <!-- Baris Kontak Cepat -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-5 border-t border-white/20 text-left">
                        <div class="bg-white/10 backdrop-blur-md flex items-center justify-between p-3 rounded-xl border border-white/20">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-white/15 text-emeraldmed-200 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                </div>
                                <div class="truncate">
                                    <p class="text-[11px] text-emeraldmed-100/80 font-medium">Telepon / WA</p>
                                    <p class="text-xs sm:text-sm font-bold text-white truncate"><?= htmlspecialchars($profile['phone']) ?></p>
                                </div>
                            </div>
                            <button onclick="copyText('<?= $profile['phone'] ?>', 'Nomor telepon')" class="p-2 text-emeraldmed-100 hover:text-white hover:bg-white/15 rounded-lg transition-colors cursor-pointer no-print" title="Salin Nomor">
                                <i data-lucide="copy" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md flex items-center justify-between p-3 rounded-xl border border-white/20">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-white/15 text-emeraldmed-200 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="mail" class="w-4 h-4"></i>
                                </div>
                                <div class="truncate">
                                    <p class="text-[11px] text-emeraldmed-100/80 font-medium">Email</p>
                                    <p class="text-xs sm:text-sm font-bold text-white truncate"><?= htmlspecialchars($profile['email']) ?></p>
                                </div>
                            </div>
                            <button onclick="copyText('<?= $profile['email'] ?>', 'Alamat email')" class="p-2 text-emeraldmed-100 hover:text-white hover:bg-white/15 rounded-lg transition-colors cursor-pointer no-print" title="Salin Email">
                                <i data-lucide="copy" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md flex items-center gap-2.5 p-3 rounded-xl border border-white/20">
                            <div class="w-8 h-8 rounded-lg bg-white/15 text-emeraldmed-200 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-emeraldmed-100/80 font-medium">Domisili</p>
                                <p class="text-xs sm:text-sm font-bold text-white truncate"><?= htmlspecialchars($profile['city']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 space-y-20 sm:space-y-24">

        <!-- ===================================================================== -->
        <!-- 2. SECTION TENTANG SAYA                                               -->
        <!-- ===================================================================== -->
        <section id="tentang" class="scroll-mt-24 reveal">
            <div class="mb-6">
                <span class="font-mono text-xs font-bold tracking-widest uppercase text-tealmed-700 block mb-1.5">PROFIL LULUSAN S1 FARMASI</span>
                <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900">Tentang Saya & Komitmen Pelayanan</h2>
            </div>

            <div class="bg-white rounded-3xl p-6 sm:p-8 lg:p-10 border border-slate-200/90 shadow-sm">
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed mb-8">
                    <?= $profile['about_text'] ?>
                </p>

                <!-- 3 Pilar Nilai Utama -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="p-5 rounded-2xl bg-emeraldmed-50/70 border border-emeraldmed-200/80 hover:border-tealmed-600/50 transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-tealmed-700 text-white flex items-center justify-center mb-3 shadow-sm">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-display font-bold text-slate-900 mb-1.5">Keamanan & Ketepatan</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Menerapkan prinsip ketelitian tinggi dalam penghitungan dosis, peracikan, dan verifikasi sediaan obat.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-cyan-50/70 border border-cyan-200/80 hover:border-cyanmed-600/50 transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-cyanmed-600 text-white flex items-center justify-center mb-3 shadow-sm">
                            <i data-lucide="package-check" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-display font-bold text-slate-900 mb-1.5">Manajemen Inventaris</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Terampil dalam penataan penyimpanan obat, pencatatan stok (FEFO/FIFO), dan pengorganisasian perbekalan farmasi.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-emeraldmed-50/70 border border-emeraldmed-200/80 hover:border-tealmed-600/50 transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-emeraldmed-700 text-white flex items-center justify-center mb-3 shadow-sm">
                            <i data-lucide="heart-handshake" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-display font-bold text-slate-900 mb-1.5">Pelayanan Kolaboratif</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Komunikatif dan adaptif dalam bekerja sama dengan apoteker maupun tenaga kesehatan rumah sakit lainnya.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 3. SECTION PENGALAMAN KEFARMASIAN & PRAKTIKUM FORMULASI               -->
        <!-- ===================================================================== -->
        <section id="pengalaman" class="scroll-mt-24 reveal">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-9">
                <div>
                    <span class="font-mono text-xs font-bold tracking-widest uppercase text-tealmed-700 block mb-2">
                        REKAM JEJAK & DOKUMENTASI SLIDER
                    </span>
                    <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Pengalaman Kefarmasian & Praktikum
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                        Geser gambar atau klik panah pada setiap kartu, lalu klik "Lihat Detail" untuk melihat prosedur lengkapnya.
                    </p>
                </div>

                <!-- Filter Kategori -->
                <div class="flex flex-wrap items-center gap-2 no-print" role="tablist">
                    <button type="button" onclick="filterExperiences('all')" data-exp-filter="all" class="exp-filter-btn active px-4 py-2 rounded-full font-mono text-xs font-bold bg-tealmed-700 text-white shadow-md shadow-tealmed-700/20 transition-all cursor-pointer">
                        Semua (<?= count($experiences) ?>)
                    </button>
                    <button type="button" onclick="filterExperiences('pelayanan')" data-exp-filter="pelayanan" class="exp-filter-btn px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Pelayanan RS
                    </button>
                    <button type="button" onclick="filterExperiences('praktikum')" data-exp-filter="praktikum" class="exp-filter-btn px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Praktikum Formulasi
                    </button>
                    <button type="button" onclick="filterExperiences('riset')" data-exp-filter="organisasi" class="exp-filter-btn px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Penelitian Skripsi
                    </button>
                </div>
            </div>

            <!-- Grid Kartu Pengalaman Kefarmasian -->
            <div id="experiences-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
        </section>

        <!-- ===================================================================== -->
        <!-- 4. SECTION SERTIFIKAT & ACHIEVEMENT                                   -->
        <!-- ===================================================================== -->
        <section id="sertifikat" class="scroll-mt-24 reveal">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-9">
                <div>
                    <span class="font-mono text-xs font-bold tracking-widest uppercase text-tealmed-700 block mb-2">
                        LISENSI, SERTIFIKASI & PENGHARGAAN
                    </span>
                    <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Sertifikat & Achievement
                    </h2>
                </div>

                <!-- Filter Kategori Sertifikat -->
                <div class="flex flex-wrap items-center gap-2 no-print" role="tablist">
                    <button type="button" onclick="filterCertificates('all')" data-cert-filter="all" class="cert-filter-btn active px-4 py-2 rounded-full font-mono text-xs font-bold bg-tealmed-700 text-white shadow-md shadow-tealmed-700/20 transition-all cursor-pointer">
                        Semua (<?= count($certificates) ?>)
                    </button>
                    <button type="button" onclick="filterCertificates('klinis')" data-cert-filter="klinis" class="cert-filter-btn px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Klinis & Kefarmasian
                    </button>
                    <button type="button" onclick="filterCertificates('seminar')" data-cert-filter="seminar" class="cert-filter-btn px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Seminar & Webinar
                    </button>
                    <button type="button" onclick="filterCertificates('umum')" data-cert-filter="umum" class="cert-filter-btn px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Kepemimpinan & Umum
                    </button>
                </div>
            </div>

            <!-- Grid Kartu Sertifikat & Achievement -->
            <div id="certificates-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6"></div>
        </section>

        <!-- ===================================================================== -->
        <!-- 5. SECTION RIWAYAT PENDIDIKAN                                         -->
        <!-- ===================================================================== -->
        <section id="pendidikan" class="scroll-mt-24 reveal">
            <div class="mb-6">
                <span class="font-mono text-xs font-bold tracking-widest uppercase text-tealmed-700 block mb-1.5">LATAR BELAKANG AKADEMIK</span>
                <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900">Riwayat Pendidikan</h2>
            </div>

            <div class="bg-white rounded-3xl p-6 sm:p-8 lg:p-10 border border-slate-200/90 shadow-sm">
                <div class="relative border-l-2 border-emeraldmed-200 ml-3 sm:ml-5 space-y-8 py-2">
                    <?php foreach ($educations as $edu): ?>
                        <?php if ($edu['highlight']): ?>
                            <div class="relative pl-7 sm:pl-9 group">
                                <span class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-tealmed-700 border-4 border-emeraldmed-50 shadow-sm group-hover:scale-110 transition-transform"></span>
                                <div class="p-5 rounded-2xl bg-emeraldmed-50/70 border border-emeraldmed-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="inline-flex items-center gap-2 font-mono text-xs font-bold text-tealmed-700 bg-white px-3 py-1 rounded-full border border-emeraldmed-200 mb-2">
                                            <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i>
                                            <span><?= htmlspecialchars($edu['period']) ?></span>
                                        </div>
                                        <h3 class="font-display font-bold text-slate-900 text-lg sm:text-xl"><?= htmlspecialchars($edu['institution']) ?></h3>
                                        <p class="text-sm sm:text-base font-semibold text-tealmed-700 mt-0.5"><?= htmlspecialchars($edu['major']) ?></p>
                                    </div>
                                    <?php if (!empty($edu['level'])): ?>
                                        <span class="self-start sm:self-center px-3.5 py-1.5 rounded-xl bg-tealmed-700 text-white font-mono text-xs font-semibold">
                                            <?= htmlspecialchars($edu['level']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="relative pl-7 sm:pl-9 group">
                                <span class="absolute -left-[11px] top-1.5 w-5 h-5 rounded-full <?= !empty($edu['level']) ? 'bg-cyanmed-600' : 'bg-slate-400' ?> border-4 border-white shadow-sm group-hover:scale-110 transition-transform"></span>
                                <div class="p-5 rounded-2xl bg-slate-50/90 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-xs font-bold <?= !empty($edu['level']) ? 'text-cyanmed-700' : 'text-slate-500' ?> block mb-1"><?= htmlspecialchars($edu['period']) ?></span>
                                        <h3 class="font-display font-bold text-slate-900 text-base sm:text-lg"><?= htmlspecialchars($edu['institution']) ?></h3>
                                        <p class="text-sm text-slate-600 mt-0.5"><?= htmlspecialchars($edu['major']) ?></p>
                                    </div>
                                    <?php if (!empty($edu['level'])): ?>
                                        <span class="self-start sm:self-center px-3 py-1 rounded-lg bg-white text-slate-600 border border-slate-200 font-mono text-xs">
                                            <?= htmlspecialchars($edu['level']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 6. SECTION KEMAMPUAN & KEAHLIAN                                       -->
        <!-- ===================================================================== -->
        <section id="kemampuan" class="scroll-mt-24 reveal">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="font-mono text-xs font-bold tracking-widest uppercase text-tealmed-700 block mb-1.5">KOMPETENSI FARMASI & INTERPERSONAL</span>
                    <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900">Kemampuan & Keahlian</h2>
                </div>

                <!-- Tab Filter Interaktif -->
                <div class="flex flex-wrap items-center gap-2 no-print" role="tablist">
                    <button type="button" onclick="filterSkills('all')" data-filter="all" class="skill-tab active px-4 py-2 rounded-full font-mono text-xs font-bold bg-tealmed-700 text-white shadow-md shadow-tealmed-700/20 transition-all cursor-pointer">
                        Semua (<?= count($skills) ?>)
                    </button>
                    <button type="button" onclick="filterSkills('hard')" data-filter="hard" class="skill-tab px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Hard Skills Farmasi (<?= $hard_count ?>)
                    </button>
                    <button type="button" onclick="filterSkills('soft')" data-filter="soft" class="skill-tab px-4 py-2 rounded-full font-mono text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-tealmed-600 hover:text-tealmed-700 transition-all cursor-pointer">
                        Soft Skills (<?= $soft_count ?>)
                    </button>
                </div>
            </div>

            <!-- Grid Kartu Kemampuan -->
            <div id="skills-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($skills as $skill): 
                    $isHard = ($skill['category'] === 'hard');
                    $hoverBorder = $isHard ? 'hover:border-tealmed-600/50' : 'hover:border-cyanmed-600/50';
                    $iconBox = $isHard 
                        ? 'bg-emeraldmed-50 text-tealmed-700 group-hover:bg-tealmed-700 group-hover:text-white' 
                        : 'bg-cyan-50 text-cyanmed-600 group-hover:bg-cyanmed-600 group-hover:text-white';
                    $badgeStyle = $isHard 
                        ? 'bg-emeraldmed-50 text-tealmed-700 border-emeraldmed-200' 
                        : 'bg-cyan-50 text-cyanmed-600 border-cyan-200';
                    $badgeLabel = $isHard ? 'Hard Skill' : 'Soft Skill';
                ?>
                    <div class="skill-card group bg-white p-5 rounded-2xl border border-slate-200/90 <?= $hoverBorder ?> shadow-sm hover:shadow-md transition-all" data-category="<?= $skill['category'] ?>">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl <?= $iconBox ?> flex items-center justify-center transition-colors">
                                <i data-lucide="<?= htmlspecialchars($skill['icon']) ?>" class="w-5 h-5"></i>
                            </div>
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md border <?= $badgeStyle ?>">
                                <?= $badgeLabel ?>
                            </span>
                        </div>
                        <h3 class="font-display font-bold text-slate-900 text-base mb-1"><?= htmlspecialchars($skill['title']) ?></h3>
                        <p class="text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($skill['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 7. SECTION KONTAK & FORM PESAN CEPAT                                  -->
        <!-- ===================================================================== -->
        <section id="kontak" class="scroll-mt-24 reveal space-y-8">
            <div class="bg-gradient-to-br from-emeraldmed-900 via-tealmed-800 to-cyanmed-600 rounded-3xl p-8 sm:p-12 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-12 -mr-12 w-64 h-64 rounded-full bg-white/10 blur-3xl pointer-events-none no-print"></div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-white/15 border border-white/25 text-emeraldmed-100 font-mono text-xs font-semibold mb-4">
                            TERBUKA UNTUK PELUANG KARIER FARMASI
                        </span>
                        <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-white mb-4">
                            Mari Berdiskusi Mengenai Kontribusi di Tim Farmasi Anda
                        </h2>
                        <p class="text-emeraldmed-50/90 text-sm sm:text-base leading-relaxed mb-6">
                            Saya siap mengikuti proses seleksi wawancara maupun uji kompetensi untuk posisi di Instalasi Farmasi Rumah Sakit, Klinik, maupun Apotek. Jangan ragu untuk menghubungi saya melalui kontak di samping.
                        </p>

                        <div class="flex flex-wrap gap-3 no-print">
                            <a href="https://wa.me/<?= $profile['whatsapp'] ?>?text=Halo%20Selviana%20Aprilia,%20kami%20dari%20tim%20rekrutmen%20ingin%20menghubungi%20Anda." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-emeraldmed-50 text-emeraldmed-900 text-sm font-bold shadow-lg transition-all">
                                <i data-lucide="message-circle" class="w-4 h-4 text-emeraldmed-600 stroke-[2.3]"></i>
                                <span>Chat WhatsApp Sekarang</span>
                            </a>
                            <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/30 text-sm font-semibold transition-all">
                                <i data-lucide="mail" class="w-4 h-4 text-cyanmed-400"></i>
                                <span>Kirim Email Langsung</span>
                            </a>
                        </div>
                    </div>

                    <!-- Kartu Detail Kontak -->
                    <div class="lg:col-span-5 bg-white/10 backdrop-blur-md border border-white/25 rounded-2xl p-6 space-y-4">
                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-white/20">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-white/15 text-emeraldmed-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-emeraldmed-100/80">Telepon / WhatsApp</p>
                                    <p class="font-bold text-white text-sm sm:text-base"><?= htmlspecialchars($profile['phone']) ?></p>
                                </div>
                            </div>
                            <button onclick="copyText('<?= $profile['phone'] ?>', 'Nomor telepon')" class="px-2.5 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-medium transition-colors no-print cursor-pointer">
                                Salin
                            </button>
                        </div>

                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-white/20">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-white/15 text-emeraldmed-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i data-lucide="mail" class="w-4 h-4"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-emeraldmed-100/80">Alamat Email</p>
                                    <p class="font-bold text-white text-sm sm:text-base truncate"><?= htmlspecialchars($profile['email']) ?></p>
                                </div>
                            </div>
                            <button onclick="copyText('<?= $profile['email'] ?>', 'Alamat email')" class="px-2.5 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-medium transition-colors flex-shrink-0 no-print cursor-pointer">
                                Salin
                            </button>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-white/15 text-emeraldmed-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs text-emeraldmed-100/80">Alamat Lengkap</p>
                                <p class="font-medium text-xs sm:text-sm leading-relaxed text-white">
                                    <?= htmlspecialchars($profile['address']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Kirim Pesan / Undangan Wawancara -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 lg:p-10 border border-slate-200/90 shadow-sm no-print">
                <div class="max-w-2xl">
                    <span class="font-mono text-xs font-bold tracking-widest uppercase text-tealmed-700 block mb-1.5">FORMULIR PESAN CEPAT</span>
                    <h3 class="font-display text-xl sm:text-2xl font-extrabold text-slate-900 mb-2">Kirim Undangan Wawancara atau Pertanyaan</h3>
                    <p class="text-sm text-slate-600 mb-6">Isi formulir di bawah ini untuk langsung meneruskan pesan ke WhatsApp Selviana Aprilia.</p>

                    <?php if ($form_submitted): 
                        $wa_text = rawurlencode("Halo Selviana Aprilia,\nSaya {$sender_name}" . ($sender_inst ? " dari {$sender_inst}" : "") . ".\n\n{$sender_msg}");
                    ?>
                        <div class="p-5 rounded-2xl bg-emeraldmed-50 border border-emeraldmed-200 text-emeraldmed-900 mb-6">
                            <div class="flex items-center gap-2.5 font-bold mb-1">
                                <i data-lucide="check-circle-2" class="w-5 h-5 text-tealmed-700"></i>
                                <span>Pesan Siap Dikirim!</span>
                            </div>
                            <p class="text-sm text-slate-700 mb-4">Terima kasih <strong><?= htmlspecialchars($sender_name) ?></strong>. Klik tombol di bawah untuk meneruskan pesan Anda secara instan via WhatsApp:</p>
                            <a href="https://wa.me/<?= $profile['whatsapp'] ?>?text=<?= $wa_text ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-tealmed-700 hover:bg-emeraldmed-800 text-white text-sm font-bold shadow-md transition-all">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Teruskan ke WhatsApp Sekarang</span>
                            </a>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="#kontak" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap / HRD *</label>
                                <input type="text" id="nama" name="nama" required placeholder="Contoh: Ibu Rina (HRD RS)" value="<?= htmlspecialchars($sender_name) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-tealmed-600 focus:ring-2 focus:ring-tealmed-600/20 outline-none text-sm">
                            </div>
                            <div>
                                <label for="instansi" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Rumah Sakit / Instansi</label>
                                <input type="text" id="instansi" name="instansi" placeholder="Contoh: RSUD / Klinik / Apotek" value="<?= htmlspecialchars($sender_inst) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-tealmed-600 focus:ring-2 focus:ring-tealmed-600/20 outline-none text-sm">
                            </div>
                        </div>
                        <div>
                            <label for="pesan" class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pesan / Jadwal Wawancara *</label>
                            <textarea id="pesan" name="pesan" rows="4" required placeholder="Tuliskan informasi lowongan, jadwal wawancara, atau pertanyaan Anda..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-tealmed-600 focus:ring-2 focus:ring-tealmed-600/20 outline-none text-sm"><?= htmlspecialchars($sender_msg) ?></textarea>
                        </div>
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-tealmed-700 hover:bg-emeraldmed-800 text-white text-sm font-bold shadow-md shadow-tealmed-700/20 transition-all cursor-pointer">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Siapkan & Kirim Pesan</span>
                        </button>
                    </form>
                </div>
            </div>
        </section>

    </main>

    <!-- ===================================================================== -->
    <!-- FOOTER                                                                -->
    <!-- ===================================================================== -->
    <footer class="bg-white border-t border-slate-200 py-8 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-tealmed-700 text-white flex items-center justify-center">
                    <i data-lucide="pill" class="w-4 h-4"></i>
                </div>
                <span class="font-display font-bold text-slate-900 text-sm"><?= htmlspecialchars($profile['name']) ?></span>
                <span class="text-slate-500 text-xs">• S1 Farmasi Universitas Esa Unggul</span>
            </div>
            <p class="text-xs text-slate-500 text-center sm:text-right">
                &copy; <span id="current-year"><?= date('Y') ?></span> Portofolio Pelayanan Kefarmasian.
            </p>
        </div>
    </footer>

    <!-- ===================================================================== -->
    <!-- MODAL DETAIL PENGALAMAN & PRAKTIKUM (SLIDER INTERAKTIF)               -->
    <!-- ===================================================================== -->
    <div id="exp-detail-modal" class="fixed inset-0 z-50 hidden bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 no-print" onclick="closeExpModal()">
        <div class="relative max-w-2xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto" onclick="event.stopPropagation()">
            <button onclick="closeExpModal()" class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-slate-700 hover:text-slate-950 border border-slate-200 shadow-md flex items-center justify-center transition-colors cursor-pointer" aria-label="Tutup Modal">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <div id="modal-exp-carousel" class="relative h-60 sm:h-72 bg-emeraldmed-950 overflow-hidden select-none">
                <div id="modal-exp-track" class="exp-slider-track"></div>

                <button type="button" onclick="prevModalSlide()" class="absolute left-3.5 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow-md flex items-center justify-center transition-all cursor-pointer" aria-label="Foto Sebelumnya">
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </button>
                <button type="button" onclick="nextModalSlide()" class="absolute right-3.5 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow-md flex items-center justify-center transition-all cursor-pointer" aria-label="Foto Berikutnya">
                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </button>

                <div class="absolute top-4 left-4 z-10">
                    <span id="modal-exp-badge" class="px-3.5 py-1.5 rounded-full bg-white/95 backdrop-blur-md border border-slate-200 shadow-sm font-mono text-xs font-bold text-tealmed-700"></span>
                </div>

                <div class="absolute bottom-3.5 inset-x-0 z-10 flex items-center justify-between px-5">
                    <span id="modal-exp-counter" class="px-2.5 py-1 rounded-full bg-slate-900/70 backdrop-blur-sm text-white font-mono text-[11px] font-semibold">1 / 3</span>
                    <div id="modal-exp-dots" class="flex items-center gap-1.5 bg-slate-900/50 backdrop-blur-sm px-3 py-1.5 rounded-full"></div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <p id="modal-exp-institution" class="font-mono text-xs font-bold uppercase tracking-wider text-tealmed-700 mb-1"></p>
                <h3 id="modal-exp-title" class="font-display text-xl sm:text-2xl font-extrabold text-slate-900 mb-3"></h3>
                <p id="modal-exp-desc" class="text-sm text-slate-600 leading-relaxed mb-5"></p>

                <div class="mb-5 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <h4 class="font-mono text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Prosedur Kerja & Evaluasi Sediaan:</h4>
                    <ol id="modal-exp-tasks" class="space-y-2.5 text-sm text-slate-700"></ol>
                </div>

                <div>
                    <h4 class="font-mono text-xs font-bold uppercase tracking-wider text-slate-500 mb-2.5">Kompetensi Terkait:</h4>
                    <div id="modal-exp-tags" class="flex flex-wrap gap-2"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL DETAIL SERTIFIKAT & ACHIEVEMENT                                 -->
    <!-- ===================================================================== -->
    <div id="cert-detail-modal" class="fixed inset-0 z-50 hidden bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 no-print" onclick="closeCertModal()">
        <div class="relative max-w-3xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto" onclick="event.stopPropagation()">
            <button onclick="closeCertModal()" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-slate-700 hover:text-slate-950 border border-slate-200 shadow-md flex items-center justify-center transition-colors cursor-pointer" aria-label="Tutup Modal Sertifikat">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <div class="relative bg-slate-100 border-b border-slate-200 flex items-center justify-center p-4 sm:p-6">
                <img id="modal-cert-img" src="" alt="Gambar Sertifikat" class="w-full max-h-[380px] object-contain rounded-xl shadow-md border border-slate-200 bg-white">
            </div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <span id="modal-cert-badge" class="px-3 py-1 rounded-full bg-emeraldmed-50 border border-emeraldmed-200 font-mono text-xs font-bold text-tealmed-800"></span>
                    <span id="modal-cert-credential" class="font-mono text-xs text-slate-500"></span>
                </div>

                <h3 id="modal-cert-title" class="font-display text-xl sm:text-2xl font-extrabold text-slate-900 mb-1"></h3>
                <p id="modal-cert-issuer" class="text-sm font-semibold text-tealmed-700 mb-4"></p>
                <p id="modal-cert-desc" class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5"></p>

                <div class="p-4 rounded-2xl bg-emeraldmed-50/60 border border-emeraldmed-200/80">
                    <h4 class="font-mono text-xs font-bold uppercase tracking-wider text-tealmed-800 mb-2.5">Poin Pencapaian & Capaian Kompetensi:</h4>
                    <ul id="modal-cert-highlights" class="space-y-2 text-sm text-slate-700"></ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- JAVASCRIPT INTERAKTIF                                                 -->
    <!-- ===================================================================== -->
    <script>
        const rawExperiences = <?= json_encode($experiences, JSON_UNESCAPED_UNICODE) ?>;
        const rawCertificates = <?= json_encode($certificates, JSON_UNESCAPED_UNICODE) ?>;

        function createCertificateSVG(headerTitle, issuerName, subtitle, yearText, color1, color2) {
            const uid = `${yearText}_${headerTitle.replace(/[^a-zA-Z0-9]/g, '')}`;
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 400">
                <defs>
                    <linearGradient id="certBg_${uid}" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#f8fafc"/>
                        <stop offset="100%" stop-color="#ecfdf5"/>
                    </linearGradient>
                    <linearGradient id="ribbon_${uid}" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="${color1}"/>
                        <stop offset="100%" stop-color="${color2}"/>
                    </linearGradient>
                </defs>
                <rect width="640" height="400" fill="url(#certBg_${uid})"/>
                <rect x="18" y="18" width="604" height="364" rx="14" fill="none" stroke="${color1}" stroke-width="3"/>
                <rect x="27" y="27" width="586" height="346" rx="10" fill="none" stroke="${color2}" stroke-width="1" stroke-dasharray="6 4"/>
                <path d="M18 65 L18 32 Q18 18 32 18 L65 18" fill="none" stroke="${color2}" stroke-width="5"/>
                <path d="M622 335 L622 368 Q622 382 608 382 L575 382" fill="none" stroke="${color2}" stroke-width="5"/>
                <rect x="140" y="46" width="360" height="32" rx="16" fill="url(#ribbon_${uid})"/>
                <text x="320" y="66" font-family="monospace" font-size="11" font-weight="bold" fill="#ffffff" letter-spacing="2" text-anchor="middle">${headerTitle}</text>
                <text x="320" y="114" font-family="sans-serif" font-size="11" fill="#64748b" letter-spacing="1.5" text-anchor="middle">DIBERIKAN KEPADA:</text>
                <text x="320" y="152" font-family="Georgia, serif" font-size="30" font-weight="bold" fill="#0f172a" text-anchor="middle">Selviana Aprilia, S.Farm</text>
                <line x1="170" y1="166" x2="470" y2="166" stroke="${color2}" stroke-width="1.5" opacity="0.6"/>
                <text x="320" y="198" font-family="sans-serif" font-size="13" font-weight="bold" fill="${color1}" text-anchor="middle">${subtitle}</text>
                <text x="320" y="222" font-family="sans-serif" font-size="12" fill="#475569" text-anchor="middle">${issuerName}</text>
                <g transform="translate(320, 298)">
                    <polygon points="-14,18 -22,52 -6,44 0,54" fill="${color1}"/>
                    <polygon points="14,18 22,52 6,44 0,54" fill="${color2}"/>
                    <circle cx="0" cy="0" r="28" fill="url(#ribbon_${uid})" stroke="#ffffff" stroke-width="3"/>
                    <circle cx="0" cy="0" r="21" fill="none" stroke="#a7f3d0" stroke-width="1.2" stroke-dasharray="3 2"/>
                    <path d="M-7 0 L-2 5 L8 -6" stroke="#ffffff" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <line x1="95" y1="322" x2="225" y2="322" stroke="#94a3b8" stroke-width="1.2"/>
                <text x="160" y="338" font-family="monospace" font-size="10" fill="#64748b" text-anchor="middle">VERIFIED CREDENTIAL</text>
                <line x1="415" y1="322" x2="545" y2="322" stroke="#94a3b8" stroke-width="1.2"/>
                <text x="480" y="338" font-family="monospace" font-size="10" font-weight="bold" fill="${color1}" text-anchor="middle">TAHUN ${yearText}</text>
            </svg>`;
            return `data:image/svg+xml;utf8,${encodeURIComponent(svg)}`;
        }

        function createPharmacyBannerSVG(label, color1, color2, styleType) {
            const uniqueId = `${styleType}_${label.replace(/[^a-zA-Z0-9]/g, '')}`;
            let artwork = '';
            if (styleType === 'capsules') {
                artwork = `
                    <rect width="640" height="360" fill="url(#grad_${uniqueId})"/>
                    <g opacity="0.18" transform="translate(470, 190) rotate(-25)">
                        <rect x="-55" y="-85" width="110" height="170" rx="16" fill="white"/>
                        <rect x="-45" y="-105" width="90" height="24" rx="6" fill="white"/>
                    </g>
                    <g transform="translate(185, 145) rotate(-32)">
                        <rect x="-36" y="-14" width="72" height="28" rx="14" fill="#ffffff"/>
                        <path d="M0 -14 H22 C29.7 -14 36 -7.7 36 0 C36 7.7 29.7 14 22 14 H0 Z" fill="#34d399"/>
                    </g>
                    <g transform="translate(280, 195) rotate(24)">
                        <rect x="-36" y="-14" width="72" height="28" rx="14" fill="#ffffff"/>
                        <path d="M0 -14 H22 C29.7 -14 36 -7.7 36 0 C36 7.7 29.7 14 22 14 H0 Z" fill="#22d3ee"/>
                    </g>
                    <g transform="translate(345, 125) rotate(-65)">
                        <rect x="-36" y="-14" width="72" height="28" rx="14" fill="#ffffff"/>
                        <path d="M0 -14 H22 C29.7 -14 36 -7.7 36 0 C36 7.7 29.7 14 22 14 H0 Z" fill="#34d399"/>
                    </g>
                    <g transform="translate(415, 210) rotate(-18)">
                        <rect x="-36" y="-14" width="72" height="28" rx="14" fill="#ffffff"/>
                        <path d="M0 -14 H22 C29.7 -14 36 -7.7 36 0 C36 7.7 29.7 14 22 14 H0 Z" fill="#22d3ee"/>
                    </g>`;
            } else if (styleType === 'compounding') {
                artwork = `
                    <rect width="640" height="360" fill="url(#grad_${uniqueId})"/>
                    <circle cx="320" cy="175" r="95" fill="white" fill-opacity="0.14"/>
                    <path d="M255 180 H385 C385 225 355 250 320 250 C285 250 255 225 255 180 Z" fill="white"/>
                    <line x1="335" y1="180" x2="380" y2="115" stroke="#064e3b" stroke-width="14" stroke-linecap="round"/>
                    <circle cx="290" cy="145" r="10" fill="white" fill-opacity="0.85"/>
                    <circle cx="315" cy="128" r="7" fill="white" fill-opacity="0.65"/>`;
            } else if (styleType === 'storage') {
                artwork = `
                    <rect width="640" height="360" fill="url(#grad_${uniqueId})"/>
                    <rect x="190" y="95" width="260" height="170" rx="18" fill="#ffffff" fill-opacity="0.18" stroke="white" stroke-opacity="0.6" stroke-width="2"/>
                    <line x1="210" y1="180" x2="430" y2="180" stroke="white" stroke-width="3"/>
                    <rect x="225" y="120" width="42" height="54" rx="6" fill="white"/>
                    <rect x="282" y="130" width="48" height="44" rx="6" fill="#a7f3d0"/>
                    <rect x="345" y="115" width="42" height="59" rx="6" fill="white"/>
                    <rect x="230" y="195" width="54" height="50" rx="6" fill="#a7f3d0"/>
                    <rect x="300" y="192" width="68" height="53" rx="6" fill="white"/>`;
            } else if (styleType === 'seminar') {
                artwork = `
                    <rect width="640" height="360" fill="url(#grad_${uniqueId})"/>
                    <circle cx="320" cy="175" r="85" fill="white" fill-opacity="0.15"/>
                    <rect x="304" y="125" width="32" height="100" rx="8" fill="white"/>
                    <rect x="270" y="159" width="100" height="32" rx="8" fill="white"/>
                    <circle cx="220" cy="130" r="18" fill="white" fill-opacity="0.25"/>
                    <circle cx="425" cy="220" r="24" fill="white" fill-opacity="0.2"/>`;
            } else {
                artwork = `
                    <rect width="640" height="360" fill="url(#grad_${uniqueId})"/>
                    <polygon points="320,95 390,135 390,215 320,255 250,215 250,135" stroke="white" stroke-width="4" fill="white" fill-opacity="0.14"/>
                    <circle cx="320" cy="175" r="26" fill="white"/>`;
            }

            const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360">
                <defs>
                    <linearGradient id="grad_${uniqueId}" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="${color1}"/>
                        <stop offset="100%" stop-color="${color2}"/>
                    </linearGradient>
                </defs>
                ${artwork}
                <rect x="0" y="318" width="640" height="42" fill="#064e3b" fill-opacity="0.65"/>
                <text x="320" y="344" font-family="monospace" font-size="13" font-weight="bold" fill="white" letter-spacing="2" text-anchor="middle">${label}</text>
            </svg>`;
            return `data:image/svg+xml;utf8,${encodeURIComponent(svg)}`;
        }

        const pharmacyExperiences = rawExperiences.map(exp => ({
            ...exp,
            currentSlide: 0,
            images: (exp.images && exp.images.length > 0)
                ? exp.images
                : exp.svg_configs.map(cfg => createPharmacyBannerSVG(cfg.label, cfg.c1, cfg.c2, cfg.type))
        }));

        const pharmacyCertificates = rawCertificates.map(cert => ({
            ...cert,
            image: cert.image
                ? cert.image
                : createCertificateSVG(
                    cert.svg_config.header,
                    cert.svg_config.issuer,
                    cert.svg_config.subtitle,
                    cert.svg_config.year,
                    cert.svg_config.c1,
                    cert.svg_config.c2
                )
        }));

        document.addEventListener('DOMContentLoaded', () => {
            renderExperiencesGrid('all');
            renderCertificatesGrid('all');
            lucide.createIcons();
            initScrollReveal();
            initParallaxParticles();
            initModalSwipe();
            initScrollSpy();
        });

        function renderExperiencesGrid(filterCategory) {
            const grid = document.getElementById('experiences-grid');
            if (!grid) return;
            grid.innerHTML = '';

            const filtered = filterCategory === 'all' 
                ? pharmacyExperiences 
                : pharmacyExperiences.filter(item => item.category === filterCategory);

            filtered.forEach((item) => {
                const originalIndex = pharmacyExperiences.findIndex(x => x.id === item.id);
                const activeSlideIdx = item.currentSlide || 0;
                const totalSlides = item.images.length;

                const slidesHtml = item.images.map((imgSrc, sIdx) => `
                    <div class="exp-slide relative">
                        <img src="${imgSrc}" alt="${item.title} - Foto ${sIdx + 1}" class="w-full h-full object-cover select-none pointer-events-none">
                    </div>
                `).join('');

                const dotsHtml = item.images.map((_, sIdx) => `
                    <button type="button" onclick="goToExpSlide(${originalIndex}, ${sIdx}); event.stopPropagation();" class="exp-dot-${originalIndex} h-1.5 rounded-full transition-all cursor-pointer ${sIdx === activeSlideIdx ? 'w-5 bg-white' : 'w-1.5 bg-white/55 hover:bg-white/85'}" aria-label="Slide ${sIdx + 1}"></button>
                `).join('');

                const tagsHtml = item.tags.map(tag => 
                    `<span class="font-mono text-[11px] font-medium text-tealmed-800 bg-emeraldmed-50 px-2.5 py-1 rounded-md border border-emeraldmed-200/80">${tag}</span>`
                ).join('');

                const card = document.createElement('article');
                card.className = 'showcase-card rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col justify-between group';
                card.innerHTML = `
                    <div>
                        <div id="exp-carousel-${originalIndex}" class="relative aspect-[16/9] bg-emeraldmed-900 overflow-hidden select-none">
                            <div id="exp-track-${originalIndex}" class="exp-slider-track" style="transform: translateX(-${activeSlideIdx * 100}%);">
                                ${slidesHtml}
                            </div>
                            
                            <div class="absolute top-3 left-3 z-10 px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-md border border-slate-200/80 shadow-sm font-mono text-[10px] font-bold text-tealmed-800 max-w-[68%] truncate">
                                ${item.badge}
                            </div>

                            <div class="absolute top-3 right-3 z-10 flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-all no-print">
                                <label class="p-1.5 rounded-full bg-white/95 hover:bg-tealmed-700 text-slate-700 hover:text-white border border-slate-200 shadow-sm cursor-pointer transition-colors" title="Ganti Foto Slide Ini">
                                    <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                                    <input type="file" accept="image/*" class="hidden" onchange="replaceCurrentSlidePhoto(event, ${originalIndex})">
                                </label>
                                <label class="p-1.5 rounded-full bg-white/95 hover:bg-cyanmed-600 text-slate-700 hover:text-white border border-slate-200 shadow-sm cursor-pointer transition-colors" title="Tambah Foto Slide Baru">
                                    <i data-lucide="image-plus" class="w-3.5 h-3.5"></i>
                                    <input type="file" accept="image/*" class="hidden" onchange="addSlidePhoto(event, ${originalIndex})">
                                </label>
                            </div>

                            ${totalSlides > 1 ? `
                            <button type="button" onclick="prevExpSlide(${originalIndex}); event.stopPropagation();" class="absolute left-2.5 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow-md flex items-center justify-center opacity-85 sm:opacity-0 sm:group-hover:opacity-100 transition-all cursor-pointer no-print" aria-label="Foto Sebelumnya">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </button>
                            <button type="button" onclick="nextExpSlide(${originalIndex}); event.stopPropagation();" class="absolute right-2.5 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow-md flex items-center justify-center opacity-85 sm:opacity-0 sm:group-hover:opacity-100 transition-all cursor-pointer no-print" aria-label="Foto Berikutnya">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </button>
                            ` : ''}

                            <div class="absolute bottom-2.5 inset-x-3 z-10 flex items-center justify-between pointer-events-none no-print">
                                <span id="exp-counter-${originalIndex}" class="px-2 py-0.5 rounded-full bg-slate-900/65 backdrop-blur-sm text-white font-mono text-[10px] font-semibold">
                                    ${activeSlideIdx + 1}/${totalSlides}
                                </span>
                                <div class="pointer-events-auto flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-900/45 backdrop-blur-sm">
                                    ${dotsHtml}
                                </div>
                            </div>
                        </div>

                        <div class="p-6 pb-4">
                            <h3 class="font-display text-lg sm:text-xl font-bold text-slate-900 mb-2 leading-snug group-hover:text-tealmed-700 transition-colors">
                                ${item.title}
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-5 line-clamp-3">
                                ${item.shortDesc}
                            </p>

                            <div class="flex flex-wrap gap-2">
                                ${tagsHtml}
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-2">
                        <button type="button" onclick="openExpModal(${originalIndex})" class="w-full py-2.5 px-4 rounded-xl bg-emeraldmed-50 hover:bg-tealmed-700 text-tealmed-800 hover:text-white border border-emeraldmed-200 hover:border-tealmed-700 font-mono text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span>Lihat Detail & Langkah Kerja</span>
                            <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                        </button>
                    </div>
                `;
                grid.appendChild(card);
                attachSwipeHandlers(card.querySelector(`#exp-carousel-${originalIndex}`), originalIndex);
            });

            lucide.createIcons();
        }

        function goToExpSlide(expIndex, slideIndex) {
            const exp = pharmacyExperiences[expIndex];
            const total = exp.images.length;
            exp.currentSlide = (slideIndex + total) % total;

            const track = document.getElementById(`exp-track-${expIndex}`);
            if (track) track.style.transform = `translateX(-${exp.currentSlide * 100}%)`;

            const counter = document.getElementById(`exp-counter-${expIndex}`);
            if (counter) counter.textContent = `${exp.currentSlide + 1}/${total}`;

            const dots = document.querySelectorAll(`.exp-dot-${expIndex}`);
            dots.forEach((dot, idx) => {
                if (idx === exp.currentSlide) {
                    dot.classList.remove('w-1.5', 'bg-white/55');
                    dot.classList.add('w-5', 'bg-white');
                } else {
                    dot.classList.remove('w-5', 'bg-white');
                    dot.classList.add('w-1.5', 'bg-white/55');
                }
            });
        }

        function nextExpSlide(expIndex) {
            const exp = pharmacyExperiences[expIndex];
            goToExpSlide(expIndex, (exp.currentSlide || 0) + 1);
        }

        function prevExpSlide(expIndex) {
            const exp = pharmacyExperiences[expIndex];
            goToExpSlide(expIndex, (exp.currentSlide || 0) - 1);
        }

        function attachSwipeHandlers(carouselEl, expIndex) {
            if (!carouselEl) return;
            let startX = 0;
            let isDragging = false;

            carouselEl.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
                isDragging = true;
            }, { passive: true });

            carouselEl.addEventListener('touchend', (e) => {
                if (!isDragging) return;
                const diff = startX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 35) {
                    if (diff > 0) nextExpSlide(expIndex);
                    else prevExpSlide(expIndex);
                }
                isDragging = false;
            });

            carouselEl.addEventListener('mousedown', (e) => {
                if (e.target.closest('button') || e.target.closest('label')) return;
                startX = e.clientX;
                isDragging = true;
            });

            carouselEl.addEventListener('mouseup', (e) => {
                if (!isDragging) return;
                const diff = startX - e.clientX;
                if (Math.abs(diff) > 40) {
                    if (diff > 0) nextExpSlide(expIndex);
                    else prevExpSlide(expIndex);
                }
                isDragging = false;
            });

            carouselEl.addEventListener('mouseleave', () => { isDragging = false; });
        }

        function replaceCurrentSlidePhoto(event, expIndex) {
            const file = event.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const exp = pharmacyExperiences[expIndex];
                const slideIdx = exp.currentSlide || 0;
                exp.images[slideIdx] = e.target.result;
                const activeFilter = document.querySelector('.exp-filter-btn.bg-tealmed-700')?.dataset.expFilter || 'all';
                renderExperiencesGrid(activeFilter);
                showToast(`Foto slide ke-${slideIdx + 1} pada "${exp.title}" diperbarui!`, 'success');
            };
            reader.readAsDataURL(file);
        }

        function addSlidePhoto(event, expIndex) {
            const file = event.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const exp = pharmacyExperiences[expIndex];
                exp.images.push(e.target.result);
                exp.currentSlide = exp.images.length - 1;
                const activeFilter = document.querySelector('.exp-filter-btn.bg-tealmed-700')?.dataset.expFilter || 'all';
                renderExperiencesGrid(activeFilter);
                showToast(`Foto baru ditambahkan ke "${exp.title}" (Total ${exp.images.length} foto)!`, 'success');
            };
            reader.readAsDataURL(file);
        }

        function renderCertificatesGrid(filterCategory) {
            const grid = document.getElementById('certificates-grid');
            if (!grid) return;
            grid.innerHTML = '';

            const filtered = filterCategory === 'all'
                ? pharmacyCertificates
                : pharmacyCertificates.filter(item => item.category === filterCategory);

            filtered.forEach((cert) => {
                const originalIndex = pharmacyCertificates.findIndex(x => x.id === cert.id);
                const highlightsPreview = cert.highlights.slice(0, 2).map(point => `
                    <li class="flex items-start gap-2 text-xs text-slate-600">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-tealmed-600 flex-shrink-0 mt-0.5"></i>
                        <span>${point}</span>
                    </li>
                `).join('');

                const card = document.createElement('article');
                card.className = 'showcase-card rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col justify-between group';
                card.innerHTML = `
                    <div>
                        <div class="relative aspect-[16/10] bg-slate-100 border-b border-slate-200/80 overflow-hidden">
                            <img src="${cert.image}" alt="${cert.title}" onclick="openCertModal(${originalIndex})" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 cursor-pointer">
                            
                            <div class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md border border-slate-200 shadow-sm font-mono text-[11px] font-bold text-tealmed-800 flex items-center gap-1.5">
                                <i data-lucide="award" class="w-3.5 h-3.5 text-amber-500"></i>
                                <span>${cert.badge}</span>
                            </div>

                            <label class="absolute top-3.5 right-3.5 px-2.5 py-1.5 rounded-full bg-white/95 hover:bg-tealmed-700 text-slate-700 hover:text-white border border-slate-200 shadow-sm opacity-0 group-hover:opacity-100 transition-all cursor-pointer flex items-center gap-1.5 text-[11px] font-semibold no-print" title="Unggah Scan/Foto Sertifikat Asli">
                                <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                <span>Ganti Gambar</span>
                                <input type="file" accept="image/*" class="hidden" onchange="replaceCertPhoto(event, ${originalIndex})">
                            </label>
                        </div>

                        <div class="p-6 pb-4">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="font-mono text-[11px] font-bold text-tealmed-700 uppercase tracking-wider">${cert.issuer}</span>
                                <span class="font-mono text-[11px] text-slate-400">${cert.year}</span>
                            </div>

                            <h3 class="font-display text-lg sm:text-xl font-bold text-slate-900 mb-2.5 leading-snug group-hover:text-tealmed-700 transition-colors">
                                ${cert.title}
                            </h3>

                            <p class="text-sm text-slate-600 leading-relaxed mb-4">
                                ${cert.description}
                            </p>

                            <ul class="space-y-1.5 pt-3 border-t border-slate-100">
                                ${highlightsPreview}
                            </ul>
                        </div>
                    </div>

                    <div class="p-6 pt-2">
                        <button type="button" onclick="openCertModal(${originalIndex})" class="w-full py-2.5 px-4 rounded-xl bg-emeraldmed-50 hover:bg-tealmed-700 text-tealmed-800 hover:text-white border border-emeraldmed-200 hover:border-tealmed-700 font-mono text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i data-lucide="zoom-in" class="w-4 h-4"></i>
                            <span>Perbesar Sertifikat & Detail</span>
                        </button>
                    </div>
                `;
                grid.appendChild(card);
            });

            lucide.createIcons();
        }

        function filterExperiences(category) {
            document.querySelectorAll('.exp-filter-btn').forEach(btn => {
                if (btn.dataset.expFilter === category) {
                    btn.classList.add('bg-tealmed-700', 'text-white', 'font-bold', 'shadow-md', 'shadow-tealmed-700/20');
                    btn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                } else {
                    btn.classList.remove('bg-tealmed-700', 'text-white', 'font-bold', 'shadow-md', 'shadow-tealmed-700/20');
                    btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                }
            });
            renderExperiencesGrid(category);
        }

        function filterCertificates(category) {
            document.querySelectorAll('.cert-filter-btn').forEach(btn => {
                if (btn.dataset.certFilter === category) {
                    btn.classList.add('bg-tealmed-700', 'text-white', 'font-bold', 'shadow-md', 'shadow-tealmed-700/20');
                    btn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                } else {
                    btn.classList.remove('bg-tealmed-700', 'text-white', 'font-bold', 'shadow-md', 'shadow-tealmed-700/20');
                    btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                }
            });
            renderCertificatesGrid(category);
        }

        function replaceCertPhoto(event, index) {
            const file = event.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                pharmacyCertificates[index].image = e.target.result;
                const activeFilter = document.querySelector('.cert-filter-btn.bg-tealmed-700')?.dataset.certFilter || 'all';
                renderCertificatesGrid(activeFilter);
                showToast(`Gambar "${pharmacyCertificates[index].title}" berhasil dipasang!`, 'success');
            };
            reader.readAsDataURL(file);
        }

        let activeModalExpIndex = 0;
        let activeModalSlideIndex = 0;

        function openExpModal(index) {
            activeModalExpIndex = index;
            const item = pharmacyExperiences[index];
            activeModalSlideIndex = item.currentSlide || 0;

            const track = document.getElementById('modal-exp-track');
            track.innerHTML = item.images.map((imgSrc, sIdx) => `
                <div class="exp-slide">
                    <img src="${imgSrc}" alt="${item.title} - Foto ${sIdx + 1}" class="w-full h-full object-cover select-none pointer-events-none">
                </div>
            `).join('');

            const dotsContainer = document.getElementById('modal-exp-dots');
            dotsContainer.innerHTML = item.images.map((_, sIdx) => `
                <button type="button" onclick="goToModalSlide(${sIdx})" class="modal-exp-dot h-2 rounded-full transition-all cursor-pointer ${sIdx === activeModalSlideIndex ? 'w-6 bg-white' : 'w-2 bg-white/55 hover:bg-white/85'}" aria-label="Slide ${sIdx + 1}"></button>
            `).join('');

            updateModalSliderUI();

            document.getElementById('modal-exp-badge').textContent = item.badge;
            document.getElementById('modal-exp-institution').textContent = item.institution;
            document.getElementById('modal-exp-title').textContent = item.title;
            document.getElementById('modal-exp-desc').textContent = item.shortDesc;

            document.getElementById('modal-exp-tasks').innerHTML = item.tasks.map((task, idx) => `
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-tealmed-700 text-white font-mono text-[11px] font-bold flex items-center justify-center flex-shrink-0 mt-0.5">${idx + 1}</span>
                    <span>${task}</span>
                </li>
            `).join('');

            document.getElementById('modal-exp-tags').innerHTML = item.tags.map(tag => `
                <span class="font-mono text-xs font-semibold text-tealmed-800 bg-emeraldmed-50 px-3 py-1 rounded-lg border border-emeraldmed-200">${tag}</span>
            `).join('');

            document.getElementById('exp-detail-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }

        function updateModalSliderUI() {
            const item = pharmacyExperiences[activeModalExpIndex];
            const total = item.images.length;
            const track = document.getElementById('modal-exp-track');
            if (track) track.style.transform = `translateX(-${activeModalSlideIndex * 100}%)`;
            const counter = document.getElementById('modal-exp-counter');
            if (counter) counter.textContent = `${activeModalSlideIndex + 1} / ${total}`;

            document.querySelectorAll('.modal-exp-dot').forEach((dot, idx) => {
                if (idx === activeModalSlideIndex) {
                    dot.classList.remove('w-2', 'bg-white/55');
                    dot.classList.add('w-6', 'bg-white');
                } else {
                    dot.classList.remove('w-6', 'bg-white');
                    dot.classList.add('w-2', 'bg-white/55');
                }
            });
        }

        function goToModalSlide(slideIdx) {
            const item = pharmacyExperiences[activeModalExpIndex];
            const total = item.images.length;
            activeModalSlideIndex = (slideIdx + total) % total;
            updateModalSliderUI();
        }

        function nextModalSlide() { goToModalSlide(activeModalSlideIndex + 1); }
        function prevModalSlide() { goToModalSlide(activeModalSlideIndex - 1); }

        function initModalSwipe() {
            const modalCarousel = document.getElementById('modal-exp-carousel');
            if (!modalCarousel) return;
            let startX = 0;
            let isDragging = false;

            modalCarousel.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; isDragging = true; }, { passive: true });
            modalCarousel.addEventListener('touchend', (e) => {
                if (!isDragging) return;
                const diff = startX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 35) { diff > 0 ? nextModalSlide() : prevModalSlide(); }
                isDragging = false;
            });
        }

        function closeExpModal() {
            document.getElementById('exp-detail-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        function openCertModal(index) {
            const cert = pharmacyCertificates[index];
            document.getElementById('modal-cert-img').src = cert.image;
            document.getElementById('modal-cert-badge').textContent = cert.badge;
            document.getElementById('modal-cert-credential').textContent = `ID: ${cert.credentialId}`;
            document.getElementById('modal-cert-title').textContent = cert.title;
            document.getElementById('modal-cert-issuer').textContent = `${cert.issuer} (${cert.year})`;
            document.getElementById('modal-cert-desc').textContent = cert.description;

            document.getElementById('modal-cert-highlights').innerHTML = cert.highlights.map(point => `
                <li class="flex items-start gap-2.5">
                    <i data-lucide="award" class="w-4 h-4 text-tealmed-600 flex-shrink-0 mt-0.5"></i>
                    <span>${point}</span>
                </li>
            `).join('');

            document.getElementById('cert-detail-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }

        function closeCertModal() {
            document.getElementById('cert-detail-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeExpModal();
                closeCertModal();
            } else if (!document.getElementById('exp-detail-modal').classList.contains('hidden')) {
                if (e.key === 'ArrowRight') nextModalSlide();
                if (e.key === 'ArrowLeft') prevModalSlide();
            }
        });

        function initParallaxParticles() {
            const hero = document.getElementById('beranda');
            if (!hero) return;
            const particles = document.querySelectorAll('.parallax-el');
            hero.addEventListener('mousemove', (e) => {
                const x = (window.innerWidth / 2 - e.clientX);
                const y = (window.innerHeight / 2 - e.clientY);
                particles.forEach(el => {
                    const speed = parseFloat(el.dataset.speed) || 0.03;
                    el.style.marginLeft = `${x * speed}px`;
                    el.style.marginTop = `${y * speed}px`;
                });
            });
        }

        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
            });
        }

        function initScrollSpy() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');
            window.addEventListener('scroll', () => {
                let current = '';
                sections.forEach(sec => {
                    const top = sec.offsetTop - 130;
                    if (window.scrollY >= top) current = sec.getAttribute('id');
                });
                navLinks.forEach(link => {
                    link.classList.remove('bg-emeraldmed-50', 'text-tealmed-700', 'font-bold');
                    link.classList.add('text-slate-600', 'font-medium');
                    if (link.getAttribute('href') === `#${current}`) {
                        link.classList.add('bg-emeraldmed-50', 'text-tealmed-700', 'font-bold');
                        link.classList.remove('text-slate-600', 'font-medium');
                    }
                });
            });
        }

        function initScrollReveal() {
            const reveals = document.querySelectorAll('.reveal');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
            reveals.forEach(el => observer.observe(el));
        }

        function filterSkills(category) {
            const tabs = document.querySelectorAll('.skill-tab');
            const cards = document.querySelectorAll('.skill-card');
            tabs.forEach(tab => {
                if (tab.dataset.filter === category) {
                    tab.classList.add('bg-tealmed-700', 'text-white', 'font-bold', 'shadow-md', 'shadow-tealmed-700/20');
                    tab.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                } else {
                    tab.classList.remove('bg-tealmed-700', 'text-white', 'font-bold', 'shadow-md', 'shadow-tealmed-700/20');
                    tab.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                }
            });

            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    setTimeout(() => { card.style.opacity = '1'; card.style.transform = 'scale(1)'; }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.95)';
                    setTimeout(() => { card.style.display = 'none'; }, 200);
                }
            });
        }

        function copyText(text, label) {
            const tempInput = document.createElement('textarea');
            tempInput.value = text;
            tempInput.style.position = 'fixed';
            tempInput.style.opacity = '0';
            document.body.appendChild(tempInput);
            tempInput.select();
            try {
                document.execCommand('copy');
                showToast(`${label} berhasil disalin: ${text}`, 'success');
            } catch (err) {
                showToast(`Gagal menyalin ${label}.`, 'error');
            } finally {
                document.body.removeChild(tempInput);
            }
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-white border-tealmed-600' : 'bg-red-50 border-red-500';
            const iconName = type === 'success' ? 'check-circle-2' : 'alert-circle';
            const iconColor = type === 'success' ? 'text-tealmed-600' : 'text-red-500';

            toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-2xl ${bgColor} border border-l-4 text-slate-800 text-xs sm:text-sm font-medium shadow-xl transform translate-y-4 opacity-0 transition-all duration-300 max-w-sm`;
            toast.innerHTML = `<i data-lucide="${iconName}" class="w-5 h-5 ${iconColor} flex-shrink-0"></i><span>${message}</span>`;
            container.appendChild(toast);
            lucide.createIcons({ nodes: [toast] });

            requestAnimationFrame(() => toast.classList.remove('translate-y-4', 'opacity-0'));
            setTimeout(() => {
                toast.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3200);
        }

        function printPortfolio() {
            filterExperiences('all');
            filterCertificates('all');
            filterSkills('all');
            setTimeout(() => window.print(), 250);
        }
    </script>
</body>
</html>