<?php
require_once BASE_PATH . '/Model/Service/CatalogService.php';

class CatalogController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function home()
    {
        $pageTitle = "Personal Media Library";
        $section = "catalog";

        $random = $this->catalogService->random_catalog_array();

        require BASE_PATH . '/view/home.php';
    }

    public function index()
    {
        $pageTitle = "Full Catalog";
        $section  = null;
        $search = null;
        $item_per_page = 8;

        if (isset($_GET["cat"])) {
            if ($_GET["cat"] === "books") {
                $pageTitle = "Books";
                $section = "books";
            } elseif ($_GET["cat"] === "movies") {
                $pageTitle = "Movies";
                $section = "movies";
            } elseif ($_GET["cat"] === "music") {
                $pageTitle = "Music";
                $section = "music";
            }
        }

        if (isset($_GET["s"])) {
            $search = trim(filter_input(INPUT_GET, "s", FILTER_SANITIZE_STRING));
        }

        $current_page = filter_input(INPUT_GET, "pg", FILTER_SANITIZE_NUMBER_INT) ?? 1;
        $total_items = $this->catalogService->get_catalog_count($section, $search);
        $found_in_full_catalog = 0;
        $total_pages = 1;
        $offset = 0;

        if ($total_items > 0) {
            $total_pages = ceil($total_items / $item_per_page);

            $limit_results = "";
            if (!empty($section)) {
                $limit_results .= "cat=" . urlencode($section) . "&";
            }
            if (!empty($search)) {
                $limit_results .= "s=" . urlencode($search) . "&";
            }

            if ($current_page > $total_pages) {
                header("Location: catalog.php?" . $limit_results . "pg=" . $total_pages);
                exit;
            }
            if ($current_page < 1) {
                header("Location: catalog.php?" . $limit_results . "pg=1");
                exit;
            }

            $offset = ($current_page - 1) * $item_per_page;
        }

        // ALWAYS define $catalog (important)
        if (!empty($search) && !empty($section)) {
            $catalog = $this->catalogService
                ->search_catalog_array($search, $section, $item_per_page, $offset);
        } elseif (!empty($search)) {
            $catalog = $this->catalogService
                ->search_catalog_array($search, null, $item_per_page, $offset);
        } elseif (!empty($section)) {
            $catalog = $this->catalogService
                ->category_catalog_array($section, $item_per_page, $offset);
        } else {
            $catalog = $this->catalogService
                ->full_catalog_array($item_per_page, $offset);
        }

        require BASE_PATH . '/view/catalog.php';
    }
}
