<?php
class TransactionController extends Controller{
	public function __construct(){
	}
	public function index(){
		view("Inventory");
	}
	public function create(){
		view("Inventory");
	}
public function save($data,$file){
	if(isset($data["create"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$data["factor"])){
		$errors["factor"]="Invalid factor";
	}

*/
		if(count($errors)==0){
			$transaction=new Transaction();
		$transaction->name=$data["name"];
		$transaction->factor=$data["factor"];

			$transaction->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Inventory",Transaction::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$data["factor"])){
		$errors["factor"]="Invalid factor";
	}

*/
		if(count($errors)==0){
			$transaction=new Transaction();
			$transaction->id=$data["id"];
		$transaction->name=$data["name"];
		$transaction->factor=$data["factor"];

		$transaction->update();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
	public function confirm($id){
		view("Inventory");
	}
	public function delete($id){
		Transaction::delete($id);
		redirect();
	}
	public function show($id){
		view("Inventory",Transaction::find($id));
	}
}
?>
