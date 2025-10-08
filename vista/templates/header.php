<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo . ' - ' : ''; ?>Bibliotech</title>
    <meta name="description" content="Sistema de gestión de biblioteca - Bibliotech">
    <meta name="author" content="Edwin Juárez">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/KodigoBibliotech/assets/img/umbreon/umbreon-favicon.ico">
    
    <!-- Estilos -->
    <link rel="stylesheet" href="/KodigoBibliotech/assets/css/styles.css">
    
    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo Kódigo -->
                <div class="logo-section">
                    <img src="/KodigoBibliotech/assets/img/kodigo/logo-kodigo.png" alt="Kódigo" class="logo-kodigo">
                </div>
                
                <!-- Navegación principal -->
                <nav class="nav">
                    <a href="<?php echo url(); ?>" class="nav-link">🏠 Inicio</a>
                    <a href="<?php echo url('libros'); ?>" class="nav-link">📚 Libros</a>
                    <a href="<?php echo url('autores'); ?>" class="nav-link">✍️ Autores</a>
                    <a href="<?php echo url('categorias'); ?>" class="nav-link">🏷️ Categorías</a>
                    <a href="<?php echo url('prestamos'); ?>" class="nav-link">📋 Préstamos</a>
                </nav>
                
                <!-- Icono Umbreon -->
                <div class="umbreon-section">
                    <img src="/KodigoBibliotech/assets/img/umbreon/umbreon-icon.png" alt="Umbreon" class="umbreon-icon" title="¡Hola! Soy la mascota de Bibliotech">
                </div>
            </div>
        </div>
    </header>
    
    <!-- Contenido principal -->
    <main class="main-content">
        <div class="container">