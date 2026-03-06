<?php include 'header.php'; ?>

<h2 class="section-title">Nos produits</h2>

<section class="filter-box">
    <form>
        <div class="filter-row">
            <div class="filter-group">
                <label>Catégories :</label>
                <input type="checkbox" id="bain">
                <label for="bain">Bain</label>

                <input type="checkbox" id="hydratation">
                <label for="hydratation">Hydratation</label>

                <input type="checkbox" id="protection">
                <label for="protection">Protection</label>
            </div>

            <div class="filter-group">
                <label for="tri">Trier par :</label>
                <select id="tri">
                    <option>Prix croissant</option>
                    <option>Prix décroissant</option>
                </select>
            </div>

            <button type="button" class="btn">Appliquer</button>
        </div>
    </form>
</section>

<section class="product-grid">
    <article class="product-card">
        <img src="images/gel_lavant.jpg" alt="Gel lavant doux bébé">
        <h3>Gel lavant doux bébé</h3>
        <p>Nettoie la peau sensible des bébés sans savon.</p>
        <p class="price">Prix TVAC : 8,47 €</p>
        <a href="product.php" class="btn">Voir le produit</a>
    </article>

    <article class="product-card">
        <img src="images/shampooing_bebe.jpg" alt="Shampooing démêlant enfant">
        <h3>Shampooing démêlant enfant</h3>
        <p>Démêle les cheveux sans tirer.</p>
        <p class="price">Prix TVAC : 9,08 €</p>
        <a href="product.php" class="btn">Voir le produit</a>
    </article>

    <article class="product-card">
        <img src="images/creme_bebe.jpg" alt="Crème hydratante bébé">
        <h3>Crème hydratante bébé</h3>
        <p>Hydrate et protège la peau fragile.</p>
        <p class="price">Prix TVAC : 10,77 €</p>
        <a href="product.php" class="btn">Voir le produit</a>
    </article>

    <article class="product-card">
        <img src="images/liniment_bebe.jpg" alt="Liniment oléo-calcaire bébé">
        <h3>Liniment oléo-calcaire bébé</h3>
        <p>Nettoie et protège la peau lors du change.</p>
        <p class="price">Prix TVAC : 7,14 €</p>
        <a href="product.php" class="btn">Voir le produit</a>
    </article>

    <article class="product-card">
        <img src="images/baume_levres.jpg" alt="Baume lèvres enfant">
        <h3>Baume lèvres enfant</h3>
        <p>Protège les lèvres du froid et du vent.</p>
        <p class="price">Prix TVAC : 4,72 €</p>
        <a href="product.php" class="btn">Voir le produit</a>
    </article>

    <article class="product-card">
        <img src="images/creme_solaire_bebe.jpg" alt="Crème solaire bébé SPF50">
        <h3>Crème solaire bébé SPF50</h3>
        <p>Protection solaire très haute pour bébé.</p>
        <p class="price">Prix TVAC : 15,13 €</p>
        <a href="product.php" class="btn">Voir le produit</a>
    </article>
</section>

<?php include 'footer.php'; ?>
