-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Nov 2022 pada 15.27
-- Versi server: 10.4.17-MariaDB
-- Versi PHP: 7.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sekolah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `achievements`
--

CREATE TABLE `achievements` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `level` varchar(128) NOT NULL,
  `team` varchar(128) NOT NULL,
  `year` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `achievements`
--

INSERT INTO `achievements` (`id`, `title`, `level`, `team`, `year`, `picture`) VALUES
(3, 'JUARA 1 - ISSUDA FUTSAL COMPETITION', 'Kabupaten / Kota Semarang', 'Futsal SMP ISLAM UNGARAN A', '2022', '2814e0b0acd37c1fa31ee55f1e1f8d1c.jpg'),
(4, 'JUARA 3 - ISSUDA FUTSAL COMPETITION', 'Kabupaten / Kota Semarang', 'Futsal SMP ISLAM UNGARAN B', '2022', 'a2b6d51faa8ba3a55dab0c28d8676003.jpg'),
(5, 'JUARA 1 - DAARUL QUR\'AN FUTSAL TOURNAMENT', 'Kota / Kabupaten Semarang', 'Futsal SMP ISLAM UNGARAN A', '2022', 'd1e3676d1fa3924afe9c4b6596e0e07b.JPG'),
(7, 'JUARA 3 - DAARUL QUR\'AN FUTSAL TOURNAMENT', 'Kota / Kabupaten Semarang', 'Futsal SMP ISLAM UNGARAN B', '2022', '0cb31b68d96051b37e0e454872d9d62e.JPG');

-- --------------------------------------------------------

--
-- Struktur dari tabel `beasiswa`
--

CREATE TABLE `beasiswa` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `description` text NOT NULL,
  `organizer` varchar(128) NOT NULL,
  `deadline` varchar(128) NOT NULL,
  `link` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `berkas`
--

CREATE TABLE `berkas` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `file` varchar(128) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `edu_teachers`
--

CREATE TABLE `edu_teachers` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `jenjang` varchar(50) DEFAULT NULL,
  `jurusan` varchar(128) DEFAULT NULL,
  `perguruan` varchar(128) DEFAULT NULL,
  `tahun` varchar(128) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ekskul`
--

CREATE TABLE `ekskul` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `link` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ekskul`
--

INSERT INTO `ekskul` (`id`, `title`, `link`, `picture`) VALUES
(24, 'OSIS', '#', 'd9960bec01c0247000b9d52b67f8e60d.png'),
(25, 'Pramuka', '#', '88280b72b262a7deba2fe997568bb62d.png'),
(26, 'Futsal', '#', '7160ff2e83587fcbe0330a0a4a4ff910.png'),
(27, 'Hadroh Al-Banjari', '#', '5c11be136bc88514eac2bde996f89c11.png'),
(28, 'Sepakbola', '#', 'a8127ebdb624798ae87bdf523296dfa8.png'),
(29, 'Volly', '#', '41885c96f5996d1ae1677bef75ee4b26.png'),
(30, 'Basket', '#', '3f86f93498407cb42200716feb122d62.png'),
(31, 'Renang', '#', 'b4dbfb8011eea3cc37c636492ce92771.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `place` varchar(128) NOT NULL,
  `time` varchar(128) NOT NULL,
  `date` date NOT NULL,
  `seat` int(11) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `picture` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `place`, `time`, `date`, `seat`, `slug`, `picture`) VALUES
