-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Okt 2020 pada 10.47
-- Versi server: 10.1.36-MariaDB
-- Versi PHP: 5.6.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `adopcing`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `adopt_request`
--

CREATE TABLE `adopt_request` (
  `id_adopsi` int(55) NOT NULL,
  `id_kucing` int(55) NOT NULL,
  `id_user` int(55) NOT NULL,
  `tanggal` date NOT NULL,
  `status_request` varchar(55) NOT NULL,
  `peliharaan_dirumah` varchar(55) NOT NULL,
  `makanan` varchar(55) NOT NULL,
  `tempat_tinggal` varchar(55) NOT NULL,
  `alasan` text NOT NULL,
  `foto_rumah` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `adopt_request`
--

INSERT INTO `adopt_request` (`id_adopsi`, `id_kucing`, `id_user`, `tanggal`, `status_request`, `peliharaan_dirumah`, `makanan`, `tempat_tinggal`, `alasan`, `foto_rumah`) VALUES
(5, 1, 1, '2020-10-10', 'request', 'pernah dong', 'susu', 'garasi', 'biar tenang', 'foto/rumah/Desain-rumah-unik-geometris-dengan-bentuk-trapesium.jpg'),
(10, 4, 1, '2020-10-12', 'Complete', 'dulu pernah', 'wiscas', 'kamar', 'suka yang hitam', 'foto/rumah/Desain-rumah-unik-geometris-dengan-bentuk-trapesium.jpg'),
(12, 5, 1, '2020-10-12', 'request', 'sudah pernah', 'ikan asin', 'kamar', 'untuk teman ', 'foto/rumah/2020-10-12_09-20-03_roof.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `halaman`
--

CREATE TABLE `halaman` (
  `no` int(11) NOT NULL,
  `judul` varchar(55) NOT NULL,
  `isi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `halaman`
--

INSERT INTO `halaman` (`no`, `judul`, `isi`) VALUES
(1, 'Kontak', '<p>Kontak : +62 878-5188-9090</p><p><br></p><p>Hubungi kami apabila anda membutuhkan bantuan kami siap melayani dengan senang hati.</p>'),
(2, 'Tentang', '<p>ADOPCING&nbsp;</p><p><br></p><p>Adalah website yang menghubungkan antara pemilik kucing dengan pengadopsi anak kucing yang menginginkan anak kucing di sekitar daerah tempat ia tinggal, pengadopsi dapat langsung ke rumah pemilik kucing dan membawa kucing ke rumah miliknya,&nbsp; pemilik kucing akan menerima tawaran adopsi dan membuat janji melalui pesan sebelumnya.</p><p><br></p><p>Semoga website ini dapat membantu para pecinta kucing yang sudah memiliki terlalu banyak anak kucing di rumahnya dan ingin memberikan anak kucing tersebut kepada orang yang tepat untuk merawat anak kucing kesayanganya.</p>');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kucing`
--

CREATE TABLE `kucing` (
  `id_kucing` int(55) NOT NULL,
  `foto` text NOT NULL,
  `nama` varchar(55) NOT NULL,
  `tanggal_upload` date NOT NULL,
  `status` varchar(55) NOT NULL,
  `id_owner` int(55) NOT NULL,
  `jenis_kelamin` varchar(55) NOT NULL,
  `umur` varchar(55) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `kucing`
--

INSERT INTO `kucing` (`id_kucing`, `foto`, `nama`, `tanggal_upload`, `status`, `id_owner`, `jenis_kelamin`, `umur`, `keterangan`) VALUES
(1, 'foto/2020-10-11_16-41-49_1.jpg', 'linda', '2020-10-11', 'aktif', 2, 'betina', '1 Bulan', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(2, 'foto/2.jpg', 'dodo', '2020-10-11', 'aktif', 2, 'jantan', '1', 'Kucing ini sedikit pemalu makanan kesukaanya wishcas'),
(3, 'foto/3.jpg', 'titin', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(4, 'foto/4.jpg', 'nono', '2020-10-08', 'teradopsi', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(5, 'foto/5.jpg', 'nana', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(6, 'foto/6.jpg', 'kaka', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(7, 'foto/7.jpg', 'riri', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(8, 'foto/8.jpg', 'rere', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(9, 'foto/9.jpg', 'toto', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(10, 'foto/10.jpg', 'momo', '2020-10-12', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(11, 'foto/11.jpg', 'memeng', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(12, 'foto/12.jpg', 'koko', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(13, 'foto/13.jpg', 'kiki', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(14, 'foto/kc1.jpg', 'hula', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(15, 'foto/kc2.jpg', 'tom', '2020-10-08', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang'),
(16, 'foto/2020-10-12_07-43-02_kc3.jpg', 'lulu', '2020-10-12', 'aktif', 2, 'Jantan', '1', 'Kucing ini sedikit nakal dan suka bermain bola benang');

-- --------------------------------------------------------

--
-- Struktur dari tabel `message`
--

CREATE TABLE `message` (
  `id_pesan` int(55) NOT NULL,
  `id_adopsi` int(55) NOT NULL,
  `tanggal` datetime NOT NULL,
  `pesan` text NOT NULL,
  `id_adopter` int(55) NOT NULL,
  `id_owner` int(55) NOT NULL,
  `id_pengirim` int(55) NOT NULL,
  `status` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `message`
--

INSERT INTO `message` (`id_pesan`, `id_adopsi`, `tanggal`, `pesan`, `id_adopter`, `id_owner`, `id_pengirim`, `status`) VALUES
(1, 5, '2020-10-09 23:41:09', 'hai kucing ini boleh saya adopsi ?', 1, 2, 1, 'read'),
(2, 5, '2020-10-10 23:41:09', 'boleh saja gan', 1, 2, 2, 'read'),
(7, 5, '2020-10-11 23:42:09', 'kapan bisa jumpa ?', 1, 2, 2, 'read'),
(8, 5, '2020-10-11 23:43:09', 'jl beringin no 99 yah rumah saya', 1, 2, 2, 'read'),
(9, 5, '2020-10-11 23:44:09', 'ada no wa gan ', 1, 2, 1, 'read'),
(10, 5, '2020-10-11 23:45:09', 'biar enak share lokasinya', 1, 2, 1, 'read'),
(11, 5, '2020-10-11 23:46:09', 'ini wa saya 086578477663', 1, 2, 2, 'read'),
(12, 5, '2020-10-11 23:47:09', 'ok sudah di add yah ', 1, 2, 1, 'read'),
(13, 5, '2020-10-11 23:50:58', 'sudah saya share lokasi rumah bisa langsung datang ambil kucing nya ', 1, 2, 2, 'read'),
(14, 10, '2020-10-12 00:09:38', 'halo', 1, 2, 1, 'read'),
(16, 12, '2020-10-12 14:20:27', 'halo agan', 1, 2, 1, 'read'),
(17, 12, '2020-10-12 14:26:45', 'bisa jumpa kita ?', 1, 2, 1, 'read');

-- --------------------------------------------------------

--
-- Struktur dari tabel `report`
--

CREATE TABLE `report` (
  `id_laporan` int(55) NOT NULL,
  `keterangan` text NOT NULL,
  `id_pelapor` int(55) NOT NULL,
  `id_terlapor` int(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `report`
--

INSERT INTO `report` (`id_laporan`, `keterangan`, `id_pelapor`, `id_terlapor`) VALUES
(1, 'kucing ini milik tetangga saya', 1, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(5) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(55) NOT NULL,
  `nama_lengkap` varchar(55) NOT NULL,
  `status_akun` varchar(55) NOT NULL,
  `email` varchar(55) NOT NULL,
  `no_hp` text NOT NULL,
  `jenis_kelamin` varchar(55) NOT NULL,
  `alamat` varchar(55) NOT NULL,
  `kota` varchar(55) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `foto_profil` text NOT NULL,
  `level` varchar(55) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `status_akun`, `email`, `no_hp`, `jenis_kelamin`, `alamat`, `kota`, `tgl_lahir`, `foto_profil`, `level`) VALUES
(1, 'adopter@gmail.com', '73c2427e5dfc8d765b90f8d82ed2276d', 'andi', 'aktif', 'andi@gmail.com', '085829388772', 'laki-laki', 'jl beringin psr 7', 'medan', '1988-07-27', 'foto/profil/2020-10-10_20-59-34_teras-rumah-dengan-lampu-unik.jpg', 'adopter'),
(2, 'owner@gmail.com', '72122ce96bfec66e2396d2e25225d70a', 'Painem Suparto', 'aktif', '', '09345345322342', 'Laki Laki', 'Jl tuasan medan', 'medan', '2020-10-14', 'foto/profil/2020-10-12_08-08-12_Desain-rumah-unik-geometris-dengan-bentuk-trapesium.jpg', 'owner'),
(0, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', 'aktif', '', '085674899335', 'laki-laki', 'jl beringin sd', 'medan', '1988-10-15', 'foto/profil/2020-10-12_07-39-44_Koala.jpg', 'admin'),
(5, 'adha@gmail.com', '21232f297a57a5a743894a0e4a801fc3', 'adha', 'aktif', 'adha@gmail.com', '085763077113', '', 'jl beringin psr 7', 'medan', '0000-00-00', '', 'adopter'),
(6, 'heru@gmail.com', '21232f297a57a5a743894a0e4a801fc3', 'heru', 'aktif', 'heru@gmail.com', '085763077113', 'laki-laki', 'jl belawan medan', 'Medan', '1987-10-15', 'foto/profil/2020-10-11_08-13-02_user8-128x128.jpg', 'adopter');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `adopt_request`
--
ALTER TABLE `adopt_request`
  ADD PRIMARY KEY (`id_adopsi`);

--
-- Indeks untuk tabel `halaman`
--
ALTER TABLE `halaman`
  ADD PRIMARY KEY (`no`);

--
-- Indeks untuk tabel `kucing`
--
ALTER TABLE `kucing`
  ADD PRIMARY KEY (`id_kucing`);

--
-- Indeks untuk tabel `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indeks untuk tabel `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `adopt_request`
--
ALTER TABLE `adopt_request`
  MODIFY `id_adopsi` int(55) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `halaman`
--
ALTER TABLE `halaman`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kucing`
--
ALTER TABLE `kucing`
  MODIFY `id_kucing` int(55) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `message`
--
ALTER TABLE `message`
  MODIFY `id_pesan` int(55) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `report`
--
ALTER TABLE `report`
  MODIFY `id_laporan` int(55) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
