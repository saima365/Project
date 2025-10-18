<?php
class RecipeController extends Controller{
	public function __construct(){
	}
	public function index(){
		view("Production");
	}
	public function create(){
		view("Production");
	}
public function save($data,$file){
	if(isset($data["create"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["production_id"])){
		$errors["production_id"]="Invalid production_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["product_id"])){
		$errors["product_id"]="Invalid product_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["quantity"])){
		$errors["quantity"]="Invalid quantity";
	}
	if(!preg_match("/^[\s\S]+$/",$data["price"])){
		$errors["price"]="Invalid price";
	}

*/
		if(count($errors)==0){
			$recipe=new Recipe();
		$recipe->production_id=$data["production_id"];
		$recipe->product_id=$data["product_id"];
		$recipe->quantity=$data["quantity"];
		$recipe->price=$data["price"];
		$recipe->created_at=$now;
		$recipe->updated_at=$now;

			$recipe->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Production",Recipe::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["production_id"])){
		$errors["production_id"]="Invalid production_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["product_id"])){
		$errors["product_id"]="Invalid product_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["quantity"])){
		$errors["quantity"]="Invalid quantity";
	}
	if(!preg_match("/^[\s\S]+$/",$data["price"])){
		$errors["price"]="Invalid price";
	}

*/
		if(count($errors)==0){
			$recipe=new Recipe();
			$recipe->id=$data["id"];
		$recipe->production_id=$data["production_id"];
		$recipe->product_id=$data["product_id"];
		$recipe->quantity=$data["quantity"];
		$recipe->price=$data["price"];
		$recipe->created_at=$now;
		$recipe->updated_at=$now;

		$recipe->update();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
	public function confirm($id){
		view("Production");
	}
	public function delete($id){
		Recipe::delete($id);
		redirect();
	}
	public function show($id){
		view("Production",Recipe::find($id));
	}
}
?>
