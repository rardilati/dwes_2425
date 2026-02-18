DROP DATABASE IF EXISTS Geslibros;
CREATE DATABASE  IF NOT EXISTS Geslibros;
USE Geslibros;

DROP TABLE IF EXISTS generos;
CREATE TABLE IF NOT EXISTS generos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tema VARCHAR(30),
    
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO generos (id, tema) VALUES
(1, 'Informática'),
(2, 'Matemáticas'),
(3, 'Novela'),
(4, 'Viajes'),
(5, 'Belleza'),
(6, 'Deportes'),
(7, 'Astronomía'),
(8, 'Música'),
(9, 'Ciencia'),
(10, 'Idiomas'),
(11, 'Salud');

DROP TABLE IF EXISTS provincias;
CREATE TABLE provincias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    provincia VARCHAR(40),
    
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO Provincias (id, provincia) VALUES 
(1, 'Álava'),
(2, 'Albacete'),
(3, 'Alicante'),
(4, 'Almería'),
(5, 'Ávila'),
(6, 'Badajoz'),
(7, 'Baleares (Illes)'),
(8, 'Barcelona'),
(9, 'Burgos'),
(10, 'Cáceres'),
(11, 'Cádiz'),
(12, 'Castellón'),
(13, 'Ciudad Real'),
(14, 'Córdoba'),
(15, 'A Coruña'),
(16, 'Cuenca'),
(17, 'Girona'),
(18, 'Granada'),
(19, 'Guadalajara'),
(20, 'Guipúzcoa'),
(21, 'Huelva'),
(22, 'Huesca'),
(23, 'Jaén'),
(24, 'León'),
(25, 'Lleida'),
(26, 'La Rioja'),
(27, 'Lugo'),
(28, 'Madrid'),
(29, 'Málaga'),
(30, 'Murcia'),
(31, 'Navarra'),
(32, 'Ourense'),
(33, 'Asturias'),
(34, 'Palencia'),
(35, 'Las Palmas'),
(36, 'Pontevedra'),
(37, 'Salamanca'),
(38, 'Santa Cruz de Tenerife'),
(39, 'Cantabria'),
(40, 'Segovia'),
(41, 'Sevilla'),
(42, 'Soria'),
(43, 'Tarragona'),
(44, 'Teruel'),
(45, 'Toledo'),
(46, 'Valencia'),
(47, 'Valladolid'),
(48, 'Vizcaya'),
(49, 'Zamora'),
(50, 'Zaragoza'),
(51, 'Ceuta'),
(52, 'Melilla');
 
 DROP TABLE IF EXISTS editoriales;
CREATE TABLE IF NOT EXISTS editoriales (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30),
    direccion VARCHAR(50),
    poblacion VARCHAR(25),
    provincia_id INT,
    c_postal CHAR(5),
    nif CHAR(9) UNIQUE,
    telefono CHAR(9),
    movil CHAR(9) UNIQUE,
    email VARCHAR(40) UNIQUE,
    web VARCHAR(40) UNIQUE,
    contacto VARCHAR(40),
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (provincia_id) REFERENCES provincias (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO Editoriales (id, nombre, direccion, poblacion, provincia_id, c_postal, nif, telefono, movil, email, web, contacto) VALUES
(1,'Ediciones Paraninfo S.A.','Avda. Filipinas, 50, Bajo, Dcha. puerta A', 'Madrid',28,'28003','A81461477','902995240',NULL, NULL, 'http://www.paraninfo.es', 'Patricia García'),
(2,'MCGRAWHILL','C/ Basauri, 17, 1ª Planta','Aravaca',28,'28023','B28914323', '911803000',NULL, NULL, 'http://www.mcgraw-hill.es/', 'Raquel Huertas'),
(3,'RA-MA, S.A. Editorial y Publicaciones','Cl. Jarama, 3A Polígono Industrial IGARSA','Paracuellos de Jarama',28, '28860','M16584280', '916628139', '916628131','editorial@ra-ma.com','http://www.ra-ma.es/', 'Rocio García'),
(4,'Editorial Planeta, S.A.U.','Avda Diagonal 662-664','Barcelona',8,'08034','A08186249','934928978',NULL,'viajeros@geoplaneta.es','www.editorial.planeta.es','Roberto Rodríguez' ),
(5,'Alfaguara','Calle Torrelaguna, 60','Madrid',28,'28043','A0818624X','917449060','917449224','alfaguara@santillana.es','http://www.alfaguara.com/es/', 'Isidoro Moreno'),
(6, 'Anaya', 'Calle San Francisco, 30 A', 'Madrid', 28, '28014', 'A0012514C', '917458458', '963547852', 'info@anaya.es', 'www.anaya.com', 'Rosario Vázquez'),
(7, 'Santillana', 'Torero Romerito, 30 A', 'Sevilla', 21, '21014', 'A0012518R', '927459458', '963597852', 'info@santillana.es', 'www.santillana.com', 'Rocío Márquez');

--
-- Table structure for table Escritores
--

DROP TABLE IF EXISTS autores;
CREATE TABLE autores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80),
    nacionalidad VARCHAR(20),
    email VARCHAR(45) UNIQUE,
    fecha_nac DATETIME,
    fecha_def DATETIME,
    premios TEXT,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO Autores (id, nombre, nacionalidad, email, fecha_nac, fecha_def, premios) VALUES 
