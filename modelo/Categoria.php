<?php
/**
 * BIBLIOTECH - Modelo Categoria
 * Representa la entidad categoría en la biblioteca
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/ModeloBase.php';

class Categoria extends ModeloBase 
{
    protected $tabla = 'categorias';
    
    // Campos permitidos para inserción/actualización
    private $camposPermitidos = [
        'nombre', 'slug', 'descripcion', 'color'
    ];
    
    // Campos requeridos
    private $camposRequeridos = ['nombre'];
    
    /**
     * Crear una nueva categoría
     * 
     * @param array $datos
     * @return int|false ID de la categoría creada o false si hay error
     */
    public function crearCategoria(array $datos) 
    {
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar campos requeridos
        $errores = $this->validarRequeridos($datosSanitizados, $this->camposRequeridos);
        if (!empty($errores)) {
            throw new InvalidArgumentException(implode(', ', $errores));
        }
        
        // Generar slug si no se proporciona
        if (empty($datosSanitizados['slug'])) {
            $datosSanitizados['slug'] = $this->generarSlug($datosSanitizados['nombre']);
        } else {
            $datosSanitizados['slug'] = $this->generarSlug($datosSanitizados['slug']);
        }
        
        // Verificar que el slug sea único
        if ($this->existeSlug($datosSanitizados['slug'])) {
            $datosSanitizados['slug'] = $this->generarSlugUnico($datosSanitizados['slug']);
        }
        
        // Validar color si se proporciona
        if (isset($datosSanitizados['color']) && !empty($datosSanitizados['color'])) {
            if (!$this->validarColor($datosSanitizados['color'])) {
                throw new InvalidArgumentException('El color debe estar en formato hexadecimal (#RRGGBB)');
            }
        } else {
            $datosSanitizados['color'] = '#FFD700'; // Color por defecto (dorado Umbreon)
        }
        
        // Verificar que no exista una categoría con el mismo nombre
        if ($this->existeNombre($datosSanitizados['nombre'])) {
            throw new InvalidArgumentException('Ya existe una categoría con este nombre');
        }
        
        return $this->crear($datosSanitizados);
    }
    
    /**
     * Actualizar una categoría
     * 
     * @param int $id
     * @param array $datos
     * @return bool
     */
    public function actualizarCategoria(int $id, array $datos): bool 
    {
        // Verificar que la categoría existe
        if (!$this->obtenerPorId($id)) {
            throw new InvalidArgumentException('La categoría no existe');
        }
        
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Actualizar slug si se cambia el nombre
        if (isset($datosSanitizados['nombre']) && !isset($datosSanitizados['slug'])) {
            $datosSanitizados['slug'] = $this->generarSlug($datosSanitizados['nombre']);
        } elseif (isset($datosSanitizados['slug'])) {
            $datosSanitizados['slug'] = $this->generarSlug($datosSanitizados['slug']);
        }
        
        // Verificar que el slug sea único (excluyendo la categoría actual)
        if (isset($datosSanitizados['slug'])) {
            $categoriaConSlug = $this->obtenerPorSlug($datosSanitizados['slug']);
            if ($categoriaConSlug && $categoriaConSlug['id'] != $id) {
                $datosSanitizados['slug'] = $this->generarSlugUnico($datosSanitizados['slug']);
            }
        }
        
        // Validar color si se está actualizando
        if (isset($datosSanitizados['color']) && !empty($datosSanitizados['color'])) {
            if (!$this->validarColor($datosSanitizados['color'])) {
                throw new InvalidArgumentException('El color debe estar en formato hexadecimal (#RRGGBB)');
            }
        }
        
        // Verificar que no exista otra categoría con el mismo nombre
        if (isset($datosSanitizados['nombre'])) {
            $categoriaConNombre = $this->obtenerPorNombre($datosSanitizados['nombre']);
            if ($categoriaConNombre && $categoriaConNombre['id'] != $id) {
                throw new InvalidArgumentException('Ya existe otra categoría con este nombre');
            }
        }
        
        return $this->actualizar($id, $datosSanitizados);
    }
    
    /**
     * Obtener categoría por slug
     * 
     * @param string $slug
     * @return array|null
     */
    public function obtenerPorSlug(string $slug): ?array 
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE slug = :slug";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
    
    /**
     * Obtener categoría por nombre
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
     * Obtener categorías con estadísticas de libros
     * 
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function obtenerConEstadisticas(int $limite = 20, int $offset = 0): array 
    {
        $sql = "SELECT 
                    c.*,
                    COUNT(l.id) as total_libros,
                    SUM(CASE WHEN l.estado = 'disponible' THEN 1 ELSE 0 END) as libros_disponibles,
                    SUM(CASE WHEN l.estado = 'prestado' THEN 1 ELSE 0 END) as libros_prestados
                FROM {$this->tabla} c
                LEFT JOIN libros l ON c.id = l.categoria_id
                GROUP BY c.id
                ORDER BY c.nombre ASC
                LIMIT {$limite} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener categorías más populares (con más libros)
     * 
     * @param int $limite
     * @return array
     */
    public function obtenerMasPopulares(int $limite = 10): array 
    {
        $sql = "SELECT 
                    c.*,
                    COUNT(l.id) as total_libros
                FROM {$this->tabla} c
                INNER JOIN libros l ON c.id = l.categoria_id
                GROUP BY c.id
                ORDER BY total_libros DESC, c.nombre ASC
                LIMIT {$limite}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar categorías por nombre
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
     * Obtener categoría con sus libros
     * 
     * @param int $categoriaId
     * @return array
     */
    public function obtenerConLibros(int $categoriaId): array 
    {
        $sql = "SELECT 
                    c.*,
                    COUNT(l.id) as total_libros,
                    GROUP_CONCAT(l.titulo SEPARATOR ', ') as libros_titulos
                FROM {$this->tabla} c
                LEFT JOIN libros l ON c.id = l.categoria_id
                WHERE c.id = :categoria_id
                GROUP BY c.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['categoria_id' => $categoriaId]);
        
        $resultado = $stmt->fetch();
        return $resultado ?: [];
    }
    
    /**
     * Eliminar categoría (solo si no tiene libros asociados)
     * 
     * @param int $id
     * @return bool
     */
    public function eliminarCategoria(int $id): bool 
    {
        // Verificar que no tenga libros asociados
        if ($this->tieneLibros($id)) {
            throw new InvalidArgumentException('No se puede eliminar la categoría porque tiene libros asociados');
        }
        
        return $this->eliminar($id);
    }
    
    /**
     * Verificar si la categoría tiene libros asociados
     * 
     * @param int $id
     * @return bool
     */
    public function tieneLibros(int $id): bool 
    {
        $sql = "SELECT COUNT(*) FROM libros WHERE categoria_id = :categoria_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['categoria_id' => $id]);
        
        return (int) $stmt->fetchColumn() > 0;
    }
    
    /**
     * Obtener estadísticas de categorías
     * 
     * @return array
     */
    public function obtenerEstadisticas(): array 
    {
        $sql = "SELECT 
                    COUNT(*) as total_categorias,
                    AVG(libros_por_categoria.total_libros) as promedio_libros_por_categoria
                FROM {$this->tabla} c
                LEFT JOIN (
                    SELECT categoria_id, COUNT(*) as total_libros 
                    FROM libros 
                    GROUP BY categoria_id
                ) libros_por_categoria ON c.id = libros_por_categoria.categoria_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Generar slug a partir de un texto
     * 
     * @param string $texto
     * @return string
     */
    private function generarSlug(string $texto): string 
    {
        // Convertir a minúsculas
        $slug = strtolower($texto);
        
        // Reemplazar caracteres especiales
        $slug = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ñ', 'ü'],
            ['a', 'e', 'i', 'o', 'u', 'n', 'u'],
            $slug
        );
        
        // Reemplazar espacios y caracteres no alfanuméricos con guiones
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        
        // Remover guiones del inicio y final
        $slug = trim($slug, '-');
        
        return $slug;
    }
    
    /**
     * Generar slug único
     * 
     * @param string $slug
     * @return string
     */
    private function generarSlugUnico(string $slug): string 
    {
        $slugOriginal = $slug;
        $contador = 1;
        
        while ($this->existeSlug($slug)) {
            $slug = $slugOriginal . '-' . $contador;
            $contador++;
        }
        
        return $slug;
    }
    
    /**
     * Validar formato de color hexadecimal
     * 
     * @param string $color
     * @return bool
     */
    private function validarColor(string $color): bool 
    {
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $color);
    }
    
    /**
     * Verificar si existe un slug
     * 
     * @param string $slug
     * @return bool
     */
    private function existeSlug(string $slug): bool 
    {
        return $this->existe(['slug' => $slug]);
    }
    
    /**
     * Verificar si existe una categoría con el nombre dado
     * 
     * @param string $nombre
     * @return bool
     */
    private function existeNombre(string $nombre): bool 
    {
        return $this->existe(['nombre' => $nombre]);
    }
}