<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'amon@teslatech.my.id'],
            ['name' => 'Amon', 'password' => 'gantengmax'],
        );

        if (Profile::query()->exists()) {
            return;
        }

        $this->seedProfile();
        $this->seedExperiences();
        $this->seedEducations();
        $this->seedSkills();
        $this->seedPortfolios();
        $this->seedCertifications();

        Message::query()->create([
            'name' => 'Rina Kusuma',
            'contact' => 'rina.kusuma@example.com',
            'subject' => 'Penawaran proyek jaringan kantor cabang',
            'body' => 'Halo, kami tertarik bekerja sama untuk instalasi jaringan dan hotspot di 3 kantor cabang. Apakah bisa dijadwalkan diskusi minggu depan?',
        ]);
    }

    /**
     * Seed the main profile.
     */
    private function seedProfile(): void
    {
        Profile::query()->create([
            'full_name' => 'Amon',
            'headline' => 'Network Engineer & Full-Stack Web Developer',
            'bio' => 'Saya membangun infrastruktur jaringan yang andal dan aplikasi web yang rapi. Berpengalaman lebih dari 7 tahun menangani ISP lokal, jaringan korporat berbasis MikroTik, serta pengembangan sistem billing dan dashboard monitoring dengan Laravel.',
            'email' => 'amon@teslatech.my.id',
            'phone' => '0812-3456-7890',
            'location' => 'Yogyakarta, Indonesia',
            'availability_status' => 'Available for Freelance',
            'github_url' => 'https://github.com/',
            'linkedin_url' => 'https://www.linkedin.com/',
            'website_url' => 'https://teslatech.my.id',
            'logo' => $this->storeAsset('logo.jpg', 'brand'),
            'avatar' => $this->storeAsset('avatar.jpg', 'avatars'),
            'hero_image' => $this->storeAsset('hero.jpg', 'hero'),
        ]);
    }

    /**
     * Copy a bundled placeholder image to the public disk.
     */
    private function storeAsset(string $filename, string $directory): ?string
    {
        $path = database_path('seeders/assets/'.$filename);

        if (! is_file($path)) {
            return null;
        }

        return Storage::disk('public')->putFile($directory, new File($path)) ?: null;
    }

    /**
     * Seed work experiences.
     */
    private function seedExperiences(): void
    {
        $experiences = [
            [
                'position' => 'Lead Network Engineer',
                'company' => 'PT Tesla Teknologi Nusantara',
                'location' => 'Yogyakarta',
                'employment_type' => 'Full-time',
                'start_date' => '2022-03-01',
                'end_date' => null,
                'is_current' => true,
                'description' => "Merancang ulang backbone jaringan fiber untuk 2.500+ pelanggan rumahan dan korporat.\nMenerapkan routing OSPF & BGP multi-upstream dengan failover otomatis, uptime naik menjadi 99,95%.\nMembangun sistem monitoring berbasis Laravel + SNMP yang memangkas waktu deteksi gangguan hingga 70%.",
            ],
            [
                'position' => 'Backend Developer',
                'company' => 'Digital Kreasi Studio',
                'location' => 'Remote',
                'employment_type' => 'Contract',
                'start_date' => '2020-01-01',
                'end_date' => '2022-02-28',
                'is_current' => false,
                'description' => "Mengembangkan REST API untuk aplikasi kasir dan inventori yang dipakai 120+ toko.\nMengoptimalkan query database sehingga waktu respons rata-rata turun dari 900 ms ke 180 ms.\nMenyusun pipeline deployment otomatis ke VPS dengan zero-downtime.",
            ],
            [
                'position' => 'Network Technician',
                'company' => 'Jogja Media Net',
                'location' => 'Sleman',
                'employment_type' => 'Full-time',
                'start_date' => '2017-06-01',
                'end_date' => '2019-12-31',
                'is_current' => false,
                'description' => "Instalasi dan aktivasi pelanggan wireless & FTTH.\nKonfigurasi hotspot MikroTik, manajemen bandwidth, dan User Manager.\nMenangani troubleshooting lapangan dan dokumentasi topologi.",
            ],
        ];

        foreach ($experiences as $index => $experience) {
            Experience::query()->create([...$experience, 'sort_order' => $index + 1]);
        }
    }

    /**
     * Seed education history.
     */
    private function seedEducations(): void
    {
        Education::query()->create([
            'institution' => 'Universitas Teknologi Yogyakarta',
            'degree' => 'S1 Teknik Informatika',
            'start_year' => 2013,
            'end_year' => 2017,
            'description' => 'IPK 3,62 / 4,00 — Skripsi: Implementasi Load Balancing PCC pada Jaringan ISP Skala Kecil.',
            'sort_order' => 1,
        ]);

        Education::query()->create([
            'institution' => 'SMK Negeri 2 Yogyakarta',
            'degree' => 'Teknik Komputer dan Jaringan',
            'start_year' => 2010,
            'end_year' => 2013,
            'sort_order' => 2,
        ]);
    }

    /**
     * Seed skills grouped by category.
     */
    private function seedSkills(): void
    {
        $skills = [
            'Networking & Infrastructure' => ['MikroTik RouterOS' => 95, 'OSPF / BGP Routing' => 85, 'FTTH / GPON' => 80, 'Linux Server' => 88],
            'Backend & Web Development' => ['PHP & Laravel' => 92, 'MySQL / SQLite' => 85, 'REST API Design' => 88, 'Tailwind CSS & Alpine.js' => 80],
            'Tools & DevOps' => ['Git' => 85, 'Docker' => 70, 'Nginx' => 82, 'Zabbix / Grafana' => 75],
        ];

        $order = 1;

        foreach ($skills as $category => $items) {
            foreach ($items as $name => $proficiency) {
                Skill::query()->create([
                    'name' => $name,
                    'category' => $category,
                    'proficiency' => $proficiency,
                    'sort_order' => $order++,
                ]);
            }
        }
    }

    /**
     * Seed portfolio projects.
     */
    private function seedPortfolios(): void
    {
        $portfolios = [
            [
                'title' => 'Sistem Billing ISP Otomatis',
                'category' => 'Web App',
                'summary' => 'Billing pelanggan internet dengan isolir otomatis via API MikroTik dan notifikasi WhatsApp.',
                'description' => "Aplikasi billing untuk ISP lokal yang mengelola paket, tagihan bulanan, dan pembayaran. Pelanggan yang menunggak otomatis diisolir melalui API RouterOS dan dibuka kembali setelah pembayaran terverifikasi.\n\nDilengkapi laporan keuangan, multi-router, dan notifikasi tagihan via WhatsApp gateway.",
                'technologies' => ['Laravel', 'MikroTik API', 'MySQL', 'Alpine.js'],
                'demo_url' => 'https://teslatech.my.id',
                'is_featured' => true,
            ],
            [
                'title' => 'Redesign Backbone Fiber Kampus',
                'category' => 'Networking',
                'summary' => 'Migrasi jaringan kampus ke topologi ring fiber dengan redundansi penuh.',
                'description' => 'Perencanaan dan implementasi jaringan fiber optik ring untuk 8 gedung, VLAN per fakultas, dan routing dinamis OSPF. Downtime tahunan berkurang drastis berkat jalur redundan.',
                'technologies' => ['OSPF', 'VLAN', 'FTTH', 'MikroTik CCR'],
                'is_featured' => true,
            ],
            [
                'title' => 'Dashboard Monitoring Jaringan',
                'category' => 'Web App',
                'summary' => 'Dashboard real-time trafik, status perangkat, dan alert gangguan.',
                'description' => 'Mengumpulkan data SNMP dari ratusan perangkat dan menampilkannya dalam grafik real-time. Alert dikirim ke Telegram ketika perangkat down atau trafik melebihi ambang batas.',
                'technologies' => ['Laravel', 'SNMP', 'Chart.js', 'Telegram Bot'],
                'repository_url' => 'https://github.com/',
            ],
            [
                'title' => 'Hotspot Voucher Kafe',
                'category' => 'Networking',
                'summary' => 'Sistem hotspot berbasis voucher dengan halaman login kustom.',
                'description' => 'Konfigurasi hotspot MikroTik dengan pembatasan bandwidth per voucher, halaman login bermerek, dan laporan penjualan voucher harian.',
                'technologies' => ['MikroTik Hotspot', 'User Manager', 'HTML/CSS'],
            ],
            [
                'title' => 'Otomasi Deployment VPS',
                'category' => 'DevOps',
                'summary' => 'Skrip provisioning server Laravel siap produksi dalam hitungan menit.',
                'description' => 'Kumpulan skrip untuk menyiapkan Nginx, PHP-FPM, SSL Let\'s Encrypt, firewall, dan deployment zero-downtime pada VPS Ubuntu.',
                'technologies' => ['Bash', 'Nginx', 'Ubuntu', 'GitHub Actions'],
                'repository_url' => 'https://github.com/',
            ],
        ];

        foreach ($portfolios as $index => $portfolio) {
            Portfolio::query()->create([
                ...$portfolio,
                'slug' => Str::slug($portfolio['title']),
                'sort_order' => $index + 1,
            ]);
        }
    }

    /**
     * Seed certifications.
     */
    private function seedCertifications(): void
    {
        $certifications = [
            ['name' => 'MikroTik Certified Routing Engineer (MTCRE)', 'issuer' => 'MikroTik', 'year' => 2021, 'credential_id' => '2108-MTCRE-0123'],
            ['name' => 'MikroTik Certified Network Associate (MTCNA)', 'issuer' => 'MikroTik', 'year' => 2018, 'credential_id' => '1805-MTCNA-0456'],
            ['name' => 'Cisco Certified Network Associate (CCNA)', 'issuer' => 'Cisco', 'year' => 2019],
            ['name' => 'Junior Web Developer', 'issuer' => 'BNSP', 'year' => 2020],
        ];

        foreach ($certifications as $index => $certification) {
            Certification::query()->create([...$certification, 'sort_order' => $index + 1]);
        }
    }
}
