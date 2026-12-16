<!DOCTYPE html>
<html lang="nl_NL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zintuiglijke eigenschappen - ongeldige taalcode</title>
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
        <h1>Zintuiglijke eigenschappen - ongeldige taalcode</h1>
        <div class="intro"><p>Deze pagina test de regel zintuiglijke eigenschappen op een pagina met lang nl_NL (met underscore), een taalcode die de regel niet kan lezen.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>Instructie op een pagina met lang nl_NL. Verwacht: cantTell voor de pagina</h2>
        <p>Klik op de rode knop rechtsboven.</p>
        <p><button type="button" style="background:#c00;color:#fff;border:0;padding:.5em 1em;border-radius:4px;">Verder</button></p>
    </section>

    </main>
</body>
</html>
