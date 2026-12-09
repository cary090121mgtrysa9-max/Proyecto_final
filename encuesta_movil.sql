	CREATE DATABASE encuesta_movil;

	USE encuesta_movil;

	CREATE TABLE usuarios (
		id_usuario INT AUTO_INCREMENT PRIMARY KEY,
		nombre VARCHAR(100) NOT NULL,
		usuario VARCHAR(50) NOT NULL UNIQUE,
		correo VARCHAR(100) NOT NULL,
		contrasena VARCHAR(255) NOT NULL,
		rol ENUM('admin', 'encuestado') NOT NULL
	);
	SHOW DATABASES;
    
    select * from usuarios;

	USE encuesta_movil;

	SHOW TABLES;