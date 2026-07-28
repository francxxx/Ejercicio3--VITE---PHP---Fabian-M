<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'eu')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('favicon.svg') ?>">
    <link rel="canonical" href="<?= url('/nire-zerbitzuak') ?>">
    <title>Nire zerbitzuak | Fabian C. Mongrut</title>
    <meta name="description" content="Ezagutu Fabian C. Mongruten diseinu grafiko, ehungintza diseinu eta web diseinu zerbitzuak.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/eu/nav.php'); ?>
    <main>
      <header class="header02">
        <h1>Nire zerbitzuak</h1>
        <p>Diseinu grafikoa, ehungintza diseinua eta web diseinua proiektu bakoitzaren beharretara egokitutako ikuspegi sortzaile eta funtzionalarekin lantzen ditut.</p>
      </header>
    </main>
    <?php require app_path('includes/eu/footer.php'); ?>
</body>
</html>
