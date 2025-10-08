<?php
/**
 * BIBLIOTECH - Modelo Base
 * Clase abstracta que implementa funcionalidades comunes para todos los modelos
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

abstract class ModeloBase 
{
    protected $db;
    protected $tabla;
    protected $campoId = 'id';
    
    /**
     * Constructor - Inicializa la conexión a la base de datos
     */
    public function __construct() 
    {
        $this->db = obtenerDB();
    }
    
    /**
     * Obtener todos los registros
     * 
     * @param array $condiciones Condiciones WHERE opcionales
     * @param string $orden Campo de ordenamiento
     * @param int $limite Límite de registros
     * @return array
     */
    public function obtenerTodos(array $condiciones = [], string $orden = '', int $limite = 0): array 
    {
        $sql = "SELECT * FROM {$this->tabla}";
        $parametros = [];
        
        if (!empty($condiciones)) {
            $clausulasWhere = [];
            foreach ($condiciones as $campo => $valor) {
                $clausulasWhere[] = "{$campo} = :{$campo}";
                $parametros[$campo] = $valor;
            }
            $sql .= " WHERE " . implode(' AND ', $clausulasWhere);
        }
        
        if (!empty($orden)) {
            $sql .= " ORDER BY {$orden}";
        }
        
        if ($limite > 0) {
            $sql .= " LIMIT {$limite}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener un registro por ID
     * 
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId(int $id): ?array 
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->campoId} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
    
    /**
     * Crear un nuevo registro
     * 
     * @param array $datos
     * @return int ID del registro creado
     */
    public function crear(array $datos): int 
    {
        $campos = array_keys($datos);
        $placeholders = ':' . implode(', :', $campos);
        
        $sql = "INSERT INTO {$this->tabla} (" . implode(', ', $campos) . ") VALUES ({$placeholders})";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($datos);
        
        return (int) $this->db->lastInsertId();
    }
    
    /**
     * Actualizar un registro
     * 
     * @param int $id
     * @param array $datos
     * @return bool
     */
    public function actualizar(int $id, array $datos): bool 
    {
        $campos = [];
        foreach (array_keys($datos) as $campo) {
            $campos[] = "{$campo} = :{$campo}";
        }
        
        $sql = "UPDATE {$this->tabla} SET " . implode(', ', $campos) . " WHERE {$this->campoId} = :id";
        
        $datos['id'] = $id;
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($datos);
    }
    
    /**
     * Eliminar un registro
     * 
     * @param int $id
     * @return bool
     */
    public function eliminar(int $id): bool 
    {
        $sql = "DELETE FROM {$this->tabla} WHERE {$this->campoId} = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Contar registros
     * 
     * @param array $condiciones
     * @return int
     */
    public function contar(array $condiciones = []): int 
    {
        $sql = "SELECT COUNT(*) FROM {$this->tabla}";
        $parametros = [];
        
        if (!empty($condiciones)) {
            $clausulasWhere = [];
            foreach ($condiciones as $campo => $valor) {
                $clausulasWhere[] = "{$campo} = :{$campo}";
                $parametros[$campo] = $valor;
            }
            $sql .= " WHERE " . implode(' AND ', $clausulasWhere);
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        
        return (int) $stmt->fetchColumn();
    }
    
    /**
     * Buscar registros con LIKE
     * 
     * @param string $campo
     * @param string $valor
     * @param int $limite
     * @return array
     */
    public function buscar(string $campo, string $valor, int $limite = 50): array 
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$campo} LIKE :valor LIMIT {$limite}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['valor' => "%{$valor}%"]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Verificar si existe un registro
     * 
     * @param array $condiciones
     * @return bool
     */
    public function existe(array $condiciones): bool 
    {
        return $this->contar($condiciones) > 0;
    }
    
    /**
     * Sanitizar datos de entrada
     * 
     * @param array $datos
     * @param array $camposPermitidos
     * @return array
     */
    protected function sanitizarDatos(array $datos, array $camposPermitidos): array 
    {
        $datosSanitizados = [];
        
        foreach ($camposPermitidos as $campo) {
            if (isset($datos[$campo])) {
                $valor = $datos[$campo];
                
                // Sanitizar según el tipo de dato
                if (is_string($valor)) {
                    $valor = trim($valor);
                    $valor = $valor === '' ? null : $valor;
                }
                
                $datosSanitizados[$campo] = $valor;
            }
        }
        
        return $datosSanitizados;
    }
    
    /**
     * Validar datos requeridos
     * 
     * @param array $datos
     * @param array $camposRequeridos
     * @return array Errores de validación
     */
    protected function validarRequeridos(array $datos, array $camposRequeridos): array 
    {
        $errores = [];
        
        foreach ($camposRequeridos as $campo) {
            if (!isset($datos[$campo]) || empty($datos[$campo])) {
                $errores[] = "El campo {$campo} es requerido";
            }
        }
        
        return $errores;
    }
}