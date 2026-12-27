<?php

namespace Database\Seeders;

use App\Models\Capability;
use App\Models\CompanyPillar;
use App\Models\Partner;
use App\Models\PlatformStep;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Solution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User (idempotent: never overwrite existing admin's password on re-seed)
        $adminEmail = env('ADMIN_EMAIL', 'admin@dotscorporate.com');
        $adminPassword = env('ADMIN_PASSWORD', 'password123');

        $admin = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'DOTS Admin',
                'is_admin' => true,
                'password' => Hash::make($adminPassword),
            ]
        );

        if (! $admin->is_admin) {
            $admin->forceFill(['is_admin' => true])->save();
        }

        // 2. Site Settings (only seed defaults when key does not exist yet)
        SiteSetting::firstOrCreate(
            ['key' => 'hero'],
            ['value' => [
                'badge' => [
                    'en' => 'PT. Digital Otentikasi Teknologi Semesta (DOTS)',
                    'id' => 'PT. Digital Otentikasi Teknologi Semesta (DOTS)',
                ],
                'headline1' => [
                    'en' => 'Smart Innovation for',
                    'id' => 'Inovasi Cerdas untuk',
                ],
                'headline2' => [
                    'en' => 'a Connected World',
                    'id' => 'Dunia yang Terkoneksi',
                ],
                'desc' => [
                    'en' => 'DOTS develops IoT, automation, and AI vision systems that improve business efficiency and security across corporate properties, parking operations, manufacturing, farming, and smart cities.',
                    'id' => 'DOTS mengembangkan sistem IoT, otomasi, dan AI vision untuk meningkatkan efisiensi bisnis dan keamanan pada properti korporat, operasional parkir, manufaktur, pertanian, hingga smart city.',
                ],
                'primary' => [
                    'en' => 'View All Solutions',
                    'id' => 'Lihat Daftar Solusi',
                ],
                'secondary' => [
                    'en' => 'Schedule a Consultation',
                    'id' => 'Jadwalkan Konsultasi',
                ],
            ]]
        );

        SiteSetting::firstOrCreate(
            ['key' => 'about_stats'],
            ['value' => [
                'en' => [],
                'id' => [],
            ]]
        );

        SiteSetting::firstOrCreate(
            ['key' => 'contact_info'],
            ['value' => [
                'address' => [
                    'TRIO Building',
                    'Jl. Mampang Prapatan Raya No.17E-F',
                    'RT.004/RW 006, Mampang Prapatan',
                    'Jakarta Selatan 12790',
                ],
                'email' => 'marketing@dotscorporate.com',
                'phones' => ['+62 878-3811-3470', '+62 813-1538-8229'],
                'map_label' => 'TRIO Building, Mampang Prapatan, Jakarta Selatan',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=TRIO+Building+Jl+Mampang+Prapatan+Raya+No+17E-F+Jakarta+Selatan+12790',
            ]]
        );

        // 3. Company Mission Pillars (aligned with Company Profile PDF Page 2)
        if (CompanyPillar::count() === 0) {
            $pillars = [
                [
                    'icon' => 'cpu',
                    'title' => [
                        'en' => 'IoT & AI-Driven Automation',
                        'id' => 'Solusi IoT & Otomasi Berbasis AI',
                    ],
                    'description' => [
                        'en' => 'Delivering practical IoT systems and AI automation technologies for businesses and operational teams.',
                        'id' => 'Menghadirkan solusi IoT dan teknologi otomasi berbasis AI yang praktis untuk kebutuhan bisnis dan operasional.',
                    ],
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'refresh-cw',
                    'title' => [
                        'en' => 'Conventional System Digitalization',
                        'id' => 'Digitalisasi Sistem Konvensional',
                    ],
                    'description' => [
                        'en' => 'Upgrading conventional hardware and improving existing systems into connected digital operations.',
                        'id' => 'Membuat terobosan digitalisasi dengan memutakhirkan sistem konvensional dan menyempurnakan sistem yang sudah berjalan.',
                    ],
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'leaf',
                    'title' => [
                        'en' => 'Efficiency & Sustainability',
                        'id' => 'Efisiensi & Keberlanjutan',
                    ],
                    'description' => [
                        'en' => 'Building connected systems where operational efficiency, energy sustainability, and measurable progress work together.',
                        'id' => 'Mewujudkan lingkungan terkoneksi yang mengedepankan efisiensi operasional, keberlanjutan energi, dan kemajuan berkelanjutan.',
                    ],
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'handshake',
                    'title' => [
                        'en' => 'Cross-Industry Strategic Partnerships',
                        'id' => 'Kemitraan Strategis Lintas Industri',
                    ],
                    'description' => [
                        'en' => 'Working closely with partners across diverse industries, combining domain expertise for reliable project delivery.',
                        'id' => 'Membangun kemitraan strategis lintas industri dengan menyinergikan keahlian teknis untuk hasil implementasi optimal.',
                    ],
                    'sort_order' => 4,
                ],
            ];

            foreach ($pillars as $pillar) {
                CompanyPillar::create($pillar);
            }
        }

        // 4. Core Capabilities (aligned with Company Profile PDF Pages 3-7)
        if (Capability::count() === 0) {
            $capabilities = [
                [
                    'badge' => ['en' => 'AI Engine', 'id' => 'AI Engine'],
                    'title' => ['en' => 'ANPR (Automatic Number Plate Recognition)', 'id' => 'ANPR (Automatic Number Plate Recognition)'],
                    'description' => [
                        'en' => 'Reads vehicle license plates automatically via gate cameras (including EV blue-stripe plates and registered tenant vehicles) with server logging, dashboards, and Excel reporting.',
                        'id' => 'Membaca pelat nomor kendaraan secara otomatis melalui kamera gerbang (termasuk pelat garis biru EV dan kendaraan member) dengan pencatatan server, dashboard, dan laporan Excel.',
                    ],
                    'icon' => 'scan-line',
                    'sort_order' => 1,
                ],
                [
                    'badge' => ['en' => 'AI Engine', 'id' => 'AI Engine'],
                    'title' => ['en' => 'OCR & Container Code Recognition', 'id' => 'OCR & Pengenalan Kode Kontainer'],
                    'description' => [
                        'en' => 'Converts text in captured images, from shipping container codes (e.g. EMCU-839236-0) to legacy parking camera photos, into editable and searchable digital records.',
                        'id' => 'Mengonversi teks dari gambar kamera, mulai dari kode kontainer logistik (mis. EMCU-839236-0) hingga foto kamera parkir lama, menjadi data teks digital yang dapat dicari.',
                    ],
                    'icon' => 'file-text',
                    'sort_order' => 2,
                ],
                [
                    'badge' => ['en' => 'AI Engine', 'id' => 'AI Engine'],
                    'title' => ['en' => 'Vehicle Detection & Traffic Analytics', 'id' => 'Vehicle Detection & Analitik Lalu Lintas'],
                    'description' => [
                        'en' => 'Identifies, tracks, and classifies vehicles in live video streams for traffic management, vehicle counting, occupancy monitoring, and automated reporting.',
                        'id' => 'Mengidentifikasi, melacak, dan mengklasifikasikan kendaraan pada stream video untuk manajemen lalu lintas, penghitungan kendaraan, pemantauan okupansi, dan pelaporan.',
                    ],
                    'icon' => 'car-front',
                    'sort_order' => 3,
                ],
                [
                    'badge' => ['en' => 'AI Engine', 'id' => 'AI Engine'],
                    'title' => ['en' => 'Face Recognition', 'id' => 'Face Recognition'],
                    'description' => [
                        'en' => 'Analyzes unique facial features in images and video for building access terminals, smart attendance, security audits, and Ladies Parking Zone ticketing.',
                        'id' => 'Menganalisis fitur unik wajah pada gambar dan video untuk terminal kontrol akses gedung, absensi cerdas, audit keamanan tiket, dan navigasi Zona Parkir Wanita.',
                    ],
                    'icon' => 'scan-face',
                    'sort_order' => 4,
                ],
                [
                    'badge' => ['en' => 'AI Engine', 'id' => 'AI Engine'],
                    'title' => ['en' => 'Object Detection (Factory & Mining)', 'id' => 'Object Detection (Pabrik & Pertambangan)'],
                    'description' => [
                        'en' => 'Identifies and pinpoints specific objects, conveyor items, heavy equipment, and site personnel within camera feeds for manufacturing QC and mining operations.',
                        'id' => 'Mengidentifikasi dan menentukan lokasi spesifik objek, barang di conveyor pabrik, alat berat, serta personel di area pertambangan dari stream kamera.',
                    ],
                    'icon' => 'box',
                    'sort_order' => 5,
                ],
                [
                    'badge' => ['en' => 'IoT Integration', 'id' => 'Integrasi IoT'],
                    'title' => ['en' => 'IoT Integration (DotsThing Platform)', 'id' => 'Integrasi IoT (Platform DotsThing)'],
                    'description' => [
                        'en' => 'Connects sensors, actuators, and equipment via Wi-Fi, Bluetooth, Zigbee, and cellular networks to Local and Cloud servers for Industrial IoT, Smart Farming, and Energy Monitoring.',
                        'id' => 'Menghubungkan sensor, aktuator, dan perangkat lapangan melalui Wi-Fi, Bluetooth, Zigbee, dan jaringan seluler ke Local/Cloud server untuk Industrial IoT, Smart Farming, dan Energy Monitoring.',
                    ],
                    'icon' => 'network',
                    'sort_order' => 6,
                ],
                [
                    'badge' => ['en' => 'Automation', 'id' => 'Otomasi'],
                    'title' => ['en' => 'End-to-End Automation Solutions', 'id' => 'Solusi Otomasi End-to-End'],
                    'description' => [
                        'en' => 'Optimizes industrial and facility workflows from manufacturing robotics to smart city infrastructure to raise productivity and reduce operational costs.',
                        'id' => 'Mengoptimalkan proses kerja dari robotika manufaktur hingga infrastruktur smart city untuk meningkatkan produktivitas dan menekan biaya operasional.',
                    ],
                    'icon' => 'cog',
                    'sort_order' => 7,
                ],
                [
                    'badge' => ['en' => 'Consultancy', 'id' => 'Konsultasi'],
                    'title' => ['en' => 'IoT & Automation Consultancy Services', 'id' => 'Layanan Konsultasi IoT & Otomasi'],
                    'description' => [
                        'en' => 'Works closely with client stakeholders to define tailored IoT, AI vision, and automation architectures aligned with operational targets.',
                        'id' => 'Bekerja bersama tim klien untuk merancang strategi implementasi IoT, AI vision, dan otomasi yang sesuai dengan target operasional bisnis.',
                    ],
                    'icon' => 'compass',
                    'sort_order' => 8,
                ],
            ];

            foreach ($capabilities as $cap) {
                Capability::create($cap);
            }
        }

        // 5. Official 16 Solutions Catalog (Company Profile PDF Pages 8-10)
        if (Solution::count() === 0) {
            $solutions = [
                // AI Solutions (9 items - PDF Page 9)
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Smart Parking AI', 'id' => 'Smart Parking AI'],
                    'description' => [
                        'en' => 'Automated gate entry, EV blue-stripe detection, member whitelisting, and cloned-plate alerts for commercial and residential parking.',
                        'id' => 'Otomasi gerbang parkir, deteksi pelat EV garis biru, whitelist member, dan peringatan pelat ganda untuk parkir komersial dan residensial.',
                    ],
                    'icon' => 'car-front',
                    'sort_order' => 1,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Vehicle Counting', 'id' => 'Vehicle Counting'],
                    'description' => [
                        'en' => 'Real-time vehicle counting and zone capacity display from CCTV streams for parking lots and roadways.',
                        'id' => 'Penghitungan jumlah kendaraan real-time dan tampilan kapasitas slot dari kamera CCTV untuk area parkir dan jalan raya.',
                    ],
                    'icon' => 'bar-chart-3',
                    'sort_order' => 2,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'People Counting Solution', 'id' => 'People Counting Solution'],
                    'description' => [
                        'en' => 'Visitor traffic counting for malls, lobbies, and public venues to track crowd flow and peak hours.',
                        'id' => 'Penghitungan arus pengunjung pada mal, lobi gedung, dan area publik untuk memantau kepadatan serta jam sibuk.',
                    ],
                    'icon' => 'users',
                    'sort_order' => 3,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Container OCR Code Recognition', 'id' => 'Container OCR Code Recognition'],
                    'description' => [
                        'en' => 'Automated reading of shipping container serial codes at logistics gates and port yards.',
                        'id' => 'Pembacaan otomatis kode seri peti kemas pada gerbang logistik, depo kontainer, dan area pelabuhan.',
                    ],
                    'icon' => 'container',
                    'sort_order' => 4,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Face Recognition Access System', 'id' => 'Face Recognition Access System'],
                    'description' => [
                        'en' => 'Biometric facial verification terminals for secure office, lobby, and restricted area access control.',
                        'id' => 'Terminal verifikasi wajah biometrik untuk kontrol akses kantor, lobi gedung, dan area terbatas.',
                    ],
                    'icon' => 'scan-face',
                    'sort_order' => 5,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Smart Gate System', 'id' => 'Smart Gate System'],
                    'description' => [
                        'en' => 'Automated barrier and perimeter gate control integrated with ANPR, biometric verification, and whitelist relays.',
                        'id' => 'Kontrol palang dan gerbang otomatis terintegrasi dengan ANPR, verifikasi biometrik, dan relai whitelist.',
                    ],
                    'icon' => 'shield-check',
                    'sort_order' => 6,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Smart Attendance System', 'id' => 'Smart Attendance System'],
                    'description' => [
                        'en' => 'Contactless employee attendance logging using face recognition with anti-spoofing verification.',
                        'id' => 'Pencatatan kehadiran karyawan tanpa sentuh berbasis pengenalan wajah dengan proteksi anti-spoofing.',
                    ],
                    'icon' => 'user-check',
                    'sort_order' => 7,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Smart QC AI System', 'id' => 'Smart QC AI System'],
                    'description' => [
                        'en' => 'Camera-based quality control inspection for truck loads, production lines, and industrial material verification.',
                        'id' => 'Inspeksi kendali mutu berbasis kamera AI untuk muatan truk, lini produksi, dan verifikasi material industri.',
                    ],
                    'icon' => 'check-square',
                    'sort_order' => 8,
                ],
                [
                    'category' => 'ai',
                    'title' => ['en' => 'Smart Valet Parking', 'id' => 'Smart Valet Parking'],
                    'description' => [
                        'en' => 'Digital valet tracking combining plate capture, vehicle condition records, and fast retrieval workflows.',
                        'id' => 'Pencatatan valet digital yang memadukan tangkapan pelat nomor, dokumentasi kondisi kendaraan, dan pengambilan cepat.',
                    ],
                    'icon' => 'key-round',
                    'sort_order' => 9,
                ],

                // IoT & Automation Solutions (7 items - PDF Page 10)
                [
                    'category' => 'iot_automation',
                    'title' => ['en' => 'Energy Monitoring System', 'id' => 'Energy Monitoring System'],
                    'description' => [
                        'en' => 'Real-time electrical load and utility consumption tracking across buildings and industrial panels.',
                        'id' => 'Pemantauan beban listrik dan konsumsi energi secara real-time pada panel gedung maupun fasilitas industri.',
                    ],
                    'icon' => 'gauge',
                    'sort_order' => 10,
                ],
                [
                    'category' => 'iot_automation',
                    'title' => ['en' => 'Smart Farming System', 'id' => 'Smart Farming System'],
                    'description' => [
                        'en' => 'IoT environmental sensors and automated irrigation controls for agricultural fields and greenhouses.',
                        'id' => 'Sensor lingkungan IoT dan kontrol irigasi otomatis untuk lahan pertanian dan rumah kaca.',
                    ],
                    'icon' => 'sprout',
                    'sort_order' => 11,
                ],
                [
                    'category' => 'iot_automation',
                    'title' => ['en' => 'Smart Toilet Management', 'id' => 'Smart Toilet Management'],
                    'description' => [
                        'en' => 'Occupancy, air quality, and maintenance alert sensors for high-traffic commercial restrooms.',
                        'id' => 'Sensor okupansi, kualitas udara, dan notifikasi kebersihan untuk fasilitas toilet gedung komersial.',
                    ],
                    'icon' => 'activity',
                    'sort_order' => 12,
                ],
                [
                    'category' => 'iot_automation',
                    'title' => ['en' => 'Smart Building System', 'id' => 'Smart Building System'],
                    'description' => [
                        'en' => 'Centralized monitoring and automation of lighting, HVAC, access control, and facility utilities.',
                        'id' => 'Pemantauan dan otomasi terpusat untuk pencahayaan, HVAC, kontrol akses, dan utilitas gedung.',
                    ],
                    'icon' => 'building-2',
                    'sort_order' => 13,
                ],
                [
                    'category' => 'iot_automation',
                    'title' => ['en' => 'Robotics System at Manufacture', 'id' => 'Robotics System at Manufacture'],
                    'description' => [
                        'en' => 'Industrial robotic arm integration for palletizing, material handling, and automated factory lines.',
                        'id' => 'Integrasi lengan robot industri untuk palletizing, pemindahan material, dan lini manufaktur otomatis.',
                    ],
                    'icon' => 'cog',
                    'sort_order' => 14,
                ],
                [
                    'category' => 'iot_automation',
                    'title' => ['en' => 'Nursery Plant Controlling & Monitoring', 'id' => 'Nursery Plant Controlling & Monitoring'],
                    'description' => [
                        'en' => 'Automated control panels and sensor telemetry for nursery climate, moisture, and watering schedules.',
                        'id' => 'Panel kontrol otomatis dan telemetri sensor untuk suhu, kelembapan, serta jadwal penyiraman pembibitan tanaman.',
                    ],
                    'icon' => 'thermometer',
                    'sort_order' => 15,
                ],
                [
                    'category' => 'iot_automation',
                    'title' => ['en' => 'Automatic kWh Reading', 'id' => 'Automatic kWh Reading'],
                    'description' => [
                        'en' => 'Automated digital kWh meter data acquisition for tenant billing and utility reporting without manual rounds.',
                        'id' => 'Pembacaan meter kWh otomatis secara digital untuk pencatatan tagihan tenant dan pelaporan utilitas.',
                    ],
                    'icon' => 'gauge',
                    'sort_order' => 16,
                ],
            ];

            foreach ($solutions as $solution) {
                Solution::create($solution);
            }
        }

        // 6. Projects (Featured case study + all Company Profile PDF Page 11 implementations)
        if (Project::count() === 0) {
            Project::create([
                'client_name' => 'Menara Bank Danamon',
                'category' => [
                    'en' => 'Smart Attendance & Biometric Control',
                    'id' => 'Akses Biometrik & Absensi Cerdas',
                ],
                'title' => [
                    'en' => 'Hikvision MinMoe Biometric Access Control System',
                    'id' => 'Sistem Kontrol Akses Biometrik Hikvision MinMoe',
                ],
                'description' => [
                    'en' => 'Integrated Hikvision hardware terminals into Menara Bank Danamon access gates with deep learning face verification and anti-spoofing checks.',
                    'id' => 'Integrasi terminal perangkat keras Hikvision di gerbang akses Menara Bank Danamon dengan verifikasi wajah deep learning dan proteksi anti-spoofing.',
                ],
                'points' => [
                    'en' => [
                        'Integrated Hikvision MinMoe series terminals at main building access points.',
                        'Deep Learning algorithms for real-time face detection and verification.',
                        'Direct integration with DotsThing cloud and local server architecture.',
                        'Anti-spoofing security checks to prevent biometric fraud.',
                    ],
                    'id' => [
                        'Integrasi Hikvision Terminal seri MinMoe di titik akses utama gedung.',
                        'Algoritma Deep Learning untuk deteksi dan verifikasi wajah real-time.',
                        'Integrasi langsung dengan arsitektur cloud dan server lokal DotsThing.',
                        'Proteksi anti-spoofing untuk mencegah pemalsuan biometrik.',
                    ],
                ],
                'tags' => ['Hikvision Integrated', 'DotsThing Sync', 'Face Biometrics'],
                'is_featured' => true,
                'sort_order' => 1,
            ]);

            $otherProjects = [
                [
                    'client_name' => 'Sky Parking & Lippo Mall Puri',
                    'title' => ['en' => 'Smart Parking LPR & EV ANPR', 'id' => 'Smart Parking LPR & EV ANPR'],
                    'category' => ['en' => 'Sky Parking / Lippo Mall Puri', 'id' => 'Sky Parking / Lippo Mall Puri'],
                    'description' => [
                        'en' => 'Deployed LPR/ANPR plate recognition dashboards, EV plate detection, OCR conversion, and automated barrier control across retail parking bays.',
                        'id' => 'Implementasi dashboard LPR/ANPR, deteksi pelat EV, konversi OCR, dan kontrol palang otomatis di area parkir properti retail.',
                    ],
                    'icon' => 'car-front',
                    'sort_order' => 2,
                ],
                [
                    'client_name' => 'Linknet',
                    'title' => ['en' => 'Smart Vehicle Counting & Vehicle Detection', 'id' => 'Smart Vehicle Counting & Vehicle Detection'],
                    'category' => ['en' => 'Linknet', 'id' => 'Linknet'],
                    'description' => [
                        'en' => 'CCTV video stream vehicle detection and real-time LED counter integration to monitor traffic flow and live slot availability.',
                        'id' => 'Deteksi kendaraan dari stream CCTV dan integrasi papan penghitung LED real-time untuk memantau arus lalu lintas serta ketersediaan slot.',
                    ],
                    'icon' => 'bar-chart-3',
                    'sort_order' => 3,
                ],
                [
                    'client_name' => 'Ithaca Resources',
                    'title' => ['en' => 'Smart Totem & Energy Monitoring', 'id' => 'Smart Totem & Energy Monitoring'],
                    'category' => ['en' => 'Ithaca Resources', 'id' => 'Ithaca Resources'],
                    'description' => [
                        'en' => 'Delivered digital parking availability totems (Smart Totem), whitelist auto-gate relays, and utility room energy monitoring.',
                        'id' => 'Implementasi papan informasi parkir digital (Smart Totem), auto-gate whitelist, dan sistem pemantauan energi ruang utilitas.',
                    ],
                    'icon' => 'gauge',
                    'sort_order' => 4,
                ],
                [
                    'client_name' => 'Commercial Parking Operators',
                    'title' => ['en' => 'Zoning Parking Solutions', 'id' => 'Zoning Parking Solutions'],
                    'category' => ['en' => 'Multi-Camera Parking Management', 'id' => 'Manajemen Parkir Multi-Kamera'],
                    'description' => [
                        'en' => 'Multi-camera zone monitoring across basement and floor clusters to track slot occupancy and detect double-plate anomalies.',
                        'id' => 'Pemantauan zona multi-kamera pada area basement dan lantai parkir untuk melacak okupansi slot serta mendeteksi anomali pelat ganda.',
                    ],
                    'icon' => 'camera',
                    'sort_order' => 5,
                ],
                [
                    'client_name' => 'Industrial Manufacturing',
                    'title' => ['en' => 'Robotics Automation', 'id' => 'Robotics Automation'],
                    'category' => ['en' => 'Manufacturing Automation', 'id' => 'Otomasi Manufaktur'],
                    'description' => [
                        'en' => 'Robotic arm integration for automated box palletizing and production line handling in manufacturing facilities.',
                        'id' => 'Integrasi lengan robot untuk palletizing kotak otomatis dan penanganan lini produksi di fasilitas manufaktur.',
                    ],
                    'icon' => 'cog',
                    'sort_order' => 6,
                ],
                [
                    'client_name' => 'Logistics & Mining',
                    'title' => ['en' => 'Smart QC AI System', 'id' => 'Smart QC AI System'],
                    'category' => ['en' => 'AI Visual Inspection', 'id' => 'Inspeksi Visual AI'],
                    'description' => [
                        'en' => 'Overhead camera AI vision verifying truck cargo volume, load coverage, and material quality before dispatch.',
                        'id' => 'Kamera AI overhead untuk memverifikasi muatan truk, cakupan kargo, dan kendali mutu material sebelum pengiriman.',
                    ],
                    'icon' => 'check-square',
                    'sort_order' => 7,
                ],
                [
                    'client_name' => 'AgriTech & Facility Operations',
                    'title' => ['en' => 'Nursery Plant & Smart Toilet Management', 'id' => 'Nursery Plant & Smart Toilet Management'],
                    'category' => ['en' => 'IoT Control & Facility Sensors', 'id' => 'Kontrol IoT & Sensor Fasilitas'],
                    'description' => [
                        'en' => 'Deployed automated PLC/IoT control panels for nursery plant monitoring alongside sensor modules for commercial Smart Toilet management.',
                        'id' => 'Implementasi panel kontrol PLC/IoT otomatis untuk pemantauan pembibitan tanaman serta modul sensor Smart Toilet pada gedung komersial.',
                    ],
                    'icon' => 'activity',
                    'sort_order' => 8,
                ],
            ];

            foreach ($otherProjects as $proj) {
                Project::create($proj);
            }
        }

        // 7. DotsThing IoT Platform Components (aligned with Company Profile PDF Page 6)
        if (PlatformStep::count() === 0) {
            $steps = [
                [
                    'step_number' => 1,
                    'icon' => 'cpu',
                    'title' => ['en' => 'IoT Devices', 'id' => 'Perangkat IoT'],
                    'description' => [
                        'en' => 'Sensors, actuators, and field cameras collecting and transmitting operational data.',
                        'id' => 'Sensor, aktuator, dan kamera lapangan yang mengumpulkan serta mengirimkan data operasional.',
                    ],
                ],
                [
                    'step_number' => 2,
                    'icon' => 'wifi',
                    'title' => ['en' => 'Connectivity', 'id' => 'Konektivitas'],
                    'description' => [
                        'en' => 'Wi-Fi, Bluetooth, Zigbee, and cellular networks enabling data exchange between devices and gateways.',
                        'id' => 'Jaringan Wi-Fi, Bluetooth, Zigbee, dan seluler untuk pertukaran data antar perangkat dan gateway.',
                    ],
                ],
                [
                    'step_number' => 3,
                    'icon' => 'server',
                    'title' => ['en' => 'DotsThing IoT Platform', 'id' => 'Platform IoT DotsThing'],
                    'description' => [
                        'en' => 'IoT Gateway, Local Server, and Cloud Server infrastructure managing and analyzing telemetry data.',
                        'id' => 'Infrastruktur IoT Gateway, Local Server, dan Cloud Server untuk mengelola serta menganalisis data telemetri.',
                    ],
                ],
                [
                    'step_number' => 4,
                    'icon' => 'layout-dashboard',
                    'title' => ['en' => 'IoT Applications', 'id' => 'Aplikasi IoT'],
                    'description' => [
                        'en' => 'User dashboards and alerts for Industrial IoT, Smart Farming, Energy Monitoring, and Smart Buildings.',
                        'id' => 'Aplikasi dan notifikasi operasional untuk Industrial IoT, Smart Farming, Energy Monitoring, dan Smart Building.',
                    ],
                ],
            ];

            foreach ($steps as $step) {
                PlatformStep::create($step);
            }
        }

        // 8. Partners & Clients (PDF Page 11 clients + existing partners)
        if (Partner::count() === 0) {
            $partners = [
                ['name' => 'Sky Parking', 'website_url' => null, 'sort_order' => 1],
                ['name' => 'Lippo Mall Puri', 'website_url' => 'https://www.lippomalls.com', 'sort_order' => 2],
                ['name' => 'Linknet', 'website_url' => 'https://www.linknet.co.id', 'sort_order' => 3],
                ['name' => 'Ithaca Resources', 'website_url' => null, 'sort_order' => 4],
                ['name' => 'Bank Danamon', 'website_url' => 'https://www.danamon.co.id', 'sort_order' => 5],
                ['name' => 'Hikvision', 'website_url' => 'https://www.hikvision.com', 'sort_order' => 6],
            ];

            foreach ($partners as $p) {
                Partner::create($p);
            }
        }
    }
}
