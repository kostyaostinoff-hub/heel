<?php

$imgs = scandir('/var/www/ftp_stamps/site/media/img/stamps/stamp/jokes/');
var_dump($imgs);
foreach($imgs as $img) {
    echo "$img <br><img src='/media/img/stamps/stamp/jokes/$img'><br><br><br>";
}