-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 27-08-2026 a las 19:55:09
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.4.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `segatec2_tienda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Equipos de Cómputo'),
(2, 'Impresión'),
(3, 'Climatización'),
(4, 'Telefonía y Tablets'),
(5, 'Videovigilancia'),
(8, 'Periféricos'),
(9, 'Componentes y refacciones');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `descripcion_larga` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `categoria_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `descripcion_larga`, `imagen`, `categoria_id`) VALUES
(115, 'Lenovo Thinkpad L 14 - (SEMINUEVO)', 9150.00, 'Lenovo ThinkPad L14,\r\nI7 11va,\r\nRam Ddr4 16 gb,\r\nM2 de 512 gb SSD,\r\nPantalla 14 pulgadas,\r\nWindows 11 pro,\r\nCargador,\r\nGarantÃ­a,\r\nCÃ¡mara web,\r\nSGA02628', 'img/productos/115/1 THINKPAD L14.png', 1),
(116, 'Lap top TinkpPad T14 -  (SEMINUEVO)', 8970.00, 'Procesador Core i7 10th\r\nDdr4 16 gb \r\nM2 512 gb SSD\r\n14â€ cÃ¡mara web \r\nPila ðŸ”‹ ', 'img/productos/116/T14 1.png', 1),
(127, 'Multifuncional Tinta Continua Brother DCPT730DW (NUEVA)', 6224.89, 'Multifuncional Sistema de tinta continÃºo BROTHER INK TANK DCPT730DW. Impresora, Copiadora, EscÃ¡ner, cama plana a color tamaÃ±o Carta y ADF. Impresora dÃºplex (solo tamaÃ±o carta). Impresora: Velocidad (Modo ECO) 27 ppm negro / 23 ppm color y (Modo ISO) 16 ppm negro / 15 ppm color.\r\nClave:Sga00925\r\nSga00925', 'img/productos/127/1  DCPT730DW.png', 2),
(128, 'Multifuncional Laser MonocromÃ¡tico Brother DCPL2540DW, 30 ppm (NUEVA)', 5235.31, 'Multifuncional lÃ¡ser monocromÃ¡tica dÃºplex BROTHER DCPL2540DW. Impresora, Copiadora y EscÃ¡ner. Impresora dÃºplex (carta/A4, folio). Velocidad de impresiÃ³n hasta 30 ppm. ResoluciÃ³n de impresiÃ³n: hasta 2.400 x 600 dpi. Memoria estÃ¡ndar 32MB. Procesador 200 MHz.\r\nClave:Sga01025', 'img/productos/128/1 DCPL2540DW.png', 2),
(129, 'Impresora Multifuncional EPSON L3210 , 600 x 1200 DPI, InyecciÃ³n de tinta (NUEVO)', 5038.84, 'mpresora Multifuncional Epson L3210 (C11CJ68301) TecnologÃ­a de impresiÃ³n, InyecciÃ³n de tinta Heat-FreeTM Micro Piezo de 4 colores (CMYK). Velocidad de impresiÃ³n mÃ¡xima: Negro 33 ppm y color 15 ppm (borrador, A4/carta), Velocidad de impresiÃ³n ISO: Negro 10 ppm y color 5 ppm\r\nClave:Sga01125', 'img/productos/129/1 L3210.png', 2),
(130, 'KIT de Videovigilancia de 4 cÃ¡maras de 2 MP Policarbonato (NUEVO)', 2608.85, 'Kit de video vigilancia Marca PROVISION, (PAK4LIGHTCC2MP-28), 2 MP 1 dvr AHD de 4 canales + 4 cÃ¡maras bala de plastico con lente de 2.8 (2MPX) Ext/Interior, cubre hasta 15 metros en vision nocturno, 4 cables siames de 20 metros, soporta 1 disco duro SATA de hasta 6TB (no incluido), 1 fuente de poder de 12v/3A,1 divisor de voltaje, P2P AplicaciÃ³n para MOVILES, notificaciÃ³n vÃ­a mail, 2 aÃ±os de garantÃ­a\r\nClave: Sga01225', 'img/productos/130/CCTV PROVISION-ISR-PAK4LIGHTCC2MP 1.jpg', 5),
(131, 'Celular LENOVO ThinkPhone, 6.6 Pulgadas, SnapdragonÂ® 8+ (1Âª gen) (NUEVO)', 9166.23, 'Smartphone Lenovo ThinkPhone PAWN0011MX, Pantalla 6.6\", 256GB, RAM 8GB, Android 13. Qualcomm Snapdragon, 50 MP, USB Tipo C, Wi-Fi 6 (802.11ax) Color Negro\r\n\r\nCLAVE:SGA01525', 'img/productos/131/1 CELULAR LENOVO THINKPHONE.jpg', 4),
(132, 'NB DELL 15 DC15250_I5RPLU16512PWHS_1W 0F6GX  (NUEVO)', 17005.30, 'DELL DC15250 IntelÂ® Coreâ„¢ i5 i5-1334U Computadora portÃ¡til 39.6 cm (15.6\") Full HD 16 GB DDR4-SDRAM 512 GB SSD Wi-Fi 6 (802.11ax) Windows 11 Home EspaÃ±ol Plata\r\n\r\nCLAVE: SGA01725', 'img/productos/132/1 DELL 15 DC15250.png', 1),
(133, 'Laptop LENOVO V15 G4, AMD Ryzen 5 7430U  (NUEVO)', 15653.46, 'Lenovo V15 G4, AMD Ryzen 5 7430U, Pantalla 15.6\" FHD (1920x1080) TN 250nits Anti-glare, Memoria 8GB Soldered DDR4-3200 + 8GB SODIMM DDR4-3200, Almacenamiento 512GB SSD M.2 2242 PCIeÂ® 4.0x4 NVMeÂ®, Integrated AMD Radeon Graphics, Sistema operativo Windows 11 Pro, Spanish, GarantÃ­a 3 aÃ±os con fabricante.\r\n\r\nClave:SGA03927', 'img/productos/133/1 Laptop LENOVO V15 G4.png', 1),
(134, 'Laptop Lenovo ThinkBook 14 G7 ARP   (NUEVO)', 26252.15, 'ThinkBook 14 G7 ARP, 21MV006PLM, Pantalla 14\" WUXGA (1920x1200) IPS 300nits Anti-glare, Procesador AMD Ryzen 7 7735HS (8C / 16T, 3.2 / 4.75GHz, 4MB L2 / 16MB L3), Memoria 2x 16GB SODIMM DDR5-4800, Disco Duro  1TB SSD M.2 2242 PCIe 4.0x4 NVMe,  Integrated AMD Radeon 680M Graphics, Sistema Operativo Windows 11 Pro 64, GarantÃ­a 1 aÃ±o  de garantÃ­a con fabricante.\r\n\r\nCLAVE: SGA04028', 'img/productos/134/1 Laptop Lenovo ThinkBook 14 G7 ARP.png', 1),
(135, 'Tablet LENOVO  Tab One (NUEVO)', 4461.06, 'Tablet LENOVO  Tab One, ram 4 GB, MediaTek Helio G85, 8.7 pulgadas, Android 14, almacenamiento 128 GB, incluye Funda, 1x USB-CÂ® (Hi-Speed USB / USB 2.0), with charging, digital audio, 1x Headphone / microphone combo jack (3.5mm), 1x Card slot, Camera Front 2.0MP / Rear 8.0MP\r\n\r\nClave: SGA02225', 'img/productos/135/1 TAB ONE 8.7.jpg', 4),
(136, 'All in One LENOVO IdeaCentre 27IRH9 , 27 pulgadas TOUCH (NUEVO)', 22817.89, 'IdeaCentre AIO 27IRH9, F0HM00PRLD, Intel Core i7-13620H, 10C (6P + 4E) / 16T, P-core up to 4.9GHz, E-core up to 3.6GHz, 24MB Intel Smart Cache, RAM 1x 8GB SODIMM DDR5-5200, almacenamiento 512GB SSD M.2 2280 PCIe 4.0x4 NVMe, pantalla 27\" FHD (1920x1080) IPS 300nits Anti-glare, 99% sRGB, 3-side borderless, hardware low blue light, Touch, Sistema operativo Windows 11 Home, garantÃ­a 1 aÃ±o con fabricante, incluye teclado y mouse.\r\n\r\nClave: SGA04129', 'img/productos/136/1 All in One LENOVO IdeaCentre 27IRH9.png', 1),
(137, 'PC AIO DELL 24  EC24250_i5RPLU16512WHsT_1W Y8PPM (NUEVO)', 26858.33, 'Procesador IntelÂ® Coreâ„¢ i5-1334U (12 MB cache, 10 cores, 12 threads, up to 4.60 GHz).  Memoria de 16 GB: 2 x 8 GB, DDR5, 5200 MT/s. Disco duro 512GB 2230 QLC M.2 SSD (CL25). IntelÂ® Wi-Fi 6E AX211, 2x2, 802.11ax, BluetoothÂ® wireless card.  Monitor 23.8-inch FHD (1920 x 1080) Anti-Glare Narrow Border AIT Infinity Touch Display, IntelÂ® IrisÂ® Xe Graphics.  Windows 11 Home, Single Language, GarantÃ­a: 1 Year Carry-In Service SNS-L. Color Silver. \r\nIncluye mouse y teclado inalambricos, color Blanco.\r\n\r\nClave: SGA04230', 'img/productos/137/1 PC DELL 24  EC24250.png', 9),
(138, 'MINISPLIT INVERT VO182H1 1.5T, F/C, 220V (Nuevo)', 11380.38, 'Control de energÃ­a Voltaje de entrada AC 230 V Frecuencia de entrada AC 60 Hz, Ancho de la unidad exterior 81 cm Profundidad de la unidad exterior 28 cm Altura de la unidad exterior 59,5 cm Peso de unidad para exteriores 30 kg, Sistema split, Enfriamiento, Deshumedecer, Calentar, Ãndice de eficiencia estacional (refrigeraciÃ³n) (SEER) 16 Capacidad de refrigeraciÃ³n en vatios (nominal) 5280 W Capacidad de calefacciÃ³n en watts (nominal) (Temporada de calefacciÃ³n mÃ¡s cÃ¡lida) 5280 W Capacidad de refrigeraciÃ³n (nominal) 18000 BTU/h.\r\n\r\nClave:SGA04331', 'img/productos/138/1 INVERTER 220V FRIO CALOR 1.5 TON.png', 3),
(139, 'MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Frio/calor (Nuevo)', 14269.86, 'MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Frio/calor. Display LED Panel Frontal. Control Remoto. Panel removible y lavable. Filtro de alta densidad. Temporizador de encendido/apagado. 3 Velocidades de ventilaciÃ³n. FunciÃ³n â€œSleepâ€. Auto reinicio al regresar la corriente. DeshumidificaciÃ³n. Golden Fin. Capacidad de enfriamiento 24K  (BTU/h). AlimentaciÃ³n en enfriamiento 2,550 (W). Corriente de enfriamiento 11.1 (A).Corriente de calefacciÃ³n 11.2 (A).  RemociÃ³n de humedad 2.0 (L/h). CirculaciÃ³n de aire (Max.) 1,100 (m3/h). SEER 11.3. Voltaje, Frecuencia 230 V~,60 Hz. Tipo de refrigerante  R410A. Cobre/Aluminio. GarantÃ­a de 8 aÃ±os en compresor y 2 aÃ±os en partes a partir de la fecha de compra (acorde a polÃ­tica de GarantÃ­a).\r\n\r\nClave:SGA04432', 'img/productos/139/1 MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Friocalor.png', 3),
(140, 'MINISPLIT INV HISENSE ART122KAW 1T 230VF (Nuevo)', 7084.06, 'MINISPLIT HISENSE 1 Tonelada\" ART122KAW 230V inverter frio, Display LED Panel Frontal. (control remoto,auto clean).Temporizador de encendido/apagado. 3 velocicades de ventilaciÃ³n.FunciÃ³n \"Sleep\" (4 modos).Auto reinicio al regresar la corriente.DeshumidificaciÃ³n golden fin.Capacidad de enfriamento: 12K (BTU/h). Alimentacion  en enfriamiento: 1410 (w). Corriente de enfriamiento: 5.76 (A). RemociÃ³n de humedad: 1.2(L/h) .  CirculaciÃ³n de aire (max) 520 (m3/h) SEER 17.9 Voltaje,Frecuencia: 230v~60HZ. Tipo de refrigerante: R32. Cobre/Aluminio.GarantÃ­a de 8 aÃ±os en compresor y  2 aÃ±os en partes  a partir de la fecha de compra. (acorde a polÃ­tica de GarantÃ­a)\r\n\r\nClave: SGA04533', 'img/productos/140/1 MINISPLIT INV HISENSE ART122KAW 1T 230VF.png', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_imagenes`
--

CREATE TABLE `producto_imagenes` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `ruta_imagen` varchar(255) NOT NULL,
  `principal` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_imagenes`
--

INSERT INTO `producto_imagenes` (`id`, `producto_id`, `ruta_imagen`, `principal`) VALUES
(1, 53, 'img/productos/53/1783110894_download-1.jpg', 0),
(2, 53, 'img/productos/53/1783110894_download-2.jpg', 0),
(3, 53, 'img/productos/53/1783110894_download-3.jpg', 0),
(4, 53, 'img/productos/53/1783110894_download.jpg', 0),
(5, 86, 'img/productos/86/electricity.png', 0),
(6, 86, 'img/productos/86/logo-sega-.jpg', 0),
(7, 86, 'img/productos/86/logo.sega.jpg', 0),
(8, 86, 'img/productos/86/taller.jpeg', 0),
(9, 87, 'img/productos/87/logo.sega.jpg', 0),
(10, 88, 'img/productos/88/logo-sega-.jpg', 0),
(11, 89, 'img/productos/89/logo.sega.jpg', 0),
(12, 90, 'img/productos/90/images-2.jpg', 0),
(13, 90, 'img/productos/90/images-3.jpg', 0),
(14, 90, 'img/productos/90/images-5.jpg', 0),
(15, 91, 'img/productos/91/image.jpg', 0),
(16, 92, 'img/productos/92/image.jpg', 0),
(17, 93, 'img/productos/93/61820e98-7306-410d-a510-78170c9d5952.jpg', 0),
(18, 94, 'img/productos/94/offcina.png', 0),
(26, 96, 'img/productos/96/61820e98-7306-410d-a510-78170c9d5952.jpg', 0),
(27, 96, 'img/productos/96/415264b3-9491-4811-9e6b-98f9a0804ddb.jpg', 0),
(28, 96, 'img/productos/96/images.png', 0),
(29, 96, 'img/productos/96/offcina.png', 0),
(30, 96, 'img/productos/96/rere.png', 0),
(31, 96, 'img/productos/96/reunion.png', 0),
(32, 96, 'img/productos/96/tecno.png', 0),
(34, 97, 'img/productos/97/415264b3-9491-4811-9e6b-98f9a0804ddb.jpg', 0),
(35, 98, 'img/productos/98/tecno.png', 0),
(36, 99, 'img/productos/99/images.png', 0),
(37, 99, 'img/productos/99/offcina.png', 0),
(38, 99, 'img/productos/99/rere.png', 0),
(39, 99, 'img/productos/99/reunion.png', 0),
(40, 99, 'img/productos/99/tecno.png', 0),
(41, 100, 'img/productos/100/images.png', 0),
(42, 100, 'img/productos/100/offcina.png', 0),
(43, 100, 'img/productos/100/rere.png', 0),
(44, 100, 'img/productos/100/reunion.png', 0),
(45, 100, 'img/productos/100/tecno.png', 0),
(46, 101, 'img/productos/101/IMG_9322.jpeg', 0),
(47, 102, 'img/productos/102/IMG_9322.jpeg', 0),
(48, 103, 'img/productos/103/image.jpg', 0),
(49, 104, 'img/productos/104/image.jpg', 0),
(50, 105, 'img/productos/105/image.jpg', 0),
(51, 106, 'img/productos/106/images.png', 0),
(52, 106, 'img/productos/106/offcina.png', 0),
(53, 106, 'img/productos/106/rere.png', 0),
(54, 106, 'img/productos/106/reunion.png', 0),
(55, 106, 'img/productos/106/tecno.png', 0),
(56, 107, 'img/productos/107/61820e98-7306-410d-a510-78170c9d5952.jpg', 0),
(57, 107, 'img/productos/107/415264b3-9491-4811-9e6b-98f9a0804ddb.jpg', 0),
(58, 108, 'img/productos/108/Copia de logo.sega.jpg', 0),
(59, 109, 'img/productos/109/Copia de logo.sega.jpg', 0),
(60, 110, 'img/productos/110/Copia de logo.sega.jpg', 0),
(61, 111, 'img/productos/111/Copia de logo.sega.jpg', 0),
(62, 112, 'img/productos/112/Copia de logo.sega.jpg', 0),
(63, 113, 'img/productos/113/Copia de logo.sega.jpg', 0),
(64, 114, 'img/productos/114/Copia de logo.sega.jpg', 0),
(79, 115, 'img/productos/115/1 THINKPAD L14.png', 0),
(80, 115, 'img/productos/115/2 THINKPAD L14.png', 0),
(81, 115, 'img/productos/115/3 THINKPAD L14.png', 0),
(82, 115, 'img/productos/115/4 THINKPAD L14.png', 0),
(83, 116, 'img/productos/116/T14 1.png', 0),
(84, 116, 'img/productos/116/T14 2.png', 0),
(85, 116, 'img/productos/116/T14 3.png', 0),
(86, 116, 'img/productos/116/T14 4.png', 0),
(87, 116, 'img/productos/116/T14 5.png', 0),
(88, 116, 'img/productos/116/T14 6.png', 0),
(89, 116, 'img/productos/116/T14 7.png', 0),
(90, 116, 'img/productos/116/T14 8.png', 0),
(91, 117, 'img/productos/117/T14 1.png', 0),
(92, 117, 'img/productos/117/T14 2.png', 0),
(93, 117, 'img/productos/117/T14 3.png', 0),
(94, 117, 'img/productos/117/T14 4.png', 0),
(95, 117, 'img/productos/117/T14 5.png', 0),
(96, 117, 'img/productos/117/T14 6.png', 0),
(97, 117, 'img/productos/117/T14 7.png', 0),
(98, 117, 'img/productos/117/T14 8.png', 0),
(99, 118, 'img/productos/118/T14 1.png', 0),
(100, 118, 'img/productos/118/T14 2.png', 0),
(101, 118, 'img/productos/118/T14 3.png', 0),
(102, 118, 'img/productos/118/T14 4.png', 0),
(103, 118, 'img/productos/118/T14 5.png', 0),
(104, 118, 'img/productos/118/T14 6.png', 0),
(105, 118, 'img/productos/118/T14 7.png', 0),
(106, 118, 'img/productos/118/T14 8.png', 0),
(107, 119, 'img/productos/119/T14 1.png', 0),
(108, 119, 'img/productos/119/T14 2.png', 0),
(109, 119, 'img/productos/119/T14 3.png', 0),
(110, 119, 'img/productos/119/T14 4.png', 0),
(111, 119, 'img/productos/119/T14 5.png', 0),
(112, 119, 'img/productos/119/T14 6.png', 0),
(113, 119, 'img/productos/119/T14 7.png', 0),
(114, 119, 'img/productos/119/T14 8.png', 0),
(115, 120, 'img/productos/120/80b1a967-b732-480c-8b9b-6955e7ca07d3.jpeg', 0),
(116, 121, 'img/productos/121/logo.sega.jpg', 0),
(117, 122, 'img/productos/122/logo-sega-.jpg', 0),
(118, 122, 'img/productos/122/logo.sega.jpg', 0),
(119, 122, 'img/productos/122/ef6432c9-f0ad-454b-87e8-7f12f3507f81.jpeg', 0),
(120, 122, 'img/productos/122/h.jpeg', 0),
(121, 123, 'img/productos/123/logo-sega-.jpg', 0),
(122, 124, 'img/productos/124/d4c53e8e-4c89-4cad-b3e1-22b60e5a93c3.jpg', 0),
(123, 125, 'img/productos/125/d4c53e8e-4c89-4cad-b3e1-22b60e5a93c3.jpg', 0),
(124, 126, 'img/productos/126/3724a25b-d815-4d51-96b0-b364ca2bf6b7.jpg', 0),
(125, 127, 'img/productos/127/1  DCPT730DW.png', 0),
(126, 127, 'img/productos/127/2  DCPT730DW.png', 0),
(127, 127, 'img/productos/127/3  DCPT730DW.png', 0),
(128, 127, 'img/productos/127/4  DCPT730DW.png', 0),
(129, 127, 'img/productos/127/5  DCPT730DW.png', 0),
(130, 128, 'img/productos/128/1 DCPL2540DW.png', 0),
(131, 128, 'img/productos/128/2 DCPL2540DW.png', 0),
(132, 128, 'img/productos/128/3 DCPL2540DW.png', 0),
(133, 128, 'img/productos/128/4 DCPL2540DW.png', 0),
(134, 128, 'img/productos/128/5 DCPL2540DW.png', 0),
(135, 129, 'img/productos/129/1 L3210.png', 0),
(136, 129, 'img/productos/129/2 L3210.png', 0),
(137, 129, 'img/productos/129/3 L3210.png', 0),
(138, 129, 'img/productos/129/4 L3210.png', 0),
(139, 129, 'img/productos/129/5 L3210.png', 0),
(140, 130, 'img/productos/130/CCTV PROVISION-ISR-PAK4LIGHTCC2MP 1.jpg', 0),
(141, 130, 'img/productos/130/CCTV PROVISION-ISR-PAK4LIGHTCC2MP 2.jpg', 0),
(142, 130, 'img/productos/130/CCTV PROVISION-ISR-PAK4LIGHTCC2MP 3.jpg', 0),
(143, 131, 'img/productos/131/1 CELULAR LENOVO THINKPHONE.jpg', 0),
(144, 131, 'img/productos/131/2 CELULAR LENOVO THINKPHONE.jpg', 0),
(145, 131, 'img/productos/131/3 CELULAR LENOVO THINKPHONE.jpg', 0),
(146, 131, 'img/productos/131/4 CELULAR LENOVO THINKPHONE.jpg', 0),
(147, 132, 'img/productos/132/1 DELL 15 DC15250.png', 0),
(148, 132, 'img/productos/132/2 DELL 15 DC15250.png', 0),
(149, 132, 'img/productos/132/3 DELL 15 DC15250.png', 0),
(150, 132, 'img/productos/132/4 DELL 15 DC15250.png', 0),
(151, 132, 'img/productos/132/5 DELL 15 DC15250.png', 0),
(152, 133, 'img/productos/133/1 Laptop LENOVO V15 G4.png', 0),
(153, 133, 'img/productos/133/2 Laptop LENOVO V15 G4.png', 0),
(154, 133, 'img/productos/133/3 Laptop LENOVO V15 G4.png', 0),
(155, 133, 'img/productos/133/4 Laptop LENOVO V15 G4.png', 0),
(156, 133, 'img/productos/133/5 Laptop LENOVO V15 G4.png', 0),
(157, 134, 'img/productos/134/1 Laptop Lenovo ThinkBook 14 G7 ARP.png', 0),
(158, 134, 'img/productos/134/2 Laptop Lenovo ThinkBook 14 G7 ARP.png', 0),
(159, 134, 'img/productos/134/3 Laptop Lenovo ThinkBook 14 G7 ARP.png', 0),
(160, 134, 'img/productos/134/4 Laptop Lenovo ThinkBook 14 G7 ARP.png', 0),
(161, 134, 'img/productos/134/5 Laptop Lenovo ThinkBook 14 G7 ARP.png', 0),
(162, 135, 'img/productos/135/1 TAB ONE 8.7.jpg', 0),
(163, 135, 'img/productos/135/2 TAB ONE 8.7.jpg', 0),
(164, 135, 'img/productos/135/3 TAB ONE 8.7.jpg', 0),
(165, 135, 'img/productos/135/4 TAB ONE 8.7.jpg', 0),
(166, 136, 'img/productos/136/1 All in One LENOVO IdeaCentre 27IRH9.png', 0),
(167, 136, 'img/productos/136/2 All in One LENOVO IdeaCentre 27IRH9.png', 0),
(168, 136, 'img/productos/136/3 All in One LENOVO IdeaCentre 27IRH9.png', 0),
(169, 136, 'img/productos/136/4 All in One LENOVO IdeaCentre 27IRH9.png', 0),
(170, 136, 'img/productos/136/5 All in One LENOVO IdeaCentre 27IRH9.png', 0),
(171, 137, 'img/productos/137/1 PC DELL 24  EC24250.png', 0),
(172, 137, 'img/productos/137/2 PC DELL 24  EC24250.png', 0),
(173, 137, 'img/productos/137/3 PC DELL 24  EC24250.png', 0),
(174, 137, 'img/productos/137/4 PC DELL 24  EC24250.png', 0),
(175, 137, 'img/productos/137/5 PC DELL 24  EC24250.png', 0),
(176, 137, 'img/productos/137/6 PC DELL 24  EC24250.png', 0),
(177, 138, 'img/productos/138/1 INVERTER 220V FRIO CALOR 1.5 TON.png', 0),
(178, 138, 'img/productos/138/2 INVERTER 220V FRIO CALOR 1.5 TON.png', 0),
(179, 138, 'img/productos/138/3 INVERTER 220V FRIO CALOR 1.5 TON.png', 0),
(180, 138, 'img/productos/138/4 INVERTER 220V FRIO CALOR 1.5 TON.png', 0),
(181, 138, 'img/productos/138/5 INVERTER 220V FRIO CALOR 1.5 TON.png', 0),
(182, 139, 'img/productos/139/1 MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Friocalor.png', 0),
(183, 139, 'img/productos/139/2 MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Friocalor.png', 0),
(184, 139, 'img/productos/139/3 MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Friocalor.png', 0),
(185, 139, 'img/productos/139/4 MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Friocalor.png', 0),
(186, 139, 'img/productos/139/5 MINISPLIT HISENSE 2 Tonelada AH242CF 220V ESTANDAR. Friocalor.png', 0),
(187, 140, 'img/productos/140/1 MINISPLIT INV HISENSE ART122KAW 1T 230VF.png', 0),
(188, 140, 'img/productos/140/2 MINISPLIT INV HISENSE ART122KAW 1T 230VF.png', 0),
(189, 140, 'img/productos/140/3 MINISPLIT INV HISENSE ART122KAW 1T 230VF.png', 0),
(190, 140, 'img/productos/140/4 MINISPLIT INV HISENSE ART122KAW 1T 230VF.png', 0),
(191, 140, 'img/productos/140/5 MINISPLIT INV HISENSE ART122KAW 1T 230VF.png', 0),
(192, 141, 'img/productos/141/shop.png', 0),
(193, 142, 'img/productos/142/shop.png', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
