# Prompt Gambar Hero - RA & KOBER AL-IKHWAN

Kumpulan prompt untuk membuat gambar latar (hero) di setiap halaman/fitur yang memiliki hero.
Semua prompt berbahasa Inggris (best practice SDXL), siap dipakai di generator gambar.

## Cara Pakai

Pasang prompt ke endpoint generator gambar dengan format:

```
https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt={PROMPT_URL_ENCODED}&image_size={IMAGE_SIZE}
```

- `{PROMPT_URL_ENCODED}` = teks prompt di bawah, di-URL-encode (spasi jadi `%20`).
- `image_size` yang direkomendasikan sudah tertulis per item.
- Setelah gambar jadi, unggah ke menu admin sesuai "Diunggah di" pada tiap item.

---

## A. HERO DENGAN GAMBAR LATAR

### 1. Beranda (Home) - Slide 1
- Halaman: `/` - [home.blade.php](resources/views/school/home.blade.php)
- Key: `landing_hero_image_1` - Diunggah di: Super Admin > Landing Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Tampak depan gedung/kampus RA & KOBER yang islami dan hijau.
- **Prompt:**
```
Wide-angle photograph of a modern Islamic kindergarten campus, two-story building with green and white facade, arched windows and a small dome, surrounded by tropical trees and a paved courtyard, Indonesian Muslim children in uniform walking to class, bright blue sky, warm golden morning light, professional architectural photography, photorealistic, ultra detailed
```

### 2. Beranda (Home) - Slide 2
- Key: `landing_hero_image_2` - Diunggah di: Super Admin > Landing Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Suasana belajar anak usia dini di kelas.
- **Prompt:**
```
Photograph of cheerful Indonesian Muslim preschoolers in a bright classroom, hijab girls and boys smiling while doing colorful hands-on learning activities at small tables, a female teacher in hijab assisting, Islamic decorations on the wall, soft natural window light, warm tones, documentary style, photorealistic
```

### 3. Beranda (Home) - Slide 3
- Key: `landing_hero_image_3` - Diunggah di: Super Admin > Landing Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Anak-anak bermain gembira di taman bermain sekolah.
- **Prompt:**
```
Candid photograph of happy Indonesian toddlers playing on a colorful outdoor playground at an Islamic school, slides and swings, a teacher in hijab supervising, lush green garden background, sunny afternoon, shallow depth of field, joyful mood, photorealistic
```

### 4. Tentang Kami (About)
- Halaman: `/tentang-kami` - [about.blade.php](resources/views/school/about.blade.php)
- Key: `about_hero_image` - Diunggah di: Super Admin > School Profile
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Tampak gedung sekolah islami saat golden hour, hangat dan mengundang.
- **Prompt:**
```
Elegant photograph of an Islamic early childhood school building exterior at golden hour, green and white facade with dome and arches, children and parents entering the courtyard, tree-lined path, soft warm light, wide cinematic framing, welcoming and calm atmosphere, photorealistic
```

### 5. Guru & Tata Usaha (Staff)
- Halaman: `/guru-staff` - [staff.blade.php](resources/views/school/staff.blade.php)
- Key: `staff_hero_image` - Diunggah di: Super Admin > Teachers
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Foto bersama guru dan staf, dominan guru mengenakan hijab.
- **Prompt:**
```
Professional group photograph of Indonesian Muslim teachers and school staff, women wearing hijab, standing outdoors in front of a school building, warm confident smiles, smart neat uniforms, soft natural daylight, shallow depth of field, editorial portrait, photorealistic
```

### 6. Program Keahlian / Jurusan (Index)
- Halaman: `/jurusan` - [jurusan-index.blade.php](resources/views/school/jurusan-index.blade.php)
- Key: `major_hero_image` - Diunggah di: Super Admin > Landing Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Pusat kegiatan belajar yang ceria dan colorful.
- **Prompt:**
```
Photograph of a bright Islamic kindergarten learning center interior, shelves of colorful educational toys and picture books, low activity tables and chairs, wall with children's drawings and islamic calligraphy decor, warm ambient light, wide angle, photorealistic
```

