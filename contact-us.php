<?php 
include 'config/koneksi.php';
include './aksi_tambahCart.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Contact Us | Gaafisto</title>
        <?php require './head.php'; ?>
    </head>
    <body>
        <?php require './header.php'; ?>
        
        <div id="contact-page" class="container">
            <div class="breadcrumb-2">
                <ol class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li class="active">Contact Us</li>
                </ol>
            </div>
            <div class="bg">
                <div class="row">
                    <div class="col-sm-8">
                        <div class="contact-form">
                            <h2 class="title text-center">Contact Form</h2>
                            <div class="alert alert-success" style="display: none;"></div>
                            <form id="main-contact-form" class="contact-form row" name="contact-form" method="POST" action="">
                                <div class="form-group col-md-6">
                                    <input type="text" name="name" class="form-control" required="required" placeholder="Your Name">
                                </div>
                                <div class="form-group col-md-6">
                                    <input type="email" name="email" class="form-control" required="required" placeholder="E-Mail">
                                </div>
                                <div class="form-group col-md-12">
                                    <input type="text" name="subject" class="form-control" required="required" placeholder="Subject">
                                </div>
                                <div class="form-group col-md-12">
                                    <textarea name="message" id="message" required="required" class="form-control" rows="8" placeholder="Your Message Here ..."></textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <input type="submit" name="submit" class="btn btn-primary pull-right" value="Submit">
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <?php
                        $sql = mysql_query("SELECT * FROM profile WHERE id_profil=1");
                        $row = mysql_fetch_assoc($sql);

                        $sql_ct = mysql_query("SELECT * FROM kontak");
                        $row_ct = mysql_fetch_assoc($sql_ct);
                    ?>
                    <div class="col-sm-4">
                        <div>
                            <h2 class="title text-center">Contact Info</h2>
                            <div class="contact-info">                                
                                <address>
                                    <p><h4><strong><?php echo $row['nama_toko'] ?></strong></h4></p>
                                    <p><?php echo $row['alamat_toko'] ?>, <?php echo $row['kode_pos'] ?></p>
                                    <p><?php echo $row['kota_toko'] ?>, <?php echo $row['provinsi_toko'] ?>, Indonesia</p>
                                    <p><strong>SMS / Telepon : </strong><?php echo $row_ct['sms'] ?> / <?php echo $row_ct['telpon'] ?></p>
                                    <p><strong>WhatsApp : </strong><?php echo $row_ct['wa'] ?></p>
                                    <p><strong>BBM : </strong><?php echo $row_ct['bbm'] ?></p>
                                    <p><strong>LINE : </strong><?php echo $row_ct['line'] ?></p>
                                    <p><strong>Yahoo! Messenger : </strong><?php echo $row_ct['ym'] ?></p>
                                    <p><strong>Email : </strong><?php echo $row_ct['email'] ?></p>
                                </address>
                            </div>
                        </div>
                        
                        <div class="social-networks">
                            <h2 class="title text-center">Social Networking</h2>
                            <ul>
                                <li><a href="<?php echo $row_ct['facebook'] ?>"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="<?php echo $row_ct['twitter'] ?>"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="<?php echo $row_ct['instagram'] ?>"><i class="fa fa-google-plus"></i></a></li>
                                <li><a href="<?php echo $row_ct['googleplus'] ?>"><i class="fa fa-youtube"></i></a></li>
                                <li><a href="<?php echo $row_ct['youtube'] ?>"><i class="fa fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php require './footer.php'; ?>
    </body>
    <script type="text/javascript">
        tinymce.init({
            selector: "textarea"
        });
        /*$(document).ready(function (){
            $('#cart').click(function (event){
                event.preventDefault();
                $.ajax({
                    url: 'cart.php',
                    type: 'GET',
                    dataType: 'html',
                    data: '',
                    success: function (data) {
                        $('#content').html(data);
                        console.log('Success');
                    },
                    error: function (){
                        console.log('Error!');
                    }
                });//End Ajax
            });//end input films (event click)
        });//end document ready*/
    
        /*$(document).ready(function(){
            $(".form-item").submit(function(e){
                var form_data = $(this).serialize();
                var button_content = $(this).find('button[type=submit]');
                button_content.html('Adding...'); //Loading button text 
                $.ajax({ //request ajax ke cart_process.php
                    url: "aksi_tambahCart.php",
                    type: "POST",
                    dataType:"json", 
                    data: form_data
                }).done(function(data){ //Jika Ajax berhasil
                    $("#cart-info").html(data.items); //total items di cart-info element
                    button_content.html('Add to Cart'); //
                    alert("Item telah dimasukan ke keranjang belanja anda"); 
                    if($(".shopping-cart-box").css("display") == "block"){
                        $(".cart-box").trigger( "click" ); 
                    }
                });
                e.preventDefault();
            });
        });*/
    </script>
</html>
