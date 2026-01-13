<?php
    // array => kumpulan data, tipe datanya bisa beda"
    // cara buat array
    $array_1 = array(1,2,3,"a","b","c");
    $array_2 = [4,5,6,"d","e","f"];

    $names = ["rei", "iwan", "dimas", "dewi"];

    //cara menampilkan
    print_r($names);
    echo "<br>";
    print_r($names[2]);
    echo "<br>==========<br>";

    foreach($names as $n) {
        echo $n."<br>";
    }

     $numbers = [10, 5, 30, 20, 5];
     $sum = array_sum($numbers);
     $banyak_data = count($numbers);
     $average = $sum/$banyak_data ;
     echo $average;

     //asosiatif array => kumpulan data, tipe data bisa berbeda-beda
     // cara buat asosiatif array

     $siswa = [
        "nama" => "Ben",
        "kelas" => 8,
        "sekolah" => "Jakarta"
     ];
     //cara menampilkan
     echo $siswa["nama"];

    // membuat array asosiatif
    $artikel = [
        "judul" => "Belajar Pemrograman PHP",
        "penulis" => "petanikode",
        "view" => 128
    ];  

    echo "<h2>" .$artikel["judul"]."</h2>";
    echo "<h4>" .$artikel["penulis"]."</h4>";
    echo "<p>" .$artikel["view"]."</p>";

// membuat array 2 dimensi yang berisi array asosiatif
$artikels = [
    [
        "judul" => "Belajar PHP & MySQL untuk Pemula",
        "penulis" => "petanikode"
    ],
    [
        "judul" => "Tutorial PHP dari Nol hingga Mahir",
        "penulis" => "petanikode"
    ],
    [
        "judul" => "Membuat Aplikasi Web dengan PHP",
        "penulis" => "petanikode"
    ]
    ];

    // menampilkan array
    foreach($artikels as $blog){
        echo "<h2>".$blog["judul"]."</h2>";
        echo "<p>".$blog["penulis"]."<p>";
        echo "<hr>";
}

?>