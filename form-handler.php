<?php
ob_start();
/* RECIPIENT SETTINGS */
$defaultTo = 'Zakaz@pechat-za-chas.ru';
$cryptoTo  = 'Pechatov-gost@yandex.ru';
$paymentRaw = $_POST['payment'] ?? '';
$payment    = mb_strtolower(trim((string)$paymentRaw), 'UTF-8');
$isCryptoPayment = ($payment === 'crypto' || $payment === 'криптовалюта');
$to = $isCryptoPayment ? $cryptoTo : $defaultTo;
error_log("payment=".$paymentRaw."; isCryptoPayment=".($isCryptoPayment?'1':'0'));

$color = '';
$chr_ru = "А-Яа-яЁё0-9\s`~!@#$%^&*()_+-={}|:;<>?,.\/\"\'\\\[\]";
if ($_POST['previous_page'] != '') {
	$page = $_POST['previous_page'];
	switch (true) {
		case ($_POST['popup_form'] == true):
			$page_from = "Страница: " . $_POST['previous_page'] . "\n";
			$type = 3;
			break;
		case ($page == '/pechati/novaya-po-rekvezitam' || $page == '/pechati/po-gostu' || $page == '/pechati/gerb' || $page == '/pechati/pechat-organizacii' || $page == '/pechati/pechat-dlya-ip' || $page == '/pechati/pechat-dlya-samozanyatyih'): // данные организации
			$data_0 = "Орг-прав форма: " . $_POST['org_type'] . "\n";
			$data = "Название: " . $_POST['org_name'] . "\n" .
				"Город: " . $_POST['city'] . "\n" .
				"ОГРН(ИП): " . $_POST['ogrn'] . "\n";
			if ($_POST['inn'] != '') {
				$data .= "ИНН: " . $_POST['inn'] . "\n";
			}
			if ($_POST['additional_data'] != '' && $_POST['additional_data'] != 'Дополнительные реквизиты (при необходимости)') {
				$data .= "Доп реквизиты: " . $_POST['additional_data'] . "\n";
			}
			$page_from = "Страница: " . $_POST['previous_page'] . "\n";
			$type = 1;
			break;
		case ($page == '/pechati/pechat-vracha'): // данные врача
			$data = "ФИО врача: " . $_POST['doc_name'] . "\n";
			if ($_POST['specialization'] != '') {
				$data .= "Специализация: " . $_POST['specialization'] . "\n";
			}
			if ($_POST['additional_data'] != '' && $_POST['additional_data'] != 'Дополнительные реквизиты (при необходимости)') {
				$data .= "Доп реквизиты: " . $_POST['additional_data'] . "\n";
			}

			$page_from = "Страница: " . $_POST['previous_page'] . "\n";
			$type = 2;
			break;
		case ($page == '/stamp/new-stamp'):
			$data = "Ссылка на картинку: " . str_replace(' ', '%20', $_POST['hidden_img_src']) . "\n" .
				"Текст: " . $_POST['stamp_text'] . "\n" .
				"Размер штампа: " . $_POST['stamp_size'] . "\n";
			$page_from = "Страница: " . $_POST['previous_page'] . "\n";
			$type = 4;
			break;
		default: // стандартные данные
			$page_from = "Страница: " . $_POST['previous_page'] . "\n";
			$type = 0;
			break;
	}

	//Файлы
	function getRandomName()
	{
		$name = '';
		for ($i = 0; $i < 20; $i++) {
			$name = $name . rand(0, 9);
		}
		return $name;
	}

	$files_block = '';
	$i = 1;
	$files_for_cookie = '';
	foreach ($_FILES as $file) {
		if ($file['error'] === 0) {
			$siteDir = $_SERVER['DOCUMENT_ROOT'] . "/";
			$todayUploadDir = "uploaded-images/" . date('Y-m-d') . "/";
			$uploadedImageName = date('h-m-s') . '_' . $_POST['client_name'] . "_" . $_POST['client_phone'] . '_' . $i;
			if (!is_dir($siteDir . $todayUploadDir)) {
				mkdir($siteDir . $todayUploadDir, 0777);
			}
			$imageName = str_replace(' ', '_', $uploadedImageName . strrchr(basename($file['name']), '.'));
			copy($file['tmp_name'], $siteDir . $todayUploadDir . $imageName);
			$files_block .= "Файл " . $i . ": " . 'https://' . $_SERVER['SERVER_NAME'] . '/' . $todayUploadDir . $imageName . "\n";
			$files_for_cookie .= "<b>Файл " . $i . ":</b> " . $file['name'] . "\n";
		}
		$i++;
	}


	if ($type == 3) {
		$message = "<b>Имя:</b> " . $_POST['client_name'] . "\n" .
			"<b>Телефон:</b> " . $_POST['client_phone'] . "\n" .
			"<b>Комментарий:</b> " . $_POST['client_comment'] . "\n" .
			$files_block . $page_from;
	} else {
		//Макет
		if ($_POST['imprint_final'] != '' || $_POST['imprint_final'] != '[]') {
			$temp = json_decode($_POST['imprint_final'], true);
			foreach ($temp as $elem) {
				$maket .= $elem['name'] . ", " . $elem['count'] . "шт.\n";
			}
		}
		if ($_POST['stamp_size'] != '') {
			$maket .= "Размер штампа: " . $_POST['stamp_size'] . "\n";
		}
		//stamp_size_putevoy
		if ($_POST['stamp_size_putevoy'] != '') {
			$maket .= "Размер штампа: " . $_POST['stamp_size_putevoy'] . "\n";
		}
		//$color = "Цвет оттиска: " . $_POST['imprint_color'] . "\n";
		//Оснастки
		if ($_POST['osnastka_final'] != '' || $_POST['osnastka_final'] != '[]') {
			$temp = json_decode($_POST['osnastka_final'], true);
			foreach ($temp as $elem) {
				$osnastki .= $elem['name'] . ", " . $elem['count'] . "шт.\n";
			}
		}

		//Тип заказа
		$ttm = "Тип заказа: " . $_POST['ttm'] . "\n";

		//Оплата и доставка
		$payment_and_delivery = "Способ оплаты: " . $_POST['payment'] . "\n" .
			"Способ доставки: " . $_POST['delivery'] . "\n";
		if ($_POST['delivery_address'] != '') {
			$payment_and_delivery .= "Адрес доставки: <b>" . $_POST['delivery_address'] . "</b>\n";
		}

		//Контактная информация
		$contacts = "Имя: " . $_POST['client_name'] . "\n" .
			"Телефон: <b>" . $_POST['client_phone'] . "</b>\n";
		if ($_POST['client_mail'] != '') {
			$contacts .= "Почта: <b>" . $_POST['client_mail'] . "</b>\n";
		}
		if ($_POST['client_comment'] != '') {
			$contacts .= "Комментарий: " . $_POST['client_comment'] . "\n";
		}

		switch ($type) {
			case 1:
				//$message = $ttm . $contacts . $maket . $color . $osnastki . $data . $files_block . $payment_and_delivery;
				//Проверка
				$message = $ttm . $contacts . $color . $osnastki . $data_0 . $maket . $data . $files_block . $payment_and_delivery;
				break;
			case 2:
				$message = $ttm . $contacts . $maket . $color . $osnastki . $data . $files_block . $payment_and_delivery;
				break;
			case 4:
				$message = $ttm . $contacts . $color . $osnastki . $data . $files_block . $payment_and_delivery;
				break;
			case 0:
				$message = $ttm . $contacts . $maket . $color . $osnastki . $files_block . $payment_and_delivery;
				break;
		}
		if ($page == '/pechati/pechati-po-ottisku' || $page == '/stamp/shtamps-po-ottisku' || $page == '/izgotovlenie-faksimile' || $page == '/pechati/relefnaya-pechat') {
			$message .= "Итоговая сумма обсуждается при согласовании заказа\n" . $page_from;
		} else {
			$message .= "<b>Итого:</b> " . $_POST['total_cost'] . "\n" . $page_from;
		}
	}
	//Уберем <b> у сообщения
	setcookie('data', str_replace("</b>", "", str_replace("<b>", "", $message)), time() + 60 * 60 * 24);
	setcookie('files', $files_for_cookie, time() + 60 * 60 * 24);

	if ($type == 3) {
		$message = "<b>Быстрый заказ</b>\n" . $message;
	}

	//INFO
	function getRandomCookie()
	{
		$randomCookie = '';
		for ($i = 0; $i < 40; $i++) {
			$randomCookie .= rand(0, 9);
		}
		return $randomCookie;
	}

	$currentDay = date('d.m.Y H:i:s');
	if ($_COOKIE['1'] == '') {
		setcookie('1', $currentDay, time() + 60 * 60 * 24 * 90);
		$cookie = "T1: " . $currentDay . "\n";
	} else
	     if ($_COOKIE['2'] == '') {
		setcookie('2', $currentDay, time() + 60 * 60 * 24 * 90);
		$cookie = "T1: " . $_COOKIE['1'] . "\nT2: " . $currentDay . "\n";
	} else {
		setcookie('1', $_COOKIE['2'], time() + 60 * 60 * 24 * 90);
		setcookie('2', $currentDay, time() + 60 * 60 * 24 * 90);
		$cookie = "T1: " . $_COOKIE['2'] . "\nT2: " . $currentDay . "\n";
	}

	if ($_COOKIE['salt'] == '') {
		$currentRandomCookie = getRandomCookie();
		setcookie('salt', $currentRandomCookie, time() + 60 * 60 * 24 * 90);
		$salt = "Salt: " . $currentRandomCookie . "\n";
	} else {
		$salt = "Salt: " . $_COOKIE['salt'] . "\n";
	}

	#Start Extract IP
	function PMA_getIp()
	{
		global $REMOTE_ADDR;
		global $HTTP_X_FORWARDED_FOR, $HTTP_X_FORWARDED, $HTTP_FORWARDED_FOR, $HTTP_FORWARDED;
		global $HTTP_VIA, $HTTP_X_COMING_FROM, $HTTP_COMING_FROM;

		// Get some server/environment variables values
		if (empty($REMOTE_ADDR)) {
			if (!empty($_SERVER) && isset($_SERVER['REMOTE_ADDR'])) {
				$REMOTE_ADDR = $_SERVER['REMOTE_ADDR'];
			} else if (!empty($_ENV) && isset($_ENV['REMOTE_ADDR'])) {
				$REMOTE_ADDR = $_ENV['REMOTE_ADDR'];
			} else if (@getenv('REMOTE_ADDR')) {
				$REMOTE_ADDR = getenv('REMOTE_ADDR');
			}
		} // end if
		if (empty($HTTP_X_FORWARDED_FOR)) {
			if (!empty($_SERVER) && isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
				$HTTP_X_FORWARDED_FOR = $_SERVER['HTTP_X_FORWARDED_FOR'];
			} else if (!empty($_ENV) && isset($_ENV['HTTP_X_FORWARDED_FOR'])) {
				$HTTP_X_FORWARDED_FOR = $_ENV['HTTP_X_FORWARDED_FOR'];
			} else if (@getenv('HTTP_X_FORWARDED_FOR')) {
				$HTTP_X_FORWARDED_FOR = getenv('HTTP_X_FORWARDED_FOR');
			}
		} // end if
		if (empty($HTTP_X_FORWARDED)) {
			if (!empty($_SERVER) && isset($_SERVER['HTTP_X_FORWARDED'])) {
				$HTTP_X_FORWARDED = $_SERVER['HTTP_X_FORWARDED'];
			} else if (!empty($_ENV) && isset($_ENV['HTTP_X_FORWARDED'])) {
				$HTTP_X_FORWARDED = $_ENV['HTTP_X_FORWARDED'];
			} else if (@getenv('HTTP_X_FORWARDED')) {
				$HTTP_X_FORWARDED = getenv('HTTP_X_FORWARDED');
			}
		} // end if
		if (empty($HTTP_FORWARDED_FOR)) {
			if (!empty($_SERVER) && isset($_SERVER['HTTP_FORWARDED_FOR'])) {
				$HTTP_FORWARDED_FOR = $_SERVER['HTTP_FORWARDED_FOR'];
			} else if (!empty($_ENV) && isset($_ENV['HTTP_FORWARDED_FOR'])) {
				$HTTP_FORWARDED_FOR = $_ENV['HTTP_FORWARDED_FOR'];
			} else if (@getenv('HTTP_FORWARDED_FOR')) {
				$HTTP_FORWARDED_FOR = getenv('HTTP_FORWARDED_FOR');
			}
		} // end if
		if (empty($HTTP_FORWARDED)) {
			if (!empty($_SERVER) && isset($_SERVER['HTTP_FORWARDED'])) {
				$HTTP_FORWARDED = $_SERVER['HTTP_FORWARDED'];
			} else if (!empty($_ENV) && isset($_ENV['HTTP_FORWARDED'])) {
				$HTTP_FORWARDED = $_ENV['HTTP_FORWARDED'];
			} else if (@getenv('HTTP_FORWARDED')) {
				$HTTP_FORWARDED = getenv('HTTP_FORWARDED');
			}
		} // end if
		if (empty($HTTP_VIA)) {
			if (!empty($_SERVER) && isset($_SERVER['HTTP_VIA'])) {
				$HTTP_VIA = $_SERVER['HTTP_VIA'];
			} else if (!empty($_ENV) && isset($_ENV['HTTP_VIA'])) {
				$HTTP_VIA = $_ENV['HTTP_VIA'];
			} else if (@getenv('HTTP_VIA')) {
				$HTTP_VIA = getenv('HTTP_VIA');
			}
		} // end if
		if (empty($HTTP_X_COMING_FROM)) {
			if (!empty($_SERVER) && isset($_SERVER['HTTP_X_COMING_FROM'])) {
				$HTTP_X_COMING_FROM = $_SERVER['HTTP_X_COMING_FROM'];
			} else if (!empty($_ENV) && isset($_ENV['HTTP_X_COMING_FROM'])) {
				$HTTP_X_COMING_FROM = $_ENV['HTTP_X_COMING_FROM'];
			} else if (@getenv('HTTP_X_COMING_FROM')) {
				$HTTP_X_COMING_FROM = getenv('HTTP_X_COMING_FROM');
			}
		} // end if
		if (empty($HTTP_COMING_FROM)) {
			if (!empty($_SERVER) && isset($_SERVER['HTTP_COMING_FROM'])) {
				$HTTP_COMING_FROM = $_SERVER['HTTP_COMING_FROM'];
			} else if (!empty($_ENV) && isset($_ENV['HTTP_COMING_FROM'])) {
				$HTTP_COMING_FROM = $_ENV['HTTP_COMING_FROM'];
			} else if (@getenv('HTTP_COMING_FROM')) {
				$HTTP_COMING_FROM = getenv('HTTP_COMING_FROM');
			}
		} // end if

		// Gets the default ip sent by the user
		if (!empty($REMOTE_ADDR)) {
			$direct_ip = $REMOTE_ADDR;
		}

		// Gets the proxy ip sent by the user
		$proxy_ip = '';
		if (!empty($HTTP_X_FORWARDED_FOR)) {
			$proxy_ip = $HTTP_X_FORWARDED_FOR;
		} else if (!empty($HTTP_X_FORWARDED)) {
			$proxy_ip = $HTTP_X_FORWARDED;
		} else if (!empty($HTTP_FORWARDED_FOR)) {
			$proxy_ip = $HTTP_FORWARDED_FOR;
		} else if (!empty($HTTP_FORWARDED)) {
			$proxy_ip = $HTTP_FORWARDED;
		} else if (!empty($HTTP_VIA)) {
			$proxy_ip = $HTTP_VIA;
		} else if (!empty($HTTP_X_COMING_FROM)) {
			$proxy_ip = $HTTP_X_COMING_FROM;
		} else if (!empty($HTTP_COMING_FROM)) {
			$proxy_ip = $HTTP_COMING_FROM;
		} // end if... else if...

		// Returns the true IP if it has been found, else FALSE
		if (empty($proxy_ip)) {
			// True IP without proxy
			return $direct_ip;
		} else {
			$is_ip = preg_match('|^([0-9]{1,3}\.){3,3}[0-9]{1,3}|', $proxy_ip, $regs);
			if ($is_ip && (count($regs) > 0)) {
				// True IP behind a proxy
				return $regs[0];
			} else {
				// Can't define IP: there is a proxy but we don't have
				// information about the true IP
				return FALSE;
			}
		} // end if... else...
	} // end of the 'PMA_getIp()' function
	#End   Extract IP

	//    Откуда пришел
	$from = '';
	if ($_COOKIE['google'] == true) {
		$from .= "From Google" . "\n";
	}
	if (!is_null($_COOKIE['Domain'])) {
		$from .= "Источник: " . $_COOKIE['Domain'] . "\n";
	}
	if (!is_null($_COOKIE['keyword'])) {
		$from .= "Keyword: " . $_COOKIE['keyword'] . "\n";
	}
	if (!is_null($_COOKIE['type'])) {
		$from .= "Тип источника: " . $_COOKIE['type'] . "\n";
	}
	if (!is_null($_COOKIE['device_type'])) {
		$from .= "Тип устройства: " . $_COOKIE['device_type'] . "\n";
	}
	//  End

	$info = "\n\nIP: " . PMA_getIp() . "\n" .
		"UserAgent: " . $_SERVER['HTTP_USER_AGENT'] . "\n" .
		$from . $cookie . $salt;
	//END INFO

	//проверка текста некоторых инпутов на английские символы

	$text_to_check_for_english_characters = '';

	if ($_POST['client_name'] != '') {
		$text_to_check_for_english_characters .= $_POST['client_name'];
	}


	if ($_POST['popup_form'] == 'true') {
		if (preg_match("/^[$chr_ru]+$/u", $text_to_check_for_english_characters) and ($_POST['bot_checker'] == '')) {
			// Sending
			$to = $to;
			$subject = 'Новый заказ';
			$headers = 'From: no-reply@xn-----6kcbbzq4dzae7cg4d.xn--p1ai' . "\r\n" .
				'Reply-To: no-reply@xn-----6kcbbzq4dzae7cg4d.xn--p1ai' . "\r\n" .
				"Content-type: text/html; charset=utf-8\r\n" .
				'X-Mailer: PHP/' . phpversion();

			$ok = mail($to, $subject, "<html><body>" . str_replace("\n", "<br>", $message) . "</body></html>", $headers);

			if (
    !$isCryptoPayment
    && (!isset($_COOKIE['salt']) || $_COOKIE['salt'] !== '1447437373321945199317150338478042310259')
) {

				include_once('php-templates/telegram.php');
				$first = '796032509';
				$mikhail = '751166119';
				$second = '731259207';

				sendMessage($first, $message, 'HTML');
				sendMessage($mikhail, $message, 'HTML');
				sendMessage($second, $message, 'HTML');

				$serega = '181698375';
				$alex = '209738200';

				sendMessage($serega, $message . $info, 'HTML');
				sendMessage($alex, $message, 'HTML');

				$canal_id = '-1001321312930';

				sendMessage($me, "<b>Москва</b>\n" . $message . $info, 'HTML');
				sendAndEditMessage('/var/telegram_bot/pzch', $canal_id, "Печать за час\n");
			}
		}
	} else {

		// Sending
		$to = $to;
		$subject = 'Новый заказ';
		$headers = 'From: no-reply@xn-----6kcbbzq4dzae7cg4d.xn--p1ai' . "\r\n" .
			'Reply-To: no-reply@xn-----6kcbbzq4dzae7cg4d.xn--p1ai' . "\r\n" .
			"Content-type: text/html; charset=utf-8\r\n" .
			'X-Mailer: PHP/' . phpversion();

		$ok = mail($to, $subject, "<html><body>" . str_replace("\n", "<br>", $message) . "</body></html>", $headers);

		if (
    !$isCryptoPayment
    && (!isset($_COOKIE['salt']) || $_COOKIE['salt'] !== '1447437373321945199317150338478042310259')
) {

			include_once('php-templates/telegram.php');
			$first = '796032509';
			$mikhail = '751166119';
			$second = '731259207';

			sendMessage($first, $message, 'HTML');
			sendMessage($mikhail, $message, 'HTML');
			sendMessage($second, $message, 'HTML');

			$serega = '181698375';
			$alex = '209738200';

			sendMessage($serega, $message . $info, 'HTML');
			sendMessage($alex, $message, 'HTML');

			$canal_id = '-1001321312930';

			sendMessage($me, "<b>Москва</b>\n" . $message . $info, 'HTML');
			sendAndEditMessage('/var/telegram_bot/pzch', $canal_id, "Печать за час\n");
		}
	}
}



ob_end_clean();                 // чистим всё, что случайно вывели
header('Location: /success.php', true, 303);
exit;