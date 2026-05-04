<?php
declare(strict_types=1);

require_once __DIR__ . '/config/functions.php';

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Brog | Feed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars(app_url('css/app.css'), ENT_QUOTES); ?>" />
</head>
<body class="min-h-screen" data-base-url="<?php echo htmlspecialchars(app_url(), ENT_QUOTES); ?>">
    <header class="border-b border-slate-200/60 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Brog Feed</p>
                <h1 class="heading text-2xl">Latest Posts</h1>
                <p class="text-sm text-slate-500">Discover what the community is shipping today.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-sm">
                <?php if ($user): ?>
                    <span class="rounded-full bg-slate-100 px-4 py-2 text-slate-600">Hi, <?php echo htmlspecialchars($user['name'] ?? 'User', ENT_QUOTES); ?></span>
                    <a class="rounded-full border border-slate-200 bg-white px-4 py-2 text-slate-600 hover:border-slate-300" href="<?php echo htmlspecialchars(app_url('user/create-post.php'), ENT_QUOTES); ?>">Create Post</a>
                    <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                        <a class="rounded-full border border-slate-200 bg-white px-4 py-2 text-slate-600 hover:border-slate-300" href="<?php echo htmlspecialchars(app_url('Admin/dashboard.php'), ENT_QUOTES); ?>">Admin</a>
                    <?php endif; ?>
                    <a id="logout-btn" class="rounded-full bg-slate-900 px-4 py-2 text-white" href="<?php echo htmlspecialchars(app_url('user/logout.php'), ENT_QUOTES); ?>">Logout</a>
                <?php else: ?>
                    <a class="rounded-full border border-slate-200 bg-white px-4 py-2 text-slate-600 hover:border-slate-300" href="<?php echo htmlspecialchars(app_url('login.php'), ENT_QUOTES); ?>">Login</a>
                    <a class="rounded-full bg-slate-900 px-4 py-2 text-white" href="<?php echo htmlspecialchars(app_url('register.php'), ENT_QUOTES); ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">
        <div id="feed-message" class="mb-6 hidden rounded-lg px-3 py-2 text-sm"></div>
        <div id="posts" class="grid gap-6 md:grid-cols-2"></div>
    </main>

    <script src="<?php echo htmlspecialchars(app_url('js/app.js'), ENT_QUOTES); ?>" defer></script>
    <script src="<?php echo htmlspecialchars(app_url('js/feed.js'), ENT_QUOTES); ?>" defer></script>
</body>
</html>
