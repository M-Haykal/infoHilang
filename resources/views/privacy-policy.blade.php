<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi | InfoHilang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-700">
    <main class="max-w-4xl mx-auto px-5 py-12">
        <a href="{{ route('start') }}" class="text-blue-600 font-semibold hover:underline">← Kembali ke InfoHilang</a>
        <article class="mt-6 bg-white rounded-2xl shadow-sm p-6 md:p-10 prose prose-slate max-w-none">
            <h1>Kebijakan Privasi InfoHilang</h1>
            <p class="text-sm text-slate-500">Terakhir diperbarui: {{ now()->format('d F Y') }}</p>

            <p>InfoHilang menghargai privasi pengguna. Kebijakan ini menjelaskan data yang kami kumpulkan, alasan penggunaannya, serta pilihan pengguna saat menggunakan platform InfoHilang.</p>

            <h2>1. Data yang Kami Kumpulkan</h2>
            <ul>
                <li>Data akun seperti nama, email, nomor kontak, dan informasi login.</li>
                <li>Data laporan seperti nama objek, deskripsi, foto, dokumen pendukung, status, serta lokasi dan tanggal terakhir terlihat.</li>
                <li>Data laporan penemuan, komentar, balasan, dan komunikasi customer service.</li>
                <li>Data teknis seperti alamat IP, cookie, session ID, jenis perangkat, dan informasi browser yang diperlukan untuk keamanan serta fungsi layanan.</li>
            </ul>

            <h2>2. Penggunaan Data</h2>
            <p>Data digunakan untuk menampilkan dan mengelola laporan, menghubungkan pemilik dengan penemu, mengirim notifikasi dan email layanan, mencegah penyalahgunaan, mendeteksi laporan duplikat, serta meningkatkan kualitas platform.</p>

            <h2>3. Gemini AI</h2>
            <p>InfoHilang dapat menggunakan Gemini AI untuk membantu mendeteksi kemiripan laporan dan menyediakan chatbot. Informasi yang relevan dari laporan dapat dikirim ke layanan AI untuk dianalisis. Jangan memasukkan data sensitif yang tidak diperlukan ke dalam laporan.</p>

            <h2>4. Publikasi Laporan</h2>
            <p>Laporan yang dibuat melalui platform dapat ditampilkan kepada pengguna lain agar komunitas dapat membantu proses pencarian. Hindari menuliskan nomor identitas, informasi finansial, password, atau data sensitif lain yang tidak diperlukan.</p>

            <h2>5. Cookie dan Session Guest</h2>
            <p>InfoHilang menggunakan cookie dan session ID untuk mempertahankan login, memisahkan percakapan guest, menjaga keamanan, dan menyediakan fungsi realtime. Pengguna dapat menghapus cookie melalui pengaturan browser, tetapi beberapa fitur mungkin tidak berfungsi optimal.</p>

            <h2>6. Penyimpanan dan Keamanan</h2>
            <p>Kami menerapkan pembatasan akses berbasis akun, validasi input, perlindungan CSRF, pembatasan akses laporan berdasarkan pemilik, dan pencatatan audit untuk tindakan penting. Tidak ada transmisi atau penyimpanan data yang dapat dijamin 100% bebas risiko.</p>

            <h2>7. Berbagi Data</h2>
            <p>Data dapat dibagikan kepada penyedia layanan pendukung seperti hosting, email, penyimpanan, dan layanan AI sejauh diperlukan untuk menjalankan fitur. Kami tidak menjual data pribadi pengguna.</p>

            <h2>8. Hak Pengguna</h2>
            <p>Pengguna dapat memperbarui data profil, mengubah password, memperbaiki atau menghapus laporan, serta meminta informasi terkait data yang tersimpan. Permintaan penghapusan dapat dibatasi jika data diperlukan untuk keamanan, kewajiban hukum, atau penyelesaian sengketa.</p>

            <h2>9. Perubahan Kebijakan</h2>
            <p>Kebijakan ini dapat diperbarui untuk mengikuti perubahan fitur, keamanan, atau ketentuan yang berlaku. Perubahan akan ditampilkan pada halaman ini beserta tanggal pembaruannya.</p>

            <h2>10. Kontak</h2>
            <p>Untuk pertanyaan atau permintaan terkait privasi, silakan hubungi pengelola InfoHilang melalui kanal customer service yang tersedia di platform.</p>
        </article>
    </main>
</body>
</html>
