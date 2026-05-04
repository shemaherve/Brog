<?php
declare(strict_types=1);

require_once __DIR__ . '/config/functions.php';

if (current_user()) {
    header('Location: ' . app_url('index.php'));
    exit;
}

$error = '';
$registered = isset($_GET['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        $hash = email_hash($email);
        $stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE email_hash = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $hash);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $userRow = $result ? mysqli_fetch_assoc($result) : null;

        if (!$userRow || !password_verify($password, $userRow['password_hash'])) {
            $error = 'Invalid credentials.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $userRow['id'],
                'name' => $userRow['name'],
                'email' => decrypt_value($userRow['email_encrypted']) ?? '',
                'role' => $userRow['role'],
            ];

            $redirect = $userRow['role'] === 'ADMIN'
                ? app_url('Admin/dashboard.php')
                : app_url('index.php');
            header('Location: ' . $redirect);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Brog | Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo htmlspecialchars(app_url('css/app.css'), ENT_QUOTES); ?>" />
</head>
<body class="min-h-screen" data-base-url="<?php echo htmlspecialchars(app_url(), ENT_QUOTES); ?>">
  <main class="flex min-h-screen items-center justify-center px-6 py-12">
    <div class="surface w-full max-w-2xl rounded-3xl p-10">
      <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Welcome back</p>
      <h1 class="heading mt-3 text-3xl">Sign in to Brog</h1>
      <p class="mt-2 text-sm text-slate-500">Access your dashboard and publish new posts.</p>

      <?php if ($registered): ?>
        <div class="mt-6 rounded-lg bg-emerald-100 px-3 py-2 text-sm text-emerald-700">Account created. Please log in.</div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div class="mt-6 rounded-lg bg-rose-100 px-3 py-2 text-sm text-rose-700"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
      <?php endif; ?>

      <form class="mt-6 space-y-4" method="POST">
        <div>
          <label class="text-sm text-slate-500">Email</label>
          <input data-autofocus name="email" type="email" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required />
        </div>
        <div>
          <label class="text-sm text-slate-500">Password</label>
          <input name="password" type="password" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required />
        </div>
        <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 font-semibold text-white hover:bg-slate-800">Sign In</button>
      </form>

      <p class="mt-6 text-sm text-slate-500">
        New here?
        <a class="font-semibold text-slate-900" href="<?php echo htmlspecialchars(app_url('register.php'), ENT_QUOTES); ?>">Create an account</a>
      </p>
    </div>
  </main>

  <script src="<?php echo htmlspecialchars(app_url('js/auth.js'), ENT_QUOTES); ?>" defer></script>
</body>
</html>
