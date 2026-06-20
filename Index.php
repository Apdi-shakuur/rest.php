<?php
$reservationMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserve'])) {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $people = (int) ($_POST['people'] ?? 1);
    $date = htmlspecialchars(trim($_POST['date'] ?? ''));
    if ($name && $email && $date && $people > 0) {
        $reservationMessage = "Thank you, $name! Your reservation for $people person(s) on $date has been received.";
    } else {
        $reservationMessage = 'Please fill in all reservation fields correctly.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden Spoon Restaurant</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f2ec;
            color: #333;
        }
        header {
            background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
            color: #fff;
            text-align: center;
            padding: 120px 20px;
        }
        header h1 {
            font-size: 3rem;
            margin: 0 0 10px;
        }
        header p {
            font-size: 1.1rem;
            margin: 0;
        }
        nav {
            background: rgba(0,0,0,0.6);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 0;
            padding: 0;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: 600;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .section-title {
            text-align: center;
            margin-bottom: 30px;
        }
        .section-title h2 {
            margin: 0;
            font-size: 2.2rem;
        }
        .section-title p {
            color: #666;
            margin: 10px 0 0;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }
        .menu-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        .menu-card img {
            width: 100%;
            display: block;
            height: 180px;
            object-fit: cover;
        }
        .menu-card .card-body {
            padding: 20px;
        }
        .menu-card h3 {
            margin: 0 0 10px;
            font-size: 1.3rem;
        }
        .menu-card p {
            margin: 0;
            color: #555;
        }
        .highlight {
            color: #c77d00;
            font-weight: 700;
        }
        .about, .reservation, .contact {
            margin-top: 60px;
        }
        .about-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 30px;
            align-items: center;
        }
        .about-grid img {
            width: 100%;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .reservation form,
        .contact form {
            display: grid;
            gap: 15px;
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .reservation input,
        .reservation button,
        .contact input,
        .contact textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
        }
        .reservation button,
        .contact button {
            background: #c77d00;
            border: none;
            color: #fff;
            padding: 16px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            transition: background 0.2s ease;
        }
        .reservation button:hover,
        .contact button:hover {
            background: #a96300;
        }
        .message-box {
            padding: 16px;
            border-radius: 12px;
            background: #fff7e6;
            color: #7a4a00;
            border: 1px solid #f2d8b4;
        }
        footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 25px 20px;
            margin-top: 60px;
        }
        @media (max-width: 800px) {
            .about-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#menu">Menu</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#reservation">Reservation</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <header id="home">
        <div class="container">
            <h1>Golden Spoon Restaurant</h1>
            <p>Delicious meals, warm atmosphere, and unforgettable dining.</p>
        </div>
    </header>

    <section id="menu" class="container">
        <div class="section-title">
            <h2>Our Menu</h2>
            <p>Explore our chef-crafted dishes made with fresh ingredients.</p>
        </div>
        <div class="menu-grid">
            <article class="menu-card">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80" alt="Pasta Dish">
                <div class="card-body">
                    <h3>Pasta Primavera <span class="highlight">$14</span></h3>
                    <p>Fresh vegetables, garlic, olive oil, and parmesan served with linguine.</p>
                </div>
            </article>
            <article class="menu-card">
                <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=800&q=80" alt="Grilled Steak">
                <div class="card-body">
                    <h3>Grilled Steak <span class="highlight">$22</span></h3>
                    <p>Perfectly seared steak with roasted potatoes and herb butter.</p>
                </div>
            </article>
            <article class="menu-card">
                <img src="https://images.unsplash.com/photo-1543352634-9361bb5fe14d?auto=format&fit=crop&w=800&q=80" alt="Fresh Salad">
                <div class="card-body">
                    <h3>Garden Salad <span class="highlight">$10</span></h3>
                    <p>Mixed greens, cherry tomatoes, cucumber, feta cheese, and balsamic.</p>
                </div>
            </article>
        </div>
    </section>

    <section id="about" class="container about">
        <div class="section-title">
            <h2>About Us</h2>
            <p>Learn why Golden Spoon is the best place to enjoy a memorable meal.</p>
        </div>
        <div class="about-grid">
            <div>
                <p>Golden Spoon Restaurant has been serving delicious meals with a focus on fresh ingredients and friendly service. Whether you want a cozy dinner or a celebration with family, our restaurant offers a welcoming setting and chef-inspired dishes.</p>
                <p>Our menu features a seasonal selection of appetizers, main courses, and desserts. We combine classic flavors with modern presentation to create a dining experience you will love.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1498654896293-37aacf113fd9?auto=format&fit=crop&w=900&q=80" alt="Restaurant interior">
        </div>
    </section>

    <section id="reservation" class="container reservation">
        <div class="section-title">
            <h2>Reservation</h2>
            <p>Book a table quickly and easily.</p>
        </div>
        <?php if ($reservationMessage): ?>
            <div class="message-box"><?php echo $reservationMessage; ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Your name" required>
            <input type="email" name="email" placeholder="Email address" required>
            <input type="number" name="people" min="1" value="2" required>
            <input type="date" name="date" required>
            <button type="submit" name="reserve">Reserve Now</button>
        </form>
    </section>

    <section id="contact" class="container contact">
        <div class="section-title">
            <h2>Contact</h2>
            <p>Get in touch or visit us today.</p>
        </div>
        <div class="about-grid">
            <div>
                <p><strong>Address:</strong> 123 Flavor Street, Food City</p>
                <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                <p><strong>Hours:</strong> Mon-Sun 11:00 AM - 10:00 PM</p>
                <p>We look forward to serving you fresh dishes and great hospitality.</p>
            </div>
            <form>
                <input type="text" placeholder="Your name" required>
                <input type="email" placeholder="Email address" required>
                <textarea rows="5" placeholder="Message"></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Golden Spoon Restaurant. All rights reserved.</p>
    </footer>
</body>
</html>
