<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taal - Taalwissel herkend aan het schrift</title>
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
        <h1>Taal - Taalwissel herkend aan het schrift</h1>
        <div class="intro"><p>Deze pagina test de regel taalwissel herkend aan het schrift: tekst in een ander schrift dan de taal van de pagina heeft een eigen lang-attribuut nodig.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>

    <section class="testcase">
        <h2>Russische zin zonder lang-attribuut in een Nederlandse alinea. Verwacht: failed</h2>
        <p>Op het congres sprak een gast uit Moskou. Zij begon haar praatje zo: Сегодня мы обсуждаем, как сделать сайты доступными для всех людей без исключения. Daarna ging zij verder in het Nederlands.</p>
    </section>

    <section class="testcase">
        <h2>Dezelfde Russische zin in een span met lang ru. Verwacht: geen failed</h2>
        <p>Op het congres sprak een gast uit Moskou. Zij begon haar praatje zo: <span lang="ru">Сегодня мы обсуждаем, как сделать сайты доступными для всех людей без исключения.</span> Daarna ging zij verder in het Nederlands.</p>
    </section>

    <section class="testcase">
        <h2>Postadres in het Cyrillisch in een address-element. Verwacht: telt niet mee (geen failed)</h2>
        <address>
            ООО «Пример»<br>
            ул. Тверская, д. 7, кв. 12<br>
            125009 Москва<br>
            Россия
        </address>
    </section>

    </main>
</body>
</html>
