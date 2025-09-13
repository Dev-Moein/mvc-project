<?php
namespace app\controllers;
use app\models\Category;
use app\views\Viewer;
class CategoryController extends AuthController {
    private  $model;
    public function  __construct(){
        $this->model = new Category();
    }
        public function index(){
            $this->authorize();
          $categories = $this->model->getcategories();
        $viewer = new viewer();
        $viewer->render("/categories/index.php", ['categories' => $categories]);
    }
   public function edit($id){
          $categories = $this->model->getcategory($id);
        $viewer = new viewer();
        if(empty($categories)){
            $viewer->render("/erors/404.php");
            exit;
        }
          $viewer->render("/categories/edit.php", ['categories' => $categories]);
        
    }
    public function create(){
          $this->authorize();
        $viewer = new viewer();
        $viewer->render("/categories/create.php");
    }
    public function store($data){
         $this->authorize();
     $title = $data['title'];
     $errors = [];
     if(empty($title)){
        $errors += ['title' => 'Title is required'];
     }if(empty($errors)){
        try{
            $this->model->createcategory($title);
            redirect("/categories",['success' => "category create successfuly"]);
        }catch(\PDOExeption $x){
            redirect("/categories/create",['errors' => "category creation failed"]);
        }
     }else{

      redirect("/categories/create",['form_errors' => $errors]);

     }

    }
    public function update($data,$id){
         $this->authorize();
     $title = $data['title'];
     $errors = [];
     if(empty($title)){
        $errors += ['title' => 'Title is required'];
     }
          $categories = $this->model->getcategory($id);
        $viewer = new viewer();
        if(empty($categories)){
            $viewer->render("/erors/404.php");
            exit;
        }
     
     if(empty($errors)){
 
            $this->model->updatecategory($id,$title);
            redirect("/categories",['success' => "category update successfuly"]);
          
     }else{
redirect("/categories/edit/$id",['form_errors' => $errors]);
     }

    }
     public function delete($title ,$id){
         $this->authorize();
          $categories = $this->model->getcategory($id);
        $viewer = new viewer();
        if(empty($categories)){
            $viewer->render("/erors/404.php");
            exit;
        }
         $this->model->deletecategory($id);
           redirect("/categories",['success' => "category update successfuly"]);
        
    }
}