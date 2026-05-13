# 🎰 Juego de Lotería — v1.1

**Desarrollo de Software II · 750009C · Universidad del Valle**

---

## 📋 Descripción

Juego de lotería web desarrollado en PHP con arquitectura MVC. El jugador presiona un botón para girar tres imágenes aleatorias; si las tres coinciden, gana 200 puntos, si no, pierde 10.

---

## 🗂️ Estructura del proyecto

```
loteria_v1.1/
├── index.php              # Enrutador (punto de entrada)
├── controller.php         # Lógica del juego (MVC - Controller)
├── model.php              # Acceso a base de datos (MVC - Model)
├── view.php               # Interfaz HTML (MVC - View)
├── style.css              # Estilos mejorados
├── juego.sql              # Script SQL para crear la BD
├── test_jugar.php         # Pruebas unitarias (Tarea 5)
├── Dockerfile             # Imagen Docker con Apache+PHP
├── docker-compose.yml     # Orquestación Apache + MySQL
├── imagenes/
│   ├── 1.jpg
│   ├── 2.jpg
│   └── 3.jpg
└── .github/
    └── workflows/
        └── ci.yml         # Pipeline CI (Lint + Tests)
```

---

## ✅ Tareas realizadas

### Tarea 1 — Mejora de interfaz
- Diseño tipo casino con tema oscuro y dorado
- Animaciones de entrada en las ruletas
- Confetti al ganar
- Barra de progreso del puntaje
- Botones con colores diferenciados
- Partículas flotantes de fondo
- Fuente especial `Boogaloo` para el título

### Tarea 2 — Puntaje inicial 2000
Modificado en `controller.php`:
```php
// ANTES
$this->puntaje = isset($_SESSION['puntaje']) ? $_SESSION['puntaje'] : 1000;

// DESPUÉS
$this->puntaje = isset($_SESSION['puntaje']) ? $_SESSION['puntaje'] : 2000;
```

### Tarea 3 — GitHub (Push)
```bash
git init
git add .
git commit -m "feat: v1.1 - puntaje 2000 + interfaz mejorada"
git remote add origin https://github.com/USUARIO/loteria-devsoft2.git
git push -u origin main
```

### Tarea 4 — PHP Lint (CI)
**¿Qué es PHP Lint?**
Es una herramienta de análisis estático que verifica la sintaxis de los archivos PHP sin ejecutarlos. Detecta errores de sintaxis antes del despliegue.

**Ejecución local:**
```bash
# Un archivo
php -l controller.php

# Todos los archivos
find . -name "*.php" -exec php -l {} \;
```

El archivo `.github/workflows/ci.yml` ejecuta el lint automáticamente en cada push a GitHub.

### Tarea 5 — Pruebas unitarias
```bash
php test_jugar.php
```
Pruebas incluidas:
- Puntaje inicial es 2000
- Lógica de victoria (tres iguales → +200)
- Lógica de derrota (no iguales → -10)
- El puntaje nunca es negativo (Game Over)
- Probabilidad estadística (≈3.7%)
- Rango de números generados (1–3)

### Tarea 6 — Empaquetado (versión 1.1)
```bash
zip -r loteria_v1.1.zip . -x "*.git*"
```

### Tarea 7 — Despliegue en Apache

**Con XAMPP (local):**
```bash
cp -r . C:/xampp/htdocs/loteria/
# Abrir: http://localhost/loteria/
```

**Con Docker:**
```bash
docker-compose up -d
# Abrir: http://localhost:8080
```

**En servidor Linux:**
```bash
sudo cp -r . /var/www/html/loteria/
sudo service apache2 restart
```

---

## 🗄️ Base de datos

1. Crear la BD en MySQL/phpMyAdmin
2. Importar `juego.sql`
3. Verificar conexión en `model.php`:
```php
$this->conn = new mysqli('localhost', 'root', '', 'juego');
```

---

## 👥 Integrantes

| Nombre | Código |
|--------|--------|
|        |        |
|        |        |
|        |        |
|        |        |

---

## 🛠️ Tecnologías

- PHP 8.0
- MySQL / MariaDB
- Apache HTTP Server
- Docker & Docker Compose
- Git & GitHub Actions (CI)
