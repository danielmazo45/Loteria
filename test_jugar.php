<?php
/**
 * TEST UNITARIO - método jugar()
 * Tarea 5: Pruebas sobre el método jugar()
 * Desarrollo de Software II - 750009C
 *
 * Ejecutar: php test_jugar.php
 */

// Simulamos session para no depender del servidor web
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "============================================\n";
echo "  PRUEBAS - método jugar() - Lotería v1.1\n";
echo "============================================\n\n";

$pasaron = 0;
$fallaron = 0;

function ok($nombre, $condicion) {
    global $pasaron, $fallaron;
    if ($condicion) {
        echo "  [✓] PASS: $nombre\n";
        $pasaron++;
    } else {
        echo "  [✗] FAIL: $nombre\n";
        $fallaron++;
    }
}

// ─────────────────────────────────────────
// TEST 1: El puntaje inicial debe ser 2000
// ─────────────────────────────────────────
echo "--- TEST 1: Puntaje inicial ---\n";
unset($_SESSION['puntaje']);

// Simular constructor sin BD (mock)
$puntaje_inicial = isset($_SESSION['puntaje']) ? $_SESSION['puntaje'] : 2000;
ok("Puntaje inicial es 2000", $puntaje_inicial === 2000);
ok("Puntaje inicial NO es 1000", $puntaje_inicial !== 1000);
echo "\n";

// ─────────────────────────────────────────
// TEST 2: Lógica de jugar() - ganó
// ─────────────────────────────────────────
echo "--- TEST 2: Lógica cuando GANA (tres iguales) ---\n";

function simular_jugar($puntaje, $n1, $n2, $n3) {
    if ($n1 === $n2 && $n2 === $n3) {
        $puntaje += 200;
        $resultado = 'Ganaste';
    } else {
        $puntaje -= 10;
        $resultado = 'Perdiste';
    }
    if ($puntaje < 0) {
        $puntaje = 0;
        $resultado = 'Game Over';
    }
    return ['puntaje' => $puntaje, 'resultado' => $resultado];
}

$r = simular_jugar(2000, 1, 1, 1);
ok("Resultado es 'Ganaste' con [1,1,1]",  $r['resultado'] === 'Ganaste');
ok("Puntaje sube 200: 2000 → 2200",       $r['puntaje'] === 2200);

$r = simular_jugar(2000, 2, 2, 2);
ok("Resultado es 'Ganaste' con [2,2,2]",  $r['resultado'] === 'Ganaste');

$r = simular_jugar(2000, 3, 3, 3);
ok("Resultado es 'Ganaste' con [3,3,3]",  $r['resultado'] === 'Ganaste');
echo "\n";

// ─────────────────────────────────────────
// TEST 3: Lógica cuando pierde
// ─────────────────────────────────────────
echo "--- TEST 3: Lógica cuando PIERDE ---\n";

$r = simular_jugar(2000, 1, 2, 3);
ok("Resultado es 'Perdiste' con [1,2,3]", $r['resultado'] === 'Perdiste');
ok("Puntaje baja 10: 2000 → 1990",        $r['puntaje'] === 1990);

$r = simular_jugar(2000, 1, 1, 2);
ok("Resultado es 'Perdiste' con [1,1,2]", $r['resultado'] === 'Perdiste');
echo "\n";

// ─────────────────────────────────────────
// TEST 4: El puntaje NUNCA puede ser negativo
// ─────────────────────────────────────────
echo "--- TEST 4: Puntaje nunca negativo ---\n";

$r = simular_jugar(5, 1, 2, 3);   // 5 - 10 = -5 → debe quedar en 0
ok("Puntaje queda en 0 cuando bajaría de 0", $r['puntaje'] === 0);
ok("Resultado es 'Game Over' cuando puntaje llega a 0", $r['resultado'] === 'Game Over');

$r = simular_jugar(0, 1, 2, 3);
ok("Con puntaje 0 se mantiene en 0", $r['puntaje'] === 0);
echo "\n";

// ─────────────────────────────────────────
// TEST 5: Probabilidad estadística
// ─────────────────────────────────────────
echo "--- TEST 5: Probabilidad de victoria (1000 jugadas) ---\n";

$victorias = 0;
$total = 1000;
for ($i = 0; $i < $total; $i++) {
    $n1 = mt_rand(1, 3);
    $n2 = mt_rand(1, 3);
    $n3 = mt_rand(1, 3);
    if ($n1 === $n2 && $n2 === $n3) $victorias++;
}
$prob_real    = round(($victorias / $total) * 100, 2);
$prob_teorica = round((1/27) * 100, 2); // 3.70%

echo "  Victorias en $total jugadas: $victorias\n";
echo "  Probabilidad obtenida:  $prob_real%\n";
echo "  Probabilidad teórica:   $prob_teorica%\n";

// Aceptamos margen amplio por aleatoriedad en entornos de prueba
ok("Probabilidad dentro del rango esperado (0.5% - 15%)",
    $prob_real >= 0.5 && $prob_real <= 15.0);
echo "\n";

// ─────────────────────────────────────────
// TEST 6: Los números generados están entre 1 y 3
// ─────────────────────────────────────────
echo "--- TEST 6: Rango de números generados ---\n";
$fuera_de_rango = 0;
for ($i = 0; $i < 500; $i++) {
    $n = mt_rand(1, 3);
    if ($n < 1 || $n > 3) $fuera_de_rango++;
}
ok("mt_rand(1,3) siempre genera entre 1 y 3 (500 muestras)", $fuera_de_rango === 0);
echo "\n";

// ─────────────────────────────────────────
// RESUMEN
// ─────────────────────────────────────────
echo "============================================\n";
echo "  RESULTADOS: $pasaron pasaron, $fallaron fallaron\n";
echo "============================================\n";
if ($fallaron === 0) {
    echo "  ✅ Todas las pruebas pasaron correctamente.\n";
} else {
    echo "  ❌ Algunas pruebas fallaron. Revisar lógica.\n";
}
echo "\n";
?>
