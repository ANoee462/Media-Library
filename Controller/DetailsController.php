<?php

class DetailsController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function show()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header("Location: " . BASE_URL . "/Public/index.php?page=catalog");
            exit;
        }

        $item = $this->catalogService->single_item_array($id);

        if (empty($item)) {
            header("Location: " . BASE_URL . "/Public/index.php?page=catalog");
            exit;
        }

        $pageTitle = $item['title'];       
        $section   = $item['category'];


        require BASE_PATH . '/view/details.php';
    }
}
