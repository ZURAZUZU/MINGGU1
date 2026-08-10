<?php


function cekStatusDewasa($umur){
    if (filter_var($umur, FILTER_VALIDATE_INT) != false){
        if ($umur >= 18) {
            echo "Anda dewasa" . PHP_EOL;
        }else {
            echo "Anda belum dewasa" . PHP_EOL;
        }
    }else {
        echo "Input error!!" . PHP_EOL;
    }
}

cekStatusDewasa(11);
cekStatusDewasa("delapan belas");
cekStatusDewasa(19);


