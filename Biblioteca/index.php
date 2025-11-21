<?php
session_start();

require 'Models/conexion.php'; 

require 'Controllers/UsuarioController.php';
require 'Controllers/BibliotecarioController.php'; 

$action = $_GET['action'] ?? 'home'; 

switch ($action) {

    case 'registro':
    case 'usuarios_inactivos':
        $controller = new UsuarioController($pdo); 
        
        if ($action === 'registro') {
            $controller->registro();
        } else {
            $controller->listarInactivos(); 
        }
        break;

    case 'login': 
    case 'dashboard':
    case 'lista_usuarios':
    case 'activar_usuario':
    case 'modificar_usuario':
    case 'gestionarCategorias':
    case 'crear_libro':
    case 'listar_libros':
    case 'prestamo':
    case 'devolucion':
        
        $controller = new BibliotecarioController($pdo);
        
        if ($action === 'login') $controller->login();
        else if ($action === 'dashboard') $controller->dashboard();
        else if ($action === 'lista_usuarios') $controller->listaUsuarios();
        else if ($action === 'activar_usuario') $controller->activarUsuario();
        else if ($action === 'modificar_usuario') $controller->modificarUsuario();
        else if ($action === 'gestionarCategorias') $controller->gestionarCategorias();
        else if ($action === 'crear_libro') $controller->crearLibro();
        else if ($action === 'listar_libros') $controller->listarLibros();
        else if ($action === 'prestamo') $controller->prestamo();
        else if ($action === 'devolucion') $controller->devolucion();
        
        break;

    default:
        include 'Views/home.php';
}    
?>