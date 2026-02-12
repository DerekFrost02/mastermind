<?php
session_start();

// Inizializzazione gioco
if (!isset($_SESSION['codice']) || isset($_POST['reset'])) {
    $_SESSION['codice'] = [rand(1, 6), rand(1, 6), rand(1, 6), rand(1, 6)];
    $_SESSION['tentativi'] = [];
    $_SESSION['vinto'] = false;
}

$messaggio = "";
$max_tentativi = 10;

// Gestione tentativo
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['t1']) && !$_SESSION['vinto']) {
    $tentativo = [
        (int)$_POST['t1'],
        (int)$_POST['t2'],
        (int)$_POST['t3'],
        (int)$_POST['t4']
    ];

    $rossi = 0;
    $bianchi = 0;
    $codice_temp = $_SESSION['codice'];
    $tentativo_temp = $tentativo;

    // Calcolo pirolini rossi
    for ($i = 0; $i < 4; $i++) {
        if ($tentativo_temp[$i] == $codice_temp[$i]) {
            $rossi++;
            $codice_temp[$i] = null;
            $tentativo_temp[$i] = null;
        }
    }

    // Calcolo pirolini bianchi
    for ($i = 0; $i < 4; $i++) {
        if ($tentativo_temp[$i] === null) continue;
        for ($j = 0; $j < 4; $j++) {
            if ($tentativo_temp[$i] == $codice_temp[$j]) {
                $bianchi++;
                $codice_temp[$j] = null;
                break;
            }
        }
    }

    // Salvataggio tentativo
    $_SESSION['tentativi'][] = [
        'codice' => $tentativo,
        'rossi' => $rossi,
        'bianchi' => $bianchi
    ];

    if ($rossi == 4) {
        $_SESSION['vinto'] = true;
        $messaggio = "Hai vinto! 🎉";
    } elseif (count($_SESSION['tentativi']) >= $max_tentativi) {
        $messaggio = "Hai perso! Il codice era: " . implode('', $_SESSION['codice']);
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Mastermind PHP</title>
    <style>
        .tentativo { margin: 5px; padding: 5px; border-bottom: 1px solid #ccc; }
        .pirolino { display: inline-block; width: 15px; height: 15px; border-radius: 50%; margin-right: 5px; }
        .rosso { background-color: red; }
        .bianco { background-color: white; border: 1px solid black; }
    </style>
</head>
<body>
    <h1>Mastermind</h1>
    <p><?php echo $messaggio; ?></p>

    <form method="post">
        <?php for ($i = 1; $i <= 4; $i++): ?>
            <select name="t<?php echo $i; ?>" required>
                <?php for ($c = 1; $c <= 6; $c++): ?>
                    <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                <?php endfor; ?>
            </select>
        <?php endfor; ?>
        <input type="submit" value="Invia">
    </form>
    
    <form method="post">
        <input type="submit" name="reset" value="Nuova Partita">
    </form>

    <h2>Tentativi:</h2>
    <?php foreach (array_reverse($_SESSION['tentativi']) as $t): ?>
        <div class="tentativo">
            [<?php echo implode(', ', $t['codice']); ?>] -
            <?php echo $t['rossi']; ?> <span class="pirolino rosso"></span>
            <?php echo $t['bianchi']; ?> <span class="pirolino bianco"></span>
        </div>
    <?php endforeach; ?>
</body>
</html>
