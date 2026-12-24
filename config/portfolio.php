<?php

/*
 * Konten portofolio. Teks yang berbeda per bahasa ditulis sebagai ['id' => ..., 'en' => ...].
 * Teks antarmuka (judul section, tombol, dll.) ada di lang/{id,en}/portfolio.php.
 */

return [

    'contact_email' => env('PORTFOLIO_CONTACT_EMAIL', 'renoo151122@gmail.com'),

    'locales' => ['id', 'en'],

    'socials' => [
        ['icon' => 'fab fa-linkedin', 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/renosi/'],
        ['icon' => 'fab fa-instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/screzonss'],
        ['icon' => 'fab fa-github', 'label' => 'GitHub', 'url' => 'https://github.com/Renoo1211'],
    ],

    'stats' => [
        ['target' => 19, 'suffix' => 'K+', 'label' => 'stat_stores'],
        ['target' => 4, 'suffix' => '+', 'label' => 'stat_years'],
        ['target' => 5, 'suffix' => '', 'label' => 'stat_projects'],
    ],

    // img: nama file di public/img, atau URL penuh. fallback: emoji bila gambar gagal dimuat.
    'tools' => [
        'row1' => [
            ['name' => 'Microsoft Excel', 'img' => 'excel.png', 'fallback' => '📊'],
            ['name' => 'Microsoft Word', 'img' => 'office.png', 'fallback' => '📝'],
            ['name' => 'PowerPoint', 'img' => 'point.png', 'fallback' => '📊'],
            ['name' => 'Google Sheets', 'img' => 'https://upload.wikimedia.org/wikipedia/commons/a/ae/Google_Sheets_2020_Logo.svg', 'fallback' => '🟩'],
            ['name' => 'KNIME', 'img' => 'knime.jpeg', 'fallback' => '⚙️'],
        ],
        'row2' => [
            ['name' => 'SQL', 'img' => 'sql.jpg', 'fallback' => '🗄️'],
            ['name' => 'Python', 'img' => 'https://upload.wikimedia.org/wikipedia/commons/c/c3/Python-logo-notext.svg', 'fallback' => '🐍'],
            ['name' => 'Power BI', 'img' => 'https://upload.wikimedia.org/wikipedia/commons/c/cf/New_Power_BI_Logo.svg', 'fallback' => '📊'],
            ['name' => 'Tableau', 'img' => 'tableau.jpg', 'fallback' => '📈'],
        ],
    ],

    'experience' => [
        [
            'role' => ['id' => 'Staff Administrasi - Administration Analysis (Kantor Pusat)', 'en' => 'Staff Administrator - Administration Analysis (Head Office)'],
            'company' => 'PT. Indomarco Prismatama ( Indomaret Group )',
            'period' => ['id' => 'Juli 2026 — Sekarang', 'en' => 'July 2026 — Present'],
            'desc' => [
                'id' => 'Menangani komplain online dari toko Indomaret se-Indonesia. Untuk EDC, berperan sebagai penghubung: membaca komplain toko di Complaint Online, lalu menginputnya secara manual ke web perbaikan EDC yang dibuat oleh tim IT. Mengidentifikasi, melacak, dan mengeskalasi kendala operasional, serta berkoordinasi dengan departemen internal dan mitra eksternal untuk menyelesaikan kendala transaksi.',
                'en' => 'Handling online complaints from Indomaret stores across Indonesia. For EDC, acting as a liaison: reading store complaints in Complaint Online, then manually entering them into the EDC repair web app built by the IT team. Identifying, tracking, and escalating operational issues, and coordinating with internal departments and external partners to resolve transaction-related incidents.',
            ],
            'tags' => [
                'Complaint Online',
                ['id' => 'Penanganan Komplain', 'en' => 'Complaint Handling'],
                ['id' => 'Penghubung EDC', 'en' => 'EDC Liaison'],
                ['id' => 'Input Data', 'en' => 'Data Entry'],
                ['id' => 'Eskalasi Kendala', 'en' => 'Issue Escalation'],
            ],
        ],
        [
            'role' => ['id' => 'Staff Administrasi - Virtual Administrasi (Cabang Tangerang 2)', 'en' => 'Staff Administrator - Virtual Administration (Tangerang 2 Branch)'],
            'company' => 'PT. Indomarco Prismatama ( Indomaret Group )',
            'period' => ['id' => 'November 2022 — Juli 2026', 'en' => 'November 2022 — July 2026'],
            'desc' => [
                'id' => 'Menangani komplain toko, merekap data EDC serta mengurus pemasangan, penarikan, dan penukaran EDC ke toko. Menyusun laporan transaksi virtual dari 600+ toko Indomaret, termasuk laporan bulanan pulsa, PLN, dan payment point, serta melakukan analisis dan rekonsiliasi data transaksi untuk menjaga akurasi laporan. Memantau layanan pembayaran digital (EDC, QRIS, pulsa, PLN, payment point, e-money, dan produk virtual lainnya), mengeskalasi kendala operasional, dan bekerja sama dengan departemen internal serta mitra eksternal untuk menyelesaikannya.',
                'en' => 'Handled store complaints, maintained EDC records, and arranged EDC installation, withdrawal, and replacement for stores. Prepared virtual transaction reports covering 600+ Indomaret stores, including monthly mobile top-up, PLN (electricity), and payment point reports, and analyzed and reconciled transaction data to keep reporting accurate. Monitored digital payment services (EDC, QRIS, mobile top-up, PLN, payment point, e-money, and other virtual products), escalated operational issues, and worked with internal departments and external partners to resolve them.',
            ],
            'tags' => [
                'Excel',
                'Pivot Table',
                ['id' => 'Analisis Data', 'en' => 'Data Analysis'],
                ['id' => 'Rekonsiliasi Data', 'en' => 'Data Reconciliation'],
                ['id' => 'Laporan Bulanan', 'en' => 'Monthly Reporting'],
                ['id' => 'Administrasi EDC', 'en' => 'EDC Administration'],
                ['id' => 'Penanganan Komplain', 'en' => 'Complaint Handling'],
            ],
        ],
        [
            'role' => ['id' => 'Mahasiswa Sistem Informasi', 'en' => 'Information Systems Student'],
            'company' => 'Universitas Pamulang Serang',
            'period' => ['id' => '2024 — Sekarang', 'en' => '2024 — Present'],
            'desc' => [
                'id' => 'Mempelajari fondasi sistem informasi, basis data, dan analitik data secara akademis. Aktif mengerjakan proyek data pipeline, dashboard BI, dan eksplorasi machine learning sebagai bagian dari pengembangan diri.',
                'en' => 'Studying information systems foundations, databases, and data analytics academically. Actively working on data pipeline projects, BI dashboards, and machine learning exploration as part of self-development.',
            ],
            'tags' => ['Python', 'SQL', 'KNIME', 'Power BI'],
        ],
        [
            'role' => ['id' => 'Data Analyst (Belajar Mandiri)', 'en' => 'Data Analyst (Self-Learning)'],
            'company' => 'Independent',
            'period' => ['id' => '2025 — Sekarang', 'en' => '2025 — Present'],
            'desc' => [
                'id' => 'Secara mandiri mendalami ekosistem data analytics melalui kursus, proyek pribadi, dan sertifikasi. Berfokus pada ETL pipeline, visualisasi data, dan Business Intelligence untuk mendukung pengambilan keputusan berbasis data.',
                'en' => 'Independently exploring the data analytics ecosystem through courses, personal projects, and certifications. Focused on ETL pipelines, data visualization, and Business Intelligence to support data-driven decision making.',
            ],
            'tags' => ['Tableau', 'Power BI', 'Pandas', 'ETL'],
        ],
    ],

    // tags: [label, kelas warna]. done: true = Selesai, false = Dalam Proses.
    'projects' => [
        [
            'icon' => 'fa-solid fa-table-list',
            'tags' => [['Excel', 'green'], ['Automation', 'blue']],
            'name' => 'Automated Admin Report',
            'cats' => ['Excel'],
            'desc' => [
                'id' => 'Dashboard otomatis untuk laporan administrasi harian menggunakan Excel dengan Pivot Table dan macro — memangkas waktu pelaporan dari 2 jam menjadi 15 menit.',
                'en' => 'Automated dashboard for daily admin reports using Excel with Pivot Tables and macros — cutting reporting time from 2 hours to 15 minutes.',
            ],
            'done' => true,
            'stack' => 'Excel · VBA',
        ],
        [
            'icon' => 'fa-solid fa-chart-line',
            'tags' => [['Google Sheets', 'teal'], ['BI', 'amber']],
            'name' => 'Sales Tracker Dashboard',
            'cats' => ['BI'],
            'desc' => [
                'id' => 'Dashboard penjualan real-time di Google Sheets dengan visualisasi tren, filter dinamis, dan ringkasan KPI — terhubung ke Google Forms sebagai input data otomatis.',
                'en' => 'Real-time sales dashboard in Google Sheets with trend visualization, dynamic filters, and KPI summaries — connected to Google Forms as automatic data input.',
            ],
            'done' => true,
            'stack' => 'Sheets · Apps Script',
        ],
        [
            'icon' => 'fa-solid fa-gears',
            'tags' => [['KNIME', 'purple'], ['ETL', 'blue']],
            'name' => 'Data Cleaning Pipeline',
            'cats' => ['ETL'],
            'desc' => [
                'id' => 'Pipeline ETL dengan KNIME untuk membersihkan dan mentransformasi dataset mentah dari berbagai sumber sebelum dianalisis — mengurangi missing value hingga 90%.',
                'en' => 'ETL pipeline with KNIME to clean and transform raw datasets from multiple sources before analysis — reducing missing values by up to 90%.',
            ],
            'done' => true,
            'stack' => 'KNIME · ETL',
        ],
        [
            'icon' => 'fa-brands fa-python',
            'tags' => [['Python', 'green'], ['SQL', 'blue']],
            'name' => 'Student Data Analysis',
            'cats' => ['Python'],
            'desc' => [
                'id' => 'Analisis data akademik mahasiswa menggunakan Python (Pandas, Matplotlib) dan SQL — mengidentifikasi pola performa dan faktor yang mempengaruhi IPK.',
                'en' => 'Academic data analysis using Python (Pandas, Matplotlib) and SQL — identifying performance patterns and factors affecting GPA.',
            ],
            'done' => false,
            'stack' => 'Python · SQL',
        ],
        [
            'icon' => 'fa-solid fa-chart-pie',
            'tags' => [['BI', 'amber'], ['Dashboard', 'teal']],
            'cats' => ['BI', 'Python'],
            'name' => ['id' => 'BI Prototype — Organisasi', 'en' => 'BI Prototype — Organization'],
            'desc' => [
                'id' => 'Prototipe Business Intelligence untuk memetakan performa divisi organisasi kampus — trend analysis, perbandingan periode, dan insight actionable berbasis data.',
                'en' => 'Business Intelligence prototype to map campus organization division performance — trend analysis, period comparisons, and actionable data-driven insights.',
            ],
            'done' => false,
            'stack' => 'Sheets · Python',
        ],
    ],

    'certificates' => [
        [
            'img' => 'reno1.jpg',
            'name' => ['id' => 'Webinar: Introduction & Implementasi IPv6 Addressing', 'en' => 'Webinar: Introduction & Implementation of IPv6 Addressing'],
            'issuer' => 'ID-Networkers',
            'year' => '2025',
        ],
        [
            'img' => 'reno2.jpg',
            'name' => ['id' => 'Webinar: How to Determine Email Phishing', 'en' => 'Webinar: How to Determine Email Phishing'],
            'issuer' => 'ID-Networkers',
            'year' => '2025',
        ],
        [
            'img' => 'reno3.png',
            'name' => 'Intro to Data Analytics',
            'issuer' => 'RevoU Mini Course',
            'year' => '2026',
        ],
        [
            'img' => 'reno4.png',
            'name' => 'Bootcamp Data Analyst with Excel (Batch 25)',
            'issuer' => 'DQLab',
            'year' => '2026',
        ],
        [
            'img' => 'reno5.png',
            'name' => ['id' => 'SQL 101: Belajar SQL dari Nol', 'en' => 'SQL 101: Learn SQL from Scratch'],
            'issuer' => 'Ngulik Data',
            'year' => '2026',
        ],
    ],
];
