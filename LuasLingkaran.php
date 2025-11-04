<?php

class LuasLingkaran {

    public const phi = 3.14;
    public int $jari;

    public function tampil($nama = 'ban') {
        $rumus = LuasLingkaran::phi * $this->jari * $this->jari;
        echo "Lingkaran {$nama} hasilnya adalah: {$rumus}";
    }

    public static function testing() { 
        echo "<br/>";
        echo "ini dari static";
    }
}

$Lingkaran = new LuasLingkaran();
$Lingkaran->jari = 7;
$Lingkaran-> tampil('roda'); //panggil method
LuasLingkaran::testing();