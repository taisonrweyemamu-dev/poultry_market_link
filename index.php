

<?php
session_start();
include 'lang_setup.php';
// Hapa kutawekwa unganisho la database (db.php) katika hatua inayofuata
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poultry Market Link</title>
    
    <link rel="stylesheet" href="styles.css">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcfdfd; color: #2c3e50;">

    <nav class="site-nav" style="display:flex; align-items:center; gap:12px; padding: 15px 20px; background:#ffffff; position:sticky; top:0; z-index:10005 border-bottom:1px solid #e8f0ec; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        <button class="hamburger" type="button" aria-label="Toggle menu" onclick="toggleMenu()" style="font-size:24px; cursor:pointer; background:none; border:none; color:#0b5133; padding:8px; display:flex; align-items:center; justify-content:center;">
            ☰
        </button>

        <div style="display: flex; align-items: center; gap: 8px;">
            <img src="logo.jpeg" alt="Poultry Market Link Logo" style="height: 42px; width: auto;">
            <a href="index.php" style="font-size: 22px; font-weight: 700; color: #0b5133; letter-spacing: -0.5px; text-decoration: none;">Poultry Market Link</a>


            
        </div>
    </nav>

    <style>
    .lang-link {
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        font-family: 'Segoe UI', Arial, sans-serif;
        padding: 4px 8px;
        border-radius: 4px;
        transition: all 0.2s ease;
    }
    .lang-active {
        background-color: #0b5133;
        color: #ffffff;
    }
    .lang-inactive {
        background-color: #f1f6f3;
        color: #555555;
    }
    .menu {
        position: fixed;
        top:50px;
        left: 0;
        bottom: 0;
        width: 250px;
        display: flex;
        flex-direction: column;
        background-color: #0b5133;
        color: white;
        padding-top: 20px;
        overflow-y: auto;
        z-index: 10003
        box-shadow: 4px 0 20px rgba(0,0,0,0.12);
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    .menu.open {
        transform: translateX(0);
    }
    .menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: white !important;
        font-size: 18px;
        font-weight: 500;
        padding: 12px 18px;
        border-radius: 8px;
        transition: background-color 0.2s ease;
    }
    .menu a:hover {
        background-color: rgba(255,255,255,0.08);
    }
    .menu a + a {
        margin-top: 8px;
    }
    .menu .menu-logo {
        display: flex;
        align-items: center;
        padding: 10px 18px;
    }
    .menu .menu-logo img {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
    }
    .menu .menu-logo span {
        font-weight: bold;
        font-size: 13px;
        margin-left: 10px;
    }
    .menu-divider {
        border-bottom: 1px solid rgba(255,255,255,0.3);
        margin: 30px 0;
    }
    .main-content {
        transition: margin-left 0.3s ease;
        margin-left: 0;
    }
    .main-content.shifted {
        margin-left: 250px;
    }
    </style>

    <div class="menu" id="sidebarMenu">
        <div class="menu-logo">
            <img src="logo.jpeg" alt="Logo">
            <span>POULTRY MARKET LINK</span>
        </div>
        <div class="menu-divider"></div>
        <a href="index.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                <path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            </svg>
            <span>Home</span>
        </a>
        <a href="listings.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 11-1 9"/>
                <path d="m19 11-4-7"/>
                <path d="M2 11h20"/>
                <path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/>
                <path d="M4.5 15.5h15"/>
                <path d="m5 11 4-7"/>
                <path d="m9 11 1 9"/>
            </svg>
            <span>Products</span>
        </a>
        <a href="cart.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
            </svg>
            <span>Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</span>
        </a>
        <a href="about.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4"/>
                <path d="M12 8h.01"/>
            </svg>
            <span>About</span>
        </a>
        <a href="contact.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>
            </svg>
            <span>Contact</span>
        </a>
    </div>

    <div class="main-content">

