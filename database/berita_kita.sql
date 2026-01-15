-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Jan 2026 pada 22.30
-- Versi server: 12.1.2-MariaDB
-- Versi PHP: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `berita_kita`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `penulis` varchar(100) DEFAULT 'Admin',
  `id_kategori` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id_berita`, `judul`, `isi`, `gambar`, `tanggal`, `penulis`, `id_kategori`) VALUES
(6, 'Pertanyaan', 'Jika sejak awal gusti Allah menciptakan manusia untuk ditempatkan dibumi (Al-Baqoroh:30), kenapa harus ditempatkan di sorga tetlebih dahulu ?', '1768148753_column_chart.png', '2026-01-11 16:25:53', 'Admin', 4),
(9, 'Sihir politik', 'Dalam sejarah dan beberapa konteks politik modern, keyakinan terhadap ilmu sihir terkadang muncul dengan berbagai cara, meskipun tidak diakui secara resmi dalam sistem politik yang berbasis rasional dan ilmiah. Berikut adalah beberapa peran yang sering dikaitkan dengannya:\\r\\n \\r\\nDalam Sejarah Politik\\r\\n \\r\\n- Alat untuk Memperkuat Kekuasaan\\r\\n\\r\\nBeberapa pemimpin kuno menggunakan keyakinan akan sihir atau kekuatan gaib untuk memperkuat legitimasi kekuasaan mereka. Misalnya, mereka mungkin menyatakan dirinya memiliki hubungan khusus dengan kekuatan supranatural atau mampu menggunakan sihir untuk kebaikan rakyat, sehingga mendapatkan dukungan lebih banyak.\\r\\n\\r\\n- Alat Serangan terhadap Lawan\\r\\n\\r\\nSeringkali tuduhan melakukan sihir digunakan untuk menghancurkan reputasi lawan politik. Di Eropa abad pertengahan, banyak orang yang dituduh sebagai penyihir adalah mereka yang memiliki posisi politik atau sosial tertentu yang dianggap mengancam kelompok berkuasa, dan perburuan penyihir tersebut memiliki dampak signifikan pada peta kekuasaan kala itu.\\r\\n \\r\\nDalam Politik Modern\\r\\n \\r\\n- Faktor Pengambil Keputusan bagi Beberapa Individu:\\r\\n\\r\\n Beberapa politisi secara pribadi mempercayai ilmu sihir dan berkonsultasi dengan dukun, astrolog, atau paranormal untuk mendapatkan nasihat dalam pengambilan keputusan penting. Misalnya, mantan Presiden AS Ronald Reagan dan istri nya Nancy pernah menggunakan jasa astrolog untuk menentukan jadwal aktivitas penting, termasuk kunjungan luar negeri dan pembedahan.\\r\\n\\r\\n- Alat untuk Mempengaruhi Masyarakat: \\r\\n\\r\\nDalam beberapa kasus, narasi tentang sihir digunakan untuk mempengaruhi opini publik atau membentuk pandangan terhadap lawan politik. Misalnya, di Iran, ada klaim bahwa negara-negara musuh menggunakan ilmu sihir dan makhluk gaib untuk melakukan spionase atau menyerang Iran, yang dapat digunakan untuk memperkuat solidaritas nasional atau menjelaskan kegagalan tertentu.\\r\\n\\r\\n#spiritual21 #politik #sihir #mistis #horor #ilmusihir', '1768173674_FB_IMG_1768173630289.jpg', '2026-01-11 23:21:14', 'Admin', 1),
(10, 'Australia mencatat sejarah', '📌 Australia kembali mencatat sejarah dunia dalam bidang transportasi ramah lingkungan. Negara kanguru ini menghadirkan sebuah inovasi luar biasa ; kereta penumpang bertenaga surya pertama yang benar-benar beroperasi secara komersial. \\r\\n\\r\\n➡️ Kereta ini dijalankan oleh Byron Bay Railroad Company di kawasan Byron Bay, New South Wales ; Uniknya, kereta ini tidak lagi menggunakan bahan b4kar diesel sebagai penggerak utamanya, melainkan energi murni dari matahari yang disimpan di dalam baterai canggih.\\r\\n\\r\\n➡️ Kereta tersebut beroperasi di jalur pendek sekitar 3 kilometer, menghubungkan pusat kota Byron Bay dengan kawasan North Beach. Panel surya dipasang di atap kereta dan juga di depot stasiun untuk menangkap energi matahari yang kemudian disalurkan ke baterai penyimpanan ; Energi inilah yang mendorong kereta bergerak tanpa suara bising mesin diesel dan tanpa emisi g4s buang.\\r\\n\\r\\n➡️ Menurut laporan resmi dari Byron Bay Railroad Company, sistem ini mampu mengurangi ketergantungan pada energi fosil secara drastis. Bahkan, dalam kondisi cerah, seluruh perjalanan kereta ini dapat dilakukan hanya dengan energi matahari ; Jika cadangan energi kurang, listrik tambahan dari jaringan grid juga tersedia untuk menjaga operasional, sehingga pelayanan tetap berjalan tanpa hambatan.\\r\\n\\r\\n➡️ Proyek ini tidak hanya membuktikan bahwa transportasi publik bisa lebih ramah lingkungan, tetapi juga menjadi simbol nyata peralihan dunia menuju energi bersih ; Dengan keberhasilan Australia mengoperasikan kereta bertenaga surya pertama ini, banyak pihak berharap teknologi serupa bisa dikembangkan di jalur kereta yang lebih panjang di seluruh dunia.\\r\\n\\r\\n➡️ Fenomena ini pun menjadi pusat perhatian publik internasional. Bukan hanya karena inovasinya yang unik, tetapi juga karena keberanian Australia mengambil langkah besar dalam mengurangi jejak karbon di sektor transportasi ; Langkah ini dianggap sejalan dengan upaya global menekan dampak perubahan iklim.\\r\\n\\r\\n➡️ Sumber Wikipedia – Byron Bay Train\\r\\n\\r\\n#SolarTrain #Australia #InovasiHijau #TransportasiBersih #EnergiTerbarukan #ByronBay #GoGreen #ZeroEmission #TeknologiMasaDepan', NULL, '2026-01-12 00:03:09', 'Admin', 1),
(11, 'Quotes bung hatta', 'Kata-kata Bung Hatta ini merangkum semangat keadilan dan tanggung jawab terhadap alam Indonesia. Sebagai perumus Pasal 33 UUD 1945, beliau menegaskan bahwa sumber daya alam harus dikelola untuk kemakmuran rakyat, bukan untuk segelintir orang yang merusaknya. Pesan ini tetap relevan hari ini di tengah isu Lingkungan saat ini, kita diingatkan bahwa alam adalah titipan, bukan milik pribadi. Bung Hatta dikenal hidup sangat sederhana. Di masa tuanya, bahkan beliau tak mampu untuk membeli sepatu baru dan lebih memilih menabung sedikit demi sedikit untuk membeli mesin ketik bukan untuk kemewahan, tetapi agar tetap bisa menulis dan berbagi pemikirannya untuk bangsa. Kesederhanaan itu bukanlah kemiskinan, melainkan cermin kejujuran dan pengabdian. Ia menunjukkan bahwa cinta tanah air dan kejujuran jauh lebih berharga dari harta. Sumber: Mohammad Hatta, “Demokrasi Kita” (1957) Biografi “Untuk Negeriku: Sebuah Otobiografi” (1981) Arsip Bung Hatta, Perpustakaan Nasional RI', NULL, '2026-01-12 00:38:15', 'Admin', 6),
(14, 'Sejarah komputer', 'Sejarah Perkembangan Komputer dari Masa ke Masa\n\nSejarah Perkembangan Komputer dari Masa ke Masa\nOleh Universitas Cakrawala\n\n•\n\n20 November 2023\n\nArticle Image\nTidak bisa dipungkiri jika sebagian besar kegiatan yang dilakukan manusia di era modern seperti saat ini dilakukan menggunakan komputer. Terlebih lagi setelah pandemi Covid-19 yang melanda dunia, hampir seluruh aspek kegiatan manusia bertransformasi menjadi serba online.\n\nPerangkat komputer yang awal mulanya hanya digunakan sebagai sarana penunjang pekerjaan, kini sudah menjadi kebutuhan pokok yang wajib dimiliki masyarakat dunia. Maka tidak heran jika komputer sekarang ini sudah lebih canggih, dilengkapi dengan fitur-fitur yang dapat kita manfaatkan untuk kebutuhan hidup sehari-hari.\n\nTapi, kalian tau nggak awal mula munculnya komputer gimana? Dan bagaimana sejarah perkembangan komputer dari masa ke masa?\n\nDalam artikel ini kami akan membahas lebih dalam mengenai sejarah komputer dari masa ke masa. Simak informasi selengkapnya di bawah ini ya!\n\nBaca juga: Apa itu RAM, Cara Kerja, Jenis dan Fungsinya untuk Komputer\n\nPengertian Komputer\n\nKomputer merupakan sebuah perangkat elektronik yang digunakan untuk mengelola data berdasarkan perintah yang sudah diprogramkan. Kata komputer sendiri berasal dari Bahasa Yunani computare yang berarti menghitung atau melakukan proses berhitung aritmatika.\n\nSeiring dengan perkembangannya, komputer tidak hanya digunakan sebagai alat berhitung saja. Tetapi juga bisa mengolah data lain dalam bentuk teks, suara, gambar, atau video. Selain itu, komputer dapat menyimpan dan memanipulasi data sesuai dengan keperluan penggunanya. Komputer telah menjadi tonggak penting yang merevolusi kegiatan kehidupan manusia sehari-hari.\n\n\n \n\n \n\nCek juga:\n\n \n\nDaftar 10 Universitas yang Ada Jurusan Ilmu Komputer\n9 Universitas Jurusan Ilmu Komputer di Jakarta\n \n\n \n\nAwal Mula Penemuan Komputer\nKomputer pertama kali ditemukan pada 1822 oleh seorang ahli matematika yang berasal dari Inggris, yakni Charles Babbage. Awal mulanya, Charles Babbage bermaksud untuk menciptakan sebuah mesin hitung bertenaga uap yang dapat menghitung tabel angka. Mesin tersebut kemudian diberi nama “Difference Engine 0” yang disinyalir sebagai komputer pertama di dunia. Bentuk dari difference engine 0 ini tentu sangat jauh berbeda dengan kebanyakan model komputer sekarang.\n\nCharles Babbage dinobatkan sebagai “Bapak Komputer” sebagai apresiasi atas karyanya. Sejarah perkembangan komputer hingga era digital saat ini telah mengalami perluasan bentuk hingga menjadi portable seperti laptop, serta makna dari komputer sendiri sudah digunakan untuk berbagai tujuan.\n\n \n\nBaca juga: Catat! Ini Dia Pengertian, Sejarah, Dan Manfaat Komputer Kuantum\n\nSejarah Perkembangan Komputer dari Masa Ke Masa\nSecara garis besar, sejarah perkembangan komputer terbagi menjadi dua era, yaitu era sebelum tahun 1940 dan era sesudah tahun 1940. Sebelum tahun 1940, komputer hanya digunakan sebagai alat hitung saja. Sedangkan setelah tahun 1940, lahirlah komputer generasi pertama hingga kemudian berlanjut sampai generasi kelima.\n\n1. Komputer Generasi Pertama (1940-1956)\n\nPerangkat komputer pertama ternyata dipicu karena adanya Perang Dunia II. Berawal dari Jerman yang membuat komputer Z3 yang bertujuan untuk merancang peluru kendali dan juga pesawat terbang. Selain itu, pada 1943 Inggris menciptakan komputer pemecah kode rahasia yang dinamakan Komputer Colossus. Dampak pembuatan Colossus ini tidak terlalu mempengaruhi perkembangan industri komputer saat itu, tetapi ia hanya didesain untuk memecahkan kode rahasia yang digunakan Jerman Nazi.\n\nSejarah perkembangan komputer lain pada generasi pertama yaitu adanya Electronic Numerical Integrator and Computer (ENIAC) yang dibuat atas kerjasama antara pemerintah Amerika Serikat dengan Universitas Pennsylvania. Dirancang oleh John Presper Eckert dan John Mauchly, ENIAC menjadi komputer serbaguna yang bekerja 1000 kali lebih cepat dibandingkan Mark I.\n\nBaca juga: Pengertian, Jenis, Dan Fungsi Arsitektur Komputer\n\n2. Komputer Generasi Kedua (1959-1965)\n\nBeranjak ke tahun 1959, komputer generasi kedua mulai menggunakan transistor sebagai pengganti tube vakum sehingga ukurannya lebih kecil dari komputer generasi pertama.\n\nPada era ini komputer mengalami perkembangan dengan menerapkan memori inti magnetic yang digunakan untuk menyimpan dan memproses data lebih cepat. Contoh komputer generasi kedua diantaranya DEC, LARC, Stertch, PDP-5, PDP-8. IBM 7070, IBM 1400, NCR 300, dan sebagainya.\n\n3. Komputer Generasi Ketiga (1965-1970)\n\nKomputer generasi ketiga ini mulai berkembang dengan penggunaan software dan hardware yang lebih canggih lagi. Dengan penemuan Integrated Circuit (IC), ukuran komputer bisa semakin mengecil dengan performa yang lebih baik. IC ini ditemukan oleh Jack Kilby, seorang insinyur asal Texas pada tahun 1958.\n\nKemajuan komputer pada generasi ini yaitu penggunaan sistem operasi yang memungkinkan mesin untuk menjalankan berbagai program yang berbeda secara bersamaan dengan sebuah program utama yang mengkoordinasi memori komputer.\n\n4. Komputer Generasi Keempat (Dimulai Tahun 1970)\n\nSejarah perkembangan komputer pada generasi ini tentunya semakin maju dari segi penyimpanan, kecepatan, software, dan hardware. Pada generasi ini juga komponen-komponen komputer sudah semakin banyak dijual.\n\nKomputer generasi keempat menciptakan komponen Large Scale IC (LSI) yang memuat ratusan komponen dalam sebuah chip tunggal. Beberapa contoh produk dari VLSI yaitu Intel Pentium I, Pentium II, Celeron, Core i3, i5, i7, Ivy Bridge, Athlon, dan AMD K6. Di generasi ini juga komputer sudah mulai banyak menggunakan sistem Window dan mouse.\n\n \n\n5. Komputer Generasi Kelima (sekarang-masa depan)\n\nKomputer generasi kelima merupakan komputer yang kita gunakan dalam kehidupan sehari-hari. Ukurannya semakin kecil dan praktis untuk dibawa kemana-mana. Dari segi software pun sudah beragam sehingga bisa menunjang kebutuhan masyarakat sehari-hari.\n\nPenggunaan nano technology dan komputer quantum merubah penampilan komputer yang kita ketahui sebelumnya. Bentuk komputer generasi kelima sudah sangat bervariasi, mulai dari smartphone hingga smartwatch.\n\nSekarang komputer menjadi sesuatu yang tidak dapat dipisahkan dari kehidupan sehari-hari. Kecanggihan teknologi dan komputer telah mengubah cara kita bekerja, belajar, berkomunikasi, dan menikmati hiburan.\n\nBaca juga: Contoh Penerapan Ilmu Komputer untuk Kehidupan Sehari-hari\n\nJika kamu tertarik dengan Sejarah perkembangan komputer dan ingin menjadi bagian dari masa depan yang cerah, maka kuliah di jurusan Ilmu Komputer Cakrawala University menjadi pilihan yang tepat. Di Cakrawala University, kamu akan belajar tentang berbagai aspek ilmu komputer yang mendalam dan dibutuhkan untuk menjadi seorang profesional di bidang ilmu komputer.\n\nMari bergabung dengan kami dan menjadi bagian dari masa depan. Daftarkan dirimu segera ya!', '1768208240_image_1767913622000.jpeg', '2026-01-12 08:02:26', 'Admin', 1),
(16, 'Sejarah Lahirnya Pancasila: Pengertian, Tokoh, dan Rumusan', 'menu\r\nLogo\r\nSearch for:\r\n\r\nCari artikel di sini!\r\nHome\r\nFakta Seru\r\nSejarah Lahirnya Pancasila: Pengertian, Tokoh, dan Rumusan\r\nRinggana Wandy Wiguna\r\n\r\nOctober 16, 2024 • 6 minutes read\r\n\r\n\r\nSejarah Lahirnya Pancasila\r\n\r\nPancasila sebagai dasar negara memiliki sejarah yang panjang dan sakral untuk bangsa Indonesia. Bagaimana sejarah lahirnya Pancasila, mulai dari apa itu Pancasila, proses perumusannya, hingga dijadikan sebagai dasar negara? Mari kita bahas bersama-sama hal-ihwal Pancasila.\r\n\r\n—\r\n\r\n \r\n\r\nGuys, kalian pasti sudah sering dengar tentang Pancasila, kan? Pancasila itu bukan cuma sekadar lima sila, tapi juga punya sejarah panjang dan menarik banget lho. Awalnya, Pancasila dirumuskan untuk menjadi pedoman hidup berbangsa bagi kita semua.\r\n\r\nPancasila lahir melalui proses yang panjang dan penuh diskusi dari berbagai tokoh penting Indonesia. Mereka berjuang untuk menyusun dasar negara yang bisa menyatukan semua keberagaman yang ada di Indonesia. Proses ini ngga mudah ya guys, karena melibatkan perdebatan dan pemikiran yang mendalam.\r\n\r\nNah, setelah melalui perjalanan panjang, Pancasila akhirnya ditetapkan sebagai dasar negara dan ideologi bangsa Indonesia. Fungsi Pancasila ini sangat penting karena menjadi pedoman dalam kehidupan bernegara dan berbangsa. \r\n\r\nBiar kamu makin kenal dengan Pancasila, yuk, simak sejarah lahirnya Pancasila berikut ini. \r\n\r\n \r\n\r\nPengertian Pancasila \r\nSecara etimologis, Pancasila berasal dari bahasa Sanskerta. Kata “panca” berarti lima dan “sila” berarti dasar atau prinsip. Jadi, Pancasila adalah lima prinsip utama yang menjadi fondasi dan pedoman hidup bagi kita sebagai bangsa Indonesia.\r\n\r\nSetiap sila dalam Pancasila mencerminkan nilai-nilai moral, sosial, dan politik yang diharapkan menjadi panduan bagi kita semua. Nilai-nilai ini menjaga agar kehidupan bermasyarakat tetap harmonis dalam keberagaman.\r\n\r\nDengan hadirnya Pancasila, kita punya pedoman untuk menciptakan harmoni di antara berbagai suku, agama, dan budaya yang ada di Indonesia. Prinsip-prinsip ini juga menekankan pentingnya toleransi, gotong royong, dan keadilan sosial. Pancasila benar-benar jadi pilar kokoh dalam menjaga persatuan dan kesatuan bangsa kita, deh pokoknya!\r\n\r\nTerus, gimana sih sejarah dari lahirnya Pancasila?\r\n\r\n \r\n\r\nSejarah Lahirnya Pancasila\r\nPancasila lahir melalui proses yang panjang dan melibatkan diskusi serta musyawarah oleh para pendiri bangsa ya guys. \r\n\r\nGagasan tentang dasar negara Indonesia mulai muncul ketika Jepang mengalami kekalahan dalam Perang Dunia II. Saat itu, Jepang membentuk Badan Penyelidik Usaha-usaha Persiapan Kemerdekaan Indonesia (BPUPKI) pada 29 April 1945 setelah menjanjikan kemerdekaan Indonesia. Tugas utama BPUPKI adalah merumuskan dasar negara yang akan menjadi fondasi bagi Indonesia setelah kemerdekaan.\r\n\r\nPada sidang BPUPKI pertama yang berlangsung dari 29 Mei hingga 1 Juni 1945, muncul banyak usulan mengenai dasar negara, termasuk dari tiga tokoh utama: Muhammad Yamin, Soepomo, dan Soekarno. \r\n\r\nPancasila lahir pada tanggal 1 Juni 1945 dalam pidato yang bersejarah oleh Soekarno. Inilah mengapa tanggal tersebut kemudian diperingati sebagai Hari Lahir Pancasila.\r\n\r\n \r\n\r\nTokoh-Tokoh Merumuskan Pancasila\r\nMuhammad Yamin\r\nPada sidang BPUPKI tanggal 29 Mei 1945, Muhammad Yamin mengusulkan lima dasar negara dalam pidatonya, yang dikenal sebagai “Rumusan Yamin”. Usulan Moh. Yamin Sebagai berikut.\r\n\r\nPeri Kebangsaan\r\nPeri Kemanusiaan\r\nPeri Ketuhanan\r\nPeri Kerakyatan\r\nKesejahteraan Rakyat\r\n \r\n\r\nYamin juga menyusun naskah tertulis yang sedikit berbeda dalam uraiannya, tetapi pada intinya tetap menekankan nilai-nilai kebangsaan, kemanusiaan, dan ketuhanan.\r\n\r\n \r\n\r\nSoepomo\r\nSoepomo, sebagai salah satu anggota BPUPKI, juga memberikan pandangannya tentang dasar negara. Dalam pidatonya pada tanggal 31 Mei 1945, ia lebih menekankan konsep negara integralistik di mana negara dan rakyat merupakan satu kesatuan yang tak terpisahkan. Rumusan Pancasila versi Soepomo kurang eksplisit dibanding Soekarno dan Yamin, tetapi ide-idenya berkisar pada prinsip:\r\n\r\nPersatuan\r\nKekeluargaan\r\nKebudayaan\r\nKeadilan Sosial\r\nKetuhanan\r\n \r\n\r\nSoekarno\r\nPada 1 Juni 1945, Soekarno menyampaikan pidato yang memperkenalkan lima prinsip dasar yang ia beri nama Pancasila. Lima prinsip tersebut adalah:\r\n\r\nKebangsaan Indonesia\r\nInternasionalisme atau Perikemanusiaan\r\nMufakat atau Demokrasi\r\nKesejahteraan Sosial\r\nKetuhanan yang Berkebudayaan\r\n \r\n\r\nSoekarno juga menyarankan bahwa kelima sila ini bisa diringkas menjadi Trisila (Tiga Sila), atau bahkan Ekasila (Satu Sila), yaitu Gotong Royong, yang merupakan nilai inti dari Pancasila.\r\n\r\nBaca Juga: Detik-Detik Menuju Proklamasi Kemerdekaan Indonesia\r\n\r\n \r\n\r\nPanitia Sembilan\r\nSetelah usulan dari para tokoh, BPUPKI membentuk sebuah panitia kecil yang dikenal sebagai Panitia Sembilan, yang bertugas untuk merumuskan naskah dasar negara. Panitia ini terdiri dari sembilan anggota, yakni:\r\n\r\nSoekarno\r\nMuhammad Hatta\r\nMuhammad Yamin\r\nAchmad Subardjo\r\nAgus Salim\r\nAbikusno Tjokrosujoso\r\nWahid Hasyim\r\nAbdul Kahar Muzakkir\r\nA.A. Maramis\r\n \r\n\r\nSetelah diskusi dan usulan-usulan tersebut, Panitia Sembilan yang dibentuk oleh BPUPKI menghasilkan Piagam Jakarta pada 22 Juni 1945, yang merupakan rumusan awal dari Pancasila. Dalam Piagam Jakarta, lima sila yang dirumuskan adalah sebagai berikut.\r\n\r\nKetuhanan, dengan kewajiban menjalankan syariat Islam bagi pemeluk-pemeluknya\r\nKemanusiaan yang Adil dan Beradab\r\nPersatuan Indonesia\r\nKerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan dalam Permusyawaratan/ Perwakilan\r\nKeadilan Sosial bagi Seluruh Rakyat Indonesia\r\n \r\n\r\nNamun, kalimat “dengan kewajiban menjalankan syariat Islam bagi pemeluk-pemeluknya” diubah pada 18 Agustus 1945 demi menjaga kesatuan dan persatuan bangsa, dan akhirnya lahirlah rumusan Pancasila yang kita kenal saat ini.\r\n\r\n \r\n\r\nRumusan Pancasila dalam UUD 1945 (18 Agustus 1945)\r\nSetelah perdebatan dan penyesuaian, Pancasila akhirnya disahkan dalam sidang Panitia Persiapan Kemerdekaan Indonesia (PPKI) pada 18 Agustus 1945, dengan rumusan sebagai berikut.\r\n\r\nKetuhanan Yang Maha Esa\r\nKemanusiaan yang Adil dan Beradab\r\nPersatuan Indonesia\r\nKerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan dalam Permusyawaratan/Perwakilan\r\nKeadilan Sosial bagi Seluruh Rakyat Indonesia\r\n \r\n\r\nRumusan inilah yang menjadi dasar negara Indonesia hingga sekarang ya guys.\r\n\r\n \r\n\r\nPancasila Sebagai Dasar Negara\r\nPancasila menjadi sumber utama dari segala hukum yang ada di Indonesia, guys. Ini artinya, setiap peraturan dan undang-undang harus sesuai dengan nilai-nilai yang ada di dalam Pancasila. Dengan adanya Pancasila, hukum di Indonesia jadi lebih kuat untuk menjaga ketertiban dan keadilan di seluruh lapisan masyarakat.\r\n\r\nPancasila ngga cuma penting di aspek hukum, tapi juga dalam menjaga persatuan bangsa kita, guys. Lewat Pancasila, kita diajak untuk saling menghargai perbedaan dan menjunjung tinggi rasa persaudaraan. Inilah yang membuat Pancasila menjadi pondasi utama untuk membangun bangsa yang kuat dan harmonis.\r\n\r\n \r\n\r\nPancasila Sebagai Ideologi Negara\r\nGuys, Pancasila bukan cuma jadi dasar hukum, tapi juga berfungsi sebagai ideologi negara yang mengarahkan tindakan dan kebijakan pemerintahan. Sebagai ideologi, Pancasila memberikan panduan untuk membangun bangsa dan negara dengan tujuan menciptakan keadilan sosial serta kesejahteraan bagi semua rakyat. \r\n\r\nPancasila juga berperan penting dalam menjaga persatuan dan kesatuan bangsa, guys. Lewat Pancasila, kita diajak untuk selalu menghargai perbedaan dan menjunjung tinggi rasa persaudaraan di tengah masyarakat yang majemuk.\r\n\r\nIni membantu kita membangun bangsa yang kuat dan harmonis, di mana keberagaman bukan menjadi penghalang, tapi kekuatan. Maka dari itu, Pancasila adalah pondasi utama yang terus membimbing kita untuk membentuk Indonesia yang lebih baik.\r\n\r\nBaca Juga: 7 Penyimpangan Demokrasi Terpimpin terhadap Pancasila dan UUD 1945\r\n\r\n \r\n\r\nFungsi Pancasila\r\nFungsi Pancasila itu luas banget, guys. Selain jadi dasar negara, Pancasila juga berperan sebagai ideologi dan pandangan hidup yang mengarahkan masyarakat dalam berperilaku. Selain itu, Pancasila juga berfungsi sebagai alat pemersatu bangsa, membantu menciptakan norma dan nilai yang mendukung kerukunan di tengah perbedaan yang ada.\r\n\r\nAdanya Pancasila, diharapkan masyarakat dapat hidup rukun dan damai. Pancasila mengajak kita untuk saling menghormati dan menerima perbedaan, sehingga kita bisa bersama-sama membangun bangsa yang lebih baik. Dalam konteks ini, Pancasila bukan sekadar teori, tetapi menjadi pedoman nyata dalam kehidupan sehari-hari.\r\n\r\nMasyarakat Indonesia harus mengetahui sejarah dan makna Pancasila. Diharapkan kita semua bisa lebih menghargai dan mengamalkan nilai-nilainya dalam kehidupan sehari-hari ya guys. Pancasila adalah identitas bangsa Indonesia yang harus kita jaga dan lestarikan. Jadi, mari kita praktikkan Pancasila dalam tindakan nyata demi kebaikan bersama!\r\n\r\n–', 'berita_1768208023.png', '2026-01-12 08:53:43', 'Admin', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Nasional'),
(2, 'Olahraga'),
(3, 'Teknologi'),
(4, 'Budaya'),
(6, 'Umum');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `admin` varchar(100) NOT NULL,
  `aksi` varchar(255) NOT NULL,
  `waktu` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id_log`, `admin`, `aksi`, `waktu`) VALUES
