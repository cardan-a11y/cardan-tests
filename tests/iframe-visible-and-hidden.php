<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zichtbaar en verborgen iframe</title>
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
        <div class="intro"><p>Test of de crawler alleen zichtbare frames leest. Beide frames bevatten een knop zonder toegankelijke naam; het tweede frame heeft visibility:hidden. Verwacht: één bevinding (knop zonder naam) uit het zichtbare frame, niets uit het verborgen frame.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>
        <iframe src="/tests/frame-content-button.php" title="Zichtbaar frame"></iframe>
        <iframe src="/tests/frame-content-button.php" title="Frame met visibility hidden" style="visibility:hidden"></iframe>
    </main>
</body>
</html>
