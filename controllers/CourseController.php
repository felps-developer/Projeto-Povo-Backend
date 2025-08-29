<?php
require_once __DIR__ . '/../models/Course.php';

/**
 * Controller Course - Gerencia as requisições da API
 */
class CourseController {
    private $courseModel;
    
    public function __construct() {
        $this->courseModel = new Course();
        // Inicializa dados mockados se necessário
        $this->courseModel->initializeMockData();
    }
    
    /**
     * Retorna todos os cursos
     */
    public function getAllCourses() {
        try {
            $courses = $this->courseModel->getAll();
            
            $response = [
                'success' => true,
                'data' => $courses,
                'total' => count($courses),
                'message' => 'Cursos carregados com sucesso'
            ];
            
            return json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            return json_encode([
                'success' => false,
                'error' => 'Erro interno do servidor',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Retorna cursos em destaque
     */
    public function getFeaturedCourses() {
        try {
            $courses = $this->courseModel->getFeatured();
            
            $response = [
                'success' => true,
                'data' => $courses,
                'total' => count($courses),
                'message' => 'Cursos em destaque carregados com sucesso'
            ];
            
            return json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            return json_encode([
                'success' => false,
                'error' => 'Erro interno do servidor',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Retorna curso por ID
     */
    public function getCourseById($id) {
        try {
            $course = $this->courseModel->getById($id);
            
            if (!$course) {
                http_response_code(404);
                return json_encode([
                    'success' => false,
                    'error' => 'Curso não encontrado',
                    'message' => 'Nenhum curso encontrado com o ID fornecido'
                ]);
            }
            
            $response = [
                'success' => true,
                'data' => $course,
                'message' => 'Curso encontrado com sucesso'
            ];
            
            return json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            return json_encode([
                'success' => false,
                'error' => 'Erro interno do servidor',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Retorna cursos por categoria
     */
    public function getCoursesByCategory($category) {
        try {
            $courses = $this->courseModel->getByCategory($category);
            
            $response = [
                'success' => true,
                'data' => $courses,
                'category' => $category,
                'total' => count($courses),
                'message' => 'Cursos da categoria carregados com sucesso'
            ];
            
            return json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            return json_encode([
                'success' => false,
                'error' => 'Erro interno do servidor',
                'message' => $e->getMessage()
            ]);
        }
    }
}
?>
