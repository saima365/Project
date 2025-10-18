<?php
class Production extends Model implements JsonSerializable{
	public $id;
	public $product_id;
	public $quantity;
	public $production_cost;
	public $overhead_cost;
	public $total_cost;
	public $created_at;
	public $updated_at;

	public function __construct(){
	}
	public function set($id,$product_id,$quantity,$production_cost,$overhead_cost,$total_cost,$created_at,$updated_at){
		$this->id=$id;
		$this->product_id=$product_id;
		$this->quantity=$quantity;
		$this->production_cost=$production_cost;
		$this->overhead_cost=$overhead_cost;
		$this->total_cost=$total_cost;
		$this->created_at=$created_at;
		$this->updated_at=$updated_at;

	}
	public function save(){
		global $db,$tx;
		$db->query("insert into {$tx}productions(product_id,quantity,production_cost,overhead_cost,total_cost,created_at,updated_at)values('$this->product_id','$this->quantity','$this->production_cost','$this->overhead_cost','$this->total_cost','$this->created_at','$this->updated_at')");
		return $db->insert_id;
	}
	public function update(){
		global $db,$tx;
		$db->query("update {$tx}productions set product_id='$this->product_id',quantity='$this->quantity',production_cost='$this->production_cost',overhead_cost='$this->overhead_cost',total_cost='$this->total_cost',created_at='$this->created_at',updated_at='$this->updated_at' where id='$this->id'");
	}
	public static function delete($id){
		global $db,$tx;
		$db->query("delete from {$tx}productions where id={$id}");
	}
	public function jsonSerialize():mixed{
		return get_object_vars($this);
	}
	public static function all(){
		global $db,$tx;
		$result=$db->query("select id,product_id,quantity,production_cost,overhead_cost,total_cost,created_at,updated_at from {$tx}productions");
		$data=[];
		while($production=$result->fetch_object()){
			$data[]=$production;
		}
			return $data;
	}
	public static function pagination($page=1,$perpage=10,$criteria=""){
		global $db,$tx;
		$top=($page-1)*$perpage;
		$result=$db->query("select id,product_id,quantity,production_cost,overhead_cost,total_cost,created_at,updated_at from {$tx}productions $criteria limit $top,$perpage");
		$data=[];
		while($production=$result->fetch_object()){
			$data[]=$production;
		}
			return $data;
	}
	public static function count($criteria=""){
		global $db,$tx;
		$result =$db->query("select count(*) from {$tx}productions $criteria");
		list($count)=$result->fetch_row();
			return $count;
	}
	public static function find($id){
		global $db,$tx;
		$result =$db->query("select id,product_id,quantity,production_cost,overhead_cost,total_cost,created_at,updated_at from {$tx}productions where id='$id'");
		$production=$result->fetch_object();
			return $production;
	}
	static function get_last_id(){
		global $db,$tx;
		$result =$db->query("select max(id) last_id from {$tx}productions");
		$production =$result->fetch_object();
		return $production->last_id;
	}
	public function json(){
		return json_encode($this);
	}
	public function __toString(){
		return "		Id:$this->id<br> 
		Product Id:$this->product_id<br> 
		Quantity:$this->quantity<br> 
		Production Cost:$this->production_cost<br> 
		Overhead Cost:$this->overhead_cost<br> 
		Total Cost:$this->total_cost<br> 
		Created At:$this->created_at<br> 
		Updated At:$this->updated_at<br> 
";
	}

	//-------------HTML----------//

	static function html_select($name="cmbProduction"){
		global $db,$tx;
		$html="<select id='$name' name='$name'> ";
		$result =$db->query("select id,name from {$tx}productions");
		while($production=$result->fetch_object()){
			$html.="<option value ='$production->id'>$production->name</option>";
		}
		$html.="</select>";
		return $html;
	}
	static function html_table($page = 1,$perpage = 10,$criteria="",$action=true){
		global $db,$tx,$base_url;
		$count_result =$db->query("select count(*) total from {$tx}productions $criteria ");
		list($total_rows)=$count_result->fetch_row();
		$total_pages = ceil($total_rows /$perpage);
		$top = ($page - 1)*$perpage;
		$result=$db->query("select id,product_id,quantity,production_cost,overhead_cost,total_cost,created_at,updated_at from {$tx}productions $criteria limit $top,$perpage");
		$html="<table class='table'>";
			$html.="<tr><th colspan='3'>".Html::link(["class"=>"btn btn-success","route"=>"production/create","text"=>"New Production"])."</th></tr>";
		if($action){
			$html.="<tr><th>Id</th><th>Product Id</th><th>Quantity</th><th>Production Cost</th><th>Overhead Cost</th><th>Total Cost</th><th>Created At</th><th>Updated At</th><th>Action</th></tr>";
		}else{
			$html.="<tr><th>Id</th><th>Product Id</th><th>Quantity</th><th>Production Cost</th><th>Overhead Cost</th><th>Total Cost</th><th>Created At</th><th>Updated At</th></tr>";
		}
		while($production=$result->fetch_object()){
			$action_buttons = "";
			if($action){
				$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
				$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"production/show/$production->id"]);
				$action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"production/edit/$production->id"]);
				$action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"production/confirm/$production->id"]);
				$action_buttons.= "</div></td>";
			}
			$html.="<tr><td>$production->id</td><td>$production->product_id</td><td>$production->quantity</td><td>$production->production_cost</td><td>$production->overhead_cost</td><td>$production->total_cost</td><td>$production->created_at</td><td>$production->updated_at</td> $action_buttons</tr>";
		}
		$html.="</table>";
		$html.= pagination($page,$total_pages);
		return $html;
	}
	static function html_row_details($id){
		global $db,$tx,$base_url;
		$result =$db->query("select id,product_id,quantity,production_cost,overhead_cost,total_cost,created_at,updated_at from {$tx}productions where id={$id}");
		$production=$result->fetch_object();
		$html="<table class='table'>";
		$html.="<tr><th colspan=\"2\">Production Show</th></tr>";
		$html.="<tr><th>Id</th><td>$production->id</td></tr>";
		$html.="<tr><th>Product Id</th><td>$production->product_id</td></tr>";
		$html.="<tr><th>Quantity</th><td>$production->quantity</td></tr>";
		$html.="<tr><th>Production Cost</th><td>$production->production_cost</td></tr>";
		$html.="<tr><th>Overhead Cost</th><td>$production->overhead_cost</td></tr>";
		$html.="<tr><th>Total Cost</th><td>$production->total_cost</td></tr>";
		$html.="<tr><th>Created At</th><td>$production->created_at</td></tr>";
		$html.="<tr><th>Updated At</th><td>$production->updated_at</td></tr>";

		$html.="</table>";
		return $html;
	}
}
?>
