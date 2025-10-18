<?php
class ProductionController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$data["product_id"])){
		$errors["product_id"]="Invalid product_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["quantity"])){
		$errors["quantity"]="Invalid quantity";
	}
	if(!preg_match("/^[\s\S]+$/",$data["production_cost"])){
		$errors["production_cost"]="Invalid production_cost";
	}
	if(!preg_match("/^[\s\S]+$/",$data["overhead_cost"])){
		$errors["overhead_cost"]="Invalid overhead_cost";
	}
	if(!preg_match("/^[\s\S]+$/",$data["total_cost"])){
		$errors["total_cost"]="Invalid total_cost";
	}

*/
		if(count($errors)==0){
			$production=new Production();
		$production->product_id=$data["product_id"];
		$production->quantity=$data["quantity"];
		$production->production_cost=$data["production_cost"];
		$production->overhead_cost=$data["overhead_cost"];
		$production->total_cost=$data["total_cost"];
		$production->created_at=$now;
		$production->updated_at=$now;

			$production->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Production",Production::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["product_id"])){
		$errors["product_id"]="Invalid product_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["quantity"])){
		$errors["quantity"]="Invalid quantity";
	}
	if(!preg_match("/^[\s\S]+$/",$data["production_cost"])){
		$errors["production_cost"]="Invalid production_cost";
	}
	if(!preg_match("/^[\s\S]+$/",$data["overhead_cost"])){
		$errors["overhead_cost"]="Invalid overhead_cost";
	}
	if(!preg_match("/^[\s\S]+$/",$data["total_cost"])){
		$errors["total_cost"]="Invalid total_cost";
	}

*/
		if(count($errors)==0){
			$production=new Production();
			$production->id=$data["id"];
		$production->product_id=$data["product_id"];
		$production->quantity=$data["quantity"];
		$production->production_cost=$data["production_cost"];
		$production->overhead_cost=$data["overhead_cost"];
		$production->total_cost=$data["total_cost"];
		$production->created_at=$now;
		$production->updated_at=$now;

		$production->update();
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
		Production::delete($id);
		redirect();
	}
	public function show($id){
		view("Production",Production::find($id));
	}
}
?>
