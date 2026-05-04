<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/functions.php';

require_admin();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Brog | Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="<?php echo htmlspecialchars(app_url('css/app.css'), ENT_QUOTES); ?>" />
  <style>
    .fade-up {
      opacity: 0;
      transform: translateY(12px);
      animation: fadeUp 0.6s ease forwards;
    }
    .stagger > *:nth-child(1) { animation-delay: 0.05s; }
    .stagger > *:nth-child(2) { animation-delay: 0.12s; }
    .stagger > *:nth-child(3) { animation-delay: 0.2s; }
    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body class="min-h-screen" data-base-url="<?php echo htmlspecialchars(app_url(), ENT_QUOTES); ?>">
  <div class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute -top-24 -right-20 h-72 w-72 rounded-full bg-cyan-200/70 blur-3xl"></div>
    <div class="absolute -bottom-20 -left-24 h-72 w-72 rounded-full bg-orange-200/70 blur-3xl"></div>
    <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(15,23,42,0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(15,23,42,0.05)_1px,transparent_1px)] bg-[size:52px_52px]"></div>
  </div>

  <div class="flex min-h-screen">
    <aside class="hidden w-64 flex-col gap-8 bg-slate-900 px-6 py-8 text-slate-100 md:flex">
      <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-cyan-400/20 text-cyan-200">
          <i class="fa-solid fa-wand-magic-sparkles"></i>
        </div>
        <div>
          <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Brog</p>
          <p class="text-lg font-semibold">Admin Studio</p>
        </div>
      </div>

      <nav class="space-y-2 text-sm">
        <a class="flex items-center gap-3 rounded-xl bg-slate-800 px-3 py-2" href="<?php echo htmlspecialchars(app_url('Admin/dashboard.php'), ENT_QUOTES); ?>">
          <i class="fa-solid fa-grid-2"></i>
          Dashboard
        </a>
        <a class="flex items-center gap-3 rounded-xl px-3 py-2 text-slate-300 hover:bg-slate-800/70 hover:text-white" href="<?php echo htmlspecialchars(app_url('index.php'), ENT_QUOTES); ?>">
          <i class="fa-solid fa-newspaper"></i>
          Feed
        </a>
        <a class="flex items-center gap-3 rounded-xl px-3 py-2 text-slate-300 hover:bg-slate-800/70 hover:text-white" href="<?php echo htmlspecialchars(app_url('user/create-post.php'), ENT_QUOTES); ?>">
          <i class="fa-solid fa-pen-nib"></i>
          New Post
        </a>
        <span class="flex items-center gap-3 rounded-xl px-3 py-2 text-slate-300">
          <i class="fa-solid fa-layer-group"></i>
          Categories
        </span>
        <span class="flex items-center gap-3 rounded-xl px-3 py-2 text-slate-300">
          <i class="fa-solid fa-list-check"></i>
          Moderation
        </span>
      </nav>

      <div class="mt-auto rounded-2xl bg-slate-800/70 p-4 text-xs text-slate-300">
        <p class="font-semibold text-white">Admin tips</p>
        <p class="mt-2">Keep the feed focused by removing posts that break guidelines.</p>
        <button class="mt-4 w-full rounded-xl bg-cyan-400 px-3 py-2 text-sm font-semibold text-slate-950">Review queue</button>
      </div>
    </aside>

    <div class="flex-1">
      <header class="sticky top-0 z-10 border-b border-slate-200/60 bg-white/70 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-6 py-5 md:flex-row md:items-center md:justify-between">
          <div>
            <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Admin dashboard</p>
            <h1 class="heading text-2xl">Hello, <?php echo htmlspecialchars($user['name'] ?? 'Admin', ENT_QUOTES); ?></h1>
            <p class="text-sm text-slate-500">Monitor posts, curate categories, and keep the space fresh.</p>
          </div>
          <div class="flex flex-wrap items-center gap-3 text-sm">
            <div class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-slate-500 md:flex">
              <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
              <span>Search posts</span>
            </div>
            <button class="relative rounded-full border border-slate-200 bg-white px-3 py-2 text-slate-500">
              <i class="fa-regular fa-bell"></i>
              <span class="absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full bg-rose-500"></span>
            </button>
            <div class="flex items-center gap-3 rounded-full bg-slate-900 px-3 py-2 text-white">
              <span class="text-xs uppercase tracking-[0.2em] text-slate-300">Hi</span>
              <span class="font-semibold"><?php echo htmlspecialchars($user['name'] ?? 'Admin', ENT_QUOTES); ?></span>
              <div class="flex h-8 w-8 items-center justify-center rounded-full bg-cyan-400 text-slate-900">
                <i class="fa-solid fa-user"></i>
              </div>
            </div>
            <a class="rounded-full border border-slate-200 bg-white px-4 py-2 text-slate-600 hover:border-slate-300" href="<?php echo htmlspecialchars(app_url('index.php'), ENT_QUOTES); ?>">Feed</a>
            <a id="logout-btn" class="rounded-full bg-slate-900 px-4 py-2 text-white" href="<?php echo htmlspecialchars(app_url('user/logout.php'), ENT_QUOTES); ?>">Logout</a>
          </div>
        </div>
      </header>

      <main class="mx-auto max-w-6xl px-6 py-8 space-y-8">
        <div id="admin-message" class="hidden rounded-lg px-3 py-2 text-sm"></div>

        <section class="stagger grid gap-6 lg:grid-cols-3">
          <div class="surface fade-up rounded-3xl p-6">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Posts</p>
            <h2 class="mt-3 text-3xl font-semibold">Live feed</h2>
            <p class="mt-2 text-sm text-slate-500">Review every story before it goes viral.</p>
          </div>
          <div class="surface fade-up rounded-3xl p-6">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Categories</p>
            <h2 class="mt-3 text-3xl font-semibold">Curated</h2>
            <p class="mt-2 text-sm text-slate-500">Keep the taxonomy tight and meaningful.</p>
          </div>
          <div class="surface fade-up rounded-3xl p-6">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Activity</p>
            <h2 class="mt-3 text-3xl font-semibold">Last 24h</h2>
            <p class="mt-2 text-sm text-slate-500">New posts are waiting for your eye.</p>
          </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
          <div class="surface rounded-3xl p-6">
            <div class="flex items-center justify-between">
              <h2 class="heading text-xl">Categories</h2>
              <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-500">Manage tags</span>
            </div>
            <form id="category-form" class="mt-4 flex flex-col gap-3 sm:flex-row">
              <input id="category-name" type="text" class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" placeholder="New category" required />
              <button class="rounded-xl bg-cyan-500 px-4 py-3 font-semibold text-white hover:bg-cyan-400">Add</button>
            </form>
            <div id="categories" class="mt-4 space-y-3"></div>
          </div>

          <div class="surface rounded-3xl p-6">
            <h2 class="heading text-xl">Quick Actions</h2>
            <p class="mt-2 text-sm text-slate-500">A short list of things you can do right now.</p>
            <div class="mt-6 grid gap-3 text-sm text-slate-600">
              <div class="rounded-xl border border-slate-200 bg-white p-4">Delete posts that violate policy.</div>
              <div class="rounded-xl border border-slate-200 bg-white p-4">Curate categories for navigation.</div>
              <div class="rounded-xl border border-slate-200 bg-white p-4">Keep the feed focused and fresh.</div>
            </div>
          </div>
        </section>

        <section class="surface rounded-3xl p-6">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="heading text-xl">Posts</h2>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-500">Moderation queue</span>
          </div>
          <div id="admin-posts" class="mt-4 grid gap-4 md:grid-cols-2"></div>
        </section>
      </main>
    </div>
  </div>

  <script src="<?php echo htmlspecialchars(app_url('js/app.js'), ENT_QUOTES); ?>" defer></script>
  <script src="<?php echo htmlspecialchars(app_url('js/admin.js'), ENT_QUOTES); ?>" defer></script>
</body>
</html>
