<?php
declare(strict_types=1);
$to = 'john@nglabstudio.com';
$subject = 'Заявка с сайта alextours.work';
$fields = [
    'Email' => 'Email',
    'Name' => 'Имя',
    'Phone' => 'Телефон',
    'Телеграмм' => 'Телеграм',
];
$lines = [];
foreach ($fields as $key => $label) {
    if (!empty($_POST[$key])) {
        $lines[] = $label . ': ' . trim(strip_tags((string)$_POST[$key]));
    }
}
$body = implode("\n", $lines) . "\n\n--\nОтправлено с https://alextours.work/";
$headers = "From: no-reply@alextours.work\r\nContent-Type: text/plain; charset=UTF-8\r\n";
if ($lines) {
    @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}
$lang = (!empty($_POST['lang']) && $_POST['lang'] === 'uk') ? 'uk' : 'ru';
$back = $lang === 'uk' ? '/ukr' : '/';
header('Location: ' . $back . '?sent=1');
exit;
