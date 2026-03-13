<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MediCare - Votre santé, notre priorité</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins','Segoe UI',sans-serif;}
body{
min-height:100vh;
background:linear-gradient(rgba(0,20,30,0.85),rgba(0,40,50,0.9)),
url('https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?q=80&w=2091&auto=format&fit=crop');
background-size:cover;background-position:center;background-attachment:fixed;
}

.container{max-width:1400px;margin:0 auto;padding:20px 40px;}

.navbar{display:flex;justify-content:space-between;align-items:center;padding:20px 0;
border-bottom:1px solid rgba(255,255,255,0.1);margin-bottom:60px;}

.logo{display:flex;align-items:center;gap:10px;}
.logo-icon{width:50px;height:50px;background:linear-gradient(135deg,#00d2ff,#3a7bd5);
border-radius:15px;display:flex;align-items:center;justify-content:center;font-size:28px;color:white;}
.logo-text{color:white;font-size:28px;font-weight:700;}
.logo-text span{color:#00d2ff;font-weight:300;}

.nav-links{display:flex;gap:40px;}
.nav-links a{color:rgba(255,255,255,0.8);text-decoration:none;font-weight:500;}
.nav-links a:hover{color:white;}

.auth-buttons{display:flex;gap:15px;}

.btn-login,.btn-register{
padding:12px 30px;border-radius:30px;font-weight:600;text-decoration:none;color:white;
}
.btn-login{border:2px solid rgba(255,255,255,0.2);}
.btn-register{background:linear-gradient(135deg,#00d2ff,#3a7bd5);border:none;}

.hero{text-align:center;margin-bottom:80px;}
.hero h1{color:white;font-size:4em;font-weight:700;margin-bottom:20px;}
.hero h1 span{
background:linear-gradient(135deg,#00d2ff,#3a7bd5);
-webkit-background-clip:text;-webkit-text-fill-color:transparent;
}
.hero p{color:rgba(255,255,255,0.8);font-size:1.2em;max-width:700px;margin:0 auto 40px;}

.hero-stats{display:flex;justify-content:center;gap:80px;}
.stat-number{color:white;font-size:2.5em;font-weight:700;}
.stat-label{color:rgba(255,255,255,0.6);}

.specialties-section{margin-top:80px;}
.section-title h2{color:white;font-size:2.5em;}
.section-title span{color:#00d2ff;}

.specialties-carousel{overflow-x:auto;padding:20px 0;}
.specialties-wrapper{display:flex;gap:30px;width:max-content;}

.specialty-card{
width:350px;background:white;border-radius:30px;padding:30px;
box-shadow:0 20px 40px rgba(0,0,0,0.2);
}

.card-icon{font-size:40px;margin-bottom:20px;}
.card-footer a{
display:block;padding:15px;text-align:center;border-radius:20px;
background:linear-gradient(135deg,#00d2ff,#3a7bd5);color:white;text-decoration:none;
}

.login-message{text-align:center;margin-top:40px;color:white;}

</style>
</head>

<body>
<div class="container">

<!-- NAVBAR -->
<nav class="navbar">
<div class="logo">
<div class="logo-icon">⚕️</div>
<div class="logo-text">Medi<span>Care</span></div>
</div>

<div class="nav-links">
<a href="#home">Accueil</a>
<a href="#specialties">Spécialités</a>
</div>

<div class="auth-buttons">
@auth
<a href="{{ url('/dashboard') }}" class="btn-register">Dashboard</a>
@else
<a href="{{ route('login') }}" class="btn-login">Connexion</a>
<a href="{{ route('register') }}" class="btn-register">Inscription</a>
@endauth
</div>
</nav>

<!-- HERO -->
<div class="hero" id="home">
<h1>Votre santé, <span>notre priorité</span></h1>
<p>Prenez rendez-vous avec les meilleurs spécialistes en quelques clics.</p>

<div class="hero-stats">
<div>
<span class="stat-number">50+</span>
<span class="stat-label">Médecins</span>
</div>
<div>
<span class="stat-number">25+</span>
<span class="stat-label">Spécialités</span>
</div>
</div>
</div>

<!-- SPECIALTIES -->
<div class="specialties-section" id="specialties">
<div class="section-title">
<h2>Nos <span>Spécialités</span></h2>
</div>

<div class="specialties-carousel">
<div class="specialties-wrapper">

@forelse($specialties as $specialty)
<div class="specialty-card">
<div class="card-icon">🏥</div>
<h3>{{ $specialty->name }}</h3>
<p>{{ $specialty->description }}</p>

<div class="card-footer">
<a href="{{ route('specialties.doctors', $specialty->id) }}">
Prendre RDV
</a>
</div>
</div>
@empty
<div class="specialty-card">
<h3>Aucune spécialité</h3>
</div>
@endforelse

</div>
</div>

@guest
<div class="login-message">
<p>🔒 Connectez-vous pour prendre rendez-vous</p>
</div>
@endguest

</div>

</div>
</body>
</html>
