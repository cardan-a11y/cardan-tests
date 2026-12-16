<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID-verwijzing bestaat (cardan-id-reference-exists)</title>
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
        <h1>ID-verwijzing bestaat (cardan-id-reference-exists)</h1>
        <div class="intro"><p>Deze pagina test de regel cardan-id-reference-exists: een id waar aria-labelledby, aria-describedby of label for naar verwijst, moet op de pagina bestaan.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>aria-labelledby naar een bestaand id. Verwacht: passed</h2>
        <span id="titel">Over ons</span>
        <nav aria-labelledby="titel">
            <a href="/index.php">Home</a>
            <a href="/tests/list.php">Lijsten</a>
            <a href="/tests/links.php">Links</a>
        </nav>
    </section>

    <section class="testcase">
        <h2>aria-describedby naar een bestaand id. Verwacht: passed</h2>
        <label for="postcode-1">Postcode</label>
        <input type="text" id="postcode-1" aria-describedby="hulp">
        <span id="hulp">Vul je postcode in</span>
    </section>

    <section class="testcase">
        <h2>nav met aria-labelledby naar een id dat niet bestaat, zonder andere naam. Verwacht: failed</h2>
        <nav aria-labelledby="bestaat-niet">
            <a href="/index.php">Home</a>
            <a href="/tests/list.php">Lijsten</a>
        </nav>
    </section>

    <section class="testcase">
        <h2>Invoerveld met aria-describedby naar een id dat niet bestaat, zonder andere beschrijving. Verwacht: failed</h2>
        <label for="postcode-2">Postcode</label>
        <input type="text" id="postcode-2" aria-describedby="bestaat-niet">
    </section>

    <section class="testcase">
        <h2>video met aria-labelledby naar een id dat niet bestaat, maar met een title. Verwacht: passed</h2>
        <video controls title="Video: digitale toegankelijkheid" aria-labelledby="bestaat-niet">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>button met aria-controls naar een id dat niet bestaat. Verwacht: geen resultaat</h2>
        <button type="button" aria-controls="bestaat-niet">Menu</button>
    </section>

    <section class="testcase">
        <h2>section zonder role met aria-labelledby naar een id dat niet bestaat. Verwacht: failed</h2>
        <section aria-labelledby="bestaat-niet"><p>Inhoud van de sectie.</p></section>
    </section>

    <section class="testcase">
        <h2>section met een lege role en aria-labelledby naar een id dat niet bestaat. Verwacht: failed</h2>
        <section role="" aria-labelledby="bestaat-niet"><p>Inhoud van de sectie.</p></section>
    </section>

    <section class="testcase">
        <h2>section met role region en aria-labelledby naar een id dat niet bestaat. Verwacht: failed</h2>
        <section role="region" aria-labelledby="bestaat-niet"><p>Inhoud van de sectie.</p></section>
    </section>

    <section class="testcase">
        <h2>div met role region en aria-labelledby naar een id dat niet bestaat. Verwacht: failed</h2>
        <div role="region" aria-labelledby="bestaat-niet"><p>Inhoud van de regio.</p></div>
    </section>

    <section class="testcase">
        <h2>span met role region en aria-labelledby naar een id dat niet bestaat. Verwacht: failed</h2>
        <span role="region" aria-labelledby="bestaat-niet">Inhoud van de regio.</span>
    </section>

    <section class="testcase">
        <h2>Gewone div zonder role met aria-labelledby naar een id dat niet bestaat. Verwacht: geen resultaat</h2>
        <div aria-labelledby="bestaat-niet"><p>Inhoud van de div.</p></div>
    </section>

    <section class="testcase">
        <h2>section zonder aria-labelledby. Verwacht: geen resultaat</h2>
        <section><p>Inhoud van de sectie.</p></section>
    </section>

    <section class="testcase">
        <h2>section met role region en aria-labelledby naar een bestaand en een ontbrekend id. Verwacht: passed</h2>
        <section role="region" aria-labelledby="titel bestaat-niet"><p>Inhoud van de sectie.</p></section>
    </section>

    <section class="testcase">
        <h2>label met for naar een id dat niet bestaat, naast een invoerveld zonder id. Verwacht: cantTell</h2>
        <label for="bestaat-niet">Naam</label>
        <input type="text">
    </section>

    </main>
</body>
</html>
