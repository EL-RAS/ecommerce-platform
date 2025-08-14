<?php
	function lang ($phrase) {
		static $lang = array(

			// Navbar Words

			"brand_name" => "MyShop",
			"home" => "Home",
			"categories" => "Categories",
			"items" => "Items",
			"members" => "Members",
			"comments" => "Comments",
			"statistics" => "Statistics",
			"logs" => "Logs",
			"username" => "Admin",
			"view_shop" => "View Shop",
			"edit_profile" => "Edit Profile",
			"settings" => "Settings",
			"logout" => "Logout",

			// Index Words
			"admin_login" => "Admin Login",
		);

		return $lang[$phrase];
	}