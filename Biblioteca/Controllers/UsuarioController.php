<?php
require 'Models/usuario.php';

class UsuarioController {
    private $usuarioModel;
    public function __construct($pdo) {
        $this->usuarioModel = new Usuario($pdo);
    }

    public function registro() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'nombre' => $_POST['nombre'],
                'cedula' => $_POST['cedula'],
                'fecha_nacimiento' => $_POST['fecha_nacimiento'],
                'sexo' => $_POST['sexo'],
                'tipo' => $_POST['tipo']
            ];
            if ($this->usuarioModel->registrar($datos)) {
                header("Location: index.php?action=registro_exitoso");
            } else {
                echo "Error: Cédula ya registrada.";
            }
        } else {
            include 'Views/registro.php';
        }
    }

    public function listarInactivos() {
        $usuarios = $this->usuarioModel->listarInactivos();
        include 'Views/lista_inactivos.php';
    }
}
?>