<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taal - Schrift past bij de taal</title>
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
        <h1>Taal - Schrift past bij de taal</h1>
        <div class="intro"><p>Deze pagina test de regel schrift past bij de taal: de tekst moet in het schrift van de opgegeven taal staan. De regel geeft pas failed vanaf vijf woorden of tien tekens.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>lang ru met alleen een productnaam in Latijns schrift. Verwacht: cantTell</h2>
        <p lang="ru">Samsung Galaxy S24 Ultra</p>
    </section>

    <section class="testcase">
        <h2>lang ru met precies vijf Engelse woorden in Latijns schrift. Verwacht: failed</h2>
        <p lang="ru">This is plain English text</p>
    </section>

    <section class="testcase">
        <h2>lang ru met vier Engelse woorden in Latijns schrift. Verwacht: cantTell</h2>
        <p lang="ru">This is English text</p>
    </section>

    <section class="testcase">
        <h2>lang ru met een gewone Russische zin in het Cyrillisch. Verwacht: passed</h2>
        <p lang="ru">Это обычное предложение на русском языке.</p>
    </section>

    <section class="testcase">
        <h2>lang en met precies tien Chinese tekens achter elkaar. Verwacht: failed</h2>
        <p lang="en">我们今天学习中文汉字</p>
    </section>

    <section class="testcase">
        <h2>lang en met precies negen Chinese tekens achter elkaar. Verwacht: cantTell</h2>
        <p lang="en">我们今天学习中文了</p>
    </section>

    </main>
</body>
</html>