<script>
function toggleMenu() {
    const menu = document.querySelector('.menu');
    const content = document.querySelector('.main-content');
    const button = document.querySelector('.hamburger');
    const isOpen = menu.classList.contains('open');

    if (isOpen) {
        menu.classList.remove('open');
        if (content) content.classList.remove('shifted');
        if (button) {
            button.innerHTML = "☰";
            button.style.color = "#0b5133";
        }
    } else {
        menu.classList.add('open');
        if (content) content.classList.add('shifted');
        if (button) {
            button.innerHTML = "✖";
            button.style.color = "#0b5133";
        }
    }
}
</script>

<!--- HERO SLIDER SECTION -->
<div class="slider-container">
    <!-- Slide ya 1 -->
    <div class="mySlides fade">
        <img src="images/breast2.jpg" class="slider-image" alt="Kuku wa kisasa">
        <div class="slider-text-overlay">
            <h2>Karibu Poultry Market Link</h2>
            <p>Pata kuku bora wa nyama na mayai moja kwa moja kutoka kwa wafugaji waaminifu.</p>
        </div>
    </div>

    <!-- Slide ya 2 -->
    <div class="mySlides fade">
        <img src="images/breast7.jpg" class="slider-image" alt="Broiler chickens inside clean commercial poultry farm house">
        <div class="slider-text-overlay">
            <h2>Mazingira Safi na Salama</h2>
            <p>Kuku wetu wanalelewa katika mazingira yenye ubora wa hali ya juu na afya iliyohakikiwa.</p>
        </div>
    </div>

    <!-- Slide ya 3 -->
    <div class="mySlides fade">
        <img src="images/breast4.jpg" class="slider-image" alt="Ufugaji wa kisasa">
        <div class="slider-text-overlay">
            <h2>Biashara Isiyo na Madalali</h2>
            <p>Unganishwa moja kwa moja, lipa salama kupitia mitandao ya simu na ufikishiwe mzigo wako.</p>
        </div>
    </div>

    <!-- Vijidoti vya Chini (Navigation Dots) -->
    <div class="dots-container">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
    </div>
</div>

<!-- MPANGILIO WA MUONEKANO (CSS STYLE) -->
<style>
.slider-container {
    max-width: 100%;
    position: relative;
    margin: 20px auto;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    background-color: #f5f7f6;
    height: 300px; /* Unaweza kubadilisha urefu hapa */
}

.mySlides {
    display: none;
    position: relative;
    width: 100%;
    height: 100%;
}

.slider-image {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Inafanya picha isijivute wala kuharibika */
    display: block;
}

/* Maandishi ya juu ya picha */
.slider-text-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(11, 81, 51, 0.85));
    color: white;
    padding: 40px 5%;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
}

.slider-text-overlay h2 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
}

.slider-text-overlay p {
    margin: 0;
    font-size: 16px;
    opacity: 0.95;
}

/* Muonekano wa Vijidoti (Dots) */
.dots-container {
    position: absolute;
    bottom: 20px;
    width: 100%;
    text-align: center;
    z-index: 10;
}

.dot {
    cursor: pointer;
    height: 12px;
    width: 12px;
    margin: 0 5px;
    background-color: rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.6s ease;
}

.active, .dot:hover {
    background-color: #0b5133; /* Rangi ya kijani kibichi ya mfumo wako */
    transform: scale(1.2);
}

/* Efekti ya picha kubadilika laini (Fade Animation) */
.fade {
    animation-name: fadeEffect;
    animation-duration: 1.5s;
}

@keyframes fadeEffect {
    from {opacity: .4} 
    to {opacity: 1}
}

/* Kulainisha kwenye Simu ndogo */
@media only screen and (max-width: 600px) {
    .slider-container { height: 250px; }
    .slider-text-overlay h2 { font-size: 20px; }
    .slider-text-overlay p { font-size: 13px; }
}
</style>

<!-- MKATABA WA JAVASCRIPT (AUTOMATIC SCROLL & MANUAL CLICK) -->
<script>
let slideIndex = 0;
let slideTimeout;

showSlides();

