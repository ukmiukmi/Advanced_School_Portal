<?php
function base_path(string $path = ''): string { return dirname(__DIR__, 2) . ($path ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : ''); }
function env(string $key, mixed $default = null): mixed { static $vars=null; if($vars===null){$vars=[];$file=base_path('.env'); if(is_file($file)){foreach(file($file, FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $line){$line=trim($line); if($line===''||str_starts_with($line,'#')||!str_contains($line,'=')) continue; [$k,$v]=explode('=',$line,2); $vars[trim($k)]=trim($v," \t\n\r\0\x0B\"'");}}} return $_ENV[$key] ?? getenv($key) ?: ($vars[$key] ?? $default); }
function config(string $key, mixed $default = null): mixed { static $config=[]; [$file,$item]=array_pad(explode('.',$key,2),2,null); if(!isset($config[$file])){$path=base_path("config/$file.php"); $config[$file]=is_file($path)?require $path:[];} return $item===null?$config[$file]:($config[$file][$item]??$default); }
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: '.$path, true, 302); exit; }
function old(string $key, mixed $default=''): mixed { return $_SESSION['_old'][$key] ?? $default; }
