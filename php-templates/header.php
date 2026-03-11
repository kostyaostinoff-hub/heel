<?php
if (stripos($_SERVER['REQUEST_URI'], 'php-templates')) {
	header('Location: https://google.com');
}
?>



<?
//include_once('temp_notification.php');
?>

  


<header id="header" class="wrapper">
	<div id="headerbar">
		<a href="/" class="header_logo"></a>
		<div class="header_company">
			<p><a href="/" id="header_company_name"><span>Печать</span> за час</a></p>
			<p>Изготовление печатей и штампов в Москве.</p>
			<p class="accent_text">Срочное изготовление от 20 минут.</p>
			<div id="metro">
				<div>
					<div class="yellow_m"></div>
                    <div>Вднх</div>
				</div>
				<div>
					<div class="gray_m"></div>
					<div>Серпуховская</div>
				</div>
				<div>
					<div class="red_m"></div>
					<div>Добрынинская</div>
				</div>
				<div>
					<div class="green_m"></div>
					<div>Павелецкая</div>
				</div>
<div id="metro1">
					<div class="yellow_m"></div>
					<div>Алексеевская</div>
				</div><div id="metro2">
					


<div class="yellow_m"></div>
                    <div style="white-space: nowrap;">Ленинский&nbsp;пр-т</div>

				

</div>
			</div>
		</div>
		<div class="header_contacts">
			<p><b>Тел:</b> <a onclick="ym(52251304, 'reachGoal', 'phone_menu_1'); return true;"
			           href="tel:+79687454745">+7(968)745-47-45</a>, <a
					onclick="ym(52251304, 'reachGoal', 'phone_menu_2'); return true;"
					href="tel:+79067354745">+7(906)735-47-45</a>
<!--                <a href="tel:+79067454745">+7(906)745-47-45</a>-->
            </p>
			<p><b>Email:</b> <a onclick="ym(52251304, 'reachGoal', 'mail_menu'); return true;"
			             href="mailto:zakaz@pechat-za-chas.ru">zakaz@pechat-za-chas.ru</a></p>
			<?/* <p>Время работы: ПН-ПТ (с 09:00 до 19:00)</p> */ ?>
			<div class="social_media">
				<ul>
					<!-- <li><a onclick="ym(52251304, 'reachGoal', 'whatsapp_icon_menu'); return true;"
					       href="https://wa.me/79067354745" class="wa_icon"></a></li> -->
					<li><a onclick="ym(52251304, 'reachGoal', 'telegram_icon_menu'); return true;"
					       href="https://t.me/pzachas" class="tg_icon"></a></li>
					<li><a onclick="ym(52251304, 'reachGoal', 'whatsapp_icon_menu'); return true;"
					       href="https://api.whatsapp.com/send/?phone=79067354745&text&type=phone_number&app_absent=0" class="wa_icon"></a></li>
					<li><a href="mailto:zakaz@pechat-za-chas.ru" class="mail_icon"></a></li>
				</ul>
				<button class="ask_to_call">Быстрый заказ</button>
				<a class="call_me_btn" onclick="ym(52251304, 'reachGoal', 'fast_order'); return true;"
				   href="tel:+79067354745"></a>
			</div>
		</div>
	</div>
	<div id="menubar">
		<input type="checkbox" class="hidden" id="mobile_menu" name="mobile_menu">
		<label for="mobile_menu">
			<span id="mobile_menu_button"></span>
		</label>
		<nav id="navigation">
			<ul>
				<li class="level1 <?= $menu_list[0] ?>"><a href="/">Главная</a></li>
				<li class="level1 <?= $menu_list[1][0] ?>"><a href="/pechati/">Печати</a>
					<div class="level2">
						<ul>
							<li class="<?= $menu_list[1][1] ?>"><a
									href="/pechati/pechati-po-ottisku">Печать по оттиску</a></li>
							<li class="<?= $menu_list[1][2] ?>"><a href="/pechati/novaya-po-rekvezitam">Новая печать</a>
							</li>
							<li class="<?= $menu_list[1][6] ?>"><a
									href="/pechati/pechat-organizacii">Печать Организации (ООО)</a></li>
							<li class="<?= $menu_list[1][7] ?>"><a href="/pechati/pechat-dlya-ip">Печать для ИП</a></li>
							<li class="<?= $menu_list[1][10] ?>"><a href="/pechati/s-zashchitoj2">Печать с Защитой <font size="4">🔥</font></a></li>
							<li class="<?= $menu_list[1][10] ?>"><a href="/pechati/pechat-dlya-samozanyatyih">Печать Самозанятого </a></li>
							<li class="<?= $menu_list[1][3] ?>"><a href="/pechati/pechat-vracha">Печать врача</a></li>
							<li class="<?= $menu_list[1][4] ?>"><a href="/pechati/po-gostu">Печать по ГОСТу</a></li>
							<li class="<?= $menu_list[1][5] ?>"><a href="/pechati/gerb">Гербовая печать</a></li>
							<li class="<?= $menu_list[1][8] ?>"><a href="/pechati/relefnaya-pechat">Рельефная печать</a></li>
							<li class="<?= $menu_list[1][9] ?>"><a href="/pechati/pechat-detskaya">Детская печать <font size="4">🌞</font></a></li>
							
						</ul>
					</div>
				</li>
				<li class="level1 <?= $menu_list[2][0] ?>"><a href="/stamp/">Штампы</a>
					<div class="level2">
						<ul>
							<li class="<?= $menu_list[2][1] ?>"><a href="/stamp/shtamps-po-ottisku">Штамп по оттиску</a></li>
							<li class="<?= $menu_list[2][8] ?>"><a href="/stamp/new-stamp">Новый штамп</a></li>
                            <li class="<?= $menu_list[2][9] ?>"><a href="/stamp/shutochnyy-shtamp">Шуточный штамп</a></li>
							<li class="<?= $menu_list[2][2] ?>"><a href="/stamp/standartnyi">Стандартный штамп</a></li>
							<li class="<?= $menu_list[2][3] ?>"><a
									href="/stamp/putevyye_listy">Штамп для путевых листов</a></li>
							<li class="<?= $menu_list[2][4] ?>"><a
									href="/stamp/kontrolnyye_ekzemplyary">"Контрольные экземпляры"</a></li>
							<li class="<?= $menu_list[2][5] ?>"><a
									href="/stamp/shtamp-po-doverennosti">Штамп "По доверенности"</a></li>
							<li class="<?= $menu_list[2][6] ?>"><a href="/stamp/uglovoy-shtamp">Угловой штамп</a></li>
                            <li class="<?= $menu_list[2][7] ?>"><a href="/stamp/adresnyy-shtamp">Адресный штамп</a></li>
						</ul>
					</div>
				</li>
				<li class="level1 <?= $menu_list[3] ?>"><a href="/izgotovlenie-faksimile">Факсимиле</a></li>
				<li class="level1 <?= $menu_list[4] ?>"><a href="/tablichki">Таблички</a></li>
				<li class="level1 <?= $menu_list[5] ?>"><a href="/kak-zakazat">Как заказать</a></li>
				<li class="level1 <?= $menu_list[6] ?>"><a href="/dostavka-pechatej">Доставка</a></li>
				<li class="level1 <?= $menu_list[7] ?>"><a href="/kontakti">Контакты</a></li>
			</ul>
		</nav>
	</div>

</header>
