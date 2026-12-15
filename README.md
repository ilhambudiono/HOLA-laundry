<div align="center">

<img src="css/logo-unesa.png" alt="Logo UNESA" width="85" />

### UNIVERSITAS NEGERI SURABAYA
**FAKULTAS VOKASI • D4 MANAJEMEN INFORMATIKA**

---

# 🧺 HOLA Laundry (Horas Laundry)
**Sistem Informasi Point of Sales (POS) & Pelacakan Cucian Berbasis Website**

*Tugas Akhir Mata Kuliah Pemrograman Web Semester 3 - D4 Manajemen Informatika UNESA*

![PHP](https://img.shields.io/badge/PHP-OOP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Composer](https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white)
![Laragon](https://img.shields.io/badge/Laragon-0E83CD?style=for-the-badge&logo=laragon&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

</div>

---

## 📖 Tentang Aplikasi

**HOLA (Horas Laundry)** adalah platform sistem informasi manajemen laundry terpadu yang mengintegrasikan fungsi **Point of Sales (POS)** bagi petugas kasir dengan **Portal Pelacakan Mandiri (*Public Tracking*)** bagi pelanggan dalam satu sistem berbasis web lokal.

Aplikasi ini dirancang untuk menggantikan pencatatan pembukuan manual yang rentan terhadap *human error*, mencegah hilangnya nota fisik, serta menghadirkan transparansi progres cucian secara *real-time* berlandaskan lima pilar filosofis: **H**armoni, **O**tentik, **R**esponsif, **A**kuntabel, dan **S**inergis.

---

## ✨ Fitur Utama & Aturan Bisnis

<table>
<tr>
<td width="50%" valign="top">

### 👨‍💼 Panel Pengelola & Kasir (Admin / Staff)
- **Manajemen Transaksi POS:** Pemilihan kartu layanan, input berat/kuantitas, dan kalkulasi tarif otomatis.
- **Penerbitan Resi & Cetak Struk:** *Generate* kode resi unik secara otomatis beserta pencetakan struk nota fisik/digital.
- **Kontrol Status & Validasi Bayar:** Pembaruan tahapan pengerjaan cucian (*Sedang Diproses* → *Siap Diambil* → *Selesai*).
- **Rekapitulasi Omset & Master Data:** Pemantauan akumulasi pendapatan bersih harian serta manajemen data pelanggan dan layanan.

</td>
<td width="50%" valign="top">

### 📱 Portal Pelanggan (*Public Tracking*)
- **Lacak Tanpa Login:** Pelanggan dapat memantau progres cucian langsung dari *smartphone* cukup dengan memasukkan **4 digit terakhir nomor resi**.
- **Transparansi Rincian:** Menampilkan detail layanan, total biaya, dan status pelunasan secara akurat.
- **Ulasan Layanan:** Memberikan ulasan setelah transaksi dinyatakan selesai dan lunas.
- **Antarmuka Adaptif:** Desain *mobile-friendly* yang mendukung mode terang dan gelap (*Light/Dark Mode*).

</td>
</tr>
</table>

> [!IMPORTANT]
> **Aturan Validasi Bisnis:** Sistem menerapkan validasi ketat di mana status pengerjaan cucian **tidak dapat diubah menjadi "Selesai"** apabila status pembayaran pelanggan masih tercatat **"Belum Lunas"**, guna mencegah risiko piutang tak tertagih.

---

## 👥 Anggota Kelompok

| No | Nama Lengkap | NIM | Akun GitHub | Peran & Kontribusi |
| :---: | :--- | :---: | :--- | :--- |
| **1** | **Ilham Budiono** | `25091397031` | [@ilhambudiono](https://github.com/ilhambudiono) | Frontend & Portal Pelanggan |
| **2** | **Muhammad Ashim Dzulhilmi** | `25091397027` | [@25091397027-beep](https://github.com/25091397027-beep) | Backend PHP OOP, API & Composer |
| **3** | **Farahdiba' Indirasanti Saputra** | `25091397008` | [@farahdibbb](https://github.com/farahdibbb) | Portal Staff & Database |

---

## 🗄️ Arsitektur & Struktur Proyek

Sistem dibangun dengan arsitektur **Client-Server** menggunakan **PHP OOP**, **MySQL**, serta struktur basis data relasional (*One-to-Many*) yang berpusat pada entitas `admin`, `pelanggan`, `transaksi`, dan `pengaturan_toko`.

```text
hola-laundry/
├── api/               # Endpoint REST API untuk komunikasi data
├── css/               # Stylesheet utama (Light/Dark mode) & aset logo
├── js/                # Logika interaktif sisi klien (live search & kalkulasi)
├── pages/             # Halaman antarmuka portal pelacakan pelanggan
├── src/               # Class inti aplikasi berbasis PHP OOP
├── vendor/            # Dependensi library dari Composer
├── composer.json      # Konfigurasi autoload & dependensi PHP
├── dashboard.php      # Halaman utama panel kerja Admin & Kasir
├── hola_laundry.sql   # File ekspor struktur & data awal database MySQL
├── index.html         # Halaman beranda & pencarian 4 digit resi
├── login.php          # Sistem autentikasi login staff
└──
