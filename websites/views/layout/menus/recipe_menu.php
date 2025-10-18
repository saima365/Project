<?php
	echo Menu::item([
		"name"=>"Recipe",
		"icon"=>"nav-icon fa fa-wrench",
		"route"=>"#",
		"links"=>[
			["route"=>"recipe/create","text"=>"Create Recipe","icon"=>"far fa-circle nav-icon"],
			["route"=>"recipe","text"=>"Manage Recipe","icon"=>"far fa-circle nav-icon"],
		]
	]);
