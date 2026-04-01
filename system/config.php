<?php

if (isset($_SERVER['HTTPS']) &&
    ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1) ||
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
    $protocol = 'https://';
} else {
    $protocol = 'http://';
}

define("PROTOCOL", $protocol);
if (!defined('BASEPATH')) {
    die('No direct access to config file. ');
}
if (isset($_SERVER["DEV"]) && $_SERVER["DEV"] == 1) {
    /**
     * Fetches config variables, or set default admin autofill.
     */
    define("DEV_USERNAME", $_SERVER['DEV_USERNAME'] ?? "admin");
    define("DEV_PASSWORD", $_SERVER['DEV_PASSWORD'] ?? "admin");
}
function SqlLog($query): void
{
    if (defined("LOCALWRITE")) {
        $file = LOCALWRITE;
    } else {
        $file = "/var/www/html/logs/sql.log";
    }
    $f = fopen($file, "a+");
    fwrite($f, date("[d-M-Y H:i:s e] ") . $query . "\n");
    fclose($f);
}

function safegen($u, $p): string
{
    $ua = $_SERVER["HTTP_USER_AGENT"];
    #$l = $_SERVER["HTTP_ACCEPT_LANGUAGE"];
    $i = isset($_SERVER["HTTP_X_FORWARDED_FOR"]) ? $_SERVER["HTTP_X_FORWARDED_FOR"] : null;
    return crypt($u . $p . $ua . $i, '$6$rounds=5000$' . CodeGen(16));
}

function CodeGen($length = 12): string
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $string = null;
    for ($p = 0; $p < $length; $p++) {
        $string .= $characters[mt_rand(0, strlen($characters) - 1)];
    }
    return $string;
}

if (empty($_SERVER["SERVER_NAME"])) {
    define('DOMAIN_NAME', "localhost.localdomain");
} else {
    define('DOMAIN_NAME', $_SERVER["SERVER_NAME"]); /* Name is fetched from the nginx configuration*/
}
const NAVN_DOMENE = 'Mafiaspill';
const MAIL_SENDER = 'mafiaspill';
const UTVIKLER = 'Nicholas Arnesen';
const DESC = 'Kommer senere...';
const KEYWORDS = 'clickbased game, game';
const SUPPORT_EMAIL = "support@" . DOMAIN_NAME;
define("FORMATTED_SUPPORT_EMAIL", str_replace([".", "@"], ["[dot]", "[at]"], SUPPORT_EMAIL));
if (php_sapi_name() != "cli") {
    define("WWWPATH", PROTOCOL . $_SERVER["HTTP_HOST"]);
}
$timeout = (60 * (120));

/* Database connection parametres START */
const HOST = "mysql";
const DATABASE = "mafia";
const USERNAME = "mafia";
const PASSWORD = "mafia";
/* Database connection parametres END */

/* Starting session */
if (php_sapi_name() != "cli") {
    session_start();
//    if (isset($_SESSION['HTTP_USER_AGENT'])) {
//        if ($_SESSION['HTTP_USER_AGENT'] !== sha1($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR'])) {
//            error_log("Seems the agent isn't correctly defined. Here's the comparements:");
//            error_log("Session value: '" . $_SESSION['HTTP_USER_AGENT'] . "' and the value it's compared to: ");
//            error_log("Server-value:  '" . $_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR'] . "'");
//            error_log("Removing the information so it can be set anew...");
//            unset($_SESSION['HTTP_USER_AGENT']);
//            error_log("Result of removal: " . ((isset($_SESSION['HTTP_USER_AGENT']) ? "Failed" : "Successful")));
//            header('Location: ' . PROTOCOL . DOMAIN_NAME . '/logout.php?g=8');
//            exit('Cross-network-tilgang avslått!');
//        }
//    } else {
//        $_SESSION['HTTP_USER_AGENT'] = sha1($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']);
//    }
}