function showSlides() {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    
    // Ficha slide zote kwanza
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    
    slideIndex++;
    if (slideIndex > slides.length) {slideIndex = 1}    
    
    // Ondoa weusi/kijani kwenye dots zote
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    
    // Onyesha slide ya sasa na uweke doti yake kuwa "active"
    slides[slideIndex-1].style.display = "block";  
    dots[slideIndex-1].className += " active";
    
    // Badilisha picha kila baada ya sekunde 4 (Muda unaweza kuubadilisha hapa, 4000 = sekunde 4)
    slideTimeout = setTimeout(showSlides, 3000); 
}

// Mteja akibonyeza doti mwenyewe, ifuate amri yake
function currentSlide(n) {
    clearTimeout(slideTimeout); // Zima automatic scroll kwa muda
    
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    
    if (n > slides.length) {slideIndex = 1}
    if (n < 1) {slideIndex = slides.length}
    else {slideIndex = n}
    
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    
    slides[slideIndex-1].style.display = "block";  
    dots[slideIndex-1].className += " active";
    
    // Washa tena automatic scroll baada ya mteja kubonyeza
    slideTimeout = setTimeout(showSlides, 4000);
}
</script>

    <header style="background: linear-gradient(135deg, #f1f6f3 0%, #e2ece7 100%); padding: 50px 5%; display: flex; align-items: center; justify-content: space-between; overflow: hidden;">
        <div style="max-width: 45%; min-width: 350px;">
            <span style="background-color: #e2ece7; color: #0b5133; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; display: inline-block; margin-bottom: 20px; border: 1px solid #d1e2da;">Welcome to Poultry Market Link</span>
            <h1 style="font-size: 44px; color: #0b5133; margin: 0 0 20px 0; font-weight: 700; line-height: 1.2; letter-spacing: -1px;">
                Connecting Broiler Farmers with <span style="color: #1ba365;">Buyers</span>
            </h1>
            <p style="font-size: 16px; color: #555555; line-height: 1.6; margin: 0 0 30px 0;">
                A simple and reliable platform to buy and sell broiler chickens efficiently. Save time, reduce costs, and grow your business.
            </p>
            <div style="display: flex; gap: 15px;">
                <a href="register.php" style="text-decoration: none; background-color: #0B8F4D; color: #ffffff; padding: 14px 28px; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 4px 6px rgba(11,81,51,0.15);">
                    <span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-round-icon lucide-users-round"><path d="M18 21a8 8 0 0 0-16 0"/>
    <circle cx="10" cy="8" r="5"/>
    <path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/>
</svg></span> I am a Farmer
                </a>
                <a href="register.php" style="text-decoration: none; background-color: #0b5133; color: #e7e9e8f6; padding: 14px 28px; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; border: 1px solid #d1e2da; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                    <span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f2f4f8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
            </svg></span> I am a Buyer
                </a>
            </div>
        </div>

       <div style="flex: 1; min-width: 250px; max-width: 320px; position: relative; margin: 0 auto;">
    <div class="hero-side-container">
        <div class="hero-side-slides hero-side-fade">
            <img src="images/breast4.jpg" class="hero-side-image" alt="Kuku 1">
        </div>
        <div class="hero-side-slides hero-side-fade">
            <img src="images/breast5.jpg" class="hero-side-image" alt="Kuku 2">
        </div>
        <div class="hero-side-slides hero-side-fade">
            <img src="images/breast6.jpg" class="hero-side-image" alt="Kuku 3">
        </div>
        <div class="hero-side-dots-container">
            <span class="hero-side-dot" onclick="currentHeroSideSlide(1)"></span>
            <span class="hero-side-dot" onclick="currentHeroSideSlide(2)"></span>
            <span class="hero-side-dot" onclick="currentHeroSideSlide(3)"></span>
        </div>
    </div>
