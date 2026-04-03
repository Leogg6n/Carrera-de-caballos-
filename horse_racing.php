<?php
// horse_racing.php - Juego de carreras de caballos

require_once __DIR__ . '/app/core/session.php';
require_once __DIR__ . '/app/middleware/auth.php';
require_once __DIR__ . '/app/config/database.php';

// === TRADUCCIONES ===
$lang = [
    'es' => [
        'title'          => 'Carrera de Caballos | DGB Infinity',
        'horse_racing'   => 'Carrera de Caballos',
        'loading'        => 'Cargando imágenes...',
        'start'          => 'Iniciar Carrera',
        'inicio'         => 'Inicio',
        'tarea'          => 'Tarea',
        'referidos'      => 'Referidos',
        'juegos'         => 'Juegos',
        'ajustes'        => 'Ajustes',
    ],
    'en' => [
        'title'          => 'Horse Racing | DGB Infinity',
        'horse_racing'   => 'Horse Racing',
        'loading'        => 'Loading images...',
        'start'          => 'Start Race',
        'inicio'         => 'Home',
        'tarea'          => 'Task',
        'referidos'      => 'Referrals',
        'juegos'         => 'Games',
        'ajustes'        => 'Settings',
    ]
];

function t($key) {
    global $lang;
    $current = $_SESSION['lang'] ?? 'es';
    return $lang[$current][$key] ?? $key;
}

$currentLang = $_SESSION['lang'] ?? 'es';
$userId = $_SESSION['user']['id'];

// Obtener datos del usuario
$stmt = $pdo->prepare("SELECT usuario FROM usuarios WHERE id = ? LIMIT 1");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) die("Usuario no encontrado");

