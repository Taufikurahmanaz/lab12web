USE lab10web;

INSERT INTO artikel (judul, isi)
SELECT 'Belajar Konsisten, Satu Langkah Setiap Hari',
       'Perubahan besar sering dimulai dari kebiasaan kecil. Sisihkan waktu setiap hari untuk belajar, mencoba, dan mengevaluasi hal yang sudah dilakukan.'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM artikel WHERE judul = 'Belajar Konsisten, Satu Langkah Setiap Hari'
);

INSERT INTO artikel (judul, isi)
SELECT 'Membuat Website yang Nyaman Digunakan',
       'Website yang baik bukan hanya menarik. Navigasi yang jelas, teks yang mudah dibaca, dan waktu muat yang singkat membantu pengunjung menemukan informasi.'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM artikel WHERE judul = 'Membuat Website yang Nyaman Digunakan'
);

INSERT INTO artikel (judul, isi)
SELECT 'Catatan Kecil untuk Mengelola Waktu',
       'Mulailah dengan menuliskan tiga prioritas utama. Kerjakan satu per satu, beri jeda singkat, dan sisakan waktu untuk meninjau kembali hasilnya.'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM artikel WHERE judul = 'Catatan Kecil untuk Mengelola Waktu'
);

INSERT INTO artikel (judul, isi)
SELECT 'Berbagi Pengetahuan di Ruang Digital',
       'Tulisan yang sederhana dapat membantu orang lain memahami sebuah ide. Sampaikan konteks, gunakan contoh, dan susun informasi dengan runtut.'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM artikel WHERE judul = 'Berbagi Pengetahuan di Ruang Digital'
);
