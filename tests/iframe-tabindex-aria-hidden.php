<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iframe met tabindex -1, zichtbaar en aria-hidden</title>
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
        <h1>Iframe met tabindex -1, zichtbaar en aria-hidden</h1>
        <div class="intro"><p>Deze pagina test ACT-regel akn7bn. Beide iframes hebben tabindex -1 en bevatten een knop. Het tweede iframe is verborgen met aria-hidden.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>
        <iframe title="Zichtbaar frame" tabindex="-1" srcdoc="&lt;button&gt;Knop&lt;/button&gt;"></iframe>
        <iframe title="Frame met aria-hidden" tabindex="-1" aria-hidden="true" srcdoc="&lt;button&gt;Knop&lt;/button&gt;"></iframe>
    </main>
</body>
</html>
