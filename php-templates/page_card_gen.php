<?php
/*
Elem template:
$page_card_list[] = [
			'header' => '123',
			'img' => '',
			'alt' => '',
			'prices' => [
				0=>1,
				1=>1,
				2=>1,
			],
			'before_stock_prices'  => [
				0=>1,
				1=>1,
				2=>1,
			],
			'link' => ''
		];
]
*/
foreach ($page_card_list as $elem) {
	?>
	<a href="<?=$elem['link']?>" class="no_decor">
		<section class="page_card shadow_box <? if ($elem['before_stock_price']) echo 'stock' ?>">
			<h3><?= $elem['header'] ?></h3>
			<div>
				<div class="page_card_img_wrapper">
					<img src="/media/img/card_pages/<?= $path_to_img . $elem['img'] ?>" alt="<?= $elem['alt'] ?>">
				</div>
				<div>
					<table class="main_table t_align_center">
						<tbody>
						<tr>
							<th class="width33">1-2 дня</th>
							<th class="width33">от 3 ч.</th>
							<th class="width33">от 20 мин.</th>
						</tr>
						<? if ($elem['before_stock_price']) {
							?>
							<tr class="maincolor_text">
								<td><s><?= $elem['before_stock_price'][0] ?></s></td>
								<td><s><?= $elem['before_stock_price'][1] ?></s></td>
								<td><s><?= $elem['before_stock_price'][2] ?></s></td>
							</tr>
							<tr class="highlighted_text">
								<td><?= $elem['price'][0] ?></td>
								<td><?= $elem['price'][1] ?></td>
								<td><?= $elem['price'][2] ?></td>
							</tr>
							<?
						} else { ?>
							<tr class="maincolor_text">
								<td><?= $elem['price'][0] ?></td>
								<td><?= $elem['price'][1] ?></td>
								<td><?= $elem['price'][2] ?></td>
							</tr>
						<? } ?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
	</a>
	<?
}
