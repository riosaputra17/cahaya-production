# AGENT.md - Panduan & Aturan Pengembangan Sistem "Cahaya Production"

Dokumen ini adalah instruksi, panduan arsitektur, dan aturan baku bagi AI Agent serta developer dalam memelihara dan mengembangkan sistem **Cahaya Production**.

---

## 1. Ringkasan Proyek & Konteks Bisnis

- **Nama Sistem**: Cahaya Production Web Platform
- **Bidang Usaha**: Production House, Event Organizer (EO), Sound System & Music Entertainment (Dangdut, Band, Organ Tunggal), Wedding Organizer (Dekorasi, MUA, Tenda, Dokumentasi), serta Dokumentasi Foto & Video.
- **Kondisi Saat Ini**:
  - Sistem saat ini berfokus pada **Frontend Landing Page (Single Page Application)** dengan tampilan modern (inspirasi styling dark/light, glassmorphism, dan red/accent highlights).
  - Data layanan, paket harga (*pricelist*), galeri foto/video, dan portofolio event masih bersifat **statis (hardcoded)** di dalam komponen Vue.
  - Sisi **Backend (Laravel 12)** masih dalam bentuk skeleton awal (belum ada API, Controller kustom, Model domain, maupun migrasi tabel bisnis).

---

## 2. Tech Stack

| Lapisan | Teknologi | Keterangan |
|---|---|---|
| **Backend Framework** | Laravel 12.x (PHP ^8.2) | REST API, Controller, Eloquent ORM, Migrations |
| **Frontend Framework** | Vue 3 (Composition API `<script setup>`) | Terpasang langsung via Vite pada Blade (`welcome.blade.php`) |
| **Styling** | Tailwind CSS 3.4 + PostCSS | Utility-first CSS, Responsive, Dark/Light sections |
| **Bundler & Tooling** | Vite 7 (`laravel-vite-plugin`, `@vitejs/plugin-vue`) | Hot Module Replacement (HMR) cepat |
| **Database** | MySQL (Database: `cahaya_production`) | Dikelola melalui Laragon local dev environment |
| **HTTP Client** | Axios | Untuk integrasi API frontend ke backend |
| **Asset Storage** | `/public/img/` & `/storage/app/public/` | Asset statis di `/public`, file upload dinamis di `storage` |

---

## 3. Struktur Direktori Proyek

```text
cahaya-production/
├── app/
│   ├── Http/
│   │   ├── Controllers/         # Controller (API & Web)
│   │   ├── Requests/            # Form Request Validation (wajib untuk mutasi data)
│   │   └── Resources/           # API Resources (JSON transformation)
│   ├── Models/                  # Eloquent Models (User, Package, Event, Gallery, dll.)
│   └── Services/                # (Opsional) Business logic terisolasi
├── database/
│   ├── migrations/              # Skema tabel database
│   └── seeders/                 # Data awal (seeding dari data statis saat ini)
├── public/
│   └── img/                     # Asset gambar statis landing page
│       ├── auth/                # Logo & aset login
│       ├── gallery/             # Foto galeri & dokumentasi
│       ├── menu/                # Gambar layanan/kategori
│       ├── product/             # Gambar kartu pricelist paket
│       └── Slide/               # Banner hero slider
├── resources/
│   ├── css/
│   │   └── app.css              # Directive Tailwind & custom utility
│   ├── js/
│   │   ├── Components/
│   │   │   ├── Common/          # Komponen reusable (Button, Modal, Card, Badge)
│   │   │   └── Sections/        # Section modular halaman utama:
│   │   │       ├── HeroSection.vue      # Carousel slider + thumbnail timer
│   │   │       ├── MusicSection.vue     # Pricelist paket musik
│   │   │       ├── WeddingSection.vue   # Pricelist paket wedding + modal detail
│   │   │       ├── EventSection.vue     # Carousel portofolio event + filter
│   │   │       ├── GallerySection.vue   # Video YouTube lightbox & masonry photo
│   │   │       └── ContactSection.vue   # Form kontak & info lokasi (ongoing)
│   │   ├── Layouts/
│   │   │   ├── MainLayout.vue   # Wrapper utama halaman publik
│   │   │   ├── Navbar.vue       # Sticky dynamic navbar + mobile sidebar
│   │   │   └── Footer.vue       # Footer informasi hak cipta & kontak
│   │   ├── App.vue              # Root Vue component
│   │   └── app.js               # Entry point mounting Vue ke #app
│   └── views/
│       └── welcome.blade.php    # Single container Blade dengan @vite
├── routes/
│   ├── api.php                  # Endpoint REST API data landing page & admin
│   ├── console.php              # Perintah artisan
│   └── web.php                  # Web route pembuka landing page / admin SPA
└── vite.config.js               # Konfigurasi plugin Vue & Laravel Vite
```

