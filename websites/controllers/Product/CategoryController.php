<?php
class CategoryController extends Controller{
	public function __construct(){
	}
	public function index(){
		view("Product");
	}
	public function create(){
		view("Product");
	}
public function save($data,$file){
	if(isset($data["create"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$data["description"])){
		$errors["description"]="Invalid description";
	}

*/
		if(count($errors)==0){
			$category=new Category();
		$category->name=$data["name"];
		$category->description=$data["description"];
		$category->created_at=$now;
		$category->updated_at=$now;

			$category->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Product",Category::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$data["description"])){
		$errors["description"]="Invalid description";
	}

*/
		if(count($errors)==0){
			$category=new Category();
			$category->id=$data["id"];
		$category->name=$data["name"];
		$category->description=$data["description"];
		$category->created_at=$now;
		$category->updated_at=$now;

		$category->update();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
	public function confirm($id){
		view("Product");
	}
	public function delete($id){
		Category::delete($id);
		redirect();
	}
	public function show($id){
		view("Product",Category::find($id));
	}
}
?>
