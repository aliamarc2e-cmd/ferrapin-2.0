CREATE DATABASE IF NOT EXISTS ferrapin20;
USE ferrapin20;

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    imagen VARCHAR(255) DEFAULT 'default.png',
    categoria_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id_categoria) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id_producto) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categorias (nombre) VALUES
('Pinturas'),
('Herramientas'),
('Sistemas Constructivos'),
('Accesorios'),
('Fontanería'),
('Electricidad');

INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id, imagen) VALUES
('Pintura blanca mate 10L', 'Pintura plástica mate para interiores. Color blanco. 10 litros.', 25.99, 50, 1, 'pintura-blanca.jpg'),
('Pintura esmalte satinado 5L', 'Esmalte satinado para exteriores. Alta durabilidad.', 32.50, 30, 1, 'esmalte-satinado.jpg'),
('Martillo de carpintero 500g', 'Martillo profesional con mango de madera y cabeza de acero.', 12.99, 100, 2, 'martillo.jpg'),
('Destornillador plano 6mm', 'Destornillador plano con punta magnética y mango ergonómico.', 5.99, 150, 2, 'destornillador.jpg'),
('Taladro eléctrico 800W', 'Taladro percutor con velocidad variable y mandril de 13mm.', 89.99, 20, 2, 'taladro.jpg'),
('Llave inglesa 12"', 'Llave ajustable en acero cromado con mango antideslizante.', 18.50, 45, 2, 'llave-inglesa.jpg'),
('Cemento Portland 25kg', 'Cemento gris de uso general para construcción.', 8.99, 200, 3, 'cemento.jpg'),
('Ladrillo hueco doble', 'Ladrillo cerámico hueco doble para tabiquería.', 0.45, 1000, 3, 'ladrillo.jpg'),
('Yeso de construcción 15kg', 'Yeso fino para enlucido de paredes y techos.', 6.50, 80, 3, 'yeso.jpg'),
('Cinta aislante negra 10m', 'Cinta aislante vinílica para trabajos eléctricos.', 2.99, 200, 4, 'cinta-aislante.jpg'),
('Bombilla LED 12W', 'Bombilla LED de 12W, luz blanca fría, casquillo E27.', 4.99, 300, 4, 'bombilla-led.jpg'),
('Tubo PVC 110mm 2m', 'Tubo de PVC sanitario de 110mm de diámetro y 2 metros de largo.', 7.99, 60, 5, 'tubo-pvc.jpg'),
('Grifo monomando cocina', 'Grifo monomando cromado para cocina con caño giratorio.', 45.00, 25, 5, 'grifo-cocina.jpg'),
('Cable eléctrico 2.5mm 10m', 'Cable de cobre flexible de 2.5mm para instalaciones eléctricas.', 12.50, 80, 6, 'cable-electrico.jpg'),
('Interruptor sencillo', 'Interruptor de luz empotrable blanco con marco.', 3.50, 500, 6, 'interruptor.jpg');

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin Ferrapin', 'admin@ferrapin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Cliente Demo', 'cliente@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente');