</div>
    </header>

    <div style="display: flex; gap: 40px; padding: 50px 5%; max-width: 1400px; margin: 0 auto; box-sizing: border-box;">
        
        <section style="flex: 3; min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="font-size: 22px; color: #0b5133; margin: 0; font-weight: 700;">Available Chicken Batches</h2>
                <a href="listings.php" style="color: #0b5133; text-decoration: none; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 5px;">View all <span>❯</span></a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px;">
                
                <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.01); display: flex; flex-direction: column;">
                    <div style="position: relative;">
                        <img src="images/breast8.jpg" alt="Healthy white broiler chickens flock close up view at 3 weeks old stage" style="width: 100%; height: 160px; object-fit: cover;">
                        <span style="position: absolute; top: 12px; left: 12px; background-color: #0b5133; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;">3 weeks old</span>
                    </div>
                    <div style="padding: 16px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="color: #666666; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px;">
                                <span style="color: #1ba365;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                <circle cx="12" cy="10" r="3"/>
            </svg></span> Morogoro, Tanzania
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                                <span style="color: #666666;">Quantity</span>
                                <span style="font-weight: 700; color: #0b5133;">500 Birds</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 16px;">
                                <span style="color: #666666;">Price</span>
                                <span style="font-weight: 700; color: #1ba365;">TZS 6,500 / Bird</span>
                            </div>
                        </div>
                        <a href="listings.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 10px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block;">View Details</a>
                    </div>
                </div>

                <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.01); display: flex; flex-direction: column;">
                    <div style="position: relative;">
                        <img src="images/breast2.jpg" alt="Commercial white broiler poultry chickens layout inside barn house ready for market at 4 weeks old" style="width: 100%; height: 160px; object-fit: cover;">
                        <span style="position: absolute; top: 12px; left: 12px; background-color: #0b5133; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;">4 weeks old</span>
                    </div>
                    <div style="padding: 16px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="color: #666666; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px;">
                                <span style="color: #1ba365;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                <circle cx="12" cy="10" r="3"/>
            </svg></span> Dodoma, Tanzania
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                                <span style="color: #666666;">Quantity</span>
                                <span style="font-weight: 700; color: #0b5133;">300 Birds</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 16px;">
                                <span style="color: #666666;">Price</span>
                                <span style="font-weight: 700; color: #1ba365;">TZS 6,800 / Bird</span>
                            </div>
                        </div>
                        <a href="listings.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 10px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block;">View Details</a>
                    </div>
                </div>

                <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.01); display: flex; flex-direction: column;">
                    <div style="position: relative;">
                        <img src="images/breast3.jpg" alt="Group of white feathers boiler broiler chickens sitting on wood shavings inside a poultry farm building environment at 3 weeks" style="width: 100%; height: 160px; object-fit: cover;">
                        <span style="position: absolute; top: 12px; left: 12px; background-color: #0b5133; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;">3 weeks old</span>
                    </div>
                    <div style="padding: 16px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="color: #666666; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px;">
                                <span style="color: #1ba365;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                <circle cx="12" cy="10" r="3"/>
            </svg></span> Arusha, Tanzania
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                                <span style="color: #666666;">Quantity</span>
                                <span style="font-weight: 700; color: #0b5133;">800 Birds</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 16px;">
                                <span style="color: #666666;">Price</span>
                                <span style="font-weight: 700; color: #1ba365;">TZS 6,400 / Bird</span>
                            </div>
                        </div>
                        <a href="listings.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 10px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block;">View Details</a>
                    </div>
                </div>

                <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.01); display: flex; flex-direction: column;">
                    <div style="position: relative;">
                        <img src="images/breast11.jpg" alt="Clean commercial broiler meat production chickens farming line facility view at 2 weeks old development stage" style="width: 100%; height: 160px; object-fit: cover;">
                        <span style="position: absolute; top: 12px; left: 12px; background-color: #0b5133; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;">2 weeks old</span>
                    </div>
                    <div style="padding: 16px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="color: #666666; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px;">
                                <span style="color: #1ba365;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                <circle cx="12" cy="10" r="3"/>
            </svg></span> Mwanza, Tanzania
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                                <span style="color: #666666;">Quantity</span>
                                <span style="font-weight: 700; color: #0b5133;">450 Birds</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 16px;">
                                <span style="color: #666666;">Price</span>
                                <span style="font-weight: 700; color: #1ba365;">TZS 6,200 / Bird</span>
                            </div>
                        </div>
                        <a href="listings.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 10px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block;">View Details</a>
                    </div>
                </div>

                <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.01); display: flex; flex-direction: column;">
                    <div style="position: relative;">
                        <img src="images/breast.jpg" alt="Clean commercial broiler meat production chickens farming line facility view at 2 weeks old development stage" style="width: 100%; height: 160px; object-fit: cover;">
                        <span style="position: absolute; top: 12px; left: 12px; background-color: #0b5133; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;">2 weeks old</span>
                    </div>
                    <div style="padding: 16px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="color: #666666; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px;">
                                <span style="color: #1ba365;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                <circle cx="12" cy="10" r="3"/>
            </svg></span> Mwanza, Tanzania
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                                <span style="color: #666666;">Quantity</span>
                                <span style="font-weight: 700; color: #0b5133;">250 Birds</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 16px;">
                                <span style="color: #666666;">Price</span>
                                <span style="font-weight: 700; color: #1ba365;">TZS 7,000 / Bird</span>
                            </div>
                        </div>
                        <a href="listings.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 10px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block;">View Details</a>
                    </div>
                </div>
