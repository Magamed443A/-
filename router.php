<?php

if (preg_match('/\.(:png|jpg|jpeg|gif)$/', $_SERVER["REQUEST_URI"])) {
    return false;
    # code...
}else{
    echo "<p>Добро пожаловать в PHP</P>";
}

$today = getdate();
print_r($today);
?>