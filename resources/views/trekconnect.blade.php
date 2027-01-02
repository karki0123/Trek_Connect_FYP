<!DOCTYPE html>
<html lang="en">
<head>
    
<meta charset="UTF-8">
    
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    
<meta name="csrf-token" content="{{ csrf_token() }}">
    
<title>TrekConnect Nepal</title>
    
<style>
        
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');
        
:root {
            
--navy: #102D4A;
            
--mint: #55E6B0;
            
--white: #F7F8F5;
        
}
        * 
{
            
margin: 0;
            
padding: 0;
            
box-sizing: border-box;
        
}
        
body {
            
font-family: 'DM Sans', sans-serif;
            
background: var(--white);
            
color: var(--navy);
        
}
        
button, input { font: inherit; }
        
button { cursor: pointer; }
        
.navbar {
            
position: absolute;
            
top: 0;
            
left: 0;
            
width: 100%;
            
padding: 25px 7%;
            
display: flex;
            
justify-content: space-between;
            
align-items: center;
            
z-index: 10;
            
color: white;
        
}
        
.brand {
            
display: flex;
            
align-items: center;
            
font-size: 25px;
            
font-weight: 800;
        
}
        
.brand svg { width: 44px; height: 44px; margin-right: 10px; }
        
.brand span, .auth-brand span { color: var(--mint); }
        
.nav-links {
            
display: flex;
            
align-items: center;
            
gap: 25px;
        
}
        
.nav-links a {
            
color: white;
            
text-decoration: none;
            
font-size: 14px;
            
font-weight: 700;
        
}
        
.nav-login {
            
border: 1px solid white;
            
padding: 10px 20px;
            
border-radius: 30px;
        
}
        
.nav-register {
            
background: var(--mint);
            
color: var(--navy) !important;
            
padding: 11px 21px;
            
border-radius: 30px;
        
}
        
/* LANDING PAGE HERO */
        
