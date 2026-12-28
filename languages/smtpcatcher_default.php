<?php

$dictionary = array(
	'SMTPCATCHER_TITLE' => 'SMTP Catcher',
	'SMTPCATCHER_SMTP_PORT' => 'SMTP Port:',
	'SMTPCATCHER_STORE_ATTACHMENTS' => 'Store attachments to:',
	'SMTPCATCHER_PAGES' => 'Pages:',
	'SMTPCATCHER_LOG_ATTACHMENT' => 'Attachment: %s',
	'SMTPCATCHER_LOG_FILE' => 'File: %s',
	'SMTPCATCHER_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
