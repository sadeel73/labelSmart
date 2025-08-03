<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        header {
            /*background-color:rgba(29, 91, 172, 1);*/ 
            background-image: url('https://www.makkahhc.sa/wp-content/uploads/%D9%87%D9%8A%D8%AF%D8%B1.png');
            padding: 30px;
            text-align: left;
        }
        h1 {
            margin: 0;
        }
        nav {
            margin-top: 10px;
        }
        nav a {
            color: rgba(29, 91, 172, 1);
            text-decoration: none;
            margin: 0 15px;
        }
        .log{
            color:rgba(247, 249, 252, 1);
            display:inline;
            margin-left:750px;
            padding: 5px;
            border-radius:40px;
            background-color:rgb(198, 213, 234);
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
       
        nav a:hover {
            text-decoration: underline;
        }
         .log:hover{
          transform: scale(3.1); 
          background-color:  rgba(29, 91, 172, 1); 
          color: white; 
        }
    </style>
</head>
<body>

<header>
    <nav>
        <!-- <a href="<?= base_url() . 'medication_form' ?>">medication form</a>-->
        <a href="<?= base_url() . 'homepage' ?>">Home</a>
        <a href="<?= base_url() . 'medication_form' ?>">Medication Form</a>
        <a href="<?= base_url() . 'medication_list' ?>">Medication </a>
        <a href="<?= base_url() . 'medication_print_select' ?>">Print</a>
        <div class="log">
        <a href="<?= route_to('admin.logout');?>">Logout</a>
        </div>
    </nav>
</header>

</body>
</html>