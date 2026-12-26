---
name: "Unit Bahasa — Portal Akademik"
description: "Sistem desain resmi Unit Bahasa perguruan tinggi dengan palet biru tua akademik, putih bersih, dan aksen biru muda yang modern dan terpercaya."
---

## Overview

**Unit Bahasa — Portal Akademik** adalah sistem desain untuk portal informasi dan layanan tes bahasa resmi perguruan tinggi. Desain ini mengusung gaya **Corporate / Modern** yang bersih, terstruktur, dan berwibawa—menghindari kesan blog pribadi atau toko daring.

Target audiensnya meliputi mahasiswa, dosen, peneliti, dan masyarakat umum yang membutuhkan akses cepat ke jadwal tes bahasa (TOEFL ITP, IELTS, TOAFL, UKBI), informasi tarif, serta admin pengelola jadwal. Setiap keputusan visual memprioritaskan keterbacaan tinggi, hierarki informasi yang jelas, dan kemudahan pemindaian data pada layar desktop (1366px) maupun mobile (360px).

## Colors

Palet warna berakar pada **Biru Tua Akademik** sebagai warna utama yang melambangkan kredibilitas dan ketegasan institusi, dipadukan dengan permukaan **Putih Bersih** untuk ruang baca yang lapang, serta **Biru Muda** sebagai aksen interaktif untuk menyorot jadwal aktif, tautan penting, dan indikator status.

- **Primary (`#0F2D59` & `#00183B`):** Digunakan untuk header institusional, tombol aksi utama, dan penekanan struktural.
- **Secondary / Electric Blue (`#2563EB` & `#0070F3`):** Electric blue yang digunakan untuk tombol CTA, sorotan fokus, lencana kategori, dan indikator navigasi aktif.
- **Surface (`#FFFFFF` & `#F8F9FF`):** Latar belakang putih bersih dan putih kebiruan halus untuk memisahkan bagian halaman dengan ruang bernapas yang lega.
- **Status (`success`, `warning`, `error`):** Digunakan secara semantik hanya untuk status kuota dan pendaftaran tes (Tersedia, Hampir Penuh, Ditutup).

```yaml
colors:
  primary: "#00183B"
  on-primary: "#FFFFFF"
  primary-container: "#0F2D59"
  on-primary-container: "#D7E2FF"
  secondary: "#2563EB"
  on-secondary: "#FFFFFF"
  secondary-container: "#E8F0FE"
  on-secondary-container: "#1E3A8A"
  accent: "#0070F3"
  on-accent: "#FFFFFF"
  background: "#F8F9FF"
  on-background: "#0B1C30"
  surface: "#FFFFFF"
  on-surface: "#0B1C30"
  surface-container-low: "#EFF4FF"
  surface-container: "#E5EEFF"
  surface-container-high: "#DCE9FF"
  on-surface-variant: "#44474F"
  outline: "#747780"
  outline-variant: "#C4C6D0"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
```

## Typography

Sistem tipografi memadukan **Red Hat Text** untuk judul dan kepala bagian yang berkarakter geometris tegas, **Instrument Sans** untuk teks isi, tabel, dan kontrol antarmuka yang sangat mudah dibaca pada ukuran kecil, serta **Spline Sans Mono** untuk kode sesi, kuota numerik, dan cap waktu.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Red Hat Text"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Red Hat Text"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** pada desktop (`max-w-7xl` / 1280px di dalam viewport 1366px dengan margin horizontal 32px) dan **Fluid Grid** 1 kolom pada mobile (viewport 360px dengan margin 16px). Skala jarak mengikuti kelipatan 4px dan 8px secara konsisten agar kartu, tabel jadwal, dan bagian halaman sejajar rapi.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 72px
  section-mobile: 44px
  page-margin: 32px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers**, **Low-Contrast Outlines** (`outline-variant` `#C4C6D0`), dan **Soft Diffused Shadows** (`shadow-sm`, `shadow-md`, `shadow-lg`) pada kartu konten dan elemen interaktif untuk menghadirkan kedalaman modern yang elegan. Permukaan dasar (`background` `#F8F9FF`) membingkai kartu putih (`surface` `#FFFFFF`), sementara bagian hero menggunakan gradien halus dari `primary` ke `primary-container` dengan sorotan `secondary`.

## Shapes

Bahasa bentuk memadukan ketegasan akademik dengan kenyamanan modern: sudut membulat halus (`8px` hingga `20px`) untuk kartu, tabel, dan input formulir, serta `9999px` (pill) khusus untuk lencana status kuota dan chip filter.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat tenang, cepat, dan fungsional—tanpa efek memantul atau dekorasi berlebihan. Perubahan status tombol dan tautan berlangsung dalam 120ms, sedangkan panel atau menu mobile bertransisi dalam 220ms dengan kurva deselerasi halus. Selalu hormati `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada suara:** Formal, informatif, jelas, dan membantu—mencerminkan institusi perguruan tinggi resmi. Hindari bahasa promosi berlebihan atau slang.
- **Kapitalisasi:** Gunakan *Sentence case* untuk paragraf dan deskripsi, serta *Title Case* untuk judul bagian, nama tes resmi, dan item navigasi.
- **Label tombol:** Gunakan frasa kata kerja yang spesifik (*Lihat Jadwal Tes*, *Lihat Detail*, *Unduh Panduan*, *Daftar Sekarang*).
- **Format angka & tanggal:** Gunakan format tanggal Indonesia (`28 Desember 2026`), waktu WIB (`08.30 – 11.30 WIB`), mata uang Rupiah (`Rp 550.000`), dan `tabular-nums` untuk kolom kuota, tanggal, dan tarif.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
