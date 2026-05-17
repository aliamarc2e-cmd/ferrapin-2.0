CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS productos (
    id_producto INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    descripcion TEXT,
    precio REAL NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    imagen TEXT DEFAULT 'default.png',
    categoria_id INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id_categoria) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    rol TEXT NOT NULL DEFAULT 'cliente' CHECK(rol IN ('cliente', 'admin')),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pedidos (
    id_pedido INTEGER PRIMARY KEY AUTOINCREMENT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    usuario_id INTEGER NOT NULL,
    estado TEXT NOT NULL DEFAULT 'pendiente' CHECK(estado IN ('pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado')),
    total REAL NOT NULL DEFAULT 0,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS detalle_pedido (
    id_detalle INTEGER PRIMARY KEY AUTOINCREMENT,
    pedido_id INTEGER NOT NULL,
    producto_id INTEGER NOT NULL,
    cantidad INTEGER NOT NULL,
    precio REAL NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id_producto) ON DELETE CASCADE
);

INSERT OR IGNORE INTO categorias (id_categoria, nombre) VALUES
(1, 'Pinturas'),
(2, 'Herramientas'),
(3, 'Sistemas Constructivos'),
(4, 'Accesorios');

INSERT OR IGNORE INTO productos (id_producto, nombre, descripcion, precio, stock, categoria_id, imagen) VALUES
(1, 'Pintura blanca mate 10L', 'Pintura plástica mate de secado rápido. Ideal para interiores.', 25.99, 50, 1, 'pintura_blanca.jpg'),
(2, 'Esmalte sintético brillante 5L', 'Esmalte sintético de alta resistencia para exteriores.', 32.50, 30, 1, 'esmalte_sintetico.jpg'),
(3, 'Martillo de uña 500g', 'Martillo de acero forjado con mango de madera y fibra.', 14.99, 100, 2, 'martillo.jpg'),
(4, 'Taladro percutor 800W', 'Taladro eléctrico con función de percusión, velocidad variable y 13mm.', 89.99, 25, 2, 'taladro.jpg'),
(5, 'Juego de destornilladores 6pzas', 'Juego de 6 destornilladores con mangos ergonómicos y puntas imantadas.', 19.99, 75, 2, 'destornilladores.jpg'),
(6, 'Cemento Portland 25kg', 'Cemento de uso general para construcción, albañilería y reformas.', 7.50, 200, 3, 'cemento.jpg'),
(7, 'Ladrillo hueco doble', 'Ladrillo cerámico hueco 7x12x25cm para tabiques y divisiones.', 1.35, 1000, 3, 'ladrillo.jpg'),
(8, 'Cinta métrica 5m', 'Cinta métrica metálica con freno, gancho magnético y grip.', 9.99, 150, 4, 'cinta_metrica.jpg'),
(9, 'Guantes de trabajo talla M', 'Guantes antivibración con protección en palma y dedos.', 14.50, 80, 4, 'guantes.jpg'),
(10, 'Candado seguridad 40mm', 'Candado de acero templado con arco cromado y llaves.', 9.99, 70, 4, 'candado.jpg');
