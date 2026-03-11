<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
