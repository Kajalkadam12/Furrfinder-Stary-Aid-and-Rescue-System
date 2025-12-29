<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rescue Strays</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="form" href="form.html">
    <style>
    /* Basic Navbar Styling */
    /* ===== FOURTH SECTION BOXES ===== */
.fourth {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 80px 40px;
    background-color: #e2e4f9ff;
    gap: 40px;
}
.card .icon i {
    color: #380a86ff !important;
    opacity: 1;
}
.card:hover .icon i {
    color: #020717ff;
}

/* Card Styling */
.card {
    background-color: #ffffff;
    width: 320px;
    padding: 50px 30px;
    text-align: center;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    transition: all 0.4s ease;
    cursor: pointer;
}

/* Hover Effect */
.card:hover {
    transform: translateY(-15px);
    box-shadow: 0 18px 40px rgba(24, 37, 93, 0.35);
}

/* Icon Styling */
.card .icon {
    font-size: 60px;
    color: #18255D;
    margin-bottom: 25px;
}

/* Title */
.card h2 {
    font-size: 28px;
    color: #18255D;
    margin-bottom: 15px;
    font-family: Georgia, serif;
}

/* Text */
.card p {
    font-size: 18px;
    color: #555;
    line-height: 1.6;
}

/* Responsive */
@media (max-width: 900px) {
    .fourth {
        flex-direction: column;
    }
}

    .navbar-container {
        background-color: #18255D;
        padding: 30px 0;
        position: relative;
        width: 100%;
    }
    .navbar {
        display: flex;
        align-items: center;
        gap: 50px;
        padding: 20px 50px;
        background: linear-gradient(to right, #0f1a40, #18255D, #0f1a40);
        border-radius: 50px;
        max-width: 90%;
        margin: auto;
        position: relative;
    }
    .navbar-logo {
        height: 80px;
        width: 80px;
        background-image: url('logo.png');
        background-size: cover;
        background-position: center;
        border-radius: 50%;
    }
    .nav-options {
        display: flex;
        gap: 80px;
        margin-left: auto;
    }
    .nav-options h1 {
        color: #ECECEC;
        cursor: pointer;
        margin: 0;
        font-size: 32px;
        font-weight: bold;
        position: relative;
        transition: all 0.4s ease;
    }

    /* Hover Effect */
    .nav-options h1::before {
        content: "";
        position: absolute;
        width: 100%;
        height: 4px;
        bottom: -10px;
        left: 0;
        background-color: rgb(62, 211, 245);
        transform: scaleX(0);
        transform-origin: bottom right;
        transition: transform 0.25s ease-out;
    }

    .nav-options h1:hover {
        color: rgb(190, 178, 229); /* Text color change */
        transform: translateY(-5px); /* Slight upward movement */
    }

    .nav-options h1:hover::before {
        transform: scaleX(1);
        transform-origin: bottom left;
    }

    /* Creative Dropdown Styling */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #fff;
        min-width: 180px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        z-index: 1;
        transform: scaleY(0);
        transform-origin: top;
        opacity: 0;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }

    /* Dropdown items styling */
    .dropdown-content a {
        color: #333;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        font-size: 16px;
        font-weight: 500;
        transition: background-color 0.3s, padding-left 0.2s ease;
        border-radius: 8px;
    }

    .dropdown-content a:hover {
        background-color:rgb(190, 178, 229);
        color: #fff;
        padding-left: 20px; /* Adds a nice sliding effect on hover */
    }

    /* Show the dropdown when hovering over the profile */
    .dropdown:hover .dropdown-content {
        display: block;
        transform: scaleY(1);
        opacity: 1;
    }

    /* Add a subtle effect when hovering the Profile menu */
    .dropdown:hover h1 {
        color:rgb(190, 178, 229);
    }
    /* Profile Dropdown Styling */
.profile-dropdown {
    position: relative;
    display: inline-block;
}

