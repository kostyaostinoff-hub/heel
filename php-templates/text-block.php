<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}

if ($text_for_block == '') {
	$text_for_block = 'Изготовление только из <span>РЕЗИНЫ</span>. Высокое качество продукции!';
}
?>
<section class="text_block">
	<?=$text_for_block?>
</section>