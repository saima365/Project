<?php
	echo Menu::item([
		"name"=>"Transaction",
		"icon"=>"nav-icon fa fa-wrench",
		"route"=>"#",
		"links"=>[
			["route"=>"transaction/create","text"=>"Create Transaction","icon"=>"far fa-circle nav-icon"],
			["route"=>"transaction","text"=>"Manage Transaction","icon"=>"far fa-circle nav-icon"],
		]
	]);
