-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql304.infinityfree.com
-- Tiempo de generación: 29-11-2025 a las 07:13:26
-- Versión del servidor: 11.4.7-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_40551038_universidad_gestion_proyectos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad`
--

CREATE TABLE `actividad` (
  `id` int(11) NOT NULL,
  `id_entregable` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin_prevista` date DEFAULT NULL,
  `fecha_modificacion` date DEFAULT NULL,
  `fecha_finalizacion` date DEFAULT NULL,
  `prioridad` int(11) DEFAULT NULL,
  `porcentaje_avance` tinyint(3) UNSIGNED DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `actividad`
--

INSERT INTO `actividad` (`id`, `id_entregable`, `titulo`, `descripcion`, `fecha_inicio`, `fecha_fin_prevista`, `fecha_modificacion`, `fecha_finalizacion`, `prioridad`, `porcentaje_avance`) VALUES
(1, 1, 'Revisión de calidad del modelo de datos', 'Control de calidad inicial', NULL, NULL, NULL, NULL, NULL, 20),
(2, 2, 'Pruebas de seguridad', 'Validación de autenticación', NULL, NULL, NULL, NULL, NULL, 10),
(3, 3, 'Redacción de informe', 'Preparación de documento de resultados', NULL, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `archivo`
--

CREATE TABLE `archivo` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `ruta` text NOT NULL,
  `nombre` text NOT NULL,
  `tipo` text DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `archivo`
--

INSERT INTO `archivo` (`id`, `id_usuario`, `ruta`, `nombre`, `tipo`, `fecha`) VALUES
(1, 2, '/repositorio/proyectos/analitica/modelo.pdf', 'ModeloDatos.pdf', 'PDF', '2025-03-25'),
(2, 3, '/repositorio/proyectos/analitica/seguridad.docx', 'Seguridad.docx', 'DOCX', '2025-04-20'),
(3, 4, '/repositorio/proyectos/analitica/informe.xlsx', 'Informe.xlsx', 'XLSX', '2025-05-25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `archivo_entregable`
--

CREATE TABLE `archivo_entregable` (
  `id_archivo` int(11) NOT NULL,
  `id_entregable` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `archivo_entregable`
--

INSERT INTO `archivo_entregable` (`id_archivo`, `id_entregable`) VALUES
(1, 1),
(2, 2),
(3, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `distribucion_presupuesto`
--

CREATE TABLE `distribucion_presupuesto` (
  `id` int(11) NOT NULL,
  `presupuesto_padre_id` int(11) NOT NULL,
  `proyecto_hijo_id` int(11) NOT NULL,
  `monto_asignado` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `distribucion_presupuesto`
--

INSERT INTO `distribucion_presupuesto` (`id`, `presupuesto_padre_id`, `proyecto_hijo_id`, `monto_asignado`) VALUES
(3, 2, 4, '5000000.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ejecucion_presupuesto`
--

CREATE TABLE `ejecucion_presupuesto` (
  `id` int(11) NOT NULL,
  `presupuesto_id` int(11) NOT NULL,
  `anio` int(11) NOT NULL,
  `monto_planeado` decimal(15,2) DEFAULT NULL,
  `monto_ejecutado` decimal(15,2) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ejecucion_presupuesto`
--

INSERT INTO `ejecucion_presupuesto` (`id`, `presupuesto_id`, `anio`, `monto_planeado`, `monto_ejecutado`, `observaciones`) VALUES
(2, 2, 2025, '20000000.00', '18000000.00', NULL),
(3, 3, 2025, '15000000.00', '0.00', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entregable`
--

CREATE TABLE `entregable` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin_prevista` date DEFAULT NULL,
  `fecha_modificacion` date DEFAULT NULL,
  `fecha_finalizacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entregable`
--

INSERT INTO `entregable` (`id`, `codigo`, `titulo`, `descripcion`, `fecha_inicio`, `fecha_fin_prevista`, `fecha_modificacion`, `fecha_finalizacion`) VALUES
(1, 'E-001', 'Módulo de Integración de Datos', 'Submódulo que conecta sistemas académicos', '2025-03-20', '2025-06-30', NULL, NULL),
(2, 'E-002', 'Módulo de Seguridad', 'Autenticación y autorización en el sistema', '2025-04-01', '2025-08-15', NULL, NULL),
(3, 'E-003', 'Informe de Evaluación', 'Documento de análisis de resultados', '2025-05-01', '2025-07-31', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`id`, `nombre`, `descripcion`) VALUES
(1, 'En ejecución', 'Proyecto en curso'),
(2, 'Finalizado', 'Proyecto completado'),
(3, 'Pendiente', 'Proyecto aún no iniciado'),
(4, 'Suspendido', 'Proyecto detenido temporalmente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_proyecto`
--

CREATE TABLE `estado_proyecto` (
  `id_proyecto` int(11) NOT NULL,
  `id_estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado_proyecto`
--

INSERT INTO `estado_proyecto` (`id_proyecto`, `id_estado`) VALUES
(2, 1),
(3, 3),
(4, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `meta_estrategica`
--

CREATE TABLE `meta_estrategica` (
  `id` int(11) NOT NULL,
  `id_obj` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `meta_estrategica`
--

INSERT INTO `meta_estrategica` (`id`, `id_obj`, `titulo`, `descripcion`) VALUES
(1, 1, 'Implementar plataforma de datos centralizada', 'Plataforma transversal de analítica'),
(2, 2, 'Elevar la tasa de graduación en 10%', 'Apoyo académico integral'),
(3, 3, 'Reducir consumo energético 15%', 'Implementación de tecnologías verdes');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `meta_proyecto`
--

CREATE TABLE `meta_proyecto` (
  `id_meta` int(11) NOT NULL,
  `id_proyecto` int(11) NOT NULL,
  `fecha_asociacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `meta_proyecto`
--

INSERT INTO `meta_proyecto` (`id_meta`, `id_proyecto`, `fecha_asociacion`) VALUES
(2, 2, '2025-05-01'),
(3, 3, '2025-06-01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `objetivo_estrategico`
--

CREATE TABLE `objetivo_estrategico` (
  `id` int(11) NOT NULL,
  `id_var` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `objetivo_estrategico`
--

INSERT INTO `objetivo_estrategico` (`id`, `id_var`, `titulo`, `descripcion`) VALUES
(1, 1, 'Fomentar el uso de tecnologías emergentes', 'Adopción institucional'),
(2, 2, 'Mejorar el rendimiento académico', 'Estrategias de acompañamiento estudiantil'),
(3, 3, 'Reducir huella ecológica', 'Acciones sostenibles en la universidad');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuesto`
--

CREATE TABLE `presupuesto` (
  `id` int(11) NOT NULL,
  `id_proyecto` int(11) NOT NULL,
  `monto_solicitado` decimal(15,2) NOT NULL,
  `estado` enum('Pendiente','Aprobado','Rechazado') NOT NULL DEFAULT 'Pendiente',
  `monto_aprobado` decimal(15,2) DEFAULT NULL,
  `periodo_anio` int(11) DEFAULT NULL,
  `fecha_solicitud` date DEFAULT NULL,
  `fecha_aprobacion` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `presupuesto`
--

INSERT INTO `presupuesto` (`id`, `id_proyecto`, `monto_solicitado`, `estado`, `monto_aprobado`, `periodo_anio`, `fecha_solicitud`, `fecha_aprobacion`, `observaciones`) VALUES
(2, 2, '20000000.00', 'Aprobado', NULL, 2025, '2025-02-10', NULL, NULL),
(3, 3, '15000000.00', 'Rechazado', NULL, 2025, '2025-03-01', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id` int(11) NOT NULL,
  `id_tipo_producto` int(11) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin_prevista` date DEFAULT NULL,
  `fecha_modificacion` date DEFAULT NULL,
  `fecha_finalizacion` date DEFAULT NULL,
  `ruta_logo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id`, `id_tipo_producto`, `codigo`, `titulo`, `descripcion`, `fecha_inicio`, `fecha_fin_prevista`, `fecha_modificacion`, `fecha_finalizacion`, `ruta_logo`) VALUES
(1, 1, 'P-001', 'Plataforma de Analítica de Datos', 'Sistema web para consulta de reportes institucionales', NULL, NULL, NULL, NULL, NULL),
(2, 2, 'P-002', 'Servidor de Datos', 'Servidor físico de almacenamiento institucional', NULL, NULL, NULL, NULL, NULL),
(3, 3, 'P-003', 'Servicio de Capacitación', 'Entrenamiento en uso de sistemas', NULL, NULL, NULL, NULL, NULL),
(4, 4, 'P-004', 'Manual de Usuario', 'Documento con guías técnicas', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_entregable`
--

CREATE TABLE `producto_entregable` (
  `id_producto` int(11) NOT NULL,
  `id_entregable` int(11) NOT NULL,
  `fecha_asociacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_entregable`
--

INSERT INTO `producto_entregable` (`id_producto`, `id_entregable`, `fecha_asociacion`) VALUES
(1, 1, '2025-03-21'),
(1, 2, '2025-04-05'),
(3, 3, '2025-05-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto`
--

CREATE TABLE `proyecto` (
  `id` int(11) NOT NULL,
  `id_proyecto_padre` int(11) DEFAULT NULL,
  `id_responsable` int(11) NOT NULL,
  `id_tipo_proyecto` int(11) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin_prevista` date DEFAULT NULL,
  `fecha_modificacion` date DEFAULT NULL,
  `fecha_finalizacion` date DEFAULT NULL,
  `ruta_logo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proyecto`
--

INSERT INTO `proyecto` (`id`, `id_proyecto_padre`, `id_responsable`, `id_tipo_proyecto`, `codigo`, `titulo`, `descripcion`, `fecha_inicio`, `fecha_fin_prevista`, `fecha_modificacion`, `fecha_finalizacion`, `ruta_logo`) VALUES
(2, NULL, 2, 1, 'PE-001-M1', 'Diseño de la Arquitectura de Datos', 'Definir la estructura de datos para integración académica', '2025-01-01', '2025-07-30', NULL, NULL, NULL),
(3, NULL, 3, 1, 'PE-001-M23', 'Desarrollo del Dashboard Académico', 'Construcción de tablero de control académico', '2025-08-01', '2026-02-28', NULL, NULL, NULL),
(4, NULL, 4, 2, 'PO-001', 'Modernización de Bibliotecas', 'Renovación de infraestructura bibliotecaria', '2025-01-10', '2025-12-31', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto_producto`
--

CREATE TABLE `proyecto_producto` (
  `id_proyecto` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `fecha_asociacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proyecto_producto`
--

INSERT INTO `proyecto_producto` (`id_proyecto`, `id_producto`, `fecha_asociacion`) VALUES
(2, 3, '2025-04-01'),
(3, 4, '2025-08-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `responsable`
--

CREATE TABLE `responsable` (
  `id` int(11) NOT NULL,
  `id_tipo_responsable` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `responsable`
--

INSERT INTO `responsable` (`id`, `id_tipo_responsable`, `id_usuario`, `nombre`) VALUES
(1, 1, 1, 'Laura Gómez'),
(2, 2, 2, 'Carlos Ramírez'),
(3, 2, 3, 'Ana Torres'),
(4, 3, 4, 'Mario López'),
(5, 4, 5, 'Sofía Méndez');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `responsable_entregable`
--

CREATE TABLE `responsable_entregable` (
  `id_responsable` int(11) NOT NULL,
  `id_entregable` int(11) NOT NULL,
  `fecha_asociacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `responsable_entregable`
--

INSERT INTO `responsable_entregable` (`id_responsable`, `id_entregable`, `fecha_asociacion`) VALUES
(2, 1, '2025-03-22'),
(3, 2, '2025-04-10'),
(4, 3, '2025-05-15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_producto`
--

CREATE TABLE `tipo_producto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_producto`
--

INSERT INTO `tipo_producto` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Software', 'Aplicaciones o sistemas desarrollados'),
(2, 'Hardware', 'Equipos físicos relacionados'),
(3, 'Servicio', 'Servicios asociados a proyectos'),
(4, 'Documento', 'Informes y manuales técnicos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_proyecto`
--

CREATE TABLE `tipo_proyecto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_proyecto`
--

INSERT INTO `tipo_proyecto` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Estratégico', 'Proyectos de carácter transversal institucional'),
(2, 'Operativo', 'Proyectos internos de corto plazo'),
(3, 'Investigación', 'Proyectos académicos de investigación'),
(4, 'Infraestructura', 'Obras físicas o tecnológicas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_responsable`
--

CREATE TABLE `tipo_responsable` (
  `id` int(11) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_responsable`
--

INSERT INTO `tipo_responsable` (`id`, `titulo`, `descripcion`) VALUES
(1, 'Gerente de Proyecto', 'Responsable de proyectos estratégicos'),
(2, 'Líder de Microproyecto', 'Responsable de microproyectos'),
(3, 'Miembro del Equipo', 'Participante del proyecto'),
(4, 'Asesor', 'Consultor externo'),
(5, 'Coordinador', 'Responsable de coordinación general');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `ruta_avatar` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `email`, `contrasena`, `ruta_avatar`, `activo`) VALUES
(1, 'laura.gomez@uni.edu', 'hash123', NULL, 1),
(2, 'carlos.ramirez@uni.edu', 'hash456', NULL, 1),
(3, 'ana.torres@uni.edu', 'hash789', NULL, 1),
(4, 'mario.lopez@uni.edu', 'hash000', NULL, 1),
(5, 'sofia.mendez@uni.edu', 'hash111', NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `variable_estrategica`
--

CREATE TABLE `variable_estrategica` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `variable_estrategica`
--

INSERT INTO `variable_estrategica` (`id`, `titulo`, `descripcion`) VALUES
(1, 'Innovación', 'Promoción de tecnologías emergentes'),
(2, 'Calidad Académica', 'Mejora continua de procesos educativos'),
(3, 'Sostenibilidad', 'Uso eficiente de recursos'),
(4, 'Transformación Digital', 'Digitalización de procesos administrativos');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividad`
--
ALTER TABLE `actividad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_actividad_id_entregable` (`id_entregable`);

--
-- Indices de la tabla `archivo`
--
ALTER TABLE `archivo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_archivo_id_usuario` (`id_usuario`);

--
-- Indices de la tabla `archivo_entregable`
--
ALTER TABLE `archivo_entregable`
  ADD PRIMARY KEY (`id_archivo`,`id_entregable`),
  ADD KEY `idx_archivo_entregable_id_entregable` (`id_entregable`);

--
-- Indices de la tabla `distribucion_presupuesto`
--
ALTER TABLE `distribucion_presupuesto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_distribucion_presupuesto_padre` (`presupuesto_padre_id`),
  ADD KEY `idx_distribucion_proyecto_hijo` (`proyecto_hijo_id`);

--
-- Indices de la tabla `ejecucion_presupuesto`
--
ALTER TABLE `ejecucion_presupuesto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ejecucion_presupuesto_id` (`presupuesto_id`);

--
-- Indices de la tabla `entregable`
--
ALTER TABLE `entregable`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_estado_nombre` (`nombre`);

--
-- Indices de la tabla `estado_proyecto`
--
ALTER TABLE `estado_proyecto`
  ADD PRIMARY KEY (`id_proyecto`),
  ADD KEY `idx_estado_proyecto_id_estado` (`id_estado`);

--
-- Indices de la tabla `meta_estrategica`
--
ALTER TABLE `meta_estrategica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_meta_id_obj` (`id_obj`);

--
-- Indices de la tabla `meta_proyecto`
--
ALTER TABLE `meta_proyecto`
  ADD PRIMARY KEY (`id_meta`,`id_proyecto`),
  ADD KEY `idx_meta_proyecto_id_proyecto` (`id_proyecto`);

--
-- Indices de la tabla `objetivo_estrategico`
--
ALTER TABLE `objetivo_estrategico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_objetivo_id_var` (`id_var`);

--
-- Indices de la tabla `presupuesto`
--
ALTER TABLE `presupuesto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_presupuesto_id_proyecto` (`id_proyecto`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_producto_id_tipo_producto` (`id_tipo_producto`);

--
-- Indices de la tabla `producto_entregable`
--
ALTER TABLE `producto_entregable`
  ADD PRIMARY KEY (`id_producto`,`id_entregable`),
  ADD KEY `idx_producto_entregable_id_producto` (`id_producto`),
  ADD KEY `idx_producto_entregable_id_entregable` (`id_entregable`);

--
-- Indices de la tabla `proyecto`
--
ALTER TABLE `proyecto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_proyecto_id_responsable` (`id_responsable`),
  ADD KEY `idx_proyecto_id_tipo_proyecto` (`id_tipo_proyecto`),
  ADD KEY `idx_proyecto_id_proyecto_padre` (`id_proyecto_padre`);

--
-- Indices de la tabla `proyecto_producto`
--
ALTER TABLE `proyecto_producto`
  ADD PRIMARY KEY (`id_proyecto`,`id_producto`),
  ADD KEY `idx_proyecto_producto_id_producto` (`id_producto`);

--
-- Indices de la tabla `responsable`
--
ALTER TABLE `responsable`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_responsable_id_tipo_responsable` (`id_tipo_responsable`),
  ADD KEY `idx_responsable_id_usuario` (`id_usuario`);

--
-- Indices de la tabla `responsable_entregable`
--
ALTER TABLE `responsable_entregable`
  ADD PRIMARY KEY (`id_responsable`,`id_entregable`),
  ADD KEY `idx_responsable_entregable_id_responsable` (`id_responsable`),
  ADD KEY `idx_responsable_entregable_id_entregable` (`id_entregable`);

--
-- Indices de la tabla `tipo_producto`
--
ALTER TABLE `tipo_producto`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tipo_producto_nombre` (`nombre`);

--
-- Indices de la tabla `tipo_proyecto`
--
ALTER TABLE `tipo_proyecto`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tipo_proyecto_nombre` (`nombre`);

--
-- Indices de la tabla `tipo_responsable`
--
ALTER TABLE `tipo_responsable`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tipo_responsable_titulo` (`titulo`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `variable_estrategica`
--
ALTER TABLE `variable_estrategica`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actividad`
--
ALTER TABLE `actividad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `archivo`
--
ALTER TABLE `archivo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `distribucion_presupuesto`
--
ALTER TABLE `distribucion_presupuesto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ejecucion_presupuesto`
--
ALTER TABLE `ejecucion_presupuesto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `entregable`
--
ALTER TABLE `entregable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `meta_estrategica`
--
ALTER TABLE `meta_estrategica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `objetivo_estrategico`
--
ALTER TABLE `objetivo_estrategico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `presupuesto`
--
ALTER TABLE `presupuesto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `proyecto`
--
ALTER TABLE `proyecto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `responsable`
--
ALTER TABLE `responsable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipo_producto`
--
ALTER TABLE `tipo_producto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipo_proyecto`
--
ALTER TABLE `tipo_proyecto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipo_responsable`
--
ALTER TABLE `tipo_responsable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `variable_estrategica`
--
ALTER TABLE `variable_estrategica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `archivo`
--
ALTER TABLE `archivo`
  ADD CONSTRAINT `fk_arch_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `archivo_entregable`
--
ALTER TABLE `archivo_entregable`
  ADD CONSTRAINT `fk_ae_arch` FOREIGN KEY (`id_archivo`) REFERENCES `archivo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ae_entr` FOREIGN KEY (`id_entregable`) REFERENCES `entregable` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `distribucion_presupuesto`
--
ALTER TABLE `distribucion_presupuesto`
  ADD CONSTRAINT `fk_dp_hijo` FOREIGN KEY (`proyecto_hijo_id`) REFERENCES `proyecto` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dp_padre` FOREIGN KEY (`presupuesto_padre_id`) REFERENCES `presupuesto` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ejecucion_presupuesto`
--
ALTER TABLE `ejecucion_presupuesto`
  ADD CONSTRAINT `fk_ep_pres` FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuesto` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `estado_proyecto`
--
ALTER TABLE `estado_proyecto`
  ADD CONSTRAINT `fk_estproy_estado` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id`),
  ADD CONSTRAINT `fk_estproy_proy` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `meta_estrategica`
--
ALTER TABLE `meta_estrategica`
  ADD CONSTRAINT `fk_meta_obj` FOREIGN KEY (`id_obj`) REFERENCES `objetivo_estrategico` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `meta_proyecto`
--
ALTER TABLE `meta_proyecto`
  ADD CONSTRAINT `fk_mp_meta` FOREIGN KEY (`id_meta`) REFERENCES `meta_estrategica` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mp_proy` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `objetivo_estrategico`
--
ALTER TABLE `objetivo_estrategico`
  ADD CONSTRAINT `fk_obj_var` FOREIGN KEY (`id_var`) REFERENCES `variable_estrategica` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `presupuesto`
--
ALTER TABLE `presupuesto`
  ADD CONSTRAINT `fk_pres_proy` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `fk_prod_tipo` FOREIGN KEY (`id_tipo_producto`) REFERENCES `tipo_producto` (`id`);

--
-- Filtros para la tabla `producto_entregable`
--
ALTER TABLE `producto_entregable`
  ADD CONSTRAINT `fk_pe_entr` FOREIGN KEY (`id_entregable`) REFERENCES `entregable` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pe_prod` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proyecto`
--
ALTER TABLE `proyecto`
  ADD CONSTRAINT `fk_proy_padre` FOREIGN KEY (`id_proyecto_padre`) REFERENCES `proyecto` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_proy_resp` FOREIGN KEY (`id_responsable`) REFERENCES `responsable` (`id`),
  ADD CONSTRAINT `fk_proy_tipo` FOREIGN KEY (`id_tipo_proyecto`) REFERENCES `tipo_proyecto` (`id`);

--
-- Filtros para la tabla `proyecto_producto`
--
ALTER TABLE `proyecto_producto`
  ADD CONSTRAINT `fk_pp_prod` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pp_proy` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `responsable`
--
ALTER TABLE `responsable`
  ADD CONSTRAINT `fk_resp_tipo` FOREIGN KEY (`id_tipo_responsable`) REFERENCES `tipo_responsable` (`id`),
  ADD CONSTRAINT `fk_resp_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `responsable_entregable`
--
ALTER TABLE `responsable_entregable`
  ADD CONSTRAINT `fk_re_entr` FOREIGN KEY (`id_entregable`) REFERENCES `entregable` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_re_resp` FOREIGN KEY (`id_responsable`) REFERENCES `responsable` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
