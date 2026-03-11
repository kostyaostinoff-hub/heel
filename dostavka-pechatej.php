<!doctype html>
<html>
<? include_once('php-templates/head.php') ?>
<body>
<? include_once('php-templates/header.php') ?>
<main>
	<article class="wrapper">
		<section>
			<h1>Условия доставки и адреса самовывоза</h1>
			<table class="main_table delivery_table">
				<tbody>
				<tr>
					<th colspan="3">Самовывоз</th>
				</tr>
				<tr>
					<td class="width50">М. Серпуховская, 1-й Щипковский переулок, д. 1 	</td>
					<td class="width25" rowspan="3">Бесплатно</td>
					<td class="width25" rowspan="3">C 09:00 до 19:00</td>
				</tr>

				<tr>
					<td>М. Ленинский проспект, ул. Орджоникидзе, 12с4</td>
				</tr>
<tr>
<td>М. Алексеевская, Большая Марьинская улица, 9с1</td>
</tr>
				</tbody>
			</table>

			<table class="main_table delivery_table">
				<tbody>
				<tr>
					<th colspan="3">Доставка по Москве в пределах МКАД</th>
				</tr>
                <?
                /*
                <tr>
					<td class="width20"><a href="/dostavka-do-metro/" class="metro_link">Доставка до метро</a> (1-2 дня)</td>
					<td class="width20">200 р.</td>
					<td class="width60">Доставка по будням с 09.00 до 20.00. Курьер предварительно созванивается с Вами.</td>
				</tr>
                 */
                ?>
				<tr>
					<td><a href="/dostavka-do-adresa/" class="metro_link">Доставка до адреса</a> (1-2 дня)</td>
					<td>400 р.</td>
					<td>Доставка по будням с 09.00 до 20.00. Курьер предварительно созванивается с Вами.</td>
				</tr>
				<tr>
					<td>Экспресс доставка (от 1 ч.)</td>
					<td><s>600 р.</s> <span class="highlighted_text"> 500 р. </span></td>
					<td>Доставка от 1 до 5 часов в зависимости от загруженности курьера и удаленности заказчика.</td>
				</tr>
				<tr>
					<td>Доставка выходного дня</td>
					<td>600 р.</td>
					<td>Доставка в выходные и праздничные дни. Курьер предварительно созванивается с Вами.</td>
				</tr>
				<tr>
					<td>Доставка ко времени</td>
					<td><s>800 р.</s> <span class="highlighted_text"> 600 р. </span></td>
					<td>Время для доставки согласовывается с менеджером при подтверждении заказа.</td>
				</tr>
				</tbody>
			</table>

			<table class="main_table delivery_table">
				<tbody>
				<tr>
					<th colspan="3">Доставка за МКАД и по России</th>
				</tr>
				<tr>
					<td class="width20">Доставка за МКАД</td>
					<td class="width20">От 600 р.</td>
					<td class="width60" rowspan="2">Цена зависит от срочности заказа и удаленности заказчика, рассчитывается индивидуально.</td>
				</tr>
				<tr>
					<td class="width20"><a href="/dostavka-po-rf/" class="metro_link">Доставка Почтовыми службами</a></td>
					<td class="width20">Индивидуально.</td>
				</tr>

				</tbody>
			</table>


		</section>
	</article>
</main>
<? include_once('php-templates/footer.php') ?>
</body>
</html>
