<?php
namespace App\Core;
final class View { public static function render(string $view, array $data=[]): void { extract($data, EXTR_SKIP); $file=base_path('app/Views/'.$view.'.php'); if(!is_file($file)){ http_response_code(500); echo 'View missing'; return; } require $file; unset($_SESSION['_flash'], $_SESSION['_old']); } }
