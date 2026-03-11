<?php
$url = explode ("?", urldecode($_SERVER['REQUEST_URI']));
$base_url = explode ("/", $url[0]);
// $base_url[2] - адрес текст
include('street_list.php');
switch (true) {
	case ($base_url[2] == ''):
		//Show page with all streets
		include('all_street.php');
		break;
	default:
		if ($names[$base_url[2]] == 1) {
			//Show current street page
			$current_street = $base_url[2];
			include('specific_street.php');
		} else {
			header("HTTP/1.0 404 Not Found");
			include('../404.php');
		}
}

