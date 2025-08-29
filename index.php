<?php
// Headers CORS - apenas uma vez
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações básicas
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Course.php';
require_once __DIR__ . '/controllers/CourseController.php';

// Instanciar controller
$courseController = new CourseController();

// Verificar se há query parameters (formato antigo)
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    switch ($action) {
        case 'getCourses':
            echo $courseController->getAllCourses();
            break;
        case 'getCourse':
            if (isset($_GET['id'])) {
                echo $courseController->getCourseById($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID do curso não fornecido']);
            }
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada']);
            break;
    }
    exit;
}

// Roteamento REST (formato novo)
$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remover query string da URL
$request = strtok($request, '?');

// Verificar se a requisição contém /api/courses
if (strpos($request, '/api/courses') !== false) {
    // Verificar se é para curso específico por ID
    if (preg_match('/\/api\/courses\/(\d+)$/', $request, $matches)) {
        $courseId = $matches[1];
        if ($method === 'GET') {
            echo $courseController->getCourseById($courseId);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
        }
    }
    // Verificar se é para cursos por categoria
    elseif (preg_match('/\/api\/courses\/category\/([^\/]+)$/', $request, $matches)) {
        $category = urldecode($matches[1]);
        if ($method === 'GET') {
            echo $courseController->getCoursesByCategory($category);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
        }
    }
    // Verificar se é para cursos em destaque
    elseif (strpos($request, '/featured') !== false) {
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
            '/api/courses/featured',
            '/api/courses/{id}',
            '/api/courses/category/{categoria}'
        ],
        'query_params' => [
            '?action=getCourses',
            '?action=getCourse&id={id}'
        ],
        'tip' => 'Acesse: /Projeto-Povo-Backend/index.php/api/courses ou use query parameters'
    ]);
}
?>
