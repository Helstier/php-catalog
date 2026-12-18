<?php
// Shared layout (top of every page). index.php sets $pageTitle before requiring this file.
$pageTitle = isset($pageTitle) ? $pageTitle : 'Gaming Shop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-100 antialiased">

  <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
      <a href="index.php" class="flex items-center gap-3">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-violet-500 to-fuchsia-600 text-lg font-extrabold">P</span>
        <span class="text-lg font-bold tracking-tight">Pixel Forge <span class="text-violet-400">Gaming Shop</span></span>
      </a>
      <p class="hidden text-sm text-slate-400 sm:block">Gear up. Level up.</p>
    </div>
  </header>

  <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
