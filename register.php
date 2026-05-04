<?php
declare(strict_types=1);

require_once __DIR__ . '/config/functions.php';

if (current_user()) {
    header('Location: ' . app_url('index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Name, email, and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $hash = email_hash($email);
        $stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email_hash = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $hash);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result && mysqli_fetch_assoc($result)) {
            $error = 'Email already registered.';
        } else {
            $encrypted = encrypt_value($email);
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $role = 'USER';

            $stmt = mysqli_prepare(
                $conn,
                'INSERT INTO users (name, email_encrypted, email_hash, password_hash, role) VALUES (?, ?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param($stmt, 'sssss', $name, $encrypted, $hash, $passwordHash, $role);

            if (!mysqli_stmt_execute($stmt)) {
                $error = 'Unable to create account.';
            } else {
                header('Location: ' . app_url('login.php?registered=1'));
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Brog | Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo htmlspecialchars(app_url('css/app.css'), ENT_QUOTES); ?>" />
</head>
<body class="min-h-screen" data-base-url="<?php echo htmlspecialchars(app_url(), ENT_QUOTES); ?>">
  <main class="flex min-h-screen items-center justify-center px-6 py-12">
    <div class="surface w-full max-w-2xl rounded-3xl p-10">
      <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Join Brog</p>
      <h1 class="heading mt-3 text-3xl">Create your account</h1>
      <p class="mt-2 text-sm text-slate-500">Start publishing and managing your posts.</p>

      <?php if ($error !== ''): ?>
        <div class="mt-6 rounded-lg bg-rose-100 px-3 py-2 text-sm text-rose-700"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
      <?php endif; ?>

      <form class="mt-6 space-y-4" method="POST">
        <div>
          <label class="text-sm text-slate-500">Name</label>
          <input data-autofocus name="name" type="text" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required />
        </div>
        <div>
          <label class="text-sm text-slate-500">Email</label>
          <input name="email" type="email" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required />
        </div>
        <div>
          <label class="text-sm text-slate-500">Password</label>
          <input name="password" type="password" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900" required />
        </div>
        <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 font-semibold text-white hover:bg-slate-800">Create account</button>
      </form>

      <p class="mt-6 text-sm text-slate-500">
        Already have an account?
        <a class="font-semibold text-slate-900" href="<?php echo htmlspecialchars(app_url('login.php'), ENT_QUOTES); ?>">Sign in</a>
      </p>
    </div>
  </main>

  <script src="<?php echo htmlspecialchars(app_url('js/auth.js'), ENT_QUOTES); ?>" defer></script>
</body>
</html>
