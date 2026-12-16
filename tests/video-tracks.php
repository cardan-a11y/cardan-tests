<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video - Ondertiteling en audiodescriptie via track</title>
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
        <h1>Video - Ondertiteling en audiodescriptie via track</h1>
        <div class="intro"><p>Deze pagina test de regels ondertiteling en audiodescriptie bij video: het track-element en het WebVTT-bestand waar het naar verwijst.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>captions-track naar een geldig WebVTT-bestand. Verwacht ondertiteling: cantTell</h2>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="captions" src="/tests/files/captions-ok.vtt" srclang="nl" label="Nederlands">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>captions-track naar een bestand dat niet bestaat. Verwacht ondertiteling: failed of cantTell, nooit passed</h2>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="captions" src="/tests/files/bestaat-niet.vtt" srclang="nl" label="Nederlands">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>captions-track naar een pad dat robots.txt afsluit. Verwacht: cantTell</h2>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="captions" src="/crawler-test/closed/captions.vtt" srclang="nl" label="Nederlands">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>21 subtitles-tracks naar hetzelfde geldige bestand. Verwacht: cantTell</h2>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="nl">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="en">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="de">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="fr">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="es">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="it">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="pt">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="pl">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="sv">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="da">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="fi">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="no">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="cs">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="hu">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="ro">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="el">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="tr">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="ru">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="uk">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="ja">
            <track kind="subtitles" src="/tests/files/captions-ok.vtt" srclang="zh">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>descriptions-track naar een geldig WebVTT-bestand. Verwacht audiodescriptie: cantTell, nooit passed</h2>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="descriptions" src="/tests/files/descriptions-ok.vtt" srclang="nl" label="Audiodescriptie">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>descriptions-track naar een WebVTT-bestand zonder cues. Verwacht audiodescriptie: failed</h2>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="descriptions" src="/tests/files/descriptions-leeg.vtt" srclang="nl" label="Audiodescriptie">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    <section class="testcase">
        <h2>descriptions-track naar een bestand dat niet bestaat. Verwacht: cantTell</h2>
        <video controls title="Video: Big Buck Bunny">
            <source src="https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_640x360.m4v" type="video/mp4">
            <track kind="descriptions" src="/tests/files/bestaat-niet.vtt" srclang="nl" label="Audiodescriptie">
            Je browser ondersteunt het video-element niet.
        </video>
    </section>

    </main>
</body>
</html>
