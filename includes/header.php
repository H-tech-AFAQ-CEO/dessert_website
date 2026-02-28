<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/dessert_website/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title>Sweet Delights - Premium Desserts, Ice Cream & Chocolates</title>
    <meta name="description" content="Indulge in premium desserts, artisanal ice cream, and gourmet chocolates. Freshly made daily with the finest ingredients. Fast delivery and custom orders available.">
    <meta name="keywords" content="desserts, ice cream, chocolates, premium sweets, bakery, cakes, cookies, gourmet desserts, artisanal ice cream">
    <meta name="author" content="Sweet Delights">
    <meta property="og:title" content="Sweet Delights - Premium Desserts & Ice Cream">
    <meta property="og:description" content="Indulge in premium desserts, artisanal ice cream, and gourmet chocolates.">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://img.icons8.com/color/96/000000/ice-cream-cone.png">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

    <!-- Chatbot Styles -->
    <link rel="stylesheet" href="assets/css/chatbot.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #ff6b8b;
            --secondary-color: #ffd166;
            --accent-color: #06d6a0;
            --dark-color: #2d3436;
            --light-color: #fef8f4;
            --text-color: #333;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        /* Header & Navigation */
        header {
            position: fixed;
            width: 100%;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
            transition: var(--transition);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo i {
            animation: spin 8s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            position: relative;
            padding: 0.5rem 0;
            transition: var(--transition);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
            transition: width 0.4s ease;
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-icons {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-icons i {
            font-size: 1.3rem;
            color: var(--dark-color);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            padding: 0.5rem;
            border-radius: 50%;
        }

        .nav-icons i:hover {
            color: var(--primary-color);
            background: rgba(255, 107, 139, 0.1);
            transform: translateY(-3px);
        }

        .cart-badge {
            position: relative;
        }

        .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark-color);
            transition: var(--transition);
        }

        .menu-toggle:hover {
            color: var(--primary-color);
        }

        /* Cart Sidebar */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 380px;
            height: 100vh;
            background: white;
            z-index: 2000;
            box-shadow: -10px 0 30px rgba(0,0,0,0.1);
            transition: right 0.5s ease;
            display: flex;
            flex-direction: column;
        }

        .cart-sidebar.active {
            right: 0;
        }

        .cart-header {
            padding: 2rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header h3 {
            font-size: 1.8rem;
            color: var(--dark-color);
        }

        .close-cart {
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
            transition: var(--transition);
        }

        .close-cart:hover {
            color: var(--primary-color);
            transform: rotate(90deg);
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
        }

        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 15px;
            object-fit: cover;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .cart-item-price {
            color: var(--primary-color);
            font-weight: 700;
        }

        .cart-item-remove {
            color: #ff6b6b;
            cursor: pointer;
            transition: var(--transition);
        }

        .cart-item-remove:hover {
            color: #ff3838;
            transform: scale(1.2);
        }

        .cart-footer {
            padding: 2rem;
            border-top: 1px solid #eee;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .checkout-button {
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
        }

        .checkout-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 139, 0.3);
        }

        /* Hero Section */
        .hero {
            margin-top: 80px;
            height: 90vh;
            background: linear-gradient(135deg, #ffd8e1 0%, #ffe5d9 50%, #ffeaa7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            opacity: 0.15;
        }

        .hero-content {
            text-align: center;
            z-index: 2;
            padding: 2rem;
            animation: fadeInUp 1s ease;
            max-width: 800px;
        }

        .hero h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 5rem;
            color: var(--dark-color);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .hero p {
            font-size: 1.5rem;
            color: #555;
            margin-bottom: 2rem;
        }

        .cta-button {
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, var(--primary-color), #ff8fa3);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(255, 107, 139, 0.3);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ff8fa3, var(--primary-color));
            transition: all 0.5s ease;
            z-index: -1;
        }

        .cta-button:hover::before {
            left: 0;
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 107, 139, 0.4);
        }

        .floating-element {
            position: absolute;
            animation: float 6s ease-in-out infinite;
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.1));
        }

        .float-1 {
            top: 10%;
            left: 10%;
            font-size: 4rem;
            animation-delay: 0s;
        }

        .float-2 {
            top: 20%;
            right: 15%;
            font-size: 3.5rem;
            animation-delay: 1s;
        }

        .float-3 {
            bottom: 15%;
            left: 15%;
            font-size: 3rem;
            animation-delay: 2s;
        }

        .float-4 {
            bottom: 20%;
            right: 10%;
            font-size: 4.5rem;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg) scale(1); }
            50% { transform: translateY(-30px) rotate(5deg) scale(1.1); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Features Section */
        .features {
            padding: 6rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2.5rem;
            margin-top: 4rem;
        }

        .feature-card {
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

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            z-index: 2;
        }

        .feature-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .feature-card i {
            font-size: 3.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            transition: var(--transition);
        }

        .feature-card:hover i {
            transform: scale(1.2) rotate(5deg);
        }

        .feature-card h3 {
            font-size: 1.6rem;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        .section-title {
            text-align: center;
            font-size: 2.8rem;
            color: var(--dark-color);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .section-subtitle {
            text-align: center;
            color: #666;
            font-size: 1.2rem;
            max-width: 700px;
            margin: 1rem auto 0;
        }

        /* Products Section */
        .products {
            padding: 6rem 5%;
            background: linear-gradient(135deg, #fff9f7 0%, #fff 100%);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 3rem;
            max-width: 1400px;
            margin: 4rem auto 0;
        }

        .product-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
            box-shadow: var(--shadow);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 280px;
            background: linear-gradient(135deg, #ffd8e1, #ffe5d9);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, var(--accent-color), #06c);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 3;
        }

        .product-info {
            padding: 2rem;
        }

        .product-category {
            color: var(--primary-color);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .product-name {
            font-size: 1.6rem;
            margin: 0.5rem 0;
            color: var(--dark-color);
        }

        .product-description {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: 700;
        }

        .add-to-cart {
            background: linear-gradient(135deg, var(--primary-color), #ff8fa3);
            color: white;
            border: none;
            padding: 0.8rem 1.8rem;
            border-radius: 25px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .add-to-cart:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(255, 107, 139, 0.3);
        }

        /* Categories Section */
        .categories {
            padding: 6rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 4rem;
        }

        .category-card {
            position: relative;
            height: 350px;
            border-radius: 25px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .category-card:hover {
            transform: scale(1.05);
        }

        .category-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .category-card:hover .category-image {
            transform: scale(1.1);
        }

        .category-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.7));
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2.5rem;
            color: white;
        }

        .category-title {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .category-count {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Testimonials Section */
        .testimonials {
            padding: 6rem 5%;
            background: linear-gradient(135deg, #ffd8e1 0%, #ffe5d9 100%);
        }

        .testimonials-slider {
            max-width: 1200px;
            margin: 4rem auto 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
        }

        .testimonial-card {
            background: white;
            padding: 2.5rem;
            border-radius: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .testimonial-card:hover {
            transform: translateY(-10px);
        }

        .testimonial-rating {
            color: var(--secondary-color);
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }

        .testimonial-text {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 2rem;
            font-style: italic;
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-color);
        }

        .author-info h4 {
            color: var(--dark-color);
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
        }

        .author-info p {
            color: #666;
            font-size: 0.9rem;
        }

        /* Newsletter Section */
        .newsletter {
            padding: 6rem 5%;
            background: linear-gradient(135deg, var(--primary-color), #ff8fa3);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .newsletter::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            opacity: 0.1;
            z-index: 1;
        }

        .newsletter-content {
            position: relative;
            z-index: 2;
        }

        .newsletter h2 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .newsletter p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .newsletter-form {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            gap: 1rem;
        }

        .newsletter-input {
            flex: 1;
            padding: 1.2rem 1.8rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            outline: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .newsletter-button {
            padding: 1.2rem 2.5rem;
            background: white;
            color: var(--primary-color);
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .newsletter-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        /* Footer */
        footer {
            background: var(--dark-color);
            color: white;
            padding: 4rem 5% 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            max-width: 1400px;
            margin: 0 auto 3rem;
        }

        .footer-section h3 {
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            color: white;
            position: relative;
            padding-bottom: 0.8rem;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.8rem;
        }

        .footer-section a {
            color: #dfe6e9;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }

        .footer-section a:hover {
            color: var(--primary-color);
            transform: translateX(5px);
        }

        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-icons a {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #dfe6e9;
        }

        /* About Page Styles */
        .about-hero {
            height: 60vh;
            background: linear-gradient(135deg, #ffd8e1 0%, #ffe5d9 50%, #ffeaa7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin-top: 80px;
        }

        .about-hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            opacity: 0.1;
        }

        .about-hero-content {
            text-align: center;
            z-index: 2;
            padding: 2rem;
            animation: fadeInUp 1s ease;
            max-width: 800px;
        }

        .about-hero h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 4rem;
            color: var(--dark-color);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .about-hero p {
            font-size: 1.3rem;
            color: #555;
        }

        .history {
            padding: 6rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .history-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-top: 4rem;
        }

        .history-text h3 {
            color: var(--dark-color);
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .history-text p {
            margin-bottom: 1.5rem;
            line-height: 1.7;
            color: #555;
        }

        .history-image {
            text-align: center;
        }

        .history-img {
            width: 100%;
            max-width: 500px;
            border-radius: 25px;
            box-shadow: var(--shadow);
        }

        .mission {
            padding: 6rem 5%;
            background: linear-gradient(135deg, #fff9f7 0%, #fff 100%);
        }

        .mission-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .mission-text h2 {
            margin-bottom: 1rem;
        }

        .mission-text p {
            margin-bottom: 1.5rem;
            line-height: 1.7;
            color: #555;
        }

        .mission-list {
            list-style: none;
            padding: 0;
        }

        .mission-list li {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            color: #555;
        }

        .mission-list i {
            color: var(--accent-color);
            font-size: 1.2rem;
        }

        .mission-image {
            text-align: center;
        }

        .mission-img {
            width: 100%;
            max-width: 500px;
            border-radius: 25px;
            box-shadow: var(--shadow);
        }

        .team {
            padding: 6rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            margin-top: 4rem;
        }

        .team-member {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            transition: var(--transition);
            box-shadow: var(--shadow);
            text-align: center;
        }

        .team-member:hover {
            transform: translateY(-10px);
        }

        .member-image {
            width: 150px;
            height: 150px;
            margin: 2rem auto 1rem;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid var(--primary-color);
        }

        .member-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .member-info {
            padding: 0 2rem 2rem;
        }

        .member-info h3 {
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .member-role {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .member-bio {
            color: #666;
            line-height: 1.6;
        }

        .values {
            padding: 6rem 5%;
            background: linear-gradient(135deg, #ffd8e1 0%, #ffe5d9 100%);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            max-width: 1400px;
            margin: 4rem auto 0;
        }

        .value-card {
            background: white;
            padding: 2.5rem 2rem;
            border-radius: 25px;
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .value-card:hover {
            transform: translateY(-10px);
        }

        .value-icon {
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
        }

        .value-card h3 {
            color: var(--dark-color);
            margin-bottom: 1rem;
        }

        .value-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Gallery Styles */
        .gallery-hero {
            height: 50vh;
            background: linear-gradient(135deg, #ffd8e1 0%, #ffe5d9 50%, #ffeaa7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin-top: 80px;
        }

        .gallery-hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1551024506-0bccd828d307?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            opacity: 0.1;
        }

        .gallery-hero-content {
            text-align: center;
            z-index: 2;
            padding: 2rem;
            animation: fadeInUp 1s ease;
            max-width: 800px;
        }

        .gallery-hero h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 4rem;
            color: var(--dark-color);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .gallery-hero p {
            font-size: 1.3rem;
            color: #555;
        }

        .gallery {
            padding: 6rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }

        .gallery-item {
            position: relative;
            border-radius: 25px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
            aspect-ratio: 1;
        }

        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover .gallery-image {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.7));
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .gallery-like {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1.2rem;
            color: #666;
        }

        .gallery-like:hover {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }

        .gallery-like.liked {
            background: var(--primary-color);
            color: white;
        }

        .gallery-like.liked i {
            animation: heartPulse 0.6s ease;
        }

        @keyframes heartPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }

        .gallery-comments {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1.2rem;
            color: #666;
        }

        .gallery-comments:hover {
            background: var(--accent-color);
            color: white;
            transform: scale(1.1);
        }

        .like-count, .comment-count {
            position: absolute;
            top: -10px;
            right: -10px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* Lightbox */
        .lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 3000;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .lightbox.active {
            display: flex;
            opacity: 1;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }

        .lightbox-image {
            max-width: 100%;
            max-height: 100%;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }

        .lightbox-close {
            position: absolute;
            top: -20px;
            right: -20px;
            background: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.5rem;
            color: #333;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .lightbox-close:hover {
            background: var(--primary-color);
            color: white;
            transform: rotate(90deg);
        }

        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.5rem;
            color: #333;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .lightbox-nav:hover {
            background: var(--primary-color);
            color: white;
        }

        .lightbox-prev {
            left: -80px;
        }

        .lightbox-next {
            right: -80px;
        }

        .lightbox-info {
            position: absolute;
            bottom: -80px;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
        }

        .lightbox-caption {
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .lightbox-actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .lightbox-like, .lightbox-comment {
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 25px;
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
            color: #333;
        }

        .lightbox-like:hover {
            background: var(--primary-color);
            color: white;
        }

        .lightbox-comment:hover {
            background: var(--accent-color);
            color: white;
        }

        /* Comments Modal */
        .comments-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 4000;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .comments-modal.active {
            display: flex;
            opacity: 1;
        }

        .comments-content {
            background: white;
            border-radius: 25px;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .comments-header {
            padding: 2rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .comments-header h3 {
            color: var(--dark-color);
            font-size: 1.5rem;
        }

        .comments-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
            transition: var(--transition);
        }

        .comments-close:hover {
            color: var(--primary-color);
            transform: rotate(90deg);
        }

        .comments-body {
            padding: 2rem;
            max-height: 400px;
            overflow-y: auto;
        }

        .comment {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f5f5f5;
        }

        .comment:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .comment-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .comment-content {
            flex: 1;
        }

        .comment-author {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.3rem;
        }

        .comment-text {
            color: #555;
            line-height: 1.4;
        }

        .add-comment {
            padding: 2rem;
            border-top: 1px solid #eee;
        }

        .comment-form {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .comment-input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #eee;
            border-radius: 25px;
            outline: none;
            resize: none;
            font-family: inherit;
            transition: var(--transition);
        }

        .comment-input:focus {
            border-color: var(--primary-color);
        }

        .comment-submit {
            background: linear-gradient(135deg, var(--primary-color), #ff8fa3);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 1rem 1.5rem;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
        }

        .comment-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 107, 139, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 4rem;
            }
            
            .section-title {
                font-size: 2.5rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: white;
                flex-direction: column;
                padding: 3rem;
                transition: left 0.5s ease;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                z-index: 999;
            }

            .nav-links.active {
                left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .hero h1, .about-hero h1 {
                font-size: 3rem;
            }

            .hero p, .about-hero p {
                font-size: 1.2rem;
            }

            .newsletter-form {
                flex-direction: column;
            }

            .floating-element {
                font-size: 2.5rem;
            }

            .cart-sidebar {
                width: 100%;
                right: -100%;
            }

            .testimonials-slider {
                grid-template-columns: 1fr;
            }

            .history-content, .mission-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 2rem;
            }

            .values-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero h1, .about-hero h1 {
                font-size: 2.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .categories-grid {
                grid-template-columns: 1fr;
            }

            .product-footer {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .add-to-cart {
                width: 100%;
                justify-content: center;
            }

            .history-content, .mission-content {
                gap: 1.5rem;
            }

            .team-grid {
                grid-template-columns: 1fr;
            }

            .member-image {
                width: 120px;
                height: 120px;
            }

            .value-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Cart Sidebar -->
    <div class="cart-sidebar">
        <div class="cart-header">
            <h3>Your Cart</h3>
            <div class="close-cart">
                <i class="fas fa-times"></i>
            </div>
        </div>
        <div class="cart-items">
            <!-- Cart items will be added dynamically -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span class="total-price">$0.00</span>
            </div>
            <button class="checkout-button">Checkout</button>
        </div>
    </div>

    <!-- Header -->
    <header>
        <nav>
            <div class="logo">
                <i class="fas fa-ice-cream"></i>
                Sweet Delights
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="pages/shop.php">Shop</a></li>
                <li><a href="pages/about.php">About</a></li>
                <li><a href="pages/contact.php">Contact</a></li>
                <li><a href="pages/gallery.php">Gallery</a></li>
            </ul>
            <div class="nav-icons">
                <i class="fas fa-search"></i>
                <i class="fas fa-heart"></i>
                <div class="cart-badge">
                    <i class="fas fa-shopping-cart cart-icon"></i>
                    <span class="badge">0</span>
                </div>
                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>
    </header>