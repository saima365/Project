<?php
echo Page::title(["title"=>"Edit Recipe"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"recipe", "text"=>"Manage Recipe"]);
echo Page::context_open();
echo Form::open(["route"=>"recipe/update"]);
	echo Form::input(["label"=>"Id","type"=>"hidden","name"=>"id","value"=>"$recipe->id"]);
	echo Form::input(["label"=>"Production","name"=>"production_id","table"=>"productions","value"=>"$recipe->production_id"]);
	echo Form::input(["label"=>"Product","name"=>"product_id","table"=>"products","value"=>"$recipe->product_id"]);
	echo Form::input(["label"=>"Quantity","type"=>"text","name"=>"quantity","value"=>"$recipe->quantity"]);
	echo Form::input(["label"=>"Price","type"=>"text","name"=>"price","value"=>"$recipe->price"]);

echo Form::input(["name"=>"update","class"=>"btn btn-success offset-2" , "value"=>"Save Chanage", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
