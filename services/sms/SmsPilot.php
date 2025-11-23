<?php

namespace app\services\sms;

use Yii;

class SmsPilot
{
    PRIVATE CONST API_URL = 'https://smspilot.ru/';
    public function send($phone, $text, $sender = 'INFORM'): void
    {
        $url = self::API_URL . 'api.php?';

        $params = [
            'send' => urlencode($text),
            'to' => urlencode($phone),
            'from' => $sender,
            'apikey' => Yii::$app->params['smsPilotApiKey'],
            'format' => 'json'
        ];

        $url .= http_build_query($params);

        // Сохранил ответ в переменную для дальнейшей бизнес логики,
        // но лучше переписать на Guzzle или CUrl
        $result = file_get_contents($url);

        // Надо будет написать какой-то лог и вообще желательно сделать какой-то пул очередей,
        // чтоб при сохранении не висела отправка
    }
}
