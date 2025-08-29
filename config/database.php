<?php
/**
 * Configurações do banco de dados
 * Para este teste, usaremos dados mockados em JSON
 */

class Database {
    private static $dataPath;
    
    /**
     * Inicializa o caminho dos dados
     */
    public static function init() {
        // Usar caminho absoluto para evitar problemas de caminho relativo
        self::$dataPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR;
        
        // Criar pasta data se não existir
        if (!is_dir(self::$dataPath)) {
            mkdir(self::$dataPath, 0755, true);
        }
    }
    
    /**
     * Carrega dados de um arquivo JSON
     */
    public static function loadData($filename) {
        self::init();
        $filePath = self::$dataPath . $filename . '.json';
        
        if (!file_exists($filePath)) {
            return [];
        }
        
        $jsonData = file_get_contents($filePath);
        return json_decode($jsonData, true);
    }
    
    /**
     * Salva dados em um arquivo JSON
     */
    public static function saveData($filename, $data) {
        self::init();
        $filePath = self::$dataPath . $filename . '.json';
        
        $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($filePath, $jsonData);
    }
    
    /**
     * Verifica se o arquivo de dados existe
     */
    public static function dataExists($filename) {
        self::init();
        $filePath = self::$dataPath . $filename . '.json';
        return file_exists($filePath);
    }
    
    /**
     * Retorna o caminho dos dados
     */
    public static function getDataPath() {
        self::init();
        return self::$dataPath;
    }
}
?>
