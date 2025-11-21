<?php
class Usuario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Registra un nuevo usuario después de verificar que la cédula sea única.
     * El campo 'activo' se establece automáticamente en FALSE por defecto en la BD.
     * @param array 
     * @return bool 
     */
    public function registrar($datos) {
        // 1. Verificar unicidad de la cédula
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE cedula = ?");
        $stmt->execute([$datos['cedula']]);
        if ($stmt->fetch()) {
            return false; // La cédula ya existe
        } 

        // 2. Insertar nuevo usuario (activo = FALSE por defecto)
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nombre, cedula, fecha_nacimiento, sexo, tipo) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$datos['nombre'], $datos['cedula'], $datos['fecha_nacimiento'], $datos['sexo'], $datos['tipo']]);
    }

    /**
     * Lista todos los usuarios con estado 'activo' en FALSE.
     * @return array
     */
    public function listarInactivos() {
        $stmt = $this->pdo->query("SELECT * FROM usuarios WHERE activo = FALSE");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Activa un usuario cambiando su estado a TRUE.
     * @param int 
     * @return bool 
     */
    public function activarUsuario($id) {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET activo = TRUE WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Busca un usuario por su cédula.
     * @param string 
     * @return array|false 
     */
    public function buscarPorCedula($cedula) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE cedula = ?");
        $stmt->execute([$cedula]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Modifica los datos de un usuario, EXCLUYENDO la cédula.
     * @param int 
     * @param array 
     * @return bool 
     */
    public function actualizar($id, $datos) {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET nombre = ?, fecha_nacimiento = ?, sexo = ?, tipo = ? WHERE id = ?");
        return $stmt->execute([$datos['nombre'], $datos['fecha_nacimiento'], $datos['sexo'], $datos['tipo'], $id]);
    }

    /**
     * Lista todos los usuarios activos, diferenciando tipo y contando libros prestados.
     * @return array Lista de usuarios con el conteo de préstamos activos.
     */
    public function listarUsuariosConPrestamos() {
        $sql = "
            SELECT 
                u.id, 
                u.nombre, 
                u.cedula, 
                u.tipo, 
                COUNT(p.id) AS libros_prestados
            FROM 
                usuarios u
            LEFT JOIN 
                prestamos p ON u.id = p.usuario_id AND p.fecha_devolucion IS NULL
            WHERE
                u.activo = TRUE
            GROUP BY 
                u.id, u.nombre, u.cedula, u.tipo
            ORDER BY 
                u.tipo, u.nombre
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>