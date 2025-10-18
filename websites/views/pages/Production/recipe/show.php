<?php
echo Page::title(["title"=>"Show Recipe"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"recipe", "text"=>"Manage Recipe"]);
echo Page::context_open();
echo Recipe::html_row_details($id);
echo Page::context_close();
echo Page::body_close();
