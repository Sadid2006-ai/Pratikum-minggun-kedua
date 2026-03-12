<?php
function cetak($arr): void {

for( $x = 0; $x < count(value: $arr); $x++){
    echo "Nama : $arr[$x]\n";
}
}

$nama = array("Andi","Budi","Cecep");
cetak(arr:  $nama);
echo"Setelah Update \n";
$nama[2] = "Zaim";
cetak(arr : $nama);
?>