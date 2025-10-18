<?php
echo Page::title(["title"=>"Edit Transaction"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"transaction", "text"=>"Manage Transaction"]);
echo Page::context_open();
echo Form::open(["route"=>"transaction/update"]);
	echo Form::input(["label"=>"Id","type"=>"hidden","name"=>"id","value"=>"$transaction->id"]);
	echo Form::input(["label"=>"Name","type"=>"text","name"=>"name","value"=>"$transaction->name"]);
	echo Form::input(["label"=>"Factor","type"=>"textarea","name"=>"factor","value"=>"$transaction->factor"]);

echo Form::input(["name"=>"update","class"=>"btn btn-success offset-2" , "value"=>"Save Chanage", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
