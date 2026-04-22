<?php
class Kendaraan {
    final public function mesin() {
        echo "Mesin standar";
    }
}

class Mobil extends Kendaraan {}

$mobil = new Mobil();
$mobil->mesin();
?>
