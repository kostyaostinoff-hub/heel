<?
header('HTTP/1.1 301 Moved Permanently');
header('Location: https://' . $_SERVER['SERVER_NAME'] . '/stamp/shtamps-po-ottisku?g=' . $_GET['g']);
?>
