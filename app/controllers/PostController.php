<?php
namespace app\controllers;
use app\models\Category;
use app\models\Post;
use app\views\Viewer;
class PostController extends AuthController
{
     private  $model;
    public function  __construct(){
        $this->model = new Post();
    }
    public function index()
    {

        $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
        $postsPerPage = 5;
       $posts = $this->model->getposts($currentPage,$postsPerPage);
       $totalPosts= $this->model->getTotalPosts();
       $totalpages = ceil($totalPosts/$postsPerPage);
        $viewer = new viewer();
        $viewer->render("/posts/index.php", ['posts' => $posts ,'currentPage' => $currentPage , 'totalpages' => $totalpages]);
    }
     public function create(){
         $this->authorize();
$categoryModel = new Category;
$categories = $categoryModel->getcategories();
  $viewer = new viewer();
         $viewer->render("/posts/create.php",['categories' => $categories]);
     }
        public function edit($id){
             $this->authorize();
                   $post= $this->model->getpost($id);
        if(empty($post)){
            $viewer->render("/erors/404.php");
            exit;
        }
$categoryModel = new Category;
$categories = $categoryModel->getcategories();
  $viewer = new viewer();
         $viewer->render("/posts/edit.php",[ 'posts' => $post ,'categories' => $categories]);
     }
        public function store($data){
             $this->authorize();
     $title = trim($data['title']);
     $category_id = trim($data['category_id']);
     $body = trim($data['body']);
     $errors = [];
     if(empty($title)){
        $errors += ['title' => 'Title is required'];
     }
         if(empty($category_id)){
        $errors += ['category_id' => 'category id is required'];
     }
         if(empty($body)){
        $errors += ['body' => 'Body is required'];
     }
     if(empty($errors)){
        try{
            $this->model->createpost($title,$category_id,$body);
            redirect("/posts",['success' => "posts create successfuly"]);
        }catch(\PDOExeption $x){
            redirect("/posts/create",['errors' => "posts creation failed"]);
        }
     }else{

      redirect("/posts/create",['form_errors' => $errors]);

     }

    }
    public function update($data,$id){
         $this->authorize();
     $title = $data['title'];
         $body = $data['body'];
          $category_id = $data['category_id'];
     $errors = [];
     if(empty($title)){
        $errors += ['title' => 'Title is required'];
     }
      if(empty($body)){
        $errors += ['body' => 'body is required'];
     }
      if(empty($category_id)){
        $errors += ['category_id' => 'category id is required'];
     }
     
     if(empty($errors)){
 
            $this->model->updatepost($id, $title,$category_id,$body);
            redirect("/posts",['success' => "post update successfuly"]);
          
     }else{
redirect("/posts/edit/$id",['form_errors' => $errors]);
     }

    }
     public function delete($title ,$id){
         $this->authorize();
          $posts = $this->model->getpost($id);
        $viewer = new viewer();
        if(empty($posts)){
            $viewer->render("/erors/404.php");
            exit;
        }
         $this->model->deletepost($id);
           redirect("/posts",['success' => "category update successfuly"]);
        
    }
     public function search()
    {
        $query = $_GET['query'] ?? '';
        $post = [];
        if(!empty($query)){
             $posts = $this->model->searchposts($query);
        }
      
        $viewer = new viewer();
        $viewer->render("/posts/search.php", ['posts' => $posts]);
    }
}