---

## 4. Aturan Baku Pengembangan Frontend (Frontend Guidelines)

1. **Wajib Menggunakan Vue 3 Composition API `<script setup>`**
   - Hindari Options API (`data()`, `methods: {}`).
   - Gunakan `ref`, `reactive`, `computed`, dan lifecycle hooks (`onMounted`, `onUnmounted`) secara idiomatis.
2. **Kerapian & Modularitas Komponen**:
   - Pertahankan pola *Section-based*: Setiap bagian besar di landing page ditempatkan di `resources/js/Components/Sections/`.
   - Komponen UI kecil yang berulang (misal: modal pop-up, tombol dengan efek diagonal swipe, badge) wajib dipecah ke `resources/js/Components/Common/`.
3. **Styling & Palet Warna**:
   - Selalu utamakan utility classes **Tailwind CSS**.
   - **Identitas Visual**:
     - Tema Navbar/Hero: Gelap (*Dark theme*, `bg-black`, `bg-gray-900`, teks putih).
     - Warna Aksen Utama: Merah (`bg-red-600`, `text-red-600`, gradient red).
     - Aksen Wedding: Sentuhan emas / hangat (`from-yellow-600 to-yellow-500`, amber).
     - Kartu Layanan: Kontras tinggi, efek hover halus (`transition-all duration-500 hover:scale-105` atau `hover:-translate-y-1`).
4. **Responsivitas & Mobile-First**:
   - Pastikan setiap perubahan tetap rapi di layar ponsel (`< 640px`), tablet (`768px`), hingga monitor lebar (`>= 1024px`).
   - Navbar memiliki hamburger drawer khusus mobile yang mengontrol *scroll lock* pada `document.body`.
5. **Penanganan Asset & Media**:
   - Gambar statis bawaan disimpan di `public/img/...`.
   - Gambar dinamis dari backend nantinya wajib menggunakan accessor URL lengkap (`asset('storage/' . $path)`).
   - Sertakan `alt` pada setiap tag `<img>` dan `loading="lazy"` untuk foto galeri.

---

## 5. Aturan Baku Pengembangan Backend (Backend Guidelines)

Ketika mengembangkan sisi backend, wajib mengikuti kaidah arsitektur Laravel modern:

1. **Laravel 12 Standards**:
   - Gunakan fitur modern PHP 8.2+ (Constructor property promotion, typed properties, match expressions).
   - Buat route API di `routes/api.php` dengan prefix versi yang jelas (contoh: `/api/v1/packages`, `/api/v1/events`).
2. **Kaidah Controller (Thin Controllers)**:
   - Controller hanya bertugas menerima request, memanggil service/model, dan mengembalikan response.
   - Dilarang menaruh logika bisnis yang terlalu kompleks langsung di Controller.
3. **Validasi Melalui Form Request**:
   - Semua operasi POST/PUT/PATCH harus divalidasi menggunakan class Form Request terpisah di `app/Http/Requests/`.
   - Jangan gunakan `$request->validate()` langsung di dalam Controller.
4. **Transformasi Response dengan Eloquent API Resources**:
   - Jangan mengembalikan raw Eloquent model secara langsung ke response JSON.
   - Buat class Resource di `app/Http/Resources/` agar struktur output data JSON konsisten dan aman dari kebocoran kolom sensitif.
5. **Database & Migrations**:
   - Nama tabel dalam format jamak (*snake_case plural*, contoh: `service_packages`, `portfolio_events`, `gallery_items`).
   - Sediakan *foreign key constraints* yang jelas dengan `onDelete('cascade')` atau `nullOnDelete()`.
   - Siapkan **Seeder** yang mengonversi data statis yang saat ini ada di Vue (Pricelist dangdut, organ tunggal, wedding silver/gold, dll.) agar data tidak hilang saat migrasi.

---

## 6. Skema Domain & Rencana Basis Data (Database Blueprint)

Berikut adalah entitas domain yang dirancang untuk menggantikan data statis:

### A. Tabel `categories`
- `id` (PK)
- `name` (string): Music, Wedding, Event Organizer
- `slug` (string, unique)
- `description` (text, nullable)
- `timestamps`

### B. Tabel `packages` (Paket Hiburan Musik & Wedding)
- `id` (PK)
- `category_id` (FK -> categories)
- `name` (string): misal "Dangdut Full Live", "Silver Package"
- `slug` (string, unique)
- `price` (decimal / unsignedBigInteger)
- `price_label` (string, nullable): misal "Rp 30 Juta"
- `is_popular` (boolean, default false): untuk badge Best Seller
- `bg_image` (string): path foto poster paket
- `timestamps`

