<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle : 'New Page Title'; ?></title>

   <!--we made this step so the title change in suitable name for each page-->  
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:rgba(201, 195, 255, 1);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: rgba(247, 244, 244, 0.96);
            padding: 90px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .login-container h2 {
            color:  rgba(29, 91, 172, 1);
            text-align: center;
            margin-bottom: 20px;
        }
        .login-container label {
            color:   rgb(29, 91, 172);
             font-size:  16px;
            font-weight: 530;
        }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            height: 100%;
            background: transparent;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #ccc;
            border-radius: 40px;
        }
         
        
        
        .login-container input[type="submit"] {
            width: 105%;
            height: 100%;
            margin: 10px 0;
            padding: 10px ;
            background-color:rgb(47, 114, 202);
            color: white;
            border: none;
            border-radius: 40px;
            cursor: pointer;
        }
        .login-container input[type="submit"]:hover {
            background-color:rgb(54, 153, 192);
        }
    </style>
</head>
<body>
<?= $this->renderSection('content');?>

</body>
</html>