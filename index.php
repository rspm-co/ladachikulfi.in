<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ladachi Kulfi | Kulfi, Mastani &amp; Ice Cream in Pune</title>
    <meta name="description" content="Explore Ladachi Kulfi’s kulfis, mastanis, ice cream scoops and special dishes. Meet the Pune team and enquire about opening a franchise.">
    <link rel="icon" href="images/logo/favicon.png">
    <link rel="stylesheet" href="css/home.css">
    <script defer src="js/home.js?v=red-peru"></script>
</head>
<body>
<main><div class="intro">
    <header class="wrap">
        <a href="index.php" aria-label="Ladachi Kulfi home"><img class="logo" src="images/logo/logo.png" alt="Ladachi Kulfi"></a>
        <nav id="links" aria-label="Main">
            <a href="index.php" aria-current="page">Home</a>
            <a href="#menu">Our menu</a>
            <a href="#story">Our story</a>
            <a href="award.php">Awards</a>
            <a href="contact.php">Contact</a>
        </nav>
        <a class="pill" href="franchise.php" data-enquire>Open a franchise <span>↗</span></a>
        <button id="toggle" aria-controls="links" aria-expanded="false" aria-label="Toggle menu">☰</button>
    </header>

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
    <svg class="wave" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 32Q160 -8 360 31T740 34T1100 35T1440 24V80H0Z"/></svg>
</div>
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
<section class="partner">
    <div class="wrap split">
        <div><div class="label">Franchise opportunities</div>
        <h2>Bring Ladachi Kulfi to your city.</h2>
        <p>Tell us where you’d like to open a shop. Our team will get in touch to discuss the next steps.</p>
        <div class="actions"><a class="pill" href="franchise.php" data-enquire>Enquire now <span>↗</span></a>
        <a class="text" href="ladachi-kulfi-franchise-manual.pdf">Franchise manual (PDF)</a></div></div>
        <img src="images/main-images/ice3.png" alt="Ladachi Kulfi ice cream cart">
    </div>
</section>
</main>
<footer>
    <div class="wrap">
        <div class="row"><h2>Get in touch</h2><a href="tel:18002103696">1800 210 3696</a><a href="mailto:info@papalgroup.com">info@papalgroup.com</a></div>
        <div class="row"><a href="https://www.google.com/maps/search/?api=1&amp;query=101+Lake+Breeze+Varkhade+Nagar+Katraj+Pune+411046">101, Lake Breeze, Varkhade Nagar, Katraj, Pune 411046 ↗</a>
        <a href="https://instagram.com/ladachi.kulfi_official">Instagram ↗</a>
        <a href="https://www.facebook.com/लाडाची-कुल्फी-2625418387598859/">Facebook ↗</a>
        <small>© <?= date('Y') ?> Ladachi Kulfi</small></div>
    </div>
</footer>
<dialog id="enquiry" aria-labelledby="enquiry-title">
    <button class="close" aria-label="Close enquiry">×</button>
    <h2 id="enquiry-title">Franchise enquiry</h2>
    <form action="js/franchise-enquiry.php" method="post">
        <label>Your name<input name="name" autocomplete="name" maxlength="150" required></label>
        <label>Email<input type="email" name="email" autocomplete="email" maxlength="255" required></label>
        <label>Mobile number<input type="tel" name="mobile" autocomplete="tel" maxlength="20" required></label>
        <label>City<input name="city" autocomplete="address-level2" maxlength="100" required></label>
        <label>Message<textarea name="message" maxlength="5000" required></textarea></label>
        <button class="pill">Send enquiry <span>→</span></button>
    </form>
</dialog>
<dialog id="photo" aria-label="Product photo"><button class="close" aria-label="Close photo">×</button><img alt=""></dialog>
</body>
</html>
