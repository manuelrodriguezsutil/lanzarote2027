DROP TABLE cursos;

-- Ampliación de la BBDD necesaria
CREATE TABLE cursos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,    -- Ej: "Desarrollo de Aplicaciones Web"
    antiguedad CHAR(4),
    id_tutor    INT NULL,                 -- FK: Enlace al profesor tutor
    FOREIGN KEY (id_tutor) REFERENCES usuarios(id)
);

INSERT INTO cursos(nombre, antiguedad, id_tutor) VALUES 
('Desarrollo en entorno servidor', '2018', 1),
('Desarrollo en entorno cliente', '2018', 2),
('Diseño de interfaces', '2022', 3),
('Despliegue de aplicaciones web', '2025', 4),
('Sostenibilidad', '2021', 5);