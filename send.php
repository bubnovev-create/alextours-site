<?php
declare(strict_types=1);
$to = 'john@nglabstudio.com';
$cfgFile = __DIR__ . '/tg_config.php';
$tg = is_file($cfgFile) ? require $cfgFile : null;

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
$lang = (!empty($_POST['lang']) && $_POST['lang'] === 'uk') ? 'uk' : 'ru';

if ($lines) {
    $text = ($lang === 'uk' ? 'Нова заявка' : 'Новая заявка') . " с alextours.work\n\n" . implode("\n", $lines);

    if (is_array($tg) && !empty($tg['token']) && !empty($tg['chat_id'])) {
        $ch = curl_init('https://api.telegram.org/bot' . $tg['token'] . '/sendMessage');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => ['chat_id' => $tg['chat_id'], 'text' => $text],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
        ]);
        curl_exec($ch);
        curl_close($ch);
    }

    $headers = "From: no-reply@alextours.work\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    $subject = $lang === 'uk' ? 'Заявка з сайту alextours.work' : 'Заявка с сайта alextours.work';
    @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $text . "\n\n--\nhttps://alextours.work/", $headers);
}

$back = $lang === 'uk' ? '/ukr' : '/';
header('Location: ' . $back . '?sent=1');
exit;
