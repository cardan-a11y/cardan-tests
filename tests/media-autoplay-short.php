<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audio - Kort geluid dat vanzelf afspeelt</title>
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
        <h1>Audio - Kort geluid dat vanzelf afspeelt</h1>
        <div class="intro"><p>Deze pagina test de regel audio die vanzelf afspeelt: audio van hoogstens 3 seconden mag vanzelf starten.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>audio met autoplay, zonder controls en zonder loop, met een geluid van hoogstens 2 seconden. Verwacht: passed</h2>
        <audio autoplay src="/tests/files/kort-geluid.mp3"></audio>
    </section>

    <section class="testcase">
        <h2>Hetzelfde korte geluid met autoplay, maar een script zet playbackRate op 0.5. Verwacht: cantTell</h2>
        <audio id="traag" autoplay src="/tests/files/kort-geluid.mp3"></audio>
    </section>

    </main>
    <script>
        window.addEventListener('load', function () {
            document.getElementById('traag').playbackRate = 0.5;
        });
    </script>
</body>
</html>