(1, 'admin', 'Menambah kategori: Agama', '2026-01-11 14:46:17'),
(2, 'admin', 'Menghapus kategori ID 5 (aman)', '2026-01-11 14:58:21'),
(3, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:25:27'),
(4, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:26:40'),
(5, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:26:42'),
(6, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:27:17'),
(7, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:29:14'),
(8, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:31:30'),
(9, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:32:16'),
(10, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 15:34:28'),
(11, 'admin', 'Mengedit berita ID 3: Why do we use it?', '2026-01-11 15:34:55'),
(12, 'admin', 'Mengedit berita ID 5: Kidung jawa kawi', '2026-01-11 16:16:09'),
(13, 'admin', 'Menghapus berita ID 5: Kidung jawa kawi', '2026-01-11 16:24:22'),
(14, 'admin', 'Menghapus berita ID 3: Why do we use it?', '2026-01-11 16:24:53'),
(15, 'admin', 'Menambah berita: Pertanyaan', '2026-01-11 16:25:53'),
(16, 'admin', 'Tambah berita: Pertanyaan', '2026-01-11 16:29:32'),
(17, 'admin', 'Menghapus berita ID 7: Pertanyaan', '2026-01-11 16:29:37'),
(18, 'admin', 'Edit berita: Evaluasi batubar', '2026-01-11 22:25:36'),
(19, 'admin', 'Menghapus berita ID 4: Evaluasi batubar', '2026-01-11 22:28:55'),
(20, 'admin', 'Edit berita: Pertanyaan', '2026-01-11 22:30:28'),
(21, 'admin', 'Tambah berita: Pesugihan bayi bajang', '2026-01-11 23:17:18'),
(22, 'admin', 'Tambah berita: Sihir politik', '2026-01-11 23:21:14'),
(23, 'admin', 'Tambah berita: Australia mencatat sejarah', '2026-01-12 00:03:09'),
(24, 'admin', 'Tambah berita: Quotes bung hatta', '2026-01-12 00:38:15'),
(25, 'admin', 'Tambah berita: Coba lagi', '2026-01-12 00:41:22'),
(26, 'admin', 'Edit berita: Coba lagi', '2026-01-12 00:42:17'),
(27, 'admin', 'Tambah berita: Listrik', '2026-01-12 00:49:32'),
(28, 'admin', 'Hapus berita: Pesugihan bayi bajang', '2026-01-12 00:52:04'),
(29, 'admin', 'Hapus berita: Coba lagi', '2026-01-12 00:52:34'),
(30, 'editor', 'Edit user: cyber', '2026-01-12 02:27:52'),
(31, 'editor', 'Edit user: cyber', '2026-01-12 02:27:58'),
(32, 'admin', 'Edit berita ID 14: Sejarah komputer', '2026-01-12 08:48:40'),
(33, 'admin', 'Edit berita ID : Sejarah Lahirnya Pancasila: Pengertian, Tokoh, dan Rumusan', '2026-01-12 08:51:02'),
(34, 'admin', 'Menambah berita ID 16: Sejarah Lahirnya Pancasila: Pengertian, Tokoh, dan Rumusan', '2026-01-12 08:53:43'),
(35, 'admin', 'Hapus berita: Sejarah Lahirnya Pancasila: Pengertian, Tokoh, dan Rumusan', '2026-01-12 08:53:49'),
(36, 'admin', 'Edit berita ID 14: Sejarah komputer', '2026-01-12 08:57:20'),
(37, 'admin', 'Hapus berita: Listrik', '2026-01-12 08:57:54'),
(38, 'admin', 'Menambah kategori: Umum', '2026-01-12 08:58:25'),
(39, 'admin', 'Pindah berita: Quotes bung hatta ke kategori 6', '2026-01-12 08:58:39'),
(40, 'admin', 'Pindah berita: Sejarah Lahirnya Pancasila: Pengertian, Tokoh, dan Rumusan ke kategori 2', '2026-01-12 12:33:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) NOT NULL,
  `tagline` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `tagline`) VALUES
(1, 'Berita kitaaa', 'Berit akurat dan terpercaya oleh roy');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','editor') DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '58a646381fd43e5122c1a46bb3f5a557', 'admin'),
(2, 'editor', '$2y$12$n/hxH/luEGpC5BMBkJwwc.1hlPE5AC3mT3DCwPeWdSICiK5swsIS.', 'editor'),
(3, 'cyber', '$2y$12$VeoBXRnUaSMG8sOXwyBUM.T.Ll.LClzyFUn91/d3j.HGy61nmUlFa', 'admin');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
