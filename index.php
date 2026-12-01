<?php
declare(strict_types=1);

$pagesDir = __DIR__ . '/pages';
$routesFile = __DIR__ . '/routes.json';
$aliasesFile = __DIR__ . '/route_aliases.json';

// 1. Загружаем карту маршрутов
if (!file_exists($routesFile) || !file_exists($aliasesFile)) {
    die('Ошибка: Файлы routes.json или route_aliases.json не найдены.');
}

$routes = json_decode(file_get_contents($routesFile), true);
$aliases = json_decode(file_get_contents($aliasesFile), true);

// 2. Получаем запрошенный путь (без GET-параметров)
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Создаем два варианта пути для надежного поиска
$routeNoSlash = rtrim($requestUri, '/');
if ($routeNoSlash === '') {
    $routeNoSlash = '/';
}

$routeWithSlash = $routeNoSlash;
if ($routeWithSlash !== '/' && !str_ends_with($routeWithSlash, '/')) {
    $routeWithSlash .= '/';
}

// 3. ПРЯМОЕ СОВПАДЕНИЕ: Сначала ищем в routes.json (высший приоритет)
$targetRoute = null;
if (isset($routes[$routeWithSlash])) {
    $targetRoute = $routeWithSlash;
} elseif (isset($routes[$routeNoSlash])) {
    $targetRoute = $routeNoSlash;
}

if ($targetRoute !== null) {
    $relativeFilePath = $routes[$targetRoute];
    $filePath = realpath($pagesDir . DIRECTORY_SEPARATOR . $relativeFilePath);
    
    // БЕЗОПАСНОСТЬ: Проверяем, что файл существует и находится внутри папки pages
    if ($filePath && str_starts_with($filePath, realpath($pagesDir)) && is_file($filePath)) {
        header('Content-Type: text/html; charset=utf-8');
        readfile($filePath);
        exit;
    }
}

// 4. ПРОВЕРКА АЛИАСОВ: Если прямого совпадения нет, ищем редирект
$canonicalRoute = null;
if (isset($aliases[$routeWithSlash])) {
    $canonicalRoute = $aliases[$routeWithSlash];
} elseif (isset($aliases[$routeNoSlash])) {
    $canonicalRoute = $aliases[$routeNoSlash];
}

if ($canonicalRoute !== null) {
    // ЗАЩИТА ОТ ЦИКЛИЧЕСКИХ РЕДИРЕКТОВ:
    // Делаем редирект ТОЛЬКО если целевой URL отличается от запрошенного 
    // И этот целевой URL реально существует в routes.json
    if ($canonicalRoute !== $requestUri && isset($routes[$canonicalRoute])) {
        header('Location: ' . $canonicalRoute, true, 301);
        exit;
    }
}

// 5. Если ничего не найдено — отдаем 404
http_response_code(404);
echo '<!DOCTYPE html><html><head><title>404 Not Found</title><meta charset="utf-8"></head><body><h1>Страница не найдена</h1><a href="/">На главную</a></body></html>';