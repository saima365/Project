<?php
echo Page::title(["title"=>"Create Addresse"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"addresse", "text"=>"Manage Addresse"]);
echo Page::context_open();
echo Form::open(["route"=>"addresse/save"]);
	echo Form::input(["label"=>"Customer","name"=>"customer_id","table"=>"customers"]);

echo Form::input(["name"=>"create","class"=>"btn btn-primary offset-2", "value"=>"Save", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
