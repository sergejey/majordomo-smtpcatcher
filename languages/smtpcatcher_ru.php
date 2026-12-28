<?php

$dictionary = array(
	'SMTPCATCHER_TITLE' => 'SMTP-ловушка',
	'SMTPCATCHER_SMTP_PORT' => 'SMTP-порт:',
	'SMTPCATCHER_STORE_ATTACHMENTS' => 'Сохранять вложения в:',
	'SMTPCATCHER_PAGES' => 'Страницы:',
	'SMTPCATCHER_LOG_ATTACHMENT' => 'Вложение: %s',
	'SMTPCATCHER_LOG_FILE' => 'Файл: %s',
	'SMTPCATCHER_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
