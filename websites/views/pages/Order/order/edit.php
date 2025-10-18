<?php
echo Page::title(["title"=>"Edit Order"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"order", "text"=>"Manage Order"]);
echo Page::context_open();
echo Form::open(["route"=>"order/update"]);
	echo Form::input(["label"=>"Id","type"=>"hidden","name"=>"id","value"=>"$order->id"]);
	echo Form::input(["label"=>"Customer","name"=>"customer_id","table"=>"customers","value"=>"$order->customer_id"]);
	echo Form::input(["label"=>"Status","name"=>"status_id","table"=>"status","value"=>"$order->status_id"]);
	echo Form::input(["label"=>"Order Total","type"=>"text","name"=>"order_total","value"=>"$order->order_total"]);
	echo Form::input(["label"=>"Paid","type"=>"text","name"=>"paid","value"=>"$order->paid"]);
	echo Form::input(["label"=>"Discount Amount","type"=>"text","name"=>"discount_amount","value"=>"$order->discount_amount"]);
	echo Form::input(["label"=>"Delivery Date","type"=>"date","name"=>"delivery_date","value"=>"$order->delivery_date"]);
	echo Form::input(["label"=>"Delivery Address","type"=>"text","name"=>"delivery_address","value"=>"$order->delivery_address"]);

echo Form::input(["name"=>"update","class"=>"btn btn-success offset-2" , "value"=>"Save Chanage", "type"=>"submit"]);
echo Form::close();
echo Page::context_close();
echo Page::body_close();
