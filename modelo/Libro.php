<?php
/**
 * BIBLIOTECH - Modelo Libro
 * Representa la entidad libro en la biblioteca
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/ModeloBase.php';

class Libro extends ModeloBase 
{
    protected $tabla = 'libros';
    
    // Estados posibles del libro
    const ESTADO_DISPONIBLE = 'disponible';
    const ESTADO_PRESTADO = 'prestado';
    const ESTADO_MANTENIMIENTO = 'mantenimiento';
    const ESTADO_PERDIDO = 'perdido';
    
    // Campos permitidos para inserción/actualización
    private $camposPermitidos = [
        'titulo', 'isbn', 'descripcion', 'anio_publicacion', 
        'numero_paginas', 'idioma', 'editorial', 'autor_id', 
        'categoria_id', 'estado', 'portada_url', 'origen_api', 
        'datos_api', 'ubicacion_fisica'
    ];
    
    // Campos requeridos
    private $camposRequeridos = ['titulo'];
    
    /**
     * Crear un nuevo libro
     * 
     * @param array $datos
     * @return int|false ID del libro creado o false si hay error
     */
    public function crearLibro(array $datos) 
    {
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar campos requeridos
        $errores = $this->validarRequeridos($datosSanitizados, $this->camposRequeridos);
        if (!empty($errores)) {
            throw new InvalidArgumentException(implode(', ', $errores));
        }
        
        // Validar ISBN si se proporciona
        if (isset($datosSanitizados['isbn']) && !empty($datosSanitizados['isbn'])) {
            if (!$this->validarISBN($datosSanitizados['isbn'])) {
                throw new InvalidArgumentException('El ISBN proporcionado no es válido');
            }
            
            // Verificar que el ISBN no exista
            if ($this->existeISBN($datosSanitizados['isbn'])) {
                throw new InvalidArgumentException('Ya existe un libro con este ISBN');
            }
        }
        
        // Establecer valores por defecto
        $datosSanitizados['estado'] = $datosSanitizados['estado'] ?? self::ESTADO_DISPONIBLE;
        $datosSanitizados['idioma'] = $datosSanitizados['idioma'] ?? 'es';
        
        return $this->crear($datosSanitizados);
    }
    
    /**
     * Actualizar un libro
     * 
     * @param int $id
     * @param array $datos
     * @return bool
     */
    public function actualizarLibro(int $id, array $datos): bool 
    {
        // Verificar que el libro existe
        if (!$this->obtenerPorId($id)) {
            throw new InvalidArgumentException('El libro no existe');
        }
        
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar ISBN si se está actualizando
        if (isset($datosSanitizados['isbn']) && !empty($datosSanitizados['isbn'])) {
            if (!$this->validarISBN($datosSanitizados['isbn'])) {
                throw new InvalidArgumentException('El ISBN proporcionado no es válido');
            }
            
            // Verificar que el ISBN no exista en otro libro
            $libroConISBN = $this->obtenerPorISBN($datosSanitizados['isbn']);
            if ($libroConISBN && $libroConISBN['id'] != $id) {
                throw new InvalidArgumentException('Ya existe otro libro con este ISBN');
            }
        }
        
        return $this->actualizar($id, $datosSanitizados);
    }
    
    /**
     * Obtener libro por ISBN
     * 
     * @param string $isbn
     * @return array|null
     */
    public function obtenerPorISBN(string $isbn): ?array 
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE isbn = :isbn";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['isbn' => $isbn]);
        
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
    
    /**
     * Obtener libros con información completa (usando vista)
     * 
     * @param array $filtros
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function obtenerLibrosCompletos(array $filtros = [], int $limite = 20, int $offset = 0): array 
    {
        $sql = "SELECT * FROM vista_libros_completa";
        $parametros = [];
        $condiciones = [];
        
        // Aplicar filtros
        if (!empty($filtros['titulo'])) {
            $condiciones[] = "titulo LIKE :titulo";
            $parametros['titulo'] = "%{$filtros['titulo']}%";
        }
        
        if (!empty($filtros['autor'])) {
            $condiciones[] = "autor_nombre LIKE :autor";
            $parametros['autor'] = "%{$filtros['autor']}%";
        }
        
        if (!empty($filtros['categoria_id'])) {
            $condiciones[] = "categoria_id = :categoria_id";
            $parametros['categoria_id'] = $filtros['categoria_id'];
        }
        
        if (!empty($filtros['estado'])) {
            $condiciones[] = "estado = :estado";
            $parametros['estado'] = $filtros['estado'];
        }
        
        if (!empty($filtros['isbn'])) {
            $condiciones[] = "isbn = :isbn";
            $parametros['isbn'] = $filtros['isbn'];
        }
        
        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(' AND ', $condiciones);
        }
        
        $sql .= " ORDER BY titulo ASC LIMIT {$limite} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar libros por múltiples criterios
     * 
     * @param string $termino
     * @param int $limite
     * @return array
     */
    public function buscarLibros(string $termino, int $limite = 20): array 
    {
        $sql = "SELECT * FROM vista_libros_completa 
                WHERE titulo LIKE :termino 
                   OR autor_nombre LIKE :termino 
                   OR isbn LIKE :termino 
                   OR categoria_nombre LIKE :termino
                ORDER BY titulo ASC 
                LIMIT {$limite}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['termino' => "%{$termino}%"]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener libros disponibles
     * 
     * @param int $limite
     * @return array
     */
    public function obtenerDisponibles(int $limite = 20): array 
    {
        return $this->obtenerTodos(['estado' => self::ESTADO_DISPONIBLE], 'titulo ASC', $limite);
    }
    
    /**
     * Obtener libros prestados
     * 
     * @param int $limite
     * @return array
     */
    public function obtenerPrestados(int $limite = 20): array 
    {
        return $this->obtenerTodos(['estado' => self::ESTADO_PRESTADO], 'titulo ASC', $limite);
    }
    
    /**
     * Cambiar estado del libro
     * 
     * @param int $id
     * @param string $nuevoEstado
     * @return bool
     */
    public function cambiarEstado(int $id, string $nuevoEstado): bool 
    {
        $estadosValidos = [
            self::ESTADO_DISPONIBLE, 
            self::ESTADO_PRESTADO, 
            self::ESTADO_MANTENIMIENTO, 
            self::ESTADO_PERDIDO
        ];
        
        if (!in_array($nuevoEstado, $estadosValidos)) {
            throw new InvalidArgumentException('Estado no válido');
        }
        
        return $this->actualizar($id, ['estado' => $nuevoEstado]);
    }
    
    /**
     * Verificar si el libro está disponible para préstamo
     * 
     * @param int $id
     * @return bool
     */
    public function estaDisponible(int $id): bool 
    {
        $libro = $this->obtenerPorId($id);
        return $libro && $libro['estado'] === self::ESTADO_DISPONIBLE;
    }
    
    /**
     * Obtener estadísticas de libros
     * 
     * @return array
     */
    public function obtenerEstadisticas(): array 
    {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN estado = 'disponible' THEN 1 ELSE 0 END) as disponibles,
                    SUM(CASE WHEN estado = 'prestado' THEN 1 ELSE 0 END) as prestados,
                    SUM(CASE WHEN estado = 'mantenimiento' THEN 1 ELSE 0 END) as mantenimiento,
                    SUM(CASE WHEN estado = 'perdido' THEN 1 ELSE 0 END) as perdidos
                FROM {$this->tabla}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Validar formato ISBN
     * 
     * @param string $isbn
     * @return bool
     */
    private function validarISBN(string $isbn): bool 
    {
        // Remover guiones y espacios
        $isbn = preg_replace('/[\s-]/', '', $isbn);
        
        // Validar ISBN-10 o ISBN-13
        if (strlen($isbn) === 10) {
            return $this->validarISBN10($isbn);
        } elseif (strlen($isbn) === 13) {
            return $this->validarISBN13($isbn);
        }
        
        return false;
    }
    
    /**
     * Validar ISBN-10
     * 
     * @param string $isbn
     * @return bool
     */
    private function validarISBN10(string $isbn): bool 
    {
        if (!preg_match('/^\d{9}[\dX]$/', $isbn)) {
            return false;
        }
        
        $suma = 0;
        for ($i = 0; $i < 9; $i++) {
            $suma += (int)$isbn[$i] * (10 - $i);
        }
        
        $checksum = $isbn[9] === 'X' ? 10 : (int)$isbn[9];
        
        return ($suma + $checksum) % 11 === 0;
    }
    
    /**
     * Validar ISBN-13
     * 
     * @param string $isbn
     * @return bool
     */
    private function validarISBN13(string $isbn): bool 
    {
        if (!preg_match('/^\d{13}$/', $isbn)) {
            return false;
        }
        
        $suma = 0;
        for ($i = 0; $i < 12; $i++) {
            $suma += (int)$isbn[$i] * ($i % 2 === 0 ? 1 : 3);
        }
        
        $checksum = (10 - ($suma % 10)) % 10;
        
        return $checksum === (int)$isbn[12];
    }
    
    /**
     * Verificar si existe un ISBN
     * 
     * @param string $isbn
     * @return bool
     */
    private function existeISBN(string $isbn): bool 
    {
        return $this->existe(['isbn' => $isbn]);
    }
}