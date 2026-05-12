# Dulces Artesanales - Sistema de Gestión

Un sistema web completo para la gestión de dulces artesanales con base de datos MySQL, autenticación de usuarios y operaciones CRUD completas.

## Características

- 🍬 **Gestión de Productos**: CRUD completo para productos regionales
- 👥 **Gestión de Clientes**: Sistema completo de gestión de clientes
- 📦 **Gestión de Pedidos**: Control de pedidos con estados y seguimiento
- 🔐 **Sistema de Autenticación**: Login y registro seguros
- 📱 **Diseño Responsivo**: Interfaz adaptativa para desktop y mobile
- 🎨 **Diseño Minimalista**: Paleta de colores verde y blanco
- 📊 **Dashboard**: Estadísticas y vista general del sistema

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)
- Extensiones PHP: PDO, mysqli

## Instalación

1. **Clonar el repositorio**
   ```bash
   cd /opt/lampp/htdocs/
   git clone <repository-url> dulces_artesanales
   ```

2. **Configurar la base de datos**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

3. **Configurar conexión a la base de datos**
   
   Editar `config/database.php` si es necesario:
   ```php
   private $host = "localhost";
   private $db_name = "dulces_artesanales";
   private $username = "root";
   private $password = "";
   ```

4. **Acceder al sistema**
   
   - URL: `http://localhost/dulces_artesanales/views/auth/login.php`
   - Usuario admin: `admin@dulces.com`
   - Contraseña: `password`

## Estructura del Proyecto

```
dulces_artesanales/
├── config/
│   ├── database.php          # Configuración de base de datos
│   └── auth.php              # Funciones de autenticación
├── controllers/
│   └── AuthController.php    # Controlador de autenticación
├── models/
│   ├── User.php              # Modelo de usuarios
│   ├── Client.php            # Modelo de clientes
│   ├── Product.php           # Modelo de productos
│   └── Order.php             # Modelo de pedidos
├── views/
│   ├── layouts/
│   │   ├── header.php        # Cabecera HTML
│   │   ├── footer.php        # Pie de página y JavaScript
│   │   └── sidebar.php       # Navegación lateral
│   ├── auth/
│   │   ├── login.php         # Formulario de login
│   │   └── register.php      # Formulario de registro
│   ├── dashboard/
│   │   └── index.php         # Dashboard principal
│   ├── clients/
│   │   ├── index.php         # Controlador de clientes
│   │   ├── list.php          # Lista de clientes
│   │   ├── create.php        # Crear cliente
│   │   ├── edit.php          # Editar cliente
│   │   └── delete.php        # Eliminar cliente
│   ├── products/
│   │   ├── index.php         # Controlador de productos
│   │   ├── list.php          # Lista de productos
│   │   ├── create.php        # Crear producto
│   │   ├── edit.php          # Editar producto
│   │   └── delete.php        # Eliminar producto
│   └── orders/
│       ├── index.php         # Controlador de pedidos
│       ├── list.php          # Lista de pedidos
│       ├── create.php        # Crear pedido
│       ├── edit.php          # Editar pedido
│       └── delete.php        # Eliminar pedido
├── assets/
│   ├── css/
│   │   └── style.css         # Estilos CSS
│   ├── js/                   # Archivos JavaScript
│   └── images/               # Imágenes
└── database/
    └── schema.sql            # Esquema de la base de datos
```

## Base de Datos

El sistema utiliza las siguientes tablas:

- **usuario**: Gestión de usuarios del sistema
- **cliente**: Información de clientes
- **producto_regional**: Catálogo de productos
- **pedido**: Gestión de pedidos

## Funcionalidades

### Autenticación
- Registro de nuevos usuarios
- Login seguro con hashing de contraseñas
- Gestión de sesiones
- Roles de usuario (admin/usuario)

### Gestión de Clientes
- Alta, baja y modificación de clientes
- Búsqueda de clientes
- Validación de DNI y email únicos

### Gestión de Productos
- CRUD completo de productos
- Control de stock
- Categorización por tipo y región
- Alertas de stock bajo

### Gestión de Pedidos
- Creación de pedidos
- Actualización de estados
- Integración con stock
- Historial de pedidos

## Diseño y UX

- **Paleta de colores**: Verde (#2ecc71) y blanco (#ffffff)
- **Iconos**: Google Material Icons
- **Responsive**: Sidebar para desktop, navigation bar para mobile
- **Bordes redondeados**: 50px radius para elementos de navegación
- **Espaciado**: 5px márgenes en navegación mobile, 3px padding para botones activos

## Git Commits

El proyecto mantiene un historial completo con commits descriptivos:

```bash
git log --oneline
```

## Contribución

1. Fork del proyecto
2. Crear feature branch
3. Commit con cambios descriptivos
4. Push al branch
5. Pull request

## Licencia

MIT License - Ver archivo LICENSE para detalles

## Soporte

Para reportar issues o solicitar características, abrir un issue en el repositorio.