(1, 'Gabriel García Márquez', 'Méjico', 'garciamarquez@gmail.com', '1927/12/21', '2014/12/21', 'Planeta, Cervantes, Nobel' ),
(2, 'Oscar Wilde',   'Irlanda', 'oscarwilde@gmail.com', '1854/12/21', '1900/12/21', 'Nobel' ),
(3, 'Jorge Luís Borges', 'Argentina',  'jorgeluisborges@gmail.com', '1899/12/21', '1986/12/21', 'Nobel, Cervantes' ),
(4, 'Ernest Hemingway', 'Estados Unidos',  'ernesthemingway@gmail.com', '1899/12/21', '1961/12/21', 'Nobel, Cervantes' ),
(5, 'Pablo Neruda', 'Chile',  'pabloneruda@gmail.com', '1904/12/21', '1973/12/21', 'Nobel, Cervantes, Planeta' ),
(6, 'Federico García Lorca', 'España',  'federicogarcialorca@gmail.com', '1898/12/21', '1936/12/21', 'Cervantes' );

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS Clientes;
CREATE TABLE Clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(40),
    direccion VARCHAR(50),
    poblacion VARCHAR(50),
    c_postal CHAR(5),
    provincia_id INT,
    nif CHAR(9) UNIQUE,
    telefono CHAR(9),
    movil CHAR(9) UNIQUE,
    email VARCHAR(45) UNIQUE,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (Provincia_id)
        REFERENCES Provincias (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);


--
-- Dumping data for table `clientes`
--

INSERT INTO Clientes (id, nombre, direccion, poblacion, c_postal, provincia_id, nif, telefono, movil, email, create_at) VALUES 
(1,'CP Rio Tajo','C/Las Flores 23','Guadalajara','19003',19,'34343434L','949876655','949876655','cpriotajo@gmail.com','2011/03/24'),
(2,'IES Brianda de Mendoza','C/Hnos Fernández Galiano 6','Guadalajara','19004',19,'76767667F','949772211','949256376','brianda@correo.es','2011/03/20'),
(3,'Manuel Fernández','Avenida del Atance 24','Guadalajara','19008',19,'22234567E','94980009','949800090','manuel@correo.es','2011-2-28'),
(4,'Alicia Perez González','C/La Azucena 123','Talavera de La Reina','45678',45,'56564564J','925678090','','alicia@sucorreo.es','2011-05-21'),
(5,'Academia Central','C/Espliego 25, Polig Industrial Balconcillo','Azuqueca de Henares','19008',19,'23124234G','949008866','949008866','academia@central.es','2011-07-12'),
(6, 'Ayuntamiento de Ubrique', 'La Plaza, 1', 'Ubrique', '11600', 11, 'E2333213R', '956461290', '956463230', 'info@aytoubrique.es', '2012-08-11'),
(7, 'IES Ntra. Sra. Los Remedios', 'Avd. Herrera Oria, s/n', 'Ubrique', '11600', 11, 'E1212121R', '956461293', '956847841', 'info@ieslosremedios.org', '2013-08-10'),
(9, 'Librería Sierra Nevada', 'Avd. España, 20', 'Ubrique', '11600', 11, 'E1218121T', '956461200', '956847800', 'info@sierrablanca.org', '2017-05-13');


