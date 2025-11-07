<!DOCTYPE html>
<html>
<head>
	<title>Login</title>
	<link rel="stylesheet" type="text/css" href="styles/css/style.css">
	<link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a81368914c.js"></script>
	<script
      src="https://kit.fontawesome.com/64d58efce2.js"
      crossorigin="anonymous"
    ></script>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
	<img class="wave" src="styles/img/wave.png">
	<div class="container">
		<div class="img">
			<img src="styles/img/bg.svg">
		</div>
		<div class="login-content">
			<form method="post" action="Login.php" >
				<img src="styles/img/avatar.svg">
				<h2 class="title">Welcome</h2>
				<?php if (isset($_GET['error'])): ?>
				<p style="color:red;"><?php echo htmlspecialchars($_GET['error']); ?></p>
				<?php endif; ?>
           		<div class="input-div one">
           		   <div class="i">
           		   		<i class="fas fa-user"></i>
           		   </div>
           		   <div class="div">
           		   		<h5>Username</h5>
                            <input class="form-control" type="email" name="email" required placeholder="Email">
           		   </div>
           		</div>
           		<div class="input-div pass">
           		   <div class="i"> 
           		    	<i class="fas fa-lock"></i>
           		   </div>
           		   <div class="div">
           		    	<h5>Password</h5>
                            <input class="form-control" type="password" name="password" required placeholder="Password">
            	   </div>
            	</div>
            	<a href="#">Forgot Password?</a>
            	<input  name="submit"  type="submit" class="btn" value="Login">
				<p class="social-text">Or Sign in with social platforms</p>
				<div class="social-media">
				<a href="#" class="social-icon">
					<i class="fab fa-facebook-f"></i>
				</a>
				<a href="#" class="social-icon">
					<i class="fab fa-twitter"></i>
				</a>
				<a href="#" class="social-icon">
					<i class="fab fa-google"></i>
				</a>
				<a href="#" class="social-icon">
					<i class="fab fa-linkedin-in"></i>
				</a>
				</div>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="styles/js/main.js"></script>
</body>
</html>
