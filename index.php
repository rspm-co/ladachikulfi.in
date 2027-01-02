<?php
$page = 'index';
$title = 'Kulfi, Mastani &amp; Ice Cream in Pune';
$description = 'Explore our kulfis, mastanis and scoops. Meet the Pune team and enquire about opening a franchise.';
require __DIR__.'/includes/site-head.php';
?>
    <section class="hero wrap">
        <div class="copy">
            <div class="label">Ladachi Kulfi</div>
            <h1>From Pune,<br><em>with kulfi.</em></h1>
            <p>Pick a kulfi straight off the stick, share a plate of scoops or sip your way through a tall, creamy mastani.</p>
            <div class="actions"><a class="pill" href="#menu">Explore the menu <span>↓</span></a><a class="text" href="#story">Our story</a></div>
        </div>
        <div class="showcase" aria-label="Featured desserts">
            <div class="plate">
                <svg aria-hidden="true" viewBox="0 0 600 460">
                    <defs><path id="star" d="M0 -26 Q2 -2 20 0 Q2 2 0 26 Q-2 2 -20 0 Q-2 -2 0 -26"/></defs>
                    <use href="#star" x="77" y="77"/><use href="#star" transform="translate(112 50) scale(.5)"/>
                    <use href="#star" x="510" y="370"/><use href="#star" transform="translate(544 344) scale(.55)"/>
                    <path fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" d="M500 58l15 -27 M518 73l34 -16 M529 95l24 1"/>
                </svg>
                <img id="dessert" src="images/main-images/red-peru.webp" alt="Ladachi Red Peru kulfi with pink guava on a gold platter" fetchpriority="high">
            </div>
            <div class="controls">
                <button aria-label="Previous dessert" data-step="-1">←</button>
                <strong id="caption" aria-live="polite">Red Peru Kulfi</strong>
                <button aria-label="Next dessert" data-step="1">→</button>
            </div>
        </div>
    </section>
    <div class="wrap flavours" role="group" aria-label="Choose a kulfi flavour">
    <?php foreach (require __DIR__.'/includes/flavours.php' as $slug=>$name): ?>
        <button data-flavour="<?= $slug ?>" aria-pressed="<?= $slug==='red-peru'?'true':'false' ?>"><?= $name ?></button>
    <?php endforeach ?>
    </div>
    <?php require __DIR__.'/includes/wave.php'; ?>
<section class="wrap block" id="menu">
    <div class="label">The menu</div>
    <div class="row"><h2>Find your favourite</h2><a class="text" href="product.php">View all products ↗</a></div>
    <div class="grid">
    <?php foreach ([
        'Kulfi' => ['kulfi/kulfi-4','A rainbow of kulfis on sticks'],
        'Mastani' => ['mastani/mastani-1','Pink mastani topped with ice cream'],
        'Scoops' => ['scoop-ice-cream/scoop-1','Orange ice cream in brass bowls'],
        'Special dishes' => ['ice-cream/Special-Dish-1','Colourful scoops with fruit and chocolate']
    ] as $title => [$photo, $alt]): ?>
        <a class="tile" href="images/product/<?= $photo ?>.jpg">
            <img loading="lazy" src="images/product/<?= $photo ?>.jpg" alt="<?= $alt ?>">
            <strong><?= $title ?> <span aria-hidden="true">⤢</span></strong>
        </a>
    <?php endforeach ?>
    </div>
</section>
<section class="wrap block split" id="story">
    <img loading="lazy" src="images/product/kulfi/kulfi-1.jpg" alt="Guava kulfi served with slices of fresh guava">
    <div><div class="label">Our story</div>
    <h2>It started with a kulfi stick.</h2>
    <p>Rahul Papal grew Ladachi Kulfi in Pune by experimenting with a familiar favourite. Today, you’ll find fruit kulfis alongside nutty classics, colourful scoops and Pune’s beloved mastani.</p>
    <a class="text" href="about.php">Read our story ↗</a></div>
</section>
<?php require __DIR__.'/includes/site-foot.php'; ?>
