<?php
class Addresse extends Model implements JsonSerializable{
	public $id;
	public $customer_id;

	public function __construct(){
	}
	public function set($id,$customer_id){
		$this->id=$id;
		$this->customer_id=$customer_id;

	}
	public function save(){
		global $db,$tx;
		$db->query("insert into {$tx}addresses(customer_id)values('$this->customer_id')");
		return $db->insert_id;
	}
	public function update(){
		global $db,$tx;
		$db->query("update {$tx}addresses set customer_id='$this->customer_id' where id='$this->id'");
	}
	public static function delete($id){
		global $db,$tx;
		$db->query("delete from {$tx}addresses where id={$id}");
	}
	public function jsonSerialize():mixed{
		return get_object_vars($this);
	}
	public static function all(){
		global $db,$tx;
		$result=$db->query("select id,customer_id from {$tx}addresses");
		$data=[];
		while($addresse=$result->fetch_object()){
			$data[]=$addresse;
		}
			return $data;
	}
	public static function pagination($page=1,$perpage=10,$criteria=""){
		global $db,$tx;
		$top=($page-1)*$perpage;
		$result=$db->query("select id,customer_id from {$tx}addresses $criteria limit $top,$perpage");
		$data=[];
		while($addresse=$result->fetch_object()){
			$data[]=$addresse;
		}
			return $data;
	}
	public static function count($criteria=""){
		global $db,$tx;
		$result =$db->query("select count(*) from {$tx}addresses $criteria");
		list($count)=$result->fetch_row();
			return $count;
	}
	public static function find($id){
		global $db,$tx;
		$result =$db->query("select id,customer_id from {$tx}addresses where id='$id'");
		$addresse=$result->fetch_object();
			return $addresse;
	}
	static function get_last_id(){
		global $db,$tx;
		$result =$db->query("select max(id) last_id from {$tx}addresses");
		$addresse =$result->fetch_object();
		return $addresse->last_id;
	}
	public function json(){
		return json_encode($this);
	}
	public function __toString(){
		return "		Id:$this->id<br> 
		Customer Id:$this->customer_id<br> 
";
	}

	//-------------HTML----------//

	static function html_select($name="cmbAddresse"){
		global $db,$tx;
		$html="<select id='$name' name='$name'> ";
		$result =$db->query("select id,name from {$tx}addresses");
		while($addresse=$result->fetch_object()){
			$html.="<option value ='$addresse->id'>$addresse->name</option>";
		}
		$html.="</select>";
		return $html;
	}
	static function html_table($page = 1,$perpage = 10,$criteria="",$action=true){
		global $db,$tx,$base_url;
		$count_result =$db->query("select count(*) total from {$tx}addresses $criteria ");
		list($total_rows)=$count_result->fetch_row();
		$total_pages = ceil($total_rows /$perpage);
		$top = ($page - 1)*$perpage;
		$result=$db->query("select id,customer_id from {$tx}addresses $criteria limit $top,$perpage");
		$html="<table class='table'>";
			$html.="<tr><th colspan='3'>".Html::link(["class"=>"btn btn-success","route"=>"addresse/create","text"=>"New Addresse"])."</th></tr>";
		if($action){
			$html.="<tr><th>Id</th><th>Customer Id</th><th>Action</th></tr>";
		}else{
			$html.="<tr><th>Id</th><th>Customer Id</th></tr>";
		}
		while($addresse=$result->fetch_object()){
			$action_buttons = "";
			if($action){
				$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
				$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"addresse/show/$addresse->id"]);
				$action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"addresse/edit/$addresse->id"]);
				$action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"addresse/confirm/$addresse->id"]);
				$action_buttons.= "</div></td>";
			}
			$html.="<tr><td>$addresse->id</td><td>$addresse->customer_id</td> $action_buttons</tr>";
		}
		$html.="</table>";
		$html.= pagination($page,$total_pages);
		return $html;
	}
	static function html_row_details($id){
		global $db,$tx,$base_url;
		$result =$db->query("select id,customer_id from {$tx}addresses where id={$id}");
		$addresse=$result->fetch_object();
		$html="<table class='table'>";
		$html.="<tr><th colspan=\"2\">Addresse Show</th></tr>";
		$html.="<tr><th>Id</th><td>$addresse->id</td></tr>";
		$html.="<tr><th>Customer Id</th><td>$addresse->customer_id</td></tr>";

		$html.="</table>";
		return $html;
	}
}
?>
