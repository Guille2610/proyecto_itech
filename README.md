# Proyecto iTECH — RRHH (PHP + MySQL + MVC)

Aplicación para registrar y consultar colaboradores con sus perfiles laborales, catálogos y validaciones, organizada bajo una estructura MVC.

## 🚀 Instalación

1. Copia la carpeta `proyecto_itech` dentro de tu servidor local, por ejemplo `htdocs` si usas XAMPP.
2. Abre `http://127.0.0.1/phpmyadmin/` y ejecuta el contenido de `sql/database.sql` para crear la base de datos `parcial_3`, las tablas, los catálogos y las restricciones.
3. Revisa `config/Database.php` y ajusta usuario, contraseña y host de MySQL si tu entorno no usa los valores por defecto de XAMPP.
4. Si vas a usar la firma digital, verifica permisos de escritura para la carpeta `keys/` para que pueda generarse la llave OpenSSL.
5. Abre `http://127.0.0.1/proyecto_itech/` para ver el dashboard.

## 📁 Estructura actual

```
proyecto_itech/
├── config/
│   └── Database.php
├── controllers/
│   ├── ColaboradorController.php
│   └── DashboardController.php
├── export/
│   └── export_excel.php
├── models/
│   ├── Catalogos.php
│   ├── Colaborador.php
│   ├── DashboardModel.php
│   ├── PerfilLaboral.php
│   ├── Pais.php
│   └── AreaInteres.php
├── utils/
│   ├── IntegritySigner.php
│   └── Sanitizer.php
├── validators/
│   └── Validator.php
├── views/
│   ├── formulario.php
│   ├── reporte.php
│   └── ver.php
├── assets/
│   └── css/
│       └── style.css
├── sql/
│   └── database.sql
└── index.php
```

## ✅ Flujo funcional

`index.php` muestra el dashboard de colaboradores. Desde ahí puedes abrir el formulario, buscar registros, ver el detalle y exportar a Excel.

El formulario carga catálogos desde la base de datos y envía la información a `controllers/ColaboradorController.php`, que aplica sanitización, validación y guardado en transacción.

Los datos se separan en dos modelos principales:

`models/Colaborador.php`
: guarda la información personal del colaborador.

`models/PerfilLaboral.php`
: guarda el perfil laboral, salario, fechas y estado activo/inactivo.

`controllers/DashboardController.php`
: obtiene los colaboradores y estadísticas para el tablero principal.

## 🧩 Tablas usadas

- `colaboradores`
- `perfiles_laborales`
- `cat_estadocivil`
- `cat_motivos_terminacion`
- `cat_ocupaciones`
- `cat_rutas`
- `cat_sexo`
- `cat_tiposangre`
- `cat_tipoempleado`

## 🧪 Validaciones incluidas

- Identidad obligatoria y de longitud controlada.
- Nombres y apellidos normalizados a formato título.
- Edad entre 18 y 100 años.
- Selección válida de catálogos.
- Correo y celular con formato correcto.
- Fecha de fin igual o posterior a la fecha de inicio cuando exista.
- Motivo de terminación obligatorio cuando el colaborador está inactivo.

## 🔒 Integridad

`utils/IntegritySigner.php` genera una firma para los datos sensibles del registro. Si luego se alteran directamente en la base de datos, el reporte puede marcar el registro como inconsistente.

## 📌 Rutas principales

- Dashboard: `index.php`
- Formulario: `views/formulario.php`
- Detalle: `views/ver.php`
- Exportación: `export/export_excel.php`

## Nota sobre archivos heredados

El proyecto conserva algunos archivos antiguos para compatibilidad o referencia, como `views/reporte.php` y `exports/excel.php`. El flujo actual debe considerarse el que pasa por el dashboard, el formulario y los modelos nuevos de colaboradores.
