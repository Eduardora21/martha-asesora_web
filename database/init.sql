CREATE DATABASE IF NOT EXISTS sovinic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sovinic_db;

-- Tabla para el acceso de Martha Cecilia al panel de gestión
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla principal de propiedades
CREATE TABLE IF NOT EXISTS propiedades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    tipo_propiedad ENUM('Casa', 'Terreno', 'Comercial') NOT NULL DEFAULT 'Casa',
    operacion ENUM('Venta', 'Alquiler') NOT NULL DEFAULT 'Venta',
    ubicacion VARCHAR(160) NOT NULL,
    precio DECIMAL(12, 2) NOT NULL,
    moneda VARCHAR(10) NOT NULL DEFAULT 'US$',
    area_construccion VARCHAR(60) DEFAULT NULL,
    area_terreno VARCHAR(60) DEFAULT NULL,
    habitaciones INT DEFAULT NULL,
    banos INT DEFAULT NULL,
    resumen VARCHAR(255) DEFAULT NULL,
    descripcion TEXT NOT NULL,
    notas_importantes VARCHAR(255) DEFAULT NULL,
    forma_pago VARCHAR(160) DEFAULT 'Consultar opciones de pago',
    imagen_principal VARCHAR(255) DEFAULT 'assets/img/placeholder.jpg',
    estado ENUM('Disponible', 'Vendida', 'Alquilada', 'Pausada') NOT NULL DEFAULT 'Disponible',
    destacada TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla para galería adicional de cada propiedad
CREATE TABLE IF NOT EXISTS propiedad_imagenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    propiedad_id INT NOT NULL,
    ruta_imagen VARCHAR(255) NOT NULL,
    orden INT NOT NULL DEFAULT 0,
    FOREIGN KEY (propiedad_id) REFERENCES propiedades(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Propiedades iniciales de Martha Cecilia
INSERT INTO propiedades (
    titulo, slug, tipo_propiedad, operacion, ubicacion, precio, moneda,
    area_construccion, area_terreno, habitaciones, banos,
    resumen, descripcion, notas_importantes, forma_pago,
    imagen_principal, estado, destacada
) VALUES
(
    'Casa en Villa San Jacinto con terreno adicional',
    'casa-villa-san-jacinto-managua',
    'Casa',
    'Venta',
    'Villa San Jacinto, Managua',
    55000.00,
    'US$',
    '108 m²',
    '150 vrs² adicional',
    3,
    1,
    'Ambientes funcionales y terreno adicional ideal para ampliar o construir.',
    'Porche con acceso de gradas, pequeño jardín, sala, cocina funcional, espacio para comedor, habitación principal con espacio para clóset y baño privado, dos habitaciones secundarias y área de lavado. Terreno adicional ideal para ampliar, construir o aprovechar como patio.',
    'La propiedad no cuenta con garaje. Está ubicada sobre andén.',
    'Únicamente fondos propios. Pago de contado.',
    'assets/img/casa-villa-san-jacinto.jpg',
    'Disponible',
    1
),
(
    'Terreno comercial sobre la pista en Ticuantepe',
    'terreno-comercial-ticuantepe-pista',
    'Terreno',
    'Venta',
    'Ticuantepe, sobre la pista',
    230000.00,
    'US$',
    NULL,
    '7,500 vr²',
    NULL,
    NULL,
    'Ubicación estratégica con alta exposición comercial en Ticuantepe.',
    'Ideal para desarrollar plaza comercial, locales comerciales, centro de negocios, supermercado, tiendas o proyecto de inversión inmobiliaria.',
    NULL,
    'Consultar opciones de pago.',
    'assets/img/terreno-ticuantepe-7500.jpg',
    'Disponible',
    1
),
(
    'Terreno de 6 manzanas carretera Tipitapa–Masaya',
    'terreno-6-manzanas-tipitapa-masaya',
    'Terreno',
    'Venta',
    'Km 26, carretera Tipitapa–Masaya',
    240000.00,
    'US$',
    NULL,
    '6 manzanas',
    NULL,
    NULL,
    'Terreno amplio, mayormente plano y con gran potencial de desarrollo.',
    'Una excelente alternativa para proyectos agrícolas, desarrollo de infraestructura o inversión patrimonial en una zona de fácil acceso.',
    NULL,
    'Consultar opciones de pago.',
    'assets/img/terreno-tipitapa-6mz.jpg',
    'Disponible',
    0
),
(
    'Casa con amplio terreno cerca de Villa Fontana',
    'casa-amplio-terreno-san-isidro-cruz-verde',
    'Casa',
    'Venta',
    'San Isidro de la Cruz Verde, Managua',
    120000.00,
    'US$',
    '280 m²',
    '1,190 v²',
    3,
    2,
    'Amplia residencia con terraza y gran patio cerca de Villa Fontana.',
    'Casa de 280 m² de construcción en un terreno de 1,190 v². Cuenta con 3 habitaciones, 2 baños, terraza y amplio patio.',
    NULL,
    'Consultar opciones de pago.',
    'assets/img/casa-san-isidro-cruz-verde.jpg',
    'Disponible',
    1
);