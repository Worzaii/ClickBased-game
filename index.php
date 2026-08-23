<?php

define('BASEPATH', true);
require_once('system/config.php');
if (isset($_SESSION['sessionzar'])) {
    header("Location: /news.php");
} elseif (isset($_SESSION['grunn'])) {
    $grunn = $_SESSION['grunn'];
    unset($_SESSION['grunn']);
} else {
    $grunn = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo NAVN_DOMENE; ?></title>
    <link rel="stylesheet"
          href="css/login.css">
    <meta http-equiv="content-type"
          content="text/html;charset=UTF-8">
    <meta name="description"
          content="<?php echo DESC; ?>">
    <meta name="keywords"
          content="<?php echo KEYWORDS; ?>">
    <meta name="author"
          content="<?php echo UTVIKLER; ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"
            integrity="sha512-8LENNbXmzI/Gbj+OwXmqR6V4QaUAw0/porPzy1+dQoJqC0JPHedWoe0DDOTL2uHA5XXJyIsPtiMHH86pVlay6A=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="js/handler.js"></script>
    <script src="js/tabs.js"></script>
</head>
<body>
<header>
    <div id="header"></div>
</header>
<section>
    <div class="wrapper">
        <div id="shadow"></div>
        <div id="information">
            <p>This is a message to display notifications related to the game.<br> A feature will be included in the
                game to update this in the admin panel at some point.</p>
        </div>
        <div id="content">
            <ul>
                <li><a href="#login">Login</a></li>
                <li><a href="#register">Register</a></li>
                <li><a href="#forgotpassword">Forgot password</a></li>
                <li><a href="#rules">Rules</a></li>
                <li><a href="#info">Information</a></li>
                <li><a href="#kontakt">Contact</a></li>
            </ul>
            <div id="login">
                <h2>Login</h2>
                <?php
                if (isset($grunn)) {
                    echo $grunn;
                }
                ?>
                <div id="loginresult"></div>
                <noscript><p>You must have JavaScript enabled to play!</p></noscript>
                <form class="loginform"
                      name="logininfo"
                      id="loginform"
                      action="handlers/handler.php?login">
                    <fieldset id="loginfield"
                              style="border: 0;">

                        Username: <input autocomplete="username"
                                         class="text"
                                         disabled
                                         name="username"
                                         placeholder="Username"
                                         required
                                         type="text"><br> Password:<input autocomplete="password"
                                                                          class="text"
                                                                          disabled
                                                                          name="password"
                                                                          placeholder="Password"
                                                                          required
                                                                          type="password"><br><br>
                        <input class="button"
                               disabled
                               type="Submit"
                               value="Log in">
                    </fieldset>
                </form>
                <div class="cleanify"></div>
            </div>
            <div id="register">
                <h2>Receive Invitation</h2>
                <div id="registerresult"></div>
                <p>You can only send one email every half hour, so if it doesn't work the first time you must wait a
                    while; make sure you enter the correct email address when requesting the registration link.
                    Alternatively, contact the management at <?php echo FORMATTED_SUPPORT_EMAIL ?></p>
                <form class="loginform"
                      name="reginfo"
                      id="getaccessform"
                      action="handlers/handler.php?getaccess">
                    Email:<input type="email"
                                 autocomplete="username"
                                 class="text"
                                 name="email"
                                 required
                                 placeholder="Email"><br> <input type="Submit"
                                                                 value="Register"
                                                                 class="button">
                </form>
                <div class="cleanify"></div>
            </div>
            <div id="forgotpassword">
                <h2>New password</h2>
                <div id="forgotpasswordresult"></div>
                <form class="loginform"
                      name="passinfo"
                      id="forgotpasswordform"
                      action="handlers/handler.php?forgotpassword">
                    <input type="text"
                           class="text"
                           name="user"
                           placeholder="Username"><br> <input type="text"
                                                              class="text"
                                                              name="mail"
                                                              placeholder="Email"><br> <input type="Submit"
                                                                                              value="Reset password"
                                                                                              class="button">
                </form>
                <div class="cleanify"></div>

            </div>
            <div id="rules">
                <h2>Rules</h2>
                <div class="regler">
                    <div class="wrap">
                        <h3>1. User account</h3>
                        <ol>
                            <li>You are not allowed to use multiple user accounts at the same time. However, if a person
                                plays together with you on the same network, you are required to notify the Management
                                directly via Message. If no one in the management is active, you must wait and report it
                                later. Alternatively, submit it to Support so we can read it later.
                            </li>
                            <li>You are solely responsible for your account; you are not allowed to let others use your
                                account to gain experience for you.
                            </li>
                            <li>You are in no way allowed to use a program/JavaScript or similar to make your account
                                rank up while you are not present. It must always be you who ranks the player, nothing
                                else.
                            </li>
                        </ol>
                        <h3>2. <em title="Chat/Forum/Messages/Support">Communication</em></h3>
                        <ol>
                            <li>Where you can share and write with others, there will be restrictions on what you can
                                write. See below:
                                <ol>
                                    <li>You are not allowed to advertise any websites. Exceptions may occur...
                                    </li>
                                    <li>You must follow Norwegian law; no exceptions will be made.
                                    </li>
                                    <li>You are not allowed to share sexual content.</li>
                                </ol>
                            </li>
                        </ol>
                        <h3>3. Your profile</h3>
                        <ol>
                            <li>You are responsible for what you choose to post on your profile, but it must in no way
                                conflict with Norwegian law. You must also not break the following rules:
                                <ul class="regler">

                                    <li>See &sect;2. Communication</li>
                                </ul>
                            </li>
                        </ol>
                        <h3>4. Errors in the game/lost values?</h3>
                        <ol>
                            <li>You are required to inform the Management if you find errors in the game.
                            </li>
                            <li>If you lose values, it must be reported to the Management. When you report, describe as
                                thoroughly as you can exactly what you did and what you lost. If you do not remember,
                                the Management can try to figure it out for you.
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div id="info">
                <h2>Information</h2>
                <p>When you log in or register with us, certain information will be sent to us.
                    We will receive the following information:<br></p>
                <ol>
                    <li>Browser:</li>
                    <ul class="regler">
                        <li>The browser (Chrome, Firefox, Opera, etc.)</li>
                    </ul>
                    <li>Through use of our website:</li>
                    <ul class="regler">
                        <li>Activity</li>
                        <li>Different IP addresses used are logged</li>
                    </ul>
                </ol>
                <p>We use this information to improve your experience of the game so that we can make the game better
                    for you and everyone else who plays. If you have questions, you can contact us; see this page: <a
                        href="#kontakt"
                        title="Contact page">Contact</a></p>
            </div>
            <div id="kontakt">
                <h2>Contact</h2>
                <h1>Email:</h1>
                <p style="cursor: pointer"
                   title="Click to show mail URL."
                   onclick="this.title = '';
                       this.innerHTML = '<a href=\'mailto:<?php echo SUPPORT_EMAIL; ?>\'><?php echo SUPPORT_EMAIL; ?></a>'"><?php echo FORMATTED_SUPPORT_EMAIL; ?></p>

                <div class="cleanify"></div>
            </div>
        </div>
    </div>
</section>
<?php
include './inc/footer.php';
?>
</body>
</html>
