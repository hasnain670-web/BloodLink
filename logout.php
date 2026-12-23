<?php
require __DIR__.'/includes/init.php';
if(!isPost()) { http_response_code(405); header('Allow: POST'); exit('Method not allowed.'); }
checkCsrf();
$_SESSION=[];
$p=session_get_cookie_params();
setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);
session_destroy();
redirect('index.php');
