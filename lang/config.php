<?php
// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk mengatur bahasa
function setLanguage($lang) {
    $_SESSION['lang'] = $lang;
}

// Ambil bahasa dari parameter URL atau session
if (isset($_GET['lang'])) {
    setLanguage($_GET['lang']);
}

// Default bahasa Indonesia
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'id';

// Load file bahasa yang sesuai
$lang_file = __DIR__ . '/' . $current_lang . '.php';
if (file_exists($lang_file)) {
    require_once $lang_file;
} else {
    require_once __DIR__ . '/id.php'; // fallback ke Indonesia
}

// Fungsi untuk mendapatkan terjemahan
function t($key) {
    global $lang;
    return isset($lang[$key]) ? $lang[$key] : $key;
}

// Fungsi untuk mendapatkan bahasa aktif
function getCurrentLang() {
    global $current_lang;
    return $current_lang;
}
?>