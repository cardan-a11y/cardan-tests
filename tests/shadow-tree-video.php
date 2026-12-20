<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video in een open shadow tree</title>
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
        <h1>Video in een open shadow tree</h1>
        <div class="intro"><p>Deze pagina test de regel ondertiteling bij video in een open shadow tree. De eerste video verwijst naar een bestand dat niet bestaat, de tweede naar een geldig WebVTT-bestand.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>
        <div>
            <template shadowrootmode="open">
                <video controls width="320" height="180">
                    <track kind="captions" src="/tests/files/bestaat-niet.vtt" srclang="nl" label="Nederlands">
                </video>
            </template>
        </div>
        <div>
            <template shadowrootmode="open">
                <video controls width="320" height="180">
                    <track kind="captions" src="/tests/files/captions-ok.vtt" srclang="nl" label="Nederlands">
                </video>
            </template>
        </div>
    </main>
</body>
</html>
