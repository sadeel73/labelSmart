<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgb(196, 195, 255);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }
        .home-container {
            background-color: white;
            padding: 50px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 600px;
            text-align: center;
        }
        .home-container h1 {
            margin-bottom: 20px;
            color: rgb(47, 114, 202);
        }
        .home-container p {
            margin-bottom: 20px;
            color: #333;
        }
        .home-container a {
            display: inline-block;
            padding: 10px 20px;
            background-color: rgb(47, 114, 202);
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .home-container a:hover {
            background-color: rgb(54, 153, 192);
        }
    </style>
</head>
<body>
    <div class="home-container">
        <h1>Welcome to Our Website!</h1>
        <p>Your one-stop solution for all your needs.</p>
        <a href="/login">Get Started</a>
    </div>
</body>
</html>