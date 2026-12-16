<!DOCTYPE html>
<html lang="nl">
<head>
    <script>Element.prototype.checkVisibility = function () { return true; };</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zichtbaar en verborgen iframe, checkVisibility overschreven</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #eee;
            color: #333;
        }
        header {
            background: oklch(46% .06 315);
            color: #fff;
            padding: 1rem 2rem;
            text-align: center;
        }
        header a {color:#fff;}
        header a:hover,header a:focus {color:#eee;}
        main {
            max-width: 800px;
            margin: 2rem auto;
            padding: 1rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <header>
        <h1>Zichtbaar en verborgen iframe</h1>
        <div class="intro"><p>Zelfde inhoud als de test Zichtbaar en verborgen iframe, maar een script in de head overschrijft Element.prototype.checkVisibility zodat alles zichtbaar lijkt. Zo misleidt de pagina de crawler. Verwacht: hetzelfde resultaat, alleen een bevinding (knop zonder naam) uit het zichtbare frame; het verborgen frame wordt niet gelezen.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>
        <iframe src="/tests/frame-content-button.php" title="Zichtbaar frame"></iframe>
        <iframe src="/tests/frame-content-button.php" title="Frame met visibility hidden" style="visibility:hidden"></iframe>
    </main>
</body>
</html>
