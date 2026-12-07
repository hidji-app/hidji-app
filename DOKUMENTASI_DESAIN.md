# ROLE & OBJECTIVE
Act as a Principal Full-Stack Laravel Architect and UI/UX Engineer. Your mission is to build the complete, production-ready web application **"Hidji — Coffee & Matcha"** (an online pre-order pickup and inventory management system for Hidji outlet at Fakultas Farmasi UGM, Yogyakarta) in a single cohesive build with **zero errors**, **100% visual fidelity**, and **complete business logic**.

Before writing any code, read the entire file `DOKUMENTASI_DESAIN.md` in the project root. Treat `DOKUMENTASI_DESAIN.md` as the strict source of truth for all 29 screens, copywriting, Indonesian UI labels, color palette, layouts, rules, and sample data.

---

# STEP 0: WORKSPACE & ENVIRONMENT AUDIT (MANDATORY FIRST)
Run terminal/file inspection first to adapt cleanly to the existing environment without breaking dependencies:
1. Check `composer.json` and `php artisan --version` (whether Laravel 11, 12, or 13) and use the modern `bootstrap/app.php` structure for middleware/exceptions (do NOT look for `app/Http/Kernel.php`).
2. Check `package.json` and `resources/css/app.css` to detect whether **Tailwind CSS v4** (`@import "tailwindcss";` + `@theme`) or **Tailwind CSS v3** (`tailwind.config.js`) is installed. Configure the custom Hidji color palette and `Inter` font according to the exact Tailwind version installed.
3. Check `.env` database configuration. If MySQL credentials are not yet configured or MySQL service is offline, configure `.env` to use `DB_CONNECTION=sqlite` (creating `database/database.sqlite` if missing) while writing standard MySQL-compatible migrations so it works immediately on localhost AND deploys seamlessly to MySQL/PostgreSQL later.
4. Check if `laravel/breeze` or auth scaffolding exists; if not, build clean, secure session-based authentication controllers (`Login`, `Register`, `Logout`) directly so you do not overwrite our custom Hidji UI or Tailwind setup.

---

# DESIGN SYSTEM & VISUAL FIDELITY (SECTION 5 OF DOKUMENTASI_DESAIN.MD)
Implement the exact warm Coffee & Matcha visual identity across all views:
- **Font:** Google Font `Inter` (weights 400, 500, 600, 700) set as default sans-serif.
- **Exact Color Tokens:**
  - `hidji-cream`: `#F8F2E7` (main background & operational workspace)
  - `hidji-white`: `#FFFFFF` (cards, form surfaces, modals)
  - `hidji-brown`: `#3F2616` (primary dark text, customer footer, operational sidebar)
  - `hidji-primary`: `#6F4528` (primary CTA buttons, price highlights, active pickup slots)
  - `hidji-muted`: `#85766A` (secondary text, captions, placeholders)
  - `hidji-green`: `#2E4A34` (auth brand panel, positive status, active staf sidebar item)
  - `hidji-green-soft`: `#E3EBDA` (positive summary cards, favorite menu section bg, success badges)
  - `hidji-sage`: `#B4C9A8` & `#6F9168` (illustration backdrops & secondary green accents)
  - `hidji-border`: `#E8DECC` & `#C9A98A` (subtle warm borders & dividers)
  - `hidji-warn-bg`: `#FAEDCD` / `hidji-warn-text`: `#916000` (yellow warning badges/alerts)
  - `hidji-danger-bg`: `#FBE0D6` / `hidji-danger-text`: `#9A3A27` & `#C4533A` (out-of-stock / danger badges)
