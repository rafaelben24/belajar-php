<?php

    //membuat function
    function hello() {
        echo "Hello I'm Function <br>";
    }

    function hai() {
        return "Haiii! <br>";
    }

    // cara panggil function
    hello();
    $hai = hai();
    echo $hai;

    // parameter
    function sayHello($nama) {
        return "hello i'm $nama<br>";
    }
                    //argument
    $nama = sayHello("Sinta");
    echo $nama;

    function penjumlahan($a,$b) {
        return $a + $b;
    }

    $tambah = penjumlahan(2,5);
    echo $tambah;


    echo "<br>===============<br>";

    date_default_timezone_set('Asia/Jakarta')
    $currentDate = date('y-m-d');
    $currentTime = date('H:i:s');
    $waktuSekarang = date('Y-m-d H:i:s');

    echo "Tanggal saat ini: " . $waktuSekarang . "<br>";
    echo "Tanggal saat ini: " . $currentDate . "<br>";
    echo "Waktu saat ini: " . $currentTime;

?>