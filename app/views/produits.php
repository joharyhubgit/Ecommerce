<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/font-awesome.css">
    <link rel="stylesheet" href="/assets/css/templatemo-hexashop.css">
    <link rel="stylesheet" href="/assets/css/owl-carousel.css">
    <link rel="stylesheet" href="/assets/css/lightbox.css">
</head>

<body>
    <h2><?= htmlspecialchars($categorie['nom'] ?? 'Produits') ?></h2>

    <?php if (!empty($produits)) { ?>
        <?php foreach ($produits as $p) { ?>
            <div class="item">
                <img src="/assets/images/<?= htmlspecialchars($p['photo']) ?>" width="150">
                <h3><?= htmlspecialchars($p['nom']) ?></h3>
                <p>
                    <?php for ($i = 1; $i <= 5; $i++) { ?>
                        <?= $i <= $p['note'] ? '★' : '☆' ?>
                    <?php } ?>
                </p>
                <p><?= htmlspecialchars($p['prix']) ?> €</p>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>Aucun produit trouvé.</p>
    <?php } ?>

    <script src="/assets/js/jquery-2.1.0.min.js"></script>
    <script src="/assets/js/popper.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/owl-carousel.js"></script>
    <script src="/assets/js/accordions.js"></script>
    <script src="/assets/js/datepicker.js"></script>
    <script src="/assets/js/scrollreveal.min.js"></script>
    <script src="/assets/js/waypoints.min.js"></script>
    <script src="/assets/js/jquery.counterup.min.js"></script>
    <script src="/assets/js/imgfix.min.js"></script>
    <script src="/assets/js/slick.js"></script>
    <script src="/assets/js/lightbox.js"></script>
    <script src="/assets/js/isotope.js"></script>
    <script src="/assets/js/quantity.js"></script>
    <script src="/assets/js/custom.js"></script>
</body>

</html>