### 7. Detail Jurusan / Program (Template)
- Halaman: `/jurusan/{slug}` - [jurusan-detail.blade.php](resources/views/school/jurusan-detail.blade.php)
- Key: kolom `image` per program - Diunggah di: Super Admin > Kelola Jurusan
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Sudut aktivitas kelas tempat anak bermain dan berkarya.
- **Prompt:**
```
Photograph of a modern Islamic preschool activity corner, young children building blocks and drawing at a low table, colorful educational materials, mural wall, a teacher in hijab guiding, warm natural light, shallow depth of field, inviting atmosphere, photorealistic
```

### 8. Ekstrakurikuler (Index)
- Halaman: `/ekstrakurikuler` - [index.blade.php](resources/views/extracurriculars/index.blade.php)
- Key: `extracurricular_hero_image` - Diunggah di: Super Admin > Landing Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Anak-anak mengikuti kegiatan seni dan olahraga di lapangan.
- **Prompt:**
```
Photograph of Indonesian preschool children in colorful sports and arts activities on a school field, some doing calisthenics and others painting, a teacher in hijab coaching, cheerful energy, green campus background, bright daylight, photorealistic action shot
```

### 9. Detail Ekstrakurikuler (Template)
- Halaman: `/ekstrakurikuler/{slug}` - [show.blade.php](resources/views/extracurriculars/show.blade.php)
- Key: kolom `image` per ekskul - Diunggah di: Super Admin > Ekstrakurikuler
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Aksi anak-anak saat latihan ekskul, penuh semangat.
- **Prompt:**
```
Action photograph of young Indonesian children playing futsal on a small indoor court, colorful sports jerseys, energetic motion, a coach in hijab cheering from the sideline, warm indoor lighting, shallow depth of field, photorealistic
```

### 10. Prestasi & Penghargaan (Index)
- Halaman: `/prestasi` - [prestasi-index.blade.php](resources/views/school/prestasi-index.blade.php)
- Key: gambar default statis (belum ada menu admin) - ganti file default
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Anak meraih medali dan piala, suasana perayaan.
- **Prompt:**
```
Photograph of proud Indonesian preschool children holding medals and trophies on a stage with balloon decorations, teachers in hijab applauding, joyful celebration, festive colorful background, warm stage light, photorealistic
```

### 11. Bidang Kerja / Kemitraan
- Halaman: `/bidang-kerja/{slug}` - [bidang-kerja.blade.php](resources/views/school/bidang-kerja.blade.php)
- Key: `{slug}_image` (contoh `hubungan_industri_image`) - Diunggah di: Super Admin > Bidang Kerja Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Penjabat sekolah dan mitra bersalaman dalam pertemuan.
- **Prompt:**
```
Photograph of a handshake between school leaders in hijab and visiting partners during a meeting in a bright Islamic school hall in Indonesia, professional yet warm, natural daylight, corporate documentary style, photorealistic
```

### 12. SPMB / PPDB
- Halaman: `/ppdb` - [ppdb.blade.php](resources/views/school/ppdb.blade.php)
- Key: `ppdb_hero_image` - Diunggah di: Super Admin > PPDB Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Suasana pendaftaran murid baru di lobi sekolah.
- **Prompt:**
```
Photograph of Indonesian parents and young children registering at an Islamic kindergarten admission desk, friendly female staff in hijab assisting, welcome banner, bright school lobby, warm welcoming atmosphere, photorealistic
```

