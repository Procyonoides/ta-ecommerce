<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Users</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        View Users
                    </div>
                    <div class="panel-body">
                        <table id="dataTables-example" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th><strong>Username</strong></th>
                                    <th><strong>Password</strong></th>
                                    <th><strong>Nama Depan</strong></th>
                                    <th><strong>Nama Belakang</strong></th>
                                    <th><strong>Jenis Kelamin</strong></th>
                                    <th><strong>E-Mail</strong></th>
                                    <th><strong>Hak Akses</strong></th>
                                    <th><strong>Pilihan</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include '../../config/koneksi.php';

                                //Melakukan query
                                $sql = "SELECT * FROM users WHERE PRIVILEGES IN('seller','admin')";
                                $hasil = $konek->query($sql);
                                $no = 1;
                                if ($hasil->num_rows > 0) {
                                    foreach ($hasil as $row) { ?>
                                    <tr>
                                        <td><?php echo $row['username']; ?></td>
                                        <td><?php echo $row['password']; ?></td>
                                        <td><?php echo $row['first_name']; ?></td>
                                        <td><?php echo $row['last_name']; ?></td>
                                        <td><?php echo $row['gender']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['privileges']; ?></td>
                                      <?php 
                                      echo "<td class='btn-table text-center'>"
                                            . "<a href='#modalEditU' data-toggle='modal' data-id=".$row['id_user'].">"
                                                ."<button type='button' class='btn btn-xs btn-success btn-item' title='Edit'>"
                                                    ."<i class='fa fa-edit'></i> Edit</button>"
                                            ."</a>"
                                        ."</td>"
                                      ?>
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
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
    
    <!-- Modal Edit Shipping -->
    <div id="modalEditU" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog center-block" role="document">
            <!-- konten modal-->
            <div class="modal-content">                
                <!-- heading modal -->
                <div class="modal-header text-center">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <div class="logo-login">
                        <em class="glyphicon glyphicon-edit"></em>
                    </div>
                    <h2 class="modal-title"><strong>Edit Hak Akses</strong></h2>
                </div>

                <!-- body modal -->
                <div class="modal-body center-block">                    
                    <div class="fetched-data"></div>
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
</section>

<script type="text/javascript">
    // dataTables
    $(document).ready(function() {
        $('#dataTables-example').DataTable({
            "bJQueryUI" : true,
            "sPaginationType" : "full_numbers"
        });
    });

    $(document).ready(function(){
        $('#modalEditU').on('show.bs.modal', function (e) {
            var rowid = $(e.relatedTarget).data('id');
            //menggunakan fungsi ajax untuk pengambilan data
            $.ajax({
                type : 'POST',
                url : 'module/v-users/edit-users.php',
                data :  'rowid='+ rowid,
                success : function(data){
                $('.fetched-data').html(data);//menampilkan data ke dalam modal
                }
            });
         });
    });
</script>