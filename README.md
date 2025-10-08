# 🌙 Bibliotech - Sistema de Gestión Bibliotecaria

<div align="center">
  <h1>📚 BIBLIOTECH</h1>
  <h3>Sistema completo de gestión bibliotecaria con PHP 7.4.33</h3>
  <p><strong>Tema Umbreon Shiny</strong> - Diseño oscuro elegante con acentos dorados</p>
  
  ![PHP Version](https://img.shields.io/badge/PHP-7.4.33-777BB4?style=flat-square&logo=php)
  ![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql)
  ![Apache](https://img.shields.io/badge/Apache-2.4+-D22128?style=flat-square&logo=apache)
  ![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)
  ![Status](https://img.shields.io/badge/Status-Activo-brightgreen?style=flat-square)
</div>

---

## 📋 Descripción del Proyecto

**Bibliotech** es un sistema completo de gestión bibliotecaria desarrollado en PHP puro con arquitectura MVC. Diseñado para bibliotecas modernas, permite administrar libros, autores, categorías, usuarios y préstamos de manera eficiente, con una interfaz elegante inspirada en **Umbreon Shiny**.

### 🎯 Características Destacadas

- 🏗️ **Arquitectura MVC** en español (modelo/vista/controlador)
- 🌙 **Tema Umbreon Shiny** con diseño oscuro elegante
- 🌐 **Integración con APIs** externas para importación automática
- 🔍 **Búsqueda inteligente** con filtros avanzados
- 📊 **Sistema completo de préstamos** con control de fechas
- 🎨 **Interfaz responsiva** adaptable a todos los dispositivos
- ⚡ **URLs amigables** con enrutamiento automático

---

## 🚀 Funcionalidades Implementadas

### 📚 **Gestión Completa de Libros**
- ✅ **CRUD completo** - Crear, leer, actualizar y eliminar libros
- ✅ **Búsqueda avanzada** - Por título, autor, categoría, ISBN y estado
- ✅ **Estados dinámicos** - Disponible, prestado, mantenimiento, perdido
- ✅ **Importación automática** - Desde APIs externas (BNE, OpenLibrary, Google Books)
- ✅ **Gestión de metadatos** - Portadas, descripciones, año de publicación
- ✅ **Validación de ISBN** - Verificación automática de formato
- ✅ **Paginación inteligente** - Navegación eficiente en grandes colecciones

### ✍️ **Gestión de Autores**
- ✅ **Perfiles completos** - Biografías, fechas de nacimiento/muerte, nacionalidad
- ✅ **Estadísticas automáticas** - Cálculo de edad y productividad
- ✅ **Búsqueda por nacionalidad** - Filtros geográficos
- ✅ **Relación con libros** - Vista de obras por autor
- ✅ **Autores populares** - Ranking por número de libros

### 🏷️ **Sistema de Categorías**
- ✅ **Categorías personalizables** - Con colores únicos para identificación visual
- ✅ **Slugs automáticos** - URLs amigables generadas automáticamente
- ✅ **Estadísticas visuales** - Distribución de libros por categoría
- ✅ **Sistema de etiquetas** - Organización temática eficiente
- ✅ **Categorías predefinidas** - Ficción, No Ficción, Ciencia, Historia, Arte, etc.

### 📋 **Sistema Avanzado de Préstamos**
- ✅ **Control de fechas** - Registro automático de fechas límite
- ✅ **Estados múltiples** - Activo, finalizado, vencido, renovado
- ✅ **Sistema de renovaciones** - Hasta 2 renovaciones por préstamo
- ✅ **Cálculo de multas** - Automático por días de retraso
- ✅ **Alertas de vencimiento** - Notificaciones de préstamos por vencer
- ✅ **Historial completo** - Registro de todos los préstamos por usuario/libro

### 🌐 **Integración con APIs Externas**
- ✅ **Biblioteca Nacional de España (BNE)** - Simulación inteligente con datos realistas
- ✅ **OpenLibrary** - Integración real con millones de libros
- ✅ **Google Books** - API completa con descripciones detalladas
- ✅ **Cache inteligente** - 24 horas para optimizar rendimiento
- ✅ **Detección de duplicados** - Verificación automática por ISBN
- ✅ **Logs de importación** - Auditoría completa de importaciones

### 🎨 **Diseño Umbreon Shiny**
- ✅ **Tema oscuro elegante** - Inspirado en Umbreon Shiny de Pokémon
- ✅ **Paleta dorada** - Acentos en amarillo dorado (#F4D03F)
- ✅ **Efectos de glow** - Animaciones suaves en elementos interactivos
- ✅ **Diseño responsivo** - Adaptable a móviles, tablets y desktop
- ✅ **Iconografía consistente** - Emojis temáticos en toda la interfaz
- ✅ **Componentes modulares** - Sistema de grid flexible

---

## 🛠️ Stack Tecnológico

### **Backend**
| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| **PHP** | 7.4.33 | Lenguaje principal del servidor |
| **MySQL** | 5.7+ | Sistema de gestión de base de datos |
| **Apache** | 2.4+ | Servidor web con mod_rewrite |
| **PDO** | Nativo | Capa de abstracción de base de datos |

### **Frontend**
| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| **HTML5** | - | Estructura semántica |
| **CSS3** | - | Estilos y tema Umbreon |
| **JavaScript** | ES6 | Interactividad del cliente |
| **Responsive Design** | - | Adaptabilidad móvil |

### **APIs Externas**
| Servicio | Tipo | Estado |
|----------|------|--------|
| **Google Books API** | REST | ✅ Integrado |
| **OpenLibrary** | REST | ✅ Integrado |
| **BNE** | Simulado | ✅ Implementado |

### **Herramientas de Desarrollo**
- **Composer** - Gestor de dependencias PHP
- **Git** - Control de versiones
- **phpMyAdmin** - Administración de base de datos
- **XAMPP** - Entorno de desarrollo local

---

## � IInstalación y Configuración

### **Requisitos del Sistema**

#### **Servidor Web:**
- **PHP 7.4.33** o superior
- **Apache 2.4+** con mod_rewrite habilitado
- **MySQL 5.7+** o **MariaDB 10.3+**

#### **Extensiones PHP Requeridas:**
- `pdo` y `pdo_mysql` - Conexión a base de datos
- `json` - Manejo de datos JSON
- `curl` - Peticiones a APIs externas
- `mbstring` - Manejo de cadenas multibyte
- `openssl` - Seguridad y encriptación


## 🗂️ Estructura del Proyecto

```
Bibliotech/
├── 📄 index.php                    # Enrutador principal
├── 📄 README.md                    # Este archivo
├── 📄 .htaccess                    # Configuración Apache (URLs limpias)
├── 📄 composer.json                # Dependencias y autoload
├── 📄 .env.example                 # Configuración de ejemplo
├── 📁 assets/                      # Recursos estáticos
│   ├── 📁 css/
│   │   └── 📄 styles.css           # Estilos tema Umbreon Shiny
│   ├── 📁 js/
│   │   └── 📄 main.js              # JavaScript principal
│   ├── 📁 img/                     # Imágenes e iconos
│   └── 📁 db/
│       └── � schema./sql           # Estructura de base de datos
├── 📁 config/                      # Configuración del sistema
│   ├── 📄 app.php                  # Configuración de aplicación
│   └── 📄 conexion.php             # Configuración de base de datos
├── 📁 modelo/                      # Modelos de datos (POO)
│   ├── 📄 ModeloBase.php           # Clase base abstracta
│   ├── 📄 Libro.php                # Modelo de libros
│   ├── 📄 Autor.php                # Modelo de autores
│   ├── 📄 Categoria.php            # Modelo de categorías
│   ├── 📄 Usuario.php              # Modelo de usuarios
│   └── 📄 Prestamo.php             # Modelo de préstamos
├── 📁 controlador/                 # Controladores MVC
│   ├── 📄 LibrosControlador.php    # CRUD completo de libros
│   ├── 📄 AutoresControlador.php   # CRUD completo de autores
│   ├── 📄 CategoriasControlador.php # CRUD completo de categorías
│   ├── 📄 PrestamosControlador.php # CRUD completo de préstamos
│   └── 📄 ImportadorControlador.php # Importación desde APIs
├── 📁 vista/                       # Vistas y templates
│   ├── 📁 templates/
│   │   ├── 📄 header.php           # Header común
│   │   └── 📄 footer.php           # Footer común
│   ├── 📁 libros/                  # Vistas de libros
│   ├── 📁 autores/                 # Vistas de autores
│   ├── 📁 categorias/              # Vistas de categorías
│   ├── 📁 prestamos/               # Vistas de préstamos
│   ├── 📄 inicio.php               # Página principal
│   ├── 📄 404.php                  # Página de error
│   └── 📄 error.php                # Página de error general
├── 📁 scripts/                     # Scripts de utilidad
│   └── 📄 setup-database.php       # Configuración automática de BD
└── 📁 storage/                     # Almacenamiento
    ├── 📁 cache/                   # Cache de APIs (24h)
    ├── 📁 uploads/                 # Archivos subidos
    └── 📁 logs/                    # Logs del sistema
```

---

## 🎮 Guía de Uso del Sistema

### 🏠 **Dashboard Principal**
La página de inicio proporciona acceso rápido a todas las funcionalidades:
- 📊 **Estadísticas en tiempo real** de libros, autores y préstamos
- ⚡ **Acceso rápido** a funciones principales
- 🌙 **Información de Umbreon** como mascota del sistema

### 📚 **Gestión de Libros**
**URL Base:** `http://localhost/Bibliotech/libros`

#### **Funcionalidades Disponibles:**
- 📋 **Listar libros** (`/libros`) - Vista con paginación y filtros avanzados
- ➕ **Agregar libro** (`/libros/crear`) - Formulario completo con validaciones
- 👁️ **Ver detalles** (`/libros/mostrar/{id}`) - Información completa del libro
- ✏️ **Editar libro** (`/libros/editar/{id}`) - Modificar información existente
- 🔍 **Búsqueda avanzada** (`/libros/buscar`) - Filtros por múltiples criterios
- 🔄 **Cambiar estado** - Disponible, prestado, mantenimiento, perdido

### ✍️ **Gestión de Autores**
**URL Base:** `http://localhost/Bibliotech/autores`

#### **Funcionalidades Disponibles:**
- 📋 **Listar autores** (`/autores`) - Con estadísticas de productividad
- ➕ **Agregar autor** (`/autores/crear`) - Biografía y datos personales completos
- 👁️ **Perfil del autor** (`/autores/mostrar/{id}`) - Información y libros asociados
- ✏️ **Editar autor** (`/autores/editar/{id}`) - Actualizar información
- 🌟 **Autores populares** (`/autores/populares`) - Ranking por número de libros
- 🔍 **Buscar autores** - Filtros por nacionalidad y nombre

### 🏷️ **Gestión de Categorías**
**URL Base:** `http://localhost/Bibliotech/categorias`

#### **Funcionalidades Disponibles:**
- 📋 **Listar categorías** (`/categorias`) - Con colores personalizables
- ➕ **Crear categoría** (`/categorias/crear`) - Con selector de color
- 👁️ **Ver categoría** (`/categorias/mostrar/{id}`) - Libros de la categoría
- ✏️ **Editar categoría** (`/categorias/editar/{id}`) - Modificar nombre y color
- 📊 **Estadísticas visuales** - Distribución de libros por categoría

### 📋 **Sistema de Préstamos**
**URL Base:** `http://localhost/Bibliotech/prestamos`

#### **Funcionalidades Disponibles:**
- 📋 **Listar préstamos** (`/prestamos`) - Estados: activo, finalizado, vencido
- ➕ **Nuevo préstamo** (`/prestamos/crear`) - Selección de usuario y libro
- 👁️ **Ver préstamo** (`/prestamos/mostrar/{id}`) - Detalles completos
- ✅ **Finalizar préstamo** (`/prestamos/finalizar/{id}`) - Marcar como devuelto
- 🔄 **Renovar préstamo** (`/prestamos/renovar/{id}`) - Hasta 2 renovaciones
- ⚠️ **Préstamos vencidos** (`/prestamos/vencidos`) - Control de multas
- 📊 **Préstamos activos** (`/prestamos/activos`) - En curso

### 🌐 **Importación desde APIs**
**URL Base:** `http://localhost/Bibliotech/api`

#### **Funcionalidades Disponibles:**
- 🔍 **Buscar en APIs** (`/api/buscar`) - BNE, OpenLibrary, Google Books
- 📥 **Importar libro** (`/api/importar`) - Desde resultados de búsqueda
- ⚡ **Cache inteligente** - Resultados guardados por 24 horas
- 📝 **Logs de importación** - Auditoría completa de importaciones

---

## 🌐 Integración con APIs Externas

### **APIs Implementadas**

#### **1. 📚 Biblioteca Nacional de España (BNE)**
- **Estado:** ✅ Simulado con datos realistas
- **Características:** 
  - Base de datos con libros clásicos españoles
  - Búsqueda inteligente por términos específicos
  - Respuestas contextuales (García Márquez, Cervantes, Lorca, etc.)

#### **2. 🌍 OpenLibrary**
- **Estado:** ✅ Integración real
- **Características:**
  - Acceso a millones de libros
  - Metadatos completos y portadas
  - API REST sin necesidad de key

#### **3. 📖 Google Books API**
- **Estado:** ✅ Integración real
- **Características:**
  - Descripciones detalladas
  - Información de editorial y páginas
  - Requiere API Key (opcional)

### **Características del Sistema de APIs**
- 🔄 **Cache inteligente** de 24 horas por búsqueda
- 📝 **Sistema de logs** completo para auditoría
- 🛡️ **Manejo de errores** y timeout handling
- 🔍 **Búsqueda inteligente** con respuestas contextuales

---

## 🎨 Tema Visual Umbreon Shiny

### **Paleta de Colores**
```css
:root {
  --umbreon-bg: #0F1419;           /* Fondo oscuro principal */
  --umbreon-card: #1A1F2E;         /* Fondo de tarjetas */
  --umbreon-accent: #F4D03F;       /* Amarillo dorado */
  --umbreon-glow: #5DADE2;         /* Azul eléctrico */
  --umbreon-text: #EAECEE;         /* Texto principal */
  --umbreon-success: #58D68D;      /* Verde éxito */
  --umbreon-warning: #F39C12;      /* Naranja advertencia */
  --umbreon-error: #EC7063;        /* Rojo error */
}
```

### **Características del Diseño**
- 🌙 **Tema oscuro elegante** - Inspirado en Umbreon Shiny
- 💛 **Acentos dorados** - Representan los anillos de Umbreon
- ✨ **Efectos de glow** - Animaciones suaves
- 📱 **Totalmente responsivo** - Móviles, tablets y desktop
- 🎯 **Iconografía consistente** - Emojis temáticos

---

## 📊 Estado del Proyecto

### **✅ Funcionalidades Completadas**
- [x] **Arquitectura MVC** completa en español
- [x] **Sistema de enrutamiento** con URLs amigables
- [x] **CRUD completo** para libros, autores, categorías y préstamos
- [x] **Integración con APIs** externas (BNE, OpenLibrary, Google Books)
- [x] **Sistema de cache** inteligente de 24 horas
- [x] **Tema Umbreon Shiny** completamente implementado
- [x] **Base de datos** con estructura completa y datos iniciales
- [x] **Sistema de logs** para auditoría
- [x] **Búsqueda avanzada** con filtros múltiples
- [x] **Paginación** en todas las listas
- [x] **Validaciones** del lado servidor
- [x] **Diseño responsivo** para todos los dispositivos

### **🚧 Próximas Mejoras**
- [ ] Sistema de usuarios y autenticación
- [ ] Reportes y estadísticas avanzadas
- [ ] Exportación de datos (PDF, Excel)
- [ ] Sistema de notificaciones
- [ ] Tests unitarios automatizados
- [ ] API REST para integración externa

---
## 📞 Información del Proyecto

### **Desarrollador Principal**
- **Nombre:** Edwin Juárez
- **GitHub:** [@pandamigo182](https://github.com/pandamigo182)
- **Proyecto:** [Bibliotech](https://github.com/pandamigo182/Bibliotech)

### **Institución**
- **Kódigo Academy** - Bootcamp Full Stack
- **Proyecto Final** - Sistema de Gestión Bibliotecaria

---

<div align="center">
  <h3>🌙 Bibliotech - Sistema de Gestión Bibliotecaria</h3>
  <p><strong>Donde cada libro encuentra su lugar</strong></p>
  <p>🌙 <em>"El conocimiento es poder, compártelo sabiamente"</em> - Umbreon</p>
  
  [![GitHub](https://img.shields.io/badge/GitHub-pandamigo182-100000?style=for-the-badge&logo=github&logoColor=white)](https://github.com/pandamigo182/Bibliotech)
  [![Kódigo](https://img.shields.io/badge/Kódigo-Academy-FFD700?style=for-the-badge)](https://kodigo.org)
</div>