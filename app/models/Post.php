<?php
namespace app\models;
class Post
{
       private $db;
    public function __construct(){
         $this->db = new \Database();

    }
      public function getposts($pageNum = 1 ,$postsPerPage = 5)
    {
        $offset = ($pageNum - 1) * $postsPerPage;
        $stmt = $this->db->conn->prepare("SELECT posts.*, categories.title as category_title FROM posts INNER JOIN categories ON posts.category_id = categories.id ORDER BY posts.id DESC LIMIT :limit OFFSET :offset");
         $stmt->bindParam(':limit',$postsPerPage,\PDO::PARAM_INT);
          $stmt->bindParam(':offset',$offset,\PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }
  public function getpost($id){
        $stmt = $this->db->conn->prepare("SELECT * FROM posts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_OBJ);
    }
     public function getTotalPosts(){
        $stmt = $this->db->conn->prepare("SELECT COUNT(*) FROM posts");
        $stmt->execute();
        return $stmt->fetchcolumn();
    }
       public function createpost($title,$category_id,$body){
        $stmt = $this->db->conn->prepare("INSERT INTO posts (title,category_id,body) VALUE (:title,:category_id,:body)");
        $stmt->execute(["title" => $title , "category_id" => $category_id , "body" => $body]);
    }
    
        public function updatepost($id, $title,$category_id,$body)
    {
        $stmt = $this->db->conn->prepare("UPDATE posts SET title = :title , category_id = :category_id , body = :body WHERE id = :id");

        try {
            $stmt->execute([ "id" => $id , "title" => $title , "category_id" => $category_id , "body" => $body]);
        } catch (\PDOException $ex) {
            $_SESSION['error'] = $ex->getMessage();
            exit();
        }

        return $stmt->fetch(\PDO::FETCH_OBJ);
    }

    public function deletepost($id){
        $stmt = $this->db->conn->prepare("DELETE FROM posts WHERE id = :id ");
        $stmt->execute(["id" => $id]);
    }
   public function searchposts($query){
    $query = "%". trim($query)."%";

        $stmt = $this->db->conn->prepare("SELECT posts.*, categories.title as category_title FROM posts INNER JOIN categories ON posts.category_id = categories.id WHERE posts.title LIKE :query or  posts.body LIKE :query ORDER BY posts.id DESC ");
        $stmt->execute(["query" => $query]);
        return $stmt->fetchALL(\PDO::FETCH_OBJ);
    }

}
