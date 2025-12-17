<?php
    /*mysql_connect("localhost","root","") or die("Gagal melakukan Koneksi!");
    mysql_select_db("ta_ecommerce") or die("Gagal memilih Database!");

    function autoNumber($id, $table){
        $query     = 'SELECT MAX(RIGHT('.$id.', 4)) as max_id FROM '.$table.' ORDER BY '.$id;
        $result    = mysql_query($query);
        $data      = mysql_fetch_array($result);
        $id_max    = $data['max_id'];
        $sort_num  = (int) substr($id_max, 1, 4);
        $sort_num++;
        $new_code  = sprintf("%04s", $sort_num);
        return $new_code;
    }*/

// koneksi ke mysql
mysql_connect("localhost", "root", "");
mysql_select_db("ta_ecommerce");

// membaca kode barang terbesar
$query = "SELECT max(item_id) as maxKode FROM items";
$hasil = mysql_query($query);
$data  = mysql_fetch_array($hasil);
$kodeBarang = $data['maxKode'];

$noUrut = (int) substr($kodeBarang, 4, 4);
$noUrut++;

$char = "IB";
$newID = $char . sprintf("%04s", $noUrut);

//Memasukkan data textbox ke database
if(isset($_POST['submit'])){
    include "./fungsi_thumbnail.php";
    include './koneksi.php';

    $item_id     = $_POST['itemid'];
    $nm_item     = $_POST['nmitem'];
    $kategori    = $_POST['kategori'];
    $brand       = $_POST['brand'];
    $harga       = $_POST['price'];
    $deskripsi   = $_POST['description'];

    $lokasi_file    = $_FILES['gbritem']['tmp_name'];
    $tipe_file      = $_FILES['gbritem']['type'];
    $nama_file      = $_FILES['gbritem']['name'];

    //membuat nama file yang unik
    $acak = rand(1, 99);
    $nama_file_unik = $acak.$nama_file;

    if ($tipe_file != "image/jpeg" AND $tipe_file != "image/pjpeg"){
        echo "Upload Gagal!. File yang diupload harus bertipe JPG";
    }
    else{
        //gunakan fungsi thumbnail gambar untuk upload gambar
        UploadImage($nama_file_unik);

        //masukkan informasi file ke database
        $query = "INSERT INTO items (item_id, nm_item, kategori, brand, cover, harga, deskripsi)"
                . "VALUES ('$item_id', '$nm_item', '$kategori', '$brand', '$nama_file_unik', '$harga', '$deskripsi')";

        mysqli_query($konek, $query);

        if($query){
        echo '<script language="javascript">alert("Success"); document.location="../access/admin/index.php";</script>';
        exit();
        }
        else{
            echo '<script language="javascript">alert("Failed!"); document.location="../access/admin/index.php";</script>';
        }
    }
}

/*$carikode       = mysqli_query($conn, "SELECT item_id from items") or die (mysqli_error());
// menjadikannya array
$datakode       = mysqli_fetch_array($carikode);
$jumlah_data    = mysqli_num_rows($carikode);
// jika $datakode
if ($datakode) {
    $nilaikode = substr($jumlah_data[0], 1);
    $kode = (int) $nilaikode;
    $kode = $jumlah_data + 1;
    $kode_otomatis = "IB".str_pad($kode, 4, "0", STR_PAD_LEFT);
} 
else {
    $kode_otomatis = "IB0001";
}*/
 
/*$hostname = 'localhost'; // server mysql
$username = 'root'; // user mysql
$password = ''; // pasword mysql
$database = 'ta_ecommerce'; // nama database
try
{
	$dbh = new PDO("mysql:host=$hostname;dbname=$database", $username, $password);
 
}
catch(PDOException $e)
{
	echo $e->getMessage();
}
$query = $dbh->query('SELECT MAX(item_id) as kodex  FROM  items'); // mengambil nilai kode_barang terbesar
$data = $query->fetch();
$kode = $data['kodex']; // kode_barang dengan angka terbesar
$nourut = substr($kode, 3, 4); // contoh JRD0004, angka 3 adalah awal pengambilan angka, dan 4 jumlah angka yang diambil
$nourut++;*/


/*function nomor() {
    mysql_connect("localhost", "root", "");
    mysql_select_db("ta_ecommerce");
    $sql    = "SELECT item_id FROM items ORDER BY id DESC LIMIT 0,1";
    $query  = mysql_query($sql);
    list ($no_temp) = mysql_fetch_row($query);

    if ($no_temp == '') {
            $no_urut = 'IB0001';

            } else {
            $jum = substr($no_temp,1,6);
            $jum++;
            if($jum <= 9) {
                    $no_urut = 'IB000' . $jum;
            } elseif ($jum <= 99) {
                    $no_urut = 'IB00' . $jum;
            } elseif ($jum <= 999) {
                    $no_urut = 'IB0' . $jum;
            } elseif ($jum <= 9999) {
                    $no_urut = 'IB' . $jum;	
            } else {
                    die("Nomor urut melebih batas");		
            }
    }
            return $no_urut;
}
$item_id = nomor();

    if (isset($_POST['submit'])){
        if($_POST['submit']) {
            include "./fungsi_thumbnail.php";
            include './koneksi.php';

            $item_id     = $_POST['item_id'];
            $nm_item     = $_POST['nmitem'];
            $kategori    = $_POST['kategori'];
            $brand       = $_POST['brand'];
            $harga       = $_POST['price'];
            $deskripsi   = $_POST['description'];

            $lokasi_file    = $_FILES['gbritem']['tmp_name'];
            $tipe_file      = $_FILES['gbritem']['type'];
            $nama_file      = $_FILES['gbritem']['name'];

            //membuat nama file yang unik
            $acak = rand(1, 99);
            $nama_file_unik = $acak.$nama_file;

            if ($tipe_file != "image/jpeg" AND $tipe_file != "image/pjpeg"){
                echo "Upload Gagal!. File yang diupload harus bertipe JPG";
            }
            else{
                //gunakan fungsi thumbnail gambar untuk upload gambar
                UploadImage($nama_file_unik);

                //masukkan informasi file ke database
                $query = "INSERT INTO items (itemid, nm_item, kategori, brand, cover, harga, deskripsi)"
                        . "VALUES ('$item_id', '$nm_item', '$kategori', '$brand', '$nama_file_unik', '$harga', '$deskripsi')";

                mysqli_query($konek, $query);

                if($query){
                echo '<script language="javascript">alert("Success"); document.location="../access/admin/index.php";</script>';
                exit();
                }
                else{
                    echo '<script language="javascript">alert("Failed!"); document.location="../access/admin/index.php";</script>';
                }
            }
        }
        if (!$query){
                die ('Gagal menambahkan data' . mysql_error());
        } else {
                echo "<script>alert(\"Data User Berhasil Ditambahkan!\");</script>";
                echo "<meta http-equiv='refresh' content='1;URL=daftar.php'>";
        }
    }*/


    /*$sql        = "SELECT max(item_id) as terakhir from items";
    $hasil      = mysql_query($sql);
    $data       = mysql_fetch_array($hasil);
    $lastID     = $data['terakhir'];
    $lastNoUrut = substr($lastID, 3, 9);
    $nextNoUrut = $lastNoUrut + 1;
    $nextID = "IB".sprintf("%03s",$nextNoUrut);*/
?>