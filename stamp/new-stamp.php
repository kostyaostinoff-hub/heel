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
					<h1 class="title">Изготовление Штампов</h1>
					<p>Если Вы хотите изготовить ДУБЛИКАТ (копию) штампа по оттиску (скану, фото) – перейдите по <a href="/stamp/shtamps-po-ottisku.php">этой ссылке</a></p>
				</div>
				<form action="/form-handler.php" enctype="multipart/form-data" method="post">
					<?
					$info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
					include('../php-templates/form/info.php');

					?>
					<fieldset>
						<legend>Оформление заказа</legend>
						<div class="input_longtext">
							<label for="stamp_size" class="required">Размер штампа</label>
							<select required name="stamp_size" id="stamp_size">
								<option value="10x10" data-price="350" data-osn="Colop Printer Q12" data-osn_a="Shiny S510">10x10</option>
								<option value="15x15" data-price="350" data-osn="Colop Printer Q20" data-osn_a="Shiny S520">15x15</option>
								<option value="19x19" data-price="350" data-osn="Colop Printer Q20" data-osn_a="Shiny S520">19x19</option>
								<option value="20x20" data-price="350" data-osn="Colop Printer Q24" data-osn_a="Shiny S524">20x20</option>
								<option value="24x24" data-price="350" data-osn="Colop Printer Q24" data-osn_a="Shiny S524">24x24</option>
								<option value="26x9" data-price="350" data-osn="Colop Printer C10" data-osn_a="Shiny S841">26x9</option>
								<option value="29x15" data-price="450" data-osn="Colop Printer 52" data-osn_a="Shiny S835">29x15</option>
								<option value="29x19" data-price="450" data-osn="Colop Printer 52" data-osn_a="Shiny S835">29x19</option>
								<option value="29x29" data-price="450" data-osn="Colop Printer Q30" data-osn_a="Shiny S530">29x29</option>
								<option value="35x35" data-price="550" data-osn="Colop Printer Q43" data-osn_a="Shiny S542">35x35</option>
								<option value="36x12" data-price="350" data-osn="Colop Printer C20" data-osn_a="Shiny S842">36x12</option>
								<option value="40x15" data-price="450" data-osn="Colop S 200" data-osn_a="Shiny S826">40x15</option>
								<option value="40x20" data-price="450" data-osn="Colop S 200" data-osn_a="Shiny S826">40x20</option>
								<option value="40x23" data-price="450" data-osn="Colop S 200" data-osn_a="Shiny S826">40x23</option>
								<option value="40x40" data-price="550" data-osn="Colop Printer Q43" data-osn_a="Shiny S542">40x40</option>
								<option value="45x16" data-price="500" data-osn="Colop Printer C30" data-osn_a="Shiny S843">45x16</option>
								<option value="50x28" data-price="600" data-osn="Colop Printer C50" data-osn_a="Shiny S834">50x28</option>
								<option value="55x28" data-price="600" data-osn="Colop Printer C50" data-osn_a="Shiny S834">55x28</option>
								<option value="57x21" data-price="550" data-osn="Colop Printer C40" data-osn_a="Shiny S844">57x21</option>
								<option value="60x28" data-price="900" data-osn="Colop Printer C50" data-osn_a="Shiny S834">60x28</option>
								<option value="60x30" data-price="900" data-osn="Colop Printer 55" data-osn_a="Shiny S829">60x30</option>
								<option value="60x35" data-price="900" data-osn="Colop Printer 55" data-osn_a="Shiny S829">60x35</option>
								<option value="60x40" data-price="900" data-osn="Colop Printer 55" data-osn_a="Shiny S829">60x40</option>
								<option value="67x28" data-price="600" data-osn="Colop Printer C50" data-osn_a="Shiny S834">67x28</option>
								<option value="69x9" data-price="600" data-osn="Colop Printer 15" data-osn_a="Shiny S831">69x9</option>
								<option value="70x25" data-price="700" data-osn="Colop Printer C60" data-osn_a="Shiny S830">70x25</option>
								<option value="70x30" data-price="700" data-osn="Colop Printer C60" data-osn_a="Shiny S830">70x30</option>
								<option value="74x14" data-price="600" data-osn="Colop Printer 25" data-osn_a="Shiny S832">74x14</option>
								<option value="74x35" data-price="800" data-osn="Colop Printer C60" data-osn_a="Shiny S830">74x35</option>
								<option value="80x15" data-price="900" data-osn="Colop Printer 45" data-osn_a="Shiny S833">80x15</option>
								<option value="80x20" data-price="800" data-osn="Colop Printer 45" data-osn_a="Shiny S833">80x20</option>
								<option value="80x24" data-price="800" data-osn="Colop Printer 45" data-osn_a="Shiny S833">80x24</option>
							</select>
						</div>

						<div class="input_longtext">
							<label for="stamp_text">Текст штампа</label>
							<textarea name="stamp_text" id="stamp_text" rows="4" placeholder='Введите текст содержимого'></textarea>
						</div>

						<div class="input_longtext">
							<div></div>
							<div class="t_align_center">
								<label for="stamp_border">
									Добавить рамку
								</label>
								<input type="checkbox" name="stamp_border" id="stamp_border" checked="true">
							</div>
						</div>

						<table id="generateStamp">
							<tbody>
								<tr>
									<td id="width_stamp">40 мм</td>
									<td></td>
								</tr>
								<tr>
									<td class="stamp_img">
										<div style="position: relative;">
											<div class="shrift-button button-plus" style="position: absolute; width: 20px; border: 2px solid black; height: 20px; left: -28px; top: 0; color: black; font-size: 20px; display: flex; justify-content: center; align-items: center; cursor: pointer;  -ms-user-select: none; -moz-user-select: none; -khtml-user-select: none; -webkit-user-select: none;">+</div>
											<div class="shrift-button button-minus" style="position: absolute; width: 20px;  border: 2px solid black; height: 20px; left: -28px; bottom: 0; color: black; font-size: 25px;  display: flex; justify-content: center; align-items: center; cursor: pointer; -ms-user-select: none; -moz-user-select: none; -khtml-user-select: none; -webkit-user-select: none;">-</div>
											<p>
											<p></p>
											</p>
										</div>
									</td>
									<td id="height_stamp">15 мм</td>
								</tr>
							</tbody>
						</table>
						<br>
						<div id="generateStampBtnContainer">
							<p><span class="highlighted_text">350</span> руб. (цена за клише, в корзине сумма не учитывается!)</p>
						</div>
						<input type="hidden" name="hidden_img_src" id="hidden_img_src">
						<? include_once('../php-templates/form/time_to_make.php') ?>
						<? include_once('../php-templates/form/colors.php') ?>
						<? include_once('../php-templates/form/files.php') ?>
						<? include_once('../php-templates/form/outputItems.php') ?>
						<div class="hidden">
							<?
							$imp = [
								[
									"name" => "Макет клиента",
									"price" => '400 р.',
									"image" => "client_layout.png",
									"alt" => "Сгенерированный макет",
								]
							];
							outputItem('imprint', $imp, '/media/img/stamps/pechat/');
							?>
						</div>
						<fieldset>
							<legend>Выберите оснастку</legend>
							<div class="item_container osnastka_container">
								<?
								$auto = [
									'colop_printer_c10',
									'colop_printer_c20',
									'colop_c30',
									'colop_printer_c40',
									'colop_printer_c50',
									'colop_printer_c60',
									'Colop_Q_12',
									'Colop_Q_20',
									'Colop_Q_24',
									'Colop_Q_30',
									'Colop_Q_43',
									'Colop_S_200',
									'Colop_Printer_52',
									'Colop_Printer_55',
									'Colop_Printer_15',
									'Colop_Printer_25',
									'Colop_Printer_45',
									'shiny-S-520',
									'shiny-S-524',
									'shiny-S-530',
									'shiny-S-542',
									'shiny-S-826',
									'shiny-S-829',
									'shiny-S-830',
									'shiny-S-831',
									'shiny-S-832',
									'shiny-S-833',
									'shiny-S-834',
									'shiny-S-835',
									'shiny-S-841',
									'shiny-S-842',
									'shiny-S-843',
									'shiny-S-844',
									'shiny-S510',
									'b_and_a_standart'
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
	<script src="/media/jquery.js"></script>
	<script src="/media/stamp.js"></script>
</body>

</html>