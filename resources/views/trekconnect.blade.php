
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

        * {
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
            font-size: 25px;
            font-weight: 800;
        }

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

        /* LANDING PAGE HERO - UPDATED NEPAL IMAGE */

        .hero {
            min-height: 760px;
            height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 10% 70px;
            color: white;
            background:
                linear-gradient(90deg, rgba(8,28,47,.88), rgba(8,28,47,.25)),
                url('https://commons.wikimedia.org/wiki/Special:FilePath/Mardi_Himal_basecamp_panorama.jpg?width=2000')
                center/cover no-repeat;
        }

        .hero-content { max-width: 720px; }

        .eyebrow {
            color: var(--mint);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(48px, 6vw, 82px);
            line-height: 1.08;
            margin-bottom: 24px;
        }

        .hero h1 span { color: var(--mint); }

        .hero-description {
            max-width: 560px;
            color: rgba(255,255,255,.85);
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 32px;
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

        .outline-btn {
            margin-left: 10px;
            padding: 14px 25px;
            color: white;
            border: 1px solid white;
            border-radius: 35px;
            background: transparent;
            font-weight: 700;
        }

        .stats {
            display: flex;
            gap: 45px;
            margin-top: 60px;
        }

        .stat strong {
            display: block;
            font-size: 24px;
            color: var(--mint);
        }

        .stat small { color: rgba(255,255,255,.75); }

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
            .auth-layout { max-width: 620px; grid-template-columns: 1fr; }
            .auth-photo { min-height: 270px; padding: 30px; }
        }

        @media(max-width: 600px) {
            .navbar { padding: 20px; }
            .nav-links { gap: 10px; }
            .nav-links a { font-size: 11px; }
            .hero { min-height: 720px; padding: 120px 7% 60px; }
            .hero h1 { font-size: 48px; }
            .stats { gap: 20px; flex-wrap: wrap; }
            .section { padding: 60px 6%; }
            .section-heading h2 { font-size: 31px; }
            .trek-grid { grid-template-columns: 1fr; }
            .auth-section { padding: 90px 15px 40px; }
            .auth-form-area { padding: 35px 24px; }
            .auth-photo h2 { font-size: 31px; }
            .outline-btn { margin: 12px 0 0; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">Trek<span>Connect.</span></div>

    <nav class="nav-links">
        <a href="#home">Home</a>
        <a href="#treks">Explore Treks</a>

        @guest
            <a href="#account" class="nav-login" onclick="showAuth('login')">Login</a>
            <a href="#account" class="nav-register" onclick="showAuth('register')">Join Us</a>
        @else
            <a href="#account">My Account</a>
        @endguest
    </nav>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <div class="eyebrow">Discover the beauty of Nepal</div>

        <h1>Your next great <span>adventure</span> starts here.</h1>

        <p class="hero-description">
            Discover Nepal's breathtaking trails, create personalized
            trekking itineraries and experience the Himalayas with confidence.
        </p>

        <button class="primary-btn"
            onclick="document.getElementById('treks').scrollIntoView({behavior:'smooth'})">
            Explore Treks →
        </button>

        @guest
            <button class="outline-btn" onclick="showAuth('register')">
                Start Planning
            </button>
        @endguest

        <div class="stats">
            <div class="stat"><strong>01</strong><small>Discover routes</small></div>
            <div class="stat"><strong>02</strong><small>Plan your journey</small></div>
            <div class="stat"><strong>03</strong><small>Explore Nepal</small></div>
        </div>
    </div>
</section>

<section class="section" id="treks">
    <div class="section-heading">
        <small>Find your next adventure</small>
        <h2>Explore Nepal's iconic treks</h2>
    </div>

    <div class="trek-grid">
        <article class="trek-card">
            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Ama_Dablam,_Nepal.jpg?width=700"
                alt="Ama Dablam, Everest region">
            <div class="trek-info">
                <h3>Everest Base Camp</h3>
                <p>12–14 days · Maximum altitude 5,364m</p>
            </div>
        </article>

        <article class="trek-card">
            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Annapurna_South_and_Machapuchare_from_Ghandruk_2.jpg?width=700"
                alt="Annapurna and Machhapuchhre">
            <div class="trek-info">
                <h3>Annapurna Circuit</h3>
                <p>12–16 days · Thorong La 5,416m</p>
            </div>
        </article>

        <article class="trek-card">
            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Around_Kyanjin_Valley,_Langtang_National_Park,_Rasuwa,_Nepal_24.jpg?width=700"
                alt="Kyanjin Valley, Langtang">
            <div class="trek-info">
                <h3>Langtang Valley</h3>
                <p>7–9 days · Kyanjin area 3,870m</p>
            </div>
        </article>

        <article class="trek-card">
            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Mardi_Himal_basecamp_panorama.jpg?width=700"
                alt="Mardi Himal Base Camp">
            <div class="trek-info">
                <h3>Mardi Himal</h3>
                <p>5–7 days · High Camp and viewpoint</p>
            </div>
        </article>
    </div>
</section>

<section class="auth-section" id="account">
    <div class="auth-layout">

        <div class="auth-photo" id="auth-photo">
            <div class="eyebrow" id="photo-eyebrow">The Himalayas are calling</div>
            <h2 id="photo-heading">Every journey begins with a single step.</h2>
            <p id="photo-description">
                Discover the trails of Everest and experience the beauty
                of Nepal's incredible mountains.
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
                    Sign in to continue your trekking journey.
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
                        Login to TrekConnect →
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
                        Create My Account →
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
                ? 'Sign in to continue your trekking journey.'
                : 'Join TrekConnect and start planning your adventure.';

        photo.classList.toggle('register-photo', !login);

        document.getElementById('photo-eyebrow').textContent =
            login ? 'The Himalayas are calling' : 'Your adventure starts here';

        document.getElementById('photo-heading').textContent =
            login
                ? 'Every journey begins with a single step.'
                : 'Make your next journey unforgettable.';

        document.getElementById('photo-description').textContent =
            login
                ? 'Discover the trails of Everest and experience the beauty of Nepal.'
                : 'From Annapurna Base Camp to the highest Himalayan trails, your journey starts with TrekConnect.';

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
