# Digitalisasi Proses Manual Kantor

Transformasi proses manual di kantor ke dalam sebuah sistem HRIS (Human Resource Information System) berbasis web dilakukan dengan merancang alur kerja yang terstruktur dan efisien. Berikut adalah gambaran prosesnya:

---

### **1. Autentikasi Pengguna**

Proses otentikasi menjadi gerbang utama untuk setiap pengguna, memastikan akses yang aman dan sesuai peran.

* Karyawan dan Admin dapat masuk (*login*) menggunakan email dan kata sandi.
* Sistem akan menentukan peran pengguna (*role*) untuk menampilkan halaman dan fitur yang relevan.

---

### **2. Manajemen Data Karyawan**

Semua data karyawan terpusat dalam satu basis data, berfungsi sebagai sumber kebenaran tunggal (*single source of truth*) yang mudah diakses dan dikelola.

* Admin dapat menambah data karyawan baru, meliputi nama lengkap, jabatan, gaji, status kepegawaian, dan tanggal mulai masuk.
* Seluruh data tersimpan ke dalam basis data secara terstruktur, mengurangi risiko kesalahan dan kehilangan data.

---

### **3. Manajemen Absensi**

Proses absensi yang efisien dan akurat dengan pencatatan waktu dan lokasi secara otomatis.

* Karyawan cukup klik tombol "Check-in" saat tiba di kantor. Sistem akan secara otomatis menyimpan waktu dan lokasi kehadiran.
* Saat jam pulang, karyawan kembali klik tombol "Check-out" untuk mengakhiri sesi kerja.
* Admin dapat melihat rekapitulasi absensi harian dan bulanan seluruh karyawan dengan mudah.

---

### **4. Penggajian Otomatis**

Sistem mempermudah proses penggajian dengan perhitungan yang otomatis dan transparan.

* Admin menginput komponen gaji pokok, tunjangan, dan potongan lainnya.
* Sistem secara otomatis akan menghitung dan membuat slip gaji digital untuk setiap karyawan.
* Karyawan dapat melihat dan mengunduh (*download*) slip gaji mereka langsung dari dasbor pribadi.

---

### **5. Manajemen Cuti & Izin**

Proses pengajuan dan persetujuan cuti menjadi lebih cepat dan tercatat dengan baik.

* Karyawan dapat mengajukan cuti atau izin melalui sistem dengan mengisi tanggal mulai, tanggal selesai, dan alasan.
* Notifikasi akan dikirimkan ke Admin untuk meninjau pengajuan.
* Admin memiliki hak untuk menyetujui (*approve*) atau menolak (*reject*) permohonan tersebut.
* Status cuti akan diperbarui dan tersimpan di basis data untuk laporan.

---

### **6. Dasbor Terintegrasi**

Dasbor menyediakan ringkasan visual yang informatif untuk setiap pengguna, membantu pengambilan keputusan dan pemantauan data secara *real-time*.

* **Dasbor Admin:** Menampilkan grafik jumlah karyawan, ringkasan absensi harian, dan daftar cuti yang sedang aktif.
* **Dasbor Karyawan:** Menampilkan ringkasan absensi pribadi, slip gaji terakhir, dan status pengajuan cuti.