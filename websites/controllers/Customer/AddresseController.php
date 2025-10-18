<?php
class AddresseController extends Controller{
	public function __construct(){
	}
	public function index(){
		view("Customer");
	}
	public function create(){
		view("Customer");
	}
public function save($data,$file){
	if(isset($data["create"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["customer_id"])){
		$errors["customer_id"]="Invalid customer_id";
	}

*/
		if(count($errors)==0){
			$addresse=new Addresse();
		$addresse->customer_id=$data["customer_id"];

			$addresse->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Customer",Addresse::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["customer_id"])){
		$errors["customer_id"]="Invalid customer_id";
	}

*/
		if(count($errors)==0){
			$addresse=new Addresse();
			$addresse->id=$data["id"];
		$addresse->customer_id=$data["customer_id"];

		$addresse->update();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
	public function confirm($id){
		view("Customer");
	}
	public function delete($id){
		Addresse::delete($id);
		redirect();
	}
	public function show($id){
		view("Customer",Addresse::find($id));
	}
}
?>
