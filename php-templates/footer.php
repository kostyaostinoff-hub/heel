<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://ya.ru');
}

?>
<div id="popup_form">
	<form action="/form-handler.php" enctype="multipart/form-data" method="post">
		<h3>Быстрый заказ</h3>
		<input type="text" name="bot_checker" style="display: none;">
		<input type="text" name="client_name" required placeholder="Ваше имя">
		<input type="tel" name="client_phone" required placeholder="Ваш телефон" onclick="ym(52251304, 'reachGoal', 'formtel');return true;">
		<input type="hidden" name="popup_form" value="true">
		<input type="hidden" name="previous_page" value="<?= $current_url ?>">
		<div>
			<input name="uploadfile_popup" id="uploadfile_popup" type="file" class="inputfile">
			<label for="uploadfile_popup">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17">
					<path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"></path>
				</svg>
				<span>Выберите файл</span>
			</label>
		</div>
		<textarea name="client_comment" id="client_comment" rows="4" placeholder="Краткое описание заказа"></textarea>
		<input type="submit" value="Отправить">
		<div id="close_popup"></div>
	</form>
</div>

<footer>
	<div class="wrapper">
		<div class="footer_main">
			<div>
				<p>© 2009-<?= date('Y') ?> ООО Печать за час (9705148637). Все права защищены.</p>
				<p>Изготовление печатей и штампов.</p>
				<p>Информация на сайте не является публичной офертой.</p>
				<script src="https://yastatic.net/es5-shims/0.0.2/es5-shims.min.js"></script>
				<script src="https://yastatic.net/share2/share.js" async="async"></script>
				<div class="ya-share2" data-services="" data-size="s">
				</div>
			</div>
			<div class="social_media">
				<ul>
					<li><a href="https://vk.com/p.zachas" class="vk_icon"></a></li>
				</ul>
				<div>
					<iframe src="https://yandex.ru/sprav/widget/rating-badge/88655503906" width="150" height="50" frameborder="0"></iframe>
				</div>
			</div>
		</div>
		<div class="policy">
			<p>Продолжая использовать наш сайт, вы даете согласие на обработку файлов Cookies и других данных, в соответствии с
				<a href="/policy">Политикой конфиденциальности</a>.
			</p>
		</div>
</footer>

<script id="afterLoad">
	function getCookie(name) {
		let matches = document.cookie.match(new RegExp(
			"(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
		));
		return matches ? decodeURIComponent(matches[1]) : undefined;
	}

	function setCookie(name, value, options = {}) {

		options = {
			path: '/'
		};

		if (options.expires instanceof Date) {
			options.expires = options.expires.toUTCString();
		}

		let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);

		for (let optionKey in options) {
			updatedCookie += "; " + optionKey;
			let optionValue = options[optionKey];
			if (optionValue !== true) {
				updatedCookie += "=" + optionValue;
			}
		}

		document.cookie = updatedCookie;
	}

	if (getCookie('scripts') != 'loaded') {
		document.addEventListener("DOMContentLoaded", loadScr);
		setCookie('scripts', 'loaded', {
			secure: true,
			'max-age': 60 * 60 * 24
		})
	}

	function loadScr() {
		setTimeout(function() {
			let script = document.getElementById('afterLoad');
			(function(m, e, t, r, i, k, a) {
				m[i] = m[i] || function() {
					(m[i].a = m[i].a || []).push(arguments)
				};
				m[i].l = 1 * new Date();
				k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
			})
			(window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

			ym(5225130466, "init", {
				clickmap: true,
				trackLinks: true,
				accurateTrackBounce: true,
				webvisor: true
			});

let script_1 = document.createElement('script');
      script_1.src = "//code-ya.jivosite.com/widget/BTlUfFkfbg";
      document.head.append(script_1);



			let divAfterLoad = document.getElementById('afterLoadDiv');
			divAfterLoad.innerHTML = '<noscript><div><img src="https://mc.yandex.ru/watch/52251304\" style="position:absolute; left:-9999px;"/></div></noscript>';
		}, 5000);
	}
</script>




<div id="afterLoadDiv"></div>