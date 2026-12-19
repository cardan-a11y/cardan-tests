<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open shadow tree</title>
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
        <h1>Open shadow tree</h1>
        <div class="intro"><p>Deze pagina test of de crawler in een open shadow tree kijkt en per element een uitkomst geeft.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>
        <section>
            <h2>Goed voorbeeld</h2>
            <div>
                <template shadowrootmode="open">
                    <h3>Kop op het juiste niveau</h3>
                    <p>Deze alinea is gewone tekst.</p>
                </template>
            </div>
        </section>
        <section>
            <h2>Fout voorbeeld</h2>
            <div>
                <template shadowrootmode="open">
                    <h4>Kop die een niveau overslaat</h4>
                    <p style="text-transform: uppercase">Deze alinea staat helemaal in hoofdletters.</p>
                    <p>- Thee</p>
                    <p>- Koffie</p>
                </template>
            </div>
        </section>
    </main>
</body>
</html>
