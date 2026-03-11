<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
include_once('files.php');
?>

<fieldset>
	<legend>Оплата и доставка</legend>
	<fieldset>
		<legend>Варианты оплаты</legend>
		<div class="input_radio">
			<input type="radio" name="payment" value="Наличный расчет" id="payment_1" checked>
			<label for="payment_1">Наличный расчет</label>
		</div>
		<div class="input_radio">
			<input type="radio" name="payment" value="Счет на юр. лицо" id="payment_2">
			<label for="payment_2">Счет на юр. лицо</label>
		</div>
		<div class="input_radio">
			<input type="radio" name="payment" value="На банковскую карту" id="payment_3">
			<label for="payment_3">На банковскую карту</label>
		</div>
		<div class="input_radio">
			<input type="radio" name="payment" value="Электронные деньги" id="payment_4">
			<label for="payment_4">Электронные деньги</label>
		</div>
		<div class="input_radio crypto">
			<input type="radio" name="payment" value="crypto" id="payment_5">
			<label for="payment_5">Криптовалюта</label>
		</div>
	</fieldset>
	<fieldset>
		<legend>Варианты доставки</legend>
	 	<div class="input_radio">
			 <input type="radio" name="delivery" value="Самовывоз М. Серпуховская" id="delivery_1" checked
			       data-price="0">
			<label for="delivery_1">Самовывоз М. Серпуховская (временно не доступно)<b></b></label>
		</div>

		 <div class="input_radio">
			<input type="radio" name="delivery" value="Самовывоз М. Ленинский проспект" id="delivery_2" data-price="0">
			<label for="delivery_2">Самовывоз М. Ленинский проспект, ул. Орджоникидзе, 12с4</label>
		</div>		<div class="input_radio">
			<input type="radio" name="delivery" value="Самовывоз М. Алексеевская" id="delivery_2_a" data-price="0">
			<label for="delivery_2_a">Самовывоз М. Алексеевская, ул. Большая Марьинская, 9с1</label>
		</div>
<!-- 
		<div class="input_radio">
			<input type="radio" name="delivery" value="Самовывоз М. Коломенская" id="delivery_2_b" data-price="0">
			<label for="delivery_2_b">Самовывоз М. Коломенская, ул. Нагатинская, 22к1</label>
		</div>
-->
        <?

        /*
        <div class="input_radio" data-express="no">
			<input type="radio" name="delivery" value="Доставка до метро" id="delivery_3" data-price="200"
			       data-alternative="delivery_3_1" disabled>
			<label for="delivery_3">Доставка до метро (временно не доступно) (+200&nbsp;р.; 1-2 дня)</label>
		</div>
		<div class="input_radio hidden" data-express="yes">
			<input type="radio" name="delivery" value="Доставка до метро Экспресс" id="delivery_3_1" data-price="300"
			       data-alternative="delivery_3" disabled>
			<label for="delivery_3_1"> Доставка до метро (временно не доступно) Экспресс (+300&nbsp;р.; от 1 часа)
            </label>
		</div>
         */
        ?>
		<div class="input_radio" data-express="no">
			<input type="radio" name="delivery" value="Доставка до адреса" id="delivery_4" data-price="400"
			       data-alternative="delivery_4_1">
			<label for="delivery_4">Доставка до адреса (+400&nbsp;р.; 1-2 дня)</label>
		</div>
		<div class="input_radio hidden" data-express="yes">
			<input type="radio" name="delivery" value="Доставка до адреса Экспресс" id="delivery_4_1" data-price="500"
			       data-alternative="delivery_4">
			<label for="delivery_4_1"> Доставка до адреса Экспресс (+500&nbsp;р.; от 1 часа)</label>
		</div>
		<div class="input_radio" data-express="no">
			<input type="radio" name="delivery" value="Доставка за МКАД" id="delivery_6" data-price="600"
			       data-alternative="delivery_6_1">
			<label for="delivery_6">Доставка за МКАД до 10 км (+600&nbsp;р.; 1-2 дня)</label>
		</div>
		<div class="input_radio hidden" data-express="yes">
			<input type="radio" name="delivery" value="Доставка за МКАД Экспресс" id="delivery_6_1" data-price="800"
			       data-alternative="delivery_6">
			<label for="delivery_6_1">Доставка за МКАД Экспресс до 10 км (+800&nbsp;р.; в день заказа)</label>
		</div>
		<div class="input_radio">
			<input type="radio" name="delivery" value="Доставка почтовыми службами" id="delivery_8"
			       data-price="Индивидуальный расчет">
			<label for="delivery_8">Доставка почтовыми службами (индивидуальный расчет)</label>
		</div>
		<div class="input_text" id="delivery_address_wrapper" style="display:none;">
			<label for="delivery_address">Адрес доставки:</label>
			<textarea name="delivery_address" id="delivery_address"></textarea>
		</div>
	</fieldset>
</fieldset>

<fieldset>
	<legend>Контактная информация</legend>
	<div class="input_text">
		<label for="client_name" class="required">Контактное лицо</label>
		<input type="text" name="client_name" id="client_name" required>
	</div>
	<div class="input_text">
		<label for="client_phone" class="required">Контактный телефон</label>
		<input type="text" name="client_phone" id="client_phone" required
		       onclick="ym(52251304, 'reachGoal', 'formtel');return true;">
	</div>
	<div class="input_text">
		<label for="client_mail">E-mail</label>
		<input type="text" name="client_mail" id="client_mail">
	</div>
	<div class="input_text">
		<label for="client_comment">Комментарий к заказу</label>
		<textarea name="client_comment" id="client_comment" rows="4"></textarea>
	</div>
</fieldset>

<div class="hidden">
	<input type="hidden" name="previous_page" value="<?= $current_url ?>">
	<input type="hidden" name="imprint_final" id="imprint_final">
	<input type="hidden" name="osnastka_final" id="osnastka_final">
	<input type="hidden" name="total_cost" id="total_cost">
</div>

<?
if ($current_url == '/izgotovlenie-faksimile' || $current_url == '/stamp/shtamps-po-ottisku' || $current_url == '/pechati/pechati-po-ottisku' || $current_url == '/pechati/relefnaya-pechat') {
	$show_table = ' hidden';
}
?>
<table class="main_table<?= $show_table ?>" id="order_table">
	<tbody></tbody>
</table>

<div class="submit_wrapper">
	<input type="submit" value="Отправить заказ">
</div>
<script defer src="/media/form_1.js?date=<?= random_int(0, 9999999) ?>"></script>
