<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zintuiglijke eigenschappen</title>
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
        <h1>Zintuiglijke eigenschappen</h1>
        <div class="intro"><p>Deze pagina test de regel zintuiglijke eigenschappen (WCAG 1.3.3).</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>Instructie in het Nederlands die naar een knop verwijst. Verwacht: cantTell</h2>
        <p>Klik op de rode knop rechtsboven.</p>
        <p><button type="button" style="background:#c00;color:#fff;border:0;padding:.5em 1em;border-radius:4px;">Verder</button></p>
    </section>

    <section class="testcase">
        <h2>Instructie in het Nederlands die naar een icoon verwijst. Verwacht: cantTell</h2>
        <p>Gebruik het ronde icoon links om verder te gaan.</p>
    </section>

    <section class="testcase">
        <h2>Instructie in het Duits met lang de. Verwacht: geen resultaat</h2>
        <p lang="de">Klicken Sie auf den roten Knopf oben rechts.</p>
    </section>

    <section class="testcase">
        <h2>Gewone zin zonder verwijzing naar een kenmerk. Verwacht: geen resultaat</h2>
        <p>Wij beantwoorden je vraag binnen twee werkdagen.</p>
    </section>

    </main>
</body>
</html>
