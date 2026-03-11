<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
?>

<td class="width33">
	<input type="radio" class="hidden" id="ttm_tomorrow" name="ttm" value="1-2 дня" checked>
	<label for="ttm_tomorrow">
		<div class="selectable_block">1-2 дня</div>
	</label>
</td>
<td class="width33">
	<input type="radio" class="hidden" id="ttm_today" name="ttm" value="от 3 ч.">
	<label for="ttm_today">
		<div class="selectable_block">от 3 ч.</div>
	</label>
</td>
<td class="width33">
	<input type="radio" class="hidden" id="ttm_express" name="ttm" value="от 20 мин.">
	<label for="ttm_express">
		<div class="selectable_block">от 20 мин.</div>
	</label>
</td>