.hero {
            
position: relative;
            
height: min(calc(47.2vw + 180px), max(100vh, 720px));
            
padding: 92px 5% 0;
            
overflow: hidden;
            
text-align: center;
            
color: white;
            
background: linear-gradient(90deg, #002263, #001F5D 50%, #001446);
        
}
        
.hero-photo {
            
position: absolute;
            
left: 0;
            
bottom: 0;
            
width: 100%;
            
height: calc(100% - 180px);
            
object-fit: cover;
            
object-position: 50% 35%;
            
-webkit-mask-image: linear-gradient(transparent, black 90px);
            
mask-image: linear-gradient(transparent, black 90px);
        
}
        
.hero h1 {
            
position: relative;
            
font-size: clamp(50px, 8.4vw, 130px);
            
line-height: 1;
            
letter-spacing: -.045em;
        
}
        
/* ALTITUDE SAFETY */
        
.safety {
            
display: grid;
            
grid-template-columns: 1fr 1.5fr;
            
gap: 60px;
            
align-items: center;
            
padding: 80px 8%;
            
background: var(--navy);
            
color: white;
        
}
        
.safety h2 { font-size: 40px; margin-bottom: 15px; }
        
.safety p { font-size: 17px; line-height: 1.7; }
        
.steps {
            
display: flex;
            
align-items: flex-end;
            
gap: 6px;
            
list-style: none;
        
}
        
.steps li {
            
flex: 1;
            
padding: 12px 10px;
            
background: var(--mint);
            
color: var(--navy);
            
font-size: 14px;
        
}
        
.steps strong { display: block; font-size: 17px; }
        
.safety .steps-note { margin-top: 14px; font-size: 14px; }
        
.eyebrow {
            
color: var(--mint);
            
font-size: 13px;
            
font-weight: 800;
            
letter-spacing: 3px;
            
text-transform: uppercase;
            
margin-bottom: 20px;
        
}
        
.primary-btn {
            
border: none;
            
background: var(--mint);
            
color: var(--navy);
            
padding: 15px 27px;
            
border-radius: 35px;
            
font-weight: 800;
            
transition: .25s;
        
}
        
.primary-btn:hover {
            
transform: translateY(-3px);
            
box-shadow: 0 10px 25px rgba(85,230,176,.25);
        
}
        
.section { padding: 85px 8%; }
        
.section-heading {
            
text-align: center;
            
margin-bottom: 40px;
        
}
        
.section-heading small {
            
color: #15966B;
            
font-weight: 800;
            
letter-spacing: 2px;
            
text-transform: uppercase;
        
}
        
.section-heading h2 {
            
font-family: 'Playfair Display', serif;
            
font-size: 40px;
            
margin-top: 10px;
        
}
        
.trek-grid {
            
display: grid;
            
grid-template-columns: repeat(4, 1fr);
            
gap: 22px;
        
}
        
.trek-card {
            
background: white;
            
border-radius: 17px;
            
overflow: hidden;
            
box-shadow: 0 8px 30px rgba(16,45,74,.08);
            
transition: .25s;
        
}
        
.trek-card:hover { transform: translateY(-6px); }
        
.trek-card img {
            
width: 100%;
            
height: 210px;
            
object-fit: cover;
            
display: block;
        
}
        
.trek-info { padding: 20px; }
        
.trek-info h3 { margin-bottom: 8px; }
        
.trek-info p { font-size: 13px; color: #718096; }
        
/* LOGIN AND REGISTER SHARE ONE LAYOUT */
        
.auth-section {
            
min-height: 760px;
            
padding: 100px 7%;
            
display: flex;
            
justify-content: center;
            
align-items: center;
            
background:
                
linear-gradient(rgba(10,34,55,.65), rgba(10,34,55,.65)),
                
url('https://commons.wikimedia.org/wiki/Special:FilePath/Annapurna_South_and_Machapuchare_from_Ghandruk_2.jpg?width=1800')
                
center/cover no-repeat;
        
}
        
.auth-layout {
            
width: 100%;
            
max-width: 1050px;
            
min-height: 590px;
            
display: grid;
            
grid-template-columns: 1fr 1fr;
            
background: white;
            
border-radius: 24px;
            
overflow: hidden;
            
box-shadow: 0 25px 80px rgba(0,0,0,.3);
        
}
        
.auth-photo {
            
padding: 50px;
            
display: flex;
            
flex-direction: column;
            
justify-content: flex-end;
            
color: white;
            
background:
                
linear-gradient(0deg, rgba(8,29,49,.88), rgba(8,29,49,.05)),
                
url('https://commons.wikimedia.org/wiki/Special:FilePath/Trekking_to_Everest_Base_Camp.jpg?width=1200')
                
center/cover no-repeat;
            
transition: background-image .3s ease;
        
}
        
/* DIFFERENT NEPAL IMAGE FOR REGISTRATION */
        
.auth-photo.register-photo {
            
background:
                
linear-gradient(0deg, rgba(8,29,49,.88), rgba(8,29,49,.05)),
                
url('https://commons.wikimedia.org/wiki/Special:FilePath/Trekking._At_annapurna_base_camp.jpg?width=1200')
                
center/cover no-repeat;
        
}
        
.auth-photo h2 {
            
font-family: 'Playfair Display', serif;
            
font-size: 40px;
            
line-height: 1.15;
            
margin-bottom: 15px;
        
}
        
.auth-photo p {
            
line-height: 1.7;
            
color: rgba(255,255,255,.85);
        
}
        
.photo-credit {
            
margin-top: 15px;
            
font-size: 10px;
            
color: rgba(255,255,255,.75);
        
}
        
.photo-credit a {
            
color: white;
        
}
        
.auth-form-area {
            
padding: 50px 45px;
            
display: flex;
            
flex-direction: column;
            
justify-content: center;
        
}
        
.auth-brand {
            
font-size: 23px;
            
font-weight: 800;
            
margin-bottom: 28px;
        
}
        
.auth-brand span { color: #15966B; }
        
.auth-form-area h2 {
            
font-size: 29px;
            
margin-bottom: 8px;
        
}
        
.subtext {
            
font-size: 14px;
            
color: #718096;
            
margin-bottom: 23px;
        
}
        
.tabs {
            
display: flex;
            
background: #EEF3F2;
            
padding: 5px;
            
border-radius: 12px;
            
margin-bottom: 24px;
        
}
        
.tab {
            
width: 50%;
            
border: 0;
            
padding: 12px;
            
border-radius: 9px;
            
background: transparent;
            
color: #718096;
            
font-weight: 700;
        
}
        
.tab.active {
            
background: white;
            
color: var(--navy);
            
box-shadow: 0 2px 8px rgba(0,0,0,.07);
        
}
        
.field { margin-bottom: 15px; }
        
.field label {
            
display: block;
            
font-size: 13px;
            
font-weight: 700;
            
margin-bottom: 7px;
        
}
        
.field input {
            
width: 100%;
            
padding: 13px 15px;
            
border: 1px solid #DCE5E5;
            
border-radius: 10px;
            
background: #FAFCFB;
            
outline: none;
        
}
        
.field input:focus {
            
border-color: #24B987;
            
box-shadow: 0 0 0 3px rgba(85,230,176,.13);
        
}
        
.auth-submit {
            
width: 100%;
            
margin-top: 8px;
        
}
        
.form-footer {
            
text-align: center;
            
font-size: 13px;
            
color: #718096;
            
margin-top: 20px;
        
}
        
.form-footer button {
            
border: none;
            
background: none;
            
color: #15966B;
            
font-weight: 800;
        
}
        
.form-message {
            
padding: 12px;
            
border-radius: 9px;
            
margin-bottom: 15px;
            
font-size: 13px;
        
}
        
.success { background: #E5FFF4; color: #08784F; }
        
.error { background: #FFF0F0; color: #B42318; }
        
.form-message ul { padding-left: 18px; }
        
.hidden { display: none !important; }
        
.user-welcome {
            
padding: 20px;
            
background: #F2F8F5;
            
border-radius: 14px;
        
}
        
@media(max-width: 900px) {
            
.trek-grid { grid-template-columns: repeat(2, 1fr); }
            
.safety { grid-template-columns: 1fr; }
            
.auth-layout { max-width: 620px; grid-template-columns: 1fr; }
            
.auth-photo { min-height: 270px; padding: 30px; }
        
}
        
@media(max-width: 600px) {
            
.navbar { padding: 20px; flex-wrap: wrap; gap: 10px; }
            
.nav-links { gap: 10px; }
            
.nav-links a { font-size: 11px; }
            
.hero { height: 680px; padding-top: 120px; }
            
.hero-photo { height: 460px; object-position: 28% 0; }
            
.section { padding: 60px 6%; }
            
.safety { padding: 60px 6%; gap: 35px; }
            
.steps { flex-direction: column; align-items: stretch; }
            
.steps li { height: auto !important; }
            
.section-heading h2 { font-size: 31px; }
            
.trek-grid { grid-template-columns: 1fr; }
            
.auth-section { padding: 90px 15px 40px; }
            
.auth-form-area { padding: 35px 24px; }
            
.auth-photo h2 { font-size: 31px; }
        
}
    
</style>
</head>
<body>
<header class="navbar">
    
<div class="brand"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" aria-hidden="true"><clipPath id="b"><circle cx="60" cy="60" r="56"/></clipPath><circle cx="60" cy="60" r="60" fill="#fff"/><g clip-path="url(#b)"><path d="M0 0H120V120H0Z" fill="#55E6B0"/><circle cx="84" cy="36" r="15" fill="#F7F8F5"/><path d="M0 84 22 58l14 12 14-14 70 40v24H0Z" fill="#1FA67A"/><path d="M-6 120 44 26q3-5 6 0l12 20 7-7q3-3 5 1l50 80Z" fill="#102D4A"/><path d="M44 26q3-5 6 0l12 20 7-7q3-3 5 1L87 61 L77 56 L69 63 L61 53 L52 65 L44 56 L37 66 L30 60 L23 65Z" fill="#fff"/><path d="M-2 72Q56 112 122 66" fill="none" stroke="#fff" stroke-width="2.5"/><path transform="translate(14 81.5) rotate(24)" d="M-7.5 0H7.5V17L0 13.500L-7.5 17Z" fill="#2467B3"/><path transform="translate(33 88.5) rotate(13)" d="M-7.5 0H7.5V17L0 13.500L-7.5 17Z" fill="#fff"/><path transform="translate(53 91) rotate(1)" d="M-7.5 0H7.5V17L0 13.500L-7.5 17Z" fill="#D3213C"/><path transform="translate(73 88.5) rotate(-10)" d="M-7.5 0H7.5V17L0 13.500L-7.5 17Z" fill="#2E9E5B"/><path transform="translate(92 82) rotate(-20)" d="M-7.5 0H7.5V17L0 13.500L-7.5 17Z" fill="#F7BE43"/><path transform="translate(109 73.5) rotate(-27)" d="M-7.5 0H7.5V17L0 13.500L-7.5 17Z" fill="#2467B3"/></g></svg>Trek<span>Connect.</span></div>
    
<nav class="nav-links">
        
<a href="#home">Home</a>
        
<a href="#treks">Treks</a>
        
@guest
            
<a href="#account" class="nav-login" onclick="showAuth('login')">Login</a>
            
<a href="#account" class="nav-register" onclick="showAuth('register')">Register</a>
        
@else
            
<a href="#account">My Account</a>
        
@endguest
    
</nav>
</header>
<section class="hero" id="home">
    
<img class="hero-photo"
        
src="https://commons.wikimedia.org/wiki/Special:FilePath/Mardi_Himal_basecamp_panorama.jpg?width=2000"
        
alt="Mardi Himal Base Camp with prayer flags, clouds and snow mountains">
    
<h1>Trekking in Nepal</h1>
</section>
<section class="section" id="treks">
    
<div class="section-heading">
        
<h2>Our treks</h2>
    
</div>
    
<div class="trek-grid">
        
<article class="trek-card">
            
<img src="https://commons.wikimedia.org/wiki/Special:FilePath/Ama_Dablam,_Nepal.jpg?width=700"
                
alt="Ama Dablam, Everest region">
            
<div class="trek-info">
                
<h3>Everest Base Camp</h3>
                
<p>14 days · up to 5,364 m</p>
            
</div>
        
</article>
        
<article class="trek-card">
            
<img src="https://commons.wikimedia.org/wiki/Special:FilePath/Annapurna_South_and_Machapuchare_from_Ghandruk_2.jpg?width=700"
                
alt="Annapurna and Machhapuchhre">
            
<div class="trek-info">
                
<h3>Annapurna Circuit</h3>
                
<p>13 days · up to 5,416 m</p>
            
</div>
        
</article>
        
<article class="trek-card">
            
<img src="https://commons.wikimedia.org/wiki/Special:FilePath/Around_Kyanjin_Valley,_Langtang_National_Park,_Rasuwa,_Nepal_24.jpg?width=700"
                
alt="Kyanjin Valley, Langtang">
            
<div class="trek-info">
                
<h3>Langtang Valley</h3>
                
<p>8 days · up to 4,984 m</p>
            
</div>
        
</article>
        
<article class="trek-card">
            
<img src="https://commons.wikimedia.org/wiki/Special:FilePath/Mardi_Himal_basecamp_panorama.jpg?width=700"
                
alt="Mardi Himal Base Camp">
            
<div class="trek-info">
                
<h3>Mardi Himal</h3>
                
<p>5 days · up to 4,500 m</p>
            
</div>
        
</article>
    
</div>
    
<div style="text-align: center; margin-top: 40px;">
        
<a href="{{ route('treks.index') }}" class="primary-btn" style="display: inline-block; text-decoration: none;">
            
View all treks →
        
</a>
    
</div>
</section>
<section class="safety">
    
<div>
        
<h2>Climb slowly</h2>
        
<p>There is less oxygen high in the mountains. Above 3,000 m, sleep at most 500 m higher than the night before.</p>
    
</div>
    
<div>
        
<ol class="steps">
            
<li style="height: 90px"><strong>3,440 m</strong>Namche Bazaar</li>
            
<li style="height: 154px"><strong>3,867 m</strong>Tengboche</li>
            
<li style="height: 165px"><strong>3,940 m</strong>Pangboche</li>
            
<li style="height: 236px"><strong>4,410 m</strong>Dingboche</li>
            
<li style="height: 264px"><strong>4,600 m</strong>Thukla</li>
        
</ol>
        
<p class="steps-note">Places to sleep on the way to Everest Base Camp. Each one is less than 500 m above the last.</p>
    
</div>
</section>
<section class="auth-section" id="account">
    
<div class="auth-layout">
        
<div class="auth-photo" id="auth-photo">
            
<div class="eyebrow" id="photo-eyebrow">In this photo</div>
            
<h2 id="photo-heading">The way to Everest Base Camp</h2>
            
<p id="photo-description">
                
5,364 m high. The trek takes 14 days.
            
</p>
            
<div class="photo-credit" id="photo-credit">
                
Photo: <a href="https://commons.wikimedia.org/wiki/File:Trekking_to_Everest_Base_Camp.jpg"
                    
target="_blank" rel="noopener">Everest Base Camp</a>
                
· Wikimedia Commons
            
</div>
        
</div>
        
<div class="auth-form-area">
            
<div class="auth-brand">Trek<span>Connect.</span></div>
            
@auth
                
<div class="user-welcome">
                    
<h2>Welcome, {{ Auth::user()->name }}!</h2>
                    
<p class="subtext">You're signed in to TrekConnect.</p>
                    
<form method="POST" action="{{ route('logout') }}">
                        
@csrf
                        
<button class="primary-btn" type="submit">Logout</button>
                    
</form>
                
</div>
            
@else
                
<h2 id="auth-heading">Welcome back!</h2>
                
<p class="subtext" id="auth-subheading">
                    
Login with your email and password.
                
</p>
                
<div class="tabs">
                    
<button type="button" class="tab active" id="login-tab"
                        
onclick="showAuth('login')">Login</button>
                    
<button type="button" class="tab" id="register-tab"
                        
onclick="showAuth('register')">Register</button>
                
</div>
                
@if(session('success'))
                    
<div class="form-message success">{{ session('success') }}</div>
                
@endif
                
@if($errors->any())
                    
<div class="form-message error">
                        
<ul>
                            
@foreach($errors->all() as $error)
                                
<li>{{ $error }}</li>
                            
@endforeach
                        
</ul>
                    
</div>
                
@endif
                
<form id="login-form" method="POST" action="{{ route('login') }}">
                    
@csrf
                    
<div class="field">
                        
<label>Email address</label>
                        
<input type="email" name="email" value="{{ old('email') }}"
                            
placeholder="you@example.com" required>
                    
</div>
                    
<div class="field">
                        
<label>Password</label>
                        
<input type="password" name="password"
                            
placeholder="Enter your password" required>
                    
</div>
                    
<button type="submit" class="primary-btn auth-submit">
                        
Login
                    
</button>
                    
<div class="form-footer">
                        
Don't have an account?
                        
<button type="button" onclick="showAuth('register')">Register</button>
                    
</div>
                
</form>
                
<form id="register-form" class="hidden"
                    
method="POST" action="{{ route('register') }}">
                    
@csrf
                    
<div class="field">
                        
<label>Full name</label>
                        
<input type="text" name="name" value="{{ old('name') }}"
                            
placeholder="Your full name" required>
                    
</div>
                    
<div class="field">
                        
<label>Email address</label>
                        
<input type="email" name="email" value="{{ old('email') }}"
                            
placeholder="you@example.com" required>
                    
</div>
                    
<div class="field">
                        
<label>Password</label>
                        
<input type="password" name="password"
                            
placeholder="At least 8 characters" minlength="8" required>
                    
</div>
                    
<div class="field">
                        
<label>Confirm password</label>
                        
<input type="password" name="password_confirmation"
                            
placeholder="Enter password again" minlength="8" required>
                    
</div>
                    
<button type="submit" class="primary-btn auth-submit">
                        
Register
                    
</button>
                    
<div class="form-footer">
                        
Already have an account?
                        
<button type="button" onclick="showAuth('login')">Login</button>
                    
</div>
                
</form>
            
@endauth
        
</div>
    
</div>
</section>
<script>
    
function showAuth(type) {
        
const login = type === 'login';
        
const photo = document.getElementById('auth-photo');
        
const loginForm = document.getElementById('login-form');
        
const registerForm = document.getElementById('register-form');
        
if (!photo || !loginForm || !registerForm) return;
        
loginForm.classList.toggle('hidden', !login);
        
registerForm.classList.toggle('hidden', login);
        
document.getElementById('login-tab').classList.toggle('active', login);
        
document.getElementById('register-tab').classList.toggle('active', !login);
        
document.getElementById('auth-heading').textContent =
            
login ? 'Welcome back!' : 'Create your account';
        
document.getElementById('auth-subheading').textContent =
            
login
                
? 'Login with your email and password.'
                
: 'Fill in this form to register.';
        
photo.classList.toggle('register-photo', !login);
        
document.getElementById('photo-heading').textContent =
            
login
                
? 'The way to Everest Base Camp'
                
: 'Annapurna Base Camp';
        
document.getElementById('photo-description').textContent =
            
login
                
? '5,364 m high. The trek takes 14 days.'
                
: '4,130 m high, in the Annapurna region.';
        
document.getElementById('photo-credit').innerHTML = login
            
? 'Photo: <a href="https://commons.wikimedia.org/wiki/File:Trekking_to_Everest_Base_Camp.jpg" target="_blank" rel="noopener">Everest Base Camp</a> · Wikimedia Commons'
            
: 'Photo: <a href="https://commons.wikimedia.org/wiki/File:Trekking._At_annapurna_base_camp.jpg" target="_blank" rel="noopener">Annapurna Base Camp</a> · Wikimedia Commons';
        
document.getElementById('account').scrollIntoView({behavior: 'smooth'});
    
}
    
@if($errors->any() && old('name'))
        
showAuth('register');
    
@endif
</script>
</body>
</html>
