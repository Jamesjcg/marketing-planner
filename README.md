# 📊 Marketing Planner - Módulo PHP

Módulo de gestión de campañas de marketing y contenido para tu dominio.

## ✅ Requisitos
- PHP 7.4+ con extensión PDO SQLite habilitada
- Servidor web (Apache / Nginx / LiteSpeed)
- No requiere MySQL ni configuración adicional

## 📁 Estructura de archivos

```
marketing-planner/
├── index.php          ← Interfaz principal (abrir en el navegador)
├── api.php            ← Backend API (llamadas AJAX)
├── includes/
│   └── db.php         ← Inicialización de base de datos SQLite
└── data/              ← Se crea automáticamente
    └── marketing.db   ← Base de datos SQLite (auto-generada)
```

## 🚀 Instalación

1. Sube la carpeta `marketing-planner/` a tu dominio, por ejemplo:
   - `https://tudominio.com/marketing/`
   - O dentro de una carpeta privada con contraseña

2. Asegúrate de que PHP tiene permiso de escritura en la carpeta:
   ```bash
   chmod 755 marketing-planner/
   ```
   (La carpeta `data/` se crea sola al abrir la app por primera vez)

3. Abre `index.php` en el navegador y listo.

## 🔒 Seguridad recomendada (opcional)

Para proteger el módulo con contraseña, agrega un `.htaccess` en la carpeta:

```apache
AuthType Basic
AuthName "Marketing Planner"
AuthUserFile /ruta/absoluta/.htpasswd
Require valid-user
```

Y crea el archivo `.htpasswd`:
```bash
htpasswd -c .htpasswd tu_usuario
```

## 🛠 Funcionalidades

### Campañas
- Crea campañas orgánicas, pagadas o mixtas
- Define fechas de inicio/fin y presupuesto
- Estado: Planeando, Activa, Pausada, Completada

### Fases
- Divide la campaña en fases por semanas
- Cada fase tiene color, estado y checklist de tareas
- La línea de tiempo visual muestra dónde estás HOY

### Redes Sociales
- Registra Instagram, TikTok, Facebook, YouTube, LinkedIn, etc.
- Define usuario, objetivo y frecuencia de publicación por red

### Calendario de Contenido
- Agenda posts, reels, stories, carruseles, anuncios, emails
- Filtra por estado: Borrador → Listo → Publicado
- Asigna cada contenido a una fase y red social
- Notas internas para el asistente

## 📦 Tecnologías
- PHP 7.4+ (puro, sin frameworks)
- SQLite (via PDO, sin instalación de DB)
- HTML/CSS/JS vanilla (sin dependencias npm)
- Google Fonts (Syne + DM Sans)
