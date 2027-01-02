@php
    $photos = [
        'Everest Base Camp' => 'Ama_Dablam,_Nepal.jpg',
        'Annapurna Circuit' => 'Annapurna_South_and_Machapuchare_from_Ghandruk_2.jpg',
        'Langtang Valley' => 'Around_Kyanjin_Valley,_Langtang_National_Park,_Rasuwa,_Nepal_24.jpg',
        'Mardi Himal' => 'Mardi_Himal_basecamp_panorama.jpg',
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Treks - TrekConnect Nepal</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');
        :root {
            --navy: #102D4A;
            --mint: #55E6B0;
            --white: #F7F8F5;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--navy);
        }
        .navbar {
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--navy);
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            margin-left: 25px;
        }
        .navbar .brand { font-size: 25px; font-weight: 800; margin-left: 0; }
        .brand span { color: var(--mint); }
        .section { padding: 65px 8%; }
        .section-heading { text-align: center; margin-bottom: 40px; }
        .section-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 40px;
            margin-bottom: 10px;
        }
        .section-heading p { color: #5B6B7F; }
        .trek-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 22px;
        }
        .trek-card {
            background: white;
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(16,45,74,.08);
        }
        .trek-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
        }
        .trek-info { padding: 20px; }
        .trek-info h2 { font-size: 19px; margin-bottom: 8px; }
        .trek-info p { font-size: 14px; line-height: 1.6; color: #5B6B7F; }
        .trek-info .facts { color: var(--navy); font-weight: 700; margin-bottom: 8px; }
        .credit { text-align: center; font-size: 12px; color: #5B6B7F; margin-top: 35px; }
    </style>
</head>
<body>
<header class="navbar">
    <a href="{{ route('home') }}" class="brand">Trek<span>Connect.</span></a>
    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('home') }}#account">{{ auth()->check() ? 'My Account' : 'Login' }}</a>
    </nav>
</header>
<main class="section">
    <div class="section-heading">
        <h1>All treks in Nepal</h1>
        <p>Compare the days, difficulty and altitude of each trek.</p>
    </div>
    <div class="trek-grid">
        @forelse ($treks as $trek)
            <article class="trek-card">
                @isset($photos[$trek->route_name])
                    <img src="https://commons.wikimedia.org/wiki/Special:FilePath/{{ $photos[$trek->route_name] }}?width=700"
                        alt="{{ $trek->route_name }} trek">
                @endisset
                <div class="trek-info">
                    <h2>{{ $trek->route_name }}</h2>
                    <p class="facts">
                        {{ $trek->duration_days }} days · {{ ucfirst($trek->difficulty_level) }} · {{ number_format($trek->max_altitude) }} m
                    </p>
                    <p>{{ $trek->description }}</p>
                </div>
            </article>
        @empty
            <p>No treks have been added yet.</p>
        @endforelse
    </div>
    <p class="credit">Photos: Wikimedia Commons</p>
</main>
</body>
</html>
