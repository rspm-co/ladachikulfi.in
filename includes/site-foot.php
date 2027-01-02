<?php if ($page !== 'franchise'): ?>
<section class="partner">
    <div class="wrap">
        <div><div class="label">Franchise opportunities</div>
        <h2>Bring Ladachi Kulfi to your city.</h2>
        <p>Tell us where you’d like to open a shop. Our team will get in touch to discuss the next steps.</p>
        <div class="actions"><a class="pill" href="franchise.php" data-enquire>Enquire now <span>↗</span></a>
        <a class="text" href="ladachi-kulfi-franchise-manual.pdf">Franchise manual (PDF)</a></div></div>
    </div>
</section>
<?php endif ?>
</main>
<footer>
    <div class="wrap">
        <div class="row"><h2>Get in touch</h2><a href="tel:18002103696">1800 210 3696</a><a href="mailto:info@papalgroup.com">info@papalgroup.com</a></div>
        <div class="row"><a href="https://www.google.com/maps/search/?api=1&amp;query=101+Lake+Breeze+Varkhade+Nagar+Katraj+Pune+411046">101, Lake Breeze, Varkhade Nagar, Katraj, Pune 411046 ↗</a>
        <a href="https://instagram.com/ladachi.kulfi_official">Instagram ↗</a>
        <a href="https://www.facebook.com/लाडाची-कुल्फी-2625418387598859/">Facebook ↗</a>
        <a href="franchise.php">Franchise</a>
        <small>© <?= date('Y') ?> Ladachi Kulfi</small></div>
    </div>
</footer>
<dialog id="enquiry" aria-labelledby="enquiry-title">
    <button class="close" aria-label="Close enquiry">×</button>
    <h2 id="enquiry-title">Franchise enquiry</h2>
    <?php require __DIR__.'/franchise-form.php'; ?>
</dialog>
<dialog id="photo" aria-label="Product photo"><button class="close" aria-label="Close photo">×</button><img alt=""></dialog>
</body>
</html>
