<?php
include("core.php");
startpage("Company panels");
if (bunker()) {
    $bu = bunker(true);
    $tid = date("H:i:s d.m.Y", $bu);
    echo <<<HTML
    <p class="feil">You are in jail, remaining time: <span id="fengsel">$bu</span><br>You are free: $tid</p>
    <script>
    teller('$bu','bunker',false,'ned');
    </script>
HTML;
} elseif (fengsel()) {
    $fe = fengsel(true);
    $tid = date("H:i:s d.m.Y", $fe);
    echo <<<HTML
    <p class="feil">You are in jail, remaining time: <span id="fengsel">$fe</span><br>You are free: $tid</p>
    <script>
    teller('$fe','bunker',false,'ned');
    </script>
HTML;
} else {
    echo '<h1>Your companies</h1>';
    $config = ["type" => ["1" => "Lottery company", "2" => "Airplane company"]];
    $s = $db->query("SELECT count(*) FROM `firms` ORDER BY `id` ASC");
    /**
     * TODO: Recreate the script with the logic within instead of query. Convert to fully PDO query prepared statements
     */
    if ($s->fetchColumn() >= 1) {
        $s = $db->query("select * from firms order by id asc ");
        if (isset($_POST['allout']) || isset($_POST['overfor'])) {
            if (isset($_POST['allout'])) {
                $id = $db->escape($_POST['id']);
                $in = firma($id);
                $eier = $in[1];
                if ($eier == $obj->id) {
                    /*Er eieren...*/
                    $db->query("UPDATE `users` SET `hand` = (`hand` + " . $in[3] . ") WHERE `id` = '{$eier}' LIMIT 1");
                    $db->query("UPDATE `firms` SET `bank` = '0' WHERE `id` = '$id' LIMIT 1");
                    echo lykket('You withdrew ' . number_format($in[3]) . '$!');
                } else {
                    echo feil('This isn\'t your company!');
                }
            } elseif (isset($_POST['overfor']) && isset($_POST['overfortil'])) {
                $usr = $_POST['overfortil'];
                $id = $db->escape($_POST['id']);
                $u = getUser($usr) == true;
                if ($u) {
                    $uin = getUser($usr, 1);
                    if (is_numeric($uin)) {
                        if ($db->query("UPDATE `firms` SET `uid` = '{$uin}' WHERE `id` = '$id' LIMIT 1")) {
                            echo lykket('Du har overført firmaet ditt til ' . user($uin) . '!');
                            #sysmel($uin,'<b>--Firma</b><br>Du har mottat et firma ifra ' . user($obj->id) . '! Klikk
                            # her for å se ditt panel over firmaene dine: <a href="companies.php">Firmapanel</a>');
                        } else {
                            echo feil('Query error! ' . $db->get_last_error());
                        }
                    }
                } else {
                    echo feil('User doesn\'t exist!');
                }
            }
        }
        while ($a = mysqli_fetch_object($s)) {
            if ($a->Type == 1) {
                /*Lottofirma har ekstra egenskaper*/
                /*Noen variabler for Lotto*/
                $lottoupdate = '<input type="submit" name="changelotto" value="Oppdater Lottoinnstillinger."><br>';
                /*END VARIABLER*/
                $get_settings = $db->query("SELECT * FROM lotteryconfig ORDER BY `id` DESC LIMIT 1");
                if ($db->num_rows() == 1) {
                    $val = $db->fetch_object();
                    $current_value1 = $val->Loddpris;
                    $current_value2 = $val->Tid;
                    $current_value3 = $val->Prosent;
                    $current_value4 = $val->Antlodd;
                } else {
                    $current_value1 = null;
                    $current_value2 = null;
                    $current_value3 = null;
                    $current_value4 = null;
                }
                if (isset($_POST['changelotto']) && (isset($_POST['edit1lotto']) && isset($_POST['edit2lotto']) && isset($_POST['edit3lotto']) && isset($_POST['edit4lotto']))) {
                    /*Endrer verdier om de blir godkjente*/
                    $v1 = $db->escape($_POST['edit1lotto']);
                    $v2 = $db->escape($_POST['edit2lotto']);
                    $v3 = $db->escape($_POST['edit3lotto']);
                    $v4 = $db->escape($_POST['edit4lotto']);
                    if ($v1 == $current_value1 && $v2 == $current_value2 && $v3 == $current_value3 && $v4 == $current_value4) {
                        echo feil('The values are already updated, try changing them before you try saving! =)');
                    } elseif (($v1 >= 10000 && $v1 <= 1000000) && ($v2 >= 10 && $v2 <= 60) && ($v3 >= 5 && $v3 <= 30) && ($v4 >= 100 && $v4 <= 1000)) {
                        if ($db->query("INSERT INTO lotteryconfig(`ticketprice`,`timestamp`,`percentage`,`numticks`) VALUES('$v1','$v2','$v3','$v4')")) {
                            echo lykket('You\'ve updated lottery settings, they will take effect from next round.');
                            $current_value1 = $v1;
                            $current_value2 = $v2;
                            $current_value3 = $v3;
                            $current_value4 = $v4;
                        } else {
                            echo feil('There was an error during update, contact admin.');
                        }
                    } else {
                        if ($v1 >= 10000 && $v1 <= 1000000) {
                            echo warning('The value must be between 10 000 and 1 000 000 per ticket.');
                        }
                        if ($v2 >= 10 && $v2 <= 60) {
                            echo warning('Time must be between 10 and 60 minutes!');
                        }
                        if ($v3 >= 5 && $v3 <= 30) {
                            echo warning('Taxes must be between 5-30% that are taken from the prize pool.');
                        }
                        if ($v4 >= 100 && $v4 <= 1000) {
                            echo warning('Max number of tickets per player must be between 100 and 1 000!');
                        }
                    }
                }
                $ex = '
      <tr>
        <td>Price per ticket:</td><td><input name="edit1lotto" type="number" min="10000" max="1000000" value="' . $current_value1 . '">$<br>Minimum: $10 000 Max: $1 000 000</td>
      </tr>
      <tr>
        <td>Time for each round:</td><td><input name="edit2lotto" type="number" min="10" max="60" value="' . $current_value2 . '"> min<br>Minimum: 10 minutes, max 1 hour (60 minutes)</td>
      </tr>
      <tr>
        <td>Tax taken of prize pool:</td><td><input name="edit3lotto" type="number" min="5" max="30" value="' . $current_value3 . '"> %<br>Min: 5% Max: 30%</td>
      </tr>
      <tr>
        <td>Max ticket per person:</td><td><input name="edit4lotto" type="number" min="100" max="1000" value="' . $current_value4 . '"> tickets<br>Min: 100, max: 1 000 lodd</td>
      </tr>
      ';
                $by = null;
            } else {
                $ex = null;
                $by = "en i " . city($a->By);
                $lottoupdate = null;
            }
            echo '<form method="post" action="">
    <table class="table">
      <thead>
        <tr><th colspan="2">Type: ' . $config['type'][$a->Type] . '&raquo;<span title="Airport name">' . htmlentities($a->Navn) . "</span>" . $by . '</th></tr>
      </thead>
      <tbody>
      <tr>
        <td>Owner</td><td>' . status($a->Eier, 1) . '</td>
      </tr>
      <tr>
        <td>Account:</td><td>' . number_format($a->Konto) . ' kr</td>
      </tr>
      ' . $ex . '
      <tr>
        <th colspan="2">Owner options:</th>
      </tr>
      <tr>
        <td colspan="2">
        ' . $lottoupdate . '
        <input type="submit" name="allout" value="Withdraw all funds!"><br>
        <input type="submit" value="Transfer to another player" name="overfor">
        <input type="text" placeholder="Nick" name="overfortil"></td>
      </tr>
      </tbody>
    </table>
    <input type="hidden" value="' . $a->id . '" name="id">
    </form>';
        }
    } else {
        echo feil('No companies found!');
    }
}
endpage();
