<?php
define('BASE_PATH', dirname(__DIR__));


require_once BASE_PATH . '/inc/Database.php';
require_once BASE_PATH . '/inc/autoload.php';

/*BUILD SHARED OBJECTS*/

$db = Database::getConnection();

/* Repositories */
$catalogRepo = new CatalogRepository($db);
$formatRepo  = new FormatRepository($db);

/* Services */
$catalogService = new CatalogService($catalogRepo);
$formatService  = new FormatService($formatRepo);

/*ROUTING */

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'details':
        $controller = new DetailsController($catalogService);
        $controller->show();
        break;

    case 'suggest':
        $controller = new SuggestController($formatService);
        $controller->index();
        break;

    case 'catalog':
        $controller = new CatalogController($catalogService);
        $controller->index();
        break;

    default: // HOME PAGE
        $controller = new CatalogController($catalogService);
        $controller->home();
}
