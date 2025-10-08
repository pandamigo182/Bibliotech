<?php
/**
 * BIBLIOTECH - Controlador de Importación de APIs
 * Maneja la importación de libros desde APIs externas
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/../modelo/Libro.php';
require_once __DIR__ . '/../modelo/Autor.php';
require_once __DIR__ . '/../modelo/Categoria.php';

class ImportadorControlador 
{
    private $modeloLibro;
    private $modeloAutor;
    private $modeloCategoria;
    private $cacheDir;
    
    public function __construct() 
    {
        $this->modeloLibro = new Libro();
        $this->modeloAutor = new Autor();
        $this->modeloCategoria = new Categoria();
        $this->cacheDir = __DIR__ . '/../storage/cache/';
        
        // Crear directorio de cache si no existe
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }
    
    /**
     * Mostrar formulario de búsqueda en APIs
     */
    public function buscar() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarBusqueda();
            return;
        }
        
        cargarVista('importador/buscar');
    }
    
    /**
     * Procesar búsqueda en APIs
     */
    private function procesarBusqueda() 
    {
        try {
            $termino = $_POST['termino'] ?? '';
            $api = $_POST['api'] ?? 'bne';
            
            if (empty($termino)) {
                throw new Exception('El término de búsqueda es obligatorio');
            }
            
            $resultados = [];
            
            switch ($api) {
                case 'bne':
                    $resultados = $this->buscarEnBNE($termino);
                    break;
                case 'openlibrary':
                    $resultados = $this->buscarEnOpenLibrary($termino);
                    break;
                case 'googlebooks':
                    $resultados = $this->buscarEnGoogleBooks($termino);
                    break;
                default:
                    throw new Exception('API no válida');
            }
            
            cargarVista('importador/resultados', [
                'resultados' => $resultados,
                'termino' => $termino,
                'api' => $api
            ]);
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar(url('api/buscar'));
        }
    }
    
    /**
     * Importar libro desde API
     */
    public function importar() 
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redireccionar(url('api/buscar'));
            return;
        }
        
        try {
            $datosLibro = json_decode($_POST['datos_libro'] ?? '{}', true);
            $api = $_POST['api'] ?? '';
            
            if (empty($datosLibro)) {
                throw new Exception('Datos del libro no válidos');
            }
            
            // Verificar si el libro ya existe por ISBN
            if (!empty($datosLibro['isbn'])) {
                $libroExistente = $this->modeloLibro->obtenerPorISBN($datosLibro['isbn']);
                if ($libroExistente) {
                    throw new Exception('Ya existe un libro con este ISBN: ' . $datosLibro['isbn']);
                }
            }
            
            // Procesar autor
            $autorId = null;
            if (!empty($datosLibro['autor'])) {
                $autorExistente = $this->modeloAutor->obtenerPorNombre($datosLibro['autor']);
                if ($autorExistente) {
                    $autorId = $autorExistente['id'];
                } else {
                    $autorId = $this->modeloAutor->crearAutor([
                        'nombre' => $datosLibro['autor'],
                        'bio' => $datosLibro['autor_bio'] ?? null,
                        'nacionalidad' => $datosLibro['autor_nacionalidad'] ?? null
                    ]);
                }
            }
            
            // Procesar categoría
            $categoriaId = null;
            if (!empty($datosLibro['categoria'])) {
                $categoriaExistente = $this->modeloCategoria->obtenerPorNombre($datosLibro['categoria']);
                if ($categoriaExistente) {
                    $categoriaId = $categoriaExistente['id'];
                } else {
                    $categoriaId = $this->modeloCategoria->crearCategoria([
                        'nombre' => $datosLibro['categoria'],
                        'descripcion' => 'Categoría creada automáticamente desde ' . strtoupper($api)
                    ]);
                }
            }
            
            // Crear el libro
            $libroId = $this->modeloLibro->crearLibro([
                'titulo' => $datosLibro['titulo'],
                'isbn' => $datosLibro['isbn'] ?? null,
                'descripcion' => $datosLibro['descripcion'] ?? null,
                'anio_publicacion' => $datosLibro['anio_publicacion'] ?? null,
                'numero_paginas' => $datosLibro['numero_paginas'] ?? null,
                'idioma' => $datosLibro['idioma'] ?? 'es',
                'editorial' => $datosLibro['editorial'] ?? null,
                'autor_id' => $autorId,
                'categoria_id' => $categoriaId,
                'portada_url' => $datosLibro['portada_url'] ?? null,
                'origen_api' => strtoupper($api),
                'datos_api' => json_encode($datosLibro)
            ]);
            
            // Registrar log de importación exitosa
            $this->registrarLog($datosLibro['isbn'] ?? '', $api, $datosLibro, 'success');
            
            $_SESSION['mensaje_exito'] = 'Libro importado exitosamente desde ' . strtoupper($api);
            redireccionar(url('libros/mostrar/' . $libroId));
            
        } catch (Exception $e) {
            // Registrar log de error
            $this->registrarLog($_POST['isbn'] ?? '', $_POST['api'] ?? '', [], 'error', $e->getMessage());
            
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar(url('api/buscar'));
        }
    }
    
    /**
     * Buscar en Biblioteca Nacional de España
     */
    private function buscarEnBNE($termino) 
    {
        $cacheKey = 'bne_' . md5($termino);
        $cached = $this->obtenerCache($cacheKey);
        
        if ($cached) {
            return $cached;
        }
        
        // Simulación mejorada de búsqueda en BNE basada en el término
        $resultados = [];
        $termino_lower = strtolower($termino);
        
        // Base de datos simulada de libros españoles
        $librosSimulados = [
            // Búsquedas por García Márquez
            'garcia' => [
                [
                    'titulo' => 'Cien años de soledad',
                    'autor' => 'Gabriel García Márquez',
                    'isbn' => '978-84-376-0494-7',
                    'anio_publicacion' => 1967,
                    'descripcion' => 'Obra maestra del realismo mágico que narra la historia de la familia Buendía',
                    'editorial' => 'Editorial Sudamericana',
                    'idioma' => 'es',
                    'categoria' => 'Ficción',
                    'numero_paginas' => 471,
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ],
                [
                    'titulo' => 'El amor en los tiempos del cólera',
                    'autor' => 'Gabriel García Márquez',
                    'isbn' => '978-84-376-0495-4',
                    'anio_publicacion' => 1985,
                    'descripcion' => 'Historia de amor que trasciende el tiempo y las circunstancias',
                    'editorial' => 'Editorial Sudamericana',
                    'idioma' => 'es',
                    'categoria' => 'Romance',
                    'numero_paginas' => 348,
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ]
            ],
            // Búsquedas por Cervantes
            'cervantes' => [
                [
                    'titulo' => 'Don Quijote de la Mancha',
                    'autor' => 'Miguel de Cervantes',
                    'isbn' => '978-84-376-0001-7',
                    'anio_publicacion' => 1605,
                    'descripcion' => 'Las aventuras del ingenioso hidalgo Don Quijote de la Mancha',
                    'editorial' => 'Real Academia Española',
                    'idioma' => 'es',
                    'categoria' => 'Clásicos',
                    'numero_paginas' => 1200,
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ]
            ],
            // Búsquedas por Lorca
            'lorca' => [
                [
                    'titulo' => 'Bodas de sangre',
                    'autor' => 'Federico García Lorca',
                    'isbn' => '978-84-376-0200-4',
                    'anio_publicacion' => 1933,
                    'descripcion' => 'Tragedia rural en tres actos y siete cuadros',
                    'editorial' => 'Espasa Calpe',
                    'idioma' => 'es',
                    'categoria' => 'Teatro',
                    'numero_paginas' => 120,
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ]
            ],
            // Búsquedas por Borges
            'borges' => [
                [
                    'titulo' => 'Ficciones',
                    'autor' => 'Jorge Luis Borges',
                    'isbn' => '978-84-376-0300-1',
                    'anio_publicacion' => 1944,
                    'descripcion' => 'Colección de cuentos que exploran laberintos, espejos y bibliotecas infinitas',
                    'editorial' => 'Emecé Editores',
                    'idioma' => 'es',
                    'categoria' => 'Ficción',
                    'numero_paginas' => 200,
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ]
            ],
            // Búsquedas por títulos específicos
            'quijote' => [
                [
                    'titulo' => 'Don Quijote de la Mancha',
                    'autor' => 'Miguel de Cervantes',
                    'isbn' => '978-84-376-0001-7',
                    'anio_publicacion' => 1605,
                    'descripcion' => 'Las aventuras del ingenioso hidalgo Don Quijote de la Mancha',
                    'editorial' => 'Real Academia Española',
                    'idioma' => 'es',
                    'categoria' => 'Clásicos',
                    'numero_paginas' => 1200,
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ]
            ],
            'cien' => [
                [
                    'titulo' => 'Cien años de soledad',
                    'autor' => 'Gabriel García Márquez',
                    'isbn' => '978-84-376-0494-7',
                    'anio_publicacion' => 1967,
                    'descripcion' => 'Obra maestra del realismo mágico que narra la historia de la familia Buendía',
                    'editorial' => 'Editorial Sudamericana',
                    'idioma' => 'es',
                    'categoria' => 'Ficción',
                    'numero_paginas' => 471,
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ]
            ]
        ];
        
        // Buscar coincidencias
        foreach ($librosSimulados as $clave => $libros) {
            if (strpos($termino_lower, $clave) !== false) {
                $resultados = array_merge($resultados, $libros);
            }
        }
        
        // Si no hay coincidencias específicas, devolver algunos resultados genéricos
        if (empty($resultados)) {
            $resultados = [
                [
                    'titulo' => 'Resultado para: ' . $termino,
                    'autor' => 'Autor Simulado',
                    'isbn' => '978-84-000-' . rand(1000, 9999) . '-' . rand(0, 9),
                    'anio_publicacion' => rand(1900, 2023),
                    'descripcion' => 'Libro encontrado en BNE para el término de búsqueda: ' . $termino,
                    'editorial' => 'Editorial Española',
                    'idioma' => 'es',
                    'categoria' => 'General',
                    'numero_paginas' => rand(100, 500),
                    'portada_url' => null,
                    'fuente' => 'BNE'
                ]
            ];
        }
        
        $this->guardarCache($cacheKey, $resultados);
        return $resultados;
    }
    
    /**
     * Buscar en OpenLibrary
     */
    private function buscarEnOpenLibrary($termino) 
    {
        $cacheKey = 'openlibrary_' . md5($termino);
        $cached = $this->obtenerCache($cacheKey);
        
        if ($cached) {
            return $cached;
        }
        
        try {
            $url = 'https://openlibrary.org/search.json?q=' . urlencode($termino) . '&limit=10';
            $response = file_get_contents($url);
            
            if ($response === false) {
                throw new Exception('Error al conectar con OpenLibrary');
            }
            
            $data = json_decode($response, true);
            $resultados = [];
            
            if (isset($data['docs'])) {
                foreach ($data['docs'] as $doc) {
                    $resultados[] = [
                        'titulo' => $doc['title'] ?? 'Sin título',
                        'autor' => isset($doc['author_name']) ? implode(', ', $doc['author_name']) : 'Autor desconocido',
                        'isbn' => isset($doc['isbn']) ? $doc['isbn'][0] : null,
                        'anio_publicacion' => $doc['first_publish_year'] ?? null,
                        'descripcion' => null,
                        'editorial' => isset($doc['publisher']) ? implode(', ', $doc['publisher']) : null,
                        'idioma' => 'en',
                        'categoria' => isset($doc['subject']) ? $doc['subject'][0] : null,
                        'portada_url' => isset($doc['cover_i']) ? 'https://covers.openlibrary.org/b/id/' . $doc['cover_i'] . '-M.jpg' : null,
                        'fuente' => 'OpenLibrary'
                    ];
                }
            }
            
            $this->guardarCache($cacheKey, $resultados);
            return $resultados;
            
        } catch (Exception $e) {
            $this->registrarLog('', 'openlibrary', ['termino' => $termino], 'error', $e->getMessage());
            return [];
        }
    }
    
    /**
     * Buscar en Google Books
     */
    private function buscarEnGoogleBooks($termino) 
    {
        $cacheKey = 'googlebooks_' . md5($termino);
        $cached = $this->obtenerCache($cacheKey);
        
        if ($cached) {
            return $cached;
        }
        
        try {
            $apiKey = $_ENV['API_GOOGLE_BOOKS_KEY'] ?? '';
            $url = 'https://www.googleapis.com/books/v1/volumes?q=' . urlencode($termino) . '&maxResults=10';
            
            if (!empty($apiKey)) {
                $url .= '&key=' . $apiKey;
            }
            
            $response = file_get_contents($url);
            
            if ($response === false) {
                throw new Exception('Error al conectar con Google Books');
            }
            
            $data = json_decode($response, true);
            $resultados = [];
            
            if (isset($data['items'])) {
                foreach ($data['items'] as $item) {
                    $volumeInfo = $item['volumeInfo'] ?? [];
                    
                    $resultados[] = [
                        'titulo' => $volumeInfo['title'] ?? 'Sin título',
                        'autor' => isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : 'Autor desconocido',
                        'isbn' => $this->extraerISBN($volumeInfo['industryIdentifiers'] ?? []),
                        'anio_publicacion' => isset($volumeInfo['publishedDate']) ? (int)substr($volumeInfo['publishedDate'], 0, 4) : null,
                        'descripcion' => $volumeInfo['description'] ?? null,
                        'editorial' => $volumeInfo['publisher'] ?? null,
                        'idioma' => $volumeInfo['language'] ?? 'es',
                        'categoria' => isset($volumeInfo['categories']) ? $volumeInfo['categories'][0] : null,
                        'numero_paginas' => $volumeInfo['pageCount'] ?? null,
                        'portada_url' => $volumeInfo['imageLinks']['thumbnail'] ?? null,
                        'fuente' => 'Google Books'
                    ];
                }
            }
            
            $this->guardarCache($cacheKey, $resultados);
            return $resultados;
            
        } catch (Exception $e) {
            $this->registrarLog('', 'googlebooks', ['termino' => $termino], 'error', $e->getMessage());
            return [];
        }
    }
    
    /**
     * Extraer ISBN de los identificadores de Google Books
     */
    private function extraerISBN($identifiers) 
    {
        foreach ($identifiers as $identifier) {
            if (in_array($identifier['type'], ['ISBN_13', 'ISBN_10'])) {
                return $identifier['identifier'];
            }
        }
        return null;
    }
    
    /**
     * Obtener datos del cache
     */
    private function obtenerCache($key) 
    {
        $cacheFile = $this->cacheDir . $key . '.json';
        
        if (file_exists($cacheFile)) {
            $cacheData = json_decode(file_get_contents($cacheFile), true);
            
            // Verificar si el cache no ha expirado (24 horas)
            if (time() - $cacheData['timestamp'] < 86400) {
                return $cacheData['data'];
            }
        }
        
        return null;
    }
    
    /**
     * Guardar datos en cache
     */
    private function guardarCache($key, $data) 
    {
        $cacheFile = $this->cacheDir . $key . '.json';
        $cacheData = [
            'timestamp' => time(),
            'data' => $data
        ];
        
        file_put_contents($cacheFile, json_encode($cacheData));
    }
    
    /**
     * Registrar log de importación
     */
    private function registrarLog($isbn, $origen, $payload, $status, $mensaje_error = null) 
    {
        try {
            $db = obtenerDB();
            $sql = "INSERT INTO logs_importacion (isbn, titulo, origen, payload, status, mensaje_error, tiempo_respuesta) 
                    VALUES (:isbn, :titulo, :origen, :payload, :status, :mensaje_error, :tiempo_respuesta)";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'isbn' => $isbn,
                'titulo' => $payload['titulo'] ?? null,
                'origen' => strtoupper($origen),
                'payload' => json_encode($payload),
                'status' => $status,
                'mensaje_error' => $mensaje_error,
                'tiempo_respuesta' => null
            ]);
            
        } catch (Exception $e) {
            error_log("Error al registrar log de importación: " . $e->getMessage());
        }
    }
}