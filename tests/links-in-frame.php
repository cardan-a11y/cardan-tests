<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Links met dezelfde naam in een frame met srcdoc</title>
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
        <h1>Links met dezelfde naam in een frame met srcdoc</h1>
        <div class="intro"><p>Deze pagina test de regel links met dezelfde naam naar verschillende adressen, in een iframe met srcdoc (zonder eigen leesbaar adres).</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>Frame met inhoud in srcdoc</h2>
        <p>Verwacht: cantTell op elke link in het frame.</p>
        <iframe title="Nieuwsoverzicht" srcdoc="<!DOCTYPE html><html lang='nl'><head><meta charset='utf-8'><title>Nieuws</title></head><body><h1>Nieuws</h1><p>Nieuwe lijsten beschikbaar. <a href='https://test.cardan.com/tests/list.php'>Lees meer</a></p><p>Nieuwe links beschikbaar. <a href='https://test.cardan.com/tests/links.php'>Lees meer</a></p></body></html>"></iframe>
    </section>

    </main>
</body>
</html>
