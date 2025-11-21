<?php

class Bibliotecario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    /**
     * @param string $usuario
     * @param string $password
     * @return bool 
     * @global array $_SESSION
     */
    public function login($usuario, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM bibliotecarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {  
            $_SESSION['bibliotecario_id'] = $user['id'];
            return true;
        }
        return false;
    }

    public function activarUsuario($id) {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET activo = TRUE WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function listarUsuarios() {
        $sql = "
            SELECT 
                u.*, 
                COUNT(p.id) as libros_prestados 
            FROM 
                usuarios u 
            LEFT JOIN 
                prestamos p ON u.id = p.usuario_id AND p.fecha_devolucion IS NULL 
            GROUP BY 
                u.id
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function listarUsuariosActivos() {
        $stmt = $this->pdo->query("SELECT id, nombre, cedula FROM usuarios WHERE activo = TRUE ORDER BY nombre");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorCedula($cedula) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE cedula = ?");
        $stmt->execute([$cedula]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $datos) {
        $stmt = $this->pdo->prepare("
            UPDATE usuarios 
            SET nombre = ?, fecha_nacimiento = ?, sexo = ?, tipo = ? 
            WHERE id = ?");
        return $stmt->execute([
            $datos['nombre'], 
            $datos['fecha_nacimiento'], 
            $datos['sexo'], 
            $datos['tipo'], 
            $id
        ]);
    }

    public function crearCategoria($nombre) {
        $stmt = $this->pdo->prepare("INSERT INTO categorias (nombre) VALUES (?)");
        return $stmt->execute([$nombre]);
    }
    
    public function listarCategorias() {
        $stmt = $this->pdo->query("SELECT id, nombre FROM categorias ORDER BY nombre");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminarCategoria($id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM libros WHERE categoria_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            return ['success' => false, 'message' => 'No se puede eliminar la categoría. ' . $count . ' libros dependen de ella.'];
        }

        $stmt = $this->pdo->prepare("DELETE FROM categorias WHERE id = ?");
        if ($stmt->execute([$id])) {
            return ['success' => true, 'message' => 'Categoría eliminada con éxito.'];
        } else {
            return ['success' => false, 'message' => 'Error al intentar eliminar la categoría.'];
        }
    }

    public function crearLibro($datos) {
        
        $stmt = $this->pdo->prepare("INSERT INTO libros (nombre, isbn, codigo_ejemplar, categoria_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$datos['nombre'], $datos['isbn'], $datos['codigo_ejemplar'], $datos['categoria_id']]);
    }

    public function listarLibrosPorIsbn($isbn) {
        $stmt = $this->pdo->prepare("SELECT * FROM libros WHERE isbn = ?");
        $stmt->execute([$isbn]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarLibros() {
        $stmt = $this->pdo->query("SELECT l.*, c.nombre as categoria FROM libros l JOIN categorias c ON l.categoria_id = c.id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarEjemplaresDisponibles() {
        $stmt = $this->pdo->query("SELECT id, nombre, codigo_ejemplar FROM libros WHERE disponible = TRUE ORDER BY nombre, codigo_ejemplar");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function prestarLibro($usuario_id, $libro_id) {
        $stmt = $this->pdo->prepare("
            SELECT 
                u.tipo,
                (SELECT COUNT(p.id) FROM prestamos p WHERE p.usuario_id = u.id AND p.fecha_devolucion IS NULL) AS prestamos_activos
            FROM usuarios u 
            WHERE u.id = ? AND u.activo = TRUE
        ");
        $stmt->execute([$usuario_id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            return ['success' => false, 'message' => 'Usuario no encontrado o inactivo.'];
        }

        $prestamos_activos = $usuario['prestamos_activos'];
        $tipo = $usuario['tipo'];
        $limite = ($tipo == 'estudiante') ? 1 : 4;

        if ($prestamos_activos >= $limite) {
            return ['success' => false, 'message' => 'Límite de préstamo excedido para ' . $tipo . ': Ya tiene ' . $prestamos_activos . ' de ' . $limite . ' libros.'];
        }

        $stmt = $this->pdo->prepare("SELECT isbn FROM libros WHERE id = ? AND disponible = TRUE");
        $stmt->execute([$libro_id]);
        $libro = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$libro) {
            return ['success' => false, 'message' => 'El ejemplar no existe o no está marcado como disponible.'];
        }
        $isbn = $libro['isbn'];

        $stmt = $this->pdo->prepare("SELECT COUNT(*) AS total_ejemplares FROM libros WHERE isbn = ?");
        $stmt->execute([$isbn]);
        $total_ejemplares = $stmt->fetch(PDO::FETCH_ASSOC)['total_ejemplares'];

        $stmt = $this->pdo->prepare("
            SELECT COUNT(p.id) AS ejemplares_prestados 
            FROM prestamos p 
            JOIN libros l ON p.libro_id = l.id 
            WHERE l.isbn = ? AND p.fecha_devolucion IS NULL
        ");
        $stmt->execute([$isbn]);
        $ejemplares_prestados = $stmt->fetch(PDO::FETCH_ASSOC)['ejemplares_prestados'];
        
        $max_prestamos_permitidos = $total_ejemplares; 

        if ($ejemplares_prestados >= $max_prestamos_permitidos) {
        return ['success' => false, 'message' => 'Restricción de ejemplares: Máximo ' . $max_prestamos_permitidos . ' ejemplares pueden estar prestados para este ISBN.'];
        }

        $stmt = $this->pdo->prepare("UPDATE libros SET disponible = FALSE WHERE id = ?");
        $stmt->execute([$libro_id]);

        $stmt = $this->pdo->prepare("INSERT INTO prestamos (usuario_id, libro_id, fecha_prestamo) VALUES (?, ?, CURDATE())");
        $stmt->execute([$usuario_id, $libro_id]);
        return ['success' => true, 'message' => 'Préstamo registrado con éxito.'];
    }

   public function devolverLibro($id_prestamo) {
        $stmt = $this->pdo->prepare("SELECT usuario_id, libro_id FROM prestamos WHERE id = ? AND fecha_devolucion IS NULL");
        $stmt->execute([$id_prestamo]);
        $prestamo = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if (!$prestamo) {
        return false; 
        }
    
        $libro_id = $prestamo['libro_id'];
        $usuario_id = $prestamo['usuario_id'];
    
        $stmt = $this->pdo->prepare("UPDATE prestamos SET fecha_devolucion = CURDATE() WHERE id = ?");
        $stmt->execute([$id_prestamo]);

        $stmt = $this->pdo->prepare("UPDATE libros SET disponible = TRUE WHERE id = ?");
        return $stmt->execute([$libro_id]);
    }

    public function listarPrestamosActivos() {
        $stmt = $this->pdo->query("SELECT p.id, u.nombre as usuario, l.nombre as libro, l.codigo_ejemplar FROM prestamos p JOIN usuarios u ON p.usuario_id = u.id JOIN libros l ON p.libro_id = l.id WHERE p.fecha_devolucion IS NULL");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>