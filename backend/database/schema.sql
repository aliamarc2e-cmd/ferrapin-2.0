
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    imagen VARCHAR(255) DEFAULT 'default.png',
    categoria_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id_categoria) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT NOT NULL,
    estado ENUM('pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id_producto) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categorias (nombre) VALUES
('Pinturas'),
('Herramientas'),
('Sistemas Constructivos'),
('Accesorios');

INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id, imagen) VALUES
('Pintura blanca mate 10L', 'Pintura plástica mate de secado rápido. Ideal para interiores.', 25.99, 50, 1, 'pintura_blanca.jpg'),
('Esmalte sintético brillante 5L', 'Esmalte sintético de alta resistencia para exteriores.', 32.50, 30, 1, 'esmalte_sintetico.jpg'),
('Martillo de uña 500g', 'Martillo de acero forjado con mango de madera y fibra.', 14.99, 100, 2, 'martillo.jpg'),
('Taladro percutor 800W', 'Taladro eléctrico con función de percusión, velocidad variable y 13mm.', 89.99, 25, 2, 'taladro.jpg'),
('Juego de destornilladores 6pzas', 'Juego de 6 destornilladores con mangos ergonómicos y puntas imantadas.', 19.99, 75, 2, 'destornilladores.jpg'),
('Cemento Portland 25kg', 'Cemento de uso general para construcción, albañilería y reformas.', 7.50, 200, 3, 'cemento.jpg'),
('Ladrillo hueco doble', 'Ladrillo cerámico hueco 7x12x25cm para tabiques y divisiones.', 1.35, 1000, 3, 'ladrillo.jpg'),
('Cinta métrica 5m', 'Cinta métrica metálica con freno, gancho magnético y grip.', 9.99, 150, 4, 'cinta_metrica.jpg'),
('Guantes de trabajo talla M', 'Guantes antivibración con protección en palma y dedos.', 14.50, 80, 4, 'guantes.jpg'),
('Candado seguridad 40mm', 'Candado de acero templado con arco cromado y llaves.', 9.99, 70, 4, 'candado.jpg');

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin Ferrapin', 'admin@ferrapin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
