<script src="../../js/jquery-3.1.1.min.js" type="text/javascript"></script>
<script src="../../js/bootstrap.js" type="text/javascript"></script>
<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">View Items</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Daftar Semua Item
                    </div>
                    <div class="panel-body">
                        <a href="index.php?page=add-items">
                            <button style="margin-bottom: 10px;" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus"></i> Add Item
                            </button>
                        </a>
                        <table id="dataTables-example" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th><strong>Item ID</strong></th>
                                    <th><strong>Nama Item</strong></th>
                                    <th><strong>Kategori</strong></th>
                                    <th><strong>Brand</strong></th>
                                    <th><strong>Cover</strong></th>
                                    <th><strong>Stok</strong></th>
                                    <th><strong>Harga</strong></th>
                                    <th><strong>Deskripsi</strong></th>
                                    <th><strong>Pilhan</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include '../../config/koneksi.php';

                                //Melakukan query
                                $sql = "SELECT * FROM items";
                                $hasil = $konek->query($sql);
                                $no = 1;
                                if ($hasil->num_rows > 0) {
                                    foreach ($hasil as $row) { ?>
                                    <tr>
                                        <td><?php echo $row['item_id']; ?></td>
                                        <td><?php echo $row['nm_item']; ?></td>
                                        <td><?php echo $row['kategori']; ?></td>
                                        <td><?php echo $row['brand']; ?></td>
                                        <td align="center"><img class="img-thumb" src="../../images/items/thumb_<?php echo $row['cover']; ?>"></td>
                                        <td><?php echo $row['stok']; ?></td>
                                        <td><?php echo $row['harga']; ?></td>
                                        <td><?php echo $row['deskripsi']; ?></td>
                                      <?php 
                                      echo "<td class='btn-table text-center'>"
                                            . "<a href='#modalEdit' data-toggle='modal' data-id=".$row['id'].">"
                                                ."<button type='button' class='btn btn-xs btn-success btn-item' title='Edit'>"
                                                    ."<i class='fa fa-edit'></i> Edit</button>"
                                            ."</a>"
                                            ."<a href=\"aksi_hapusItems.php?id=".$row['id']."\">"
                                                ."<button type=\"button\" class=\"btn btn-xs btn-danger btn-item\" title=\"Delete\" onclick=\"return confirm('Apa Anda yakin ingin menghapus data ini?');\">"
                                                    ."<i class=\"fa fa-times\"></i> Delete</button>"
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
    
    <!-- Modal Edit Items -->
    <div id="modalEdit" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-size center-block" role="document">
            <!-- konten modal-->
            <div class="modal-content">                
                <!-- heading modal -->
                <div class="modal-header text-center">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <div class="logo-login">
                        <em class="glyphicon glyphicon-edit"></em>
                    </div>
                    <h2 class="modal-title"><strong>Edit Item</strong></h2>
                </div>

                <!-- body modal -->
                <div class="modal-body m-body-size center-block">                    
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
    
    <script src="../../plugin/dataTables2/media/js/jquery.dataTables.js"></script>
    <script type="text/javascript">
        // dataTables
        $(document).ready(function() {
            $('#dataTables-example').DataTable({
                "bJQueryUI" : true,
                "sPaginationType" : "full_numbers"
            });
        });
        
        //Ambil Gambar
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#form-img').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        $(document).ready(function(){
            $('#modalEdit').on('show.bs.modal', function (e) {
                var rowid = $(e.relatedTarget).data('id');
                //menggunakan fungsi ajax untuk pengambilan data
                $.ajax({
                    type : 'POST',
                    url : 'module/items/editItem.php',
                    data :  'rowid='+ rowid,
                    success : function(data){
                    $('.fetched-data').html(data);//menampilkan data ke dalam modal
                    }
                });
             });
        });
    </script>
</section>