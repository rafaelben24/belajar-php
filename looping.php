<?php
    //looping

    // for
    // insial; kondisi; incriment/decrement
    for($i = 0; $i < 5; $i++)   {
        echo "angka $i<br>" ;
    }

    // while
    $v = 1;

    while($v <= 10){
        // kode di eksekusi
        echo "$v <br>";
        // increment / decrement
        $v++; 
        // $v = $v + 1
    }

    // forech
    $murid = ["Radit", "Tomo", "Jerome"];

    foreach($murid as $siswa){
        echo $siswa . "<br>";
    }

    