<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>
<style>
/* Reset & Base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #ffe6e6; /* soft red/pink background */
    color: #333;
    padding: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Container */
.container {
    background: #fff;
    padding: 40px 50px;
    max-width: 700px;
    width: 100%;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeInUp 0.8s ease-in-out;
}

/* Headings */
h2 {
    color: #c62828; /* red color */
    margin-bottom: 20px;
    font-size: 2rem;
}

/* Paragraphs */
p {
    font-size: 1.1rem;
    margin-bottom: 15px;
    color: #555;
}

/* Links inside paragraph (like email) */
p a {
    color: #d32f2f;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

p a:hover {
    color: #b71c1c;
    text-decoration: underline;
}

/* Back link button */
a.back-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 25px;
    background: #c62828;
    color: #fff;
    font-weight: bold;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
}

a.back-btn:hover {
    background: #b71c1c;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Animations */
@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>
<body>

<div class="container">
<h2>Contact Us</h2>
<p>Email: <a href="mailto:kidist@gmail.com">kidist@gmail.com</a></p>
<p>Phone: +251 967896789</p>
<p>Address: Addis Ababa, Ethiopia</p>
<a href="index.php" class="back-btn">← Back to Home</a>
</div>

</body>
</html>
