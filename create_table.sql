-- SQL to create the 'registros' table
CREATE DATABASE IF NOT EXISTS formulario_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE formulario_db;

CREATE TABLE IF NOT EXISTS registros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titular_nombre VARCHAR(100) NOT NULL,
  titular_apellidos VARCHAR(100) NOT NULL,
  titular_cc VARCHAR(20),
  titular_celular VARCHAR(20),
  titular_correo VARCHAR(100),

  -- Hora y programa de la ceremonia
  hora VARCHAR(10) DEFAULT NULL,
  programa VARCHAR(255) DEFAULT NULL,

  -- Invitado 1
  invitado1_nombre VARCHAR(100),
  invitado1_apellidos VARCHAR(100),
  invitado1_cc VARCHAR(20),
  invitado1_fecha_nacimiento DATE DEFAULT NULL,
  invitado1_fecha_expedicion DATE DEFAULT NULL,
  invitado1_discapacidad VARCHAR(3) DEFAULT NULL,

  -- Invitado 2
  invitado2_nombre VARCHAR(100),
  invitado2_apellidos VARCHAR(100),
  invitado2_cc VARCHAR(20),
  invitado2_fecha_nacimiento DATE DEFAULT NULL,
  invitado2_fecha_expedicion DATE DEFAULT NULL,
  invitado2_discapacidad VARCHAR(3) DEFAULT NULL,

  -- Invitado 3
  invitado3_nombre VARCHAR(100),
  invitado3_apellidos VARCHAR(100),
  invitado3_cc VARCHAR(20),
  invitado3_fecha_nacimiento DATE DEFAULT NULL,
  invitado3_fecha_expedicion DATE DEFAULT NULL,
  invitado3_discapacidad VARCHAR(3) DEFAULT NULL,

  discapacidad VARCHAR(2) DEFAULT 'no',
  discapacidad_cual VARCHAR(255),

  -- Contadores / flags
  arrived_count INT DEFAULT 0,
  es_especial TINYINT(1) DEFAULT 0,
  id_especial VARCHAR(50) DEFAULT NULL,

  fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Índices recomendados:
-- Index básico sobre cédula para búsquedas rápidas
CREATE INDEX IF NOT EXISTS idx_titular_cc ON registros (titular_cc);

-- Si quieres forzar unicidad de la cédula (evita registros duplicados), puedes activar la siguiente línea.
-- Atención: si ya existen cédulas duplicadas la creación fallará.
-- ALTER TABLE registros ADD UNIQUE INDEX unique_titular_cc (titular_cc);
