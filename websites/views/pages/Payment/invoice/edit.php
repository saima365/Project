<?php
echo Page::title(["title"=>"Edit Invoice"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"invoice", "text"=>"Manage Invoice"]);
echo Page::context_open();
echo Form::open(["route"=>"invoice/update"]);
	echo Form::input(["label"=>"Id","type"=>"hidden","name"=>"id","value"=>"$invoice->id"]);
	echo Form::input(["label"=>"Order","name"=>"order_id","table"=>"orders","value"=>"$invoice->order_id"]);
	echo Form::input(["label"=>"Subtotal","type"=>"text","name"=>"subtotal","value"=>"$invoice->subtotal"]);
	echo Form::input(["label"=>"Tax","type"=>"text","name"=>"tax","value"=>"$invoice->tax"]);
	echo Form::input(["label"=>"Total","type"=>"text","name"=>"total","value"=>"$invoice->total"]);

echo Form::input(["name"=>"update","class"=>"btn btn-success offset-2" , "value"=>"Save Chanage", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
