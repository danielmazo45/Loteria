<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Boogaloo&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
    <title>🎰 Lotería - DevSoft II</title>
</head>
<body>
    <?php
    $puntaje   = isset($_SESSION['puntaje'])  ? $_SESSION['puntaje']  : 2000;
    $resultado = $_SESSION['resultado'] ?? '';
    $numeros   = $_SESSION['numeros']   ?? [1, 1, 1];
    $clase_resultado = '';
    if ($resultado === 'Ganaste')   $clase_resultado = 'gano';
    if ($resultado === 'Perdiste')  $clase_resultado = 'perdio';
    if ($resultado === 'Game Over') $clase_resultado = 'gameover';
    ?>

    <!-- Partículas de fondo -->
    <div class="particles" id="particles"></div>

    <div class="contenedor">

        <!-- HEADER -->
        <header class="header">
            <div class="logo">🎰</div>
            <h1 class="titulo">LOTERÍA</h1>
            <p class="subtitulo">¡Prueba tu suerte!</p>
        </header>

        <!-- PUNTAJE -->
        <div class="puntaje-panel">
            <span class="puntaje-label">PUNTAJE</span>
            <span class="puntaje-valor" id="puntaje"><?php echo $puntaje; ?></span>
            <div class="barra-progreso">
                <div class="barra-fill" style="width: <?php echo min(100, ($puntaje / 2000) * 100); ?>%"></div>
            </div>
        </div>

        <!-- MÁQUINA TRAGAMONEDAS -->
        <div class="maquina <?php echo $clase_resultado; ?>">
            <div class="maquina-techo">
                <span>★ SUPER LOTERÍA ★</span>
            </div>
            <div class="ruletas">
                <div class="ruleta" id="r1">
                    <img src="imagenes/<?php echo $numeros[0]; ?>.jpg" alt="Imagen <?php echo $numeros[0]; ?>" />
                </div>
                <div class="separador">|</div>
                <div class="ruleta" id="r2">
                    <img src="imagenes/<?php echo $numeros[1]; ?>.jpg" alt="Imagen <?php echo $numeros[1]; ?>" />
                </div>
                <div class="separador">|</div>
                <div class="ruleta" id="r3">
                    <img src="imagenes/<?php echo $numeros[2]; ?>.jpg" alt="Imagen <?php echo $numeros[2]; ?>" />
                </div>
            </div>
        </div>

        <!-- RESULTADO -->
        <?php if ($resultado): ?>
        <div class="resultado-banner <?php echo $clase_resultado; ?>">
            <?php if ($resultado === 'Ganaste'): ?>
                🎉 ¡GANASTE! +200 puntos
            <?php elseif ($resultado === 'Perdiste'): ?>
                😢 Perdiste... -10 puntos
            <?php else: ?>
                💀 GAME OVER
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- BOTONES -->
        <div class="botones">
            <?php if ($resultado === 'Game Over'): ?>
                <a href="index.php" class="btn btn-reiniciar">🔄 Volver a jugar</a>
            <?php else: ?>
                <a href="index.php?action=jugar" class="btn btn-jugar">🎲 ¡JUGAR!</a>
                <a href="index.php?action=guardar" class="btn btn-guardar">💾 Guardar</a>
            <?php endif; ?>
        </div>

        <!-- FOOTER -->
        <footer class="footer">
            <p>Desarrollo de Software II · 750009C · Universidad del Valle</p>
            <p class="version">v1.1</p>
        </footer>

    </div>

    <script>
        // Generar partículas de fondo
        const container = document.getElementById('particles');
        for (let i = 0; i < 30; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.left   = Math.random() * 100 + 'vw';
            p.style.top    = Math.random() * 100 + 'vh';
            p.style.animationDelay    = Math.random() * 5 + 's';
            p.style.animationDuration = (4 + Math.random() * 6) + 's';
            p.innerText = ['🎰','⭐','🎲','💫','🌟'][Math.floor(Math.random()*5)];
            container.appendChild(p);
        }

        // Animación de spin en las ruletas al cargar si hubo jugada
        <?php if ($resultado): ?>
        document.querySelectorAll('.ruleta').forEach((r, i) => {
            r.style.animationDelay = (i * 0.15) + 's';
            r.classList.add('spin');
        });
        <?php endif; ?>

        <?php if ($resultado === 'Ganaste'): ?>
        // Confetti simple si ganó
        for (let i = 0; i < 60; i++) {
            const c = document.createElement('div');
            c.className = 'confetti';
            c.style.left              = Math.random() * 100 + 'vw';
            c.style.background        = `hsl(${Math.random()*360},90%,60%)`;
            c.style.animationDuration = (1.5 + Math.random() * 2) + 's';
            c.style.animationDelay    = Math.random() * 0.5 + 's';
            c.style.width = c.style.height = (6 + Math.random() * 8) + 'px';
            document.body.appendChild(c);
            setTimeout(() => c.remove(), 3000);
        }
        <?php endif; ?>
    </script>
</body>
</html>
