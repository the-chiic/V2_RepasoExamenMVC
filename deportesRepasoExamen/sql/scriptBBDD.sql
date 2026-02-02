SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE IF NOT EXISTS DATABASE deportes;
USE deportes;

-- --------------------------------------------------------

-- Estructura de tabla para la tabla deportes
CREATE TABLE deportes (
    idDeporte tinyint unsigned AUTO_INCREMENT PRIMARY KEY,
    nombreDep varchar(15) NOT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;


-- Estructura de tabla para la tabla usuarios
CREATE TABLE usuarios (
    idUsuario smallint unsigned AUTO_INCREMENT PRIMARY KEY,
    nombreUsuario varchar(30) NOT NULL UNIQUE,
    apeNombre varchar(60) NOT NULL,
    password varchar(100) NOT NULL,
    correo varchar(60) NOT NULL,
    telefono char(9) NULL,
    perfil ENUM('c', 'u') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Estructura de tabla para la tabla usuarios_deportes
CREATE TABLE usuarios_deportes (
	idDeporte tinyint unsigned	NOT NULL,
	idUsuario smallint unsigned	NOT NULL,
	PRIMARY KEY (idDeporte, idUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


-- Inserciones a tabla deportes
INSERT INTO deportes(nombreDep) VALUES
    ('fútbol'),
    ('baloncesto'),
    ('padel'),
    ('tenis de mesa');

-- Inserciones a tabla usuarios
INSERT INTO usuarios (nombreUsuario, apeNombre, password, correo, telefono, perfil) VALUES
    ('coordinador', 'Coordinador Escuelas Deportivas', '123456', 'CoordED@evg.es',  '654321123','c'),
    ('usuario1', 'usuario 1 Escuelas Deportivas', '1234', 'usuario1@evg.es',  '667788991','u'),
    ('usuario2', 'usuario 2 Escuelas Deportivas', '1234', 'usuario2@evg.es',  NULL,'u'),
    ('usuario3', 'usuario 3 Escuelas Deportivas', '1234', 'usuario3@evg.es',  NULL,'u'),
    ('usuario4', 'usuario 4 Escuelas Deportivas', '1234', 'usuario4@evg.es',  NULL,'u');

-- Inserciones a tabla usuarios_deportes
INSERT INTO usuarios_deportes (idDeporte,idUsuario) VALUES
    (1,2),
    (3,2),
    (3,4),
    (1,5),
    (2,5),
    (3,5);