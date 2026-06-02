<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User of font awesome</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/fontawesome.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #bdc2c7;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        header {
            padding: 16px 24px;
            border-bottom: 1px solid #193775;
            background-color: #82b5d3;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 20px;
            height: 80px;
        }

        header h1 {
            margin: 0;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
        }

        nav a {
            text-decoration: none;
            color: #111827;
            font-weight: bold;
            font-size: 18px;
        }

        nav a i {
            margin-right: 8px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-self: end;
        }

        .header-actions a {
            text-decoration: none;
            color: #111827;
            font-weight: bold;
            font-size: 18px;
        }

        .header-actions a i {
            margin-right: 8px;
        }

        /* SHOES SECTION */
        .shoe-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 30px;
        }

        .shoe-box {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .shoe-box:hover {
            transform: translateY(-5px);
        }

        .shoe-box img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .shoe-box h3 {
            margin-top: 10px;
        }
    </style>
</head>

<body>

<header>
    <h1>Xyxy's Shoes</h1>

    <nav>
        <a href="#"><i class="fa-solid fa-house"></i> Home</a>
        <a href="#"><i class="fa-solid fa-shoe-prints"></i> Shoes</a>
        <a href="#"><i class="fa-solid fa-circle-info"></i> About</a>
        <a href="#"><i class="fa-solid fa-envelope"></i> Contact</a>
        <a href="#"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
        <a href="#"><i class="fa-solid fa-heart"></i> Wishlist</a>
        <a href="#"><i class="fa-solid fa-gear"></i> Settings</a>
        <a href="#"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        <a href="#"><i class="fa-solid fa-user-plus"></i> Register</a>
    </nav>

    <div class="header-actions">
        <a href="#"><i class="fa-solid fa-circle-user"></i> Profile</a>
    </div>
</header>

<h1>Welcome to Xyxy's Shoes!</h1>

<section class="shoe-container">

    <div class="shoe-box">
        <img src="/AIR%20FORCE%201.avif" alt="Air Force 1">
        <h3>Air Force 1</h3>
    </div>

    <div class="shoe-box">
        <img src="/Adidas%20Running%20SHoes.avif" alt="Adidas Running Shoes">
        <h3>Adidas Running</h3>
    </div>

    <div class="shoe-box">
        <img src="/1749724488-puma-suede-classic-blue-0.avif" alt="Puma Suede Classic">
        <h3>Puma Classic</h3>
    </div>

</section>

</body>
</html>