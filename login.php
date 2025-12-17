<!DOCTYPE html>
<html>
    <head>
        <title>Login | Gaafisto</title>
        <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="css/style.css" type="text/css">
        
        <script src="js/jquery-3.1.1.min.js" type="text/javascript"></script>
        <script src="js/bootstrap.js" type="text/javascript"></script>
        <style>
            body{
                background-image: url(images/background/bg_03.jpg);
                background-size: 100% 100%;
                background-attachment: fixed;
            }
        </style>
        <script>
            function ceklogin() {
                var nm = document.getElementById("username").value;
                var pw = document.getElementById("password").value;
                if (nm.trim().length === 0 && pw.trim().length === 0) {
                    alert("User ID dan Password harus diisi");
                    document.getElementById("username").select();
                    document.getElementById("username").focus();
                    return false;
                } else if (nm.trim().length === 0) {
                    alert("User ID harus diisi");
                    document.getElementById("username").select();
                    document.getElementById("username").focus();
                    return false;
                } else if (pw.trim().length === 0) {
                    alert("Password harus diisi");
                    document.getElementById("password").select();
                    document.getElementById("password").focus();
                    return false;
                } else {
                    document.getElementById("frm01").submit();
                    return true;
                }
            }
        </script>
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
                        <li>
                            <a href="register.php"><span class="glyphicon glyphicon-user"> Sign Up</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Login form -->
        <div class="container">
            <div class="frm-login text-center">
                <div class="frm-login-header">
                    <h3 class="glyphicon glyphicon-log-in"> <span>Login</span></h3>
                </div><hr>                

                <div class="center-block frm-login-body">
                    <form id="frm01" name="form1" method="POST" action="check-login.php">
                        <div class="form-group">
                            Username
                            <input class="form-control" type="text" placeholder="Username" required="" id="username" name="userid" autocomplete="off">
                        </div>

                        <div class="form-group">
                            Password
                            <input class="form-control" type="password" placeholder="Password" required="" id="password" name="passwd">
                        </div>
                        <button class="btn btn-lg btn-block btn-primary" onclick="ceklogin();">Login</button>
                    </form>
                </div>

                <div>
                    <div class="text-center">
                        <a href="#">Lost Your Password?</a>
                    </div>
                </div>
            </div>            
        </div>
    </body>
</html>
