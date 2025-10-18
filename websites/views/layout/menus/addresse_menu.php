<?php
	echo Menu::item([
		"name"=>"Addresse",
		"icon"=>"nav-icon fa fa-wrench",
		"route"=>"#",
		"links"=>[
			["route"=>"addresse/create","text"=>"Create Addresse","icon"=>"far fa-circle nav-icon"],
			["route"=>"addresse","text"=>"Manage Addresse","icon"=>"far fa-circle nav-icon"],
		]
	]);
