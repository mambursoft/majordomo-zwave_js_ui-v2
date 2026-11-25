<?php
$dictionary=array(
'ZWAVE_JS_UI_ENDPOINT'=>'Адреса API',
'ZWAVE_JS_UI_METHOD'=>'HTTP-метод',
'ZWAVE_JS_UI_TOKEN'=>'Токен доступу',
'ZWAVE_JS_UI_REGION'=>'Регіон / маршрут',
'ZWAVE_JS_UI_TRACKING'=>'Номер відправлення',
'ZWAVE_JS_UI_PAYLOAD'=>'Шаблон POST-запиту',
'ZWAVE_JS_UI_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'ZWAVE_JS_UI_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}