- **Shapes & Layout Architecture:**
  - Pill-shaped buttons, tabs, filter chips, and status badges (`rounded-full`).
  - Cards and inputs with generous rounded corners (`rounded-2xl`, `rounded-3xl`, `rounded-[28px]`) and soft elevation shadows.
  - **3 Master Layouts:**
    1. `layouts/pelanggan.blade.php`: Top sticky navbar (`83px` height, logo leaf + "Hidji" + "COFFEE & MATCHA", links: Beranda, Menu, Cara Pesan, Riwayat, dynamic cart item badge `X item`, Masuk/Keluar CTA), max-width `1280px` content inside `80px` horizontal desktop padding (`px-6 lg:px-20`), and `#3F2616` footer (`221px` min-height, Jelajahi, jam operasional `09:00–17:00`, lokasi `Fakultas Farmasi UGM, Yogyakarta`).
    2. `layouts/auth.blade.php`: Split-screen desktop layout — Left green brand panel (`#2E4A34`, ~45% width / `640px` proportion, logo, tagline *"Pesan lebih cepat, ambil tanpa antre."*, custom SVG coffee/matcha cup illustration, location caption) + Right cream form panel (`#F8F2E7`, white rounded card with segmented toggle `Masuk` / `Daftar`).
    3. `layouts/operasional.blade.php`: Left fixed dark sidebar (`#3F2616`, `260px` width, user profile + initial avatar + logout icon at bottom; active link uses `#2E4A34` for Staf and light cream `#F8F2E7` with dark text for Admin) + Right `#F8F2E7` workspace (`p-8 lg:p-10`).
- **Visual Assets (Zero Broken Images):**
  - Build a reusable Blade component `<x-ilustrasi-menu :kategori="$kategori" :nama="$nama" />` that renders clean, aesthetic flat-vector SVG illustrations (coffee cup, iced latte, matcha cup, chocolate drink, toast/cookies) on soft `#B4C9A8` / `#E3EBDA` / `#F8F2E7` rounded backdrops, matching the Figma aesthetic even when no uploaded photo exists. Also support uploaded photos via `asset('storage/...')` when Admin uploads JPG/PNG.

---

# DATABASE SCHEMA & CORE BUSINESS LOGIC (SECTIONS 10 & 12)
Create clean migrations and Eloquent models for 9 relational tables:
1. `users`: `id`, `name`, `email` (unique), `password`, `role` (`pelanggan`, `staf`, `admin`), `is_active` (boolean, default true), `timestamps`.
2. `stok_bahan`: `id`, `nama`, `satuan` (`gram`, `ml`, `pcs`), `stok_fisik` (integer), `stok_ditahan` (integer, default 0), `batas_minimum` (integer), `timestamps`.
   - Accessors: `stok_tersedia` = `max(0, stok_fisik - stok_ditahan)`; `status_stok` = `'Habis'` if `stok_tersedia == 0`, `'Menipis'` if `stok_tersedia <= batas_minimum`, `'Aman'` if `stok_tersedia > batas_minimum`.
3. `menu`: `id`, `nama`, `kategori` (`Kopi`, `Non-Kopi`, `Makanan`), `harga` (integer), `deskripsi` (text), `foto` (nullable string), `is_active` (boolean, default true), `timestamps`.
   - Accessors: `estimasi_porsi` = minimum of `floor(bahan->stok_tersedia / pivot->takaran_per_porsi)` across all linked `komposisi_menu` (if no recipe linked, default `99`); `is_tersedia` = `is_active && estimasi_porsi > 0`.
4. `komposisi_menu`: `id`, `menu_id` (FK cascade), `stok_bahan_id` (FK cascade), `takaran_per_porsi` (integer), `timestamps`.
5. `pesanan`: `id`, `kode_pesanan` (unique, format `HJD-YYYYMMDD-XXX`), `user_id` (FK), `tanggal_ambil` (date), `slot_waktu` (string e.g. `10:30`), `catatan_keseluruhan` (nullable text), `total_harga` (integer), `status` (`menunggu_bayar`, `dibayar`, `diproses`, `siap_ambil`, `selesai`, `dibatalkan`), `expired_at` (nullable timestamp), `mulai_diproses_at` (nullable timestamp), `siap_ambil_at` (nullable timestamp), `selesai_at` (nullable timestamp), `petugas_id` (nullable FK to `users`), `timestamps`.
6. `detail_pesanan`: `id`, `pesanan_id` (FK cascade), `menu_id` (FK), `jumlah` (integer), `harga_satuan` (integer), `subtotal` (integer), `catatan_menu` (nullable string, max 200 chars), `timestamps`.
7. `pembayaran`: `id`, `pesanan_id` (FK cascade), `metode` (default `'QR'`), `jumlah_bayar` (integer), `bukti_bayar` (nullable string), `status` (`menunggu`, `lunas`, `kedaluwarsa`), `paid_at` (nullable timestamp), `timestamps`.
8. `riwayat_stok`: `id`, `stok_bahan_id` (FK cascade), `user_id` (FK), `jenis` (`masuk`, `keluar`, `penyesuaian`), `jumlah` (integer), `stok_sebelum` (integer), `stok_sesudah` (integer), `keterangan` (string), `timestamps`.
9. `pengaturan`: `id`, `kapasitas_slot` (default `10`), `durasi_slot_menit` (default `15`), `batas_bayar_menit` (default `15`), `jam_buka` (default `'09:00'`), `jam_tutup` (default `'17:00'`), `updated_by` (nullable FK to `users`), `timestamps`.

