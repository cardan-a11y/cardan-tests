<!DOCTYPE html>
<html lang="nl-NL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taal - Taalcode volledig geldig</title>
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
        <h1>Taal - Taalcode volledig geldig</h1>
        <div class="intro"><p>Deze pagina test de regels taalcode van de pagina volledig geldig en taalcode van een deel volledig geldig.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>De pagina zelf heeft lang nl-NL. Verwacht: geen failed voor de pagina</h2>
        <p>Deze pagina heeft een geldige taalcode op het html-element.</p>
    </section>

    <section class="testcase">
        <h2>Deel met lang en-, een streepje zonder subtag. Verwacht: failed</h2>
        <p lang="en-">This sentence is written in English.</p>
    </section>

    <section class="testcase">
        <h2>Deel met lang xx-YY-1, een onbekende taal. Verwacht: failed</h2>
        <p lang="xx-YY-1">Deze zin heeft een taalcode die niet bestaat.</p>
    </section>

    <section class="testcase">
        <h2>Deel met lang alleen een streepje. Verwacht: failed</h2>
        <p lang="-">Deze zin heeft alleen een streepje als taalcode.</p>
    </section>

    <section class="testcase">
        <h2>Deel met lang en-GB. Verwacht: passed</h2>
        <p lang="en-GB">This sentence is written in British English.</p>
    </section>

    </main>
</body>
</html>
