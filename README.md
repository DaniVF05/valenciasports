# Valencia Sports 🏃‍♂️

Sistema de e-commerce deportivo con pronóstico de ventas basado en datos históricos.

## Requisitos
- PHP 8.0+
- XAMPP (Apache + PHP)
- Composer
- Cuenta Supabase

## Instalación

```bash
git clone https://github.com/TUUSUARIO/valenciasports.git
cd valenciasports
composer install
cp .env.example .env
# Editar .env con tus credenciales de Supabase
```

## Configuración
1. Crear proyecto en [supabase.com](https://supabase.com)
2. Ejecutar el SQL de `database/schema.sql` en el SQL Editor
3. Copiar URL y API Key al archivo `.env`
4. Iniciar Apache en XAMPP
5. Acceder a `http://localhost/valenciasports`

## Funcionalidades
- ✅ Catálogo de productos con filtros
- ✅ Carrito de compras
- ✅ Sistema de autenticación
- ✅ Panel administrativo
- ✅ Dashboard con KPIs en tiempo real
- ✅ Gráfico de ventas por mes
- ✅ **Pronóstico de ventas con Promedio Móvil**
- ✅ Gestión de pedidos y usuarios

## Arquitectura
MVC + Supabase REST API + Chart.js

## Acceso Admin
Registra un usuario y cambia su rol a `admin` directamente en Supabase Table Editor.