(4, 'ISSUDA FUTSAL COMPETITION 2022', '                          <p>-</p>                        ', 'FANTASY FUTSAL AMBARAWA', '08:00 - Selesai', '2022-10-19', 10, 'issuda-futsal-competition-2022-arz4ulqzu7', 'f23367e3f56aa31356659d5179c15d79.png'),
(5, 'DAARUL QUR\'AN FUTSAL TOURNAMENT', '<p>-</p>', 'PONDOK PESANTREN DAARUL QUR\'AN', '08:00 - Selesai', '2022-11-09', 14, 'daarul-qur-an-futsal-tournament-aj79rnfvyr', '47c9a3cd706aef1492c48d910f57fc9e.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `facilities`
--

CREATE TABLE `facilities` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `facilities`
--

INSERT INTO `facilities` (`id`, `title`, `picture`) VALUES
(14, 'Toilet', 'bde0259e1eb75d17e193fd728f8dc2e6.png'),
(15, 'Unit Kesehatan Sekolah', 'd07174a6d8caf46d999a4199bed1ddb6.png'),
(16, 'Aula', 'aada1b9d4afb3d1e7cfc8937eb65105c.png'),
(17, 'Wi-Fi', '8337e653e397a456ab92cf998fd326f1.png'),
(18, 'Ruang Bimbingan Konseling', 'cbd4c8cb13b3d297e3dc4641511285a4.png'),
(19, 'Lapangan Olahraga', '899c96f8e9b76c7deb9be01631489fa5.JPG'),
(20, 'Perpustakaan', 'bfb8a1125fc7982be9efbd5af29ab597.JPG'),
(21, 'Laboratorium IPA', '2beb209ad0e6049da00d06694d00d2fa.png'),
(22, 'Laboratorium Komputer', '041096902228ba25ca02c57e19f32407.JPG');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `title`, `picture`, `created_at`) VALUES
(12, 'Mahasiswa Kampus Mengajar 4 2022', '2d6fc05abdda6d97f39a78af77d42697.jpg', '2022-09-30'),
(14, 'Sekolah', 'a270ff79cb10b5f98cc4b6c013d3f085.jpg', '2022-09-30'),
(15, 'Pramuka', '47f899827c1a6cda15e8badebe2103cd.jpg', '2022-09-30'),
(16, 'ANBK', '38739a3ed43d01970309ebd88c7d4c42.jpg', '2022-09-30'),
(18, 'DPL', '10cdcbf5d3d44d11a89f54d7ef5f8c9e.jpg', '2022-09-30'),
(19, 'TPQ', '28c33ada30421d631e3b2837351e0671.jpg', '2022-09-30'),
(20, 'KBM', '136b62e6f0993d2f16cd403dbac76265.jpg', '2022-10-12'),
(21, 'Senam', '7ca492b011d38d8c7df24cf2ae2d9975.jpg', '2022-09-30'),
(22, 'Olahraga', '89c18a615d7471584f78cd1370799d2d.JPG', '2022-10-12'),
(23, 'Pramuka', 'f32d402c6561fcebe356a8c9d0bf3ddf.JPG', '2022-10-12'),
(24, 'Paskibraka', '7a31b5652bb68ecc0f7534977ec5fe54.JPG', '2022-10-12'),
(25, 'Padus', 'ca9fa526c880d10fa8899b9b8f8c603c.JPG', '2022-10-12'),
(26, 'Paskibra OSIS', '24f6f37e249725a09bfd4d45f722dab6.JPG', '2022-10-12'),
(28, 'Gedung Sekolah', '00476242890dbe29a3a7b76cf08183c0.JPG', '2022-11-05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `historys`
--

CREATE TABLE `historys` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `historys`
--

INSERT INTO `historys` (`id`, `description`) VALUES
(1, '<p>SMP Islam Ungaran yang berlokasi di Jl. Kauman Selatan No. 1 Ungaran, Kecamatan, Ungaran Barat, Kabupaten, Semarang, Jawa Tengah. Berdiri pada tanggal 1 Januari 1978. Terdapat 78 SMP Islam yang berdiri dibawah Yayasan Pendidikan Islam (YASPI), termasuk SMP Islam Ungaran yang berdiri dibawah naungan Yayasan Pendidikan Islam oleh Bapak Drs. Nur Budi Basuki.</p><p>Ketua Umum Yayasan Pendidikan Islam SMP Islam Ungaran pertama dipimpin oleh Bapak Supno Hadi dari tahun 1978 - 2015. Kemudian pada tahun 2015 hingga tahun 2022 (sekarang), telah beralih kepada Bapak Drs. Nur Budi Basuki.</p><p>Pada awalnya SMP Islam Ungaran Bernama SMP Diniyah. SMP Islam Ungaran juga didirikan diatas tanah wakaf dari Bapak Haji Samsudin. Dalam Perkembangannya, SMP Islam Ungaran mengalami periodisasi kepemimpinan (Kepala Sekolah) yaitu:</p><p>1. Bapak Haji Al-Fatah pada tahun 1978 hingga 2012</p><p>2. Bapak Hadi Widodo, S.Psi pada tahun 2012 hingga sekarang (2022)</p>');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keinformatikaan`
--

CREATE TABLE `keinformatikaan` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `description` text NOT NULL,
  `tag` varchar(15) NOT NULL,
  `slug` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `keinformatikaan`
--

INSERT INTO `keinformatikaan` (`id`, `title`, `description`, `tag`, `slug`, `picture`) VALUES
(10, 'Taman Pendidikan Al-Qur\'an', '<p><span style=\"font-size: 1rem;\">Program TPQ (Taman Pendidikan Qur’an) merupakan program unggulan yang ada di SMP Islam Ungaran yang biasa dilakukan setiap hari Senin sampai dengan Kamis pagi pada jam pelajaran pertama. Terdapat empat kelas yang ada di program TPQ yaitu Kelas Al-Quran, Kelas Iqra’, Kelas Tahfidz, dan Kelas Tafsir Al-Qur’an yang mana dalam kelas-kelas tersebut berisi kelompok-kelompok siswa yang dibagi berdasarkan kemampuannya.</span></p><p>Pada Kelas Al-Qur’an siswa dibimbing oleh guru-guru pendamping dalam membaca Al-Qur’an dengan baik dan benar, sedangkan pada Kelas Iqra’ siswa akan dibimbing membaca Iqra’ dan hafalan surah pendek serta do’a sehari-hari. Pada kelas Tahfidz, siswa akan dibimbing oleh guru pendamping untuk menghafalkan Surah-Surah dalam Al-Quran mulai juz 30, disetiap harinya siswa selalu murojaah surah-surah yang dihafalkan.</p><p>Sedangkan untuk Kelas Tafsir, pelaksanaannya dilakukan di serambi Masjid Kauman Ungaran, yang mana di kelompok siswa yang ada di kelas tersebut akan dibimbing untuk belajar tafsir serat isi kandungan dari Surah-Surah Al-Qur’an.</p>', '#TPQ', 'taman-pendidikan-al-qur-an', '8a6f635e526fde3e4a102974308861b2.jpeg'),
(12, 'Pesantren', '<p>SMP Islam Ungaran telah bekerjasama dengan Pondok Pesantren Asy Syaikh Abdurrahman Jambon dalam mengembangkan program keagamaan sebagai upaya mendidik siswa yang berkarakter Islami.&nbsp; Siswa SMP Islam Ungaran yang membutuhkan Asrama sekaligus ingin memperoleh pendidikan berbasis pesantren akan didukung untuk belajar di Pondok Pesantren Asy Syaikh Abdurrahman Jambon. </p><p>Saat ini beberapa siswa sedang mengikuti program tahfiz sekaligus mengenyam pendidikan formal di SMP Islam Ungaran.<br></p>', '#PSTN', 'pesantren', 'a9141bb0c672e69586e3a6a059913e38.jpeg'),
(13, 'Kelas Bilingual ', '<p><span style=\"font-size: 1rem;\">Sekolah Bilingual merupakan salah satu program sekolah yang mengusung penggunaan dwi-bahasa (bahasa inggris dan bahasa arab) sebagai bahasa pengantar dalam pembelajaran. SMP Islam Ungaran mengembangkan sekolah bilingual dengan tujuan meningkatkan kemampuan bahasa inggris dan bahasa arab secara baik dan benar serta menjadikan bahasa sebagai media bagi pengembangan minat dan bakat peserta didik.</span></p><p><span style=\"font-size: 1rem;\">Sekolah Bilingual memiliki 4 sub-program antara lain Bilingual Course, English Wall Magazine, dan English Corner Library. Bilingual Course atau Kelas Bilingual merupakan sebuah ruang untuk mengakomodasi pengembangan peserta didik dalam menguasai pemahaman Bahasa Inggris dan Bahasa Arab dalam bentuk menulis, membaca , dan mengucapkan.</span></p><p><span style=\"font-size: 1rem;\">Sub-program kedua yaitu English Wall Magazine. English Wall Magazine merupakan suatu kegiatan pembuatan majalah dinding (mading) yang di dalamnya memuat berbagai informasi dalam Bahasa Inggris.</span></p><p><span style=\"font-size: 1rem;\">Program ketiga yaitu English Corner Library. English Corner Library yaitu suatu fasilitas seperti perpustakaan yang menyediakan berbagai sumber bacaan berbahasa inggris untuk siswa – siswi SMP Islam Ungaran.</span></p><p><span style=\"font-size: 1rem;\">Program keempat yaitu English Request Song. English Request Song merupakan suatu kegiatan dengan memutarkan lagu berbahasa inggris sebagai pembelajaran Listening dan Writing.</span></p>', '#KBN', 'kelas-bilingual', 'c38ee3a38ddbc842716283bef3c5e8b4.jpeg'),
(14, 'Olahraga Prestasi', '<p>Olahraga Berprestasi adalah salah satu program unggulan yang ada di SMP Islam Ungaran sebagai bagian dari sekolah multitalenta. Proyek Olahraga Berprestasi ini menjadi sebuah program besar yang mendorong peserta didik untuk serprestasi sesuai dengan kecenderungan minat & bakat potensial di bidang Olahraga. SMP Islam Ungaran dalam hal ini fokus dalam menjadikan olahraga sebagai program unggulan yang menjadi ikon bagi pengembangan iklim prestatif sekolah.<br></p>', '#OLPRES', 'olahraga-prestasi', '6fcacf51a088874690f9545baa5ccc8a.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `author` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `news`
--

INSERT INTO `news` (`id`, `title`, `description`, `author`, `picture`, `slug`, `created_at`) VALUES
(8, 'PESTA DEMOKRASI DALAM RANGKA P5 KURIKULUM MERDEKA', '<p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\"><span style=\"-webkit-font-smoothing: antialiased; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-weight: 700; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Siswa SMP Islam Ungaran bersama Mahasiswa Kampus Mengajar 4 Selenggarakan Pesta Demokrasi dalam Rangka Melaksanakan P5 Kurikulum Merdeka</span></p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\"><span style=\"-webkit-font-smoothing: antialiased; margin: 0px; padding: 0px; border: 0px; font: inherit; vertical-align: baseline; color: rgb(128, 0, 128);\"><span style=\"-webkit-font-smoothing: antialiased; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-weight: 700; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Reportactual.com</span></span>&nbsp;– Ungaran – SMP Islam Ungaran merupakan salah satu sekolah di Kabupaten Semarang yang menjadi sasaran Program Kampus Mengajar angkatan 4 Tahun 2022. Fajar Awang Irawan, S.Si.,M.Pd.,Ph.D selaku Dosen Pembimbing Lapangan menekankan bahwa tugas mahasiswa Kampus Mengajar 4 disekolah berfokus pada upaya peningkatan literasi dan numerasi siswa, membantu administrasi sekolah, implementasi kurikulum merdeka dan adaptasi teknologi.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Dengan tujuan tersebut maka Mahasiswa Kampus Mengajar yang terdiri dari Dimas Risqy Agustiyanto dari Pendidikan Sejarah, Zakiyatul Maghfiroh dari Pendidikan Biologi, Millatul Habibah dari Pendidikan Geografi, Amalia Rena Zahra Duma dari Pendidikan Ekonomi, dan Nizarisman Apriansyah dari Pendidikan Teknik Informatika &amp; Komputer harus mampu berkolaborasi dengan seluruh civitas akademika SMP Islam Ungaran dalam Projek Penguatan Profil Pelajar Pancasila sebagai wujud implementasi kurikulum merdeka.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Pesta demokrasi yang dikemas dalam serangkaian Kegiatan Pemilos (Pemilihan Ketua OSIS) diselenggarakan dengan kolaborasi antara Guru maupun Siswa bersama mahasiswa Kampus Mengajar Angkatan 4. Kegiatan ini berlangsung mulai dari tanggal 4 s/d 11 Oktober 2022 yang dimulai dari tahap persiapan, pembentukan Panitia Pemilos beserta Petugas Pemungutan Suara, pembekalan, masa kampanye, pemungutan suara dan perhitungan suara.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Pemilos ini merupakan salah satu kegiatan dalam rangka&nbsp; pelaksanaan Projek Penguatan Profil Pelajar Pancasila (P5). Projek penguatan profil pelajar Pancasila merupakan sarana pencapaian&nbsp;profil pelajar pancasila yang memberikan kesempatan kepada peserta didik untuk “mengalami pengetahuan” sebagai proses&nbsp;penguatan&nbsp;karakter sekaligus kesempatan untuk belajar dari lingkungan sekitarnya.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Sesuai arahan dari Kepala Sekolah SMP Islam Ungaran Bapak Widodo, S.PSi, disampaikan bahwa seluruh siswa kelas VII dilibatkan dalam pelaksanaan pemilos. Seluruh warga sekolah sangat antusias dalam menyaksikan kampanye terbuka yang dilaksanakan setelah kegiatan Upacara Bendera pada Senin, 10 Oktober 2022. Sebelum dilakukan pemungutan suara, seluruh siswa dibekali dengan materi tentang implementasi pelaksanaan Demokrasi di Sekolah yang disampaikan oleh Bapak Hadi Widodo, Kepala Sekolah SMP Islam Ungaran.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Selain itu, materi tentang Manajemen Organisasi juga disampaikan oleh Zakiyatul Maghfiroh, salah satu Mahasiswa Kampus Mengajar yang aktif menjadi pengurus OSIS sejak duduk dibangku SMP-SMA.&nbsp; Pada kesempatan ini Zakiya membagikan pengalaman selama menjadi Pengurus &nbsp;OSIS disekolah. Hari Selasa, 11 Oktober 2022 &nbsp;menjadi acara puncak kegiatan dengan agenda Pemungutan Suara dan Perhitungan Suara secara langsung dan terbuka disaksikan oleh seluruh warga sekolah.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Berdasarkan Kemendikbudristek No.56/M/2022, projek penguatan profil pelajar Pancasila merupakan kegiatan kokurikuler berbasis projek yang dirancang untuk menguatkan upaya pencapaian kompetensi dan karakter sesuai dengan profil pelajar Pancasila yang disusun berdasarkan Standar Kompetensi Lulusan. Pelaksanaan projek penguatan profil pelajar Pancasila dilakukan secara fleksibel dari segi muatan, kegiatan, dan waktu pelaksanaan.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Bapak Hadi Widodo, S.Psi berpesan kepada Mahasiswa dan Bapak Ibu Guru bahwa “Hal yang perlu ditekankan pada pelaksanaan Pemilos ini adalah proses belajar siswa. Maka siswa harus dilibatkan secara aktif agar mereka memiliki pengalaman belajar kontekstual”.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Terlaksananya kegiatan ini diharapkan mampu memberikan pengalaman belajar secara langsung kepada Siswa dalam memahami makna demokrasi. Melalui Proyek ini siswa berproses melalui pengalaman belajarnya untuk mencapai 3 dimensi Profil Pelajar Pancasila, diantaranya yaitu 1). Gotong Royong dengan elemen Kolaborasi, 2). Bernalar Kritis dengan elemen refleksi pemikiran dan berpikir kritis dalam mengambil keputusan,&nbsp; 3). Mandiri dengan elemen pemahaman diri, &nbsp;menghadapi segala situasi, dan regulasi diri.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\"><br></p>', 'Administrator', '88acb8533720a8598bded434c523afd1.jpg', 'pesta-demokrasi-dalam-rangka-p5-kurikulum-merdeka-degzq9h31m', '2022-10-21'),
(9, 'PERINGATAN HARI GURU NASIONAL SMP ISLAM UNGARAN', '<p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\"><span style=\"-webkit-font-smoothing: antialiased; margin: 0px; padding: 0px; border: 0px; font: inherit; vertical-align: baseline; color: rgb(255, 102, 0);\"><span style=\"-webkit-font-smoothing: antialiased; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-weight: 700; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Reportactual.com</span></span>&nbsp;– Jumat, 25 November 2022 – SMP Islam Ungaran menyelenggarakan kegiatan Kesenian dan Kreativitas Siswa dalam rangka pelaksanaan Program P5 (Proyek Penguatan Profil Pelajar Pancasila) dengan tema Kearifan Lokal. Jumat 25/11/22 merupakan Puncak Program P5 yang dikemas bersama acara peringatan Hari Guru Nasional dengan tema “Serentak Berinovasi Wujudkan Merdeka Belajar”.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Kegiatan ini dibuka oleh Dra. Sri Oning Arbaatiningtiyas selalu Waka Kurikulum SMP Islam Ungaran. Serangkaian acara puncak berlangsung sukses di aula SMP Islam Ungaran dengan melibatkan seluruh siswa yang didampingi oleh Mahasiswa Kampus Mengajar 4 dan Guru sebagai fasilitator.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Total ada 6 jenis tarian kelompok yang ditampilkan oleh siswa pada puncak kegiatan ini. Diantaranya tari Gambyong Semarangan, Tari Rewo-Rewo, Tari Kesatria, Tari Cendrawasih dan 2 Tari Kreasi</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Adanya kegiatan ini, memberikan ruang bagi siswa untuk mengembangkan potensi sesuai dengan minat dan bakatnya.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Hal yang tak kalah menarik dari beragam tarian yang ditampilkan oleh siswa adalah Master of Ceremony yang membawakan acara ini menggunakan 3 bahasa diantaranya bahasa Indonesia, bahasa Inggris, dan bahasa Arab. Hal ini merupakan bagian dari langkah sekolah yang sedang merintis program sekolah trilingual.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Selain kesenian tari, beberapa siswa juga menunjukan kebolehannya dalam membaca puisi yang juga merupakan karya mereka sendiri.</p><p style=\"-webkit-font-smoothing: antialiased; margin: 10px 0px 20px; padding: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-stretch: inherit; font-size: 17px; line-height: 26px; font-family: &quot;Source Sans Pro&quot;, Arial, Helvetica, sans-serif; vertical-align: baseline; hyphens: auto; word-break: break-word; background-color: rgb(249, 249, 249);\">Harapan Kepala Sekolah SMP Islam Ungaran, Bapak Hadi Widodo, S. Psi melalui kegiatan proyek ini siswa dapat mengalami proses pembelajaran secara langsung. Siswa terlibat aktif dalam merencanakan konsep kegiatan, pelaksanaan, evaluasi, dan penyusunan laporan sesuai dengan perannya.</p>', 'Administrator', '60ad38b1e61c5fa61b0b54cfffb8e7f3.jpg', 'peringatan-hari-guru-nasional-smp-islam-ungaran-wwfv0qelxq', '2022-11-29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sambutan`
--

CREATE TABLE `sambutan` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sambutan`
--

INSERT INTO `sambutan` (`id`, `description`) VALUES
(1, '<p><img src=\"http://localhost/sekolah/src/img/dist/Kepsek.png\" style=\"width: 25%; float: right;\" class=\"note-float-right\"><span style=\"font-size: 1rem;\">Bismillahirahmannirrahim</span></p><p>Assalamualaikum Warahmatullah Wabarakatuh</p><p>Mari kita panjatkan puji dan syukur kehadirat Allah SWT atas rahmat dan karunia-Nya website sekolah dengan alamat <a href=\"www.smpislamungaran.sch.id\" target=\"_blank\">www.smpislamungaran.sch.id</a> telah kami buat. Tak lupa shalawat serta salam kita haturkan kepada junjungan nabi kita yaitu Nabi Muhammad Shallallahu ‘alaihi wasallam.&nbsp;</p><p>Kami ucapkan Selamat Datang di Official Website resmi SMP Islam Ungaran. Saya selaku kepala sekolah mengucapkan terimakasih kepada segenap tim pembuat website yang telah bekerja keras untuk memperkenalkan sekolah melalui website SMP Islam Ungaran. Tujuan adanya website SMP Islam Ungaran adalah sebagai media untuk menyebarkan berbagai informasi sekolah kepada seluruh civitas akademika seperti&nbsp; pimpinan, guru, karyawan dan siswa serta masyarakat atau khalayak umum mengenai profil sekolah, program unggulan sekolah, prestasi sekolah, dan lain sebagainya. Selain itu, website juga digunakan sebagai media promosi sekolah untuk mengenalkan sekolah kepada masyarakat luas.&nbsp;</p><p>Kami harap website ini bisa bermanfaat bagi para civitas akademika dan masyarakat luas pada umumnya. Kami menerima segala kritik dan saran yang membangun untuk kemajuan website ini agar dapat berkembang dengan lebih baik lagi kedepannya.&nbsp;</p><p>Terimakasih atas perhatiannya, semoga Allah ‘Azza Wa Jalla menyertai doa kita semua, Aamiin.</p><p>Wassalamualaikum Warahmatullahi Wabarakatuh.</p><p>Hormat kami,</p><p>Kepala SMP Islam Ungaran</p><p><br></p><p><br></p><p>Hadi Widodo, S.Psi</p>');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `picture`) VALUES
(1, 'Taqwa dan Intelektual', 'f14856d68b2148ce6e6e755fdf1a7cdf.JPG'),
(3, 'Unggul dan Berprestasi', 'd4cee3145de4962f403ba8ad5e28d835.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur`
--

CREATE TABLE `struktur` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `struktur`
--

INSERT INTO `struktur` (`id`, `description`) VALUES
(1, '<p style=\"text-align: center;\"><img src=\"http://localhost/sekolah/src/img/dist/struktur-organisasi.png\" style=\"\"></p>');

-- --------------------------------------------------------

--
-- Struktur dari tabel `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `nip` varchar(128) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `jabatan` varchar(128) NOT NULL,
  `kontak` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `email` varchar(128) NOT NULL,
  `picture` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `teachers`
--

INSERT INTO `teachers` (`id`, `nip`, `nama`, `jabatan`, `kontak`, `alamat`, `email`, `picture`) VALUES
(26, '5360742643110043', 'Hadi Widodo', 'Kepala Sekolah', '081326295591', 'Jl. Setenenan Tengah No.3', 'hadi_widodo1964@yahoo.com', '38a82fe72441cd533a700d6b6797ce0d.png'),
(27, '4341741643300023', 'Sri Oning Arbaatiningtyas', 'Wakasek / Kurikulum', '08112724265', 'Jl Wisnu Wardana IV No 5', 'srioning63@yahoo.co.id', 'd050aed85f455446554c5d58144a8771.png'),
(28, '2451747648200003', 'Ismail', 'Guru TIK / Pembina OSIS', '085865622153', 'Kauman Utara No. 12', 'ismailabuisa7@gmail.com', 'e08af83125f18b73294f1d2b92cdb1c2.png'),
(29, '2536752655200002', 'Nur Haryanto', 'Tenaga Administrasi Sekolah', '08157752197', 'Jl.terbayan Utara No.28a', 'nurh4ry4nto@gmail.com', '82f47862c0babc568ca76869fe1db0ab.png'),
(30, '-', 'Rini Rumbiyanti', 'Tenaga Administrasi Sekolah / Bendahara BOS/BOP', '082134811900', 'Jl. Semangka No 49 Bandarjo', 'rumbiyatirini@gmail.com', '10a3631ae02355310fe5611eae71e881.png'),
(31, '-', 'FITRIA RIYAN PARAPITA', 'Guru Mapel / Operator Sekolah', '085727011115', 'BANDARAN TIMUR', 'fitriarian7@gmail.com', '24ddbdfb4c971b8c9456214535eb1deb.png'),
(32, '-', 'Mansur Anandita', 'Guru Mapel', '085740204650', 'Pudakpayung Setuk\r\n', 'anandita.mansur@gmail.com', '49590212e84e5a264f8a325c16c38e1f.png'),
(33, '-', 'Angga Khoirul Sidik', 'Guru Mapel', '089636759898', 'Jl. Darmawangsa II B RT.09/RW.06', 'angga.sidik83@gmail.com', '440fa31c7691c17eecb52681070cb46b.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(128) NOT NULL,
  `username` varchar(128) NOT NULL,
  `password` varchar(128) NOT NULL,
  `last_login` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `last_login`) VALUES
(1, 'Administrator', 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', '2022-10-17 02:46:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visi_misi`
--

CREATE TABLE `visi_misi` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `visi_misi`
--

INSERT INTO `visi_misi` (`id`, `description`) VALUES
(1, '<div style=\"text-align: center;\"><b>VISI</b></div><div style=\"text-align: left;\"><p class=\"MsoNormal\" style=\"text-align: justify; \">Berprestasi dalam ilmu pengetahuan dan teknologi, bertaqwa dan berakhlakul karimah.</p><p class=\"MsoNormal\" style=\"text-align: justify; \"><br></p><p class=\"MsoNormal\" style=\"text-align: center;\"><b>MISI</b></p><ol><li style=\"text-align: left;\"><p class=\"MsoNormal\">Melaksanakan Pembelajaran Secara Efektif dan Optimal Dengan Ilmu Pengetahuan dan Teknologi dan Iman dan Taqwa.<o:p></o:p></p></li><li style=\"text-align: left;\"><p class=\"MsoNormal\">Melaksanakan Keterampilan Khusus dan Meningkatkan Perolehan Nilai Sebagai Perwujudan Mutu Sekolah.<o:p></o:p></p></li><li style=\"text-align: left;\"><p class=\"MsoNormal\">Menanamkan Serta Melaksanakan Kegiatan Keimanan dan Ketaqwaan Kepada ALLAH S.W.T Secara Efektif dan Optimal.</p></li></ol><p class=\"MsoNormal\" style=\"text-align: justify; \"><o:p></o:p></p></div>');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `edu_teachers`
--
ALTER TABLE `edu_teachers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indeks untuk tabel `ekskul`
--
ALTER TABLE `ekskul`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `historys`
--
ALTER TABLE `historys`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `keinformatikaan`
--
ALTER TABLE `keinformatikaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sambutan`
--
ALTER TABLE `sambutan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `struktur`
--
ALTER TABLE `struktur`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `visi_misi`
--
ALTER TABLE `visi_misi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `beasiswa`
--
ALTER TABLE `beasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `berkas`
--
ALTER TABLE `berkas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `edu_teachers`
--
ALTER TABLE `edu_teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `ekskul`
--
ALTER TABLE `ekskul`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `historys`
--
ALTER TABLE `historys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `keinformatikaan`
--
ALTER TABLE `keinformatikaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `sambutan`
--
ALTER TABLE `sambutan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `struktur`
--
ALTER TABLE `struktur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `visi_misi`
--
ALTER TABLE `visi_misi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `edu_teachers`
--
ALTER TABLE `edu_teachers`
  ADD CONSTRAINT `edu_teachers_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
