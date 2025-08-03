<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            height: 100%;
            width: 100%;
            background-color: #f4f6f8;
        }
        .container{
            display:flex;
            justify-content: center;
            align-items:center;
            margin-left:-400px ;
            gap: 1vw;;
        }
        .photo img{
         position: relative;
         width: 35vw;
         border-radius:50%;
        /* padding: 200px;*/
         background-repeat:no-repeat;
        }
        .container .text{
         color: rgba(29, 91, 172, 1);
        }
        .container .text h1{
            font-size: 3rem;
            font-weight:700;
            line-height:1.3;
        }
        .container .text p{
            font-size: 1.3rem;
        
        }
        
       
    </style>
</head>
<body>
  <div class="container">
        <div class="photo">
            <img  src="https://alatjah.com/wp-content/uploads/2024/10/%D9%85%D8%AF%D9%8A%D9%86%D8%A9-%D8%A7%D9%84%D9%85%D9%84%D9%83-%D8%B9%D8%A8%D8%AF-%D8%A7%D9%84%D9%84%D9%87-%D8%A7%D9%84%D8%B7%D8%A8%D9%8A%D8%A9.jpg" alt="">
        </div>
        <div class="text">
            <h1>Welcome!</h1>
            <p>This website is dedicated to assisting pharmacists <br> at King Abdullah Medical City Hospital.</p>
        </div>
    </div>
</body>
</html>