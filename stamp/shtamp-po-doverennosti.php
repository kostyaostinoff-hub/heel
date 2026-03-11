<!doctype html>
<html>
<? include_once('../php-templates/head.php') ?>
<body>
<? include_once('../php-templates/header.php') ?>
<main>
	<article class="wrapper">
		<? include_once('../php-templates/advantages.php') ?>
		<section>
			<div>
				<h1 class="title">Изготовление штампов "по доверенности"</h1>
				<p>Изготовление штампов "по доверенности" по имеющимся у нас макетам.</p>
				<p>Если Вы хотите изготовить штамп по оттиску, перейдите по <a
						href="/stamp/shtamps-po-ottisku">этой ссылке</a></p>

			</div>
			<form action="/form-handler.php" enctype="multipart/form-data" method="post">
				<?
				$info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
				include('../php-templates/form/info.php');
				$info_text = 'В конце страницы будет таблица для проверки заказа.';
				include('../php-templates/form/info.php');
				?>
				<fieldset>
					<legend>Форма заказа на изготовление штампов "по доверенности"</legend>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<?include_once('../php-templates/form/time_to_make_table.php')?>
							</tr>
							<tr class="maincolor_text bold">
								<td>400 р.</td>
								<td>600 р.</td>
								<td>800 р.</td>
							</tr>
							<tr>
								<td colspan="3">Цена указана за клише без оснастки</td>
							</tr>
							</tbody>
						</table>
					</fieldset>
					<fieldset>
						<legend>Выберите количество клише (по нашему или своему макету)</legend>
						<? include_once('../php-templates/form/outputItems.php');
						$imp = [//"data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
							/*[
								"name" => "Макет клиента",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "../client_layout_stamp.png?date=20200212"
							],*/
							[
								"name" => "Штамп по доверенности  №1",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_1.png"
							],
							[
								"name" => "Штамп по доверенности  №2",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_2.png"
							],
							[
								"name" => "Штамп На основании  доверенности  №3",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_3.png"
							],
							[
								"name" => "Штамп Доверенность №4",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_4.png"
							],
							[
								"name" => "Штамп по доверенности  №5",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_5.png"
							],
							[
								"name" => "Штамп по доверенности  №6",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_6.png"
							],
							[
								"name" => "Штамп На основании  доверенности  №7",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_7.png"
							],
							[
								"name" => "Штамп Доверенность №8",
								"price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
								"image" => "shtamp_po_doverennosti_8.png"
							]
						];
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imp, '/media/img/stamps/stamp/stamp_po_doverennosti/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="item_container osnastka_container">
							<?
							$auto = [
								'colop_c30',
                                'shiny-S-843',
								'standart_stamp',
								'stamp_without',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
					</fieldset>
					<? include_once('../php-templates/form/pay_and_delivery.php') ?>
				</fieldset>

			</form>
		</section>
	</article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>