<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | Gloose</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/script_min.js"></script>
</head>
<body>

    <!-- Header -->
    <header class="glass">
        <div class="logo">GLOOSE</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#services">Services</a></li>
                <li><a href="booking.php" style="color: var(--primary);">Book Now</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Booking Section -->
    <section class="booking-section-page" style="padding: 150px 20px; min-height: 100vh; display: flex; justify-content: center; align-items: center; background: #1a1a1a;">
        <div class="booking-container glass">
            <h2>Book an Appointment</h2>
            <form id="bookingForm">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="john@example.com">
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+1 234 567 890">
                </div>
                <div class="form-group">
                    <label for="service">Select Service</label>
                    <select id="service" name="service" required>
                        <option value="">-- Choose a Service --</option>
                        <option value="Hair Styling">Hair Styling</option>
                        <option value="Facial">Facial Treatment</option>
                        <option value="Manicure">Manicure & Pedicure</option>
                        <option value="Massage">Full Body Massage</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="date">Date & Time</label>
                    <input type="datetime-local" id="date" name="date" required>
                </div>
                <button type="submit">Confirm Booking</button>
            </form>
            <div id="message" style="margin-top: 20px; text-align: center;"></div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Gloose Beauty Salon. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
