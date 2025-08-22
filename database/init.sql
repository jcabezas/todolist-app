-- Crear la tabla tasks
CREATE TABLE IF NOT EXISTS tasks (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar algunos datos de ejemplo
INSERT INTO tasks (title, completed) VALUES 
('Configurar el proyecto', false),
('Crear la API REST', false),
('Implementar el frontend', false),
('Escribir las pruebas', false);