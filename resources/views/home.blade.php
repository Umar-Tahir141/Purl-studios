<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

       <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f7f7;
        }

        /* NAVBAR */
        .navbar {
            background: #0f172a;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: white;
            font-size: 20px;
        }

        .navbar a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-size: 14px;
        }

        .navbar a:hover {
            color: #38bdf8;
        }

        /* HERO */
        .hero {
            background: url('https://images.unsplash.com/photo-1581092334651-ddf26d9a09d0?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            position: relative;
        }

        .hero::after {
            content: "";
            position: absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background: rgba(0,0,0,0.6);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h2 {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #38bdf8;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        /* SERVICES */
        .section {
            padding: 60px 40px;
            text-align: center;
        }

        .section h2 {
            font-size: 32px;
            margin-bottom: 40px;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .card {
            background: white;
            width: 260px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px;
        }

        .card h3 {
            margin: 10px 0;
        }

        /* CONTACT */
        .contact {
            background: #e2e8f0;
            padding: 60px 40px;
            text-align: center;
        }

        input, textarea {
            width: 90%;
            max-width: 500px;
            padding: 10px;
            margin: 10px 0;
        }

        button {
            background: #0f172a;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        /* FOOTER */
        footer {
            background: #0f172a;
            color: white;
            text-align: center;
            padding: 15px;
        }

        @media(max-width:768px){
            .hero h2 { font-size: 32px; }
            .navbar { flex-direction: column; }
        }
    </style>
    </head>
    <body class="antialiased">
       <!-- NAVBAR -->
<div class="navbar">
    <h1>GarmentPro</h1>
    <div>
        <a href="#">Home</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-content">
        <h2>Premium Garment Manufacturing</h2>
        <p>We turn fabric into world-class apparel</p>
        <a href="#services" class="btn">Explore Services</a>
    </div>
</div>

<!-- SERVICES -->
<div class="section" id="services">
    <h2>Our Services</h2>

    <div class="cards">

        <div class="card">
            <img src="https://images.unsplash.com/photo-1521335629791-ce4aec67dd47?auto=format&fit=crop&w=800&q=80">
            <div class="card-content">
                <h3>Cut & Sew</h3>
                <p>High quality stitching and garment production.</p>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1520975922284-8c8f2c5c3a2b?auto=format&fit=crop&w=800&q=80">
            <div class="card-content">
                <h3>Private Label</h3>
                <p>Build your own clothing brand with us.</p>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80">
            <div class="card-content">
                <h3>Tech Packs</h3>
                <p>Professional design and production documentation.</p>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=800&q=80">
            <div class="card-content">
                <h3>Bulk Manufacturing</h3>
                <p>Large scale production with strict quality control.</p>
            </div>
        </div>

    </div>
</div>

<!-- CONTACT -->
<div class="contact" id="contact">
    <h2>Contact Us</h2>

    <form>
        <input type="text" placeholder="Your Name"><br>
        <input type="email" placeholder="Your Email"><br>
        <textarea rows="5" placeholder="Your Message"></textarea><br>
        <button type="submit">Send Message</button>
    </form>
</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 GarmentPro Factory. All Rights Reserved.</p>
</footer>
    </body>
</html>
