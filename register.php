<!DOCTYPE html>
<html>
    <head>
        <title>Register | Filage</title>
        <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="css/style.css" type="text/css">
        
        <script src="js/jquery-3.1.1.min.js" type="text/javascript"></script>
        <script src="js/bootstrap.min.js" type="text/javascript"></script>
        <style>
            body{
                background-image: url(images/background/bg_03.jpg);
                background-size: 100% 100%;
                background-attachment: fixed;
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-static-top">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
                
                <div class="collapse navbar-collapse">
                    <ul class="nav navbar-nav navbar-left">
                        <li class="hov"><a href="index.php"><span class="glyphicon glyphicon-home"> Home</span></a></li>
                    </ul>
                    
                    <ul class="nav navbar-nav navbar-right hov">
                        <li><a href="login.php"><span class="glyphicon glyphicon-log-in"> Login</span></a></li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Register form -->
        <div class="container">
            <div class="frm-login text-center">
                <div class="frm-login-header">
                    <h3 class="glyphicon glyphicon-user"> <span>Signup</span></h3>
                </div><hr>                

                <div class="center-block frm-login-body">
                    <form id="frm01" name="form1" method="POST" action="register-process.php">
                        <div class="form-group">
                            Nama Depan
                            <input class="form-control" type="text" placeholder="First Name" required="" id="fname" name="fname" autocomplete="off">
                        </div>
                        
                        <div class="form-group">
                            Nama Belakang
                            <input class="form-control" type="text" placeholder="Last Name" required="" id="lname" name="lname">
                        </div>
                        
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <div class="form-control-radio">
                                <input type="radio" required="" id="jk" name="jk" value="Laki-laki"><label>Laki-laki</label>
                                <input type="radio" required="" id="jk" name="jk" value="Perempuan"><label>Perempuan</label>
                            </div>                            
                        </div><br/>
                        
                        <div class="form-group">
                            Alamat Email
                            <input class="form-control" type="email" placeholder="abcd@filage.com" required="" id="email" name="email">
                        </div>

                        <div class="form-group">
                            Username
                            <input class="form-control" type="text" placeholder="Username" required="" id="userid" name="userid" autocomplete="off">
                        </div>
                        
                        <div class="form-group">
                            Password
                            <input class="form-control" type="password" placeholder="Password" required="" id="password" name="passwd">
                        </div>
                        
                        <div class="form-group">
                            Ulang Password
                            <input class="form-control" type="password" placeholder="Confirm Password" required="" id="cpassword" name="cpasswd">
                            <label id="confirmation" style="color: red; padding-top: 5px;"></label>
                        </div>
                        <button class="btn btn-lg btn-block btn-primary" type="submit">Signup</button>
                    </form>
                </div>

                <div>
                    <div class="text-center">
                        <a href="login.php">Already have account?</a>
                    </div>
                </div>
            </div>            
        </div>
    </body>
    <script type="text/javascript">
        /*function validasi() {
            var nama_depan = document.getElementById("fname").value;
            var nama_belakang = document.getElementById("lname").value;
            var jns_kelamin = document.getElementById("jk").value;
            var email = document.getElementById("email").value;
            var username = document.getElementById("userid").value;
            var i_password = document.getElementById("password").value;
            var c_password = document.getElementById("cpassword").value;
            if (nama_depan != "" && nama_belakang != "" && jns_kelamin != "" && email != "" && username != "" 
                    && i_password != "" && c_password != "") {
                return true;
            }else{
                alert('Anda harus mengisi data dengan lengkap!');
            }
	}*/
        $('#cpassword').keyup(function(){
             var pass = $(this).val();
             var e = $('#password').val();
             if(pass != e){
                 $(this).removeClass('has-success');
                 $(this).addClass('has-error');
                 $('#confirmation').text('Password does not Match!');
             }
             else{
                 $(this).removeClass('has-error');
                 $(this).addClass('has-success');
                 $('#confirmation').text('Password Match');
             }
         });
    </script>
</html>
