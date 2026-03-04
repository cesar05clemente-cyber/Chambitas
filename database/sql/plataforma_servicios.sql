-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-03-2026
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12
--
-- ============================================================
-- BASE DE DATOS COMPLETA Y ACTUALIZADA - CHAMBITAS
-- Incluye:
--   1. Cambio de columna email_contacto → email en usuarios_sistema
--   2. Tabla password_reset_tokens agregada
--   3. Query de limpieza de propuestas basura del bug anterior
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `plataforma_servicios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `canales_chat`
--

CREATE TABLE `canales_chat` (
  `id_canal` bigint(20) UNSIGNED NOT NULL,
  `id_solicitud` bigint(20) UNSIGNED DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `catalogo_servicios_oficio`
--

CREATE TABLE `catalogo_servicios_oficio` (
  `id_categoria` bigint(20) UNSIGNED NOT NULL,
  `nombre_servicio` varchar(150) NOT NULL,
  `descripcion_general` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `catalogo_servicios_oficio`
--

INSERT INTO `catalogo_servicios_oficio` (`id_categoria`, `nombre_servicio`, `descripcion_general`) VALUES
(1, 'Plomería', 'Reparación de tuberías, fugas, instalación de grifos, etc.'),
(2, 'Electricidad', 'Instalaciones eléctricas, reparación de cortos, etc.'),
(3, 'Carpintería', 'Muebles, puertas, reparaciones de madera.'),
(4, 'Limpieza', 'Limpieza de hogares, oficinas, etc.'),
(5, 'Jardinería', 'Mantenimiento de jardines, poda, etc.'),
(6, 'Albañilería', 'Construcción, resanes, acabados, pisos, etc.'),
(7, 'Pintura', 'Pintura de interiores y exteriores.'),
(8, 'Herrería', 'Trabajos en metal, puertas y ventanas.'),
(9, 'Mecánica', 'Reparación de vehículos, mantenimiento.'),
(10, 'Cerrajería', 'Apertura de chapas y duplicado de llaves.'),
(11, 'Tecnología', 'Reparación de computadoras, redes, etc.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `credenciales_acceso`
--

CREATE TABLE `credenciales_acceso` (
  `id_acceso` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `credenciales_acceso`
--

INSERT INTO `credenciales_acceso` (`id_acceso`, `id_usuario`, `password_hash`) VALUES
(1, 1, '$2y$12$Hf3jBoArmhhACbw/3pfe8.vxN/hy3tP5NiD.sPCe6C9a2rkgNTks6'),
(2, 2, '$2y$12$TKf9FNX7DaEl7CyGkGr34.23asl0nLIGjOjz1HeGXfYisHkgfpGY6'),
(3, 5, '$2y$12$xHFIw4qaalANJyPkc9CT6O2.8WUSHkso4Zw4Hog8AgGQaTLnHfUNy'),
(4, 6, '$2y$12$xdfNQvIKAB3BJhD7ePkyGOkWrc82AzZosnxhcFORIbCOkvPqG.K.C'),
(5, 7, '$2y$12$mTQpTCPOmL9/k/q.Qo296ukM3F4GCAjuTBSd6toPtj.jlbW3OouXm'),
(6, 8, '$2y$12$4U.SXW6LQCLPlPKVw6IFE.LOH/D5ckaA6k7n.SGUERpN3sJncpZeG');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estatus_cotizacion_maestro`
--

