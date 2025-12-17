<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Kategori</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-6">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Tambah Kategori
                    </div>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="aksi_inputKategori.php">
                            <div class="form-group has-success">
                                <label>Nama Kategori</label>
                                <input class="form-control" type="text" placeholder="Nama Kategori" required="" name="nmKategori">
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                                <button type="reset" class="btn btn-default">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        Tampil Kategori
                    </div>
                    <div class="panel-body">
                        <table id="dataTables-example" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Pilihan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include '../../config/koneksi.php';

                                //Melakukan query
                                $sql = "SELECT * FROM category";
                                $hasil = $konek->query($sql);
                                $no = 1;
                                if ($hasil->num_rows > 0) {
                                    foreach ($hasil as $row) { ?>
                                      <tr>     
                                      <td><?php echo $no; ?></td>
                                      <td><?php echo $row['kategori']; ?></td>
                                      <?php 
                                      echo "<td class=\"btn-table\">"
                                            . "<a href='#modalEditSet' data-toggle='modal' data-id=".$row['id_kategori'].">"
                                                ."<button type='button' class='btn btn-xs btn-success' title='Edit'>"
                                                    ."<i class='fa fa-edit'></i></button>"
                                            ."</a>"
                                            ." <a href=\"aksi_hapusKategori.php?id=".$row['id_kategori']."\">"
                                                ."<button type=\"button\" class=\"btn btn-xs btn-danger\" title=\"Delete\" onclick=\"return confirm('Apa Anda yakin ingin menghapus data ini?');\">"
                                                    ."<i class=\"fa fa-times\"></i></button>"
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
    
    <!-- Modal Edit Kategori -->
    <div id="modalEditSet" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-size-kategori center-block" role="document">
            <!-- konten modal-->
            <div class="modal-content">                
                <!-- heading modal -->
                <div class="modal-header text-center">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <div class="logo-login">
                        <em class="glyphicon glyphicon-edit"></em>
                    </div>
                    <h2 class="modal-title"><strong>Edit Kategori</strong></h2>
                </div>

                <!-- body modal -->
                <div class="modal-body m-body-size-kategori center-block">                    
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
    <script src="../../js/jquery-3.1.1.min.js" type="text/javascript"></script>
    <script src="../../js/bootstrap.js" type="text/javascript"></script>
    <script>
        $(document).ready(function(){
            $('#modalEditSet').on('show.bs.modal', function (e) {
                var rowid = $(e.relatedTarget).data('id');
                //menggunakan fungsi ajax untuk pengambilan data
                $.ajax({
                    type : 'POST',
                    url : 'module/category/editKategori.php',
                    data :  'rowid='+ rowid,
                    success : function(data){
                    $('.fetched-data').html(data);//menampilkan data ke dalam modal
                    }
                });
             });
        });
    </script>
</section>