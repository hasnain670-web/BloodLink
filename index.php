<?php
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/cards.php';
$p = db();
$stats = $p->query("SELECT (SELECT COUNT(*) FROM donors WHERE status='approved') AS donors,
    (SELECT COUNT(*) FROM donors WHERE status='approved' AND available=1) AS available,
    (SELECT COUNT(DISTINCT city) FROM donors WHERE status='approved') AS cities,
    (SELECT COUNT(*) FROM blood_requests WHERE status='approved' AND needed_by>=CURRENT_DATE()) AS requests")->fetch();
$recent = $p->query("SELECT id,blood_group,city,hospital,units,needed_by,urgency,is_demo FROM blood_requests WHERE status='approved' AND needed_by>=CURRENT_DATE() ORDER BY FIELD(urgency, 'urgent','routine'),needed_by LIMIT 3")->fetchAll();
$pageTitle = 'Find hope. Give hope.';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <div class="eyebrow"><span class="pulse-dot"></span> COMMUNITY BLOOD DONATION</div>
        <h1>A little blood.<br>A <span>lot of hope.</span></h1>
        <p>Find available blood donors near you, register to help others, or submit a blood request — all in one place.</p>
        <form action="donors.php" method="get" class="hero-search">
            <div><label for="hero-group">Blood group</label><select class="form-select" id="hero-group" name="group"><?= groupOptions('',true) ?></select></div>
            <div><label for="hero-city">City</label><input class="form-control" id="hero-city" name="city" placeholder="e.g. Lahore" maxlength="80"></div>
            <input type="hidden" name="available" value="1">
            <button class="btn btn-primary" type="submit">Find donors <span aria-hidden="true">→</span></button>
        </form>
        <div class="hero-links"><a href="request.php">Need blood? Submit a request →</a></div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-orbit orbit-1"></div><div class="hero-orbit orbit-2"></div>
        <div class="hero-blood"><div class="blood-drop"><span>♥</span></div><div class="hero-card-text">Every donation<br><strong>matters.</strong></div></div>
        <div class="float-card float-one"><span class="float-icon">✓</span><div><strong>Approved donors</strong><small>Community directory</small></div></div>
        <div class="float-card float-two"><span class="float-icon red">+</span><div><strong>8 blood groups</strong><small>Find the right group</small></div></div>
    </div>
</section>
<section class="stats-strip" aria-label="Portal statistics">
    <div><span class="stat-label">Approved donors</span><strong><?= e($stats['donors']) ?></strong></div>
    <div><span class="stat-label">Available now</span><strong><?= e($stats['available']) ?></strong></div>
    <div><span class="stat-label">Cities covered</span><strong><?= e($stats['cities']) ?></strong></div>
    <div><span class="stat-label">Active public requests</span><strong><?= e($stats['requests']) ?></strong></div>
</section>
<section class="section-space">
    <div class="section-heading"><div><div class="eyebrow">QUICK SEARCH</div><h2>Browse by blood group</h2><p>Select a group to view available, approved donors.</p></div></div>
    <div class="groups-grid"><?php foreach (BLOOD_GROUPS as $group): ?><a class="group-card" href="donors.php?<?= e(http_build_query(['group'=>$group,'available'=>1])) ?>"><span class="group-dot" aria-hidden="true">♥</span><strong><?= e($group) ?></strong><span>Find donors →</span></a><?php endforeach; ?></div>
</section>
<section class="section-space">
    <div class="section-heading"><div><div class="eyebrow">HELP A COMMUNITY</div><h2>Latest blood requests</h2><p>Approved requests, prioritized by urgency and date.</p></div><a class="btn btn-outline-primary" href="requests.php">View all requests →</a></div>
    <?php if ($recent): ?><div class="cards-grid"><?php foreach ($recent as $request) requestCard($request); ?></div><?php else: ?><div class="panel empty-state"><h3>No active requests</h3><p>New approved blood requests will appear here.</p><a class="btn btn-outline-primary" href="request.php">Submit a request</a></div><?php endif; ?>
</section>
<section class="section-space callout">
    <div><div class="eyebrow">MAKE A DIFFERENCE</div><h2>Your willingness to help matters.</h2><p>Create a donor profile and keep your availability up to date. Administrators review entries before they are published.</p></div>
    <a class="btn btn-primary" href="register.php">Register as a donor →</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
