<?php
class ProductionDetailController extends Controller{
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
			$productiondetail=new ProductionDetail();
		$productiondetail->production_id=$data["production_id"];
		$productiondetail->product_id=$data["product_id"];
		$productiondetail->quantity=$data["quantity"];
		$productiondetail->price=$data["price"];
		$productiondetail->created_at=$now;
		$productiondetail->updated_at=$now;

			$productiondetail->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Production",ProductionDetail::find($id));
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
			$productiondetail=new ProductionDetail();
			$productiondetail->id=$data["id"];
		$productiondetail->production_id=$data["production_id"];
		$productiondetail->product_id=$data["product_id"];
		$productiondetail->quantity=$data["quantity"];
		$productiondetail->price=$data["price"];
		$productiondetail->created_at=$now;
		$productiondetail->updated_at=$now;

		$productiondetail->update();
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
		ProductionDetail::delete($id);
		redirect();
	}
	public function show($id){
		view("Production",ProductionDetail::find($id));
	}
}
?>
