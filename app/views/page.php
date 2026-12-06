<?php
/**
 * One page of the site (design V1): head with SEO, header, the page's sections, footer.
 * @var string $pageKey page key from PAGES, or '404'
 * @var array|null $post the blog post on its own page (/bloq/<post>), with $pageKey 'blog'
 */

declare(strict_types=1);
defined('CCS') || exit;

$post ??= null;
$lang = site_lang();
$pages = site_pages();
$page = $pages[$pageKey] ?? null;
$isHome = $pageKey === 'home';
$name = $page ? pick($page, 'name') : ui('not_found_title');
if ($post) {
    $title = pick($post, 'seo_title') ?: pick($post, 'title') . ' — ' . SITE_NAME;
    $description = plain(pick($post, 'seo_description') ?: pick($post, 'excerpt'));
    $keywords = '';
    $h1 = pick($post, 'title');
    $lead = plain(pick($post, 'excerpt'));
} else {
    $title = $page ? (pick($page, 'seo_title') ?: $name . ' — ' . SITE_NAME) : ui('not_found_title') . ' — ' . SITE_NAME;
    $description = $page ? pick($page, 'seo_description') : '';
    $keywords = $page ? pick($page, 'keywords') : '';
    // Inner pages: the H1 and the text under it, falling back to the menu name and the SEO description
    $h1 = $page ? (pick($page, 'h1') ?: $name) : '';
    $lead = $page ? (pick($page, 'lead') ?: $description) : '';
}
$ogImage = ($post['cover'] ?? '') ?: ($page['og_image'] ?? '') ?: ($pages['home']['og_image'] ?? '') ?: (is_file(BASE_PATH . DEFAULT_OG_IMAGE) ? DEFAULT_OG_IMAGE : '');
$origin = site_origin();
$sections = $page ? PAGES[$pageKey]['sections'] : [];
// A hidden blog stays out of the menu and the footer, and search engines are asked not to index it
$blogHidden = !blog_visible();
$navKeys = array_values(array_diff(array_keys($pages), $blogHidden ? ['home', 'blog'] : ['home']));
$noindex = !$page || ($pageKey === 'blog' && $blogHidden);
$langUrl = static fn(string $l): string => $post ? post_url($post, $l) : url($page ? $pageKey : 'home', $l);
?><!doctype html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
<?php if ($description !== ''): ?>
  <meta name="description" content="<?= e($description) ?>">
<?php endif; ?>
<?php if ($keywords !== ''): ?>
  <meta name="keywords" content="<?= e($keywords) ?>">
<?php endif; ?>
<?php if ($noindex): ?>
  <meta name="robots" content="noindex">
<?php endif; ?>
<?php if ($page): ?>
  <link rel="canonical" href="<?= e($origin . $langUrl($lang)) ?>">
<?php foreach (array_keys(CONTENT_LANGS) as $l): ?>
  <link rel="alternate" hreflang="<?= $l ?>" href="<?= e($origin . $langUrl($l)) ?>">
<?php endforeach; ?>
  <link rel="alternate" hreflang="x-default" href="<?= e($origin . $langUrl('az')) ?>">
<?php endif; ?>
  <meta name="theme-color" content="#0D0A1F">
  <meta property="og:type" content="<?= $post ? 'article' : 'website' ?>">
  <meta property="og:site_name" content="<?= SITE_NAME ?>">
  <meta property="og:locale" content="<?= e(ui('locale')) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
<?php if ($description !== ''): ?>
  <meta property="og:description" content="<?= e($description) ?>">
<?php endif; ?>
<?php if ($page): ?>
  <meta property="og:url" content="<?= e($origin . $langUrl($lang)) ?>">
<?php endif; ?>
<?php if ($post): ?>
  <meta property="article:published_time" content="<?= e(date('Y-m-d', strtotime((string)$post['published_at']) ?: time())) ?>">
<?php endif; ?>
<?php if ($ogImage): ?>
  <meta property="og:image" content="<?= e($origin . $ogImage) ?>">
  <meta property="og:image:alt" content="<?= e($title) ?>">
  <meta name="twitter:card" content="summary_large_image">
