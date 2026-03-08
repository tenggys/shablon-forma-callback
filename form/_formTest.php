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
    
    // Проверяем обязательные поля
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
        if (empty($email)) {
        die('Ошибка. Телефон не указан');
    }
    $comment = $_POST['comment'];
    $formName = $_POST['form_name'];
    $pageUrl = $_POST['page_url'];
    // Валидация телефона
    /*$phoneDigits = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phoneDigits) !== 11) {
        die('Ошибка. Неверный формат телефона');
    }*/
    
    // Отправка на почту
    $from = "";
    $to = "";
    $subject = "Новая заявка: " . $formName;
    
    $headers  = "From: biota-bifilact.ru <{$from}>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $msg .= "Новая заявка с сайта biota-bifilact.ru%0A";
    $msg .= "Дата и время: " . date("d.m.Y H:i:s") . "%0A";
    $msg .= "Форма: " . htmlspecialchars($formName) . "%0A";
    $msg .= "Страница: " . htmlspecialchars($pageUrl) . "%0A%0A";
    $msg .= "Данные клиента:%0A";
    $msg .= "Имя: " . htmlspecialchars($name) . "%0A";
    $msg .= "Почта: " . htmlspecialchars($email) . "%0A";
    $msg .= "Телефон: " . htmlspecialchars($phone) . "%0A";
    $msg .= "Вопрос: " . htmlspecialchars($comment) . "%0A";

    echo "<pre>";
    echo urldecode(str_replace('%0A', "\n", $msg));
    echo "</pre>";
    
    if (mail($to, $subject, $msg, $headers)) {
        echo "Заявка успешно отправлена";
    } else {
        echo "Ошибка при отправке";
    }
    
} else {
    echo "Ошибка. Неверный метод запроса";
}
?>