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
				<h1 class="title">Изготовление рельефных печатей</h1>
				<p>
					<b>Рельефные печати</b> - имиджевые печати выдавленные на бумаге. Рельефная печать служит в виде дополнительной степени защиты от подделки.  Рельефная печать предназначена для нанесение тиснёного выпуклого рисунка на бумажных материалах. <b>Рельефная печать</b> (сухая печать, выжимная печать) придает солидность ее владельцу и в целом организации, которая использует ее в своей работе.
				</p>

			</div>
			<form action="/form-handler.php" enctype="multipart/form-data" method="post">
				<?
				$info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
				include('../php-templates/form/info.php');
				$info_text = 'Цена указана на простые коммерческие печати  без логотипов и декоративных элементов. Цена на сложные печати обсуждается при согласовании заказа.';
				include('../php-templates/form/info.php');
				?>
				<fieldset>
					<legend>Форма заказа на изготовление рельефной печати</legend>
					<fieldset>
						<legend>Выберите время изготовления:</legend>
						<table class="main_table t_align_center table_no_border">
							<tbody>
							<tr>
								<?include_once('../php-templates/form/time_to_make_table.php')?>
							</tr>
							<tr class="maincolor_text">
								<td>2000 р.</td>
								<td>2500 р.</td>
								<td>3000 р.</td>
							</tr>
							<tr>
								<td colspan="3">Цена указана за клише без оснастки</td>
							</tr>
							</tbody>
						</table>
					</fieldset>
					<? include_once('../php-templates/form/files.php') ?>
					<? include_once('../php-templates/form/outputItems.php') ?>
					<fieldset>
						<legend>Выберите оснастку</legend>
                        <div class="tabs_cont">
                            <div class="osn_tabs tab_active">Автоматические оснастки</div>
                        </div>
						<div class="item_container osnastka_container">
							<?
							$auto = [
								'shiny_es',
								'shiny_em',
								'shiny_ed',
							];
							outputItem('osnastka', $auto);
							?>
						</div>
					</fieldset>
					<? include_once('../php-templates/form/pay_and_delivery.php') ?>
				</fieldset>
                <script>
                    assignTabsTheirBlocks('osn_tabs', 'osnastka_container', 'tab_active');
                </script>

			</form>
		</section>
	</article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>