<?php
// Small building blocks shared by every page. No database or session needed here.

/** True only when the site is opened on the same computer it runs on (never through a proxy). */
function is_this_computer(): bool
{
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
        && !isset($_SERVER['HTTP_X_FORWARDED_FOR'])
        && !isset($_SERVER['HTTP_FORWARDED'])
        && preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/', $_SERVER['HTTP_HOST'] ?? '') === 1;
}

/** Opens the document. $body is an optional class for <body>. */
function ui_head(string $title, string $body = ''): void
{
    $v = (string) @filemtime(__DIR__ . '/assets/app.css');
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#3d1040">
<title><?= htmlspecialchars($title) ?> | Hireswipe</title>
<link rel="stylesheet" href="assets/app.css?v=<?= $v ?>">
</head>
<body<?= $body !== '' ? ' class="' . htmlspecialchars($body) . '"' : '' ?>>
<?php
}

/** Closes the document. Pass extra script file names from /assets. */
function ui_foot(array $scripts = []): void
{
    echo '<div class="toasts" id="toasts" role="status" aria-live="polite"></div>' . "\n";
    foreach (array_merge(['app.js'], $scripts) as $file) {
        $v = (string) @filemtime(__DIR__ . '/assets/' . $file);
        echo '<script src="assets/' . htmlspecialchars($file) . '?v=' . $v . '"></script>' . "\n";
    }
    echo "</body>\n</html>\n";
}

function ui_brand(string $href): void
{
    echo '<a class="brand" href="' . htmlspecialchars($href) . '"><span class="brand-mark" aria-hidden="true"></span>Hireswipe</a>';
}

function ui_icon(string $name, int $size = 22): string
{
    $paths = [
        'cards'    => '<rect x="8" y="3" width="13" height="16" rx="2.5"/><path d="M4.5 6.5 3 18.6a2 2 0 0 0 1.8 2.2l7.7.7"/>',
        'jobs'     => '<rect x="3" y="7" width="18" height="13" rx="2.5"/><path d="M16 7V5.5A2.5 2.5 0 0 0 13.500 3h-3A2.500 2.500 0 0 0 8 5.500V7M3 12.500h18"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2.500"/><path d="M3 10h18M8 2.500V6M16 2.500V6"/>',
        'building' => '<path d="M5 21V5a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v16M16 10h2a2 2 0 0 1 2 2v9M3 21h18M9 7.500h3M9 11.500h3M9 15.500h3"/>',
        'bell'     => '<path d="M6 8.500a6 6 0 0 1 12 0c0 6 2.500 8 2.500 8h-17s2.500-2 2.500-8M10 20.500a2.200 2.200 0 0 0 4 0"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20.500 20.500-4.500-4.500"/>',
        'more'     => '<path d="m7 15 5 5 5-5M7 9l5-5 5 5"/>',
        'yes'      => '<path d="m5 12.500 4.800 4.800L19.500 7.500"/>',
        'no'       => '<path d="M6.500 6.500l11 11M17.500 6.500l-11 11"/>',
        'filter'   => '<path d="M4 7h16M7 12h10M10 17h4"/>',
    ];
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"'
        . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

/**
 * The candidate ID badge. Used on the deck, the job seeker's page and the sign-in / sign-up stage.
 * $c: name, mono, qual, exp, pay, location, industry, skills[], photo (already checked), tone (0-4)
 */
function ui_badge(array $c, string $class = '', string $attrs = '', bool $deck = false): void
{
    $h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    ?>
<article class="badge-card tone-<?= (int) ($c['tone'] ?? 1) ?> <?= $h($class) ?>" <?= $attrs ?>>
  <span class="strap" aria-hidden="true"></span>
  <span class="slot" aria-hidden="true"></span>
  <?php if ($deck): ?>
    <span class="verdict yes" aria-hidden="true">Accept</span>
    <span class="verdict no" aria-hidden="true">Reject</span>
  <?php endif; ?>
  <div class="portrait">
    <span class="mono" aria-hidden="true" data-b="mono"><?= $h($c['mono']) ?></span>
    <?php if (!empty($c['photo'])): ?><img src="<?= $h($c['photo']) ?>" alt="" draggable="false" onerror="this.remove()"><?php endif; ?>
  </div>
  <div class="badge-body">
    <h2 data-b="name"><?= $h($c['name']) ?></h2>
    <p class="qual" data-b="qual"><?= $h($c['qual']) ?></p>
    <dl class="facts">
      <div><dt>Experience</dt><dd data-b="exp"><?= $h($c['exp']) ?></dd></div>
      <div><dt>Expects</dt><dd data-b="pay"><?= $h($c['pay']) ?></dd></div>
      <div><dt>Location</dt><dd data-b="location" title="<?= $h($c['location']) ?>"><?= $h($c['location']) ?></dd></div>
      <div><dt>Industry</dt><dd data-b="industry" title="<?= $h($c['industry']) ?>"><?= $h($c['industry']) ?></dd></div>
    </dl>
    <ul class="chips"><?php foreach (array_slice($c['skills'], 0, 7) as $skill): ?><li><?= $h($skill) ?></li><?php endforeach; ?></ul>
  </div>
</article>
<?php
}

/** Illustration for the sign-in and employer sign-up pages. */
function ui_sample_badge(): array
{
    return [
        'name' => 'Sample candidate', 'mono' => 'Hi', 'qual' => 'B.Des Interaction Design', 'exp' => '4 years', 'pay' => '₹9,00,000',
        'location' => 'Ahmedabad', 'industry' => 'Design', 'skills' => ['Figma', 'User research', 'Prototyping'], 'tone' => 1,
    ];
}
