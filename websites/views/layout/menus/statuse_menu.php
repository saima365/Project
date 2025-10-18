<?php
	echo Menu::item([
		"name"=>"Statuse",
		"icon"=>"nav-icon fa fa-wrench",
		"route"=>"#",
		"links"=>[
			["route"=>"statuse/create","text"=>"Create Statuse","icon"=>"far fa-circle nav-icon"],
			["route"=>"statuse","text"=>"Manage Statuse","icon"=>"far fa-circle nav-icon"],
		]
	]);
