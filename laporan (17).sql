-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 13, 2025 at 11:15 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laporan`
--

-- --------------------------------------------------------

--
-- Table structure for table `bukti_pk`
--

CREATE TABLE `bukti_pk` (
  `id` int NOT NULL,
  `id_upload` int NOT NULL,
  `id_petugas` int NOT NULL,
  `id_pel` varchar(50) NOT NULL,
  `bukti_image` varchar(255) NOT NULL,
  `keterangan` text,
  `upload_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bukti_pk`
--

INSERT INTO `bukti_pk` (`id`, `id_upload`, `id_petugas`, `id_pel`, `bukti_image`, `keterangan`, `upload_time`) VALUES
(30, 4843, 32, '534827023371', '1739411508_IMG_2459.png', '', '2025-02-13 01:51:48');

-- --------------------------------------------------------

--
-- Table structure for table `rekap_upload_relasi`
--

CREATE TABLE `rekap_upload_relasi` (
  `id_rekap` int NOT NULL,
  `id_upload` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int NOT NULL,
  `nama` varchar(55) NOT NULL,
  `email` varchar(55) NOT NULL,
  `password` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_laporan`
--

CREATE TABLE `tbl_laporan` (
  `id` int NOT NULL,
  `pelaksana` varchar(55) NOT NULL,
  `tanggal` varchar(55) NOT NULL,
  `pekerjaan` varchar(55) NOT NULL,
  `upload_id` int DEFAULT NULL,
  `petugas_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_laporan`
--

INSERT INTO `tbl_laporan` (`id`, `pelaksana`, `tanggal`, `pekerjaan`, `upload_id`, `petugas_id`) VALUES
(2889, 'HALIMI', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4829, 26),
(2890, 'USID', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4830, 23),
(2891, 'ENGKAY', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4831, 2),
(2892, 'NURHASAN', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4832, 23),
(2893, 'KARDILA', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4833, 10),
(2894, 'VICTOR GUNAWAN SUTANTO', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4834, 1),
(2895, 'JASIM WIJAYA', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4835, 27),
(2896, 'KARTINI', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4836, 15),
(2897, 'SULKIPLI', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4837, 30),
(2898, 'WASRONI', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4838, 22),
(2899, 'ABDUL BAKAR', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4839, 23),
(2900, 'SHOLIHAT', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4840, 7),
(2901, 'MARFUAH', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4841, 23),
(2902, 'MUHAMAD ISA', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4842, 30),
(2903, 'DADAS RIYANTO', '2025-01-21', 'PB 1F (TANPA BELALAI)', 4843, 32),
(2904, 'SDN I SAMPALAN', '2025-01-21', 'RD 1F', 4844, 30),
(2905, 'RAWAN', '2025-01-21', 'MIGRASI 1F', 4845, NULL),
(2906, 'CARTO', '2025-01-21', 'MIGRASI 1F', 4846, NULL),
(2907, 'TAMAT', '2025-01-21', 'MIGRASI 1F', 4847, NULL),
(2908, 'HAMIDAH BT MARDA', '2025-01-21', 'MIGRASI 1F', 4848, NULL),
(2909, 'ADENG', '2025-01-21', 'MIGRASI 1F', 4849, NULL),
(2910, 'DAHLAN B DIMYATI', '2025-01-21', 'MIGRASI 1F', 4850, 26),
(2911, 'NARSIH', '2025-01-21', 'MIGRASI 1F', 4851, NULL),
(2912, 'SARMAN', '2025-01-21', 'GESMET 1F', 4852, NULL),
(2913, 'TATANG B H ABD ROJAK', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4853, 5),
(2914, 'IWAN SUSANTA', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4854, NULL),
(2915, 'MISTAR', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4855, 23),
(2916, 'NOING', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4856, 22),
(2917, 'DODI HERMAWAN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4857, 11),
(2918, 'MAIN ANONG', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4858, 4),
(2919, 'JAPAR', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4859, 26),
(2920, 'MAR&#39;I', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4860, 6),
(2921, 'JB 17 SATIM', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4861, 28),
(2922, 'RUSMAN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4862, 26),
(2923, 'SANAN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4863, 5),
(2924, 'OYIB B MARIAH', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4864, 5),
(2925, 'DARSONO', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4865, 6),
(2926, 'H MAKSUDI', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4866, 5),
(2927, 'OTIH', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4867, 4),
(2928, 'AMA', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 4868, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_petugas`
--

CREATE TABLE `tbl_petugas` (
  `id` int NOT NULL,
  `nama` varchar(55) NOT NULL,
  `alamat` varchar(100) DEFAULT NULL,
  `kontak` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_petugas`
--

INSERT INTO `tbl_petugas` (`id`, `nama`, `alamat`, `kontak`) VALUES
(1, 'ABIDIN', NULL, NULL),
(2, 'AGUS CAHYADI', NULL, NULL),
(3, 'AGUS J', NULL, NULL),
(4, 'ASEP NURJAMAN(OCE)', NULL, NULL),
(5, 'BAMBANG YANTO/ROHMAN', NULL, NULL),
(6, 'DEDEN', NULL, NULL),
(7, 'ENJAM', NULL, NULL),
(8, 'HAMBALI', NULL, NULL),
(9, 'HERI SUPENA', NULL, NULL),
(10, 'IDRUS MUHIDIN', NULL, NULL),
(11, 'JAENUDIN', NULL, NULL),
(12, 'JUMHARI', NULL, NULL),
(13, 'KOSAD', NULL, NULL),
(14, 'MAMAN/SULAEMAN(DOCUN)/ONI SAHRONI', NULL, NULL),
(15, 'MUHAMAD RIJAL', NULL, NULL),
(16, 'NAKO', NULL, NULL),
(17, 'NANA SUPENA', NULL, NULL),
(18, 'NARKIN', NULL, NULL),
(19, 'RASDI', NULL, NULL),
(20, 'RASJA/PAHROJI', NULL, NULL),
(21, 'ROSIDI', NULL, NULL),
(22, 'RUSDI', NULL, NULL),
(23, 'SAEPUDIN', NULL, NULL),
(24, 'SANOM/SURYA', NULL, NULL),
(25, 'SENDI SARAGIH', NULL, NULL),
(26, 'SETIA SAPUTRA', NULL, NULL),
(27, 'SUMARNA', NULL, NULL),
(28, 'SURI (ACONG)', NULL, NULL),
(29, 'TATANG ARIFAL', NULL, NULL),
(30, 'TAUFIK/WARNYA(OKCAI)', NULL, NULL),
(31, 'WAHYU/TABRONI', NULL, NULL),
(32, 'YANDI', NULL, NULL),
(33, 'ZAENUL FURQON', NULL, NULL),
(34, 'admin', 'karawang', '081239484'),
(36, 'sanuri', 'karawang wetan', '09876543');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rekap`
--

CREATE TABLE `tbl_rekap` (
  `id` int NOT NULL,
  `nama_petugas` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `pembawaan_pk_pagi` int DEFAULT '0',
  `pembawaan_pk_sore` int DEFAULT '0',
  `realisasi_pk_pagi` int NOT NULL DEFAULT '0',
  `realisasi_pk_sore` int NOT NULL DEFAULT '0',
  `sisa_pk_pagi` int DEFAULT '0',
  `sisa_pk_sore` int DEFAULT '0',
  `keterangan` varchar(255) DEFAULT NULL,
  `status` varchar(55) NOT NULL,
  `status_pembawaan` varchar(50) DEFAULT 'belum selesai',
  `status_realisasi` varchar(50) DEFAULT 'belum selesai',
  `status_sisa` varchar(50) DEFAULT 'belum selesai',
  `id_upload` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_rekap`
--

INSERT INTO `tbl_rekap` (`id`, `nama_petugas`, `tanggal`, `pembawaan_pk_pagi`, `pembawaan_pk_sore`, `realisasi_pk_pagi`, `realisasi_pk_sore`, `sisa_pk_pagi`, `sisa_pk_sore`, `keterangan`, `status`, `status_pembawaan`, `status_realisasi`, `status_sisa`, `id_upload`) VALUES
(2042, 'SETIA SAPUTRA', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4829),
(2043, 'SAEPUDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4830),
(2044, 'AGUS CAHYADI', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4831),
(2045, 'SAEPUDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4832),
(2046, 'IDRUS MUHIDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4833),
(2047, 'ABIDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4834),
(2048, 'SUMARNA', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4835),
(2049, 'MUHAMAD RIJAL', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4836),
(2050, 'TAUFIK/WARNYA(OKCAI)', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4837),
(2051, 'RUSDI', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4838),
(2052, 'SAEPUDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4839),
(2053, 'ENJAM', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4840),
(2054, 'SAEPUDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4841),
(2055, 'TAUFIK/WARNYA(OKCAI)', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4842),
(2056, 'YANDI', '2025-01-21', 0, 1, 0, 1, 0, 0, NULL, 'realisasi', 'selesai', 'selesai', 'belum selesai', 4843),
(2057, 'TAUFIK/WARNYA(OKCAI)', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4844),
(2058, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4845),
(2059, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4846),
(2060, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4847),
(2061, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4848),
(2062, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4849),
(2063, 'SETIA SAPUTRA', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4850),
(2064, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4851),
(2065, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4852),
(2066, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4853),
(2067, 'Belum Ditugaskan', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4854),
(2068, 'SAEPUDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4855),
(2069, 'RUSDI', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4856),
(2070, 'JAENUDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4857),
(2071, 'ASEP NURJAMAN(OCE)', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4858),
(2072, 'SETIA SAPUTRA', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4859),
(2073, 'DEDEN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4860),
(2074, 'SURI (ACONG)', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4861),
(2075, 'SETIA SAPUTRA', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4862),
(2076, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4863),
(2077, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4864),
(2078, 'DEDEN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4865),
(2079, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4866),
(2080, 'ASEP NURJAMAN(OCE)', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4867),
(2081, 'ABIDIN', '2025-01-21', 0, 1, 0, 0, 0, 0, NULL, 'pembawaan', 'belum selesai', 'belum selesai', 'belum selesai', 4868);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_upload`
--

CREATE TABLE `tbl_upload` (
  `id` int NOT NULL,
  `pelaksana` varchar(55) NOT NULL,
  `pk_diterima` varchar(55) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pekerjaan` varchar(55) NOT NULL,
  `nama` varchar(55) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `idpel` varchar(125) NOT NULL,
  `alamat` varchar(125) NOT NULL,
  `status` enum('pembawaan','realisasi','sisa_pk') NOT NULL DEFAULT 'pembawaan',
  `petugas_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_upload`
--

INSERT INTO `tbl_upload` (`id`, `pelaksana`, `pk_diterima`, `pekerjaan`, `nama`, `idpel`, `alamat`, `status`, `petugas_id`) VALUES
(4829, 'SETIA SAPUTRA', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'HALIMI', '534827023475', 'JL CILOGO RT 28/09 - CILOGO RT 28/09 CIPTAM, CIPTAMARGA, JAYAKERTA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 26),
(4830, 'SAEPUDIN', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'USID', '534827023355', 'JL W6XC+6G8 - DN TANJUNGKERTA RT.010/003, MEDANKARYA, TIRTAJAYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 23),
(4831, 'AGUS CAHYADI', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'ENGKAY', '534827023442', 'DN BUBULAK RT.14/05 - MEDANGASEM, MEDANGASEM, JAYAKERTA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 2),
(4832, 'SAEPUDIN', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'NURHASAN', '534827023322', 'JL W7P3+2MH - DN JAMANTRI I RT.007/003,, SABAJAYA, TIRTAJAYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 23),
(4833, 'IDRUS MUHIDIN', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'KARDILA', '534827023400', 'DN SUKAJAYA RT 03/03, PUSAKAJAYA UTARA, CILEBAR, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 10),
(4834, 'ABIDIN', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'VICTOR GUNAWAN SUTANTO', '534827023426', 'DS DUSUN CIKANGKUNG BARAT I RT/RW 001/001 -, RENGASDENGKLOK UTARA, RENGASDENGKLOK, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 1),
(4835, 'SUMARNA', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'JASIM WIJAYA', '534827023397', 'JL R8J6+Q95 - DUKUH I RT 6 RW 2, KUTAKARYA, KUTAWALUYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 27),
(4836, 'MUHAMAD RIJAL', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'KARTINI', '534827023389', 'DN PENGKIJAYA RT.010/005 - DN PENGKIJAYA RT, KENDALJAYA, PEDES, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 15),
(4837, 'TAUFIK/WARNYA(OKCAI)', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'SULKIPLI', '534827023434', 'DS DUSUN KRAJAN DUA - RT 012 RW 006, SUKAMERTA, RAWAMERTA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 30),
(4838, 'RUSDI', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'WASRONI', '534827023363', 'DS DUSUN SUMURJAYA - RT 013 RW 004, SEGARAN, BATUJAYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 22),
(4839, 'SAEPUDIN', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'ABDUL BAKAR', '534827023330', 'JL X56Q+79F - DN MEDANJAYA RT.010/005, BATURADEN, BATUJAYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 23),
(4840, 'ENJAM', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'SHOLIHAT', '534827023418', 'DN KARAJAN B RT.07/03 - KERTASARI, KERTASARI, RENGASDENGKLOK, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 7),
(4841, 'SAEPUDIN', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'MARFUAH', '534827023348', 'JL X52M+3P2 - DN MEKARKEMBANG RT.008/004,, BATURADEN, BATUJAYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 23),
(4842, 'TAUFIK/WARNYA(OKCAI)', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'MUHAMAD ISA', '534827023467', 'JL Q925+92R - DUSUN SUKAMANAH RT006 RW003, KUTAWARGI, RAWAMERTA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 30),
(4843, 'YANDI', '2025-01-21', 'PB 1F (TANPA BELALAI)', 'DADAS RIYANTO', '534827023371', 'DN WARUDOYONG RT 47/11 - JLN RAYA RENGASDEN, RENGASDENGKLOK SELATAN, RENGASDENGKLOK, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 32),
(4844, 'TAUFIK/WARNYA(OKCAI)', '2025-01-21', 'RD 1F', 'SDN I SAMPALAN', '534821449862', 'DN SAMPALAN No. 0 RT 000 RW 00, SAMPALAN, KUTAWALUYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 30),
(4845, 'Belum Ditugaskan', '2025-01-21', 'MIGRASI 1F', 'RAWAN', '534821346469', 'DN PASIR AWI , PASIRAWI, RAWAMERTA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', NULL),
(4846, 'Belum Ditugaskan', '2025-01-21', 'MIGRASI 1F', 'CARTO', '534821788686', 'DN SUNGAI ULA , JAYAMULYA, CIBUAYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', NULL),
(4847, 'Belum Ditugaskan', '2025-01-21', 'MIGRASI 1F', 'TAMAT', '534821694621', 'DN SUMBER JATI , PUSAKAJAYA SELATAN, CILEBAR, KAB. KARAWANG, JAWA BARAT', 'pembawaan', NULL),
(4848, 'Belum Ditugaskan', '2025-01-21', 'MIGRASI 1F', 'HAMIDAH BT MARDA', '534825646971', 'DN CEMARA II , CIBUAYA, CIBUAYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', NULL),
(4849, 'Belum Ditugaskan', '2025-01-21', 'MIGRASI 1F', 'ADENG', '534821339107', 'DN GABEL , KUTAWARGI, RAWAMERTA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', NULL),
(4850, 'SETIA SAPUTRA', '2025-01-21', 'MIGRASI 1F', 'DAHLAN B DIMYATI', '534825608635', 'DN KRAJAN , KEMIRI, JAYAKERTA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', 26),
(4851, 'Belum Ditugaskan', '2025-01-21', 'MIGRASI 1F', 'NARSIH', '534826579906', 'DN WALUYA NO. RT.5 RW.2 - KTJ, WALUYA, KUTAWALUYA, KAB. KARAWANG, JAWA BARAT', 'pembawaan', NULL),
(4852, 'Belum Ditugaskan', '2025-01-21', 'GESMET 1F', 'SARMAN', '534821630970', 'DN DUKUH', 'pembawaan', NULL),
(4853, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'TATANG B H ABD ROJAK', '534825962057', 'DN SARENGSENG III', 'pembawaan', 5),
(4854, 'Belum Ditugaskan', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'IWAN SUSANTA', '534826326032', 'DN KOJENGKANG', 'pembawaan', NULL),
(4855, 'SAEPUDIN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'MISTAR', '534826594554', 'DN KRAJAN', 'pembawaan', 23),
(4856, 'RUSDI', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'NOING', '534826152091', 'DN MARAKAN', 'pembawaan', 22),
(4857, 'JAENUDIN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'DODI HERMAWAN', '534826222466', 'DN JATI', 'pembawaan', 11),
(4858, 'ASEP NURJAMAN(OCE)', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'MAIN ANONG', '534826299170', 'DS KRAJAN', 'pembawaan', 4),
(4859, 'SETIA SAPUTRA', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'JAPAR', '534826176687', 'DN KRAJAN', 'pembawaan', 26),
(4860, 'DEDEN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'MAR&#39;I', '534825717671', 'DN KOBAK KARIM', 'pembawaan', 6),
(4861, 'SURI (ACONG)', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'JB 17 SATIM', '534826510631', 'DN MULYASARI', 'pembawaan', 28),
(4862, 'SETIA SAPUTRA', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'RUSMAN', '534825822970', 'DN CIKERUH', 'pembawaan', 26),
(4863, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'SANAN', '534826614820', 'DN KEPUH', 'pembawaan', 5),
(4864, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'OYIB B MARIAH', '534821967442', 'DN SARENGSENG III', 'pembawaan', 5),
(4865, 'DEDEN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'DARSONO', '534821765259', 'DN KALANGSURYA', 'pembawaan', 6),
(4866, 'BAMBANG YANTO/ROHMAN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'H MAKSUDI', '534821519041', 'DN LANGSEB', 'pembawaan', 5),
(4867, 'ASEP NURJAMAN(OCE)', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'OTIH', '534826316870', 'DN DSN GUHAMULYA', 'pembawaan', 4),
(4868, 'ABIDIN', '2025-01-21', 'GANTI KWH LPB BON DG 1F', 'AMA', '534826507662', 'DN CIKELOR', 'pembawaan', 1);

--
-- Triggers `tbl_upload`
--
DELIMITER $$
CREATE TRIGGER `sync_status_to_rekap` AFTER INSERT ON `tbl_upload` FOR EACH ROW BEGIN
    -- Perbarui status di tbl_rekap yang cocok dengan data yang diupload
    UPDATE tbl_rekap
    SET status = NEW.status
    WHERE nama_petugas = NEW.nama 
      AND tanggal = CURDATE(); -- Anda dapat mengubah kondisi ini sesuai kebutuhan Anda
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `sync_status_to_rekap_update` AFTER UPDATE ON `tbl_upload` FOR EACH ROW BEGIN
    -- Perbarui status di tbl_rekap yang cocok dengan data yang diupload
    UPDATE tbl_rekap
    SET status = NEW.status
    WHERE nama_petugas = NEW.nama 
      AND tanggal = CURDATE(); -- Anda dapat mengubah kondisi ini sesuai kebutuhan Anda
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int NOT NULL,
  `username` varchar(55) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(55) NOT NULL,
  `password` varchar(64) NOT NULL,
  `petugas_id` int DEFAULT NULL,
  `role` varchar(55) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `username`, `email`, `password`, `petugas_id`, `role`) VALUES
(1, 'ABIDIN', 'ABIDIN@example.com', '$2y$10$H/2WChU7n2dmke55BlU51eYqxuEbVC1XjB8rBNPRN8ye/KCJYZ48K', 1, 'user'),
(2, 'AGUS CAHYADI', 'AGUS CAHYADI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 2, 'user'),
(3, 'AGUS J', 'AGUS J@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 3, 'user'),
(4, 'ASEP NURJAMAN(OCE)', 'ASEP NURJAMAN(OCE)@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 4, 'user'),
(5, 'BAMBANG YANTO/ROHMAN', 'BAMBANG YANTO/ROHMAN@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 5, 'user'),
(6, 'DEDEN', 'DEDEN@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 6, 'user'),
(7, 'ENJAM', 'ENJAM@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 7, 'user'),
(8, 'HAMBALI', 'HAMBALI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 8, 'user'),
(9, 'HERI SUPENA', 'HERI SUPENA@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 9, 'user'),
(10, 'IDRUS MUHIDIN', 'IDRUS MUHIDIN@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 10, 'user'),
(11, 'JAENUDIN', 'JAENUDIN@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 11, 'user'),
(12, 'JUMHARI', 'JUMHARI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 12, 'user'),
(13, 'KOSAD', 'KOSAD@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 13, 'user'),
(14, 'MAMAN/SULAEMAN(DOCUN)/ONI SAHRONI', 'MAMAN/SULAEMAN(DOCUN)/ONI SAHRONI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 14, 'user'),
(15, 'MUHAMAD RIJAL', 'MUHAMAD RIJAL@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 15, 'user'),
(16, 'NAKO', 'NAKO@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 16, 'user'),
(17, 'NANA SUPENA', 'NANA SUPENA@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 17, 'user'),
(18, 'NARKIN', 'NARKIN@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 18, 'user'),
(19, 'RASDI', 'RASDI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 19, 'user'),
(20, 'RASJA/PAHROJI', 'RASJA/PAHROJI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 20, 'user'),
(21, 'ROSIDI', 'ROSIDI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 21, 'user'),
(22, 'RUSDI', 'RUSDI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 22, 'user'),
(23, 'SAEPUDIN', 'SAEPUDIN@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 23, 'user'),
(24, 'SANOM/SURYA', 'SANOM/SURYA@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 24, 'user'),
(25, 'SENDI SARAGIH', 'SENDI SARAGIH@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 25, 'user'),
(26, 'SETIA SAPUTRA', 'SETIA SAPUTRA@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 26, 'user'),
(27, 'SUMARNA', 'SUMARNA@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 27, 'user'),
(28, 'SURI (ACONG)', 'SURI (ACONG)@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 28, 'user'),
(29, 'TATANG ARIFAL', 'TATANG ARIFAL@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 29, 'user'),
(30, 'TAUFIK/WARNYA(OKCAI)', 'TAUFIK/WARNYA(OKCAI)@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 30, 'user'),
(31, 'WAHYU/TABRONI', 'WAHYU/TABRONI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 31, 'user'),
(32, 'YANDI', 'YANDI@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 32, 'user'),
(33, 'ZAENUL FURQON', 'ZAENUL FURQON@example.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', 33, 'user'),
(34, 'aldi', 'aldiasli690@gmail.com', '$2y$10$.XkxRjVbJIPsmNGBu.9keusTgRHPwNCcOBiN198cvlM3rdq7MLDge', NULL, 'user'),
(35, 'admin', 'admin@gmail.com', '$2y$10$uhal32hRcM/u3CMHplo/uuggSaumboqG6yert.pkb3gnm21EckgAG', 34, 'admin'),
(37, 'sanuri', 'sanuri@gmail.com', '$2y$10$SfVB1pezdvTIzikuVlRkQey/.MOqvUH6CkbW4o0eQ/xw7aUEO0c0y', 36, 'petugas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bukti_pk`
--
ALTER TABLE `bukti_pk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bukti_upload` (`id_upload`),
  ADD KEY `fk_bukti_petugas` (`id_petugas`);

--
-- Indexes for table `rekap_upload_relasi`
--
ALTER TABLE `rekap_upload_relasi`
  ADD PRIMARY KEY (`id_rekap`,`id_upload`),
  ADD KEY `id_upload` (`id_upload`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_laporan`
--
ALTER TABLE `tbl_laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_upload` (`upload_id`),
  ADD KEY `fk_petugas_laporan` (`petugas_id`);

--
-- Indexes for table `tbl_petugas`
--
ALTER TABLE `tbl_petugas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_rekap`
--
ALTER TABLE `tbl_rekap`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_upload` (`id_upload`);

--
-- Indexes for table `tbl_upload`
--
ALTER TABLE `tbl_upload`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_petugas_upload` (`petugas_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_petugas_user` (`petugas_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bukti_pk`
--
ALTER TABLE `bukti_pk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_laporan`
--
ALTER TABLE `tbl_laporan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2929;

--
-- AUTO_INCREMENT for table `tbl_petugas`
--
ALTER TABLE `tbl_petugas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tbl_rekap`
--
ALTER TABLE `tbl_rekap`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2082;

--
-- AUTO_INCREMENT for table `tbl_upload`
--
ALTER TABLE `tbl_upload`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4869;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bukti_pk`
--
ALTER TABLE `bukti_pk`
  ADD CONSTRAINT `fk_bukti_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `tbl_petugas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bukti_upload` FOREIGN KEY (`id_upload`) REFERENCES `tbl_upload` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rekap_upload_relasi`
--
ALTER TABLE `rekap_upload_relasi`
  ADD CONSTRAINT `rekap_upload_relasi_ibfk_1` FOREIGN KEY (`id_rekap`) REFERENCES `tbl_rekap` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekap_upload_relasi_ibfk_2` FOREIGN KEY (`id_upload`) REFERENCES `bukti_pk` (`id_upload`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_laporan`
--
ALTER TABLE `tbl_laporan`
  ADD CONSTRAINT `fk_petugas_laporan` FOREIGN KEY (`petugas_id`) REFERENCES `tbl_petugas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_upload` FOREIGN KEY (`upload_id`) REFERENCES `tbl_upload` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_rekap`
--
ALTER TABLE `tbl_rekap`
  ADD CONSTRAINT `tbl_rekap_ibfk_1` FOREIGN KEY (`id_upload`) REFERENCES `tbl_upload` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_upload`
--
ALTER TABLE `tbl_upload`
  ADD CONSTRAINT `fk_petugas_upload` FOREIGN KEY (`petugas_id`) REFERENCES `tbl_petugas` (`id`);

--
-- Constraints for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD CONSTRAINT `fk_petugas_user` FOREIGN KEY (`petugas_id`) REFERENCES `tbl_petugas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
