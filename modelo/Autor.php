<?php
/**
 * BIBLIOTECH - Modelo Autor
 * Representa la entidad autor en la biblioteca
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/ModeloBase.php';

class Autor extends ModeloBase 
{
    protected $tabla = 'autores';
    
    // Campos permitidos para inserción/actualización
    private $camposPermitidos = [
        'nombre', 'bio', 'nacionalidad', 'fecha_nacimiento', 
        'fecha_muerte', 'imagen_url'
    ];
    
    // Campos requeridos
    private $camposRequeridos = ['nombre'];
    
    /**
     * Crear un nuevo autor
     * 
     * @param array $datos
     * @return int|false ID del autor creado o false si hay error
     */
    public function crearAutor(array $datos) 
    {
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar campos requeridos
        $errores = $this->validarRequeridos($datosSanitizados, $this->camposRequeridos);
        if (!empty($errores)) {
            throw new InvalidArgumentException(implode(', ', $errores));
        }
        
        // Validar fechas si se proporcionan
        if (isset($datosSanitizados['fecha_nacimiento'])) {
            if (!$this->validarFecha($datosSanitizados['fecha_nacimiento'])) {
                throw new InvalidArgumentException('Fecha de nacimiento no válida');
            }
        }
        
        if (isset($datosSanitizados['fecha_muerte'])) {
            if (!$this->validarFecha($datosSanitizados['fecha_muerte'])) {
                throw new InvalidArgumentException('Fecha de muerte no válida');
            }
            
            // Validar que la fecha de muerte sea posterior a la de nacimiento
            if (isset($datosSanitizados['fecha_nacimiento'])) {
                if ($datosSanitizados['fecha_muerte'] <= $datosSanitizados['fecha_nacimiento']) {
                    throw new InvalidArgumentException('La fecha de muerte debe ser posterior a la fecha de nacimiento');
                }
            }
        }
        
        // Verificar que no exista un autor con el mismo nombre
        if ($this->existeNombre($datosSanitizados['nombre'])) {
            throw new InvalidArgumentException('Ya existe un autor con este nombre');
        }
        
        return $this->crear($datosSanitizados);
    }
    
    /**
     * Actualizar un autor
     * 
     * @param int $id
     * @param array $datos
     * @return bool
     */
    public function actualizarAutor(int $id, array $datos): bool 
    {
        // Verificar que el autor existe
        if (!$this->obtenerPorId($id)) {
            throw new InvalidArgumentException('El autor no existe');
        }
        
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar fechas si se están actualizando
        if (isset($datosSanitizados['fecha_nacimiento'])) {
            if (!$this->validarFecha($datosSanitizados['fecha_nacimiento'])) {
                throw new InvalidArgumentException('Fecha de nacimiento no válida');
            }
        }
        
        if (isset($datosSanitizados['fecha_muerte'])) {
            if (!$this->validarFecha($datosSanitizados['fecha_muerte'])) {
                throw new InvalidArgumentException('Fecha de muerte no válida');
            }
        }
        
        // Verificar que no exista otro autor con el mismo nombre
        if (isset($datosSanitizados['nombre'])) {
            $autorConNombre = $this->obtenerPorNombre($datosSanitizados['nombre']);
            if ($autorConNombre && $autorConNombre['id'] != $id) {
                throw new InvalidArgumentException('Ya existe otro autor con este nombre');
            }
        }
        
        return $this->actualizar($id, $datosSanitizados);
    }
    
    /**
     * Obtener autor por nombre
     * 
     * @param string $nombre
     * @return array|null
     */
    public function obtenerPorNombre(string $nombre): ?array 
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE nombre = :nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['nombre' => $nombre]);
        
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
    
    /**
     * Buscar autores por nombre
     * 
     * @param string $termino
     * @param int $limite
     * @return array
     */
    public function buscarPorNombre(string $termino, int $limite = 20): array 
    {
        return $this->buscar('nombre', $termino, $limite);
    }
    
    /**
     * Obtener autores por nacionalidad
     * 
     * @param string $nacionalidad
     * @param int $limite
     * @return array
     */
    public function obtenerPorNacionalidad(string $nacionalidad, int $limite = 20): array 
    {
        return $this->obtenerTodos(['nacionalidad' => $nacionalidad], 'nombre ASC', $limite);
    }
    
    /**
     * Obtener autores con sus libros
     * 
     * @param int $autorId
     * @return array
     */
    public function obtenerConLibros(int $autorId): array 
    {
        $sql = "SELECT 
                    a.*,
                    COUNT(l.id) as total_libros,
                    GROUP_CONCAT(l.titulo SEPARATOR ', ') as libros_titulos
                FROM {$this->tabla} a
                LEFT JOIN libros l ON a.id = l.autor_id
                WHERE a.id = :autor_id
                GROUP BY a.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['autor_id' => $autorId]);
        
        $resultado = $stmt->fetch();
        return $resultado ?: [];
    }
    
    /**
     * Obtener todos los autores con estadísticas de libros
     * 
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function obtenerConEstadisticas(int $limite = 20, int $offset = 0): array 
    {
        $sql = "SELECT 
                    a.*,
                    COUNT(l.id) as total_libros,
                    SUM(CASE WHEN l.estado = 'disponible' THEN 1 ELSE 0 END) as libros_disponibles,
                    SUM(CASE WHEN l.estado = 'prestado' THEN 1 ELSE 0 END) as libros_prestados
                FROM {$this->tabla} a
                LEFT JOIN libros l ON a.id = l.autor_id
                GROUP BY a.id
                ORDER BY a.nombre ASC
                LIMIT {$limite} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener autores más populares (con más libros)
     * 
     * @param int $limite
     * @return array
     */
    public function obtenerMasPopulares(int $limite = 10): array 
    {
        $sql = "SELECT 
                    a.*,
                    COUNT(l.id) as total_libros
                FROM {$this->tabla} a
                INNER JOIN libros l ON a.id = l.autor_id
                GROUP BY a.id
                ORDER BY total_libros DESC, a.nombre ASC
                LIMIT {$limite}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener nacionalidades disponibles
     * 
     * @return array
     */
    public function obtenerNacionalidades(): array 
    {
        $sql = "SELECT DISTINCT nacionalidad 
                FROM {$this->tabla} 
                WHERE nacionalidad IS NOT NULL 
                ORDER BY nacionalidad ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Eliminar autor (solo si no tiene libros asociados)
     * 
     * @param int $id
     * @return bool
     */
    public function eliminarAutor(int $id): bool 
    {
        // Verificar que no tenga libros asociados
        if ($this->tieneLibros($id)) {
            throw new InvalidArgumentException('No se puede eliminar el autor porque tiene libros asociados');
        }
        
        return $this->eliminar($id);
    }
    
    /**
     * Verificar si el autor tiene libros asociados
     * 
     * @param int $id
     * @return bool
     */
    public function tieneLibros(int $id): bool 
    {
        $sql = "SELECT COUNT(*) FROM libros WHERE autor_id = :autor_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['autor_id' => $id]);
        
        return (int) $stmt->fetchColumn() > 0;
    }
    
    /**
     * Calcular edad del autor
     * 
     * @param array $autor
     * @return int|null
     */
    public function calcularEdad(array $autor): ?int 
    {
        if (empty($autor['fecha_nacimiento'])) {
            return null;
        }
        
        $fechaNacimiento = new DateTime($autor['fecha_nacimiento']);
        $fechaReferencia = !empty($autor['fecha_muerte']) 
            ? new DateTime($autor['fecha_muerte']) 
            : new DateTime();
        
        return $fechaNacimiento->diff($fechaReferencia)->y;
    }
    
    /**
     * Obtener estadísticas de autores
     * 
     * @return array
     */
    public function obtenerEstadisticas(): array 
    {
        $sql = "SELECT 
                    COUNT(*) as total_autores,
                    COUNT(CASE WHEN fecha_muerte IS NULL THEN 1 END) as autores_vivos,
                    COUNT(CASE WHEN fecha_muerte IS NOT NULL THEN 1 END) as autores_fallecidos,
                    COUNT(DISTINCT nacionalidad) as nacionalidades_diferentes
                FROM {$this->tabla}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Validar formato de fecha
     * 
     * @param string $fecha
     * @return bool
     */
    private function validarFecha(string $fecha): bool 
    {
        $formatosValidos = ['Y-m-d', 'd/m/Y', 'd-m-Y'];
        
        foreach ($formatosValidos as $formato) {
            $fechaObj = DateTime::createFromFormat($formato, $fecha);
            if ($fechaObj && $fechaObj->format($formato) === $fecha) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Verificar si existe un autor con el nombre dado
     * 
     * @param string $nombre
     * @return bool
     */
    private function existeNombre(string $nombre): bool 
    {
        return $this->existe(['nombre' => $nombre]);
    }
}