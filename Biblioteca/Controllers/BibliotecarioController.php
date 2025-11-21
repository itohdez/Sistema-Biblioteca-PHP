<?php

require 'Models/Bibliotecario.php';

class BibliotecarioController {
    private $bibModel;

    public function __construct($pdo) {
       
        $this->bibModel = new Bibliotecario($pdo);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->bibModel->login($_POST['usuario'], $_POST['password'])) {
                header("Location: index.php?action=dashboard");
                exit;
            } else {
                $error_msg = "Credenciales incorrectas.";
            }
        }
        include 'Views/login.php';
    }

    public function dashboard() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        include 'Views/dashboard.php';
    }

    public function listaUsuarios() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $usuarios = $this->bibModel->listarUsuarios();
        include 'Views/lista_usuarios.php';
    }

    public function activarUsuario() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if (isset($_GET['id'])) {
            $this->bibModel->activarUsuario($_GET['id']);
            header("Location: index.php?action=lista_usuarios&msg=Usuario activado con éxito");
            exit;
        }
        header("Location: index.php?action=lista_usuarios");
    }

    public function modificarUsuario() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $usuario = null;
        $msg = null;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'nombre' => $_POST['nombre'], 
                'fecha_nacimiento' => $_POST['fecha_nacimiento'], 
                'sexo' => $_POST['sexo'], 
                'tipo' => $_POST['tipo']
            ];
            if ($this->bibModel->actualizar($_POST['id'], $datos)) {
                $msg = "Usuario actualizado con éxito.";
                
                $usuario = $this->bibModel->buscarPorCedula($_POST['cedula']);
            } else {
                $msg = "Error al actualizar el usuario.";
            }
        } elseif (isset($_GET['cedula'])) {
            $usuario = $this->bibModel->buscarPorCedula($_GET['cedula']);
        }
        
        include 'Views/modificar_usuario.php';
    }

    public function gestionarCategorias() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $msg = null;
        $categorias = $this->bibModel->listarCategorias();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_type'])) {
            if ($_POST['action_type'] === 'crear' && !empty($_POST['nombre_crear'])) { 
                if ($this->bibModel->crearCategoria($_POST['nombre_crear'])) {
                    $msg = "Categoría creada con éxito.";
                } else {
                    $msg = "Error al crear la categoría. (Posible duplicado o error DB).";
                }
            } 
            elseif ($_POST['action_type'] === 'eliminar' && isset($_POST['eliminar_id'])) { 
                $resultado = $this->bibModel->eliminarCategoria($_POST['eliminar_id']);
                $msg = $resultado['message'];
            }
            $categorias = $this->bibModel->listarCategorias();
        }
        include 'Views/gestionar_categorias.php';
    }

    public function crearLibro() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $msg = null;
        $categorias = $this->bibModel->listarCategorias();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'nombre' => $_POST['nombre'], 
                'isbn' => $_POST['isbn'], 
                'codigo_ejemplar' => $_POST['codigo_ejemplar'], 
                'categoria_id' => $_POST['categoria_id']
            ];
            if ($this->bibModel->crearLibro($datos)) {
                $msg = "Libro creado con éxito.";
            } else {
                $msg = "Error al crear el libro. ISBN o código de ejemplar duplicado.";
            }
        }
        include 'Views/crear_libro.php';
    }

    public function listarLibros() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $libros = $this->bibModel->listarLibros();
        include 'Views/listar_libros.php';
    }

    public function prestamo() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $msg = null;
        $usuariosActivos = $this->bibModel->listarUsuariosActivos();
        $ejemplaresDisponibles = $this->bibModel->listarEjemplaresDisponibles(); // El método con la restricción de 2 restantes

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $resultado = $this->bibModel->prestarLibro($_POST['usuario_id'], $_POST['libro_id']);
        
            if ($resultado['success']) {
                $msg = "Préstamo registrado con éxito.";
            } else {
                $msg = "Error: " . $resultado['message']; 
            }
                
            $usuariosActivos = $this->bibModel->listarUsuariosActivos();
            $ejemplaresDisponibles = $this->bibModel->listarEjemplaresDisponibles();
        } 
        
        include 'Views/prestamo.php';
    }

    public function devolucion() {
        if (!isset($_SESSION['bibliotecario_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    
        $prestamosActivos = $this->bibModel->listarPrestamosActivos();
        $msg = null;
    
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (empty($_POST['id_prestamo'])) {
             $msg = "Error: Debe seleccionar un préstamo para devolver.";
            } 
            elseif ($this->bibModel->devolverLibro($_POST['id_prestamo'])) {
            $msg = "Devolución registrada con éxito.";
            } 
            else {
                $msg = "Error al intentar registrar la devolución o el préstamo no existe.";
            }

            $prestamosActivos = $this->bibModel->listarPrestamosActivos();
        }
    
        include 'Views/devolucion.php';
    }
}
?>