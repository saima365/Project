<?php
class Invoice extends Model implements JsonSerializable{
	public $id;
	public $order_id;
	public $invoice_date;
	public $subtotal;
	public $tax;
	public $total;

	public function __construct(){
	}
	public function set($id,$order_id,$invoice_date,$subtotal,$tax,$total){
		$this->id=$id;
		$this->order_id=$order_id;
		$this->invoice_date=$invoice_date;
		$this->subtotal=$subtotal;
		$this->tax=$tax;
		$this->total=$total;

	}
	public function save(){
		global $db,$tx;
		$db->query("insert into {$tx}invoices(order_id,invoice_date,subtotal,tax,total)values('$this->order_id','$this->invoice_date','$this->subtotal','$this->tax','$this->total')");
		return $db->insert_id;
	}
	public function update(){
		global $db,$tx;
		$db->query("update {$tx}invoices set order_id='$this->order_id',invoice_date='$this->invoice_date',subtotal='$this->subtotal',tax='$this->tax',total='$this->total' where id='$this->id'");
	}
	public static function delete($id){
		global $db,$tx;
		$db->query("delete from {$tx}invoices where id={$id}");
	}
	public function jsonSerialize():mixed{
		return get_object_vars($this);
	}
	public static function all(){
		global $db,$tx;
		$result=$db->query("select id,order_id,invoice_date,subtotal,tax,total from {$tx}invoices");
		$data=[];
		while($invoice=$result->fetch_object()){
			$data[]=$invoice;
		}
			return $data;
	}
	public static function pagination($page=1,$perpage=10,$criteria=""){
		global $db,$tx;
		$top=($page-1)*$perpage;
		$result=$db->query("select id,order_id,invoice_date,subtotal,tax,total from {$tx}invoices $criteria limit $top,$perpage");
		$data=[];
		while($invoice=$result->fetch_object()){
			$data[]=$invoice;
		}
			return $data;
	}
	public static function count($criteria=""){
		global $db,$tx;
		$result =$db->query("select count(*) from {$tx}invoices $criteria");
		list($count)=$result->fetch_row();
			return $count;
	}
	public static function find($id){
		global $db,$tx;
		$result =$db->query("select id,order_id,invoice_date,subtotal,tax,total from {$tx}invoices where id='$id'");
		$invoice=$result->fetch_object();
			return $invoice;
	}
	static function get_last_id(){
		global $db,$tx;
		$result =$db->query("select max(id) last_id from {$tx}invoices");
		$invoice =$result->fetch_object();
		return $invoice->last_id;
	}
	public function json(){
		return json_encode($this);
	}
	public function __toString(){
		return "		Id:$this->id<br> 
		Order Id:$this->order_id<br> 
		Invoice Date:$this->invoice_date<br> 
		Subtotal:$this->subtotal<br> 
		Tax:$this->tax<br> 
		Total:$this->total<br> 
";
	}

	//-------------HTML----------//

	static function html_select($name="cmbInvoice"){
		global $db,$tx;
		$html="<select id='$name' name='$name'> ";
		$result =$db->query("select id,name from {$tx}invoices");
		while($invoice=$result->fetch_object()){
			$html.="<option value ='$invoice->id'>$invoice->name</option>";
		}
		$html.="</select>";
		return $html;
	}
	static function html_table($page = 1,$perpage = 10,$criteria="",$action=true){
		global $db,$tx,$base_url;
		$count_result =$db->query("select count(*) total from {$tx}invoices $criteria ");
		list($total_rows)=$count_result->fetch_row();
		$total_pages = ceil($total_rows /$perpage);
		$top = ($page - 1)*$perpage;
		$result=$db->query("select id,order_id,invoice_date,subtotal,tax,total from {$tx}invoices $criteria limit $top,$perpage");
		$html="<table class='table'>";
			$html.="<tr><th colspan='3'>".Html::link(["class"=>"btn btn-success","route"=>"invoice/create","text"=>"New Invoice"])."</th></tr>";
		if($action){
			$html.="<tr><th>Id</th><th>Order Id</th><th>Invoice Date</th><th>Subtotal</th><th>Tax</th><th>Total</th><th>Action</th></tr>";
		}else{
			$html.="<tr><th>Id</th><th>Order Id</th><th>Invoice Date</th><th>Subtotal</th><th>Tax</th><th>Total</th></tr>";
		}
		while($invoice=$result->fetch_object()){
			$action_buttons = "";
			if($action){
				$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
				$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"invoice/show/$invoice->id"]);
				$action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"invoice/edit/$invoice->id"]);
				$action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"invoice/confirm/$invoice->id"]);
				$action_buttons.= "</div></td>";
			}
			$html.="<tr><td>$invoice->id</td><td>$invoice->order_id</td><td>$invoice->invoice_date</td><td>$invoice->subtotal</td><td>$invoice->tax</td><td>$invoice->total</td> $action_buttons</tr>";
		}
		$html.="</table>";
		$html.= pagination($page,$total_pages);
		return $html;
	}
	static function html_row_details($id){
		global $db,$tx,$base_url;
		$result =$db->query("select id,order_id,invoice_date,subtotal,tax,total from {$tx}invoices where id={$id}");
		$invoice=$result->fetch_object();
		$html="<table class='table'>";
		$html.="<tr><th colspan=\"2\">Invoice Show</th></tr>";
		$html.="<tr><th>Id</th><td>$invoice->id</td></tr>";
		$html.="<tr><th>Order Id</th><td>$invoice->order_id</td></tr>";
		$html.="<tr><th>Invoice Date</th><td>$invoice->invoice_date</td></tr>";
		$html.="<tr><th>Subtotal</th><td>$invoice->subtotal</td></tr>";
		$html.="<tr><th>Tax</th><td>$invoice->tax</td></tr>";
		$html.="<tr><th>Total</th><td>$invoice->total</td></tr>";

		$html.="</table>";
		return $html;
	}
}
?>