.profile-dropdown h1 {
    color: #ECECEC;
    font-size: 32px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.4s ease;
    padding: 10px 20px;
    border-radius: 8px;
    background: linear-gradient(to right, #1a2a6c, #18255D, #1a2a6c);
}

.profile-dropdown h1:hover {
    background: rgb(207, 50, 22);
    color: #fff;
    transform: translateY(-3px);
}

/* Dropdown Container */
.profile-dropdown-content {
    display: none;
    position: absolute;
    top: 120%;
    left: 50%;
    transform: translateX(-50%) scaleY(0);
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    min-width: 220px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    opacity: 0;
    transform-origin: top;
    transition: all 0.3s ease-in-out;
}

/* Dropdown Items */
.profile-dropdown-content a {
    display: flex;
    align-items: center;
    color: #fff;
    padding: 14px 20px;
    text-decoration: none;
    font-size: 18px;
    font-weight: 600;
    transition: all 0.3s ease-in-out;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

/* Icons */
.profile-dropdown-content a i {
    margin-right: 12px;
    color: rgb(188, 44, 19);
    transition: color 0.3s ease-in-out;
}

/* Hover Effects */
.profile-dropdown-content a:hover {
    background-color: rgb(170, 43, 21);
    color: #fff;
    padding-left: 30px;
}

.profile-dropdown-content a:hover i {
    color: #fff;
}

/* Show dropdown smoothly */
.profile-dropdown:hover .profile-dropdown-content {
    display: block;
    transform: translateX(-50%) scaleY(1);
    opacity: 1;
}

/* Adding a subtle arrow indicator */
.profile-dropdown-content::before {
    content: "";
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    border-bottom: 10px solid rgba(255, 255, 255, 0.1);
}

</style>

</head>
<body>
    <form action="form.php">
        <header>
            <div class="navbar-container">
                <div class="navbar">
                    <div class="navbar-logo"></div>
                    <div class="nav-options">
                        <h1 onclick="return false;">Home</h1>
                        <h1 onclick="window.location.href='contact.html'">Contact</h1>
                        <h1 onclick="window.location.href='help.html'">Help</h1>
                        <h1 onclick="window.location.href='services.html'">Services</h1>
                        
                        <!-- Dropdown for Profile -->
                        <div class="dropdown">
                            <h1>Profile</h1>
                            <div class="dropdown-content">
                                <a href="admin.php">Admin Access</a>
                                <a href="ngo.php">NGO Access</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="pic" style="background-image: url('p3.jpg');">
                <div class="proj-name">Furfinder: StrayAid and Rescue</div>
                <input type="submit" class="submit-button " value="Stray need help" name="Stray need help" style="background-color: yellow; color: black;">
            </div>
        </header>

        <div class="second">
            <motive>"Our Motive"</motive>
            <p>To reduce stray animal suffering from injuries and pain. Promoting animal welfare, kindness, empathy towards all living beings, and environmental balance. Providing care, shelter, and medical assistance to animals in distress. </p>
        </div>

        <div class="third">
            <div class="quote">
                <q> Small Acts, Big Impact <br> Join us in creating a sanctuary of hope..</q>
            </div>
            <div class="image" style="background-image: url('logo.png');"></div>
        </div>

        <div class="fourth">
    <div class="card">
        <div class="icon">
            <i class="fa-solid fa-paw"></i>
        </div>
        <h2>Pawsitive Impact</h2>
        <p>Pet oral care and hygiene</p>
    </div>

    <div class="card">
        <div class="icon">
            <i class="fa-solid fa-notes-medical"></i>
        </div>
        <h2>Exams & Vaccination</h2>
        <p>Proper care and examination.</p>
    </div>

    <div class="card">
        <div class="icon">
            <i class="fa-solid fa-fire"></i>
        </div>
        <h2>Connect with nature</h2>
        <p>Being a helping hand...</p>
    </div>
</div>

        <div class="fifth">
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-solid fa-envelope"></i>
        </div>
    </form>

    <script src="script.js"></script>
</body>
</html>
