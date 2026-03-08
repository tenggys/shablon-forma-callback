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

// Проверяем форму "Купить в 1 клик"  
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'one_click_order') {
    // Получаем и проверяем данные  
    $productId = $_POST['product_id'];
    $phone = $_POST['phone'];
    if (empty($phone)) {
        die('Ошибка. Телефон не указан');
    }
    if (empty($productId)) {
        die('Ошибка. Не выбран товар');
    }
    $phoneDigits = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phoneDigits) !== 11) {
        die('Ошибка. Неверный формат телефона');
    }

    // Создаем заказ в Битрикс
    if (CModule::IncludeModule('sale') && CModule::IncludeModule('catalog')) {
        // Получаем пользователя
        global $USER;
        if ($USER->IsAuthorized()) {
            $userId = $USER->GetID();
        } else {
            $userId = CSaleUser::GetAnonymousUserID();
        }
        // Получаем базовую цену товара из каталога
        $catalogPrice = 0;
        $priceInfo = \Bitrix\Catalog\PriceTable::getList([
            'filter' => ['PRODUCT_ID' => $productId, 'CATALOG_GROUP_ID' => 1],
            'select' => ['PRICE']
        ])->fetch();

        if ($priceInfo) {
            $catalogPrice = $priceInfo['PRICE'];
        }

        if ($catalogPrice <= 0) {
            $product = \Bitrix\Catalog\ProductTable::getById($productId)->fetch();
            if ($product && isset($product['PRICE'])) {
                $catalogPrice = $product['PRICE'];
            }
        }
        // ID платёжных систем, для которых нужно -10%
        $targetPaySystems = [3];
        $paymentMethod = 3;
        $needDiscount = in_array($paymentMethod, $targetPaySystems, true);

        // Рассчитываем финальную цену
        $finalPrice = $catalogPrice;
        if ($needDiscount && $catalogPrice > 0) {
            $finalPrice = round($catalogPrice * 0.9, 2); // Скидка 10%
        }

        // Создаем корзину с товаром
        $basket = Bitrix\Sale\Basket::create(SITE_ID);
        $item = $basket->createItem('catalog', $productId);
        $item->setFields([
            'QUANTITY' => 1,
            'BASE_PRICE' => $catalogPrice, // Базовая цена
            'PRICE' => $finalPrice, // Финальная цена
            'CURRENCY' => 'RUB',
            'LID' => SITE_ID,
            'PRODUCT_PROVIDER_CLASS' => 'CCatalogProductProvider'
        ]);

        if ($needDiscount) {
            $item->setField('CUSTOM_PRICE', 'Y');
        }

        // Создаем заказ
        $order = Bitrix\Sale\Order::create(SITE_ID, $userId);
        $order->setBasket($basket);
        // Добавляем способ оплаты ID = 3 для скидки
        $paymentCollection = $order->getPaymentCollection();
        if ($paymentCollection) {
            $payment = $paymentCollection->createItem();
            $payment->setField('PAY_SYSTEM_ID', $paymentMethod);
        }
        // Добавляем телефон в свойства заказа
        $properties = $order->getPropertyCollection();
        foreach ($properties as $property) {
            if ($property->getField('CODE') == 'PHONE') {
                $property->setValue($phone);
                break;
            }
        }

        // Добавляем комментарий
        if (!empty($_POST['comment'])) {
            $order->setField('USER_DESCRIPTION', $_POST['comment']);
        }

        // Применяем правила работы с корзиной
        $order->doFinalAction(true);

        // Сохраняем заказ
        $result = $order->save();

        if ($result->isSuccess()) {
            // Получаем ID заказа
            $orderId = $order->getId();
            $order->setField('STATUS_ID', 'N');
            $order->save();

            // Получаем полные данные о товаре и стоимости
            $order = Bitrix\Sale\Order::load($orderId);
            $basket = $order->getBasket();
            $basketItems = $basket->getBasketItems();
            $properties = $order->getPropertyCollection();

            // Получаем данные о товаре
            $tMsgORDER_LIST = '';
            $basketPrice = 0;
            $i = 1;

            foreach ($basketItems as $basketItem) {
                $basketProductId = $basketItem->getProductId();

                // Получаем базовую цену товара
                $basketItemPrice = $basketItem->getBasePrice(); // Базовая цена без скидки
                $itemTotal = $basketItemPrice * $basketItem->getQuantity();
                $basketPrice += $itemTotal;

                // Получаем название товара
                $productName = $basketItem->getField('NAME');

                // Получаем артикул товара из инфоблока 13
                $article = '';
                if (class_exists(\Bitrix\Iblock\Elements\ElementCatalogTable::class)) {
                    $element = \Bitrix\Iblock\Elements\ElementCatalogTable::getByPrimary($basketProductId, array(
                        'select' => array('CML2_ARTICLE_' => 'CML2_ARTICLE')
                    ))->fetch();
                    if ($element && !empty($element['CML2_ARTICLE_VALUE'])) {
                        $article = $element['CML2_ARTICLE_VALUE'];
                    }
                }

                // Формируем строку для Telegram 
                $tMsgORDER_LIST .= $i . '. Арт: ' . $article . ' - ' . $productName . ' - ' . $basketItemPrice . ' руб. × ' . $basketItem->getQuantity() . ' шт. = ' . $itemTotal . ' руб.%0A----------------------------------------------------------------------------%0A';
                $i++;
            }

            // Получаем итоговую стоимость заказа (уже со скидкой если применена)
            $orderPrice = $order->getPrice();

            echo "Заказ успешно создан";
            // Отправляем уведомление в тг
            $tMsg   = 'Новый заказ с сайта: <b>ya-santehnika.ru</b>%0A';
            $tMsg  .= 'Дата и время заказа: ' . date("d.m.Y H:i:s") . '%0A%0A';
            $tMsg  .= 'Данные покупателя:%0A';

            $tMsg  .= 'ФИО: <b>' . $properties->getPayerName()->getValue() . '</b>%0A';
            $tMsg  .= 'Почта: <b>' . $properties->getUserEmail()->getValue() . '</b>%0A';
            $tMsg  .= 'Телефон: <b>' . urlencode($phone) . '</b>%0A%0A';
            // комментарий если есть
            if (!empty($_POST['comment'])) {
                $tMsg  .= 'Комментарий: ' . htmlspecialchars($_POST['comment']) . '%0A%0A';
            }
            $tMsg  .= '<b>Данные заказа</b>%0A';
            $tMsg  .= 'Форма: Купить в 1 клик%0A';
            $tMsg  .= 'ID заказа: <b>' . $orderId . '</b>%0A'; // ID заказа
            $tMsg  .= $tMsgORDER_LIST; // список товаров
            //$tMsg  .= 'Наименование доставки: <b>—</b>%0A';
            //$tMsg  .= 'Адрес доставки: <b>—</b>%0A';
            //$tMsg  .= 'Способ оплаты: <b>—</b>%0A';
            $tMsg  .= 'Стоимость товаров: <b>' . $basketPrice . ' руб.</b>%0A'; // стоимость товаров
            //$tMsg  .= 'Стоимость доставки: <b>—</b>%0A';
            $tMsg  .= 'Итоговая стоимость заказа: <b>' . $orderPrice . ' руб.</b>%0A'; // итоговая стоимость (с учетом скидки 10%)
            //echo "Заказ успешно создан. ID заказа: " . $orderId . "<br><br>";

            /*
            echo "<pre>";
            echo urldecode(str_replace('%0A', "\n", $tMsg));
            echo "</pre>";
            */

            //Настройки для телеграма
            $token = "";
            $chat_id = "8";
            $sendToTelegram = fopen('https://api.telegram.org/bot' . $token . '/sendMessage?chat_id=' . $chat_id . '&parse_mode=HTML&text=' . $tMsg, 'r');
        } else {
            echo "Ошибка при создании заказа";
        }
    }
}
