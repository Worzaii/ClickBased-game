<?php

define("BASEPATH", true);
include '../system/config.php';
include '../inc/functions.php';
header('Content-type: application/json');

$str = ['string' => feil('Error: Not overwritten!'), 'state' => 0, 'act' => 0];
$ip = (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) ? $_SERVER['HTTP_X_FORWARDED_FOR'] . $_SERVER['REMOTE_ADDR']
    : $_SERVER['REMOTE_ADDR'];
$domain = $_SERVER['SERVER_NAME'];
if (!(isset($_GET['login']) ||
    isset($_GET['getaccess']) ||
    isset($_GET['brukerreg']) ||
    isset($_GET['forgotpassword']) ||
    isset($_GET['resetpassword']))) {
    die(json_encode($str)); /* Saving some time, hopefully */
}
include_once '../inc/pdoinc.php';
if (isset($_GET['login'])) {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        if (strlen($_POST['username']) === 0 || strlen($_POST['password']) === 0) {
            $str['string'] = feil('No information provided!');
        } else {
            $us = $_POST['username'];
            $pa = $_POST['password'];
            $st = $db->prepare("SELECT count(*) FROM `users` WHERE `user` = ?");
            $st->execute([$us]);
            if ($st->fetchColumn() === 1) {
                $st2 = $db->prepare("SELECT id, pass, user, health FROM `users` WHERE `user` = ?");
                $st2->execute([$us]);
                $uid = $st2->fetchObject();
                if (password_verify($pa, $uid->pass) && $uid->health > 0) {
                    $_SESSION['sessionzar'] = [
                        $uid->user,
                        $uid->pass,
                        safegen($uid->user, $uid->pass)
                    ];
                    $st3 = $db->prepare("insert into sessions(uid, user_agent, user_ip, timestamp) " .
                        "VALUES (?, ?, ? ,UNIX_TIMESTAMP())");
                    $st3->execute([$uid->id, $_SERVER["HTTP_USER_AGENT"], ip2long($ip)]);

                    $st4 = $db->prepare("UPDATE `users` SET `lastactive` = UNIX_TIMESTAMP()," .
                        "`ip` = ?, `hostname` = ? where `id` = ? AND `pass` = ?");
                    $st4->execute([$ip, gethostbyaddr($ip), $uid->id, $uid->pass]);

                    $str = [
                        'string' => lykket('Success! Redirecting to news...!'),
                        'state' => 1,
                        'href' => PROTOCOL . $domain . '/news.php'
                    ];
                } else {
                    $str['string'] = feil('Wrong password!');
                }
            } else {
                $str['string'] = feil('Account does not exist!');
            }
        }
    } else {
        $str['string'] = info('No data sent!');
    }
}
if (isset($_GET['getaccess'])) {
    include_once '../inc/pdoinc.php';
    $m = $_POST['email'];
    if (!filter_var($m, FILTER_VALIDATE_EMAIL)) {
        $str['string'] = feil('E-postadressen ikke godkjent! Prøv igjen!');
    } else {
        $res = $db->query("SELECT COUNT(*) as numrows FROM `invsjekk` WHERE `ip` = '" . $_SERVER['REMOTE_ADDR'] . "'
        AND `used` = '0' AND `timestamp` > '" . time() . "'");
        if ($res->fetchColumn() == 0) {
            $subject = 'Register';
            $randomseed = rand();
            $ins = $db->prepare("INSERT INTO `invsjekk`(`mail`,timestamp,`ip`,`code`)
VALUES(?,(UNIX_TIMESTAMP() + 600),?,?)");
            if ($ins->execute([$m, $ip, $randomseed])) {
                $url = PROTOCOL . DOMAIN_NAME . '/registermail.php?code=' . $randomseed . '&mail=' . urlencode($m);
                $message = "
                    <html lang=\"no\">
                    <head>
                    <title>Register</title>
                    </head>
                    <body>
                    <h1>Request to register your account</h1>
                    <p><a href=\"{$url}\">{$url}</a></p>
                    </body>
                    </html>
                    ";
                $headers = 'MIME-Version: 1.0' . "\r\n" . 'Content-type: text/html; charset=UTF-8' . "\r\n";
                $headers .= 'To: ' . $m . ' <' . $m . '>' . "\r\n";
                $headers .= 'From: ' . NAVN_DOMENE . ' <noreply@' . MAIL_SENDER . '>' . "\r\n";
                if (mail($m, $subject, $message, $headers)) {
                    $str['string'] = lykket('An email has been sent to ' . htmlentities($m) . '
                from noreply@' . MAIL_SENDER . '!
                Check your inbox, and spam-mail to see if you\'ve received the mail.');
                    $str['res'] = 1;
                } else {
                    $str['string'] = feil('Couldn\'t send email, developer needs to check logs!');
                }
            }
        } else {
            $f = $db->fetch_object();
            $left = $f->time - time();
            $str['string'] = feil('There\'s a limiter to resending code for ' . $f->mail . '.
            You can try again in ' . $left . ' seconds.');
        }
    }
}
if (isset($_GET['brukerreg'])) {
    include_once '../inc/pdoinc.php';
    $u = $_POST['user'];
    $p = $_POST['pass'];
    $m = $_POST['mail'];
    $c = $_POST['code'];
    $v = $_POST['vervetav'];
    $check = $db->prepare("SELECT count(*) FROM `users` WHERE `user` = ?");
    $check->execute([$u]);
    if ($check->fetchColumn() != 1) {
        /* No users go by that name, continuing... */
        if (!preg_match("/^[a-z]+[\w._-]*$/i", $u) || (strlen($u) <= 3 || strlen($u) >= 21) || (strlen($p) < 8)) {
            $str['string'] = feil('Username invalid! Requirements:<br>
Letters between a-z(insensitive), _(underscore) allowed.
Length: 4-20.
Password needs to be at least 8 in length.');
            if (!preg_match("/^[a-z]+[\w._-]*$/i", $u)) {
                $str['string'] .= '<p>Username invalid!</p>';
            }
            if (strlen($u) <= 3 || strlen($u) >= 21) {
                $str['string'] .= '<p>Username length must match length of 4-20! You\'ve entered: ' . strlen($u) . '</p>';
            }
            if (strlen($p) < 8) {
                $str['string'] .= '<p>Password too short, it must be at least 8 in length, you had ' . strlen($p) . '</p>';
            }
        } else {
            $s = $db->prepare("SELECT count(*) FROM `invsjekk` WHERE `code` = ? AND `mail` = ? AND `used` = '0'");
            $s->execute([$c, $m]);
            if ($s->fetchColumn() == 1) {
                $s2 = $db->prepare("SELECT * FROM `invsjekk` WHERE `code` = ? AND `mail` = ? AND `used` = '0'");
                $s2->execute([$c, $m]);
                $vervet = 0;
                if (strlen($v) >= 1) {
                    $r = $db->prepare("SELECT count(*) FROM `users` WHERE `id` = ?");
                    $r->execute([$v]);

                    if ($r->fetchColumn() == 1) {
                        $r = $db->prepare("SELECT id FROM `users` WHERE `id` = ?");
                        $r->execute([$v]);
                        $vervet = $r->fetchColumn();
                    } else {
                        $error = 1;
                    }
                }
                if (isset($error) && $error === 1) {
                    $str['string'] = feil('Referral invalid! Try again or leave empty.');
                } else {
                    $password = password_hash($p, PASSWORD_BCRYPT);
                    $newuser = $db->prepare("INSERT INTO `users`(`user`,`pass`,`mail`,`regip`,`reghostname`,
                    regstamp,`lastactive`)
                    VALUES(?,?,?,?,?,UNIX_TIMESTAMP(),'0')");
                    $newuser->execute([
                        $u,
                        $password,
                        $m,
                        $ip,
                        gethostbyaddr($ip)
                    ]);
                    if ($newuser->rowCount() == 1) {
                        $str['string'] = lykket('Account creation successful! You can log in here: <a href="' . PROTOCOL . DOMAIN_NAME . '/">Login here</a>');
                        $str['res'] = 1;
                        $inv = $db->prepare("UPDATE `invsjekk` SET `used` = '1' WHERE `mail` = ? AND `code` = ?");
                        $inv->execute([
                            $m,
                            $c
                        ]);
                        if ($inv->rowCount() == 0) {
                            error_log("ERROR! Couldn't update invsjekk! Error?\n" .
                                var_export($inv->errorInfo(), true));
                        }
                    } else {
                        $str['string'] = feil('Account couldn\'t be created, please reach out to developer! Logs should show the reason');
                    }
                }
            } else {
                $str['string'] = feil('Code invalid, expired or used. Please request a new registration link by email.');
            }
        }
    } else {
        $str['string'] = feil('Username taken, try a different username.');
    }
}

if (isset($_GET['forgotpassword'])) {
    $user = $_POST['user'];
    $mail = $_POST['mail'];
    if (strlen($user) >= 4 && strlen($user) <= 20 && filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        include_once '../inc/pdoinc.php';
        $fp = $db->prepare("SELECT count(*) FROM `users` WHERE `user` = ? AND `mail` = ? AND `health` > '0'");
        $fp->execute([
            $user,
            $mail
        ]);
        if ($fp->fetchColumn() == 1) {
            $fp2 = $db->prepare("SELECT mail,user,id FROM `users` WHERE `user` = ? AND `mail` = ? AND `health` > '0'");
            $fp2->execute([
                $user,
                $mail
            ]);
            $i = $fp2->fetchObject();
            $to = $i->mail;
            $head = 'Nytt passord';
            $resgen = rand(1000010, 9999999);
            $db->query("INSERT INTO `resetpasset`(`uid`,`resgen`,`timestamp`)
 VALUES('{$i->id}','$resgen',UNIX_TIMESTAMP())");
            $message = '
      <html>
      <head>
      <title>Password reset</title>
      </head>
      <body>
      <h1>Password reset request</h1>
      <div style="width:95%;border-bottom:2px dotted #3e3e3e; margin: 0 auto;"></div>
      <p>The following IP has requested a password reset: <i>' . $_SERVER['REMOTE_ADDR'] . '</i> for the account:  <b>' . $i->user . '</b><br>
      If this was you, enter this link to set a new password:<br>
      <a href="' . PROTOCOL . $domain . '/resetpass.php?id=' . $i->id . '&resgen=' . $resgen . '">
      ' . PROTOCOL . $domain . '/resetpass.php?id=' . $i->id . '&resgen=' . $resgen . '</a><br>
      If you did not request a password reset, it is recommended that you ignore this email.
It is also possible that someone has control over your email and is trying to
access your account through your email! Please consider updating your password on both
        ' . $domain . ' and any other possibly affected services.</p>
      </body>
      </html>
      ';
            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
            $headers .= 'To: ' . $i->user . ' <' . $i->mail . '>' . "\r\n";
            $headers .= 'From: ' . MAIL_SENDER . ' <' . SUPPORT_EMAIL . '>' . "\r\n";
            if (mail($to, $head, $message, $headers)) {
                $str['string'] = lykket('An email has been sent to the email address registered with the user. Check your inbox/spam.');
            } else {
                $str['string'] = feil('The mail could not be sent. Please reach out to developer for assistance in managing your account.');
            }
        } else {
            $str['string'] = feil('No users were found with the information provided, check that you have typed it correctly!');
        }
    } else {
        $str['string'] = feil('No information was entered, check that you entered something in the fields!');
    }
}
if (isset($_GET['resetpassword'])) {
    $p1 = $_POST['p1'];
    $p2 = $_POST['p2'];
    $uid = $_POST['uid'];
    $resgen = $_POST['resgen'];
    $ip = (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) ?
        $_SERVER['HTTP_X_FORWARDED_FOR'] . ' | ' . $_SERVER['REMOTE_ADDR'] : $_SERVER['REMOTE_ADDR'];
    if (strlen($p1) >= 4 && ($p1 == $p2) && is_numeric($uid)) {
        include_once '../inc/pdoinc.php';
        $uid = $_POST['uid'];
        $pass = password_hash($p1, PASSWORD_BCRYPT);
        $s = $db->prepare("SELECT count(*) FROM `resetpasset` WHERE `uid` = ? AND resgen = ? AND `used` = '0'
                              AND (`timestamp` + 3600) > UNIX_TIMESTAMP() ORDER BY `id` DESC LIMIT 1");
        $s->execute([
            $uid, $resgen
        ]);
        if ($s->fetchColumn() == 1) {
            /**
             * Reset code found, continuing to update user password
             */
            $f = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `id` = ? LIMIT 1");
            $f->execute([$uid]);
            if ($f->fetchColumn() == 1) {
                $f3 = $db->prepare("UPDATE `users` SET `pass` = ? WHERE
                     `id` = ? LIMIT 1");
                $f3->execute([
                    $pass,
                    $uid
                ]);
                if ($f3->rowCount() == 1) {
                    $str['string'] = lykket('Your password has been changed! <br>
You can now log in to the login page with your new password!');
                    $str['res'] = 1;
                    $respw = $db->prepare("UPDATE `resetpasset` SET `used` = '1'
WHERE `uid` = ? AND resgen = ? AND `used` = '0' ORDER BY `id` DESC LIMIT 1");
                    $respw->execute([$uid, $resgen]);
                    if ($respw->rowCount() == 1) {
                        $str['string'] = lykket('Password updated! ' .
                            'You can now log in to the login page with your new password!');
                    } else {
                        $str['string'] = feil('Couldn\t update the password, please contact the developer.');
                    }
                } else {
                    $str['string'] = feil('Could not update password!
2 possibilities are:<br>You tried to use the same password<br>There was an error in the database query!
<br>Send an email to ' . SUPPORT_EMAIL . ' if the problem persists!');
                }
            } else {
                $str['string'] = feil('Account doesn\'t exist!');
            }
        } else {
            $str['string'] = feil('This code is no longer available.');
        }
    } else {
        $str['string'] = feil('Your password must be 8 characters or longer, and be the same in both fields below! ' .
            'It is also possible that the wrong uid was posted.');
    }
}
print(json_encode($str));
