<?php
echo Page::title(["title"=>"Create Production"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"production", "text"=>"Manage Production"]);
echo Page::context_open();
echo Form::open(["route"=>"production/save"]);
	echo Form::input(["label"=>"Product","name"=>"product_id","table"=>"products"]);
	echo Form::input(["label"=>"Quantity","type"=>"text","name"=>"quantity"]);
	echo Form::input(["label"=>"Production Cost","type"=>"text","name"=>"production_cost"]);
	echo Form::input(["label"=>"Overhead Cost","type"=>"text","name"=>"overhead_cost"]);
	echo Form::input(["label"=>"Total Cost","type"=>"text","name"=>"total_cost"]);

echo Form::input(["name"=>"create","class"=>"btn btn-primary offset-2", "value"=>"Save", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