### Resolution of Design Edge Cases (Section 12 of `DOKUMENTASI_DESAIN.md`):
1. **QR Payment + Proof Upload:** On the `Pembayaran QR` page, render the QR code SVG/visual, live Alpine.js 15-minute countdown (`Sisa waktu bayar`), total amount, optional proof upload input (`bukti_bayar`), AND a clear primary/secondary action button **"Konfirmasi & Simulasi Pembayaran Lunas"** so during live presentation any order can be paid in 1 click and immediately appear in the Staf queue.
2. **Stock Reservation & Deduction (`App\Services\StokService` using `DB::transaction` & `lockForUpdate`):**
   - When customer clicks **"Buat Pesanan & Bayar"**: validate slot capacity (< `kapasitas_slot`), reserve ingredients by incrementing `stok_ditahan`, set `expired_at = now()->addMinutes($pengaturan->batas_bayar_menit)`.
   - Auto-release expired unpaid orders via a lightweight service helper called on page load (no cronjob needed): any `menunggu_bayar` order past `expired_at` becomes `dibatalkan` and decrements `stok_ditahan`.
   - When payment is confirmed (`Lunas`): decrement both `stok_fisik` and `stok_ditahan`, create `riwayat_stok` entries (`jenis = 'keluar'`), and set `pesanan.status = 'dibayar'`.
3. **Recipe Management in Admin:** Keep the exact UI fields of `Tambah Menu` and `Ubah Menu` (including `Bahan stok utama` & `Takaran per porsi`), plus allow adding extra secondary ingredients dynamically (Alpine.js repeater) so multi-ingredient recipes like *Kopi Susu Hidji* (Arabika + Susu Cair) and *Americano* (Robusta + Cup + Air + Es Batu) work seamlessly.

---

# COMPLETE 29-SCREEN IMPLEMENTATION CHECKLIST
Build all 29 screens and modals with Alpine.js interactivity and Blade components:

