<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tekstblokken met regeleinden en een tussenblok</title>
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
        <h1>Tekstblokken met regeleinden en een tussenblok</h1>
        <div class="intro"><p>Deze pagina test de regel tekst lijkt een lijst maar is geen lijst.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>Eerste geval</h2>
        <p>Verwacht: cantTell.</p>
        <p>– Appels uit de boomgaard<br>
        – Peren van de markt<br>
        – Kersen uit de tuin</p>
    </section>

    <section class="testcase">
        <h2>Tweede geval</h2>
        <p>Verwacht: cantTell.</p>
        <p>— Appels uit de boomgaard<br>
        — Peren van de markt<br>
        — Kersen uit de tuin</p>
    </section>

    <section class="testcase">
        <h2>Derde geval</h2>
        <p>Verwacht: passed of geen resultaat, nooit failed.</p>
        <ul>
            <li>Appels uit de boomgaard</li>
            <li>Peren van de markt</li>
            <li><div>De laatste soort is alleen in de zomer te koop.</div></li>
            <li>Kersen uit de tuin</li>
        </ul>
    </section>

    </main>
</body>
</html>
