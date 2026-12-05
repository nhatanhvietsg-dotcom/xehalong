<?php
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if(preg_match('#^/wp-content/database(?:/|$)#',$path)){http_response_code(403);exit;}
if($path!=='/'&&is_file($_SERVER['DOCUMENT_ROOT'].$path))return false;
require $_SERVER['DOCUMENT_ROOT'].'/index.php';
