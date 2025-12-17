<?php 
include './access.php';
include '../../config/koneksi.php';
include './aksi_tambahCart.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Account | Gaafisto</title>
        <?php require './head.php'; ?>
    </head>
    <body>
        <?php require './header.php'; ?>
        
        <!-- Content -->
        <div id="content">
            <!-- Page Content -->        
            <div class="container">
                <div class="breadcrumb-2">
                    <ol class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li class="active">Account</li>
                    </ol>
                </div>
                <h1 class="page-header text-center">Account</h1>
                <div class="row">
                    <section>
                        <!-- Content -->
                        <div id="page-wrapper">
                            <div class="row col-lg-12">
                                <div class="col-lg-6">
                                    <div class="panel panel-success">
                                        <div class="panel-heading">
                                            Account Info
                                        </div>
                                        <?php
                                        $userid = $_SESSION['ids'];
                                        $query = "SELECT * FROM users WHERE id_user='$userid'";
                                        $hasil  = mysqli_query($konek, $query);
                                        while($r = mysqli_fetch_array($hasil)){
                                            $username       = $r['username'];
                                            $nm_depan       = $r['first_name'];
                                            $nm_belakang    = $r['last_name'];
                                            $sex            = $r['gender'];
                                            $email          = $r['email'];
                                        }
                                        ?>
                                        <div class="panel-body">
                                            <form method="POST" id="frm-add-category" action="#">
                                                <table class="table-account">
                                                    <tr>
                                                        <td>Username</td>
                                                        <td>:</td>
                                                        <td><?php echo $username; ?></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td>Nama Depan</td>
                                                        <td>:</td>
                                                        <td><?php echo $nm_depan; ?></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td>Nama Belakang</td>
                                                        <td>:</td>
                                                        <td><?php echo $nm_belakang; ?></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td>Jenis Kelamin</td>
                                                        <td>:</td>
                                                        <td><?php echo $sex; ?></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td>Email</td>
                                                        <td>:</td>
                                                        <td><?php echo $email; ?></td>
                                                    </tr>
                                                </table>
                                                
                                                <div class="form-group btn-ch-profile">
                                                    <a href='#modalUbah' data-toggle='modal' data-id="<?php echo $userid ?>">
                                                        <button type='button' class='btn btn-primary' title='Edit'>
                                                            <i class='fa fa-edit'></i> Ubah Data</button>
                                                    </a>
                                                    
                                                    <a href='#modalUbahPass' data-toggle='modal' data-id="<?php echo $userid ?>">
                                                        <button type='button' class='btn btn-primary' title='Edit Password'>
                                                            <i class='fa fa-edit'></i> Ubah Password</button>
                                                    </a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">
                                            My Ratings Info
                                        </div>
                                        <div class="panel-body">
                                            <form method="POST" id="frm-add-category">
                                                <table id="dataTables-example" class="table table-striped table-bordered table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Nama Items</th>
                                                            <th>Kategori</th>
                                                            <th>Rating</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sql = "SELECT * FROM rating, items WHERE userid='$userid' AND rating.item_id=items.id";
                                                        $res = $konek->query($sql);
                                                        $no = 1;
                                                        if ($res->num_rows > 0) {
                                                            foreach ($res as $row){ ?>
                                                        <tr>
                                                            <td><?php echo $no; ?></td>
                                                            <td><?php echo $row['nm_item']; ?></td>
                                                            <td><?php echo $row['kategori']; ?></td>
                                                            <td><?php echo $row['rating']; ?></td>
                                                        </tr>
                                                        <?php 
                                                        $no++; 
                                                        }
                                                          } else { 
                                                        echo "0 results"; 
                                                          } $konek->close();
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- /Row -->                        
                        </div><!-- /Page Wrapper -->
                    </section>
                </div><!-- /Row -->
            </div><!-- /Page Content -->
        </div>
        
        <!-- Modal Ubah Data -->
        <div id="modalUbah" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-size-account center-block" role="document">
                <!-- konten modal-->
                <div class="modal-content">                
                    <!-- heading modal -->
                    <div class="modal-header text-center">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <div class="logo-login">
                            <em class="glyphicon glyphicon-edit"></em>
                        </div>
                        <h2 class="modal-title"><strong>Ubah Data</strong></h2>
                    </div>

                    <!-- body modal -->
                    <div class="modal-body m-body-size center-block">
                        <div class="fetched-data-edit"></div>
                    </div>

                    <!-- footer modal -->
                    <div class="modal-footer">
                        <div class="text-center forget">
                            <p>&COPY; Gaafisto</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Modal Ubah Password -->
        <div id="modalUbahPass" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-size-account center-block" role="document">
                <!-- konten modal-->
                <div class="modal-content">                
                    <!-- heading modal -->
                    <div class="modal-header text-center">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <div class="logo-login">
                            <em class="glyphicon glyphicon-edit"></em>
                        </div>
                        <h2 class="modal-title"><strong>Ubah Password</strong></h2>
                    </div>

                    <!-- body modal -->
                    <div class="modal-body m-body-size center-block">
                        <div class="fetched-data-password"></div>
                    </div>

                    <!-- footer modal -->
                    <div class="modal-footer">
                        <div class="text-center forget">
                            <p>&COPY; Gaafisto</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php require './footer.php'; ?>
    </body>
    <script type="text/javascript">
        $(document).ready(function(){
            $('#modalUbah').on('show.bs.modal', function (e) {
                var rowid = $(e.relatedTarget).data('id');
                //menggunakan fungsi ajax untuk pengambilan data
                $.ajax({
                    type : 'POST',
                    url : 'account-edit.php',
                    data :  'rowid='+ rowid,
                    success : function(data){
                    $('.fetched-data-edit').html(data);//menampilkan data ke dalam modal
                    }
                });
             });
        });
        $(document).ready(function(){
            $('#modalUbahPass').on('show.bs.modal', function (e) {
                //menggunakan fungsi ajax untuk pengambilan data
                $.ajax({
                    type : 'POST',
                    url : 'account-password.php',
                    success : function(data){
                    $('.fetched-data-password').html(data);//menampilkan data ke dalam modal
                    }
                });
             });
        });
    </script>
</html>
