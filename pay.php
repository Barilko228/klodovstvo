<?php
/* Онлайн-оплаты на сайте нет: покупка идёт через личку Димы в Telegram.
   Файл оставлен, чтобы старые ссылки на оплату вели туда же. */
$links = [
  '1' => 'https://t.me/dimasterrr?text=%D0%94%D0%B8%D0%BC%D0%B0%2C%20%D0%BF%D1%80%D0%B8%D0%B2%D0%B5%D1%82%21%20%D0%A5%D0%BE%D1%87%D1%83%20%D0%BD%D0%B0%20%D0%BA%D1%83%D1%80%D1%81%20%C2%AB%D0%9A%D0%BB%D0%BE%D0%B4%D0%BE%D0%B2%D1%81%D1%82%D0%B2%D0%BE%C2%BB%2C%20%D1%82%D0%B0%D1%80%D0%B8%D1%84%20%C2%AB%D0%A3%D1%87%D0%B5%D0%BD%D0%B8%D0%BA%C2%BB%20%D0%B7%D0%B0%202%20490%20%E2%82%BD.%20%D0%9A%D0%B0%D0%BA%20%D0%BE%D0%BF%D0%BB%D0%B0%D1%82%D0%B8%D1%82%D1%8C%3F',
  '2' => 'https://t.me/dimasterrr?text=%D0%94%D0%B8%D0%BC%D0%B0%2C%20%D0%BF%D1%80%D0%B8%D0%B2%D0%B5%D1%82%21%20%D0%A5%D0%BE%D1%87%D1%83%20%D0%BD%D0%B0%20%D0%BA%D1%83%D1%80%D1%81%20%C2%AB%D0%9A%D0%BB%D0%BE%D0%B4%D0%BE%D0%B2%D1%81%D1%82%D0%B2%D0%BE%C2%BB%2C%20%D1%82%D0%B0%D1%80%D0%B8%D1%84%20%C2%AB%D0%9A%D0%BB%D0%BE%D0%B4%D1%83%D0%BD%C2%BB%20%D0%B7%D0%B0%204%20990%20%E2%82%BD.%20%D0%9A%D0%B0%D0%BA%20%D0%BE%D0%BF%D0%BB%D0%B0%D1%82%D0%B8%D1%82%D1%8C%3F',
];
$t = (string)($_GET['t'] ?? $_POST['t'] ?? '');
header('Cache-Control: no-store');
header('Location: ' . ($links[$t] ?? 'https://t.me/dimasterrr?text=%D0%94%D0%B8%D0%BC%D0%B0%2C%20%D0%BF%D1%80%D0%B8%D0%B2%D0%B5%D1%82%21%20%D0%A5%D0%BE%D1%87%D1%83%20%D0%BD%D0%B0%20%D0%BA%D1%83%D1%80%D1%81%20%C2%AB%D0%9A%D0%BB%D0%BE%D0%B4%D0%BE%D0%B2%D1%81%D1%82%D0%B2%D0%BE%C2%BB.%20%D0%9A%D0%B0%D0%BA%20%D0%BE%D0%BF%D0%BB%D0%B0%D1%82%D0%B8%D1%82%D1%8C%3F'), true, 302);
exit;
