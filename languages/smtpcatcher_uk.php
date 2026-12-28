<?php

$dictionary = array(
	'SMTPCATCHER_TITLE' => 'SMTP-пастка',
	'SMTPCATCHER_SMTP_PORT' => 'SMTP-порт:',
	'SMTPCATCHER_STORE_ATTACHMENTS' => 'Зберігати вкладення в:',
	'SMTPCATCHER_PAGES' => 'Сторінки:',
	'SMTPCATCHER_LOG_ATTACHMENT' => 'Вкладення: %s',
	'SMTPCATCHER_LOG_FILE' => 'Файл: %s',
	'SMTPCATCHER_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
