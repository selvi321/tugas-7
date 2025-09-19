<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, navy, #ccc);
            color: white;
            text-align: center;
        }
        .container {
            width: 40%;
            margin: 100px auto;
            background: rgba(0, 0, 50, 0.7);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
        }
        input, button {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 5px;
        }
        input { background: #f0f0f0; color: black; }
        button { background: navy; color: white; cursor: pointer; }
        button:hover { background: #333; }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form action="cek_login.php" method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
