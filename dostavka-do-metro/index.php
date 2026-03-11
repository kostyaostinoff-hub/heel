<?php
$url = explode ("?", urldecode($_SERVER['REQUEST_URI']));
$base_url = explode ("/", $url[0]);
// $base_url[2] - метро текст
include('metro_list.php');
switch (true) {
	case ($base_url[2] == ''):
		//Show page with all stations
		include('all_metro.php');
		break;
	default:
		if ($names[$base_url[2]] == 1) {
			//Show current metro page
			$current_station = $base_url[2];
			include('specific_metro.php');
		} else {
			header("HTTP/1.0 404 Not Found");
			include('../404.php');
		}
}