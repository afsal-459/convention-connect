<?php
declare(strict_types=1); require_once __DIR__.'/config/config.php';
$term=trim($_GET['q']??''); $sql='SELECT id,name,location,capacity,price,image,facilities FROM conventions WHERE active=1'; $params=[];
if($term!==''){ $sql.=' AND (name LIKE ? OR location LIKE ? OR facilities LIKE ?)'; $like='%'.$term.'%'; $params=[$like,$like,$like]; }
$sql.=' ORDER BY id DESC'; $q=db()->prepare($sql); $q->execute($params); $venues=$q->fetchAll();
require __DIR__.'/includes/header.php'; ?>
<section class="hero"><p class="eyebrow">Find a place for your next event</p><h1>Discover the right convention centre.</h1><p>Explore venues, compare facilities and send booking requests.</p><form class="search-form" method="get"><input name="q" value="<?=e($term)?>" placeholder="Search by venue, location or facility"><button class="btn">Search</button></form></section>
<section><div class="section-heading"><h2>Available venues</h2><span><?=count($venues)?> result(s)</span></div>
<?php if(!$venues): ?><p>No venues found. Try another search.</p><?php else: ?><div class="venue-grid"><?php foreach($venues as $v): ?><article class="venue-card"><a href="<?=e(BASE_URL)?>/venue.php?id=<?=(int)$v['id']?>"><img src="<?=e(image_url($v['image']))?>" alt="<?=e($v['name'])?>"><div class="venue-card-body"><h3><?=e($v['name'])?></h3><p><?=e($v['location'])?></p><p>Capacity: <?=e((string)$v['capacity'])?></p><strong><?=money($v['price'])?> / day</strong></div></a></article><?php endforeach; ?></div><?php endif; ?></section>
<?php require __DIR__.'/includes/footer.php'; ?>