<?php
include '../../config/koneksi.php';

if (!empty($_GET['prop'])){
    if (ctype_digit($_GET['prop'])) {
        $query = $db->prepare("SELECT * FROM kabupaten WHERE id_prov=:prop ORDER BY nama");
        $query->execute(array(':prop'=>$_GET['prop']));
        echo"<option value=''>Pilih Kota/Kab</option>";
        while($d = $query->fetchObject()){
            echo "<option value='{$d->id_kab}'>{$d->nama}</option>";
        }
    }
}

?>