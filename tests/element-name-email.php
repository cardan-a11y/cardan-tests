<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elementnaam met een e-mailadres</title>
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
        <h1>Elementnaam met een e-mailadres</h1>
        <div class="intro"><p>Test of de crawler geen pad geeft als de naam van een element een e-mailadres bevat. Verwacht: "kan niet bepalen" zonder pad voor het eerste element, en een bevinding met pad voor de gewone knop.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>
        <jan@voorbeeld.nl role="button" tabindex="0" style="display:inline-block;width:48px;height:48px;background:#ccc"></jan@voorbeeld.nl>
        <button type="button" style="width:48px;height:48px"></button>
    </main>
</body>
</html>
