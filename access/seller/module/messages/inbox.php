<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Messages</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Inbox
                    </div>
                    
                    <div class="panel-body">
                        <?php
                        //fungsi pagination
                        $BatasAwal = 5;
                        if (!empty($_GET['p'])) {
                            $hal = $_GET['p'] - 1;
                            $MulaiAwal = $BatasAwal * $hal;
                        } else if (!empty($_GET['p']) and $_GET['p'] == 1) {
                            $MulaiAwal = 0;
                        } else if (empty($_GET['p'])) {
                            $MulaiAwal = 0;
                        }
                        ?>
                        
                        <?php
                        $tampil = mysql_query("SELECT * FROM pesan INNER JOIN users ON pesan.dari=users.username WHERE untuk='Admin' ORDER BY tgl_pesan LIMIT ".$MulaiAwal.",".$BatasAwal."");
                        $jml_pesan = mysql_num_rows($tampil);
                        if($jml_pesan>0){
                            while($rt = mysql_fetch_assoc($tampil)){
                                $username   = $rt['username'];
                                $judul      = $rt['judul_pesan'];
                                $isi        = $rt['isi_pesan'];
                        ?>
                        <form name="form1" method="POST" action="">
                            <table class="tabel table-messages" cellpadding='5' align='center' cellspacing='0'>
                                <tr align=left bgcolor=#F4E6C9>
                                    <td width="200px" scope='col'><b>Nama</b></td>
                                    <td width="50px" scope='col'><b>:</b></td>
                                    <td scope='col'><?php echo $username ?></td>
                                    <td width="80px"></td>
                                </tr>

                                <tr align=left bgcolor=#FFF6CF>
                                    <td><b>Judul Pesan<b/></td>
                                    <td><b>:</b></td>
                                    <td><?php echo $judul ?></td>
                                    <td></td>
                                </tr>

                                <tr align=left bgcolor=#F4E6C9 >
                                    <td><b>Isi Pesan<b/></td>
                                    <td><b>:</b></td>
                                    <td><?php echo $isi ?></td>
                                    <td><a href='index.php?page=send-messages&user=<?php echo $username ?>&title=<?php echo $judul ?>' title="Reply"><i class="fa fa-reply"></i> Reply</a></td>
                                </tr>
                            </table><br>
                        </form>
                        
                        <?php 
                        }} 
                        else{
                            echo "<h4><center>No Messages!</center></h4>";
                        }
                        ?>
                        
                        <?php
                        $cekQuery   = mysql_query("SELECT * FROM pesan");
                        $jumlahData = mysql_num_rows($cekQuery);
                        if ($jumlahData > $BatasAwal) {
                            echo '<br/><center><div style="font-size:10pt;">Halaman : ';
                            $a = explode(".", $jumlahData / $BatasAwal);
                            $b = $a[0];
                            $c = $b + 1;
                            for ($i = 1; $i <= $c; $i++) {
                                echo '<a style="text-decoration:none;';
                                if ($_GET['p'] == $i) {
                                    echo 'color:red';
                                }
                                echo '" href="index.php?page=inbox&p=' . $i . '">' . $i . '</a>, ';
                            }
                            echo '</div></center>';
                        }
                        ?>
                    </div>
                </div>
            </div>            
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>