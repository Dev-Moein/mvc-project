<?php
namespace app\models;
class Category
{
       private $db;
    public function __construct(){
         $this->db = new \Database();

    }
    public function getcategories(){
        $stmt = $this->db->conn->prepare("SELECT * FROM categories ORDER BY id DESC ");
        $stmt->execute();
        return $stmt->fetchall(\PDO::FETCH_OBJ);
    }
  public function getcategory($id){
        $stmt = $this->db->conn->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_OBJ);
    }
       public function createcategory($title){
        $stmt = $this->db->conn->prepare("INSERT INTO categories (title) VALUE (:title)");
        $stmt->execute(["title" => $title]);
    }  
      public function updateCategory($id, $title)
      
    {
        $stmt = $this->db->conn->prepare("UPDATE categories SET title = :title WHERE id = :id");

        try {
            $stmt->execute(['title' => $title, 'id' => $id]);
        } catch (\PDOException $ex) {
            $_SESSION['error'] = $ex->getMessage();
            exit();
        }

        return $stmt->fetch(\PDO::FETCH_OBJ);
    }

    public function deletecategory($id){
        $stmt = $this->db->conn->prepare("DELETE FROM categories WHERE id = :id ");
        $stmt->execute(["id" => $id]);
    }

}
