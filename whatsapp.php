<?
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Cache-Control: post-check=0, pre-check=0', FALSE);
header('Pragma: no-cache');

//Ваша ссылка, на которую осуществляется редирект
$target_link = 'https://wa.me/79067354745';

if(!isset($_SERVER['HTTP_REFERER']))
{
	//Если нам никто реферер не передал, то достаточно
	//просто совершить 301 редирект - браузер при этом реферера навешивать
	//не будет

	//Неплохо бы еще проверить, если у нас редирект с HTTPS на HTTP, то также
	//осуществляем 301 редирект через header(), так как браузер
	//в таком случае не передаст реферер, но эту простую задачку
	//я оставлю вам.
	header('Location: ' . $target_link, true, 302);

	exit();
}
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

//А иначе всё не так просто
$target_link = htmlspecialchars($target_link);

//Будем делать редирект через тег <meta>.
//Это срабатывает в Firefox и IE, однако, в других браузерах не работает.

//В то же время, браузеры на движке WebKit
//(Safari, Chrome, новая Opera) поддерживают
//атрибут rel="noreferrer" у тегов <a>
$is_webkit = isset($_SERVER['HTTP_USER_AGENT'])
	&& strpos(strtolower($_SERVER['HTTP_USER_AGENT']), 'webkit') !== false;
if($is_webkit)
{
	//Ставим таймаут редиректа через тег <meta> в 3 секунды
	//(на тот случай, если в браузере выключен JavaScript).
	//Это, конечно, не удалит реферера, зато заменит его
	//на URL этого скрипта и переадресует пользователя
	//на целевую страницу.
	$meta_timeout = 0;
	//Пробуем осуществить редирект с помощью JavaScript.
	//(Это очищает Referer).
	$onload = 'onload="redirect();"';
}
else
{
	//Firefox и IE и так не шлют реферер при редиректе через
	//тег <meta>, поэтому нам не нужны извращения через JavaScript.
	$meta_timeout = 0;
	$onload = '';
}

echo <<<HERE
<!doctype html>
<html>
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta http-equiv="cache-control" content="max-age=0" />
		<meta http-equiv="cache-control" content="no-cache" />
		<meta http-equiv="expires" content="0" />
		<meta http-equiv="expires" content="Tue, 01 Jan 1980 1:00:00 GMT" />
		<meta http-equiv="pragma" content="no-cache" />
		<meta http-equiv="refresh" content="$meta_timeout;url=$target_link">
		<link href="/media/main.css?date=12345678990568765214562" rel="stylesheet"/>
		<title>Печать за час</title>
		<script type="text/javascript">
		<!--
		var redirect = function()
		{
			document.getElementById("link").click();
		}
		-->
		</script>
	</head>
	<body $onload>
		<a href="$target_link" rel="noreferrer" id="link"></a>
		<main>
	<article class="wrapper">
		
<section id="advantages">
	<a class="form_open no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/1.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Только из резины</p>
			<p>Высокое качество</p>
		</div>
	</a>
	<a href="/dostavka-pechatej" class="no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/2.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Быстрая доставка</p>
			<p>Доставка от 200 р.</p>
		</div>
	</a>
	<a href="/kontakti" class="no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/3.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Без выходных</p>
			<p>Прием заявок 24/7</p>
		</div>
	</a>
	<a class="form_open no_decor shadow_box">
		<div>
			<img src="/media/img/advantages/4.png" alt="">
		</div>
		<div>
			<p class="highlighted_text">Гарантия 5 лет</p>
			<p>Срок службы 10 лет</p>
		</div>
	</a>
	<div>
		<p><a href="tel:+79067354745">+7(906)735-47-45</a></p>
		<button class="ask_to_call">Быстрый заказ</button>
	</div>
