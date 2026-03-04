<?php
$filename = 'test.txt';
$text = "Какой-то текст";


if(!file_exists($filename)){
    file_put_contents($filename , $text);
    echo 'Файл создан!';
}else{
    echo "Файл уже существует";
}

// создание пустого файла

fopen('test2.txt' , 'w');

$filename = 'test.txt';

if(file_exists($filename)){
    unlink($filename);
    echo 'Файл удален';
}else{
    echo 'Файл не найден';
}
?>