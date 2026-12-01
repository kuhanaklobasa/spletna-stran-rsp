<?php
require_once "db_ponudba.php";

$products = $pdo->query(
    "SELECT ID_produkta, Naziv, Cena, Kalorije, Sestavine
     FROM Produkt
     ORDER BY ID_produkta DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pekarna Malort - Ponudba</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style-ponudba.css">
</head>
<body>
    <header class="container-fluid py-4 border-bottom border-warning-subtle">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="naslov m-0">Pekarna Malort</h1>
            <div class="text-end">
                <a href="index.html">
                    <img src="kruhek.png" alt="Domov" class="img-fluid rounded">
                </a>
                <small class="d-block mt-1 fw-bold">Klikni za domov &#x21B0;</small>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <section class="mb-5" aria-labelledby="dodaj-izdelek">
            <h2 id="dodaj-izdelek" class="h3 fw-bold mb-3">Dodaj izdelek</h2>

            <?php if (isset($_GET["added"])): ?>
                <p class="alert alert-success">Izdelek je bil dodan v ponudbo.</p>
            <?php elseif (isset($_GET["error"])): ?>
                <p class="alert alert-danger">Izdelka ni bilo mogoče dodati. Preveri vnesene podatke in povezavo z bazo.</p>
            <?php endif; ?>

            <form action="add_product.php" method="post" class="row g-3">
                <div class="col-12 col-md-4">
                    <label for="naziv" class="form-label">Naziv</label>
                    <input type="text" class="form-control" id="naziv" name="naziv" maxlength="100" required>
                </div>
                <div class="col-6 col-md-2">
                    <label for="cena" class="form-label">Cena (€)</label>
                    <input type="number" class="form-control" id="cena" name="cena" min="0" step="0.01" required>
                </div>
                <div class="col-6 col-md-2">
                    <label for="kalorije" class="form-label">Kalorije</label>
                    <input type="number" class="form-control" id="kalorije" name="kalorije" min="0" step="1">
                </div>
                <div class="col-12 col-md-4">
                    <label for="sestavine" class="form-label">Sestavine</label>
                    <textarea class="form-control" id="sestavine" name="sestavine" rows="1"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-warning">Dodaj izdelek</button>
                </div>
            </form>
        </section>

        <section aria-labelledby="ponudba">
            <h2 id="ponudba" class="h3 fw-bold mb-4">Naša ponudba</h2>
            <?php if (!$products): ?>
                <p>Trenutno še ni izdelkov v ponudbi.</p>
            <?php else: ?>
                <div class="row g-4 justify-content-center">
                    <?php foreach ($products as $product): ?>
                        <div class="col-12 col-md-4">
                            <article class="card border-0 rounded-4 p-2 h-100">
                                <img src="https://placehold.co/400x250/5C3210/FFF?text=<?= rawurlencode($product['Naziv']) ?>" class="card-img-top rounded-4" alt="<?= htmlspecialchars($product['Naziv']) ?>">
                                <div class="card-body px-1">
                                    <h3 class="card-title fw-bold"><?= htmlspecialchars($product['Naziv']) ?></h3>
                                    <p class="card-text fs-4 mb-1"><?= htmlspecialchars($product['Cena']) ?> €</p>
                                    <?php if ($product["Kalorije"] !== null): ?>
                                        <p class="card-text small mb-1"><?= htmlspecialchars($product['Kalorije']) ?> kcal</p>
                                    <?php endif; ?>
                                    <?php if ($product["Sestavine"] !== null && $product["Sestavine"] !== ""): ?>
                                        <p class="card-text opacity-75 small"><?= nl2br(htmlspecialchars($product['Sestavine'])) ?></p>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>