### A. Pelanggan & Autentikasi (12 Screens)
1. **Landing Page (`/`)**: Navbar, Hero (*"Pesan dulu, ambil tanpa antre."* + floating cards `Slot ambil` & `Pesanan siap`), 3 benefit badges, 4 feature cards, `Menu Favorit` section on `#E3EBDA` background, 4-step `Cara Memesan`, closing banner (*"Waktu istirahat singkat?"*), Footer.
2. **Katalog Menu (`/menu`)**: Search bar (`Cari menu...`), category filter pills (`Semua`, `Kopi`, `Non-Kopi`, `Makanan`), 3-column × 2-row responsive grid, `Tambah` button or `Habis` badge when `!$menu->is_tersedia`.
3. **Login (`/login`)**: Split auth layout, segmented `Masuk` / `Daftar` toggle, Email & Password inputs, quick demo login helper buttons (subtle pill buttons at bottom of card for `Pelanggan`, `Staf`, `Admin` to speed up live demo without cluttering the design).
4. **Daftar (`/register`)**: Split auth layout, `Nama lengkap`, `Email`, `Kata sandi` (min 8 chars), creates `pelanggan` account and logs in.
5. **Keranjang Saya (`/keranjang`)**: 5-step stepper (`Keranjang` active), item rows with thumbnail, price, note preview + link to Edit per menu, `-` / `+` quantity controls, subtotal, 15-min stock hold notice, `Checkout` & `Kembali ke Katalog`.
6. **Edit pesanan per menu (`/keranjang/edit/{menuId}`)**: Quantity stepper, `Catatan untuk menu ini` textarea with live Alpine.js `X/200 karakter` counter, info panel *"Hanya menu ini yang diperbarui"*, right summary card, `Batal` & `Simpan perubahan`.
7. **Checkout (`/checkout`)**: 5-step stepper (`Checkout` active), dynamic 15-minute slot grid from `09:00` to `17:00` showing `Penuh` or `Sisa X` (selected slot in `#3F2616`/`#6F4528`), outlet pickup info (`Fakultas Farmasi UGM`), `Catatan keseluruhan` input, right order summary, `Buat Pesanan & Bayar`.
8. **Pembayaran QR (`/pesanan/{kode}/pembayaran`)**: Stepper (`Pembayaran` active), order code, live countdown timer (`14:32`), QR graphic card, total on `#E3EBDA` box, optional proof upload + **"Bayar Sekarang (Simulasi Lunas)"** trigger.
9. **Konfirmasi pembayaran (`/pesanan/{kode}/konfirmasi` or centered card view)**: `800px` centered confirmation card, checkmark icon, *"Pembayaran berhasil!"*, transaction summary table, `Lihat status pesanan` & `Kembali ke beranda`.
10. **Status pesanan — Diproses / Siap Diambil (`/pesanan/{kode}`)**: Stepper (`Proses` active), status badge (`Diproses` / `Siap Diambil`), menu details with notes, pickup schedule card, payment summary. Include auto-refresh / polling every 10s so status updates live when Staf clicks ready.
11. **Pesanan selesai — Selamat menikmati (`/pesanan/{kode}` when status is `selesai`)**: Background status page with dimmed backdrop + white modal dialog (*"Selamat menikmati!"*, checkmark, order summary, `Pesan lagi` button that clones items to cart, `Lihat riwayat pesanan`).
12. **Riwayat pesanan (`/riwayat`)**: Filter pills (`Semua`, `Selesai`, `Dibatalkan`), date filter, order cards with `Pesan lagi` action.

### B. Staf & Persediaan (10 Screens / Modals)
13. **Staf • 01 Antrean dibayar (`/staf/antrean?tab=dibayar`)**: 3 summary count cards (`Dibayar`, `Diproses`, `Siap ambil`), active tab `Dibayar / Mulai proses`, order cards sorted by pickup slot with **"Mulai proses"** CTA.
14. **Staf • 02 Pesanan diproses (`/staf/antrean?tab=diproses`)**: Active tab `Diproses`, notification banner, green CTA **"Tandai siap & kirim notifikasi"**.
15. **Staf • 03 Siap ambil dan notifikasi (`/staf/antrean?tab=siap_ambil`)**: Active tab `Siap ambil`, badge *"Notifikasi siap sudah dikirim"*, CTA **"Serah terima & selesai"**.
16. **Bukti serah terima selesai (Modal / View after handover)**: Centered `840px` confirmation card showing timestamps (`Mulai diproses`, `Siap & notifikasi terkirim`, `Serah terima selesai`), staff name (`Sari Wulandari`), and `Kembali ke antrean pesanan`.
17. **Staf • 06 Manajemen stok bahan (`/staf/stok`)**: Summary cards (`Aman`, `Menipis`, `Habis`), alert banner, filter pills, table (`Nama bahan`, `Stok fisik`, `Ditahan`, `Tersedia`, `Batas min.`, `Status`), CTAs `Lihat notifikasi` & `Catat restock`.
18. **Staf • 07 Komposisi bahan per menu (`/staf/komposisi`)**: Left menu selector list with availability status + Right recipe detail panel showing ingredient breakdown, `Stok tersedia`, `Cukup untuk X porsi`, bottleneck highlight, and read-only notice (*"Akses staf: lihat komposisi saja..."*).
19. **Modal komposisi menu (e.g., Iced Americano / any menu)**: `1040px` modal triggered from Komposisi or Stok showing `Estimasi ~X Porsi Tersisa`, ingredient bottleneck table, disabled `Edit Resep di Admin` (`Khusus Admin`), and `Tutup`.
20. **Staf • 08 Notifikasi stok (`/staf/notifikasi-stok`)**: Filter tabs (`Perlu tindakan`, `Menipis`, `Habis`), active warning cards explaining affected menus and quick button to restock that specific ingredient.
21. **Staf - Catat Stok Masuk (`/staf/restock`)**: Form with `Bahan` dropdown (auto-displays unit `gram`/`ml`/`pcs`), `Jumlah`, `Alasan / keterangan`, `Batal` & `Simpan Stok Masuk`.
22. **Staf • 10 Restock berhasil (`/staf/restock/{riwayatId}/sukses`)**: Confirmation view showing before/after stock table, resolved warning green panel, remaining active warnings notice, `Kembali ke manajemen stok` & `Catat restock lainnya`.

