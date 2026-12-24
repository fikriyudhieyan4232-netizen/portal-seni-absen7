---
name: "Galeri Nusantara Modern — Institut Seni dan Budaya Nusantara"
description: "Sistem desain editorial bergaya galeri seni modern dengan latar krem terang, tipografi serif-sans yang kontras, aksen terakota dan emas, serta sentuhan motif Nusantara yang halus."
---

## Overview

Portal web **Institut Seni dan Budaya Nusantara (ISBN)** dirancang dengan karakter **galeri seni modern yang tenang, berwibawa, dan kuratorial**. Antarmuka memprioritaskan ruang kosong yang lega (negative space) agar karya seni, fotografi pameran, dan narasi akademik menjadi pusat perhatian utama bagi calon mahasiswa, mahasiswa aktif, dan masyarakat umum.

Estetika menggabungkan **Minimalism Editorial** dengan kehangatan budaya Nusantara: latar kertas krem terang, tipografi judul serif berkarakter (`Playfair`), isi sans-serif yang bersih (`Poppins`), serta ornamen geometris halus bergaya tenun/kawung sebagai pembatas seksi tanpa mengganggu keterbacaan.

## Colors

Palet warna berakar pada material tanah liat, kertas arsip galeri, dan logam mulia tradisional:
- **Latar & Permukaan:** Krem terang (`#FDF9F3`) dengan tingkatan kontainer hangat (`#F7F3ED`, `#F1EDE7`, `#EBE8E2`) untuk memisahkan seksi secara halus tanpa garis tebal.
- **Teks Utama:** Arang pekat (`#1C1C18`) dan abu hangat (`#56423E`) untuk kontras tinggi yang nyaman dibaca.
- **Aksen Utama (Terakota):** Merah terakota (`#7E2416` untuk teks/tombol utama dengan kontras AA, dan `#9E3B2B` untuk wadah/sorotan).
- **Aksen Sekunder (Emas):** Emas hangat (`#C29B38` untuk garis aksen dekoratif dan ornamen motif halus, serta `#775A00` dan `#FED269` untuk lencana dan status pameran).

```yaml
colors:
  primary: "#7E2416"
  on-primary: "#FFFFFF"
  primary-container: "#9E3B2B"
  on-primary-container: "#FFFFFF"
  secondary: "#775A00"
  on-secondary: "#FFFFFF"
  secondary-container: "#FED269"
  on-secondary-container: "#251A00"
  gold-accent: "#C29B38"
  tertiary: "#004C52"
  on-tertiary: "#FFFFFF"
  tertiary-container: "#00666E"
  on-tertiary-container: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
  background: "#FDF9F3"
  on-background: "#1C1C18"
  surface: "#FDF9F3"
  surface-dim: "#DDDAD4"
  surface-bright: "#FDF9F3"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F7F3ED"
  surface-container: "#F1EDE7"
  surface-container-high: "#EBE8E2"
  surface-container-highest: "#E6E2DC"
  on-surface: "#1C1C18"
  surface-variant: "#FADCD6"
  on-surface-variant: "#56423E"
  outline: "#8A726D"
  outline-variant: "#DDC0BB"
  inverse-surface: "#31302D"
  inverse-on-surface: "#F4F0EA"
  inverse-primary: "#FFB4A6"
```

## Typography

Sistem tipografi memadukan **Playfair** untuk judul editorial (memberikan nuansa katalog pameran dan wibawa akademik) dengan **Poppins** untuk teks isi, navigasi, dan kontrol antarmuka agar tetap tajam di desktop maupun layar 360 px. **Spline Sans Mono** digunakan untuk angka tahun karya, kode katalog, dan tanggal agenda.

Setiap level judul di atas `32px` memiliki varian `-mobile` wajib untuk layar 360 px.

```yaml
typography:
  display-lg:
    fontFamily: "Playfair"
    fontSize: 56px
    fontWeight: 600
    lineHeight: 64px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Playfair"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 38px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Playfair"
    fontSize: 44px
    fontWeight: 600
    lineHeight: 52px
    letterSpacing: -0.25px
  display-md-mobile:
    fontFamily: "Playfair"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-lg:
    fontFamily: "Playfair"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 44px
    letterSpacing: -0.2px
  headline-lg-mobile:
    fontFamily: "Playfair"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Playfair"
    fontSize: 28px
    fontWeight: 500
    lineHeight: 36px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Playfair"
    fontSize: 22px
    fontWeight: 500
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Poppins"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Poppins"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Poppins"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Poppins"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0.1px
  body-sm:
    fontFamily: "Poppins"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.15px
  label-lg:
    fontFamily: "Poppins"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "Poppins"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.4px
  label-sm:
    fontFamily: "Poppins"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.5px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.4px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Editorial Grid** (`max-w-[1240px]` di tengah pada viewport desktop 1366 px) dengan margin halaman yang lega (`64px` di desktop, `20px` di mobile 360 px) dan ritme spasi berbasis kelipatan `8px`.

- **Desktop (1366 px):** Grid 12 kolom dengan celah `24px–32px`. Seksi utama dipisahkan jarak vertikal `80px–96px` agar terasa seperti ruang pamer galeri yang lapang.
- **Mobile (360 px):** Kolom tunggal (`grid-cols-1`) dengan padding horizontal `20px`, navigasi atas ringkas dengan tombol menu hamburger yang membuka laci navigasi penuh, dan skala tipografi `-mobile`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 80px
  page-mobile: 20px
  page-desktop: 64px
```

## Elevation & Depth

Menggunakan pendekatan **Tonal Layers & Hairline Outlines** khas galeri seni modern, tanpa bayangan berat atau efek kaca buram:
- Permukaan kartu karya, berita, dan pengumuman memakai `surface-container-lowest` (`#FFFFFF`) atau `surface-container-low` (`#F7F3ED`) di atas latar `surface` (`#FDF9F3`), dengan garis tepi tipis `outline-variant` (`1px`).
- Elemen interaktif saat hover hanya mengalami pergeseran nada warna dan skala gambar yang sangat halus, tanpa bayangan drop-shadow yang mencolok.

## Shapes

Sudut tajam atau sedikit membulat (`2px`–`4px`) untuk bingkai karya seni dan kartu pameran agar menyerupai kanvas dan cetakan kuratorial, sedangkan chip filter dan lencana status menggunakan sudut penuh (`9999px`) atau `4px`.

```yaml
rounded:
  none: 0px
  sm: 2px
  DEFAULT: 4px
  md: 8px
  lg: 12px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan terasa tenang, terukur, dan tidak pernah berlebihan—seperti membalik halaman katalog pameran. Transisi hanya mengubah `opacity`, `transform`, dan warna.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 280ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  image-hover:
    duration: 400ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Kuratorial, hangat, akademis namun mudah dipahami oleh calon mahasiswa dan masyarakat umum. Bahasa Indonesia baku yang lugas dan puitis seperlunya.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program studi, dan judul karya; *Sentence case* untuk paragraf, label tombol, dan metadata.
- **Label Aksi:** Gunakan kata kerja yang jelas dan spesifik, seperti *"Lihat Galeri"*, *"Jelajahi Karya"*, *"Lihat Detail Pameran"*, *"Baca Selengkapnya"*, *"Daftar Mahasiswa Baru"*.
- **Format Tanggal & Angka:** Gunakan format tanggal Indonesia (`12 Mei 2026`, `18–30 Juni 2026`) dan tahun empat digit (`2025`, `2026`) dengan `tabular-nums` atau font `mono-md`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
