<?php

if (session_status() !== PHP_SESSION_ACTIVE)
  session_start();
$configFile = dirname(__DIR__) . '/config.php';
if (!file_exists($configFile)) {
  http_response_code(500);
  exit('Configure o arquivo config.php conforme o LEIA-ME.txt.');
}
$config = require $configFile;
try {
  $pdo = new PDO('mysql:host=' . $config['db_host'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4', $config['db_user'], $config['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (Throwable $e) {
  http_response_code(500);
  exit('Não foi possível conectar ao MySQL. Confira o config.php e se o MySQL está ligado.');
}
function e($v)
{
  return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
function user()
{
  return $_SESSION['user'] ?? null;
}
function can_manage()
{
  return user() && in_array(user()['role'], ['admin', 'manager'], true);
}
function is_admin()
{
  return user() && user()['role'] === 'admin';
}
function require_login()
{
  if (!user()) {
    header('Location: login.php');
    exit;
  }
}
function require_manage()
{
  if (!can_manage()) {
    http_response_code(403);
    exit('Acesso negado.');
  }
}
function require_admin()
{
  if (!is_admin()) {
    http_response_code(403);
    exit('Somente o administrador principal pode acessar esta função.');
  }
}
function csrf()
{
  if (empty($_SESSION['csrf']))
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
}
function check_csrf()
{
  if (empty($_SESSION['csrf']) || !is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    http_response_code(419);
    exit('Sessão expirada. Atualize a página e tente novamente.');
  }
}
function money($v)
{
  return 'R$ ' . number_format((float) $v, 2, ',', '.');
}
// As instalações anteriores continuam funcionando até que o administrador salve as opções.
try {
  $settings = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
  foreach (['whatsapp', 'contact_email', 'store_notice'] as $key) {
    if (isset($settings[$key]))
      $config[$key] = $settings[$key];
  }
} catch (PDOException $ex) {
  if ($ex->getCode() !== '42S02')
    throw $ex;
}
