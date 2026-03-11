<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
if ($current_url == '/pechati/pechat-dlya-ip') {
	$what_entity = ' selected';
}
?>
<fieldset>
	<legend>Данные для изготовления печати</legend>
	<div class="input_longtext">
		<label for="org_type" class="required">Организационно-правовая форма</label>
		<select required name="org_type" id="org_type">
			<option value="ООО">ООО
			</option>
			<option value="ПАО">ПАО
			</option>
			<option value="АО">АО
			</option>
			<option value="ЗАО">ЗАО
			</option>
			<option value="ИП"<?= $what_entity ?>>ИП
			</option>
			<option value="Самозанятый">Самозанятый
			</option>
			<option value="Другое">Другое</option>
		</select>
	</div>
	<div class="input_longtext">
		<label for="org_name" class="required">Название (для ИП - ФИО полностью)</label>
		<input type="text" name="org_name" id="org_name" required onclick="ym(52251304, 'reachGoal', 'formnamecomp');return true;">
	</div>
	<div class="input_longtext">
		<label for="ogrn" class="required">ОГРН / ОГРНИП / СНИЛС (для самозанятых)</label>
		<input type="text" name="ogrn" id="ogrn" required>
	</div>
	<div class="input_longtext">
		<label for="inn">ИНН (по желанию)</label>
		<input type="text" name="inn" id="inn">
	</div>
	<div class="input_longtext">
		<label for="city" class="required">Город</label>
		<input type="text" name="city" id="city" required>
	</div>
	<div class="input_longtext">
		<label for="additional_data">Дополнительные реквизиты (при необходимости)</label>
		<textarea name="additional_data" id="additional_data" rows="4"></textarea>
	</div>
	<? include_once('files.php') ?>
</fieldset>
