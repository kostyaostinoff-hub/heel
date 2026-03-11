<?
define('TELEGRAM_TOKEN', '8541763101:AAGL4gcqMf4Yl40tun2-D03cXP737_NPILA');
function sendMessage($chat_id, $text, $parse_mode = 'Markdown', $silent = false) {
	$ch = curl_init();
	curl_setopt_array(
		$ch,
		array(
			CURLOPT_URL => 'https://api.telegram.org/bot' . TELEGRAM_TOKEN . '/sendMessage',
			CURLOPT_POST => TRUE,
			CURLOPT_RETURNTRANSFER => TRUE,
			CURLOPT_TIMEOUT => 10,
			CURLOPT_POSTFIELDS => array(
				'chat_id' => $chat_id,
				'text' => $text,
				'parse_mode' => $parse_mode,
				'disable_notification' => $silent,
			),
		)
	);
	$answer = curl_exec($ch);
	curl_close($ch);
	return $answer;
}

function editMessage($chat_id, $message_id, $new_text, $parse_mode = 'Markdown') {
	$ch = curl_init();
	curl_setopt_array(
		$ch,
		array(
			CURLOPT_URL => 'https://api.telegram.org/bot' . TELEGRAM_TOKEN . '/editMessageText',
			CURLOPT_POST => TRUE,
			CURLOPT_RETURNTRANSFER => TRUE,
			CURLOPT_TIMEOUT => 10,
			CURLOPT_POSTFIELDS => array(
				'chat_id' => $chat_id,
				'message_id' => $message_id,
				'text' => $new_text,
				'parse_mode' => $parse_mode,
			),
		)
	);
	$answer = curl_exec($ch);
	curl_close($ch);
	return $answer;
}
// Функции только для канала
function getArrayFromFile($filename) {
	return json_decode(file_get_contents($filename), true);
}

function writeArrayToFile($filename, $chat_id, $message_id, $header, $text) {
	$data = [
		'date' => date('Ymd'),
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'header' => $header,
		'text' => $text
	];
	file_put_contents($filename, json_encode($data));
	return json_encode($data);
}

function sendAndEditMessage($filename, $chat_id, $header) {
	$data = getArrayFromFile($filename);
	// Если файла нет или дата устарела
	//Редактируем сообщение, меняя текст на Заголовок + текст
	$count = $data['text']+1;
	$data = json_decode(editMessage($chat_id, $data['message_id'], $header . $count), true);
	//Записываем в файл чат ид, сообщ ид, заголовок, текст (измененный);
	writeArrayToFile($filename, $chat_id, $data["result"]["message_id"], $header, $count);
}