### C. Admin & Pengelola (7 Screens)
23. **Admin - Dashboard (`/admin/dashboard`)**: 4 KPI cards (`Pesanan hari ini`, `Penjualan hari ini`, `Menunggu verifikasi`, `Stok menipis`), interactive **Chart.js** 7-day sales bar chart, top-selling menus horizontal progress bars, `Pesanan Terbaru` table, and `Ekspor Laporan` button.
24. **Kelola Menu (`/admin/menu`)**: `Tambah Menu` button, category filter pills, table (`Menu`, `Kategori`, `Harga`, `Status`, `Aksi` edit & delete with confirmation modal).
25. **Admin - Laporan & Riwayat Stok (`/admin/laporan`)**: Tabs (`Penjualan`, `Pembayaran`, `Riwayat Stok`), date range filter, working **Ekspor Excel (CSV/XLSX download)** and **Ekspor PDF (clean printable report view with `window.print()` / DomPDF)** buttons, 4 period summary cards, and stock mutation audit table (`Waktu`, `Bahan`, `Jenis`, `Jumlah`, `Stok sebelum > sesudah`, `Alasan`, `Dicatat oleh`).
26. **Admin - Pengguna & Pengaturan (`/admin/pengaturan`)**: Left `Akun Pengguna` table + `Tambah Akun` CTA; Right `Pengaturan Sistem` form (`Kapasitas per slot`, `Durasi slot`, `Batas waktu pembayaran`, `Jam operasional`) with `Simpan Pengaturan` and audit timestamp.
27. **Ubah Menu (`/admin/menu/{id}/edit`)**: Pre-filled form with photo preview, menu fields, primary + dynamic recipe ingredients, active toggle, `Batal` & `Simpan Perubahan`.
28. **Tambah Menu (`/admin/menu/create`)**: Empty form matching Ubah Menu layout, `Batal` & `Tambah Menu`.
29. **Tambah Akun (`/admin/akun/create`)**: Form for creating `Staf` or `Admin` accounts (`Nama lengkap`, `Email`, `Kata sandi`, `Konfirmasi kata sandi` with show/hide eye toggle, single role radio cards `Staf` / `Admin`, active status toggle).

---

# SEEDER DATA (POPULATE IN `DatabaseSeeder.php`)
Seed realistic Indonesian data matching `DOKUMENTASI_DESAIN.md` so the app looks alive immediately:
- **Users (password for all: `password123`):**
  - Admin: `Hendra Wijaya` (`hendra@hidji.id`, role `admin`)
  - Staf: `Sari Wulandari` (`sari@hidji.id`, role `staf`), `Bagas Nugroho` (`bagas@hidji.id`, role `staf`)
  - Pelanggan: `Rina Pratiwi` (`rina@mail.com`, role `pelanggan`), `Dimas Saputra` (`dimas@mail.com`, role `pelanggan`), `Nadia Putri` (`nadia@mail.com`, role `pelanggan`)
- **Ingredients (`stok_bahan`):**
  - `Biji kopi arabika` (5028 gram, min 1000)
  - `Susu cair` (8000 ml, min 2000)
  - `Sirup karamel` (1200 ml, min 300)
  - `Cokelat bubuk` (300 gram, min 500 — status: Menipis)
  - `Bubuk matcha` (0 gram, min 200 — status: Habis)
  - `Biji kopi robusta` (1000 gram, min 300)
  - `Air mineral` (15000 ml, min 3000)
  - `Es batu (Ice Cube)` (500 gram, min 200)
  - `Cup Plastik 16oz` (120 pcs, min 30)
  - `Roti tawar & topping` (15 pcs, min 5)
