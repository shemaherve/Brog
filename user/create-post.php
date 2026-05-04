<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/functions.php';

require_login();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Brog | Create Post</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo htmlspecialchars(app_url('css/app.css'), ENT_QUOTES); ?>" />
</head>
<body class="min-h-screen" data-base-url="<?php echo htmlspecialchars(app_url(), ENT_QUOTES); ?>">
  <header class="border-b border-slate-200/60 bg-white/80 backdrop-blur">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
      <div>
        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Brog Studio</p>
        <h1 class="heading text-2xl">Create a Post</h1>
        <p class="text-sm text-slate-500">Publish new stories with files and categories.</p>
      </div>
      <div class="flex items-center gap-3 text-sm">
        <a class="rounded-full border border-slate-200 bg-white px-4 py-2 text-slate-600 hover:border-slate-300" href="<?php echo htmlspecialchars(app_url('index.php'), ENT_QUOTES); ?>">Feed</a>
        <a class="rounded-full bg-slate-900 px-4 py-2 text-white" href="<?php echo htmlspecialchars(app_url('user/logout.php'), ENT_QUOTES); ?>">Logout</a>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-3xl px-6 py-10">
    <div id="post-message" class="mb-6 hidden rounded-lg px-3 py-2 text-sm"></div>
    <form id="post-form" class="surface space-y-5 rounded-3xl p-8" enctype="multipart/form-data">
      <div>
        <label class="text-sm text-slate-500">Title</label>
        <input name="title" type="text" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required />
      </div>
      <div>
        <label class="text-sm text-slate-500">Content</label>
        <textarea name="content" rows="6" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required></textarea>
      </div>
      <div>
        <label class="text-sm text-slate-500">Category</label>
        <select id="category_id" name="category_id" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required></select>
      </div>
      <div>
        <label class="text-sm text-slate-500">File Upload (optional)</label>
        <input name="file" type="file" class="mt-1 w-full rounded-xl border border-dashed border-slate-300 bg-white px-4 py-3 text-slate-500" />
      </div>
      <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 font-semibold text-white hover:bg-slate-800">
        Publish Post
      </button>
    </form>
  </main>

  <script src="<?php echo htmlspecialchars(app_url('js/app.js'), ENT_QUOTES); ?>" defer></script>
  <script src="<?php echo htmlspecialchars(app_url('js/create-post.js'), ENT_QUOTES); ?>" defer></script>
</body>
</html>
