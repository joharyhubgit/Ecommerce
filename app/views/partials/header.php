<?php $url = Flight::request()->url; ?>
<div id="preloader">
    <div class="jumper">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>

<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Hexashop">
                    </a>
                    <ul class="nav">
                        <li><a href="/" class="<?= $url === '/' ? 'active' : '' ?>">Accueil</a></li>
                        <?php foreach ($categories as $c): ?>
                            <li>
                                <a href="/categorie/<?= (int) $c['id'] ?>"
                                   class="<?= $url === '/categorie/' . (int) $c['id'] ? 'active' : '' ?>">
                                    <?= htmlspecialchars($c['nom']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="menu-trigger">
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>