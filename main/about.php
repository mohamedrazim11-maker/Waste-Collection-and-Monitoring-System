<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Municipal Waste Management System</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #333;
            overflow-x: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        /* HERO SECTION */

        .hero {
            width: 100%;
            min-height: 100vh;
            background:
                linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)),
                url('../assets/background.png');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px;
        }

        .hero-content {
            max-width: 900px;
            color: white;
            animation: fadeIn 1.2s ease;
        }

        .hero-content h1 {
            font-size: 60px;
            margin-bottom: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .hero-content p {
            font-size: 20px;
            line-height: 1.8;
            color: #e7e7e7;
            margin-bottom: 35px;
        }

        .hero-btn {
            display: inline-block;
            padding: 15px 35px;
            background: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            transition: 0.3s;
        }

        .hero-btn:hover {
            background: #27ae60;
            transform: translateY(-3px);
        }

        /* SECTION */

        section {
            padding: 90px 10%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 42px;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .section-title p {
            color: #666;
            font-size: 17px;
        }

        /* ABOUT */

        .about-grid {
            display: flex;
            justify-content: center;
        }

        .about-text {
            max-width: 900px;
            text-align: center;
        }

        .about-text h3 {
            font-size: 34px;
            margin-bottom: 25px;
            color: #0f172a;
        }

        .about-text p {
            line-height: 1.9;
            color: #555;
            margin-bottom: 18px;
            font-size: 16px;
            text-align: center;
        }

        .about-image {
            display: flex;
            justify-content: center;
        }

        .about-image img {
            max-width: 500px;
            width: 100%;
        }

        .about-text {
            padding: 10px 20px;
        }

        .about-text h3 {
            font-size: 34px;
            margin-bottom: 25px;
            color: #0f172a;
            text-align: left;
        }

        .about-text {
            max-width: 850px;
        }

        .about-text p {
            line-height: 1.9;
            color: #555;
            margin-bottom: 18px;
            font-size: 16px;
            text-align: center;
        }



        /* CARDS */

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .card {
            background: white;
            padding: 35px 25px;
            border-radius: 20px;
            text-align: center;
            transition: 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card-icon {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .card h3 {
            margin-bottom: 15px;
            color: #111827;
        }

        .card p {
            color: #666;
            line-height: 1.8;
        }

        /* STATS */

        .stats {
            background: #0f172a;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            text-align: center;
        }

        .stat-box h2 {
            font-size: 50px;
            color: #2ecc71;
            margin-bottom: 10px;
        }

        .stat-box p {
            font-size: 18px;
        }

        /* TEAM */

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .team-card:hover {
            transform: translateY(-8px);
        }

        .team-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .team-info {
            padding: 25px;
        }

        .team-info h3 {
            margin-bottom: 8px;
        }

        .team-info p {
            color: #777;
        }

        /* FOOTER */

        footer {
            background: #111827;
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        footer p {
            color: #cbd5e1;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 30px;
            background: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #27ae60;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width:768px) {

            .hero-content h1 {
                font-size: 38px;
            }

            .hero-content p {
                font-size: 16px;
            }

            .section-title h2 {
                font-size: 32px;
            }

        }
    </style>
</head>

<body>

    <!-- HERO -->

    <div class="hero">
        <div class="hero-content">
            <h1>Municipal Waste Collection Monitoring System</h1>

            <p>
                A centralized digital platform developed to improve waste collection,
                recycling management, complaint handling, and operational monitoring
                for modern municipal councils.
            </p>

            <a href="#about" class="hero-btn">Explore More</a>
        </div>
    </div>


    <!-- ABOUT SECTION -->

    <section id="about">

        <div class="section-title">
            <h2>About The Project</h2>
            <p>Smart solutions for modern municipal waste management</p>
        </div>

        <div class="about-grid">

            <div class="about-text">

                <h3>Smart Waste Collection & Monitoring</h3>

                <p>
                    The Municipal Waste Collection Monitoring System is a web-based
                    application developed by Group 8 for the Academic Year 2024/2025.
                    The system is designed to improve transparency, accountability,
                    and efficiency in municipal waste management services.
                </p>

                <p>
                    The platform allows residents to submit complaints and recycling
                    requests, while supervisors can assign collection tasks,
                    monitor field operations, and manage collection zones efficiently.
                </p>

                <p>
                    Administrators are provided with dashboards, analytics,
                    reports, and performance monitoring tools to support
                    effective decision-making and service improvement.
                </p>

            </div>

        </div>

    </section>


    <!-- FEATURES -->

    <section>

        <div class="section-title">
            <h2>Key Features</h2>
            <p>Powerful tools built for efficient waste management</p>
        </div>

        <div class="card-container">

            <div class="card">
                <div class="card-icon">📋</div>
                <h3>Complaint Management</h3>
                <p>Residents can report waste collection issues and track complaint status.</p>
            </div>

            <div class="card">
                <div class="card-icon">♻️</div>
                <h3>Recycling Requests</h3>
                <p>Citizens can request recycling collection services through the system.</p>
            </div>

            <div class="card">
                <div class="card-icon">🚛</div>
                <h3>Task Allocation</h3>
                <p>Supervisors can assign workers, vehicles, and collection schedules.</p>
            </div>

            <div class="card">
                <div class="card-icon">📊</div>
                <h3>Reports & Analytics</h3>
                <p>Administrators can monitor performance reports and operational data.</p>
            </div>
        </div>

    </section>



    <!-- STATS -->

    <section class="stats">

        <div class="stats-grid">

            <div class="stat-box">
                <h2>8</h2>
                <p>Project Members</p>
            </div>

            <div class="stat-box">
                <h2>3</h2>
                <p>User Roles</p>
            </div>

            <div class="stat-box">
                <h2>10+</h2>
                <p>System Modules</p>
            </div>

            <div class="stat-box">
                <h2>24/7</h2>
                <p>Platform Availability</p>
            </div>

        </div>

    </section>


    <!-- TEAM -->

    <section>

        <div class="section-title">
            <h2>Project Team</h2>
            <p>Developed by Group 8 - Academic Year 2024/2025</p>
        </div>

        <div class="team-grid">

            <div class="team-card">
                <div class="team-info">
                    <h3>Razim</h3>
                    <p>Project Leader / Coordinator</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-info">
                    <h3>Aysha</h3>
                    <p>Database Designer</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-info">
                    <h3>Aamir</h3>
                    <p>Frontend Designer</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-info">
                    <h3>Zumra</h3>
                    <p>JavaScript Developer</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-info">
                    <h3>Raskan</h3>
                    <p>PHP Backend Developer 1</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-info">
                    <h3>Shahim</h3>
                    <p>PHP Backend Developer 2</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-info">
                    <h3>Mariyam</h3>
                    <p>Supervisor Module Developer</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-info">
                    <h3>Amjad</h3>
                    <p>Reports & Testing Developer</p>
                </div>
            </div>

        </div>

        <section>

            <div class="section-title">
                <h2>Technology Stack</h2>
                <p>Technologies used to develop the system</p>
            </div>

            <div class="card-container">

                <div class="card">
                    <h3>Frontend</h3>
                    <p>HTML5, CSS3, JavaScript</p>
                </div>

                <div class="card">
                    <h3>Backend</h3>
                    <p>PHP</p>
                </div>

                <div class="card">
                    <h3>Database</h3>
                    <p>MySQL</p>
                </div>

                <div class="card">
                    <h3>Server</h3>
                    <p>Apache (XAMPP)</p>
                </div>

            </div>

        </section>