<?php
echo Page::title(["title"=>"Edit Addresse"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"addresse", "text"=>"Manage Addresse"]);
echo Page::context_open();
echo Form::open(["route"=>"addresse/update"]);
	echo Form::input(["label"=>"Id","type"=>"hidden","name"=>"id","value"=>"$addresse->id"]);
	echo Form::input(["label"=>"Customer","name"=>"customer_id","table"=>"customers","value"=>"$addresse->customer_id"]);

echo Form::input(["name"=>"update","class"=>"btn btn-success offset-2" , "value"=>"Save Chanage", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
