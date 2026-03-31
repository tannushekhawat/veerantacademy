<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Veerant Academy</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f5f5f5;
}
.course-container h2{
    text-align:center;
    font-size:28px;
    margin-bottom:10px;
    font-weight:600;
}

.course-container p{
    text-align:center;
    color:#777;
    font-size:15px;
}
/* NAVBAR */
.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 60px;
background:#002147;
color:white;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.logo{
font-size:22px;
font-weight:bold;
color:white;
}

.menu a{
    margin:0 15px;
    text-decoration:none;
    color:white;
    position:relative;
    transition:0.3s;
}

/* COLOR CHANGE + UNDERLINE ANIMATION */
.menu a:hover{
    color:#ff6b6b;
}

/* OPTIONAL UNDERLINE EFFECT (🔥 pro look) */
.menu a::after{
    content:"";
    position:absolute;
    width:0;
    height:2px;
    background:#ff6b6b;
    left:0;
    bottom:-5px;
    transition:0.3s;
}

.menu a:hover::after{
    width:100%;
}
.btn{
    background:#e63946;
    color:white;
    padding:10px 20px;
    border-radius:5px;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    background:#ff6b6b;
    transform:scale(1.05);
}
/* HERO */
.hero{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:80px 60px;
    background:#f8f9fc;
    height:auto;
}

.hero-content{
    max-width:500px;
    color:#002147;
}

.hero h1{
    font-size:40px;
    margin-bottom:15px;
}

.hero p{
    font-size:16px;
    color:#555;
}

/* HERO IMAGE */
.hero-img{
    width:400px;
}

.hero-img img{
    width:100%;
    border-radius:12px;
}
/* SECTION */
.section{
padding:60px;
text-align:center;
}

/* CONTAINER */
.course-container{
background:#f8f9fc;
padding:40px;
border-radius:12px;
max-width:1100px;
margin:40px auto;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
 text-align:center;
}

/* GRID */
.course-grid{
display:grid;
grid-template-columns:repeat(3,260px);
justify-content:center;
gap:15px;
margin-top:30px;
}

/* BOX */
.course-box{
background:#fff;
padding:15px;
border-radius:10px;
display:flex;
align-items:center;
gap:10px;
cursor:pointer;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
transition:0.3s;
font-size:14px;
text-decoration:none;
color:inherit;
}

.course-box:hover{
transform:translateY(-5px);
background:#002147;
color:white;
}

/* ICON */
.icon{
width:40px;
height:40px;
border-radius:10px;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:16px;
}

