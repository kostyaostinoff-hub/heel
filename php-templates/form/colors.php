<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
/*
?>

<fieldset>
	<legend>Выберите цвет оттиска:</legend>
	<?
	$info_text = ' Цвета оттисков на сайте могут отличаться от реальных. ';
	if ($current_url != '/pechati/pechati-po-ottisku' && $current_url != '/izgotovlenie-faksimile' && $current_url != '/stamp/shtamps-po-ottisku') {
		include('info.php');
	}
	?>
	<div id="colors_main_block">
		<input type="radio" class="hidden" name="imprint_color" id="blue_cb" checked value="Синий" data-price="0">
		<label for="blue_cb">
			<div class="selectable_block blue_cb">Синий</div>
		</label>
		<input type="radio" class="hidden" name="imprint_color" id="black_cb" value="Чёрный" data-price="150">
		<label for="black_cb">
			<div class="selectable_block black_cb">Чёрный (+150р.)</div>
		</label>
		<input type="radio" class="hidden" name="imprint_color" id="red_cb" value="Красный" data-price="150">
		<label for="red_cb">
			<div class="selectable_block red_cb">Красный (+150р.)</div>
		</label>
		<input type="radio" class="hidden" name="imprint_color" id="purple_cb" value="Фиолетовый" data-price="150">
		<label for="purple_cb">
			<div class="selectable_block purple_cb">Фиолетовый (+150р.)</div>
		</label>
		<input type="radio" class="hidden" name="imprint_color" id="green_cb" value="Зелёный" data-price="150">
		<label for="green_cb">
			<div class="selectable_block green_cb">Зелёный (+150р.)</div>
		</label>
	</div>
</fieldset>
*/