<div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.01); display: flex; flex-direction: column;">
                    <div style="position: relative;">
                        <img src="images/breast10.jpg" alt="Clean commercial broiler meat production chickens farming line facility view at 2 weeks old development stage" style="width: 100%; height: 160px; object-fit: cover;">
                        <span style="position: absolute; top: 12px; left: 12px; background-color: #0b5133; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;">2 weeks old</span>
                    </div>
                    <div style="padding: 16px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="color: #666666; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px;">
                                <span style="color: #1ba365;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                <circle cx="12" cy="10" r="3"/>
            </svg></span> Mwanza, Tanzania
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                                <span style="color: #666666;">Quantity</span>
                                <span style="font-weight: 700; color: #0b5133;">150 Birds</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 16px;">
                                <span style="color: #666666;">Price</span>
                                <span style="font-weight: 700; color: #1ba365;">TZS 6,000 / Bird</span>
                            </div>
                        </div>
                        <a href="listings.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 10px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block;">View Details</a>
                    </div>
                </div>

            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 50px;">
                <div style="background-color: #f8faf9; padding: 20px; border-radius: 15px; display: flex; flex-direction: column; gap: 15px; align-items: center; text-align: center;">
                    <span style="font-size: 24px; background-color: #ffffff; padding: 10px; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.02);"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-round-icon lucide-users-round"><path d="M18 21a8 8 0 0 0-16 0"/>
    <circle cx="10" cy="8" r="5"/>
    <path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/>
