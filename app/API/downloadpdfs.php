<?php
/**
 * 
 * Archivo para añadir un nuevo curso
 * 
 */
require_once("./utilities/conexion.php");
require_once("./utilities/funciones.php");
$conexion = conectarPDO($database);
$errores = [];
$datos = '';

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id_curso'])) {
	// Obtenemos los datos a introducir
	$datos = json_decode(file_get_contents('php://input'), true);
    
    $id = $_GET['id_curso'];

    $sql = "SELECT pdf, nombre 
                FROM gestionCursos.cursos 
                WHERE id_curso = :id";
                
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    if ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $fila['nombre'] . '.pdf"');
        echo $fila['pdf'];
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Curso no encontrado"]);
    }
}
?>