<?php endif; ?>
<?php if ($page): ?>
  <script type="application/ld+json"><?= json_encode(site_schema($pageKey, $post), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
  <link rel="icon" href="/favicon.ico" sizes="48x48">
  <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(site_asset('/assets/css/instagram-feed.css')) ?>">
  <link rel="stylesheet" href="<?= e(site_asset('/assets/css/site.css')) ?>">
  <script>document.documentElement.classList.add('js');</script>
</head>
<body class="page-<?= e($pageKey) ?>">

<?php require __DIR__ . '/sprite.php'; ?>

<a class="skip-link" href="#main"><?= e(ui('skip')) ?></a>

<!-- SECTION: header -->
<header class="header" data-header>
  <div class="container header__inner">
    <a class="brand" href="<?= e(url('home')) ?>" aria-label="<?= e(ui('brand_home')) ?>">
      <img class="brand__mark" src="/assets/img/logo-mark-white.svg" alt="" width="40" height="36">
      <span class="brand__text" lang="en">Cost<br>Control<br>Services</span>
    </a>

    <nav class="nav" id="site-nav" aria-label="<?= e(ui('nav_label')) ?>">
      <ul class="nav__list">
        <?php foreach ($navKeys as $key): ?>
          <li><a class="nav__link<?= $key === $pageKey ? ' is-active' : '' ?>" href="<?= e(url($key)) ?>"<?= $key === $pageKey ? ' aria-current="page"' : '' ?>><?= e(pick($pages[$key], 'name')) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <div class="nav__extra">
        <?php $langClass = ''; require __DIR__ . '/lang-switch.php'; ?>
        <a class="nav__contact" href="<?= e(phone_href()) ?>"><svg class="icon"><use href="#i-phone"/></svg><?= e(phone_display()) ?></a>
        <a class="btn btn--primary btn--block" href="#elaqe"><?= e(txt('hero.cta')) ?></a>
      </div>
    </nav>

    <div class="header__actions">
      <?php $langClass = 'lang--header'; require __DIR__ . '/lang-switch.php'; ?>
      <a class="btn btn--primary btn--sm header__cta" href="#elaqe"><?= e(ui('cta_short')) ?></a>
      <button class="burger" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?= e(ui('menu_open')) ?>"
        data-burger data-label-open="<?= e(ui('menu_open')) ?>" data-label-close="<?= e(ui('menu_close')) ?>">
        <span></span><span></span>
      </button>
    </div>
  </div>
</header>

<main id="main">
<?php if ($isHome): ?>
<?php elseif ($page): ?>
  <?php section('page-head', $post
      ? ['name' => pick($post, 'title'), 'title' => $h1, 'lead' => $lead, 'parents' => [[$name, url('blog')]], 'date' => post_date($post), 'datetime' => substr((string)$post['published_at'], 0, 10)]
      : ['name' => $name, 'title' => $h1, 'lead' => $lead]); ?>
<?php else: ?>
  <?php section('not-found'); ?>
<?php endif; ?>
<?php foreach ($sections as $sectionName): ?>
  <?php section($sectionName, ['pageKey' => $pageKey, 'post' => $post]); ?>
<?php endforeach; ?>
</main>

<!-- SECTION: footer -->
<footer class="footer">
  <div class="container footer__grid">
    <div class="footer__brand">
      <a class="brand" href="#top" aria-label="<?= e(ui('footer_back_top')) ?>">
        <img class="brand__mark" src="/assets/img/logo-mark-white.svg" alt="" width="40" height="36" loading="lazy">
        <span class="brand__text" lang="en">Cost<br>Control<br>Services</span>
      </a>
      <p><?= rich(txt('footer.text')) ?></p>
    </div>
    <nav class="footer__col" aria-label="<?= e(ui('footer_nav_label')) ?>">
      <h3><?= e(ui('footer_nav')) ?></h3>
      <ul>
        <?php foreach ($navKeys as $key): ?>
          <li><a href="<?= e(url($key)) ?>"><?= e(pick($pages[$key], 'name')) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="footer__col">
      <h3><?= e(ui('footer_services')) ?></h3>
      <ul>
        <?php foreach (site_services() as $i => $service): ?>
          <li><a href="<?= e(url('services', null, 'svc-tab-' . ($i + 1))) ?>"><?= e(pick($service, 'title')) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="footer__col">
      <h3><?= e(ui('footer_contact')) ?></h3>
      <ul>
        <li><?= e(txt('contact.address')) ?></li>
        <li><a href="<?= e(phone_href()) ?>"><?= e(phone_display()) ?></a></li>
        <?php if (setting('contact_email') !== ''): ?>
          <?php // email_off: Cloudflare would turn the address into a /cdn-cgi/ link that crawlers report as broken ?>
          <li><!--email_off--><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a><!--/email_off--></li>
        <?php endif; ?>
        <li><a href="<?= e(instagram_url()) ?>" target="_blank" rel="noopener">Instagram</a></li>
        <li><a href="<?= e(tiktok_url()) ?>" target="_blank" rel="noopener">TikTok</a></li>
      </ul>
    </div>
  </div>
  <div class="container footer__bottom">
    <div class="footer__legal">
      <p>© <?= date('Y') ?> <?= SITE_NAME ?>. <?= e(ui('footer_rights')) ?></p>
      <a class="footer__credit" href="https://mguliyev.com/" target="_blank" rel="noopener" lang="en">Site by Mguliyev</a>
    </div>
    <a href="#top" class="footer__top"><?= e(ui('footer_top')) ?> <svg class="icon"><use href="#i-arrow-ur"/></svg></a>
  </div>
</footer>

<a class="wa-float" href="<?= e(whatsapp_url(true)) ?>" target="_blank" rel="noopener" aria-label="<?= e(ui('wa_label')) ?>">
  <svg class="icon icon--fill"><use href="#i-whatsapp"/></svg>
  <span class="wa-float__label"><?= e(ui('wa_label')) ?></span>
</a>

<script src="<?= e(site_asset('/assets/js/site.js')) ?>" defer></script>
<?php if (in_array('instagram', $sections, true)): ?>
<script src="<?= e(site_asset('/assets/js/instagram-feed.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
