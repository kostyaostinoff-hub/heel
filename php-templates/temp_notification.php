<?
if ($_COOKIE['temp_notification'] != true) {
	setcookie('temp_notification', true ,time() + 60 * 60 * 24 * 30);?>
	<div id="temp_notification">
		<div>
			<h2>Доставка и самовывоз работают!</h2>
			<button onclick="closeNotif()">Перейти на сайт</button>
		</div>
	</div>
	<script>
		document.body.style.overflowY = 'hidden';
		scrollTo(0,0);
		let btn = document.querySelector('#temp_notification button');
		function closeNotif() {
			let notif = document.getElementById('temp_notification');
			notif.parentNode.removeChild(notif);
			document.body.style.overflowY = 'inherit';
		}
	</script>
	<?
}
?>