# [ Judul Proyek ]

[ Satu sampai dua kalimat: sistem ini untuk siapa, dan masalah apa yang diselesaikan. ]

> **Petunjuk — hapus seluruh blok kutipan ini setelah README terisi.**
>
> - Ganti semua tulisan di dalam `[ kurung siku ]` dengan isi sebenarnya.
> - **Clone dulu repositori ini, baru buat proyeknya di dalam folder hasil clone.**
>   Jangan menjalankan `laravel new` lebih dulu di laptop lalu `git push --force` —
>   commit awal repositori ini akan hilang beserta titik pembanding untuk menilai kemajuan.
>   ```bash
>   git clone <alamat-repositori-ini> tubes
>   cd tubes
>   composer create-project laravel/laravel backend
>   ```
> - **Hanya repositori ini yang dinilai.** Pekerjaan yang di-push ke repositori lain
>   tidak terbaca sama sekali, sebaik apa pun aplikasinya.

---

## Identitas

| | |
|---|---|
| Mata kuliah | Pemrograman Berbasis Web 2 (GBK2CAB4) |
| Program studi | D3 Rekayasa Perangkat Lunak Aplikasi |
| Kelas | [ BD3IF-49-REG-04 ] |
| Nama kelompok | [ SobatJalan ] |

## Anggota

Setiap anggota memegang minimal satu fitur utuh — dari migration sampai tampilannya.
Tidak ada peran yang hanya mengerjakan dokumen, slide, atau desain.

| Nama | NIM | Fitur yang dipegang |
|---|---|---|
| [ Muhammad Fahrezi Nasution ] | [ 607062530014 ] | [ Pemesanan, Pembayaran, AI CHATBOT] |
| [ Rafif Mahardika Putra] | [ 607062500042 ] | [Fitur Ekplorasi Wisata] |
| [ Queen Keino Pala ] | [ 607062500027 ] | [ Rental, Midtrans ] |

Fitur yang dikerjakan berdua ditulis atas nama keduanya, dengan baris
`Co-authored-by: Nama <email>` pada pesan commit supaya jejaknya terbaca untuk berdua.

## Arsitektur Singkat

[ Dua sampai tiga kalimat: ada layanan apa saja, siapa memanggil siapa, dan data apa
milik layanan mana. Diagram lengkapnya ada di laporan BAB II. ]

| Bagian | Teknologi | Letak di repositori |
|---|---|---|
| Backend (wajib Laravel) | [ Laravel 13 · PHP 8.3 ] | `backend/` |
| Frontend (bebas) | [ React / Angular / Vue / Blade ] | [ `frontend/` ] |
| Basis data | PostgreSQL | — |
| Message broker | [ RabbitMQ lewat CloudAMQP ] | — |
| Layanan AI | [ OpenRouter ] | — |

## Cara Menjalankan

Ditulis supaya **penguji bisa menjalankannya dari laptop lain**, bukan hanya dari laptop
kalian. Sebutkan juga versi PHP dan Node yang dipakai.

### Backend

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8001
```

### Frontend

```bash
[ cd frontend ]
[ npm install ]
[ npm run dev ]
```

### Worker dan message broker

```bash
[ cd backend && php artisan queue:work ]
```

## Berkas `.env` yang Perlu Disalin

`.env` **tidak pernah ikut ter-commit**. Yang ada di repositori hanya `.env.example`.

| Berkas | Disalin menjadi | Yang wajib diisi sendiri |
|---|---|---|
| `backend/.env.example` | `backend/.env` | [ kredensial basis data, kunci payment gateway, kunci layanan AI, alamat broker ] |
| [ `frontend/.env.example` ] | [ `frontend/.env` ] | [ alamat API backend ] |

## Alamat Staging

| | |
|---|---|
| Frontend | [ diisi menjelang Assessment 3 ] |
| Backend | [ diisi menjelang Assessment 3 ] |

## Titik Periksa

Tandai dengan `git tag`, lalu `git push origin <tag>`.

| Tag | Diminta setelah materi | Yang sudah harus berdiri | Status |
|---|---|---|---|
| `m1` | Authentication dan RBAC | Repositori, ERD, login, dua peran | [ ] |
| `m2` | REST API dan integrasi frontend | CRUD lengkap, backend API terpisah | [ ] |
| `m3` | Dasar microservices dan API eksternal | Satu integrasi API eksternal berjalan | [ ] |
| `assessment-2` | — | Ditandai sebelum demo Assessment 2 | [ ] |
| `assessment-3` | — | Ditandai sebelum demo Assessment 3 | [ ] |

Aspek **Kemajuan dan hasil** dinilai dari riwayat commit sepanjang semester, bukan dari
keadaan akhir aplikasi. Commit kecil dan sering, dari semua anggota.

## Yang Membatalkan Nilai

- Menyalin proyek kelompok lain, angkatan sebelumnya, atau repositori publik tanpa menyebutkan sumbernya
- Seluruh commit berasal dari satu akun, sementara anggota lain tidak punya jejak sama sekali
- Ada anggota yang sama sekali tidak menulis kode
- Mengganti judul atau studi kasus tanpa persetujuan
- Tidak hadir saat presentasi tanpa keterangan

Memakai AI **tidak** mengurangi nilai. Yang mengurangi nilai adalah menyerahkan kode yang
tidak bisa dijelaskan maupun diubah sendiri saat ditanya penguji.
