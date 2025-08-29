# Backend API - UANE Cursos

API PHP para fornecer dados dos cursos da UANE em formato JSON.

## 🏗️ Estrutura do Projeto

```
Projeto-Povo-Backend/
├── 📁 config/              # Configurações do banco de dados
│   └── database.php
├── 📁 controllers/         # Controladores da API
│   └── CourseController.php
├── 📁 models/              # Modelos de dados
│   └── Course.php
├── 📁 data/                # Dados mockados (JSON)
├── .htaccess               # Configurações do servidor
├── index.php               # Ponto de entrada da API
├── INSTALAR-PHP.md         # Guia de instalação do PHP
└── README.md               # Este arquivo
```

## 🚀 Tecnologias Utilizadas

- **PHP 8+** - Linguagem principal
- **JSON** - Armazenamento de dados mockados
- **Apache** - Servidor web (com .htaccess)

## 📋 Endpoints da API

### 1. Listar Todos os Cursos

```
GET /api/courses
```

**Resposta:**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Administração",
      "description": "Curso completo de Administração...",
      "duration": "4 anos",
      "category": "Gestão",
      "image": "https://...",
      "featured": true,
      "price": "R$ 450,00/mês",
      "modality": "Presencial"
    }
  ],
  "total": 6,
  "message": "Cursos carregados com sucesso"
}
```

### 2. Cursos em Destaque

```
GET /api/courses/featured
```

**Resposta:**

```json
{
  "success": true,
  "data": [
    // Apenas cursos com featured: true
  ],
  "total": 3,
  "message": "Cursos em destaque carregados com sucesso"
}
```

### 3. Curso por ID

```
GET /api/courses/{id}
```

**Exemplo:**

```
GET /api/courses/1
```

**Resposta:**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Administração",
    "description": "Curso completo de Administração...",
    "duration": "4 anos",
    "category": "Gestão",
    "image": "https://...",
    "featured": true,
    "price": "R$ 450,00/mês",
    "modality": "Presencial"
  },
  "message": "Curso encontrado com sucesso"
}
```

### 4. Cursos por Categoria

```
GET /api/courses/category/{categoria}
```

**Exemplo:**

```
GET /api/courses/category/Tecnologia
```

**Resposta:**

```json
{
  "success": true,
  "data": [
    // Cursos da categoria especificada
  ],
  "category": "Tecnologia",
  "total": 1,
  "message": "Cursos da categoria carregados com sucesso"
}
```

## 🛠️ Instalação e Execução

### Pré-requisitos

- PHP 8.0 ou superior
- Servidor Apache (ou servidor PHP embutido)

### Opção 1: Servidor PHP Embutido (Recomendado para Desenvolvimento)

Esta é a forma mais simples e rápida para testar a API localmente:

```bash
# Navegue até a pasta do projeto
cd Projeto-Povo-Backend

# Inicie o servidor PHP embutido na porta 8000
php -S localhost:8000
```

**Após iniciar o servidor:**

- A API estará disponível em: `http://localhost:8000`
- Teste acessando: `http://localhost:8000/api/courses`
- Para parar o servidor, pressione `Ctrl+C` no terminal

### Opção 2: Apache/XAMPP (Para Produção)

Se você já tem o XAMPP ou Apache instalado:

1. **Copie o projeto** para o diretório do seu servidor web:

   - XAMPP: `C:\xampp\htdocs\`
   - Apache: `/var/www/html/` (Linux) ou `C:\Apache\htdocs\` (Windows)

2. **Acesse a API** através do seu servidor:
   - XAMPP: `http://localhost/Projeto-Povo-Backend/api/courses`
   - Apache: `http://localhost/Projeto-Povo-Backend/api/courses`

**Vantagens de cada opção:**

- **PHP Embutido**: Mais simples, não precisa configurar Apache
- **Apache/XAMPP**: Mais próximo do ambiente de produção, suporte a .htaccess

## 📊 Dados Mockados

A API utiliza dados mockados que são automaticamente criados na primeira execução. Os dados incluem:

- **6 cursos** em diferentes categorias
- **3 cursos em destaque** (featured: true)
- **Imagens** do Unsplash para demonstração
- **Informações completas** de cada curso

### Categorias Disponíveis:

- Gestão
- Ciências Sociais
- Engenharia
- Tecnologia
- Ciências Humanas
- Marketing

## 🔧 Configuração

### CORS

A API já está configurada para permitir requisições de qualquer origem (CORS):

```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
```

### Estrutura de Resposta

Todas as respostas seguem o padrão:

```json
{
  "success": true/false,
  "data": [...],
  "message": "Mensagem descritiva",
  "total": 6
}
```

## 🧪 Testando a API

### Com cURL:

```bash
# Listar todos os cursos
curl http://localhost:8000/api/courses

# Cursos em destaque
curl http://localhost:8000/api/courses/featured

# Curso específico por ID
curl http://localhost:8000/api/courses/1

# Cursos por categoria
curl http://localhost:8000/api/courses/category/Tecnologia
```

### Com Postman/Insomnia:

- **GET** `http://localhost:8000/api/courses`
- **GET** `http://localhost:8000/api/courses/featured`
- **GET** `http://localhost:8000/api/courses/1`
- **GET** `http://localhost:8000/api/courses/category/Tecnologia`

## 📝 Códigos de Status HTTP

- **200** - Sucesso
- **404** - Endpoint não encontrado
- **405** - Método não permitido
- **500** - Erro interno do servidor

## 🔒 Segurança

- Arquivos JSON são protegidos contra acesso direto
- Validação de entrada implementada
- Headers de segurança configurados

## 📚 Documentação Adicional

- [Guia de Instalação do PHP](./INSTALAR-PHP.md)

## 👨‍💻 Desenvolvedor

Felipe Moreira - Teste FullStack Júnior O POVO
