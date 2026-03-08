<?php
header("X-Robots-Tag: noindex, nofollow", true);
// ——— отключаем всё лишнее ———
define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
define("BX_CRONTAB", true);
define("NO_AGENT_CHECK", true);
define("DisableEventsCheck", true);
define("BX_NO_ACCELERATOR_RESET", true);

// если используешь композит на сайте
define("STOP_STATISTICS", true);
define("NO_AGENT_STATISTIC", true);
define("NO_AGENT_START", true);

// ——— ресурсы ———
@set_time_limit(0);
@ini_set('memory_limit', '2048M');
@ini_set('max_execution_time', '0');
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Определяем тип формы
    $formType = $_POST['form_type'];
    
    // Проверяем обязательные поля для всех форм
    $name = $_POST['name'];
    if (empty($name)) {
        die('Ошибка. Имя не указано');
    }

    $phone = $_POST['phone'];
    if (empty($phone)) {
        die('Ошибка. Телефон не указан');
    }
        
    $formName = $_POST['form_name'];

    $pageUrl = $_POST['page_url'];

    // Валидация телефона для всех форм
    $phoneDigits = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phoneDigits) !== 11) {
        die('Ошибка. Неверный формат телефона');
    }
    
    // Формируем общую часть уведомления
    echo "Заявка успешно отправлена";

    $tMsg = 'Новая заявка с сайта: <b>ya-santehnika.ru</b>%0A%0A';
    $tMsg .= '<b>Данные формы:</b>%0A';
    $tMsg .= 'Дата и время: ' . date("d.m.Y H:i:s") . '%0A';
    $tMsg .= 'Форма: <b>' . htmlspecialchars($formName) . '</b>%0A';
    if (!empty($pageUrl)) {
        $tMsg .= 'Ссылка: ' . htmlspecialchars($pageUrl) . '%0A%0A';
    }
    $tMsg .= 'Данные клиента:%0A';
    $tMsg .= 'ФИО: <b>' . htmlspecialchars($name) . '</b>%0A';
    $tMsg .= 'Телефон: <b>' . urlencode($phone) . '</b>%0A';
    if (!empty($email)) {
        $tMsg .= 'Ссылка: ' . htmlspecialchars($email) . '%0A';
    }
    if (!empty($comment)) {
        $tMsg .= 'Комментарий: ' . htmlspecialchars($comment) . '%0A';
    }

    echo "<pre>";
    echo urldecode(str_replace('%0A', "\n", $tMsg));
    echo "</pre>";
    
    
    // Отправляем уведомление в Telegram
    
    $token = "";
    $chat_id = "";
    $sendToTelegram = fopen('https://api.telegram.org/bot' . $token . '/sendMessage?chat_id=' . $chat_id . '&parse_mode=HTML&text=' . $tMsg, 'r');
    
    
} else {
    echo "Ошибка. Неверный тип формы или метод запроса";
}