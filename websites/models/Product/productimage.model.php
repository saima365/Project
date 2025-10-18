<?php
class ProductImage extends Model implements JsonSerializable{
	public $id;
	public $product_id;
	public $image;

	public function __construct(){
	}
	public function set($id,$product_id,$image){
		$this->id=$id;
		$this->product_id=$product_id;
		$this->image=$image;

	}
	public function save(){
		global $db,$tx;
		$db->query("insert into {$tx}product_images(product_id,image)values('$this->product_id','$this->image')");
		return $db->insert_id;
	}
	public function update(){
		global $db,$tx;
		$db->query("update {$tx}product_images set product_id='$this->product_id',image='$this->image' where id='$this->id'");
	}
	public static function delete($id){
		global $db,$tx;
		$db->query("delete from {$tx}product_images where id={$id}");
	}
	public function jsonSerialize():mixed{
		return get_object_vars($this);
	}
	public static function all(){
		global $db,$tx;
		$result=$db->query("select id,product_id,image from {$tx}product_images");
		$data=[];
		while($productimage=$result->fetch_object()){
			$data[]=$productimage;
		}
			return $data;
	}
	public static function pagination($page=1,$perpage=10,$criteria=""){
		global $db,$tx;
		$top=($page-1)*$perpage;
		$result=$db->query("select id,product_id,image from {$tx}product_images $criteria limit $top,$perpage");
		$data=[];
		while($productimage=$result->fetch_object()){
			$data[]=$productimage;
		}
			return $data;
	}
	public static function count($criteria=""){
		global $db,$tx;
		$result =$db->query("select count(*) from {$tx}product_images $criteria");
		list($count)=$result->fetch_row();
			return $count;
	}
	public static function find($id){
		global $db,$tx;
		$result =$db->query("select id,product_id,image from {$tx}product_images where id='$id'");
		$productimage=$result->fetch_object();
			return $productimage;
	}
	static function get_last_id(){
		global $db,$tx;
		$result =$db->query("select max(id) last_id from {$tx}product_images");
		$productimage =$result->fetch_object();
		return $productimage->last_id;
	}
	public function json(){
		return json_encode($this);
	}
	public function __toString(){
		return "		Id:$this->id<br> 
		Product Id:$this->product_id<br> 
		Image:$this->image<br> 
";
	}

	//-------------HTML----------//

	static function html_select($name="cmbProductImage"){
		global $db,$tx;
		$html="<select id='$name' name='$name'> ";
		$result =$db->query("select id,name from {$tx}product_images");
		while($productimage=$result->fetch_object()){
			$html.="<option value ='$productimage->id'>$productimage->name</option>";
		}
		$html.="</select>";
		return $html;
	}
	static function html_table($page = 1,$perpage = 10,$criteria="",$action=true){
		global $db,$tx,$base_url;
		$count_result =$db->query("select count(*) total from {$tx}product_images $criteria ");
		list($total_rows)=$count_result->fetch_row();
		$total_pages = ceil($total_rows /$perpage);
		$top = ($page - 1)*$perpage;
		$result=$db->query("select id,product_id,image from {$tx}product_images $criteria limit $top,$perpage");
		$html="<table class='table'>";
			$html.="<tr><th colspan='3'>".Html::link(["class"=>"btn btn-success","route"=>"productimage/create","text"=>"New ProductImage"])."</th></tr>";
		if($action){
			$html.="<tr><th>Id</th><th>Product Id</th><th>Image</th><th>Action</th></tr>";
		}else{
			$html.="<tr><th>Id</th><th>Product Id</th><th>Image</th></tr>";
		}
		while($productimage=$result->fetch_object()){
			$action_buttons = "";
			if($action){
				$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
				$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"productimage/show/$productimage->id"]);
				$action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"productimage/edit/$productimage->id"]);
				$action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"productimage/confirm/$productimage->id"]);
				$action_buttons.= "</div></td>";
			}
			$html.="<tr><td>$productimage->id</td><td>$productimage->product_id</td><td>$productimage->image</td> $action_buttons</tr>";
		}
		$html.="</table>";
		$html.= pagination($page,$total_pages);
		return $html;
	}
	static function html_row_details($id){
		global $db,$tx,$base_url;
		$result =$db->query("select id,product_id,image from {$tx}product_images where id={$id}");
		$productimage=$result->fetch_object();
		$html="<table class='table'>";
		$html.="<tr><th colspan=\"2\">ProductImage Show</th></tr>";
		$html.="<tr><th>Id</th><td>$productimage->id</td></tr>";
		$html.="<tr><th>Product Id</th><td>$productimage->product_id</td></tr>";
		$html.="<tr><th>Image</th><td>$productimage->image</td></tr>";

		$html.="</table>";
		return $html;
	}
}
?>