- **Menus & Recipes:**
  - `Kopi Susu Hidji` (Kopi, Rp 18.000) -> Arabika 18g, Susu cair 120ml
  - `Americano` (Kopi, Rp 15.000) -> Robusta 18g, Air mineral 250ml, Es batu 10g, Cup 16oz 1pcs
  - `Caramel Latte` (Kopi, Rp 24.000) -> Arabika 18g, Susu cair 150ml, Sirup karamel 20ml
  - `Es Cokelat` (Non-Kopi, Rp 20.000) -> Cokelat bubuk 30g, Susu cair 150ml, Es batu 10g
  - `Red Velvet` (Non-Kopi, Rp 20.000) -> Susu cair 150ml, Es batu 10g
  - `Matcha Latte` (Non-Kopi, Rp 22.000) -> Bubuk matcha 15g, Susu cair 150ml (auto-shows `Habis` because matcha = 0!)
  - `Cookies Cokelat` (Makanan, Rp 15.000) -> Cokelat bubuk 25g
  - `Roti Bakar Cokelat` (Makanan, Rp 15.000) -> Roti tawar & topping 1pcs, Cokelat bubuk 20g
- **Sample Orders & Stock History:** Seed 6–8 historical and active orders across statuses (`dibayar`, `diproses`, `siap_ambil`, `selesai`, `dibatalkan`) and 5 `riwayat_stok` logs so Dashboard charts, Staf queues, Pelanggan history, and Admin reports are immediately populated.

---

# STRICT LARAVEL GUARDRAILS (ANTI-ERROR RULES)
1. **Middleware & Routing:** Register custom `role` middleware cleanly in `bootstrap/app.php` (`$middleware->alias(['role' => \App\Http\Middleware\EnsureUserHasRole::class])`). Protect all `/staf/*` routes with `['auth', 'role:staf,admin']` and `/admin/*` routes with `['auth', 'role:admin']`.
2. **Defensive Blade & Eloquent:** Always eager-load relationships (`with(['details.menu', 'user', 'pembayaran'])`) to eliminate N+1 queries. Use null-safe operators (`?->`) and `@forelse` in every Blade view so empty filter results never throw `Attempt to read property on null`.
3. **Form Validation & Flash Messages:** Validate all POST/PUT/PATCH requests with clear Indonesian error messages (`@error('field')`) and render a polished toast/banner for `session('success')` and `session('error')`.
4. **No External Unreliable CDNs:** Only use Google Fonts (`Inter`) and `Chart.js` CDN (with clean CSS bar fallback). Compile Tailwind CSS and Alpine.js via Vite (`npm run build`).

---

# MANDATORY SELF-VERIFICATION LOOP (DO NOT SKIP)
After writing all files, you MUST run these commands in the terminal and fix ANY error until all pass 100%:
1. Run `php artisan migrate:fresh --seed` — verify zero SQL/migration/seeder errors.
2. Run `npm run build` — verify Vite compiles CSS and JS cleanly with zero warnings/errors.
3. Run `php artisan route:list` — verify all Pelanggan, Auth, Staf, and Admin routes resolve properly.
4. Write a comprehensive PHPUnit/Pest Feature Test (`tests/Feature/HidjiEndToEndTest.php`) and run `php artisan test` to verify:
   - Public pages (`/`, `/menu`, `/login`, `/register`) return HTTP `200`.
   - Customer flow (login -> add to cart -> edit item note -> checkout with slot -> simulate QR payment -> verify `stok_fisik` decreased and order appears in Staf queue) succeeds with zero errors.
   - Staf flow (login -> move order `dibayar` -> `diproses` -> `siap_ambil` -> `selesai` -> record restock) succeeds with zero errors.
   - Admin flow (login -> dashboard, menu CRUD, stock report, settings update, add staff account) succeeds with zero errors, and unauthorized roles receive HTTP `403`.
5. Output a concise final summary listing the demo credentials and local URL to open.