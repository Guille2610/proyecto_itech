# Proyecto iTECH — Formulario de Inscripción (PHP + MySQL + MVC)

Proyecto base que cubre los 24 ítems de la rúbrica de evaluación.

## 🚀 Instalación

1. Copia la carpeta `proyecto_itech` dentro de tu carpeta de servidor (ej. `htdocs` de XAMPP).
2. Abre `http://127.0.0.1/phpmyadmin/`, crea una nueva pestaña SQL y ejecuta el contenido de `sql/database.sql` (crea la BD, tablas, llaves foráneas y catálogos).
3. Revisa `config/Database.php` y ajusta usuario/contraseña de MySQL si es necesario (por defecto `root` sin contraseña, como XAMPP).
4. Da permisos de escritura a la carpeta `keys/` (se crea sola la primera vez) — ahí se guardan las llaves OpenSSL para firmar los registros.
5. Abre `http://127.0.0.1/proyecto_itech/` en tu navegador.

## 📁 Estructura (MVC — ítem 24)

```
proyecto_itech/
├── config/
│   └── Database.php          # Ítem 15: Clase de conexión
├── models/                   # Modelo (acceso a datos)
│   ├── Inscriptor.php         # Ítem 16, 18, 20
│   ├── Pais.php
│   └── AreaInteres.php
├── controllers/               # Controlador (orquesta validación + guardado)
│   └── InscriptorController.php
├── validators/
│   └── Validator.php          # Ítem 21: validación PHP (métodos estáticos)
├── utils/
│   ├── Sanitizer.php          # Ítems 22-23: sanitización + Title Case
│   └── IntegritySigner.php    # Ítem 20: hash + firma OpenSSL
├── views/                      # Vista (HTML/CSS)
│   ├── formulario.php          # Ítems 1-13
│   └── reporte.php             # Ítems 18, 20 (indicadores verde/rojo)
├── export/
│   └── export_excel.php        # Ítem 19: exportar a Excel
├── assets/css/style.css        # Ítem 13: CSS a color
├── sql/database.sql            # Ítems 14, 16, 17: BD + FKs RESTRICT/CASCADE
└── index.php
```

## ✅ Mapeo rápido a la rúbrica

| Ítems | Dónde |
|---|---|
| 1-13 (formulario, campos, checkbox, footer, CSS) | `views/formulario.php`, `assets/css/style.css` |
| 14 (crear BD en phpMyAdmin) | `sql/database.sql` |
| 15 (clase de conexión) | `config/Database.php` |
| 16 (tablas) | `sql/database.sql` (inscriptores, paises, areas_interes, inscriptor_area) |
| 17 (FK RESTRICT/CASCADE) | `sql/database.sql` |
| 18 (reporte con temas separados por comas) | `models/Inscriptor.php` (GROUP_CONCAT) + `views/reporte.php` |
| 19 (exportar Excel) | `export/export_excel.php` |
| 20 (integridad: verde/rojo + OpenSSL) | `utils/IntegritySigner.php` + `views/reporte.php` |
| 21 (validación PHP, clase estática) | `validators/Validator.php` |
| 22 (sanitización, clase estática) | `utils/Sanitizer.php` |
| 23 (nombre/apellido en Título) | `utils/Sanitizer.php::toTitleCase()` |
| 24 (MVC por responsabilidad) | Carpetas `models/`, `views/`, `controllers/` |

## 🔒 Nota sobre integridad

`IntegritySigner` firma con RSA + SHA-256 los campos (Nombre, Apellido, Identidad,
Correo, Celular, Sexo) al guardar. En el reporte, si alguien edita esos campos
directamente en la base de datos (fuera de la aplicación), la firma deja de
coincidir y el registro se marca en **rojo** automáticamente.

## 📌 Pendiente de personalizar

- Ajustar credenciales de BD en `config/Database.php`.
- Agregar más países si lo requieres en `sql/database.sql`.
- Cambiar el correo/teléfono de contacto en el footer de `views/formulario.php`.