/* COLORS */
.ssc{background:#ff6b6b;}
.railway{background:#4dabf7;}
.hssc{background:#f59f00;}
.delhi{background:#845ef7;}
.defence{background:#20c997;}

/* BUTTON */
.explore-btn{
margin:30px auto 0;
display:block;
padding:12px 25px;
background:#002147;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}
/* MAIN BOX BIGGER */
.info-section{
    background:#fff;
    padding:50px 40px;          /* increased padding */
    max-width:1000px;           /* width increase */
    margin:50px auto;
    text-align:center;
    border-radius:14px;
    box-shadow:0 6px 25px rgba(0,0,0,0.08);
}

/* HEADING BIG */
.info-section h2{
    font-size:30px;
    margin-bottom:15px;
}

/* GRID */
.info-grid{
    display:flex;
    justify-content:center;
    gap:20px;
    margin:25px 0;
}

/* SMALL BOXES BIGGER */
.highlight, .motto{
    padding:14px 20px;          /* bigger */
    border-radius:10px;
    font-size:16px;             /* text bigger */
    font-weight:600;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    transition:0.3s;
}

/* COLORS */
.highlight{
    background:#ffe3e3;
    color:#e63946;
}

.motto{
    background:#e7f5ff;
    color:#1c7ed6;
}

/* DESCRIPTION BIGGER */
.desc{
    color:#555;
    line-height:1.8;
    font-size:16px;
    margin-top:10px;
}

/* HOVER */
.highlight:hover, .motto:hover{
    transform:translateY(-4px);
}
/* MODAL BACKGROUND */
.modal{
    display:none;
    position:fixed;
    z-index:9999;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);

    justify-content:center;
    align-items:center;
}

.modal-content{
    background:#fff;
    padding:25px;
    width:90%;
    max-width:400px;
    border-radius:10px;
    position:relative;
}
/* FORM BOX */
.form-box{
    max-width:420px;
    text-align:center;
}

/* FORM */
form{
    display:flex;
    flex-direction:column;
    gap:15px;
    margin-top:20px;
}

/* INPUT FIELDS */
form input,
form select,
form textarea{
    width:100%;
    padding:12px 14px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:15px;
    outline:none;
    transition:0.3s;
}

/* FOCUS EFFECT */
form input:focus,
form select:focus,
form textarea:focus{
    border-color:#1a2cff;
    box-shadow:0 0 5px rgba(26,44,255,0.2);
}

/* PHONE INPUT BIG */
form input[type="tel"]{
    padding:14px;
    font-size:16px;
    font-weight:500;
}

/* TEXTAREA */
form textarea{
    resize:none;
    height:80px;
}

/* BUTTON */
form button{
    background:#e63946;
    color:white;
    padding:12px;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

/* BUTTON HOVER */
form button:hover{
    background:#c92a2a;
}

/* HEADING */
.form-box h2{
    margin-bottom:10px;
}

/* CLOSE BUTTON */
.close{
    position:absolute;
    right:15px;
    top:10px;
    font-size:22px;
}
.footer{
    background:#002147;
    color:white;
    padding:50px 20px 20px;
    margin-top:50px;
}

.footer-container{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:30px;
    max-width:1100px;
    margin:auto;
}

.footer-box h3{
    margin-bottom:15px;
    font-size:18px;
}

.footer-box p{
    font-size:14px;
    color:#ccc;
    margin:5px 0;
    line-height:1.5;
}

/* LINKS */
.footer-box a{
    display:block;
    text-decoration:none;
    color:#ccc;
    margin:6px 0;
    font-size:14px;
    transition:0.3s;
}

.footer-box a:hover{
    color:white;
    padding-left:5px;
}

/* BOTTOM */
.footer-bottom{
    text-align:center;
    margin-top:30px;
    font-size:14px;
    color:#aaa;
    border-top:1px solid rgba(255,255,255,0.1);
    padding-top:15px;
}
.hero-img img{
    width:100%;
    border-radius:12px;
    transition:0.3s;
}

.hero-img img:hover{
    transform:scale(1.05);
}
.social-icons{
    margin-top:10px;
}

.social-icons a{
    display:inline-block;
    margin-right:12px;
    font-size:20px;
    color:white;              /* 👈 FIX: white color */
    transition:0.3s;
}

/* HOVER EFFECT */
.social-icons a:hover{
    color:#ff6b6b;
    transform:scale(1.2);
}
@media(max-width:900px){
    .hero{
        flex-direction:column;
        text-align:center;
    }

    .hero-img{
        margin-top:20px;
        width:100%;
    }
}
/* MOBILE */
@media(max-width:900px){
    .footer-container{
        grid-template-columns:1fr;
        text-align:center;
    }
}
/* ANIMATION */
@keyframes popup{
    from{
        transform:scale(0.8);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}
/* MOBILE */
@media(max-width:600px){
    .info-grid{
        flex-direction:column;
        align-items:center;
    }
}
/* MOBILE */
@media(max-width:600px){
    .info-grid{
        flex-direction:column;
    }
}
/* MOBILE */
@media(max-width:900px){
.course-grid{
grid-template-columns:1fr;
}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div class="logo">VEERANT ACADEMY</div>

<div class="menu">
<a href="#">Home</a>
<a href="#">About</a>
<a href="#">Courses</a>
<a href="#">Contact</a>
</div>

<a href="#" class="btn" onclick="openForm()">Admission Open</a>
</div>

<!-- HERO -->
<div class="hero">

    <div class="hero-content">
        <h1>Welcome to Veerant Academy</h1>
        <p>
            Best coaching institute in Hisar for SSC, Railway, Defence exams.
            We build confidence, discipline and success mindset.
        </p>

        
    </div>

    <div class="hero-img">
        <img src="https://images.unsplash.com/photo-1606326608606-aa0b62935f2b" alt="students">
    </div>

</div>
<!-- COURSE SECTION -->
<div class="course-container">

<h2>Select Your Course, Start Your Success Today!</h2>
<p>Choose your exam and begin your journey</p>

<div class="course-grid">

<a href="ssc.html" class="course-box">
<div class="icon ssc">📘</div>
SSC (CGL, CHSL, CPO, MTS)
</a>

<a href="railway.html" class="course-box">
<div class="icon railway">🚆</div>
Railway NTPC, Group D
</a>

<a href="hssc.html" class="course-box">
<div class="icon hssc">👮</div>
HSSC Clerk, Police, Jail Warder
</a>

<a href="delhi.html" class="course-box">
<div class="icon delhi">🏛️</div>
Delhi Police, DSSSB
</a>

<a href="defence.html" class="course-box">
<div class="icon defence">🪖</div>
Army, Navy, Airforce
</a>

</div>

<button class="explore-btn">Explore all Courses</button>

</div>
<div class="info-section">

    <h2>वीरता की पहचान, सफलता की ओर</h2>

    <div class="info-grid">
        <p class="highlight" onclick="openForm()">📢 Admissions Open 2026</p>
        <p class="motto">🎯 Our Motto is Your Success</p>
    </div>

    <p class="desc">
        एक ऐसी अकादमी जहाँ छात्रों में साहस, आत्मविश्वास और अनुशासन विकसित किया जाता है।
        हम आपको न केवल परीक्षा के लिए बल्कि जीवन में सफलता के लिए भी तैयार करते हैं।
    </p>

</div>
<div id="admissionForm" class="modal">

    <div class="modal-content form-box">
        <span class="close" onclick="closeForm()">&times;</span>

        <h2>Admission Form 2026</h2>

        <form onsubmit="sendToWhatsApp(event)">
           <input type="text" id="name" placeholder="Full Name" required>
<input type="tel" id="phone" placeholder="Mobile Number" required>
<input type="email" id="email" placeholder="Email Address">

<select id="course" required>
    <option value="">Select Course</option>
    <option>SSC</option>
    <option>Railway</option>
    <option>HSSC</option>
    <option>Delhi Police</option>
    <option>Defence</option>
</select>

<textarea id="address" placeholder="Address"></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>

</div>
<!-- FOOTER -->
<footer class="footer">

    <div class="footer-container">

        <!-- ABOUT -->
        <div class="footer-box">
            <h3>Veerant Academy</h3>
            <p>
                Best coaching institute for SSC, Railway, Defence exams.
                We build confidence, discipline and success mindset.
            </p>
        </div>

        <!-- LINKS -->
        <div class="footer-box">
            <h3>Quick Links</h3>
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Courses</a>
            <a href="#">Contact</a>
        </div>

        <!-- COURSES -->
        <div class="footer-box">
            <h3>Courses</h3>
            <a href="ssc.html">SSC</a>
            <a href="railway.html">Railway</a>
            <a href="hssc.html">HSSC</a>
            <a href="defence.html">Defence</a>
        </div>

        <!-- CONTACT -->
        <div class="footer-box">
            <h3>Contact</h3>
            <p>📍 Hisar, Haryana</p>
            <p>📞 +91 9876543210</p>
            <p>📧 veerantacademy@gmail.com</p>
        </div>
        
        <div class="social-icons">
    <a href="#"><i class="fab fa-facebook"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-youtube"></i></a>
    <a href="#"><i class="fab fa-whatsapp"></i></a>
</div>
    </div>

    <div class="footer-bottom">
        © 2026 Veerant Academy | All Rights Reserved
    </div>

</footer>
<script>
   
function sendToWhatsApp(e){
    e.preventDefault();

    let name = document.getElementById("name").value;
    let phone = document.getElementById("phone").value;
    let email = document.getElementById("email").value;
    let course = document.getElementById("course").value;
    let address = document.getElementById("address").value;

    let message = `Admission Form 2026%0A
Name: ${name}%0A
Phone: ${phone}%0A
Email: ${email}%0A
Course: ${course}%0A
Address: ${address}`;

    let whatsappNumber = "919355794527"; // 👉 apna number daal (91 lagana zaruri hai)

    let url = `https://wa.me/${whatsappNumber}?text=${message}`;

    window.open(url, "_blank");
}

function openForm(){
    document.getElementById("admissionForm").style.display = "flex";
}

function closeForm(){
    document.getElementById("admissionForm").style.display = "none";
}
</script>
</body>
</html>