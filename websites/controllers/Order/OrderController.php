<?php
class OrderController extends Controller{
	public function __construct(){
	}
	public function index(){
		$data=Order::all();
		view("Order",$data);
	}
	public function create(){
		view("Order");
	}
public function save($data,$file){
	if(isset($data["create"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["customer_id"])){
		$errors["customer_id"]="Invalid customer_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["status_id"])){
		$errors["status_id"]="Invalid status_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["order_total"])){
		$errors["order_total"]="Invalid order_total";
	}
	if(!preg_match("/^[\s\S]+$/",$data["paid"])){
		$errors["paid"]="Invalid paid";
	}
	if(!preg_match("/^[\s\S]+$/",$data["discount_amount"])){
		$errors["discount_amount"]="Invalid discount_amount";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtDeliveryAddress"])){
		$errors["delivery_address"]="Invalid delivery_address";
	}

*/
		if(count($errors)==0){
			$order=new Order();
			global $now;
		$order->customer_id=$data["customer_id"];
		$order->status_id=$data["status_id"];
		$order->order_total=$data["order_total"];
		$order->paid=$data["paid"];
		$order->discount_amount=$data["discount_amount"];
		$order->delivery_date=date("Y-m-d",strtotime($data["delivery_date"]));
		$order->delivery_address=$data["delivery_address"];
		$order->created_at=$now;
		$order->updated_at=$now;

			$order->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		view("Order",Order::find($id));
}
public function update($data,$file){
	if(isset($data["update"])){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data["customer_id"])){
		$errors["customer_id"]="Invalid customer_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["status_id"])){
		$errors["status_id"]="Invalid status_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data["order_total"])){
		$errors["order_total"]="Invalid order_total";
	}
	if(!preg_match("/^[\s\S]+$/",$data["paid"])){
		$errors["paid"]="Invalid paid";
	}
	if(!preg_match("/^[\s\S]+$/",$data["discount_amount"])){
		$errors["discount_amount"]="Invalid discount_amount";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtDeliveryAddress"])){
		$errors["delivery_address"]="Invalid delivery_address";
	}

*/
		if(count($errors)==0){
			$order=new Order();
			$order->id=$data["id"];
			global $now;
		$order->customer_id=$data["customer_id"];
		$order->status_id=$data["status_id"];
		$order->order_total=$data["order_total"];
		$order->paid=$data["paid"];
		$order->discount_amount=$data["discount_amount"];
		$order->delivery_date=date("Y-m-d",strtotime($data["delivery_date"]));
		$order->delivery_address=$data["delivery_address"];
		$order->created_at=$now;
		$order->updated_at=$now;

		$order->update();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
	public function confirm($id){
		view("Order");
	}
	public function delete($id){
		Order::delete($id);
		redirect();
	}
	
	public function show($id){
		view("Order",Order::find($id));
	}





}
?>
