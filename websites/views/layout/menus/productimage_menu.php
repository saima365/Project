<?php
	echo Menu::item([
		"name"=>"Productimage",
		"icon"=>"nav-icon fa fa-wrench",
		"route"=>"#",
		"links"=>[
			["route"=>"productimage/create","text"=>"Create Productimage","icon"=>"far fa-circle nav-icon"],
			["route"=>"productimage","text"=>"Manage Productimage","icon"=>"far fa-circle nav-icon"],
		]
	]);
