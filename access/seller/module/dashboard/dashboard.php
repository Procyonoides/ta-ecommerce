<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Dashboard</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Dashboard
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <table id="float-line-cart" class="table-statistik" align="center">
                                    <caption>Statistik Pengunjung (Seminggu Terakhir)</caption>
                                    <thead>
                                        <tr>
                                            <td></td>
                                            <th>Pengunjung</th>
                                            <th>Hits</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        <?php
                                        $tgl_skrg = date("Y-m-d"); // dapatkan tanggal sekarang saat online

                                        // dapatkan 6 hari sblm tgl sekarang 
                                        $seminggu = strtotime("-1 week +1 day",strtotime($tgl_skrg));
                                        $hasilnya = date("Y-m-d", $seminggu);

                                        // lakukan looping sebanyak 6 kali   
                                        for ($i=0; $i<=6; $i++){
                                            $urutan_tgl   = strtotime("+$i day",strtotime($hasilnya));
                                            $hasil_urutan = date("d-M-Y", $urutan_tgl);

                                            $tgl_pengujung   = strtotime("+$i day",strtotime($hasilnya));
                                            $hasil_pengujung = date("Y-m-d", $tgl_pengujung);
                                            $query_pengujung = mysqli_num_rows(mysqli_query($konek, "SELECT * FROM statistik WHERE tanggal='$hasil_pengujung' GROUP BY ip"));

                                            $tgl_hits   = strtotime("+$i day",strtotime($hasilnya));
                                            $hasil_hits = date("Y-m-d", $tgl_hits);
                                            $query_hits = mysqli_fetch_array(mysqli_query($konek, "SELECT SUM(hits) as hitstoday FROM statistik WHERE tanggal='$hasil_hits' GROUP BY tanggal"));

                                            $hits_today = $query_hits['hitstoday'];

                                            if ($hits_today==""){ 
                                                $hits_today="0"; 
                                            }
                                          ?>
                                        <tr>
                                            <th><?php echo $hasil_urutan ?></th>
                                            <td align="center"><?php echo $query_pengujung ?></td>
                                            <td align="center"><?php echo $hits_today ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table><br>
                                
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Line Chart Example
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="flot-chart">
                                            <div class="flot-chart-content" id="flot-line-chart"></div>
                                        </div>
                                    </div>
                                    <!-- /.panel-body -->
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Pie Chart Example
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="flot-chart">
                                            <div class="flot-chart-content" id="flot-pie-chart"></div>
                                        </div>
                                    </div>
                                    <!-- /.panel-body -->
                                </div>
                                <!-- /.panel -->
                            </div>
                            <!-- /.col-lg-6 -->
                            <div class="col-lg-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Multiple Axes Line Chart Example
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="flot-chart">
                                            <div class="flot-chart-content" id="flot-line-chart-multi"></div>
                                        </div>
                                    </div>
                                    <!-- /.panel-body -->
                                </div>
                                <!-- /.panel -->
                            </div>
                            <!-- /.col-lg-6 -->
                            <div class="col-lg-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Moving Line Chart Example
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="flot-chart">
                                            <div class="flot-chart-content" id="flot-line-chart-moving"></div>
                                        </div>
                                    </div>
                                    <!-- /.panel-body -->
                                </div>
                                <!-- /.panel -->
                            </div>
                            <!-- /.col-lg-6 -->
                            <div class="col-lg-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Bar Chart Example
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="flot-chart">
                                            <div class="flot-chart-content" id="flot-bar-chart"></div>
                                        </div>
                                    </div>
                                    <!-- /.panel-body -->
                                </div>
                                <!-- /.panel -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>

<script src="../../plugin/flot-chart/flot/excanvas.min.js"></script>
<script src="../../plugin/flot-chart/flot/jquery.flot.js"></script>
<script src="../../plugin/flot-chart/flot/jquery.flot.pie.js"></script>
<script src="../../plugin/flot-chart/flot/jquery.flot.resize.js"></script>
<script src="../../plugin/flot-chart/flot/jquery.flot.time.js"></script>
<script src="../../plugin/flot-chart/flot-tooltip/jquery.flot.tooltip.min.js"></script>
<script src="../../plugin/flot-chart/flot-data.js"></script>
<script type="text/javascript">
    $(function(){
        $('#grafik').visualize({type: 'bar', width: '450px'});
    });
</script>