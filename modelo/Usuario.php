<?php
/**
 * BIBLIOTECH - Modelo Usuario
 * Representa la entidad usuario en la biblioteca
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/ModeloBase.php';

class Usuario extends ModeloBase 
{
    protected $tabla = 'usuarios';
    
    // Tipos de usuario
    const TIPO_USUARIO = 'usuario';
    const TIPO_BIBLIOTECARIO = 'bibliotecario';
    const TIPO_ADMINISTRADOR = 'administrador';
    
    // Estados de usuario
    const ESTADO_ACTIVO = 'activo';
    const ESTADO_INACTIVO = 'inactivo';
    const ESTADO_SUSPENDIDO = 'suspendido';
    
    // Campos permitidos para inserción/actualización
    private $camposPermitidos = [
        'nombre', 'apellidos', 'email', 'telefono', 'direccion', 
        'password_hash', 'tipo', 'estado'
    ];
    
    // Campos requeridos
    private $camposRequeridos = ['nombre', 'email'];
    
    /**
     * Crear un nuevo usuario
     * 
     * @param array $datos
     * @return int|false ID del usuario creado o false si hay error
     */
    public function crearUsuario(array $datos) 
    {
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar campos requeridos
        $errores = $this->validarRequeridos($datosSanitizados, $this->camposRequeridos);
        if (!empty($errores)) {
            throw new InvalidArgumentException(implode(', ', $errores));
        }
        
        // Validar email
        if (!$this->validarEmail($datosSanitizados['email'])) {
            throw new InvalidArgumentException('El email no tiene un formato válido');
        }
        
        // Verificar que el email no exista
        if ($this->existeEmail($datosSanitizados['email'])) {
            throw new InvalidArgumentException('Ya existe un usuario con este email');
        }
        
        // Validar y hashear contraseña si se proporciona
        if (isset($datosSanitizados['password_hash']) && !empty($datosSanitizados['password_hash'])) {
            if (!$this->validarPassword($datosSanitizados['password_hash'])) {
                throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres');
            }
            $datosSanitizados['password_hash'] = $this->hashearPassword($datosSanitizados['password_hash']);
        }
        
        // Establecer valores por defecto
        $datosSanitizados['tipo'] = $datosSanitizados['tipo'] ?? self::TIPO_USUARIO;
        $datosSanitizados['estado'] = $datosSanitizados['estado'] ?? self::ESTADO_ACTIVO;
        
        // Validar tipo de usuario
        if (!$this->validarTipo($datosSanitizados['tipo'])) {
            throw new InvalidArgumentException('Tipo de usuario no válido');
        }
        
        // Validar estado de usuario
        if (!$this->validarEstado($datosSanitizados['estado'])) {
            throw new InvalidArgumentException('Estado de usuario no válido');
        }
        
        return $this->crear($datosSanitizados);
    }
    
    /**
     * Actualizar un usuario
     * 
     * @param int $id
     * @param array $datos
     * @return bool
     */
    public function actualizarUsuario(int $id, array $datos): bool 
    {
        // Verificar que el usuario existe
        if (!$this->obtenerPorId($id)) {
            throw new InvalidArgumentException('El usuario no existe');
        }
        
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar email si se está actualizando
        if (isset($datosSanitizados['email'])) {
            if (!$this->validarEmail($datosSanitizados['email'])) {
                throw new InvalidArgumentException('El email no tiene un formato válido');
            }
            
            // Verificar que el email no exista en otro usuario
            $usuarioConEmail = $this->obtenerPorEmail($datosSanitizados['email']);
            if ($usuarioConEmail && $usuarioConEmail['id'] != $id) {
                throw new InvalidArgumentException('Ya existe otro usuario con este email');
            }
        }
        
        // Validar y hashear contraseña si se está actualizando
        if (isset($datosSanitizados['password_hash']) && !empty($datosSanitizados['password_hash'])) {
            if (!$this->validarPassword($datosSanitizados['password_hash'])) {
                throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres');
            }
            $datosSanitizados['password_hash'] = $this->hashearPassword($datosSanitizados['password_hash']);
        }
        
        // Validar tipo si se está actualizando
        if (isset($datosSanitizados['tipo']) && !$this->validarTipo($datosSanitizados['tipo'])) {
            throw new InvalidArgumentException('Tipo de usuario no válido');
        }
        
        // Validar estado si se está actualizando
        if (isset($datosSanitizados['estado']) && !$this->validarEstado($datosSanitizados['estado'])) {
            throw new InvalidArgumentException('Estado de usuario no válido');
        }
        
        return $this->actualizar($id, $datosSanitizados);
    }
    
    /**
     * Obtener usuario por email
     * 
     * @param string $email
     * @return array|null
     */
    public function obtenerPorEmail(string $email): ?array 
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
    
    /**
     * Autenticar usuario
     * 
     * @param string $email
     * @param string $password
     * @return array|null
     */
    public function autenticar(string $email, string $password): ?array 
    {
        $usuario = $this->obtenerPorEmail($email);
        
        if (!$usuario) {
            return null;
        }
        
        // Verificar que el usuario esté activo
        if ($usuario['estado'] !== self::ESTADO_ACTIVO) {
            throw new InvalidArgumentException('Usuario inactivo o suspendido');
        }
        
        // Verificar contraseña
        if (!password_verify($password, $usuario['password_hash'])) {
            return null;
        }
        
        // Actualizar último acceso
        $this->actualizarUltimoAcceso($usuario['id']);
        
        // Remover hash de contraseña del resultado
        unset($usuario['password_hash']);
        
        return $usuario;
    }
    
    /**
     * Cambiar contraseña
     * 
     * @param int $id
     * @param string $passwordActual
     * @param string $passwordNueva
     * @return bool
     */
    public function cambiarPassword(int $id, string $passwordActual, string $passwordNueva): bool 
    {
        $usuario = $this->obtenerPorId($id);
        
        if (!$usuario) {
            throw new InvalidArgumentException('Usuario no encontrado');
        }
        
        // Verificar contraseña actual
        if (!password_verify($passwordActual, $usuario['password_hash'])) {
            throw new InvalidArgumentException('Contraseña actual incorrecta');
        }
        
        // Validar nueva contraseña
        if (!$this->validarPassword($passwordNueva)) {
            throw new InvalidArgumentException('La nueva contraseña debe tener al menos 8 caracteres');
        }
        
        // Actualizar contraseña
        return $this->actualizar($id, [
            'password_hash' => $this->hashearPassword($passwordNueva)
        ]);
    }
    
    /**
     * Obtener usuarios con estadísticas de préstamos
     * 
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function obtenerConEstadisticas(int $limite = 20, int $offset = 0): array 
    {
        $sql = "SELECT 
                    u.*,
                    COUNT(p.id) as total_prestamos,
                    SUM(CASE WHEN p.estado = 'activo' THEN 1 ELSE 0 END) as prestamos_activos,
                    SUM(CASE WHEN p.estado = 'vencido' THEN 1 ELSE 0 END) as prestamos_vencidos,
                    MAX(p.created_at) as ultimo_prestamo
                FROM {$this->tabla} u
                LEFT JOIN prestamos p ON u.id = p.usuario_id
                GROUP BY u.id
                ORDER BY u.nombre ASC, u.apellidos ASC
                LIMIT {$limite} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar usuarios
     * 
     * @param string $termino
     * @param int $limite
     * @return array
     */
    public function buscarUsuarios(string $termino, int $limite = 20): array 
    {
        $sql = "SELECT * FROM {$this->tabla} 
                WHERE nombre LIKE :termino 
                   OR apellidos LIKE :termino 
                   OR email LIKE :termino
                ORDER BY nombre ASC, apellidos ASC
                LIMIT {$limite}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['termino' => "%{$termino}%"]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener usuarios por tipo
     * 
     * @param string $tipo
     * @param int $limite
     * @return array
     */
    public function obtenerPorTipo(string $tipo, int $limite = 20): array 
    {
        return $this->obtenerTodos(['tipo' => $tipo], 'nombre ASC, apellidos ASC', $limite);
    }
    
    /**
     * Obtener usuarios activos
     * 
     * @param int $limite
     * @return array
     */
    public function obtenerActivos(int $limite = 20): array 
    {
        return $this->obtenerTodos(['estado' => self::ESTADO_ACTIVO], 'nombre ASC, apellidos ASC', $limite);
    }
    
    /**
     * Suspender usuario
     * 
     * @param int $id
     * @return bool
     */
    public function suspender(int $id): bool 
    {
        return $this->actualizar($id, ['estado' => self::ESTADO_SUSPENDIDO]);
    }
    
    /**
     * Activar usuario
     * 
     * @param int $id
     * @return bool
     */
    public function activar(int $id): bool 
    {
        return $this->actualizar($id, ['estado' => self::ESTADO_ACTIVO]);
    }
    
    /**
     * Verificar si el usuario puede realizar préstamos
     * 
     * @param int $id
     * @return bool
     */
    public function puedePrestar(int $id): bool 
    {
        $usuario = $this->obtenerPorId($id);
        
        if (!$usuario || $usuario['estado'] !== self::ESTADO_ACTIVO) {
            return false;
        }
        
        // Verificar si tiene préstamos vencidos
        $sql = "SELECT COUNT(*) FROM prestamos 
                WHERE usuario_id = :usuario_id 
                AND estado = 'vencido'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['usuario_id' => $id]);
        
        return (int) $stmt->fetchColumn() === 0;
    }
    
    /**
     * Obtener estadísticas de usuarios
     * 
     * @return array
     */
    public function obtenerEstadisticas(): array 
    {
        $sql = "SELECT 
                    COUNT(*) as total_usuarios,
                    SUM(CASE WHEN estado = 'activo' THEN 1 ELSE 0 END) as usuarios_activos,
                    SUM(CASE WHEN estado = 'inactivo' THEN 1 ELSE 0 END) as usuarios_inactivos,
                    SUM(CASE WHEN estado = 'suspendido' THEN 1 ELSE 0 END) as usuarios_suspendidos,
                    SUM(CASE WHEN tipo = 'usuario' THEN 1 ELSE 0 END) as usuarios_regulares,
                    SUM(CASE WHEN tipo = 'bibliotecario' THEN 1 ELSE 0 END) as bibliotecarios,
                    SUM(CASE WHEN tipo = 'administrador' THEN 1 ELSE 0 END) as administradores
                FROM {$this->tabla}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Actualizar último acceso
     * 
     * @param int $id
     * @return bool
     */
    private function actualizarUltimoAcceso(int $id): bool 
    {
        $sql = "UPDATE {$this->tabla} SET ultimo_acceso = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Validar email
     * 
     * @param string $email
     * @return bool
     */
    private function validarEmail(string $email): bool 
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validar contraseña
     * 
     * @param string $password
     * @return bool
     */
    private function validarPassword(string $password): bool 
    {
        return strlen($password) >= 8;
    }
    
    /**
     * Hashear contraseña
     * 
     * @param string $password
     * @return string
     */
    private function hashearPassword(string $password): string 
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    /**
     * Validar tipo de usuario
     * 
     * @param string $tipo
     * @return bool
     */
    private function validarTipo(string $tipo): bool 
    {
        $tiposValidos = [self::TIPO_USUARIO, self::TIPO_BIBLIOTECARIO, self::TIPO_ADMINISTRADOR];
        return in_array($tipo, $tiposValidos);
    }
    
    /**
     * Validar estado de usuario
     * 
     * @param string $estado
     * @return bool
     */
    private function validarEstado(string $estado): bool 
    {
        $estadosValidos = [self::ESTADO_ACTIVO, self::ESTADO_INACTIVO, self::ESTADO_SUSPENDIDO];
        return in_array($estado, $estadosValidos);
    }
    
    /**
     * Verificar si existe un email
     * 
     * @param string $email
     * @return bool
     */
    private function existeEmail(string $email): bool 
    {
        return $this->existe(['email' => $email]);
    }
}