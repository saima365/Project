<?php
echo Page::title(["title"=>"Edit Production"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"production", "text"=>"Manage Production"]);
echo Page::context_open();
echo Form::open(["route"=>"production/update"]);
	echo Form::input(["label"=>"Id","type"=>"hidden","name"=>"id","value"=>"$production->id"]);
	echo Form::input(["label"=>"Product","name"=>"product_id","table"=>"products","value"=>"$production->product_id"]);
	echo Form::input(["label"=>"Quantity","type"=>"text","name"=>"quantity","value"=>"$production->quantity"]);
	echo Form::input(["label"=>"Production Cost","type"=>"text","name"=>"production_cost","value"=>"$production->production_cost"]);
	echo Form::input(["label"=>"Overhead Cost","type"=>"text","name"=>"overhead_cost","value"=>"$production->overhead_cost"]);
	echo Form::input(["label"=>"Total Cost","type"=>"text","name"=>"total_cost","value"=>"$production->total_cost"]);

echo Form::input(["name"=>"update","class"=>"btn btn-success offset-2" , "value"=>"Save Chanage", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
