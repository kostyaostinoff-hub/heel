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
				<h1 class="title">Изготовление штампов ОТК - отдела технического контроля</h1>
				<p><b>Штамп ОТК</b> - печать особого назначения, которая используется отделом технического контроля на предприятиях для подтверждения качества выпускаемой продукции.
</p>
				<p><b>Печать, штамп ОТК</b> обычно содержит реквизиты предприятия и сокращение «ОТК» (отдел технического контроля). В компании «Печать за час» Вы можете заказать срочное изготовление печати ОТК по нашему макету или по оттиску с доставкой.
				</p>
				<p>Если Вы не нашли нужный вам штамп или хотите изготовить штамп по оттиску, перейдите по <a
						href="/stamp/shtamps-po-ottisku">этой ссылке</a></p>
			</div>
			<form action="/form-handler.php" enctype="multipart/form-data" method="post">
				<?
				$info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
				include('../php-templates/form/info.php')
				?>
				<fieldset>

					<legend>Форма заказа на изготовление штампов ОТК</legend>
                    <fieldset>
                        <legend>Выберите время изготовления:</legend>
                        <table class="main_table t_align_center table_no_border">
                            <tbody>
                            <tr>
								<?include_once('../php-templates/form/time_to_make_table.php')?>
                            </tr>
                            <tr class="maincolor_text bold">
                                <td>от 300 р.</td>
                                <td>от 450 р.</td>
                                <td>от 600 р.</td>
                            </tr>
                            <tr>
                                <td colspan="3"><b>Цена указана за клише без оснастки</b></td>
                            </tr>
                            </tbody>
                        </table>
                    </fieldset>
					<fieldset>
						<legend>Выберите макет</legend>
						<input type="hidden" value="true" name="diff_osn">
						<div class="tabs_cont">
							<div class="imp_tabs tab_active">
								Макеты ОТК Круглые
							</div>
							<div class="imp_tabs">
								Макеты ОТК Треугольные
							</div>
							<div class="imp_tabs">
								Макеты ОТК Прямоугольные
							</div>
							<div class="imp_tabs">
								Макеты ОТК Квадратные
							</div>
							<div class="imp_tabs">
								Макеты ОТК Фигурные
							</div>

						</div>
						<? include_once('../php-templates/form/outputItems.php');
						//"data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
						$imprints = [
							[
								"name" => "Штамп ОТК круглый диаметр 20мм - 1",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп_ОТК_Круглый-1.jpg"
							],
							[
								"name" => "Штамп ОТК круглый диаметр 20мм - 2",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп_ОТК_Круглый-2.jpg"
							],
														[
								"name" => "Штамп ОТК круглый диаметр 20мм - 3",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп_ОТК_Круглый-3.jpg"
							],
														[
								"name" => "Штамп ОТК круглый диаметр 20мм - 4",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп_ОТК_Круглый-4.jpg"
							],
														[
								"name" => "Штамп ОТК круглый диаметр 20мм - 5",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп_ОТК_Круглый-5.jpg"
							],
														[
								"name" => "Штамп ОТК круглый диаметр 20мм - 6",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп_ОТК_Круглый-6.jpg"
							],
							[
								"name" => "Штамп ОТК круглый диаметр 20мм - 7",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп_ОТК_Круглый-7.jpg"
							]
						];
						$imprints_1 = [
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 1",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-1.jpg",
							],
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 2",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-2.jpg",
							],
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 3",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-3.jpg",
							]
							,
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 4",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-4.jpg",
							]
							,
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 5",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-5.jpg",
							]
							,
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 6",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-6.jpg",
							]
							,
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 7",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-7.jpg",
							]
							,
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 8",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-8.jpg",
							]
							,
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 9",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-9.jpg",
							]
							,
							[
								"name" => "Штамп ОТК Треугольный 30х26 мм - 10",
								"price" => "450 р.", "data-price" => 'data-price0="450" data-price1="650" data-price2="850"',
								"image" => "Штамп-ОТК-Треугольный-10.jpg",
							]
						];
						$imprints_2 = [
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 1",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-1.jpg",
							],
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 2",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-2.jpg"
							],
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 3",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-3.jpg"
							],
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 4",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-4.jpg"
							],
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 5",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-5.jpg"
							],
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 6",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-6.jpg"
							],
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 7",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-7.jpg"
							],
							[
								"name" => "Штамп ОТК Прямоугольный 26х9мм - 8",
								"price" => "250 р.", "data-price" => 'data-price0="250" data-price1="350" data-price2="450"',
								"image" => "Штамп-ОТК-Прямоугольный-8.jpg"
							]
						];
						$imprints_3 = [
							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 1",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-1.jpg",
							],							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 2",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-2.jpg",
							],							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 3",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-3.jpg",
							],							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 4",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-4.jpg",
							],							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 5",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-5.jpg",
							],							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 6",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-6.jpg",
							],							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 7",
								"price" => "300 р.", "data-price" => 'data-price0="300" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-7.jpg",
							],
							[
								"name" => "Штамп ОТК Квадратный 20х20мм - 8",
								"price" => "300 р.", "data-price" => 'data-price0="400" data-price1="450" data-price2="600"',
								"image" => "Штамп-ОТК-Квадратный-8.jpg"
							]
						];
						$imprints_4 = [
							[
								"name" => "Штамп ОТК Фигурный 23х20 - 1",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-1.jpg",
							],							[
								"name" => "Штамп ОТК Фигурный 23х20 - 2",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-2.jpg",
							],							[
								"name" => "Штамп ОТК Фигурный 23х20 - 3",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-3.jpg",
							],							[
								"name" => "Штамп ОТК Фигурный 23х20 - 4",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-4.jpg",
							],							[
								"name" => "Штамп ОТК Фигурный 23х20 - 5",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-5.jpg",
							],							[
								"name" => "Штамп ОТК Фигурный 23х20 - 6",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-6.jpg",
							],							[
								"name" => "Штамп ОТК Фигурный 23х20 - 7",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-7.jpg",
							],							[
								"name" => "Штамп ОТК Фигурный 23х20 - 8",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-8.jpg",
							],
							[
								"name" => "Штамп ОТК Фигурный 23х20 - 9",
								"price" => "350 р.", "data-price" => 'data-price0="350" data-price1="500" data-price2="650"',
								"image" => "Штамп-ОТК-Фигурный-9.jpg"
							]
						]
						?>
						<div class="item_container imprint_container">
							<? outputItem('imprint', $imprints, '/media/img/stamps/stamp/stamp-OTK/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_1, '/media/img/stamps/stamp/stamp-OTK/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_2, '/media/img/stamps/stamp/stamp-OTK/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_3, '/media/img/stamps/stamp/stamp-OTK/') ?>
						</div>
						<div class="item_container imprint_container" style="display:none;">
							<? outputItem('imprint', $imprints_4, '/media/img/stamps/stamp/stamp-OTK/') ?>
						</div>
					</fieldset>
					<fieldset>
						<legend>Выберите оснастку</legend>
						<div class="item_container osnastka_container">
							<?
							$auto = [
								'colop_printer_r24', 'Trodat_Micro_R30', 'Colop_Mouse_R30', 'Colop_Pocket_R30', 'standart20', 'Ideal_56_90','blue_paint'/*'mask',*/
							];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$auto = [
							'colop_q30', 'trodat_mouse_r40', 'Colop_Mouse_R40', 'shiny_elite_42', 'colop_pocket_r40', 'standart', 'Ideal_56_90','blue_paint'/*'mask',*/
							];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$auto = [
								'colop_printer_c10',
								'colop_pocket_s20',
								'Colop_Mouse_20',
								'b_and_a_standart', 'Ideal_56_90','blue_paint',
								/*'mask',*/
							];
							outputItem('osnastka', $auto);
							?>
							</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$auto = [
								'colop_q20',
								'Trodat_Micro_R30',
								'Colop_Mouse_R30',
								'colop_Pocket_q25',
								'Colop_Pocket_R30',
								'standart20', 'Ideal_56_90','blue_paint'/*'mask',*/
							];
							outputItem('osnastka', $auto);
							?>
						</div>
						<div class="item_container osnastka_container" style="display:none;">
							<?
							$auto = [
								'colop_q24',
								'Trodat_Micro_R30',
								'Colop_Mouse_R30',
								'Colop_Pocket_R30',
								'b_and_a_standart', 'Ideal_56_90','blue_paint',/*'mask',*/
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
