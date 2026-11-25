<?php
$dictionary=array(
'ZWAVE_JS_UI_ENDPOINT'=>'API endpoint',
'ZWAVE_JS_UI_METHOD'=>'HTTP method',
'ZWAVE_JS_UI_TOKEN'=>'Access token',
'ZWAVE_JS_UI_REGION'=>'Region / route',
'ZWAVE_JS_UI_TRACKING'=>'Tracking number',
'ZWAVE_JS_UI_PAYLOAD'=>'POST payload template',
'ZWAVE_JS_UI_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'ZWAVE_JS_UI_LAST'=>'Last result'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}