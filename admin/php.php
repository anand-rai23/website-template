<?php
// Sample data - in a real application this would come from a database
$events = [
    [
        'id' => 1,
        'title' => 'Annual Tech Fest',
        'date' => 'Oct 15-17, 2023',
        'description' => 'Join us for the biggest technology festival of the year with workshops, hackathons, and tech talks.',
        'location' => 'Main Auditorium',
        'registered' => 120,
        'image' => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/8a926f0b-a5e6-47d6-b328-061de9b0aa3e.png',
        'category' => 'technical'
    ],
    [
        'id' => 2,
        'title' => 'Cultural Night',
        'date' => 'Nov 5, 2023',
        'description' => 'Experience a night of diverse cultural performances, food, and traditions from around the world.',
        'location' => 'College Grounds',
        'registered' => 200,
        'image' => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d679e6cf-785a-49f1-aa8c-6f20330d97d3.png',
        'category' => 'cultural'
    ],
    [
        'id' => 3,
        'title' => 'Career Fair 2023',
        'date' => 'Dec 10, 2023',
        'description' => 'Connect with top employers and explore internship and job opportunities across various industries.',
        'location' => 'Conference Hall',
        'registered' => 350,
        'image' => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2ec6664d-83f1-4c21-b4dc-4e13711be4a5.png',
        'category' => 'academic'
    ],
    [
        'id' => 4,
        'title' => 'Web Development Workshop',
        'date' => 'Sep 25, 2023',
        'description' => 'Hands-on workshop on modern web development techniques and frameworks.',
        'location' => 'Computer Lab 3',
        'registered' => 45,
        'image' => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/908e9094-6588-4a6c-a30a-9fbeb5b1c59d.png',
        'category' => 'technical'
    ],
    [
        'id' => 5,
        'title' => 'Science Symposium',
        'date' => 'Nov 18, 2023',
        'description' => 'Presentation of research papers and innovative projects from science departments.',
        'location' => 'Science Block',
        'registered' => 85,
        'image' => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f336629c-217e-4e9f-bd05-3b551316346a.png',
        'category' => 'academic'
    ],
    [
        'id' => 6,
        'title' => 'Music Festival',
        'date' => 'Dec 2, 2023',
        'description' => 'A day of live performances from student bands and guest artists.',
        'location' => 'Amphitheater',
        'registered' => 180,
        'image' => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c5851918-1889-4287-950b-1c625bbfdeb2.png',
        'category' => 'cultural'
    ]
];

