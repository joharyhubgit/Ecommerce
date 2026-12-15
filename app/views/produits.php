<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($categorie['nom'] ?? 'Produits') ?></h2>
                    <span>Découvrez tous nos produits.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= htmlspecialchars($categorie['nom'] ?? 'Produits') ?> - Latest</h2>
                    <span>Découvrez toute la sélection de cette catégorie.</span>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <?php if (!empty($produits)): ?>
                <?php foreach ($produits as $p): ?>
                    <div class="col-lg-4">
                        <div class="item">
                            <div class="thumb">
                                <div class="hover-content">
                                    <ul>
                                        <li><a href="#"><i class="fa fa-eye"></i></a></li>
                                        <li><a href="#"><i class="fa fa-star"></i></a></li>
                                        <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                                    </ul>
                                </div>
                                <img src="/assets/images/<?= htmlspecialchars($p['photo']) ?>"
                                     alt="<?= htmlspecialchars($p['nom']) ?>">
                            </div>
                            <div class="down-content">
                                <h4><?= htmlspecialchars($p['nom']) ?></h4>
                                <span><?= number_format((float) $p['prix'], 2, '.', ' ') ?> €</span>
                                <ul class="stars">
                                    <?php for ($i = 1; $i <= (int) $p['note']; $i++): ?>
                                        <li><i class="fa fa-star"></i></li>
                                    <?php endfor; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-lg-12">
                    <p>Aucun produit trouvé.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>