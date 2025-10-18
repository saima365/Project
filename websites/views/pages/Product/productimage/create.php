<?php
echo Page::title(["title"=>"Create ProductImage"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"productimage", "text"=>"Manage ProductImage"]);
echo Page::context_open();
echo Form::open(["route"=>"productimage/save"]);
	echo Form::input(["label"=>"Product","name"=>"product_id","table"=>"products"]);
	echo Form::input(["label"=>"Image","type"=>"text","name"=>"image"]);

echo Form::input(["name"=>"create","class"=>"btn btn-primary offset-2", "value"=>"Save", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
