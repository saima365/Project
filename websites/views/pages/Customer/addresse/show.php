<?php
echo Page::title(["title"=>"Show Addresse"]);
echo Page::body_open();
echo Html::link(["class"=>"btn btn-success", "route"=>"addresse", "text"=>"Manage Addresse"]);
echo Page::context_open();
echo Addresse::html_row_details($id);
echo Page::context_close();
echo Page::body_close();
