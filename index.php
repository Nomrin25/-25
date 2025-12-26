<?php
session_start();

// セッションカウンタ
if (!isset($_SESSION['count'])) {
    $_SESSION['count'] = 1;
} else {
    $_SESSION['count']++;
}

// クッキーカウンタ
if (!isset($_COOKIE['cookie_count'])) {
    $cookieCount = 1;
} else {
    $cookieCount = $_COOKIE['cookie_count'] + 1;
}
// Cookie の有効期限（1時間）
setcookie('cookie_count', $cookieCount, time() + 3600);
?>

<h1>あなたがこのページを開いたのは <?= $cookieCount ?> 回目です。(クッキー)</h1>
<h1>あなたがこのページを開いたのは <?= $_SESSION['count'] ?> 回目です。(セッション)</h1>
