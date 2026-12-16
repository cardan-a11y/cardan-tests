<!DOCTYPE html>
<html lang="xx-YY-1">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taal - Taalcode van de pagina ongeldig</title>
    <style>
        body {
            counter-reset: h2;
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

        .testcase {margin-bottom: 2em;}
        .testcase h2 {
        counter-increment: h2;
        }

        .testcase h2::before { content: counter(h2) '. '; }

        video {max-width: 100%;}
    </style>
</head>
<body>
    <header>
        <h1>Taal - Taalcode van de pagina ongeldig</h1>
        <div class="intro"><p>Deze pagina test de regel taalcode van de pagina volledig geldig: het html-element heeft lang xx-YY-1.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>De pagina heeft lang xx-YY-1. Verwacht: failed voor de pagina</h2>
        <p>Dit is een korte Nederlandse tekst op een pagina met een ongeldige taalcode.</p>
    </section>

    </main>
</body>
</html>
