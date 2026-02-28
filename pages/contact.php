<?php include '../includes/header.php'; ?>

    <!-- Contact Hero Section -->
    <section class="contact-hero" id="contact">
        <div class="contact-hero-bg"></div>
        <div class="contact-hero-content">
            <h1>Get In Touch</h1>
            <p>Have questions or want to place a custom order? We'd love to hear from you!</p>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="contact-info">
        <div class="contact-info-content">
            <h2 class="section-title">Contact Information</h2>
            <p class="section-subtitle">Multiple ways to reach us</p>
            <div class="contact-info-grid">
                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Phone</h3>
                    <p>+1 (555) 123-4567</p>
                    <p>Mon-Fri: 9AM-6PM</p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email</h3>
                    <p>hello@sweetdelights.com</p>
                    <p>We respond within 24 hours</p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Location</h3>
                    <p>123 Sweet Street</p>
                    <p>Dessert Valley, CA 90210</p>
                </div>
                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Business Hours</h3>
                    <p>Mon-Fri: 9AM-6PM</p>
                    <p>Sat-Sun: 10AM-4PM</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form and Map Section -->
    <section class="contact-form-map">
        <div class="contact-form-map-content">
            <div class="contact-form-section">
                <h2 class="section-title">Send Us a Message</h2>
                <p class="section-subtitle">Fill out the form below and we'll get back to you soon</p>
                <form id="contactForm" class="contact-form" method="POST" action="">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                        <span class="error-message" id="nameError"></span>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                        <span class="error-message" id="emailError"></span>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" required>
                        <span class="error-message" id="subjectError"></span>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                        <span class="error-message" id="messageError"></span>
                    </div>
                    <button type="submit" class="submit-button">Send Message</button>
                </form>
            </div>
            <div class="map-section">
                <h2 class="section-title">Find Us</h2>
                <p class="section-subtitle">Visit our location</p>
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3304.7656249999997!2d-118.2436846847856!3d34.05223408060085!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2c75ddc27da13%3A0xe22fdf6f254608f4!2sLos%20Angeles%2C%20CA%2C%20USA!5e0!3m2!1sen!2s!4v1609459200000!5m2!1sen!2s"
                        width="100%"
                        height="400"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Contact Hero Section */
        .contact-hero {
            height: 60vh;
            background: linear-gradient(135deg, #ffd8e1 0%, #ffe5d9 50%, #ffeaa7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin-top: 80px;
        }

        .contact-hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1557804506-669a67965ba0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            opacity: 0.1;
        }

        .contact-hero-content {
            text-align: center;
            z-index: 2;
            padding: 2rem;
            animation: fadeInUp 1s ease;
            max-width: 800px;
        }

        .contact-hero h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 4rem;
            color: var(--dark-color);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .contact-hero p {
            font-size: 1.3rem;
            color: #555;
        }

        /* Contact Info Section */
        .contact-info {
            padding: 6rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .contact-info-content {
            text-align: center;
        }

        .contact-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2.5rem;
            margin-top: 4rem;
        }

        .contact-info-card {
            background: white;
            padding: 2.5rem 2rem;
            border-radius: 25px;
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .contact-info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            z-index: 2;
        }

        .contact-info-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .contact-info-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            transition: var(--transition);
        }

        .contact-info-card:hover .contact-info-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .contact-info-card h3 {
            color: var(--dark-color);
            margin-bottom: 1rem;
            font-size: 1.4rem;
        }

        .contact-info-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 0.5rem;
        }

        /* Contact Form and Map Section */
        .contact-form-map {
            padding: 6rem 5%;
            background: linear-gradient(135deg, #fff9f7 0%, #fff 100%);
        }

        .contact-form-map-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: start;
        }

        .contact-form-section, .map-section {
            background: white;
            padding: 3rem;
            border-radius: 25px;
            box-shadow: var(--shadow);
        }

        .contact-form {
            margin-top: 2rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #e1e1e1;
            border-radius: 15px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .error-message {
            display: block;
            color: #ff6b6b;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .error-message.show {
            opacity: 1;
        }

        .submit-button {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, var(--primary-color), #ff8fa3);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 10px 25px rgba(255, 107, 139, 0.3);
        }

        .submit-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 107, 139, 0.4);
        }

        .map-container {
            margin-top: 2rem;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .contact-hero h1 {
                font-size: 3.5rem;
            }

            .contact-form-map-content {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        @media (max-width: 768px) {
            .contact-hero h1, .about-hero h1 {
                font-size: 3rem;
            }

            .contact-hero p, .about-hero p {
                font-size: 1.2rem;
            }

            .contact-info-grid {
                grid-template-columns: 1fr;
            }

            .contact-form-section, .map-section {
                padding: 2rem;
            }
        }

        @media (max-width: 576px) {
            .contact-hero h1, .about-hero h1 {
                font-size: 2.5rem;
            }

            .contact-info-card {
                padding: 2rem 1.5rem;
            }

            .contact-info-icon {
                width: 70px;
                height: 70px;
                font-size: 1.5rem;
            }
        }
    </style>

    <script>
        // Form Validation
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();

            let isValid = true;

            // Name validation
            if (name === '') {
                showError('nameError', 'Name is required');
                isValid = false;
            } else if (name.length < 2) {
                showError('nameError', 'Name must be at least 2 characters');
                isValid = false;
            } else {
                hideError('nameError');
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === '') {
                showError('emailError', 'Email is required');
                isValid = false;
            } else if (!emailRegex.test(email)) {
                showError('emailError', 'Please enter a valid email address');
                isValid = false;
            } else {
                hideError('emailError');
            }

            // Subject validation
            if (subject === '') {
                showError('subjectError', 'Subject is required');
                isValid = false;
            } else if (subject.length < 5) {
                showError('subjectError', 'Subject must be at least 5 characters');
                isValid = false;
            } else {
                hideError('subjectError');
            }

            // Message validation
            if (message === '') {
                showError('messageError', 'Message is required');
                isValid = false;
            } else if (message.length < 10) {
                showError('messageError', 'Message must be at least 10 characters');
                isValid = false;
            } else {
                hideError('messageError');
            }

            if (isValid) {
                // Simulate form submission
                const submitButton = document.querySelector('.submit-button');
                const originalText = submitButton.textContent;
                submitButton.textContent = 'Sending...';
                submitButton.disabled = true;

                // Simulate AJAX submission
                setTimeout(() => {
                    alert('Thank you for your message! We\'ll get back to you soon.');
                    document.getElementById('contactForm').reset();
                    submitButton.textContent = originalText;
                    submitButton.disabled = false;
                }, 2000);
            }
        });

        function showError(elementId, message) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.classList.add('show');
        }

        function hideError(elementId) {
            const element = document.getElementById(elementId);
            element.classList.remove('show');
        }
    </script>

<?php include '../includes/footer.php'; ?>

<?php
// Server-side form processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];

    // Server-side validation
    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'Name is required and must be at least 2 characters';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }

    if (empty($subject) || strlen($subject) < 5) {
        $errors[] = 'Subject is required and must be at least 5 characters';
    }

    if (empty($message) || strlen($message) < 10) {
        $errors[] = 'Message is required and must be at least 10 characters';
    }

    if (empty($errors)) {
        // In a real application, you would send an email here
        // For now, we'll just log it or handle it appropriately
        $to = 'hello@sweetdelights.com';
        $email_subject = 'Contact Form: ' . $subject;
        $email_message = "Name: $name\nEmail: $email\n\n$message";
        $headers = "From: $email";

        // mail($to, $email_subject, $email_message, $headers);

        // For demo purposes, we'll just output a success message
        echo '<script>alert("Thank you for your message! We will get back to you soon.");</script>';
    } else {
        // Handle errors - in a real app, you'd display them
        foreach ($errors as $error) {
            echo '<script>alert("' . $error . '");</script>';
        }
    }
}
?>