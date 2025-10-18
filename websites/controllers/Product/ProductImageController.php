<?php
class ProductImageController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$data["product_id"])){
		$errors["product_id"]="Invalid product_id";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtImage"])){
		$errors["image"]="Invalid image";
	}

*/
		if(count($errors)==0){
			$productimage=new ProductImage();
		$productimage->product_id=$data["product_id"];
		$productimage->image=$data["image"];

			$productimage->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Product",ProductImage::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["product_id"])){
		$errors["product_id"]="Invalid product_id";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtImage"])){
		$errors["image"]="Invalid image";
	}

*/
		if(count($errors)==0){
			$productimage=new ProductImage();
			$productimage->id=$data["id"];
		$productimage->product_id=$data["product_id"];
		$productimage->image=$data["image"];

		$productimage->update();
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
		ProductImage::delete($id);
		redirect();
	}
	public function show($id){
		view("Product",ProductImage::find($id));
	}
}
?>
