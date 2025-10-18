<?php
echo Page::title(["title"=>"Edit ProductImage"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"productimage", "text"=>"Manage ProductImage"]);
echo Page::context_open();
echo Form::open(["route"=>"productimage/update"]);
	echo Form::input(["label"=>"Id","type"=>"hidden","name"=>"id","value"=>"$productimage->id"]);
	echo Form::input(["label"=>"Product","name"=>"product_id","table"=>"products","value"=>"$productimage->product_id"]);
	echo Form::input(["label"=>"Image","type"=>"text","name"=>"image","value"=>"$productimage->image"]);

echo Form::input(["name"=>"update","class"=>"btn btn-success offset-2" , "value"=>"Save Chanage", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
