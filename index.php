<?php

session_start();

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
if ($basePath === '.') {
    $basePath = '';
}
$sitePath = htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8');

// Keep the existing React dashboard as the landing page for authenticated students.
if (isset($_SESSION['user_id'])) {
    header('Content-Type: text/html; charset=utf-8');
    $dashboard = file_get_contents(__DIR__ . '/index.html');
    echo str_replace('/LostAndFound/', $basePath . '/', $dashboard);
    exit();
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f2">
    <meta name="description" content="A simple campus portal to report lost belongings, browse found items, and request a claim.">
    <title>Lost &amp; Found Portal | CampusKeep</title>
    <link rel="icon" type="image/svg+xml" href="<?= $sitePath ?>/favicon.svg">
    <link rel="stylesheet" href="<?= $sitePath ?>/assets/css/home.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="<?= $sitePath ?>/" aria-label="Campus Lost and Found home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none"><path d="M7 11.5 16 7l9 4.5v10L16 26l-9-4.5v-10Z"/><path d="m7.5 11.7 8.5 4.5 8.5-4.5M16 16.5V26M11.5 9.2l9 4.6"/></svg>
            </span>
            <span class="brand-name">Campus<span>Keep</span></span>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
            <a href="#how-it-works">How it works</a>
            <a href="#features">Explore the portal</a>
        </nav>

        <div class="header-actions">
            <a class="text-link" href="<?= $sitePath ?>/student/login.php">Log in</a>
            <a class="button button-small button-dark" href="<?= $sitePath ?>/student/register.php">Create account <span aria-hidden="true">↗</span></a>
        </div>
    </header>

    <main>
        <section class="hero wrap">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> A little help goes a long way</p>
                <h1>Lost something?<br><span>Let’s bring it</span><br>back to you.</h1>
                <p class="hero-lede">One campus space to report what’s missing, share what you’ve found, and help good things find their way home.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="<?= $sitePath ?>/student/register.php">Get started <span aria-hidden="true">→</span></a>
                    <a class="button button-outline" href="<?= $sitePath ?>/student/login.php">I have an account</a>
                </div>
                <div class="hero-note"><span class="note-icon" aria-hidden="true">✳</span><span>Made for your campus community</span></div>
            </div>

            <div class="hero-art" aria-label="Preview of a campus lost and found listing">
                <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
                <div class="floating-tag tag-top"><span class="tag-spark">✦</span> FOUND SOMETHING?</div>
                <div class="preview-card">
                    <div class="preview-top"><span class="preview-label"><span class="live-dot"></span> PORTAL PREVIEW</span><span class="preview-menu" aria-hidden="true">•••</span></div>
                    <div class="item-illustration" aria-hidden="true">
                        <div class="illustration-sun"></div><div class="bottle"><i></i></div><div class="illustration-shadow"></div>
                        <span class="sparkle sparkle-a">✦</span><span class="sparkle sparkle-b">✳</span>
                    </div>
                    <div class="preview-details"><div><span class="item-type">FOUND ITEM</span><h2>A little blue bottle</h2><p>Library · This week</p></div><span class="item-arrow" aria-hidden="true">↗</span></div>
                    <div class="preview-footer"><span class="avatar-stack" aria-hidden="true"><i>J</i><i>A</i><i>+</i></span><span>Good things get found here</span></div>
                </div>
                <div class="floating-tag tag-bottom"><span class="check-icon" aria-hidden="true">✓</span> CLAIM IT SAFELY</div>
                <span class="art-caption">A simpler way to reconnect.</span>
            </div>
        </section>

        <section class="community-strip" aria-label="What you can do">
            <div class="wrap strip-inner"><span class="strip-label">HERE FOR THE MOMENTS THAT MATTER</span><span class="strip-item"><b>01</b> Report a loss</span><span class="strip-item"><b>02</b> Share a find</span><span class="strip-item"><b>03</b> Make a claim</span><span class="strip-spark" aria-hidden="true">✳</span></div>
        </section>

        <section class="features-section wrap" id="features">
            <div class="section-intro"><p class="eyebrow">YOUR CAMPUS, CONNECTED</p><h2>Small steps. <span>Happy reunions.</span></h2><p>Everything you need to help a misplaced belonging find its person again.</p></div>
            <div class="feature-grid">
                <article class="feature-card feature-lost"><div class="feature-icon icon-coral" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 7.5h16v12H4zM8 7.5l1.5-3h5L16 7.5M9 13.5h6"/><circle cx="12" cy="12.5" r="2.5"/></svg></div><span class="feature-index">01 / REPORT</span><h3>Tell us what’s missing</h3><p>Add the details you remember so your campus community can keep an eye out.</p><a href="<?= $sitePath ?>/student/register.php">Report a lost item <span aria-hidden="true">→</span></a></article>
                <article class="feature-card feature-find"><div class="feature-icon icon-mint" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 19.5h16M6 19.5V9l6-4 6 4v10.5M9.5 19.5v-6h5v6M3.5 9.5 12 4l8.5 5.5"/></svg></div><span class="feature-index">02 / BROWSE</span><h3>See what’s been found</h3><p>Browse shared reports and look for the belongings you’ve been searching for.</p><a href="<?= $sitePath ?>/student/login.php">Browse found items <span aria-hidden="true">→</span></a></article>
                <article class="feature-card feature-claim"><div class="feature-icon icon-lilac" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M7 12.5 10.2 16l6.8-8M12 3.5l2.3 1.2 2.6-.1 1.1 2.3 2.1 1.5-.7 2.5.7 2.5-2.1 1.5-1.1 2.3-2.6-.1L12 18.5l-2.3-1.2-2.6.1L6 15.1 3.9 13.6l.7-2.5-.7-2.5L6 7.1l1.1-2.3 2.6.1L12 3.5Z"/></svg></div><span class="feature-index">03 / RECONNECT</span><h3>Request a claim</h3><p>Found your match? Send a claim request through the portal’s existing review process.</p><a href="<?= $sitePath ?>/student/login.php">See how claims work <span aria-hidden="true">→</span></a></article>
            </div>
        </section>

        <section class="steps-section" id="how-it-works">
            <div class="wrap steps-layout"><div class="steps-heading"><p class="eyebrow">THREE STEPS, ONE LESS WORRY</p><h2>From “oh no”<br>to <span>“there it is.”</span></h2><p>Get started in a few moments. Your campus community helps with the rest.</p><a class="button button-dark" href="<?= $sitePath ?>/student/register.php">Join the portal <span aria-hidden="true">→</span></a></div>
                <div class="step-list"><article class="step-row"><span class="step-number">01</span><div><h3>Create your student account</h3><p>Register with your details to access the portal.</p></div><span class="step-symbol" aria-hidden="true">↗</span></article><article class="step-row"><span class="step-number">02</span><div><h3>Report or search</h3><p>Share what you lost or found, or browse current reports.</p></div><span class="step-symbol" aria-hidden="true">⌕</span></article><article class="step-row"><span class="step-number">03</span><div><h3>Request a claim</h3><p>Submit a claim for a matching item and follow its review.</p></div><span class="step-symbol" aria-hidden="true">♡</span></article></div>
            </div>
        </section>

        <section class="closing-cta wrap"><div class="cta-spark" aria-hidden="true">✳</div><p class="eyebrow">READY WHEN YOU ARE</p><h2>Let’s get your things<br><span>back where they belong.</span></h2><a class="button button-primary" href="<?= $sitePath ?>/student/register.php">Create your account <span aria-hidden="true">→</span></a><p class="cta-login">Already registered? <a href="<?= $sitePath ?>/student/login.php">Log in here</a></p></section>
    </main>

    <footer class="site-footer"><div class="wrap footer-inner"><a class="brand footer-brand" href="<?= $sitePath ?>/"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M7 11.5 16 7l9 4.5v10L16 26l-9-4.5v-10Z"/><path d="m7.5 11.7 8.5 4.5 8.5-4.5M16 16.5V26M11.5 9.2l9 4.6"/></svg></span><span class="brand-name">Campus<span>Keep</span></span></a><p>Helping campus belongings find their way home.</p><div class="footer-links"><a href="<?= $sitePath ?>/student/login.php">Student login</a><a href="<?= $sitePath ?>/admin/login.php">Admin login</a></div><span class="copyright">© <?= date('Y') ?> CampusKeep</span></div></footer>
</body>
</html>
