<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CLSU Motor Pool | Forgot Password</title>
    <link rel="icon" type="image/png" href="images/logo2.png">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html, body {
            height: 100%;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url("images/loginn.png") no-repeat center center fixed;
            background-size: cover;
        }

        .forgot-container {
            background: rgba(255, 255, 255, 0.95); /* Slight transparency */
            padding: 40px 35px;
            border-radius: 18px;
            border: 3px solid #006400; /* CLSU green */
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .forgot-container img {
            width: 140px;
            margin-bottom: 20px;
        }

        .forgot-container h2 {
            color: #006400;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .forgot-container p {
            font-size: 14px;
            color: #444;
            margin-bottom: 20px;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1.5px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input[type="email"]:focus {
            border-color: #006400;
            box-shadow: 0 0 6px rgba(0, 100, 0, 0.4);
            outline: none;
        }

        .submit-button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #006400, #ffcc00); /* CLSU green → gold */
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .submit-button:hover {
            background: linear-gradient(135deg, #004d00, #e6b800);
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        }

        .back-button {
            margin-top: 12px;
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            color: #006400;
            text-decoration: none;
            transition: color 0.3s;
        }

        .back-button:hover {
            color: #ffcc00;
            text-decoration: underline;
        }

        .status {
            color: green;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <!-- CLSU Logo -->
        <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="CLSU Logo">

        <h2>Forgot Password</h2>
        <p>Enter your email and we’ll send you a reset link.</p>

        <!-- Session Status -->
        <?php if(session('status')): ?>
            <div class="status"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('password.email')); ?>">
            <?php echo csrf_field(); ?>

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button type="submit" class="submit-button">
                Send Reset Link
            </button>
        </form>

        <a href="<?php echo e(route('login')); ?>" class="back-button">← Back to Login</a>
    </div>
</body>
</html>
<?php /**PATH C:\Users\rogel\Herd\motor-pool\resources\views/forgot-password.blade.php ENDPATH**/ ?>