<?php
declare(strict_types=1); session_start();
define('DB_HOST',getenv('DB_HOST')?:'localhost'); define('DB_NAME',getenv('DB_NAME')?:'convention_connect'); define('DB_USER',getenv('DB_USER')?:'root'); define('DB_PASS',getenv('DB_PASS')?:''); define('BASE_URL',getenv('BASE_URL')?:'/convention_connect');
function db():PDO{static $pdo=null;if($pdo instanceof PDO)return $pdo;$dsn='mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';$pdo=new PDO($dsn,DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);return $pdo;}
function e(?string $value):string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}
function redirect(string $path):never{header('Location: '.BASE_URL.'/'.ltrim($path,'/'));exit;}
function current_user():?array{return $_SESSION['user']??null;}
function require_login():void{if(!current_user())redirect('login.php');}
function require_role(string ...$roles):void{require_login();if(!in_array(current_user()['role'],$roles,true)){http_response_code(403);exit('Access denied.');}}
function csrf_token():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function verify_csrf():void{if($_SERVER['REQUEST_METHOD']==='POST'){$sent=$_POST['csrf']??'';if(!hash_equals($_SESSION['csrf']??'',$sent)){http_response_code(419);exit('Invalid form token. Please go back and try again.');}}}
function flash(string $message,string $type='success'):void{$_SESSION['flash']=['message'=>$message,'type'=>$type];}
function show_flash():void{if(!empty($_SESSION['flash'])){$f=$_SESSION['flash'];echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';unset($_SESSION['flash']);}}
function money($amount):string{return '₹'.number_format((float)$amount,2);}
function upload_image(array $file):?string{if(($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return null;if($file['error']!==UPLOAD_ERR_OK)throw new RuntimeException('Image upload failed.');if($file['size']>4*1024*1024)throw new RuntimeException('Image must be smaller than 4 MB.');$finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($file['tmp_name']);$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];if(!isset($allowed[$mime]))throw new RuntimeException('Only JPG, PNG, and WEBP images are allowed.');$name=bin2hex(random_bytes(16)).'.'.$allowed[$mime];$dir=dirname(__DIR__).'/uploads';if(!is_dir($dir))mkdir($dir,0755,true);if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$name))throw new RuntimeException('Could not save uploaded image.');return $name;}
function image_url(?string $name):string{return $name?BASE_URL.'/uploads/'.rawurlencode($name):BASE_URL.'/assets/venue-placeholder.svg';}