<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cleopatra')</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&subset=cyrillic,cyrillic-ext,greek,greek-ext,latin,latin-ext,vietnamese" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Roboto', sans-serif;
            color: #333;
            line-height: 1.6;
        }
        header {
            background: #fff;
            padding: 20px 0;
            border-bottom: 1px solid #ddd;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo h5 {
            font-size: 24px;
            font-weight: 300;
            color: #905b25;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }
        nav a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #905b25;
        }
        .hero {
            padding: 80px 0;
            text-align: center;
        }
        .hero h1 {
            font-size: 48px;
            color: #d1a66d;
            margin: 20px 0;
        }
        .hero h3 {
            font-size: 20px;
            color: #666;
            max-width: 800px;
            margin: 0 auto 40px;
        }
        .gallery-slideshow {
            position: relative;
            width: 100%;
            height: 500px;
            background: #f5f5f5;
            margin: 40px 0;
            overflow: hidden;
            border: 5px solid #00008c;
        }
        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .gallery-thumbs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 10px;
            margin: 40px 0;
        }
        .thumb-item {
            height: 300px;
            overflow: hidden;
            border: 5px solid #00008c;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .thumb-item:hover {
            transform: scale(1.02);
        }
        .thumb-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            padding: 60px 0;
            border-top: 1px solid #ddd;
        }
        .info-block h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }
        .info-block p {
            font-size: 14px;
            color: #666;
            line-height: 1.8;
        }
        .info-block a {
            color: #905b25;
            text-decoration: none;
        }
        .info-block a:hover {
            text-decoration: underline;
        }
        .history {
            padding: 80px 0;
            background: #f9f9f9;
        }
        .history h2 {
            font-size: 36px;
            margin-bottom: 30px;
            color: #333;
        }
        .history p {
            font-size: 16px;
            color: #666;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 30px 0;
            margin-top: 60px;
            border-top: 1px solid #ddd;
        }
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #333;
        }
        @media (max-width: 768px) {
            nav ul {
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                flex-direction: column;
                background: #fff;
                gap: 0;
                display: none;
                border-bottom: 1px solid #ddd;
            }
            nav ul.active {
                display: flex;
            }
            nav a {
                padding: 15px;
                border-bottom: 1px solid #ddd;
                text-align: left;
            }
            .mobile-menu-toggle {
                display: block;
            }
            .hero h1 {
                font-size: 32px;
            }
            .gallery-thumbs {
                grid-template-columns: 1fr;
            }
            .thumb-item {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h5>cleopatra</h5>
            </div>
            <button class="mobile-menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <nav>
                <ul id="navMenu">
                    <li><a href="{{ route('hotels') }}">Hotels</a></li>
                    <li><a href="{{ route('camps') }}">Camps</a></li>
                    <li><a href="tel:+1234567891">Contact Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer>
        <div class="container">
            <p>&copy; 2024 Cleopatra. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    </script>
</body>
</html>
