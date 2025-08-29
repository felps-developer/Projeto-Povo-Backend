<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações básicas
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Course.php';
require_once __DIR__ . '/controllers/CourseController.php';

// Roteamento simples
$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remover query string da URL
$request = strtok($request, '?');

// Instanciar controller
$courseController = new CourseController();

// Verificar se a requisição contém /api/courses
if (strpos($request, '/api/courses') !== false) {
    // Verificar se é para cursos em destaque
    if (strpos($request, '/featured') !== false) {
        // Cursos em destaque
        if ($method === 'GET') {
            echo $courseController->getFeaturedCourses();
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
        }
    } else {
        // Todos os cursos
        if ($method === 'GET') {
            echo $courseController->getAllCourses();
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
        }
    }
} else {
    // Endpoint não encontrado
    http_response_code(404);
    echo json_encode([
        'error' => 'Endpoint não encontrado',
        'request' => $request,
        'method' => $method,
        'available_endpoints' => [
            '/api/courses',
            '/api/courses/featured'
        ],
        'tip' => 'Acesse: /Projeto-Povo-Backend/index.php/api/courses'
    ]);
}
?>