--
-- Table structure for table `libros`
--

DROP TABLE IF EXISTS libros;

CREATE TABLE libros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(80) NOT NULL,
    precio DECIMAL(10 , 2 ) DEFAULT '0.00',
    stock INT UNSIGNED DEFAULT '0',
    fecha_edicion DATE,
    isbn CHAR(13) UNIQUE,
    autor_id INT UNSIGNED,
    editorial_id INT UNSIGNED,
    generos_id varchar(255),
    
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (Editorial_id)
        REFERENCES Editoriales (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
	FOREIGN KEY (Autor_id)
        REFERENCES Autores (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

--
-- Dumping data for table `libros`
--

INSERT INTO Libros (id, titulo, precio, stock, fecha_edicion, isbn, autor_id, editorial_id, generos_id) VALUES 
(1,'Operaciones Bases de Datos',20.00,16,'2011-05-10', '1231233211234', 1, 3, '3,5,7,9'),
(2, 'Cien Años de Soledad', 25.99, 12, '1967-06-05', '9780307474728', 1, 1, '3,9'),
(3, 'El Retrato de Dorian Gray', 15.49, 8, '1890-07-01', '9780141439570', 2, 2, '3,8'),
(4, 'Ficciones', 18.00, 5, '1944-01-01', '9788467032012', 3, 3, '9,7'),
(5, 'El Viejo y el Mar', 20.00, 10, '1952-09-01', '9780684801223', 4, 4, '3,5'),
(6, 'Veinte Poemas de Amor y una Canción Desesperada', 14.99, 20, '1924-06-01', '9788472232697', 5, 5, '9,8'),
(7, 'La Casa de Bernarda Alba', 12.50, 18, '1936-01-01', '9788491220140', 6, 6, '3,7'),
(8, 'Crónicas de una Muerte Anunciada', 19.90, 6, '1981-01-01', '9780307387143', 1, 1, '3,9'),
(9, 'El Aleph', 21.00, 9, '1949-01-01', '9788467032357', 3, 3, '7,9'),
(10, 'Por Quién Doblan las Campanas', 22.99, 4, '1940-01-01', '9780684803357', 4, 4, '9,3'),
(11, 'Confieso que He Vivido', 24.50, 7, '1974-01-01', '9788432239467', 5, 5, '8,9'),
(12, 'El Principito', 12.99, 25, '1943-04-06', '9780156012195', 4, 4, '5,0'),
(13, 'La Sombra del Viento', 22.50, 15, '2001-06-17', '9788408062291', 2, 2, '4,8'),
(14, 'Rayuela', 18.75, 13, '1963-06-28', '9788437608003', 3, 3, '4,7'),
(15, 'El Alquimista', 16.00, 9, '1988-04-01', '9780062315007', 4, 4, '4,5'),
(16, '1984', 20.99, 10, '1949-06-08', '9780451524935', 5, 5, '4,6'),
(17, 'Fahrenheit 451', 17.49, 8, '1953-10-19', '9781451673319', 6, 6, '4,3'),
(18, 'El Gran Gatsby', 14.50, 12, '1925-04-10', '9780743273565', 1, 1, '4,7'),
(19, 'Orgullo y Prejuicio', 19.00, 20, '1813-01-28', '9780141439518', 2, 2, '4,9'),
(20, 'Don Quijote Mancha', 21.75, 25, '1605-01-16', '9788420463305', 3, 3, '5,0'),
(21, 'Matar a un Ruiseñor', 23.00, 18, '1960-07-11', '9780061120084', 4, 4, '4,8'),
(22, 'Crimen y Castigo', 26.50, 11, '1866-01-01', '9780140449136', 5, 5, '4,6'),
(23, 'La Metamorfosis', 13.00, 16, '1915-01-01', '9780140443288', 6, 6, '4,2'),
(24, 'La Peste', 19.99, 14, '1947-06-10', '9780679753335', 1, 1, '4,4'),
(25, 'Los Miserables', 30.00, 17, '1862-01-01', '9780451419439', 2, 2, '4,9'),
(26, 'Busca del Tiempo Perdido', 32.00, 6, '1913-01-01', '9780812981296', 3, 3, '4,1'),
(27, 'Mujer bella', 18.20, 22, '1994-05-10', '9788430603970', 4, 4, '4,3'),
(28, 'El Código Da Vinci', 24.99, 17, '2003-03-18', '9780307474338', 2, 2, '4,4'),
(29, 'La Odisea', 15.00, 22, '800-01-01', '9780140268867', 3, 3, '4,7'),
(30, 'La Divina Comedia', 19.75, 11, '1320-01-01', '9780486277864', 1, 1, '4,9'),
(31, 'El Nombre de la Rosa', 18.50, 14, '1980-01-01', '9780156001311', 3, 3, '4,7'),
(32, 'Cien años de soledad', 21.50, 20, '1967-05-30', '9701107474728', 2, 2, '4,8'),
(33, 'Quijote de la Mancha', 22.99, 18, '1605-01-16', '9788420412147', 1, 1, '4,9'),
(34, 'Crimen y castigo', 17.25, 15, '1866-01-01', '9780143107637', 3, 3, '4,8'),
(35, '1984', 14.99, 25, '1949-06-08', '9780451539245', 2, 2, '4,6'),
(36, 'Matar a un ruiseñor', 16.75, 19, '1960-07-11', '9780116620084', 2, 2, '4,9'),
(37, 'Orgullo y prejuicio', 18.00, 21, '1813-01-28', '9080141439510', 1, 1, '4,8'),
(38, 'Ulises', 20.50, 12, '1922-02-02', '9780679722762', 3, 3, '4,3'),
(39, 'Los miserables', 24.99, 10, '1862-01-01', '9784551419439', 1, 1, '4,8'),
(40, 'El retrato de Dorian Gray', 15.50, 17, '1890-07-01', '9780141442464', 3, 3, '4,7'),
(41, 'Fahrenheit 451', 14.75, 22, '1953-10-19', '9000451673319', 2, 2, '4,7'),
(42, 'El gran Gatsby', 13.99, 23, '1925-04-10', '9780743276535', 2, 2, '4,6'),
(43, 'Ana Karenina', 19.99, 14, '1877-01-01', '9780143035008', 3, 3, '4,8'),
(44, 'Hamlet', 11.50, 30, '1609-01-01', '9780486272784', 1, 1, '4,9'),
(45, 'Sherlock Holmes, aventuras', 17.99, 16, '1892-10-14', '9780451528018', 3, 3, '4,8'),
(46, 'Drácula', 16.25, 20, '1897-05-26', '9780486454012', 3, 3, '4,7'),
(47, 'Caso del Dr.Jekyll y Mr.Hyde', 14.99, 18, '1886-01-05', '9780486266882', 2, 2, '4,6'),
(48, 'La isla del tesoro', 15.50, 15, '1883-01-01', '9780486275594', 1, 1, '4,9'),
(49, 'La vuelta al mundo', 18.00, 12, '1873-01-01', '9788497646001', 3, 3, '4,8'),
(50, 'La guerra de los mundos', 19.99, 10, '1898-01-01', '9788497646002', 2, 2, '4,7'),
(51, 'La máquina del tiempo', 16.50, 14, '1895-01-01', '9788497646003', 1, 1, '4,6'),
(52, 'La isla misteriosa', 17.75, 13, '1874-01-01', '9788497646004', 3, 3, '4,5'),
(53, 'Viaje centro de la tierra', 18.99, 11, '1864-01-01', '9788497646005', 2, 2, '4,4'),
(54, 'Viaje submarino', 20.00, 9, '1870-01-01', '9788497646006', 1, 1, '4,3'),
(55, 'El mundo perdido', 21.50, 8, '1912-01-01', '9788497646007', 3, 3, '4,2'),
(56, 'La tierra hueca', 22.99, 7, '1914-01-01', '9788497646008', 2, 2, '4,1'),
(57, 'La isla del doctor Moreau', 24.50, 6, '1896-01-01', '9788497646009', 3, 3, '4,0'),
(58, 'El hombre invisible', 26.00, 5, '1897-01-01', '9788497646010', 1, 1, '4,9'),
(59, 'La máquina de los alimentos', 27.50, 4, '1899-01-01', '9788497646011', 3, 3, '4,8'),
(60, 'La guerra de los mundos', 29.00, 3, '1898-01-01', '9788497646012', 2, 2, '4,7'),
(61, 'La máquina del tiempo', 30.50, 2, '1895-01-01', '9788497646013', 1, 1, '4,6'),
(62, 'La isla misteriosa', 32.75, 1, '1874-01-01', '9788497646014', 3, 3, '4,5'),
(63, 'Viaje al centro de la tierra', 34.99, 0, '1864-01-01', '9788497646015', 2, 2, '4,4'),
(64, 'Veinte mil leguas de viaje submarino', 36.00, 0, '1870-01-01', '9788497646016', 1, 1, '4,3'),
(65, 'El mundo perdido', 38.50, 0, '1912-01-01', '9788497646017', 3, 3, '4,2'),
(66, 'La tierra hueca', 40.99, 0, '1914-01-01', '9788497646018', 2, 2, '4,1'),
(67, 'La isla del doctor Moreau', 42.50, 0, '1896-01-01', '9788497646019', 3, 3, '4,0'),
(68, 'El hombre invisible', 44.00, 0, '1897-01-01', '9788497646020', 1, 1, '4,9'),
(69, 'La máquina de los alimentos', 45.50, 0, '1899-01-01', '9788497646021', 3, 3, '4,8'),
(70, 'La guerra de los mundos', 47.00, 0, '1898-01-01', '9788497646022', 2, 2, '4,7'),
(71, 'La máquina del tiempo', 48.50, 0, '1895-01-01', '9788497646023', 1, 1, '4,6'),
(72, 'La isla misteriosa', 50.75, 0, '1874-01-01', '9788497646024', 3, 3, '4,5'),
(73, 'Viaje al centro de la tierra', 52.99, 0, '1864-01-01', '9788497646025', 2, 2, '4,4'),
(74, 'Veinte mil leguas de viaje submarino', 54.00, 0, '1870-01-01', '9788497646026', 1, 1, '4,3'),
(75, 'El mundo perdido', 56.50, 0, '1912-01-01', '9788497646027', 3, 3, '4,2'),
(76, 'La tierra hueca', 58.99, 0, '1914-01-01', '9788497646028', 2, 2, '4,1'),
(77, 'La isla del doctor Moreau', 60.50, 0, '1896-01-01', '9788497646029', 3, 3, '4,0'),
(78, 'El hombre invisible', 62.00, 0, '1897-01-01', '9788497646030', 1, 1, '4,9');

DROP TABLE IF EXISTS users;
CREATE TABLE IF NOT EXISTS users(

	id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50),
    email VARCHAR(50) UNIQUE,
    password CHAR(255),
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS roles;
CREATE TABLE IF NOT EXISTS roles(

	id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(20),
    description VARCHAR(100),
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS roles_users;
CREATE TABLE IF NOT EXISTS roles_users(

	id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
	user_id INT UNSIGNED,
    role_id INT UNSIGNED,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE ON UPDATE CASCADE,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO roles VALUES
(1, 'Administrador', 'Todos los privilegios de la aplicación', default, default),
(2, 'Editor', 'Sólo podrá consultar, modificar y añadir información. No podrá eliminar', default, default),
(3, 'Registrado', 'Sólo podrá realizar consultas', default, default);










