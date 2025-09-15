<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Motor Pool Information System</title>
  <link rel="icon" type="image/png" href="images/logo2.png">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    html, body {
      height: 100%;
      width: 100%;
      overflow: hidden; /* Prevent scrolling */
      display: flex;
      justify-content: center;
      align-items: center;
      background: url("images/loginn.png") no-repeat center center fixed;
      background-size: cover;
      position: relative;
    }

    /* Remove decorative circles */
    body::before,
    body::after {
      content: none;
    }

    /* Login box - CLSU themed */
    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
      background: rgba(255, 255, 255, 0.95); /* Slightly transparent white */
      padding: 40px 35px;
      border-radius: 18px;
      border: 3px solid #006400; /* CLSU green border */
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      text-align: center;
      transition: all 0.3s ease-in-out;
    }

    .login-container img {
      width: 150px;         
      height: auto;          
      display: block;
      margin: 0 auto 25px;   
    }

    .login-container h2 {
      margin-bottom: 25px;
      color: #006400; /* CLSU green */
      font-weight: 800;
      letter-spacing: 1px;
      font-size: 26px;
      text-transform: uppercase;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 14px;
      margin-bottom: 18px;
      border: 1.5px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .login-container input[type="text"]:focus,
    .login-container input[type="password"]:focus {
      border-color: #006400;
      box-shadow: 0 0 6px rgba(0, 100, 0, 0.4);
      outline: none;
    }

    .login-container input[type="submit"] {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #006400, #ffcc00); /* CLSU green → gold */
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 700;
      font-size: 16px;
      text-transform: uppercase;
      transition: all 0.3s ease;
    }

    .login-container input[type="submit"]:hover {
      background: linear-gradient(135deg, #004d00, #e6b800);
      transform: translateY(-2px);
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    }

    .forgot-password {
      display: block;
      margin-top: 18px;
      font-size: 14px;
      color: #006400;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }

    .forgot-password:hover {
      color: #ffcc00;
      text-decoration: underline;
    }

    .alert {
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      font-weight: bold;
      font-size: 14px;
    }

    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
  </style>
</head>
<body>
  
  <div class="login-container">
    <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="CLSU Logo">
    
    <h2>Motor Pool Login</h2>
    
    <?php if($errors->any()): ?>
  <div class="alert alert-danger">
    <ul style="list-style:none; margin:0; padding:0;">
      <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($error); ?></li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
  </div>
<?php endif; ?>


    <form method="POST" action="<?php echo e(route('login')); ?>">
      <?php echo csrf_field(); ?>
      <input type="text" name="login" placeholder="Email or Contact Number" required />
      <input type="password" name="password" placeholder="Password" required />
      <input type="submit" value="Sign in" />
    </form>


    <a href="<?php echo e(route('password.request')); ?>" class="forgot-password">Forgot Password?</a>
  </div>

</body>
</html>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/login.blade.php ENDPATH**/ ?>