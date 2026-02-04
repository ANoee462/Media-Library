<?php

class CatalogRepository implements CatalogRepositoryInterface
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    function getcatalog_count($category = null, $search = null)
    {
        $search = !empty($search) ? $search : null;
        $category = !empty($category) ? $category : null;

        $result = $this->db->prepare(" CALL sp_search_catalog_count (:search , :category)");
        $result->bindValue(':search' ,
                            $search,
                            $search === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $result->bindValue(':category' , 
                            $category,
                            $category === null ? PDO::PARAM_NULL :PDO::PARAM_STR);
        $result->execute();

        $count = $result->fetchColumn();
        $result->nextRowset();
        $result->closeCursor();
        return $count;
    }

    function get_full_catalog($limit = null , $offset = 0)
    {
        $result = $this->db->prepare(" CALL sp_get_full_catalog ( ? , ? )");
        $result->bindParam(1,$limit, $limit === null ? PDO::PARAM_NULL :PDO::PARAM_INT);
        $result->bindParam(2,$offset,PDO::PARAM_INT);
        $result->execute();
                
        $catalog = $result->fetchAll();
        $result->closeCursor();
        return $catalog;
    }
    function get_category_catalog( $category , $limit = null , $offset = 0)
    {
        $result = $this->db->prepare(" CALL sp_get_catalog ( ? , ? , ? )");
        $result->bindParam(1,$category,PDO::PARAM_STR);
        $result->bindParam(2,$limit, $limit === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $result->bindParam(3,$offset,PDO::PARAM_INT);
                
        $result->execute();
        $catalog = $result->fetchAll();

        $result->closeCursor();
        return $catalog;
    }
    function get_search_catalog($search, $category = null, $limit = null, $offset = 0)
    {
        $search   = ($search === '' ? null : $search);
        $category = ($category === '' ? null : $category);
        
        $result = $this->db->prepare(" CALL sp_search_catalog (? , ? , ? , ? )");

        $result->bindValue(1, $search, $search === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $result->bindValue(2, $category, $category === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $result->bindValue(3, $limit, PDO::PARAM_INT);
        $result->bindValue(4, $offset, PDO::PARAM_INT);
        $result->execute();
        
        $catalog =  $result->fetchAll();
        $result->nextRowset();
        $result->closeCursor();
        return $catalog;
    }

    function get_random_catalog()
    {
        $result = $this->db->query(" select * from view_random ");
        $catalog = $result->fetchAll();
        return $catalog;
    }

    function get_single_item($id)
    {
        $result = $this->db->prepare(" CALL sp_get_item_full_detail (?)");
        $result -> bindParam(1,$id,PDO::PARAM_INT);
        $result->execute();
        
        $item = $result->fetch(PDO::FETCH_ASSOC);
        if ($item === false) {
        $result->closeCursor();
        return null;
        }

    $result->nextRowset();

        // Second result set: people
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $item[$row['role']][] = $row['fullname'];
        }

        $result->closeCursor();
        return $item;
    }
}