$categories = [
    'technical' => ['name' => 'Technical', 'icon' => 'fas fa-laptop-code', 'color' => '#4361ee'],
    'cultural' => ['name' => 'Cultural', 'icon' => 'fas fa-music', 'color' => '#f72585'],
    'academic' => ['name' => 'Academic', 'icon' => 'fas fa-graduation-cap', 'color' => '#3a0ca3'],
    'sports' => ['name' => 'Sports', 'icon' => 'fas fa-running', 'color' => '#4cc9f0']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniEvents - College Event Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --primary-light: #4895ef;
            --secondary: #f72585;
            --accent: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #f9c74f;
            --danger: #e63946;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --font-heading: 'Poppins', sans-serif;
            --font-body: 'Montserrat', sans-serif;
            --transition: all 0.3s ease-in-out;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 10px 25px rgba(0, 0, 0, 0.15);
            --radius: 12px;
            --gradient-primary: linear-gradient(135deg, var(--primary), var(--primary-dark));
            --gradient-secondary: linear-gradient(135deg, var(--secondary), #d81159);
            --gradient-accent: linear-gradient(135deg, var(--accent), #3f37c9);
        }

        body {
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
            font-family: var(--font-body);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            font-weight: 700;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: var(--gradient-primary);
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        header.scrolled {
            padding: 10px 0;
            background: rgba(67, 97, 238, 0.95);
            backdrop-filter: blur(10px);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 28px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .logo i {
            margin-right: 12px;
            color: var(--accent);
            font-size: 32px;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
            position: relative;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            font-size: 16px;
            position: relative;
        }

        .nav-links a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--accent);
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a:hover:after {
            width: 100%;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-body);
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--gradient-secondary);
            color: white;
            box-shadow: 0 4px 10px rgba(247, 37, 133, 0.3);
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid white;
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(247, 37, 133, 0.4);
        }

        .btn-outline:hover {
            background-color: white;
            color: var(--primary);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 150px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            font-weight: 800;
            line-height: 1.2;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 1.3rem;
            margin: 0 auto 40px;
            max-width: 700px;
            font-weight: 400;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Events Section */
        .section-title {
            text-align: center;
            margin: 70px 0 40px;
            color: var(--primary-dark);
            font-size: 2.5rem;
            font-weight: 800;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: var(--gradient-secondary);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 30px;
            padding: 20px 0;
        }

        .event-card {
            background-color: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .event-category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.95);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .event-image-container {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .event-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-image {
            transform: scale(1.05);
        }

        .event-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .event-date {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 12px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .event-title {
            font-size: 1.4rem;
            margin-bottom: 12px;
            color: var(--primary-dark);
            font-weight: 700;
            line-height: 1.3;
        }

        .event-desc {
            color: var(--gray);
            margin-bottom: 20px;
            flex-grow: 1;
            line-height: 1.6;
        }

        .event-meta {
            display: flex;
            justify-content: space-between;
            color: var(--gray);
            font-size: 0.9rem;
            padding-top: 15px;
            border-top: 1px solid var(--gray-light);
        }

        .event-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Categories Section */
        .categories {
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
            padding: 80px 0;
            position: relative;
        }

        .categories:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }

        .category-card {
            background: white;
            padding: 30px 25px;
            border-radius: var(--radius);
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .category-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-primary);
            transition: var(--transition);
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        .category-card:hover:before {
            height: 100%;
            opacity: 0.05;
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            transition: var(--transition);
        }

        .category-card:hover .category-icon {
            background: var(--gradient-primary);
            color: white;
            transform: scale(1.1);
        }

        .category-card h3 {
            font-size: 1.4rem;
            margin-bottom: 12px;
            color: var(--primary-dark);
        }

        .category-card p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Features Section */
        .features {
            padding: 80px 0;
            background: white;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 40px;
        }

        .feature-card {
            text-align: center;
            padding: 30px 25px;
            border-radius: var(--radius);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .feature-card:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-accent);
            transition: var(--transition);
            z-index: -1;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .feature-card:hover:after {
            height: 100%;
            opacity: 0.05;
        }

        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 25px;
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(67, 97, 238, 0.1);
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            background: var(--gradient-primary);
            color: white;
            transform: rotateY(180deg);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--primary-dark);
        }

        .feature-card p {
            color: var(--gray);
            line-height: 1.7;
        }

        /* Filter and Search */
        .filters {
            background: white;
            padding: 25px;
            border-radius: var(--radius);
            margin: 30px 0;
            box-shadow: var(--shadow);
        }

        .filter-container {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }

        .filter-btn {
            padding: 10px 20px;
            border-radius: 50px;
            border: none;
            background: var(--gray-light);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
        }

        .filter-btn:hover:not(.active) {
            background: var(--primary-light);
            color: white;
        }

        /* Newsletter Section */
        .newsletter {
            background: var(--gradient-primary);
            padding: 80px 0;
            color: white;
            text-align: center;
        }

        .newsletter-content {
            max-width: 600px;
            margin: 0 auto;
        }

        .newsletter h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
        }

        .newsletter p {
            margin-bottom: 30px;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .newsletter-form {
            display: flex;
            gap: 15px;
            max-width: 500px;
            margin: 0 auto;
        }

        .newsletter-input {
            flex: 1;
            padding: 15px 20px;
            border: none;
            border-radius: 50px;
            font-family: var(--font-body);
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Stats Section */
        .stats {
            padding: 80px 0;
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }

        .stat-item {
            padding: 30px 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
            font-family: var(--font-heading);
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 80px 0 30px;
            position: relative;
        }

        footer:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-secondary);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-heading {
            font-size: 1.3rem;
            margin-bottom: 25px;
            color: var(--accent);
            position: relative;
            padding-bottom: 10px;
        }

        .footer-heading:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--accent);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #444;
            color: #aaa;
            font-size: 0.9rem;
        }

        /* Scroll to top button */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-secondary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
            z-index: 999;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .scroll-top.active {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            transform: translateY(-5px);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate {
            animation: fadeIn 0.6s ease forwards;
        }

        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }

        /* Responsive Design */
        @media (max-width: 992px) {
            .nav-links {
                display: none;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }
            
            .filter-container {
                flex-direction: column;
                align-items: stretch;
            }
            
            .newsletter-form {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 100px 0;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .events-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .auth-buttons {
                display: none;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header id="header">
        <div class="container">
            <nav>
                <div class="logo">
                    <i class="fas fa-calendar-alt"></i>
                    <span>UniEvents</span>
                </div>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Events</a></li>
                    <li><a href="#">Categories</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
                <div class="auth-buttons">
                    <button class="btn btn-outline"><i class="fas fa-sign-in-alt"></i> Login</button>
                    <button class="btn btn-primary"><i class="fas fa-user-plus"></i> Register</button>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Manage College Events with Ease</h1>
                <p>UniEvents is a comprehensive platform for organizing, promoting, and managing college events, from academic conferences to cultural festivals.</p>
                <div class="hero-buttons">
                    <button class="btn btn-primary"><i class="fas fa-calendar-day"></i> Explore Events</button>
                    <button class="btn btn-outline"><i class="fas fa-video"></i> Watch Demo</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item animate">
                    <div class="stat-number" data-count="256">0</div>
                    <div class="stat-label">Events Created</div>
                </div>
                <div class="stat-item animate delay-1">
                    <div class="stat-number" data-count="12">0</div>
                    <div class="stat-label">Categories</div>
                </div>
                <div class="stat-item animate delay-2">
                    <div class="stat-number" data-count="5420">0</div>
                    <div class="stat-label">Students Registered</div>
                </div>
                <div class="stat-item animate delay-3">
                    <div class="stat-number" data-count="98">0</div>
                    <div class="stat-label">% Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section class="container">
        <h2 class="section-title">Upcoming Events</h2>
        
        <!-- Filters -->
        <div class="filters">
            <div class="filter-container">
                <button class="filter-btn active"><i class="fas fa-layer-group"></i> All Events</button>
                <?php foreach ($categories as $key => $category): ?>
                    <button class="filter-btn"><i class="<?= $category['icon'] ?>"></i> <?= $category['name'] ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="events-grid">
            <?php foreach ($events as $event): ?>
                <div class="event-card animate">
                    <div class="event-category-badge"><?= $categories[$event['category']]['name'] ?></div>
                    <div class="event-image-container">
                        <img src="<?= $event['image'] ?>" alt="Poster for <?= $event['title'] ?>" class="event-image">
                    </div>
                    <div class="event-content">
                        <div class="event-date"><i class="far fa-calendar-alt"></i> <?= $event['date'] ?></div>
                        <h3 class="event-title"><?= $event['title'] ?></h3>
                        <p class="event-desc"><?= $event['description'] ?></p>
                        <div class="event-meta">
                            <span><i class="fas fa-map-marker-alt"></i> <?= $event['location'] ?></span>
                            <span><i class="fas fa-users"></i> <?= $event['registered'] ?> Registered</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories">
        <div class="container">
            <h2 class="section-title">Event Categories</h2>
            <div class="categories-grid">
                <?php foreach ($categories as $key => $category): ?>
                    <div class="category-card animate">
                        <div class="category-icon">
                            <i class="<?= $category['icon'] ?>"></i>
                        </div>
                        <h3><?= $category['name'] ?></h3>
                        <p>Events related to <?= $category['name'] ?> activities and competitions</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Why Choose UniEvents</h2>
            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-card animate">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Easy Scheduling</h3>
                    <p>Schedule and manage events with our intuitive calendar system and avoid conflicts.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card animate delay-1">
                    <div class="feature-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <h3>Online Registration</h3>
                    <p>Create customizable registration forms and sell tickets online with ease.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card animate delay-2">
                    <div class="feature-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3>Event Promotion</h3>
                    <p>Promote your events through email campaigns and social media integration.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content">
                <h2>Stay Updated with Our Events</h2>
                <p>Subscribe to our newsletter to receive updates about upcoming events, registration deadlines, and more.</p>
                <form class="newsletter-form">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <!-- About -->
                <div>
                    <h3 class="footer-heading">About UniEvents</h3>
                    <p>UniEvents is a comprehensive event management system designed specifically for colleges and universities.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Upcoming Events</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Past Events</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Create Event</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Admin Dashboard</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="footer-heading">Contact Us</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> 123 College Avenue, Campus Town</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> (555) 123-4567</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> info@unievents.edu</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>© 2023 UniEvents. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script>
        // JavaScript for interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Header scroll effect
            const header = document.getElementById('header');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });

            // Filter functionality
            const filterButtons = document.querySelectorAll('.filter-btn');
            const eventCards = document.querySelectorAll('.event-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.textContent.toLowerCase().trim();
                    
                    // Show/hide events based on filter
                    eventCards.forEach(card => {
                        if (filterValue === 'all events') {
                            card.style.display = 'block';
                        } else {
                            const category = card.querySelector('.event-category-badge').textContent.toLowerCase();
                            if (category === filterValue) {
                                card.style.display = 'block';
                            } else {
                                card.style.display = 'none';
                            }
                        }
                    });
                });
            });

            // Scroll to top button
            const scrollButton = document.getElementById('scrollTop');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    scrollButton.classList.add('active');
                } else {
                    scrollButton.classList.remove('active');
                }
            });

            scrollButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Animation on scroll
            const animateElements = document.querySelectorAll('.animate');
            
            function checkScroll() {
                animateElements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.3;
                    
                    if (elementPosition < screenPosition) {
                        element.style.opacity = 1;
                        element.style.transform = 'translateY(0)';
                    }
                });
            }
            
            // Initial check
            checkScroll();
            
            // Check on scroll
            window.addEventListener('scroll', checkScroll);

            // Counter animation for stats
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;
            
            function animateCounters() {
                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-count'));
                    const count = parseInt(counter.innerText);
                    const increment = Math.ceil(target / speed);
                    
                    if (count < target) {
                        counter.innerText = count + increment;
                        setTimeout(animateCounters, 1);
                    } else {
                        counter.innerText = target;
                    }
                });
            }
            
            // Start counter animation when stats section is in view
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(document.querySelector('.stats'));
        });
    </script>
</body>
</html>