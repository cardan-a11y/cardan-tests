<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iframe zonder naam: tabindex en role (W3C cae760)</title>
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
        <h1>iframe zonder naam: tabindex en role (W3C cae760)</h1>
        <div class="intro"><p>Deze pagina test W3C-regel cae760: een iframe heeft een toegankelijke naam. Een iframe die niet in de tabvolgorde staat, valt buiten de regel.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>Geval met tabindex -1</h2>
        <p>Verwacht: geen resultaat (niet van toepassing).</p>
        <iframe src="/tests/frame-content-button.php" tabindex="-1"></iframe>
    </section>

    <section class="testcase">
        <h2>Geval met role presentation</h2>
        <p>Verwacht: geen failed.</p>
        <iframe src="/tests/frame-content-button.php" role="presentation"></iframe>
    </section>

    <section class="testcase">
        <h2>Controlegeval</h2>
        <p>Verwacht: failed.</p>
        <iframe src="/tests/frame-content-button.php"></iframe>
    </section>

    </main>
</body>
</html>
