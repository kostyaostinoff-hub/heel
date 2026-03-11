<?
if ($_COOKIE['data'] == '') {
	header('Location: https://' . $_SERVER['SERVER_NAME'] . '/');
}
?>
<!doctype html>
<html>
<?
$title = 'Спасибо за заказ!';
include_once('php-templates/head.php') ?>
<body>
<? include_once('php-templates/header.php') ?>
<main>
	<article class="wrapper">
		<? include_once('php-templates/advantages.php') ?>
		<section id="success">
			<h1>Спасибо за Ваш заказ!</h1>
			<table>
				<tbody>
				<?
				$temp = explode("\n", $_COOKIE['data']);
				foreach ($temp as $elem) {
					if (!preg_match('/(Страница:).*/', $elem) && !preg_match('/(Файл).*/', $elem)) {
						?>
						<tr>
							<td><?= $elem ?></td>
						</tr>
						<?
					}
				}
				if ($_COOKIE['files'] != '') {
					$temp = explode("\n", $_COOKIE['files']);
					foreach ($temp as $elem) {
						?>
						<tr>
							<td><?=$elem?></td>
						</tr>
						<?
					}
				}
				?>
				</tbody>
			</table>
		</section>
	</article>
</main>
<? include_once('php-templates/footer.php') ?>
</body>
</html>