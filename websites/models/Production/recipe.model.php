<?php
class Recipe extends Model implements JsonSerializable{
	public $id;
	public $production_id;
	public $product_id;
	public $quantity;
	public $price;
	public $created_at;
	public $updated_at;

	public function __construct(){
	}
	public function set($id,$production_id,$product_id,$quantity,$price,$created_at,$updated_at){
		$this->id=$id;
		$this->production_id=$production_id;
		$this->product_id=$product_id;
		$this->quantity=$quantity;
		$this->price=$price;
		$this->created_at=$created_at;
		$this->updated_at=$updated_at;

	}
	public function save(){
		global $db,$tx;
		$db->query("insert into {$tx}recipes(production_id,product_id,quantity,price,created_at,updated_at)values('$this->production_id','$this->product_id','$this->quantity','$this->price','$this->created_at','$this->updated_at')");
		return $db->insert_id;
	}
	public function update(){
		global $db,$tx;
		$db->query("update {$tx}recipes set production_id='$this->production_id',product_id='$this->product_id',quantity='$this->quantity',price='$this->price',created_at='$this->created_at',updated_at='$this->updated_at' where id='$this->id'");
	}
	public static function delete($id){
		global $db,$tx;
		$db->query("delete from {$tx}recipes where id={$id}");
	}
	public function jsonSerialize():mixed{
		return get_object_vars($this);
	}
	public static function all(){
		global $db,$tx;
		$result=$db->query("select id,production_id,product_id,quantity,price,created_at,updated_at from {$tx}recipes");
		$data=[];
		while($recipe=$result->fetch_object()){
			$data[]=$recipe;
		}
			return $data;
	}
	public static function pagination($page=1,$perpage=10,$criteria=""){
		global $db,$tx;
		$top=($page-1)*$perpage;
		$result=$db->query("select id,production_id,product_id,quantity,price,created_at,updated_at from {$tx}recipes $criteria limit $top,$perpage");
		$data=[];
		while($recipe=$result->fetch_object()){
			$data[]=$recipe;
		}
			return $data;
	}
	public static function count($criteria=""){
		global $db,$tx;
		$result =$db->query("select count(*) from {$tx}recipes $criteria");
		list($count)=$result->fetch_row();
			return $count;
	}
	public static function find($id){
		global $db,$tx;
		$result =$db->query("select id,production_id,product_id,quantity,price,created_at,updated_at from {$tx}recipes where id='$id'");
		$recipe=$result->fetch_object();
			return $recipe;
	}
	static function get_last_id(){
		global $db,$tx;
		$result =$db->query("select max(id) last_id from {$tx}recipes");
		$recipe =$result->fetch_object();
		return $recipe->last_id;
	}
	public function json(){
		return json_encode($this);
	}
	public function __toString(){
		return "		Id:$this->id<br> 
		Production Id:$this->production_id<br> 
		Product Id:$this->product_id<br> 
		Quantity:$this->quantity<br> 
		Price:$this->price<br> 
		Created At:$this->created_at<br> 
		Updated At:$this->updated_at<br> 
";
	}

	//-------------HTML----------//

	static function html_select($name="cmbRecipe"){
		global $db,$tx;
		$html="<select id='$name' name='$name'> ";
		$result =$db->query("select id,name from {$tx}recipes");
		while($recipe=$result->fetch_object()){
			$html.="<option value ='$recipe->id'>$recipe->name</option>";
		}
		$html.="</select>";
		return $html;
	}
	static function html_table($page = 1,$perpage = 10,$criteria="",$action=true){
		global $db,$tx,$base_url;
		$count_result =$db->query("select count(*) total from {$tx}recipes $criteria ");
		list($total_rows)=$count_result->fetch_row();
		$total_pages = ceil($total_rows /$perpage);
		$top = ($page - 1)*$perpage;
		$result=$db->query("select id,production_id,product_id,quantity,price,created_at,updated_at from {$tx}recipes $criteria limit $top,$perpage");
		$html="<table class='table'>";
			$html.="<tr><th colspan='3'>".Html::link(["class"=>"btn btn-success","route"=>"recipe/create","text"=>"New Recipe"])."</th></tr>";
		if($action){
			$html.="<tr><th>Id</th><th>Production Id</th><th>Product Id</th><th>Quantity</th><th>Price</th><th>Created At</th><th>Updated At</th><th>Action</th></tr>";
		}else{
			$html.="<tr><th>Id</th><th>Production Id</th><th>Product Id</th><th>Quantity</th><th>Price</th><th>Created At</th><th>Updated At</th></tr>";
		}
		while($recipe=$result->fetch_object()){
			$action_buttons = "";
			if($action){
				$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
				$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"recipe/show/$recipe->id"]);
				$action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"recipe/edit/$recipe->id"]);
				$action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"recipe/confirm/$recipe->id"]);
				$action_buttons.= "</div></td>";
			}
			$html.="<tr><td>$recipe->id</td><td>$recipe->production_id</td><td>$recipe->product_id</td><td>$recipe->quantity</td><td>$recipe->price</td><td>$recipe->created_at</td><td>$recipe->updated_at</td> $action_buttons</tr>";
		}
		$html.="</table>";
		$html.= pagination($page,$total_pages);
		return $html;
	}
	static function html_row_details($id){
		global $db,$tx,$base_url;
		$result =$db->query("select id,production_id,product_id,quantity,price,created_at,updated_at from {$tx}recipes where id={$id}");
		$recipe=$result->fetch_object();
		$html="<table class='table'>";
		$html.="<tr><th colspan=\"2\">Recipe Show</th></tr>";
		$html.="<tr><th>Id</th><td>$recipe->id</td></tr>";
		$html.="<tr><th>Production Id</th><td>$recipe->production_id</td></tr>";
		$html.="<tr><th>Product Id</th><td>$recipe->product_id</td></tr>";
		$html.="<tr><th>Quantity</th><td>$recipe->quantity</td></tr>";
		$html.="<tr><th>Price</th><td>$recipe->price</td></tr>";
		$html.="<tr><th>Created At</th><td>$recipe->created_at</td></tr>";
		$html.="<tr><th>Updated At</th><td>$recipe->updated_at</td></tr>";

		$html.="</table>";
		return $html;
	}
}
?>
