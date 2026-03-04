<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Exam Management System</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        body {
            background: #f4f8ff;
            color: #333;
        }

        /* HEADER */
        header {
            background: linear-gradient(135deg, #0f4c81, #1e88e5);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
        }

        .logo {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }

        nav a {
            margin-left: 20px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            padding: 8px 14px;
            border-radius: 6px;
            transition: 0.3s;
        }

        nav a:hover {
            background: rgba(255,255,255,0.2);
        }

        .login-btn {
            background: #ffffff;
            color: #1e88e5 !important;
        }

        .login-btn:hover {
            background: #e3f2fd;
        }

        /* SECTIONS */
        section {
            padding: 70px 20px;
            text-align: center;
        }

        /* HOME */
        #home {
            background: linear-gradient(135deg, #1e88e5, #42a5f5);
            color: #fff;
        }

        #home h1 {
            font-size: 40px;
            margin-bottom: 20px;
        }

        #home p {
            max-width: 700px;
            margin: auto;
            font-size: 18px;
        }

        /* ABOUT */
        #about {
            background: #ffffff;
        }

        #about h2 {
            color: #1e88e5;
            margin-bottom: 20px;
        }

        /* CONTACT */
        #contact {
            background: #e3f2fd;
        }

        #contact h2 {
            color: #0f4c81;
            margin-bottom: 20px;
        }

        /* FOOTER */
        footer {
            background: #0f4c81;
            color: #fff;
            text-align: center;
            padding: 15px;
        }



        /* ===== EXTRA HOVER EFFECTS (NO OTHER CHANGE) ===== */

/* Section hover (soft lift effect) */
section:hover {
    transition: 0.3s ease;
}

/* Home section hover */
#home:hover {
    background: linear-gradient(135deg, #1565c0, #1e88e5);
}

/* About section hover */
#about:hover {
    background: #f8fbff;
}

/* Contact section hover */
#contact:hover {
    background: #dbeeff;
}

/* Footer hover */
footer:hover {
    background: #09345f;
}

/* Logo hover */
.logo:hover {
    color: #e3f2fd;
    cursor: pointer;
}

/* Smooth hover animation for all links */
nav a {
    transition: all 0.3s ease;
}





/* ===== GLOBAL SMOOTHNESS ===== */
html {
    scroll-behavior: smooth;
}

/* ===== HEADER SLIDE DOWN ===== */
header {
    animation: slideDown 0.8s ease-in-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== HOME TEXT FLOAT EFFECT ===== */
#home h1 {
    animation: floatText 3s ease-in-out infinite;
}

@keyframes floatText {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

/* ===== SECTION FADE-IN ===== */
section {
    animation: fadeUp 1s ease both;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== NAV LINK UNDERLINE ANIMATION ===== */
nav a {
    position: relative;
    overflow: hidden;
}

nav a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 3px;
    background: #ffffff;
    transition: 0.3s;
}

nav a:hover::after {
    width: 100%;
}

/* ===== BUTTON PULSE EFFECT ===== */
.login-btn {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(30,136,229,0.6);
    }
    70% {
        box-shadow: 0 0 0 12px rgba(30,136,229,0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(30,136,229,0);
    }
}

/* ===== CONTACT TEXT HOVER MOVE ===== */
#contact p:hover {
    transform: translateX(6px);
    transition: 0.3s ease;
}

/* ===== FOOTER GLOW ===== */
footer {
    position: relative;
}

footer::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
    opacity: 0;
    transition: 0.5s;
}

footer:hover::before {
    opacity: 1;
}
/* ===== FEATURES SECTION ===== */
#features {
    background: #ffffff;
    padding: 80px 20px;
}

#features h2 {
    color: #1e88e5;
    margin-bottom: 15px;
    font-size: 32px;
}

.feature-text {
    max-width: 750px;
    margin: 0 auto 40px;
    font-size: 17px;
    color: #555;
}

/* Feature boxes */
.features-box {
    display: flex;
    gap: 25px;
    justify-content: center;
    flex-wrap: wrap;
}

.feature {
    background: #f4f8ff;
    padding: 30px;
    border-radius: 16px;
    max-width: 280px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.1);
    transition: 0.4s ease;
}

.feature h3 {
    color: #0f4c81;
    margin-bottom: 12px;
}

.feature p {
    color: #555;
    font-size: 15px;
}

/* Hover effect */
.feature:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}


    </style>

</head>
<body>

<header>
    <div class="logo">OEMSS</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact Us</a>
        <a href="login.php" class="login-btn">Login</a>
    
    </nav>
</header>

<section id="home">
    <h1>Online Exam Management System</h1>
    <img src="data:image/webp;base64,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" class="home-img" alt="Online Exam" height="200" width="300">
    <p>
        A secure and modern web-based system de  signed to manage online exams,
        students, results, and assessments efficiently.
    </p>
</section>
<section id="features">
    <h2>System Features</h2>
    <p class="feature-text">
        Our Online Exam Management System offers powerful tools to make
        examinations simple, fast, and secure for both students and administrators.
    </p>

    <div class="features-box">
        <div class="feature">
            <h3>Secure Exams</h3>
            <p>
                Exams are protected with authentication, timed sessions,
                and controlled access to prevent cheating.
            </p>
        </div>

        <div class="feature">
            <h3>Easy Management</h3>
            <p>
                Admins can easily create exams, manage users, add questions,
                and monitor student performance in real time.
            </p>
        </div>

        <div class="feature">
            <h3>Instant Results</h3>
            <p>
                Students receive results immediately after submission,
                improving transparency and saving time.
            </p>
        </div>
    </div>
</section>

<section >
   
    <p>
        Our Online Exam Management System simplifies digital examinations for
        educational institutions. Admins manage exams, teachers add questions,
        and students take exams online.
    </p>
    <p>
        Built using PHP and MySQL with a focus on security, performance,
        and user-friendly design.
    </p>
</section>

<section >


</section>

<footer>
    <p>© <?php echo date("Y"); ?> Online Exam Management System. All Rights Reserved.</p>
</footer>

</body>
</html>