</svg></span>
                    <div>
                        <h4 style="margin: 0 0 5px 0; color: #0b5133; font-size: 15px; font-weight: 700;">For Farmers</h4>
                        <p style="margin: 0; font-size: 12px; color: #666666; line-height: 1.4;">Reach more buyers and sell your chickens on time.</p>
                    </div>
                </div>
                <div style="background-color: #f8faf9; padding: 20px; border-radius: 8px; display: flex; flex-direction: column; gap: 15px; align-items: center; text-align: center;">
                    <span style="font-size: 24px; background-color: #ffffff; padding: 10px; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.02);"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
            </svg></span>
                    <div>
                        <h4 style="margin: 0 0 5px 0; color: #0b5133; font-size: 15px; font-weight: 700;">For Buyers</h4>
                        <p style="margin: 0; font-size: 12px; color: #666666; line-height: 1.4;">Find quality chickens easily and compare prices.</p>
                    </div>
                </div>
                <div style="background-color: #f8faf9; padding: 20px; border-radius: 8px; display: flex; flex-direction: column; gap: 15px; align-items: center; text-align: center;">
                    <span style="font-size: 24px; background-color: #ffffff; padding: 10px; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.02);"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-truck-icon lucide-truck">
    <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
    <path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
    <circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></span>
                    <div>
                        <h4 style="margin: 0 0 5px 0; color: #0b5133; font-size: 15px; font-weight: 700;">Delivery Options</h4>
                        <p style="margin: 0; font-size: 12px; color: #666666; line-height: 1.4;">Choose seller delivery or self-pickup arrangement.</p>
                    </div>
                </div>
                <div style="background-color: #f8faf9; padding: 20px; border-radius: 8px; display: flex; flex-direction: column; gap: 15px; align-items: center; text-align: center;">
                    <span style="font-size: 24px; background-color: #ffffff; padding: 10px; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.02);"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock-icon lucide-lock">
        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                    <div>
                        <h4 style="margin: 0 0 2px 0; color: #0b5133; font-size: 15px; font-weight: 600;">Secure & Reliable</h4>
                        <p style="margin: 0; font-size: 12px; color: #666666; line-height: 1.4;">A trusted platform for safe business transactions.</p>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <style>
.hero-side-container {
    width: 100%;
    max-width: 320px;
    height: 200px;
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    background-color: #f5f7f6;
}
.hero-side-slides {
    display: none;
    width: 100%;
    height: 100%;
}
.hero-side-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.hero-side-dots-container {
    position: absolute;
    bottom: 10px;
    width: 100%;
    text-align: center;
    z-index: 10;
}
.hero-side-dot {
    cursor: pointer;
    height: 7px;
    width: 7px;
    margin: 0 3px;
    background-color: rgba(255, 255, 255, 0.6);
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.6s ease;
    box-shadow: 0 1px 1px rgba(0,0,0,0.2);
}
.hero-side-dot.hero-side-active, .hero-side-dot:hover {
    background-color: #0b5133; /* Rangi ya kijani ya mfumo wako */
    transform: scale(1.2);
}
.hero-side-fade {
    animation-name: heroSideFadeEffect;
    animation-duration: 1.5s;
}
@keyframes heroSideFadeEffect {
    from {opacity: .4} 
    to {opacity: 1}
}
@media only screen and (max-width: 600px) {
    .hero-side-container { height: 160px; }
}
</style>

<script>
let heroSideSlideIndex = 0;
let heroSideSlideTimeout;

if (document.getElementsByClassName("hero-side-slides").length > 0) {
    showHeroSideSlides();
}

function showHeroSideSlides() {
    let i;
    let slides = document.getElementsByClassName("hero-side-slides");
    let dots = document.getElementsByClassName("hero-side-dot");
    
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    heroSideSlideIndex++;
    if (heroSideSlideIndex > slides.length) {heroSideSlideIndex = 1}    
    
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" hero-side-active", "");
    }
    if (slides[heroSideSlideIndex-1]) {
        slides[heroSideSlideIndex-1].style.display = "block";  
        dots[heroSideSlideIndex-1].className += " hero-side-active";
    }
    heroSideSlideTimeout = setTimeout(showHeroSideSlides, 4000); 
}

function currentHeroSideSlide(n) {
    clearTimeout(heroSideSlideTimeout);
    let i;
    let slides = document.getElementsByClassName("hero-side-slides");
    let dots = document.getElementsByClassName("hero-side-dot");
    
    if (n > slides.length) {heroSideSlideIndex = 1}
    if (n < 1) {heroSideSlideIndex = slides.length}
    else {heroSideSlideIndex = n}
    
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" hero-side-active", "");
    }
    slides[heroSideSlideIndex-1].style.display = "block";  
    dots[heroSideSlideIndex-1].className += " hero-side-active";
    heroSideSlideTimeout = setTimeout(showHeroSideSlides, 4000);
}
</script>
    </div>

    </div>
    <?php include 'chatboat.php'; ?>
    <?php include 'footer.php'; ?>
</body>
</html>

