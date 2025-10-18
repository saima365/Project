<?php
echo Page::title(["title"=>"Show Transaction"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"transaction", "text"=>"Manage Transaction"]);
echo Page::context_open();
echo Transaction::html_row_details($id);
echo Page::context_close();
echo Page::body_close();
