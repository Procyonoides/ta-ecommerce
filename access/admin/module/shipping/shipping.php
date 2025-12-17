<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Shipping</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        View Shipping
                    </div>
                    <div class="panel-body">
                        <a href="index.php?page=add-places">
                            <button style="margin-bottom: 10px;" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus"></i> Add Province
                            </button>
                        </a>
                        <table id="dataTables-example" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th><strong>No.</strong></th>
                                    <th><strong>Wilayah</strong></th>
                                    <th><strong>Biaya</strong></th>
                                    <th><strong>Kurir</strong></th>
                                    <th><strong>Pilhan</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include '../../config/koneksi.php';

                                //Melakukan query
                                $sql = "SELECT * FROM shipping";
                                $hasil = $konek->query($sql);
                                $no = 1;
                                if ($hasil->num_rows > 0) {
                                    foreach ($hasil as $row) { ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td><?php echo $row['wilayah']; ?></td>
                                        <td><?php echo $row['biaya']; ?></td>
                                        <td><?php echo $row['kurir']; ?></td>
                                      <?php 
                                      echo "<td class='btn-table text-center'>"
                                            . "<a href='#modalEditS' data-toggle='modal' data-id=".$row['id_shipping'].">"
                                                ."<button type='button' class='btn btn-xs btn-success btn-item' title='Edit'>"
                                                    ."<i class='fa fa-edit'></i> Edit</button>"
                                            ."</a>"
                                            ."<a href=\"aksi_hapusShipping.php?id=".$row['id_shipping']."\">"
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
    
    <!-- Modal Edit Shipping -->
    <div id="modalEditS" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog center-block" role="document">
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
        $('#modalEditS').on('show.bs.modal', function (e) {
            var rowid = $(e.relatedTarget).data('id');
            //menggunakan fungsi ajax untuk pengambilan data
            $.ajax({
                type : 'POST',
                url : 'module/shipping/edit-shipping.php',
                data :  'rowid='+ rowid,
                success : function(data){
                $('.fetched-data').html(data);//menampilkan data ke dalam modal
                }
            });
         });
    });
</script>