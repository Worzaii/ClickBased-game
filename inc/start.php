<!DOCTYPE html>
<html lang="no">
<head>
    <link rel="stylesheet"
          type="text/css"
          href="css/style.css">
    <link rel="shortcut icon"
          href="./favicon.ico">
    <meta http-equiv="content-type"
          content="text/html; charset=UTF-8">
    <title><?=$title;?></title>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/teller.js"></script>
</head>
<body>
<section class="newsection"></section>
<div id="navbar_top">
    <div class="content">
        <nav>
            <ul>
                <li><a href="profil.php?id=<?=$obj->id;?>">Profile</a></li>
                <li><a href="innboks.php">Inbox</a></li>
                <li><a href="nyheter.php">News</a></li>
                <!--<li><a href="fengsel.php">Jail<?=$anyjail;?></a></li>
                <li><a href="bj.php">BlackJack</a></li>-->
                <li><a href="online.php">Players online (<?=$late_online;?>)</a></li>
            </ul>
        </nav>
    </div>
</div>
<div id="information">
    <p>Game has been updated, press CTRL + F5</p>
</div>
<?=$chat;?>
<noscript><p>Please enable JavaScript to improve your gaming experience.</p>
</noscript>
<section class="over_wrapper">
    <div class="wrapper">
        <div id="content">
            <div id="shadow">
            </div>
            <div id="leftmenu">
