<?php
echo Page::title(["title"=>"Show ProductImage"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"productimage", "text"=>"Manage ProductImage"]);
echo Page::context_open();
echo ProductImage::html_row_details($id);
echo Page::context_close();
echo Page::body_close();
