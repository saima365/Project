<?php
echo Page::title(["title"=>"Create Purchase"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"purchase", "text"=>"Manage Purchase"]);
echo Page::context_open();
echo Form::open(["route"=>"purchase/save"]);
	echo Form::input(["label"=>"Supplier","name"=>"supplier_id","table"=>"suppliers"]);
	echo Form::input(["label"=>"Subtotal","type"=>"text","name"=>"subtotal"]);
	echo Form::input(["label"=>"Discount Amount","type"=>"text","name"=>"discount_amount"]);
	echo Form::input(["label"=>"Net Total","type"=>"text","name"=>"net_total"]);
	echo Form::input(["label"=>"Status","name"=>"status_id","table"=>"status"]);

echo Form::input(["name"=>"create","class"=>"btn btn-primary offset-2", "value"=>"Save", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
