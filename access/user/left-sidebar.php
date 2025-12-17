<div class="left-sidebar">
    <!-- Category Product -->
    <h2>Category</h2>                        
    <div class="category-product panel-group" id="accordian">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a href="#sportswear" data-toggle="collapse" data-parent="#accordian">
                        <span class="badges pull-right"><i class="fa fa-plus"></i></span>
                        Mainan & Video Games
                    </a>
                </h4>
            </div>
            <div class="panel-collapse collapse" id="sportswear">
                <div class="panel-body">
                    <?php
                        include '../../config/koneksi.php';
                        $query1 = "SELECT * FROM category";
                        $data1 = mysqli_query($konek, $query1);
                        while ($r1 = mysqli_fetch_array($data1)) {
                            $kategori = $r1['kategori'];
                    ?>
                    <ul>
                        <li><a href="kategori.php?category=<?php echo $kategori;?>"><?php echo $kategori ?></a></li>
                    </ul>
                    <?php } ?>
                </div>
            </div>                                
        </div>
    </div><!-- /Category Product -->

    <!-- Brands -->
    <div class="brands-product">
        <h2>Brands</h2>
        <div class="years-name-product">
            <ul class="nav nav-pills nav-stacked">
                <?php
                $sqlb = "SELECT brand, COUNT(brand) AS jml_brand FROM items GROUP BY brand";
                $hasilb  = mysqli_query($konek, $sqlb);
                while($rb = mysqli_fetch_array($hasilb)){
                    $brand = $rb['brand'];
                    $jml_brand = $rb['jml_brand'];
                ?>
                <li><a href="brand.php?brand=<?php echo $brand;?>"><span class="pull-right">(<?php echo $jml_brand ?>)</span><?php echo $brand ?></a></li>
                <?php
                }
                ?>
            </ul>
        </div>
    </div><!-- /Brand Products -->
</div>
