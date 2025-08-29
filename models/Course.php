<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Modelo Course - Gerencia os dados dos cursos
 */
class Course {
    private $dataFile = 'courses';
    
    /**
     * Busca todos os cursos
     */
    public function getAll() {
        return Database::loadData($this->dataFile);
    }
    
    /**
     * Busca cursos em destaque
     */
    public function getFeatured() {
        $courses = $this->getAll();
        
        // Filtra apenas cursos em destaque
        $featured = array_filter($courses, function($course) {
            return isset($course['featured']) && $course['featured'] === true;
        });
        
        return array_values($featured);
    }
    
    /**
     * Busca curso por ID
     */
    public function getById($id) {
        $courses = $this->getAll();
        
        foreach ($courses as $course) {
            if ($course['id'] == $id) {
                return $course;
            }
        }
        
        return null;
    }
    
    /**
     * Busca cursos por categoria
     */
    public function getByCategory($category) {
        $courses = $this->getAll();
        
        $filtered = array_filter($courses, function($course) use ($category) {
            return isset($course['category']) && $course['category'] === $category;
        });
        
        return array_values($filtered);
    }
    
    /**
     * Inicializa dados mockados se não existirem
     */
    public function initializeMockData() {
        if (!Database::dataExists($this->dataFile)) {
            $mockData = [
                [
                    'id' => 1,
                    'title' => 'Administração',
                    'description' => 'Curso completo de Administração com foco em gestão empresarial moderna.',
                    'duration' => '4 anos',
                    'category' => 'Gestão',
                    'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=400',
                    'featured' => true,
                    'price' => 'R$ 450,00/mês',
                    'modality' => 'Presencial'
                ],
                [
                    'id' => 2,
                    'title' => 'Direito',
                    'description' => 'Formação completa em Direito com ênfase em áreas contemporâneas.',
                    'duration' => '5 anos',
                    'category' => 'Ciências Sociais',
                    'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=400',
                    'featured' => true,
                    'price' => 'R$ 520,00/mês',
                    'modality' => 'Presencial'
                ],
                [
                    'id' => 3,
                    'title' => 'Engenharia Civil',
                    'description' => 'Engenharia Civil com foco em sustentabilidade e inovação.',
                    'duration' => '5 anos',
                    'category' => 'Engenharia',
                    'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=400',
                    'featured' => false,
                    'price' => 'R$ 580,00/mês',
                    'modality' => 'Presencial'
                ],
                [
                    'id' => 4,
                    'title' => 'Sistemas de Informação',
                    'description' => 'Tecnologia da Informação com foco em desenvolvimento de software.',
                    'duration' => '4 anos',
                    'category' => 'Tecnologia',
                    'image' => 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=400',
                    'featured' => true,
                    'price' => 'R$ 480,00/mês',
                    'modality' => 'Híbrido'
                ],
                [
                    'id' => 5,
                    'title' => 'Psicologia',
                    'description' => 'Psicologia com abordagem humanista e científica.',
                    'duration' => '5 anos',
                    'category' => 'Ciências Humanas',
                    'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400',
                    'featured' => false,
                    'price' => 'R$ 490,00/mês',
                    'modality' => 'Presencial'
                ],
                [
                    'id' => 6,
                    'title' => 'Marketing Digital',
                    'description' => 'Marketing Digital com foco em estratégias online e redes sociais.',
                    'duration' => '2 anos',
                    'category' => 'Marketing',
                    'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400',
                    'featured' => false,
                    'price' => 'R$ 380,00/mês',
                    'modality' => 'EAD'
                ]
            ];
            
            Database::saveData($this->dataFile, $mockData);
        }
    }
}
?>
