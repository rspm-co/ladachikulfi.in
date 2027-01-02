<?php
$page = 'award';
$title = 'Awards and recognition';
$description = 'See Ladachi Kulfi at Maha Brands and other award ceremonies.';
require __DIR__.'/includes/site-head.php';
?>
<section class="wrap mast"><div class="label">Photo archive</div><h1>Awards <em>&amp; recognition</em></h1></section>
<?php require __DIR__.'/includes/wave.php'; ?>
<section class="wrap block honours">
<?php foreach (['Maha Brands presentation','Certificate presentation','Team celebration','Maha Brands recognition','Trophy presentation'] as $i=>$caption):
    $file = 'images/award/award-'.($i+1).'.jpg'; ?>
    <a class="tile" href="<?= $file ?>"><img src="<?= $file ?>" alt="<?= $caption ?>"><strong><?= $caption ?> <span>⤢</span></strong></a>
<?php endforeach ?>
</section>
<?php require __DIR__.'/includes/site-foot.php'; ?>