</section>
		<section>
			<h1>Контактная информация</h1>
			<table class="main_table contacts_table">
				<tbody>
				<tr>
					<th class="width50"><span class="highlighted_text">м.</span> Серпуховская</th>
					<th class="width50"><span class="highlighted_text">м.</span> Беляево</th>
				</tr>
				<tr>
					<td>1-й Щипковский пер., д. 1</td>
					<td>ул. Профсоюзная, д. 83к3</td>
				</tr>
				<tr>
					<td><a href="tel:+79067354745">+7(906)735-47-45</a></td>
					<td><a href="tel:+74991131563">+7(499)113-15-63</a>, <a href="tel:+79067354745">+7(906)735-47-45</a>
					</td>
				</tr>
				<tr>
					<td>Пн-Пт 09:00-19:00</td>
					<td>Пн-Пт 09:00-19:00</td>
				</tr>
				<tr>
					<td><a href="mailto:zakaz@pechat-za-chas.ru">zakaz@pechat-za-chas.ru</a></td>
					<td><a href="mailto:zakaz@pechat-za-chas.ru">zakaz@pechat-za-chas.ru</a></td>
				</tr>
				</tbody>
				<tbody>
				<tr>
					<th colspan="2">Проложить маршрут</th>
				</tr>
				<tr>
					<td class="width50">
						<div class="social_media contacts_nav">
							<ul>
								<li><a onclick="if (!window.__cfRLUnblockHandlers) return false; ym(52251304, 'reachGoal', 'navigator'); return true;" href="yandexmaps://yandex.ru/maps/213/moscow/?ll=37.628882%2C55.721833&amp;mode=search&amp;sll=37.628882%2C55.721833&amp;sspn=0.015407%2C0.004651&amp;text=1-й%20Щипковский%20пер.%2C%20д.%201&amp;z=17" class="ya_map_icon"></a></li>
								<li><a onclick="if (!window.__cfRLUnblockHandlers) return false; ym(52251304, 'reachGoal', 'navigator'); return true;" href="yandexnavi://build_route_on_map?lat_to=55.721833&amp;lon_to=37.628882" class="ya_nav_icon"></a></li>
								<li><a onclick="if (!window.__cfRLUnblockHandlers) return false; ym(52251304, 'reachGoal', 'navigator'); return true;" href="https://goo.gl/maps/RRVW5pKmmTbZkW7M8" class="g_map_icon"></a></li>
							</ul>
						</div>
					</td>
					<td class="width50">
						<div class="social_media contacts_nav">
							<ul>
								<li><a onclick="if (!window.__cfRLUnblockHandlers) return false; ym(52251304, 'reachGoal', 'navigator'); return true;" href="yandexmaps://yandex.ru/maps/213/moscow/?ll=37.529160%2C55.645075&amp;mode=search&amp;sll=37.628882%2C55.721833&amp;sspn=0.015407%2C0.004651&amp;text=улица%20Профсоюзная%2C%20д.%2083к3&amp;z=17" class="ya_map_icon"></a></li>
								<li><a onclick="if (!window.__cfRLUnblockHandlers) return false; ym(52251304, 'reachGoal', 'navigator'); return true;" href="yandexnavi://build_route_on_map?lat_to=55.645075&amp;lon_to=37.529160" class="ya_nav_icon"></a></li>
								<li><a onclick="if (!window.__cfRLUnblockHandlers) return false; ym(52251304, 'reachGoal', 'navigator'); return true;" href="https://goo.gl/maps/T1ZtPjKJH7YjsYC38" class="g_map_icon"></a></li>
							</ul>
						</div>
					</td>
				</tr>
				</tbody>
			</table>
			<div class="width100" onclick="if (!window.__cfRLUnblockHandlers) return false; ym(52251304, 'reachGoal', 'navigator'); return true;">
				<ymaps id="ymaps1582015807529619710" style="display: block; width: 100%; height: 350px;"><ymaps class="ymaps-2-1-75-map" style="width: 1058px; height: 350px;"><ymaps class="ymaps-2-1-75-map ymaps-2-1-75-i-ua_js_yes ymaps-2-1-75-map-bg ymaps-2-1-75-islets_map-lang-ru" style="width: 1058px; height: 350px;"><ymaps class="ymaps-2-1-75-inner-panes"><ymaps class="ymaps-2-1-75-events-pane ymaps-2-1-75-user-selection-none" unselectable="on" style="height: 100%; width: 100%; top: 0px; left: 0px; position: absolute; z-index: 2500; cursor: url(&quot;https://api-maps.yandex.ru/2.1.75/build/release/images/cursor/grab.cur&quot;) 16 16, url(&quot;https://api-maps.yandex.ru/2.1.75/build/release/images/cursor/grab.cur&quot;), move;"></ymaps><ymaps class="ymaps-2-1-75-ground-pane" style="top: 0px; left: 0px; position: absolute; transform: translate3d(0px, 0px, 0px) scale(1, 1); z-index: 501;"><ymaps style="z-index: 150; position: absolute;"><canvas style="position: absolute; width: 1314px; height: 606px; left: -128px; top: -128px;" height="606" width="1314"></canvas></ymaps></ymaps><ymaps class="ymaps-2-1-75-copyrights-pane" style="height: 0px; bottom: 0px; right: 0px; top: auto; left: 0px; position: absolute; z-index: 5002; margin-bottom: 0px;"><ymaps><ymaps class="ymaps-2-1-75-copyright ymaps-2-1-75-copyright_logo_no" style=""><ymaps class="ymaps-2-1-75-copyright__fog">…</ymaps><ymaps class="ymaps-2-1-75-copyright__wrap"><ymaps class="ymaps-2-1-75-copyright__layout"><ymaps class="ymaps-2-1-75-copyright__content-cell"><ymaps class="ymaps-2-1-75-copyright__content"><ymaps class="ymaps-2-1-75-copyright__text">© Яндекс</ymaps><ymaps class="ymaps-2-1-75-copyright__agreement">&nbsp;<a class="ymaps-2-1-75-copyright__link" target="_blank" href="https://yandex.ru/legal/maps_termsofuse/?lang=ru">Условия использования</a></ymaps></ymaps></ymaps><ymaps class="ymaps-2-1-75-copyright__logo-cell"><a class="ymaps-2-1-75-copyright__logo" href="" target="_blank"></a></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps class="ymaps-2-1-75-map-copyrights-promo"><iframe src="https://api-maps.yandex.ru/services/inception/?lang=ru_RU&amp;iframe_id=6816&amp;url=%2Fmap&amp;api_version=2.1.75&amp;counter_prefix=constructor&amp;mode=release&amp;referer_host=xn--90a1af.xn-----6kcbbzq4dzae7cg4d.xn--p1ai&amp;data=%7B%22mapState%22%3A%7B%22origin%22%3A%22jsapi_2_1_75%22%2C%22source%22%3A%22api-maps%22%2C%22from%22%3A%22api-maps%22%2C%22host%22%3A%22xn--90a1af.xn-----6kcbbzq4dzae7cg4d.xn--p1ai%22%7D%2C%22options%22%3A%7B%22padding%22%3A%220%200%208px%208px%22%7D%2C%22availWidth%22%3A839%7D" width="0" height="0" scrolling="no" frameborder="0" style="overflow: hidden; width: 185px !important; max-width: 185px !important; min-width: 185px !important; height: 34px !important; max-height: 34px !important; min-height: 34px !important;"></iframe></ymaps></ymaps><ymaps class="ymaps-2-1-75-controls-pane" style="width: 100%; top: 0px; left: 0px; position: absolute; z-index: 4503;"><ymaps class="ymaps-2-1-75-controls__toolbar" style="margin-top: 10px;"><ymaps class="ymaps-2-1-75-controls__toolbar_left"><ymaps style="margin-right: 0px; margin-left: 10px; position: inherit;" class="ymaps-2-1-75-controls__control_toolbar ymaps-2-1-75-user-selection-none" unselectable="on"><ymaps><ymaps class="ymaps-2-1-75-float-button ymaps-2-1-75-_hidden-text" style="max-width: 90px" title="Определить ваше местоположение"><ymaps class="ymaps-2-1-75-float-button-icon ymaps-2-1-75-float-button-icon_icon_geolocation"></ymaps><ymaps class="ymaps-2-1-75-float-button-text"></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps class="ymaps-2-1-75-controls__toolbar_right"><ymaps style="margin-right: 10px; margin-left: 0px; position: inherit;" class="ymaps-2-1-75-controls__control_toolbar"><ymaps><ymaps class="ymaps-2-1-75-traffic"><ymaps id="id_158201580909793006866" unselectable="on" class="ymaps-2-1-75-user-selection-none"><ymaps><ymaps class="ymaps-2-1-75-float-button ymaps-2-1-75-float-button_traffic_left" style=""><ymaps class="ymaps-2-1-75-traffic__icon ymaps-2-1-75-traffic__icon_icon_off ymaps-2-1-75-float-button-icon"></ymaps><ymaps class="ymaps-2-1-75-float-button-text"><ymaps>Пробки</ymaps></ymaps></ymaps></ymaps><ymaps></ymaps></ymaps><ymaps id="id_158201580909793006867"><ymaps><ymaps class="ymaps-2-1-75-traffic__panel ymaps-2-1-75-popup ymaps-2-1-75-popup_direction_down ymaps-2-1-75-popup_to_bottom ymaps-2-1-75-popup_theme_ffffff ymaps-2-1-75-user-selection-none" unselectable="on" style="width: 270px;"><ymaps class="ymaps-2-1-75-traffic__tail ymaps-2-1-75-popup__tail"></ymaps><ymaps class="ymaps-2-1-75-traffic__panel-content"><ymaps id="id_158201580909793006868"><ymaps><ymaps class="ymaps-2-1-75-traffic__switcher"><ymaps class="ymaps-2-1-75-traffic__switcher-item ymaps-2-1-75-traffic__switcher-item_data_actual ymaps-2-1-75-traffic__switcher-item_selected_yes">Сейчас</ymaps><ymaps class="ymaps-2-1-75-traffic__switcher-item ymaps-2-1-75-traffic__switcher-item_data_archive">Статистика</ymaps></ymaps></ymaps></ymaps><ymaps></ymaps><ymaps></ymaps><ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps style="margin-right: 10px; margin-left: 0px; position: inherit;" class="ymaps-2-1-75-controls__control_toolbar"><ymaps><ymaps class="ymaps-2-1-75-listbox ymaps-2-1-75-listbox_opened_no ymaps-2-1-75-listbox_align_right" style="width: 87px;"><ymaps class="ymaps-2-1-75-listbox__button ymaps-2-1-75-_visible-arrow ymaps-2-1-75-user-selection-none" unselectable="on" title=""><ymaps class="ymaps-2-1-75-listbox__button-icon ymaps-2-1-75-_icon_layers"></ymaps><ymaps class="ymaps-2-1-75-listbox__button-text">Слои</ymaps><ymaps class="ymaps-2-1-75-listbox__button-arrow"></ymaps></ymaps><ymaps class="ymaps-2-1-75-listbox__panel ymaps-2-1-75-i-custom-scroll" style="transform: translate3d(0px, 0px, 0px) scale(1, 1);"><ymaps class="ymaps-2-1-75-listbox__list" style="max-height: 999999px;"><ymaps><ymaps><ymaps id="id_158201580909793006856"><ymaps unselectable="on" class="ymaps-2-1-75-user-selection-none"><ymaps class="ymaps-2-1-75-listbox__list-item ymaps-2-1-75-listbox__list-item_selected_yes"><ymaps class="ymaps-2-1-75-listbox__list-item-text">Схема</ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps><ymaps><ymaps id="id_158201580909793006857"><ymaps unselectable="on" class="ymaps-2-1-75-user-selection-none"><ymaps class="ymaps-2-1-75-listbox__list-item ymaps-2-1-75-listbox__list-item_selected_no"><ymaps class="ymaps-2-1-75-listbox__list-item-text">Спутник</ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps><ymaps><ymaps id="id_158201580909793006858"><ymaps unselectable="on" class="ymaps-2-1-75-user-selection-none"><ymaps class="ymaps-2-1-75-listbox__list-item ymaps-2-1-75-listbox__list-item_selected_no"><ymaps class="ymaps-2-1-75-listbox__list-item-text">Гибрид</ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps style="margin-right: 10px; margin-left: 0px; position: inherit;" class="ymaps-2-1-75-controls__control_toolbar ymaps-2-1-75-user-selection-none" unselectable="on"><ymaps><ymaps class="ymaps-2-1-75-float-button ymaps-2-1-75-_hidden-text" style="max-width: 28px" title=""><ymaps class="ymaps-2-1-75-float-button-icon ymaps-2-1-75-float-button-icon_icon_expand"></ymaps><ymaps class="ymaps-2-1-75-float-button-text"></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps class="ymaps-2-1-75-controls__bottom" style="top: 350px;"><ymaps style="margin-right: 0px; margin-left: 0px; position: inherit; bottom: 30px; top: auto; right: 10px; left: auto;" class="ymaps-2-1-75-controls__control"><ymaps><ymaps style="display: block;"><ymaps style="display: inline-block; height: 100%; vertical-align: top;"><ymaps id="id_158201580909793006859"><ymaps><ymaps class="ymaps-2-1-75-scaleline" style="width: 70px;"><ymaps class="ymaps-2-1-75-scaleline__left"><ymaps class="ymaps-2-1-75-scaleline__left-border"></ymaps><ymaps class="ymaps-2-1-75-scaleline__left-line"></ymaps></ymaps><ymaps class="ymaps-2-1-75-scaleline__center"><ymaps class="ymaps-2-1-75-scaleline__label">3&nbsp;км</ymaps></ymaps><ymaps class="ymaps-2-1-75-scaleline__right"><ymaps class="ymaps-2-1-75-scaleline__right-border"></ymaps><ymaps class="ymaps-2-1-75-scaleline__right-line"></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps style="display: inline-block; width: 10px; height: 0"></ymaps><ymaps style="display: inline-block;"><ymaps id="id_158201580909793006860" unselectable="on" class="ymaps-2-1-75-user-selection-none"><ymaps><ymaps class="ymaps-2-1-75-float-button ymaps-2-1-75-_hidden-text" style="max-width: 28px" title="Измерение расстояний на карте"><ymaps class="ymaps-2-1-75-float-button-icon ymaps-2-1-75-float-button-icon_icon_ruler"></ymaps><ymaps class="ymaps-2-1-75-float-button-text"></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps style="margin-right: 0px; margin-left: 0px; position: inherit; bottom: auto; top: 108px; right: auto; left: 10px;" class="ymaps-2-1-75-controls__control"><ymaps><ymaps class="ymaps-2-1-75-zoom" style="height: 5px"><ymaps class="ymaps-2-1-75-zoom__plus ymaps-2-1-75-zoom__button ymaps-2-1-75-float-button ymaps-2-1-75-user-selection-none" unselectable="on"><ymaps class="ymaps-2-1-75-zoom__icon ymaps-2-1-75-float-button-icon"></ymaps></ymaps><ymaps class="ymaps-2-1-75-zoom__minus ymaps-2-1-75-zoom__button ymaps-2-1-75-float-button ymaps-2-1-75-user-selection-none" unselectable="on"><ymaps class="ymaps-2-1-75-zoom__icon ymaps-2-1-75-float-button-icon"></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps class="ymaps-2-1-75-places-pane" style="top: 0px; left: 0px; position: absolute; transform: translate3d(0px, 0px, 0px) scale(1, 1); z-index: 2004;"><ymaps class="ymaps-2-1-75-placemark-overlay ymaps-2-1-75-user-selection-none" unselectable="on" style="z-index: 800000000; height: 0px; width: 0px; position: absolute; left: 383px; top: 334px;"><ymaps><ymaps class="ymaps-2-1-75-islets_circle-dot-icon-with-caption"><ymaps class="ymaps-2-1-75-islets_circle-dot-icon-with-caption__caption-block"><ymaps class="ymaps-2-1-75-islets_icon-caption" style="max-width: 188px;">М. Беляево</ymaps></ymaps><ymaps id="id_158201580909793006871"><ymaps class="ymaps-2-1-75-svg-icon ymaps_https___api_maps_yandex_ru_2_1_75_237675692487islands_circleDotIcon___1E98FF__1E98FF_27x27_1582015810351" style="position: absolute; width: 27px; height: 27px; left: -14px; top: -14px;"></ymaps></ymaps></ymaps></ymaps></ymaps><ymaps class="ymaps-2-1-75-placemark-overlay ymaps-2-1-75-user-selection-none" unselectable="on" style="z-index: 800000001; height: 0px; width: 0px; position: absolute; left: 528px; top: 137px;"><ymaps><ymaps class="ymaps-2-1-75-islets_circle-dot-icon-with-caption"><ymaps class="ymaps-2-1-75-islets_circle-dot-icon-with-caption__caption-block"><ymaps class="ymaps-2-1-75-islets_icon-caption" style="max-width: 188px;">М. Серпуховская</ymaps></ymaps><ymaps id="id_158201580909793006878"><ymaps class="ymaps-2-1-75-svg-icon ymaps_https___api_maps_yandex_ru_2_1_75_237675692487islands_circleDotIcon___1E98FF__1E98FF_27x27_1582015810351" style="position: absolute; width: 27px; height: 27px; left: -14px; top: -14px;"></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps></ymaps>
			</div>
		</section>
	</article>
</main>
	</body>
</html>
HERE;
?>