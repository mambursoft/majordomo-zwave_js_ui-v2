<?php
$dictionary=array(
'ZWAVE_JS_UI_ENDPOINT'=>'Адрес API',
'ZWAVE_JS_UI_METHOD'=>'HTTP-метод',
'ZWAVE_JS_UI_TOKEN'=>'Токен доступа',
'ZWAVE_JS_UI_REGION'=>'Регион / маршрут',
'ZWAVE_JS_UI_TRACKING'=>'Номер отправления',
'ZWAVE_JS_UI_PAYLOAD'=>'Шаблон POST-запроса',
'ZWAVE_JS_UI_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'ZWAVE_JS_UI_LAST'=>'Последний результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}