### 13. Teaching Factory (TEFA)
- Halaman: `/profile/teaching-factory` - [teaching-factory.blade.php](resources/views/school/teaching-factory.blade.php)
- Key: `tefa_hero_image` - Diunggah di: Super Admin > TEFA Settings
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Workshop belajar-mengajar kreatif bagi anak usia dini.
- **Prompt:**
```
Photograph of an Islamic early childhood learning workshop, young children doing creative sensory and craft activities at activity stations, colorful materials, a teacher in hijab demonstrating, bright modern room with islamic accents, cinematic wide shot, photorealistic
```

### 14. Kontak
- Halaman: `/kontak` - [contact.blade.php](resources/views/school/contact.blade.php)
- Key: gambar statis `images/school-building.jpg` - ganti file default
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Gerbang dan gedung utama sekolah.
- **Prompt:**
```
Photograph of the front gate and main building of an Islamic kindergarten school in Indonesia, green garden, welcome signage, clear blue sky, wide angle architectural exterior, golden hour light, photorealistic
```

### 15. Halaman Auth (Login / Register / Lupa Password)
- Halaman: `/login`, `/register`, dll - [login.blade.php](resources/views/auth/login.blade.php)
- Key: `auth_hero_image` - Diunggah di: Super Admin > Auth Appearance
- Ukuran: `portrait_4_3`
- Deskripsi (ID): Panel vertikal suasana kelas yang tenang dan lembut.
- **Prompt:**
```
Vertical photograph of a serene Islamic kindergarten classroom with soft bokeh, sunlit window, colorful learning corner and green plants, minimal and calm, shallow depth of field, photorealistic, portrait composition
```

### 16. Media / Galeri (opsional)
- Halaman: `/media` - [index.blade.php](resources/views/gallery/index.blade.php)
- Key: saat ini hanya gradasi warna (belum ada gambar) - bisa ditambah bila ingin
- Ukuran: `landscape_16_9`
- Deskripsi (ID): Momen panggung acara sekolah yang meriah.
- **Prompt:**
```
Photograph of a vibrant school event, Indonesian children performing on a stage with colorful costumes and decorations, an audience of parents watching, festive lighting, wide cinematic shot, photorealistic
```

---

## B. HEADER TANPA GAMBAR (hanya teks/warna)

Halaman berikut punya header atas tetapi belum memakai gambar latar. Prompt disediakan bila ingin ditambahkan gambar.

### 17. Fasilitas Sekolah
- Halaman: `/fasilitas` - [facilities.blade.php](resources/views/school/facilities.blade.php)
- Ukuran: `landscape_16_9`
```
Photograph of a clean modern Islamic kindergarten facility, colorful classroom with child-sized furniture, reading corner and play area, bright and safe environment, wide angle, photorealistic
```

### 18. Berita & Artikel
- Halaman: `/berita` - [berita-index.blade.php](resources/views/school/berita-index.blade.php)
- Ukuran: `landscape_16_9`
```
Photograph of a bright school information room, desk with laptop and documents about school news, bookshelf background, soft daylight, minimal and clean, photorealistic
```

### 19. PRA BLUD
- Halaman: `/profile/blud` - [blud.blade.php](resources/views/school/blud.blade.php)
- Ukuran: `landscape_16_9`
```
Photograph of a formal school meeting room in an Islamic school in Indonesia, table with documents, hijab-clad officials discussing, bright professional interior, natural light, photorealistic
```

### 20. Halaman Statis (Profile / Program Unggulan)
- Halaman: `/profile/{slug}`, `/program-unggulan/{slug}` - [generic-content.blade.php](resources/views/school/generic-content.blade.php)
- Ukuran: `landscape_16_9`
```
Photograph of a calm Islamic school courtyard with green plants and a shaded walkway, students walking in the distance, warm daylight, peaceful atmosphere, photorealistic
```

---

Catatan: seluruh prompt dirancang dengan konteks sekolah Islam anak usia dini (RA & KOBER) agar sesuai identitas RA & KOBER AL-IKHWAN. Ganti gaya/kegiatan pada prompt bila ingin menyesuaikan tema per halaman.
