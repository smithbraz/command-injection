<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Network Verify</title>
    <style>
        body {
            background-color: #0d0d0d;
            color: #00ff00;
            font-family: "Courier New", monospace;
            margin: 20px;
        }
        h1 {
            color: #ff0000;
            text-shadow: 0 0 10px #ff0000;
        }
        .panel {
            border: 1px solid #00ff00;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #1a1a1a;
            box-shadow: 0 0 15px #00ff00;
        }
        h2 {
            color: #00ffff;
            text-shadow: 0 0 5px #00ffff;
        }
        input, button {
            background-color: #000;
            color: #00ff00;
            border: 1px solid #00ff00;
            padding: 5px 10px;
            font-family: "Courier New", monospace;
        }
        input::placeholder {
            color: #008000;
        }
        button:hover {
            background-color: #00ff00;
            color: #000;
            cursor: pointer;
        }
        pre {
            background: #000;
            color: #00ff00;
            padding: 10px;
            border: 1px solid #00ff00;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>[===###=== Network Verify Console ===###===]</h1>

    <!-- Ping of Death -->
    <div class="panel">
        <h2>[ ===###=== Ping of Death ===###=== ]</h2>
        <form method="post">
            <input type="text" name="ping_ip" placeholder="Digite o IP (ex: 8.8.8.8)">
            <button type="submit">Executar Ping</button>
        </form>
        <pre>
<?php
if (!empty($_POST['ping_ip'])) {
    // Vulnerável: concatena diretamente o input
    $ip = $_POST['ping_ip'];
    echo shell_exec("ping -c 2 " . $ip);
}
?>
        </pre>
    </div>

    <!-- Trace Death Route -->
    <div class="panel">
        <h2>[ ===###=== Trace Death Route ===###=== ]</h2>
        <form method="post">
            <input type="text" name="traceroute_host" placeholder="Digite o host (ex: google.com)">
            <button type="submit">Executar Traceroute</button>
        </form>
        <pre>
<?php
if (!empty($_POST['traceroute_host'])) {
    // Tentativa de proteção: permite apenas letras, números, pontos, espaço, pipe e hífen
    $host = $_POST['traceroute_host'];
    if (preg_match('/^[a-zA-Z0-9\.\-\|\ =]+$/', $host)) {
        echo shell_exec("traceroute " . $host);
    } else {
        echo "Entrada inválida!";
    }
}
?>
        </pre>
    </div>

    <!-- DOOM -->
    <div class="panel">
        <h2>[ ===###=== DOOM ===###=== ]</h2>
        <form method="post">
            <button type="submit" name="netstat" value="1">Executar Netstat</button>
        </form>
        <pre>
<?php
if (!empty($_POST['netstat'])) {
    // Seguro: comando fixo, sem entrada do usuário
    echo shell_exec("netstat -nlt");
}
?>
        </pre>
    </div>

</body>
</html>
