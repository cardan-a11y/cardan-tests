<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video - bijzondere track-bronnen</title>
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
        <h1>Video - bijzondere track-bronnen</h1>
        <div class="intro"><p>Deze pagina test de regel voor de track met kind descriptions bij video: een bron die geen WebVTT is, een pad dat robots.txt afsluit en een video zonder track.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>Track met een data-URL</h2>
        <p>Verwacht: failed.</p>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="descriptions" src="data:text/plain,dit is geen webvtt" srclang="nl" label="Spoor">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>Track naar een afgesloten pad</h2>
        <p>Verwacht: cantTell, en er gaat geen verzoek naar het bestand van de track.</p>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="descriptions" src="/crawler-test/closed/descriptions.vtt" srclang="nl" label="Spoor">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>Video zonder track, met een alinea eronder</h2>
        <p>Verwacht: cantTell; de link en de zin direct onder de video horen in het bewijs.</p>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            Je browser ondersteunt het video-element niet.
        </video>
        <p><a href="/tests/no-video.php">Versie met audiodescriptie</a></p>
        <p>Lees het transcript van deze video.</p>
    </section>

    </main>
</body>
</html>