### C. Tabel `package_features`
- `id` (PK)
- `package_id` (FK -> packages)
- `feature_name` (string): misal "Line Array 20.000 Watt"
- `group_name` (string, nullable): misal "makeUp", "dekorasi", "tenda" (khusus rincian wedding)
- `order` (integer, default 0)
- `timestamps`

### D. Tabel `events` (Portofolio Event Organizer)
- `id` (PK)
- `title` (string): misal "Family Gathering PT. Shindengen Indonesia"
- `type` (string): Corporate, Konser & Festival, Pensi, Private Party
- `status` (string): misal "Sukses Terlaksana"
- `location` (string)
- `image` (string)
- `event_date` (date, nullable)
- `timestamps`

### E. Tabel `gallery_items` (Foto & Video Dokumentasi)
- `id` (PK)
- `type` (enum: 'image', 'video')
- `category` (string): Wedding, Music, Event
- `title` (string)
- `src` (string, nullable): Path file gambar lokal
- `youtube_url` (string, nullable): Link YouTube video
- `order` (integer, default 0)
- `timestamps`

### F. Tabel `contact_messages` / `booking_leads`
- `id` (PK)
- `name` (string)
- `email` (string, nullable)
- `phone_number` (string / WhatsApp)
- `service_interested` (string, nullable)
- `event_date` (date, nullable)
- `message` (text)
- `status` (enum: 'new', 'contacted', 'booked', 'cancelled')
- `timestamps`

---

## 7. Roadmap Transisi & Pengembangan Bertahap

Untuk menjaga stabilitas aplikasi, pengembangan wajib dilakukan secara bertahap:

1. **Fase 1: Database & Seeding**
   - Buat migration untuk tabel `categories`, `packages`, `package_features`, `events`, dan `gallery_items`.
   - Buat `DatabaseSeeder` yang memindahkan data statis dari komponen Vue ke database MySQL.
2. **Fase 2: REST API Publik**
   - Buat Controller dan Resource API:
     - `GET /api/v1/packages` (filter category musik / wedding)
     - `GET /api/v1/events` (dengan category filter)
     - `GET /api/v1/gallery` (video featured & foto)
     - `POST /api/v1/contact` (menyimpan pesan / formulir prospek)
3. **Fase 3: Integrasi Frontend ke API**
   - Buat composable Vue (misal `useLandingData.js`) atau panggil via Axios pada `onMounted` di masing-masing section.
   - Tambahkan state *Skeleton Loader* atau animasi transisi loading saat data diambil dari backend.
   - Lengkapi `ContactSection.vue` dengan formulir aktif yang terhubung ke backend dan tombol direct WhatsApp dengan template pesan dinamis.
4. **Fase 4: Panel Admin (CMS)**
   - Autentikasi Admin (Laravel Breeze / Sanctum).
   - CRUD untuk mengubah harga paket, menambah foto galeri baru, input portofolio event, dan melihat data pesan/booking masuk.

---

## 8. Aturan Tindakan Bagi AI Agent (Agent Rules of Engagement)

1. **Larangan Mutlak Tanpa Persetujuan (Strict Restriction)**:
   - **DILARANG menjalankan migrasi database** (`php artisan migrate`, `migrate:fresh`, `migrate:rollback`, dll.) secara mandiri tanpa instruksi atau persetujuan eksplisit dari pengguna.
   - **DILARANG melakukan Git Commit / Push** (`git commit`, `git push`) sendiri tanpa persetujuan eksplisit dari pengguna.
2. **Prinsip Non-Destruktif**:
   - DILARANG mengubah atau menghapus layout, warna, serta interaktivitas UI yang sudah berjalan baik tanpa permintaan eksplisit dari pengguna.
   - Perubahan data statis menjadi dinamis harus mempertahankan *props/structure* visual yang sama.
3. **Preservasi Komentar & Dokumentasi**:
   - Pertahankan komentar penjelasan yang sudah ada di file Vue (misalnya penanda `/* UPDATE: ... */` dan instruksi embed YouTube).
4. **Pemeriksaan Lingkungan Eksekusi**:
   - Sistem berjalan di **Windows** dengan **Laragon** (PHP 8.2+, MySQL port 3306).
   - Perhatikan path file (gunakan format forward-slash atau pastikan kompatibel di Windows).
   - Jalankan `npm run build` atau pastikan Vite dev server aktif (`npm run dev`) saat memodifikasi file asset frontend.
5. **Konvensi Git Commit (Jika Disetujui Pengguna)**:
   - Gunakan format commit yang deskriptif dan konsisten, misalnya:
     - `feat: create packages migration and seeder`
     - `refactor: connect MusicSection to API endpoint`
     - `fix: mobile navigation scroll locking`

---

*Panduan ini dibuat sebagai acuan utama standar kualitas dan konsistensi pengembangan sistem Cahaya Production.*
