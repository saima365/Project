<?php
class InvoiceController extends Controller{
	public function __construct(){
	}
	public function index(){
		view("Payment");
	}
	public function create(){
		view("Payment");
	}
public function save($data,$file){
	if(isset($data["create"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["order_id"])){
		$errors["order_id"]="Invalid order_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["subtotal"])){
		$errors["subtotal"]="Invalid subtotal";
	}
	if(!preg_match("/^[\s\S]+$/",$data["tax"])){
		$errors["tax"]="Invalid tax";
	}
	if(!preg_match("/^[\s\S]+$/",$data["total"])){
		$errors["total"]="Invalid total";
	}

*/
		if(count($errors)==0){
			$invoice=new Invoice();
		$invoice->order_id=$data["order_id"];
		$invoice->invoice_date=$now;
		$invoice->subtotal=$data["subtotal"];
		$invoice->tax=$data["tax"];
		$invoice->total=$data["total"];

			$invoice->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Payment",Invoice::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["order_id"])){
		$errors["order_id"]="Invalid order_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["subtotal"])){
		$errors["subtotal"]="Invalid subtotal";
	}
	if(!preg_match("/^[\s\S]+$/",$data["tax"])){
		$errors["tax"]="Invalid tax";
	}
	if(!preg_match("/^[\s\S]+$/",$data["total"])){
		$errors["total"]="Invalid total";
	}

*/
		if(count($errors)==0){
			$invoice=new Invoice();
			$invoice->id=$data["id"];
		$invoice->order_id=$data["order_id"];
		$invoice->invoice_date=$now;
		$invoice->subtotal=$data["subtotal"];
		$invoice->tax=$data["tax"];
		$invoice->total=$data["total"];

		$invoice->update();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
	public function confirm($id){
		view("Payment");
	}
	public function delete($id){
		Invoice::delete($id);
		redirect();
	}
	public function show($id){
		view("Payment",Invoice::find($id));
	}
}
?>