CREATE TABLE `estatus_cotizacion_maestro` (
  `id_estatus` bigint(20) UNSIGNED NOT NULL,
  `nombre_estatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estatus_cotizacion_maestro`
--

INSERT INTO `estatus_cotizacion_maestro` (`id_estatus`, `nombre_estatus`) VALUES
(1, 'Pendiente'),
(2, 'Aceptada'),
(3, 'Rechazada'),
(4, 'Modificada'),
(5, 'Enviada'),
(6, 'Expirada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estatus_solicitud_maestro`
--

CREATE TABLE `estatus_solicitud_maestro` (
  `id_estatus` bigint(20) UNSIGNED NOT NULL,
  `nombre_estatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estatus_solicitud_maestro`
--

INSERT INTO `estatus_solicitud_maestro` (`id_estatus`, `nombre_estatus`) VALUES
(1, 'Pendiente'),
(2, 'Activa'),
(3, 'En Proceso'),
(4, 'Completada'),
(5, 'Cancelada'),
(6, 'Cotizada'),
(7, 'Aceptada'),
(8, 'En Progreso'),
(9, 'Finalizada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estatus_verificacion_maestro`
--

CREATE TABLE `estatus_verificacion_maestro` (
  `id_estatus` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estatus_verificacion_maestro`
--

INSERT INTO `estatus_verificacion_maestro` (`id_estatus`, `descripcion`) VALUES
(1, 'Pendiente'),
(2, 'Aprobado'),
(3, 'Rechazado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `expediente_tecnico`
--

CREATE TABLE `expediente_tecnico` (
  `id_expediente` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `biografia_profesional` text DEFAULT NULL,
  `anos_experiencia` int(11) DEFAULT NULL,
  `promedio_estrellas` double NOT NULL DEFAULT 0,
  `disponibilidad_inmediata` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_estatus_solicitud`
--

CREATE TABLE `historial_estatus_solicitud` (
  `id_historial` bigint(20) UNSIGNED NOT NULL,
  `id_solicitud` bigint(20) UNSIGNED DEFAULT NULL,
  `id_estatus` bigint(20) UNSIGNED DEFAULT NULL,
  `fecha_cambio` timestamp NOT NULL DEFAULT current_timestamp(),
  `cambiado_por_usuario` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `log_mensajeria`
--

CREATE TABLE `log_mensajeria` (
  `id_mensaje` bigint(20) UNSIGNED NOT NULL,
  `id_canal` bigint(20) UNSIGNED DEFAULT NULL,
  `id_remitente_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `cuerpo_mensaje` text DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `timestamp_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2024_01_01_000000_create_essential_auth_tables', 1),
(4, '2024_01_01_000001_create_sessions_table', 1),
(5, '2024_01_01_000002_create_business_tables', 1),
(6, '2026_02_26_012756_add_is_read_to_log_mensajeria_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos_suscripciones`
--

CREATE TABLE `pagos_suscripciones` (
  `id_pago` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `id_plan` bigint(20) UNSIGNED DEFAULT NULL,
  `monto_pagado` decimal(10,2) DEFAULT NULL,
  `fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_fin` timestamp NULL DEFAULT NULL,
  `estado_pago` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planes_suscripcion`
--

CREATE TABLE `planes_suscripcion` (
  `id_plan` bigint(20) UNSIGNED NOT NULL,
  `nombre_plan` varchar(100) DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `precio_mensual` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `planes_suscripcion`
--

INSERT INTO `planes_suscripcion` (`id_plan`, `nombre_plan`, `descripcion`, `precio_mensual`) VALUES
(1, 'Básico', 'Acceso limitado a servicios.', 0.00),
(2, 'Premium', 'Acceso ilimitado y prioridad.', 199.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propuestas_cotizacion`
--

CREATE TABLE `propuestas_cotizacion` (
  `id_propuesta` bigint(20) UNSIGNED NOT NULL,
  `id_solicitud` bigint(20) UNSIGNED DEFAULT NULL,
  `id_tecnico_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `monto_presupuestado` decimal(12,2) DEFAULT NULL,
  `comentario_propuesta` text DEFAULT NULL,
  `id_estatus_propuesta` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resenas_y_valoraciones`
--

CREATE TABLE `resenas_y_valoraciones` (
  `id_resena` bigint(20) UNSIGNED NOT NULL,
  `id_solicitud` bigint(20) UNSIGNED DEFAULT NULL,
  `id_tecnico_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `id_cliente_evaluador` bigint(20) UNSIGNED DEFAULT NULL,
  `puntuacion_estrellas` int(11) DEFAULT NULL,
  `comentario_feedback` text DEFAULT NULL,
  `fecha_publicacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles_sistema`
--

CREATE TABLE `roles_sistema` (
  `id_rol` bigint(20) UNSIGNED NOT NULL,
  `nombre_rol` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles_sistema`
--

INSERT INTO `roles_sistema` (`id_rol`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Chambeador'),
(3, 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_servicio`
--

CREATE TABLE `solicitudes_servicio` (
  `id_solicitud` bigint(20) UNSIGNED NOT NULL,
  `id_cliente_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `id_categoria_servicio` bigint(20) UNSIGNED DEFAULT NULL,
  `titulo_problema` varchar(200) DEFAULT NULL,
  `descripcion_detallada` text DEFAULT NULL,
  `coordenada_latitud` decimal(9,6) DEFAULT NULL,
  `coordenada_longitud` decimal(9,6) DEFAULT NULL,
  `id_estatus_solicitud` bigint(20) UNSIGNED DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_tecnico_usuario` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `solicitudes_servicio`
--

INSERT INTO `solicitudes_servicio` (`id_solicitud`, `id_cliente_usuario`, `id_categoria_servicio`, `titulo_problema`, `descripcion_detallada`, `coordenada_latitud`, `coordenada_longitud`, `id_estatus_solicitud`, `fecha_creacion`, `id_tecnico_usuario`) VALUES
(1, 1, 1, 'Fuga de agua en lavabo', 'El agua se sale por debajo de la tubería principal del baño.', 19.432608, -99.133209, 2, '2026-02-26 07:35:17', 2),
(4, 6, 1, 'lavabo reparar', 'se rompio', 19.432608, -99.133209, 1, '2026-02-26 08:26:35', NULL),
(5, 7, 1, 'Reparación urgente de tubería principal', 'Necesito reparar una fuga masiva en el patio trasero de la casa.', 19.432600, -99.133200, 1, '2026-02-26 08:39:56', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tecnico_oficios`
--

CREATE TABLE `tecnico_oficios` (
  `id_tecnico_oficio` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `id_categoria` bigint(20) UNSIGNED DEFAULT NULL,
  `anos_experiencia` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transacciones_servicio`
--

CREATE TABLE `transacciones_servicio` (
  `id_transaccion` bigint(20) UNSIGNED NOT NULL,
  `id_solicitud` bigint(20) UNSIGNED DEFAULT NULL,
  `id_cliente_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `id_tecnico_usuario` bigint(20) UNSIGNED DEFAULT NULL,
  `monto_total_pagado` decimal(12,2) DEFAULT NULL,
  `monto_comision_plataforma` decimal(12,2) DEFAULT NULL,
  `monto_neto_tecnico` decimal(12,2) DEFAULT NULL,
  `fecha_pago` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_sistema`
--

CREATE TABLE `usuarios_sistema` (
  `id_usuario` bigint(20) UNSIGNED NOT NULL,
  `id_rol` int(11) NOT NULL DEFAULT 3,
  `nombre_completo` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `telefono_movil` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios_sistema`
--

INSERT INTO `usuarios_sistema` (`id_usuario`, `id_rol`, `nombre_completo`, `email`, `telefono_movil`, `google_id`, `avatar`, `email_verified_at`, `fecha_registro`, `remember_token`) VALUES
(1, 3, 'Cliente Demostración', 'cliente_demo@chambitas.com', '5555555555', NULL, NULL, NULL, '2026-02-26 01:35:16', NULL),
(2, 2, 'Chambeador Demostración', 'chambeador_demo@chambitas.com', '5555555556', NULL, NULL, NULL, '2026-02-26 01:35:17', NULL),
(3, 3, 'CESAR URIEL CLEMENTE PARRA', 'a3524110011@alumno.uttehuacan.edu.mx', NULL, '117149290711867606546', 'https://lh3.googleusercontent.com/a/ACg8ocJP0jk4jvQ9u1fNC7ftp6QhwZE5Uv0EJWehkgHzWQQTOAGVTXI=s96-c', '2026-02-26 07:38:02', '2026-02-25 19:38:02', NULL),
(4, 2, 'Cesar Clemente', 'cesar05clemente@gmail.com', '2345671234', '112265314333990859931', 'https://lh3.googleusercontent.com/a/ACg8ocJqid508FK8BOaqDVC_52sb1RLVSeXSE0M88Du4TVN7Qbnb=s96-c', '2026-02-26 07:45:50', '2026-02-25 19:45:50', NULL),
(5, 2, 'cesar', 'c@gmail.com', '2345671234', NULL, NULL, NULL, '2026-02-25 20:24:27', NULL),
(6, 3, 'uriel', 'uri@gmail.com', '2333773636', NULL, NULL, NULL, '2026-02-25 20:26:05', NULL),
(7, 3, 'Cliente E2E Test', 'cliente.e2e@test.com', '5511223344', NULL, NULL, NULL, '2026-02-25 20:38:11', NULL),
(8, 2, 'Chambeador E2E Test', 'chambeador.e2e@test.com', '5577889900', NULL, NULL, NULL, '2026-02-25 20:44:20', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `validacion_identidad_kyc`
--

CREATE TABLE `validacion_identidad_kyc` (
  `id_verificacion` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED NOT NULL,
  `documento_tipo` varchar(255) DEFAULT NULL,
  `archivo_url` varchar(255) DEFAULT NULL,
  `id_estatus_validacion` int(11) NOT NULL DEFAULT 1,
  `fecha_subida` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `validacion_identidad_kyc`
--

INSERT INTO `validacion_identidad_kyc` (`id_verificacion`, `id_usuario`, `documento_tipo`, `archivo_url`, `id_estatus_validacion`, `fecha_subida`) VALUES
(1, 4, 'INE/Identificacion', 'http://192.168.1.73:8000/storage/documentos_identidad/QTUIsqjUsCAobmQ1EvxZsYs2Thpg0U69Kh7p9mAY.jpg', 2, '2026-02-26 01:45:50'),
(2, 5, 'INE/Identificacion', 'http://192.168.1.73:8000/storage/documentos_identidad/QoSpYLUtvll1tOoz4Jy8lLm8rHSN3RrOOAHPGlqz.jpg', 2, '2026-02-25 20:24:28'),
(3, 8, 'INE/Identificacion', 'http://192.168.1.73:8000/storage/documentos_identidad/S82reI66nsnngY0HcQI9k9zyLc3yCxZDAT90KRIz.png', 1, '2026-02-25 20:44:20');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `canales_chat`
--
ALTER TABLE `canales_chat`
  ADD PRIMARY KEY (`id_canal`),
  ADD KEY `canales_chat_id_solicitud_foreign` (`id_solicitud`);

--
-- Indices de la tabla `catalogo_servicios_oficio`
--
ALTER TABLE `catalogo_servicios_oficio`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `credenciales_acceso`
--
ALTER TABLE `credenciales_acceso`
  ADD PRIMARY KEY (`id_acceso`),
  ADD KEY `credenciales_acceso_id_usuario_foreign` (`id_usuario`);

--
-- Indices de la tabla `estatus_cotizacion_maestro`
--
ALTER TABLE `estatus_cotizacion_maestro`
  ADD PRIMARY KEY (`id_estatus`);

--
-- Indices de la tabla `estatus_solicitud_maestro`
--
ALTER TABLE `estatus_solicitud_maestro`
  ADD PRIMARY KEY (`id_estatus`);

--
-- Indices de la tabla `estatus_verificacion_maestro`
--
ALTER TABLE `estatus_verificacion_maestro`
  ADD PRIMARY KEY (`id_estatus`);

--
-- Indices de la tabla `expediente_tecnico`
--
ALTER TABLE `expediente_tecnico`
  ADD PRIMARY KEY (`id_expediente`),
  ADD UNIQUE KEY `expediente_tecnico_id_usuario_unique` (`id_usuario`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `historial_estatus_solicitud`
--
ALTER TABLE `historial_estatus_solicitud`
  ADD PRIMARY KEY (`id_historial`),
  ADD KEY `historial_estatus_solicitud_id_solicitud_foreign` (`id_solicitud`),
  ADD KEY `historial_estatus_solicitud_id_estatus_foreign` (`id_estatus`),
  ADD KEY `historial_estatus_solicitud_cambiado_por_usuario_foreign` (`cambiado_por_usuario`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `log_mensajeria`
--
ALTER TABLE `log_mensajeria`
  ADD PRIMARY KEY (`id_mensaje`),
  ADD KEY `log_mensajeria_id_canal_foreign` (`id_canal`),
  ADD KEY `log_mensajeria_id_remitente_usuario_foreign` (`id_remitente_usuario`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indices de la tabla `pagos_suscripciones`
--
ALTER TABLE `pagos_suscripciones`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `pagos_suscripciones_id_usuario_foreign` (`id_usuario`),
  ADD KEY `pagos_suscripciones_id_plan_foreign` (`id_plan`);

--
-- Indices de la tabla `planes_suscripcion`
--
ALTER TABLE `planes_suscripcion`
  ADD PRIMARY KEY (`id_plan`);

--
-- Indices de la tabla `propuestas_cotizacion`
--
ALTER TABLE `propuestas_cotizacion`
  ADD PRIMARY KEY (`id_propuesta`),
  ADD KEY `propuestas_cotizacion_id_solicitud_foreign` (`id_solicitud`),
  ADD KEY `propuestas_cotizacion_id_tecnico_usuario_foreign` (`id_tecnico_usuario`),
  ADD KEY `propuestas_cotizacion_id_estatus_propuesta_foreign` (`id_estatus_propuesta`);

--
-- Indices de la tabla `resenas_y_valoraciones`
--
ALTER TABLE `resenas_y_valoraciones`
  ADD PRIMARY KEY (`id_resena`),
  ADD UNIQUE KEY `resenas_y_valoraciones_id_solicitud_unique` (`id_solicitud`),
  ADD KEY `resenas_y_valoraciones_id_tecnico_usuario_foreign` (`id_tecnico_usuario`),
  ADD KEY `resenas_y_valoraciones_id_cliente_evaluador_foreign` (`id_cliente_evaluador`);

--
-- Indices de la tabla `roles_sistema`
--
ALTER TABLE `roles_sistema`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `solicitudes_servicio`
--
ALTER TABLE `solicitudes_servicio`
  ADD PRIMARY KEY (`id_solicitud`),
  ADD KEY `solicitudes_servicio_id_cliente_usuario_foreign` (`id_cliente_usuario`),
  ADD KEY `solicitudes_servicio_id_tecnico_usuario_foreign` (`id_tecnico_usuario`),
  ADD KEY `solicitudes_servicio_id_categoria_servicio_foreign` (`id_categoria_servicio`),
  ADD KEY `solicitudes_servicio_id_estatus_solicitud_foreign` (`id_estatus_solicitud`);

--
-- Indices de la tabla `tecnico_oficios`
--
ALTER TABLE `tecnico_oficios`
  ADD PRIMARY KEY (`id_tecnico_oficio`),
  ADD KEY `tecnico_oficios_id_usuario_foreign` (`id_usuario`),
  ADD KEY `tecnico_oficios_id_categoria_foreign` (`id_categoria`);

--
-- Indices de la tabla `transacciones_servicio`
--
ALTER TABLE `transacciones_servicio`
  ADD PRIMARY KEY (`id_transaccion`),
  ADD UNIQUE KEY `transacciones_servicio_id_solicitud_unique` (`id_solicitud`),
  ADD KEY `transacciones_servicio_id_cliente_usuario_foreign` (`id_cliente_usuario`),
  ADD KEY `transacciones_servicio_id_tecnico_usuario_foreign` (`id_tecnico_usuario`);

--
-- Indices de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuarios_sistema_email_unique` (`email`),
  ADD UNIQUE KEY `usuarios_sistema_google_id_unique` (`google_id`);

--
-- Indices de la tabla `validacion_identidad_kyc`
--
ALTER TABLE `validacion_identidad_kyc`
  ADD PRIMARY KEY (`id_verificacion`),
  ADD KEY `validacion_identidad_kyc_id_usuario_foreign` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `canales_chat`
--
ALTER TABLE `canales_chat`
  MODIFY `id_canal` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `catalogo_servicios_oficio`
--
ALTER TABLE `catalogo_servicios_oficio`
  MODIFY `id_categoria` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `credenciales_acceso`
--
ALTER TABLE `credenciales_acceso`
  MODIFY `id_acceso` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `estatus_cotizacion_maestro`
--
ALTER TABLE `estatus_cotizacion_maestro`
  MODIFY `id_estatus` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `estatus_solicitud_maestro`
--
ALTER TABLE `estatus_solicitud_maestro`
  MODIFY `id_estatus` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `estatus_verificacion_maestro`
--
ALTER TABLE `estatus_verificacion_maestro`
  MODIFY `id_estatus` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `expediente_tecnico`
--
ALTER TABLE `expediente_tecnico`
  MODIFY `id_expediente` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historial_estatus_solicitud`
--
ALTER TABLE `historial_estatus_solicitud`
  MODIFY `id_historial` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `log_mensajeria`
--
ALTER TABLE `log_mensajeria`
  MODIFY `id_mensaje` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pagos_suscripciones`
--
ALTER TABLE `pagos_suscripciones`
  MODIFY `id_pago` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `planes_suscripcion`
--
ALTER TABLE `planes_suscripcion`
  MODIFY `id_plan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `propuestas_cotizacion`
--
ALTER TABLE `propuestas_cotizacion`
  MODIFY `id_propuesta` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `resenas_y_valoraciones`
--
ALTER TABLE `resenas_y_valoraciones`
  MODIFY `id_resena` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles_sistema`
--
ALTER TABLE `roles_sistema`
  MODIFY `id_rol` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `solicitudes_servicio`
--
ALTER TABLE `solicitudes_servicio`
  MODIFY `id_solicitud` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tecnico_oficios`
--
ALTER TABLE `tecnico_oficios`
  MODIFY `id_tecnico_oficio` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `transacciones_servicio`
--
ALTER TABLE `transacciones_servicio`
  MODIFY `id_transaccion` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  MODIFY `id_usuario` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `validacion_identidad_kyc`
--
ALTER TABLE `validacion_identidad_kyc`
  MODIFY `id_verificacion` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `canales_chat`
--
ALTER TABLE `canales_chat`
  ADD CONSTRAINT `canales_chat_id_solicitud_foreign` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitudes_servicio` (`id_solicitud`);

--
-- Filtros para la tabla `credenciales_acceso`
--
ALTER TABLE `credenciales_acceso`
  ADD CONSTRAINT `credenciales_acceso_id_usuario_foreign` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `expediente_tecnico`
--
ALTER TABLE `expediente_tecnico`
  ADD CONSTRAINT `expediente_tecnico_id_usuario_foreign` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `historial_estatus_solicitud`
--
ALTER TABLE `historial_estatus_solicitud`
  ADD CONSTRAINT `historial_estatus_solicitud_cambiado_por_usuario_foreign` FOREIGN KEY (`cambiado_por_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`),
  ADD CONSTRAINT `historial_estatus_solicitud_id_estatus_foreign` FOREIGN KEY (`id_estatus`) REFERENCES `estatus_solicitud_maestro` (`id_estatus`),
  ADD CONSTRAINT `historial_estatus_solicitud_id_solicitud_foreign` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitudes_servicio` (`id_solicitud`);

--
-- Filtros para la tabla `log_mensajeria`
--
ALTER TABLE `log_mensajeria`
  ADD CONSTRAINT `log_mensajeria_id_canal_foreign` FOREIGN KEY (`id_canal`) REFERENCES `canales_chat` (`id_canal`),
  ADD CONSTRAINT `log_mensajeria_id_remitente_usuario_foreign` FOREIGN KEY (`id_remitente_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`);

--
-- Filtros para la tabla `pagos_suscripciones`
--
ALTER TABLE `pagos_suscripciones`
  ADD CONSTRAINT `pagos_suscripciones_id_plan_foreign` FOREIGN KEY (`id_plan`) REFERENCES `planes_suscripcion` (`id_plan`),
  ADD CONSTRAINT `pagos_suscripciones_id_usuario_foreign` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`);

--
-- Filtros para la tabla `propuestas_cotizacion`
--
ALTER TABLE `propuestas_cotizacion`
  ADD CONSTRAINT `propuestas_cotizacion_id_estatus_propuesta_foreign` FOREIGN KEY (`id_estatus_propuesta`) REFERENCES `estatus_cotizacion_maestro` (`id_estatus`),
  ADD CONSTRAINT `propuestas_cotizacion_id_solicitud_foreign` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitudes_servicio` (`id_solicitud`),
  ADD CONSTRAINT `propuestas_cotizacion_id_tecnico_usuario_foreign` FOREIGN KEY (`id_tecnico_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`);

--
-- Filtros para la tabla `resenas_y_valoraciones`
--
ALTER TABLE `resenas_y_valoraciones`
  ADD CONSTRAINT `resenas_y_valoraciones_id_cliente_evaluador_foreign` FOREIGN KEY (`id_cliente_evaluador`) REFERENCES `usuarios_sistema` (`id_usuario`),
  ADD CONSTRAINT `resenas_y_valoraciones_id_solicitud_foreign` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitudes_servicio` (`id_solicitud`),
  ADD CONSTRAINT `resenas_y_valoraciones_id_tecnico_usuario_foreign` FOREIGN KEY (`id_tecnico_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`);

--
-- Filtros para la tabla `solicitudes_servicio`
--
ALTER TABLE `solicitudes_servicio`
  ADD CONSTRAINT `solicitudes_servicio_id_categoria_servicio_foreign` FOREIGN KEY (`id_categoria_servicio`) REFERENCES `catalogo_servicios_oficio` (`id_categoria`),
  ADD CONSTRAINT `solicitudes_servicio_id_cliente_usuario_foreign` FOREIGN KEY (`id_cliente_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`),
  ADD CONSTRAINT `solicitudes_servicio_id_estatus_solicitud_foreign` FOREIGN KEY (`id_estatus_solicitud`) REFERENCES `estatus_solicitud_maestro` (`id_estatus`),
  ADD CONSTRAINT `solicitudes_servicio_id_tecnico_usuario_foreign` FOREIGN KEY (`id_tecnico_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`);

--
-- Filtros para la tabla `tecnico_oficios`
--
ALTER TABLE `tecnico_oficios`
  ADD CONSTRAINT `tecnico_oficios_id_categoria_foreign` FOREIGN KEY (`id_categoria`) REFERENCES `catalogo_servicios_oficio` (`id_categoria`),
  ADD CONSTRAINT `tecnico_oficios_id_usuario_foreign` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`);

--
-- Filtros para la tabla `transacciones_servicio`
--
ALTER TABLE `transacciones_servicio`
  ADD CONSTRAINT `transacciones_servicio_id_cliente_usuario_foreign` FOREIGN KEY (`id_cliente_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`),
  ADD CONSTRAINT `transacciones_servicio_id_solicitud_foreign` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitudes_servicio` (`id_solicitud`),
  ADD CONSTRAINT `transacciones_servicio_id_tecnico_usuario_foreign` FOREIGN KEY (`id_tecnico_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`);

--
-- Filtros para la tabla `validacion_identidad_kyc`
--
ALTER TABLE `validacion_identidad_kyc`
  ADD CONSTRAINT `validacion_identidad_kyc_id_usuario_foreign` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios_sistema` (`id_usuario`) ON DELETE CASCADE;
-- ============================================================
-- TABLA: password_reset_tokens (Agregada manualmente)
-- ============================================================

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- LIMPIEZA: Eliminar propuestas basura creadas automáticamente
-- por el bug del ChatController (iniciarChat automático).
-- Ejecutar SOLO si hay datos sucios en la BD.
-- ============================================================

DELETE FROM `propuestas_cotizacion`
WHERE `comentario_propuesta` = 'Iniciando chat de negociación'
AND `monto_presupuestado` = 0;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