?>
<!DOCTYPE html>
<html lang="<?= $currentLang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title><?= t('title') ?></title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        a, button {
            -webkit-tap-highlight-color: transparent;
        }
        a:active, button:active {
            opacity: .7;
            transform: scale(.97);
            transition: .1s;
        }
        html, body {
            min-height: 100%;
        }
        :root {
            --gold: #f5b042;
            --gold-light: #ffc857;
            --gold-dark: #e09d32;
            --gold-glow: rgba(245, 176, 66, 0.6);
            --bg-dark: #0a0a0f;
            --bg-card: #111217;
            --text: #eaeaea;
            --text-muted: #b0b0c0;
            --border: rgba(245, 176, 66, 0.3);
            --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --shadow-hover: 0 30px 55px -12px rgba(245, 176, 66, 0.3);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --success: #22c55e;
            --warning: #facc15;
            --danger: #ef4444;
        }
        body {
            background: radial-gradient(circle at 20% 10%, rgba(245,176,66,0.1), transparent 40%),
                        radial-gradient(circle at 80% 90%, rgba(245,176,66,0.08), transparent 40%),
                        #050507;
            color: var(--text);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            text-align: center;
        }
        .topbar { display: none; }
        @media (min-width: 702px) {
            .topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 20px 60px;
                background: rgba(0,0,0,0.3);
                backdrop-filter: blur(12px);
                border-bottom: 1px solid var(--border);
                position: sticky;
                top: 0;
                z-index: 1000;
            }
            .logo {
                color: var(--gold);
                font-weight: 700;
                font-size: 20px;
                text-shadow: 0 0 10px var(--gold-glow);
            }
            .top-nav a {
                color: #aaa;
                margin-left: 30px;
                text-decoration: none;
                font-weight: 500;
                transition: .2s;
                position: relative;
            }
            .top-nav a:hover,
            .top-nav a.active {
                color: var(--gold);
                text-shadow: 0 0 8px var(--gold-glow);
            }
            .top-nav a.active::after {
                content: '';
                position: absolute;
                bottom: -10px;
                left: 0;
                width: 100%;
                height: 3px;
                background: linear-gradient(90deg, transparent, var(--gold), transparent);
                border-radius: 3px;
                animation: slideIn 0.4s ease;
            }
            @keyframes slideIn {
                from { transform: scaleX(0); opacity: 0; }
                to { transform: scaleX(1); opacity: 1; }
            }
        }
        .dashboard {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            padding: 10px 8px 100px;
            display: flex;
            flex-direction: column;
            gap: 0;
            min-height: 100vh;
        }
        @media (min-width: 702px) {
            .dashboard {
                max-width: 1200px;
                margin: 60px auto;
                padding: 40px 40px 60px;
                gap: 40px;
            }
            .bottom-menu {
                display: none !important;
            }
        }
        .card {
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
            backdrop-filter: none;
            transition: none;
            position: relative;
            overflow: visible;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        @media (min-width: 702px) {
            .card {
                padding: 0;
            }
        }
        .card::before {
            display: none;
        }
        .card-header {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 24px;
            text-align: center;
        }
        .card-header h2 {
            font-size: 28px;
            color: var(--gold-light);
            text-shadow: 0 0 15px rgba(245, 176, 66, 0.4);
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        #viewport {
            width: 99%;
            max-width: 800px;
            height: 350px;
            margin: -12px auto 20px;
            overflow: hidden;
            border: none;
            position: relative;
            border-radius: 24px;
            background: #000;
            box-shadow: none;
        }

        #fondo {
            position: absolute;
            width: 4230px;
            height: 100%;
            z-index: 1;
            display: flex;
        }

        .fondo-item {
            width: 470px;
            height: 100%;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            margin-right: -1px;
        }

        .fondo-item:nth-child(1) { background-image: url('11.png'); }
        .fondo-item:nth-child(2) { background-image: url('12.png'); }
        .fondo-item:nth-child(3) { background-image: url('12.png'); }
        .fondo-item:nth-child(4) { background-image: url('12.png'); }
        .fondo-item:nth-child(5) { background-image: url('12.png'); }
        .fondo-item:nth-child(6) { background-image: url('12.png'); }
        .fondo-item:nth-child(7) { background-image: url('13.png'); }
        .fondo-item:nth-child(8) { background-image: url('12.png'); }
        .fondo-item:nth-child(9) { background-image: url('12.png'); }

        #pista {
            position: absolute;
            width: 12000px;
            height: 100%;
            z-index: 2;
        }

        .caballo {
            position: absolute;
            left: 50px;
            width: 200px;
            height: 150px;
            object-fit: contain;
            z-index: 10;
            transition: none;
        }

        #caballo1 { top: 20px; }
        #caballo2 { top: 100px; }

        #loading {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            background: rgba(0,0,0,0.95);
            padding: 40px;
            border-radius: 24px;
            z-index: 1000;
            font-size: 18px;
            border: 1px solid rgba(245, 176, 66, 0.3);
            backdrop-filter: blur(10px);
            text-align: center;
            min-width: 300px;
            max-width: 90%;
            width: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .loading-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        
        .loading-icon {
            font-size: 48px;
            animation: loadingBounce 1.5s ease-in-out infinite;
            width: 120px;
            height: 90px;
            background-image: url('5.png');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            margin: 0 auto;
        }
        
        .loading-title {
            font-size: 16px;
            color: var(--gold-light);
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .progress-bar-container {
            width: 100%;
            height: 6px;
            background: rgba(245, 176, 66, 0.1);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(245, 176, 66, 0.2);
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
            border-radius: 10px;
            width: 0%;
            transition: width 0.3s ease;
            box-shadow: 0 0 10px rgba(245, 176, 66, 0.5);
        }
        
        .progress-text {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        .progress-percent {
            font-size: 24px;
            color: var(--gold-light);
            font-weight: 700;
        }
        
        @keyframes loadingBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        #startBtn {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border: none;
            border-radius: 50px;
            padding: 14px 50px;
            color: #000;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 16px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(245,176,66,0.3);
            letter-spacing: 0.5px;
        }

        #startBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(245,176,66,0.5);
        }

        #startBtn:disabled {
            background: rgba(255,255,255,0.1);
            color: var(--text-muted);
            cursor: not-allowed;
            box-shadow: none;
        }

        .bottom-menu {
            display: none;
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            height: 70px;
            background: rgba(17,17,22,.95);
            backdrop-filter: blur(14px);
            border-top: 1px solid rgba(212,175,55,.2);
            justify-content: space-around;
            align-items: center;
            z-index: 1000;
            border-radius: 22px 22px 0 0;
        }
        @media (max-width: 801px) {
            .bottom-menu { display: flex; }
        }
        .bottom-menu a {
            flex: 1;
            text-align: center;
            color: #888;
            font-size: 11px;
            text-decoration: none;
        }
        .bottom-menu a span {
            display: block;
            font-size: 20px;
            margin-bottom: 2px;
        }
        .bottom-menu a.active {
            color: var(--gold);
        }
        .bottom-menu .center {
            background: linear-gradient(135deg, #d4af37, #f5d76e);
            color: #000;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-top: -30px;
            position: relative;
            animation: float 3s ease-in-out infinite;
            box-shadow: 0 0 20px rgba(212,175,55,.6);
        }
        .bottom-menu .center::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,175,55,.6) 0%, transparent 70%);
            animation: glowPulse 2.5s infinite ease-in-out;
            z-index: -1;
        }
        @keyframes glowPulse {
            0% { transform: scale(1); opacity: .7; }
            50% { transform: scale(1.4); opacity: .2; }
            100% { transform: scale(1); opacity: .7; }
        }
        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0); }
        }
        .bottom-menu .center:active {
            transform: scale(.92);
            box-shadow: 0 0 35px rgba(212,175,55,.9);
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="logo">💎 DGB Infinity</div>
    <nav class="top-nav">
        <a href="/dashboard.php"><?= t('inicio') ?></a>
        <a href="/tarea.php"><?= t('tarea') ?></a>
        <a href="/referidos.php"><?= t('referidos') ?></a>
        <a href="/juego.php"><?= t('juegos') ?></a>
        <a href="/ajustes.php"><?= t('ajustes') ?></a>
    </nav>
</header>

<div class="dashboard">
    <div class="card">
        <div id="viewport">
            <div id="fondo">
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
                <div class="fondo-item"></div>
            </div>
            <div id="pista"></div>
            <img id="caballo1" class="caballo" src="5.png">
            <img id="caballo2" class="caballo" src="5.png">
        </div>

        <button id="startBtn" onclick="iniciar()" disabled><?= t('start') ?></button>
        
        <div id="loading">
            <div class="loading-content">
                <div class="loading-icon"></div>
                <div class="loading-title"><?= t('loading') ?></div>
                <div class="progress-bar-container">
                    <div class="progress-bar" id="progressBar"></div>
                </div>
                <div class="progress-text" id="loadingText">Cargando imágenes...</div>
                <div class="progress-percent" id="progressPercent">0%</div>
            </div>
        </div>
    </div>
</div>

<nav class="bottom-menu">
    <a href="/tarea.php"><span>📝</span><?= t('tarea') ?></a>
    <a href="/referidos.php"><span>👥</span><?= t('referidos') ?></a>
    <a href="/dashboard.php" class="center">💎</a>
    <a href="/juego.php"><span>🎮</span><?= t('juegos') ?></a>
    <a href="/ajustes.php"><span>⚙️</span><?= t('ajustes') ?></a>
</nav>

<script>
// Lista de imágenes a precargar
const imagenes = [
    "5.png", "1.png", "2.png", "3.png", "4.png",
    "11.png", "12.png", "13.png"
];

let cargadas = 0;
let total = imagenes.length;

function actualizarProgreso() {
    const porcentaje = Math.floor((cargadas / total) * 100);
    const progressBar = document.getElementById("progressBar");
    const progressPercent = document.getElementById("progressPercent");
    const loadingText = document.getElementById("loadingText");
    
    if (progressBar) progressBar.style.width = porcentaje + "%";
    if (progressPercent) progressPercent.textContent = porcentaje + "%";
    
    if (loadingText) {
        if (porcentaje < 50) {
            loadingText.textContent = "Cargando recursos...";
        } else {
            loadingText.textContent = "Cargando gráficos...";
        }
    }
}

function imagenCargada() {
    cargadas++;
    actualizarProgreso();
    
    if (cargadas === total) {
        setTimeout(() => {
            document.getElementById("loading").style.display = "none";
            document.getElementById("startBtn").disabled = false;
            document.getElementById("caballo1").src = "5.png";
            document.getElementById("caballo2").src = "5.png";
        }, 300);
    }
}

imagenes.forEach(src => {
    const img = new Image();
    img.onload = imagenCargada;
    img.onerror = imagenCargada;
    img.src = src;
});

// Frames
let framesCorriendo = ["1.png", "2.png", "3.png", "4.png"];

let frameIndex1 = 0;
let frameIndex2 = 0;

let pistaX = 0;
let velocidad = 10;

let ultimoTiempo = 0;
let intervaloFrame = 90;

let fase = "espera";
let carreraTerminada = false;

function animar(tiempo){
    let pista = document.getElementById("pista");
    let fondo = document.getElementById("fondo");
    let caballo1 = document.getElementById("caballo1");
    let caballo2 = document.getElementById("caballo2");

    if (carreraTerminada) return;

    if (fase === "corriendo") {
        pistaX -= velocidad;
        pista.style.left = pistaX + "px";

        let fondoX = pistaX * 0.3;
        while (fondoX <= -4230) fondoX += 4230;
        while (fondoX > 0) fondoX -= 4230;
        fondo.style.left = fondoX + "px";

        if (pistaX <= -10000) {
            fase = "final";
        }
    }

    if (fase === "final") {
        pistaX = -10000;
        pista.style.left = pistaX + "px";

        let fondoX = pistaX * 0.3;
        while (fondoX <= -4230) fondoX += 4230;
        while (fondoX > 0) fondoX -= 4230;
        fondo.style.left = fondoX + "px";

        if (!window.faseWaitStarted) {
            window.faseWaitStarted = true;
            caballo1.src = "5.png";
            caballo2.src = "5.png";
            
            setTimeout(() => {
                pistaX = 0;
                frameIndex1 = 0;
                frameIndex2 = 0;
                fase = "espera";
                window.faseWaitStarted = false;
                carreraTerminada = false;
                
                caballo1.src = "5.png";
                caballo2.src = "5.png";
                caballo1.style.left = "50px";
                caballo2.style.left = "50px";
                pista.style.left = "0px";
                fondo.style.left = "0px";
                
                document.getElementById("startBtn").disabled = false;
                document.getElementById("startBtn").textContent = "<?= t('start') ?>";
            }, 2000);
        }
    }

    if(fase === "corriendo" && tiempo - ultimoTiempo > intervaloFrame){
        frameIndex1 = (frameIndex1 + 1) % framesCorriendo.length;
        frameIndex2 = (frameIndex2 + 1) % framesCorriendo.length;
        caballo1.src = framesCorriendo[frameIndex1];
        caballo2.src = framesCorriendo[frameIndex2];
        ultimoTiempo = tiempo;
    }

    requestAnimationFrame(animar);
}

function iniciar(){
    if (fase === "corriendo") return;
    
    pistaX = 0;
    frameIndex1 = 0;
    frameIndex2 = 0;
    fase = "corriendo";
    carreraTerminada = false;

    let pista = document.getElementById("pista");
    let fondo = document.getElementById("fondo");
    let caballo1 = document.getElementById("caballo1");
    let caballo2 = document.getElementById("caballo2");

    pista.style.left = "0px";
    fondo.style.left = "0px";
    caballo1.style.left = "50px";
    caballo2.style.left = "50px";
    caballo1.src = framesCorriendo[0];
    caballo2.src = framesCorriendo[0];
    
    document.getElementById("startBtn").disabled = true;
    document.getElementById("startBtn").textContent = "🏇 Corriendo...";

    if (window.animacionId) cancelAnimationFrame(window.animacionId);
    window.animacionId = requestAnimationFrame(animar);
}

window.animacionId = requestAnimationFrame(animar);
</script>

</body>
</html>