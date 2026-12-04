<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC-22: ingevulde waarden in een srcdoc</title>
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
        iframe {width: 100%; height: 20rem;}
    </style>
</head>
<body>
    <header>
        <h1>PC-22: ingevulde waarden in een srcdoc</h1>
        <div class="intro"><p>Synthetische testpagina voor staging. Elke naam, elk adres en elk nummer is verzonnen.</p></div>
        <p><a href="/index.php">Terug naar overzicht</a></p>
    </header>
    <main>
<!-- De p direct in de ul is opzettelijk: cardan-list-only-list-items moet falen. Niet corrigeren. -->
<ul>
  <li>
    <iframe title="Voorbeeld van een bestelling" srcdoc="<p>Bestelling van Jan de Vries, Dorpsstraat 1, 06-12345678</p><input name=&quot;naam&quot; value=&quot;Jan de Vries&quot;><textarea>Bel me na vijf uur</textarea><div contenteditable>Getypte notitie</div><p>Mail jan@voorbeeld.test </p>"></iframe>
  </li>
  <p>Deze alinea staat in de lijst, zodat cardan-list-only-list-items op de lijst faalt en het paneel de HTML van de lijst toont.</p>
</ul>
    </main>
</body>
</html>
