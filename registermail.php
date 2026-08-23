<?php
define("BASEPATH", true);
require_once('system/config.php');
include "./inc/database.php";
$disa1 = null;
$disa2 = null;
$s = $db->prepare("SELECT count(*) FROM `invsjekk` WHERE `code` = ?
AND `mail` = ? AND `used` = '0' AND `timestamp` > UNIX_TIMESTAMP()");
if ($s->execute([$_GET['code'], $_GET['mail']])) {
    if ($s->fetchColumn() == 1) {
        $s2 = $db->prepare("SELECT * FROM `invsjekk` WHERE `code` = ?
AND `mail` = ? AND `used` = '0' AND `timestamp` > UNIX_TIMESTAMP()");
        $s2->execute([$_GET['code'], $_GET['mail']]);
        $f = $s2->fetchObject();
        $mail = $f->mail;
        $code = $f->code;
        $disa1 = "";
        $disa2 = "";
    } else {
        $mail = "Link not approved!";
        $code = "Link not approved!";
        $disa1 = " disabled";
        $disa2 = " disabled";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Mafia-no Registration</title>
    <meta http-equiv="content-type" content="text/html;charset=UTF-8">
    <meta name="description" content="<?php echo DESC ?>">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <link type="text/css" rel="stylesheet" href="css/login.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js" integrity="sha512-8LENNbXmzI/Gbj+OwXmqR6V4QaUAw0/porPzy1+dQoJqC0JPHedWoe0DDOTL2uHA5XXJyIsPtiMHH86pVlay6A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="js/handler.js" type="text/javascript"></script>
</head>
<body>
<header>
    <div id="header">
    </div>
</header>
<section>
    <div class="wrapper">
        <div id="shadow"></div>
        <div id="information">
            <p>Register today! :)</p>
        </div>
        <div id="content" style="margin-top: 20px;">
            <p><a href="/">Back to login!</a></p>
            <div id="reg">
                <h2>Register</h2>
                <div id="ressu"></div>
                <form class="loginform" id="registerform" action="handlers/handler.php?brukerreg">
                    <input type="email" class="text" name="mail" placeholder="Email" readonly
                           value="<?php echo $mail ?>"><br>
                    <input type="text" class="text" name="code" placeholder="Code" readonly
                           value="<?php echo $code ?>"><br>
                    <input type="text" class="text" name="vervetav"
                           placeholder="Who referred you?"
                           tabindex="1"><br>
                    <input type="text" class="text" name="user"<?php echo $disa1 ?>
                           placeholder="Username" tabindex="2"><br>
                    <input type="password" class="text" name="pass"<?php echo $disa2 ?>
                           placeholder="Password" tabindex="3"><br>
                    <input type="submit" value="Register" tabindex="4" class="button">
                </form>
            </div>
        </div>
    </div>
</section>
<?php include "inc/footer.php"; ?>
</body>
</html>
