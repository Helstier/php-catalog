<?php
// ---------- Page setup ----------
$pageTitle = 'Pixel Forge Gaming Shop | Catalog';

// ---------- Data: multidimensional associative array ----------
$products = [
    ['name' => 'Mechanical Keyboard 75%',   'category' => 'Keyboards',    'price' => 3499,  'stock' => 12, 'icon' => '⌨️'],
    ['name' => 'Wireless Gaming Mouse',     'category' => 'Mice',         'price' => 2199,  'stock' => 4,  'icon' => '🖱️'],
    ['name' => '7.1 Surround Headset',      'category' => 'Audio',        'price' => 2899,  'stock' => 0,  'icon' => '🎧'],
    ['name' => '27" 165Hz Gaming Monitor',  'category' => 'Monitors',     'price' => 11999, 'stock' => 7,  'icon' => '🖥️'],
    ['name' => 'Wireless Controller',       'category' => 'Controllers',  'price' => 3299,  'stock' => 15, 'icon' => '🎮'],
    ['name' => 'Extended Mouse Pad XL',     'category' => 'Accessories',  'price' => 599,   'stock' => 25, 'icon' => '🟪'],
    ['name' => '1080p Streaming Webcam',    'category' => 'Streaming',    'price' => 2499,  'stock' => 2,  'icon' => '📷'],
    ['name' => 'Ergonomic Gaming Chair',    'category' => 'Furniture',    'price' => 8999,  'stock' => 3,  'icon' => '💺'],
];

// ---------- Custom functions ----------

// 1) Formatting function: 1250 -> "₱1,250.00"
function formatPrice($amount)
{
    return '₱' . number_format($amount, 2);
}

// 2) Summary function: catalog metrics shown at the top of the page
function getInventorySummary($items)
{
    $totalUnits = 0;
    $totalValue = 0;
    $outOfStock = 0;

    foreach ($items as $item) {
        $totalUnits += $item['stock'];
        $totalValue += $item['price'] * $item['stock'];
        if ($item['stock'] === 0) {
            $outOfStock++;
        }
    }

    return [
        'products'   => count($items),
        'units'      => $totalUnits,
        'value'      => $totalValue,
        'outOfStock' => $outOfStock,
    ];
}

// 3) Small helper: escape text before printing it into HTML
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// ---------- Prepare data for the view ----------
$summary    = getInventorySummary($products);
$categories = array_values(array_unique(array_column($products, 'category')));

// Optional filter from the URL: index.php?category=Mice (only known categories are accepted)
$selected = 'All';
if (isset($_GET['category']) && in_array($_GET['category'], $categories, true)) {
    $selected = $_GET['category'];
}

$visible = $products;
if ($selected !== 'All') {
    $visible = array_filter($products, function ($item) use ($selected) {
        return $item['category'] === $selected;
    });
}

// ---------- Output ----------
require 'header.php';
?>

<section class="mb-10">
  <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Gaming Gear Catalog</h1>
  <p class="mt-2 text-slate-400">Live inventory, rendered on the server with PHP.</p>

  <dl class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
      <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Products</dt>
      <dd class="mt-1 text-2xl font-bold"><?= e($summary['products']) ?></dd>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
      <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Units in stock</dt>
      <dd class="mt-1 text-2xl font-bold"><?= e($summary['units']) ?></dd>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
      <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Inventory value</dt>
      <dd class="mt-1 text-2xl font-bold text-violet-300"><?= e(formatPrice($summary['value'])) ?></dd>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
      <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Out of stock</dt>
      <dd class="mt-1 text-2xl font-bold text-red-300"><?= e($summary['outOfStock']) ?></dd>
    </div>
  </dl>
</section>

<nav class="mb-8 flex flex-wrap gap-2" aria-label="Filter by category">
  <a href="index.php"
     class="rounded-full px-4 py-1.5 text-sm font-medium <?= $selected === 'All' ? 'bg-violet-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' ?>">All</a>
  <?php foreach ($categories as $category): ?>
    <a href="index.php?category=<?= urlencode($category) ?>"
       class="rounded-full px-4 py-1.5 text-sm font-medium <?= $selected === $category ? 'bg-violet-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' ?>"><?= e($category) ?></a>
  <?php endforeach; ?>
</nav>

<section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
  <?php foreach ($visible as $item): ?>
    <?php
    // Availability badge: if / elseif / else on the stock count
    if ($item['stock'] === 0) {
        $badgeText  = 'Out of Stock';
        $badgeClass = 'bg-red-500/15 text-red-300 ring-red-500/40';
    } elseif ($item['stock'] <= 5) {
        $badgeText  = 'Low Stock';
        $badgeClass = 'bg-amber-500/15 text-amber-300 ring-amber-500/40';
    } else {
        $badgeText  = 'In Stock';
        $badgeClass = 'bg-emerald-500/15 text-emerald-300 ring-emerald-500/40';
    }
    ?>
    <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 transition hover:-translate-y-1 hover:border-violet-500/60">
      <div class="grid h-32 place-items-center bg-gradient-to-br from-slate-800 to-slate-900 text-5xl" aria-hidden="true">
        <?= $item['icon'] ?>
      </div>
      <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-3">
          <p class="text-xs font-semibold uppercase tracking-wide text-slate-400"><?= e($item['category']) ?></p>
          <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 <?= $badgeClass ?>"><?= $badgeText ?></span>
        </div>
        <h2 class="mt-2 text-lg font-semibold"><?= e($item['name']) ?></h2>
        <div class="mt-auto flex items-end justify-between pt-5">
          <p class="text-2xl font-bold text-violet-300"><?= e(formatPrice($item['price'])) ?></p>
          <p class="text-sm text-slate-400"><?= e($item['stock']) ?> left</p>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<?php require 'footer.php'; ?>
