<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
if ($info_text === 'В конце страницы будет таблица для проверки заказа.') {
	$id = 'id="mobile_info_block"';
} else
	if ($info_text === 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!') {
		$id = 'id="form_warning"';
	} else {
		$id = '';
	}

?>

<div class="form_info" <?= $id ?>>
	<span>?</span>
	<span><?= $info_text ?></span>
</div>
