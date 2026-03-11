<?
header('HTTP/1.1 301 Moved Permanently');
header('Location: https://'. $_SERVER['SERVER_NAME'] . '/pechati/pechat-vracha?g='.$_GET['g']);
?>

