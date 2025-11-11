<?php
// index.php - Portal Praktikum Keamanan Web (Dynamic) dengan tema warna baru

$root = __DIR__;
$exclude = ['.', '..', 'index.php', '.git', 'node_modules', 'assets'];

$meta = [
    'upload-vul' => ['title'=>'Upload Vulnerability','desc'=>'Praktikum keamanan untuk fitur upload file.'],
    'broken-access-control' => ['title'=>'Broken Access Control','desc'=>'Praktik perlindungan hak akses antar pengguna.'],
    'sqlinjection' => ['title'=>'SQL Injection','desc'=>'Praktik serangan SQL Injection sederhana.'],
    'xss' => ['title'=>'XSS (Cross-Site Scripting)','desc'=>'Latihan serangan XSS dan langkah-langkah mitigasinya.','entry'=>'login.php'],
];

$items = [];
foreach (scandir($root) as $entry) {
    if (in_array($entry, $exclude)) continue;
    if (is_dir($root . DIRECTORY_SEPARATOR . $entry)) $items[] = $entry;
}
sort($items, SORT_NATURAL | SORT_FLAG_CASE);

function build_href($folder, $meta_item = []) {
    if (!empty($meta_item['entry'])) return htmlspecialchars($folder . '/' . ltrim($meta_item['entry'],'/'));
    return htmlspecialchars($folder . '/');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UTS Portal Keamanan Web</title>

  <style>
    :root {
      --bg: #f8fafc;
      --card-bg: #ffffff;
      --accent: #2563eb; /* biru cerah */
      --accent-hover: #1e40af;
      --text: #0f172a;
      --muted: #475569;
      --border: #e2e8f0;
    }

    body {
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto;
      background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 100%);
      color: var(--text);
    }

    .header {
      text-align: center;
      background: linear-gradient(90deg, var(--accent), #38bdf8);
      color: #fff;
      padding: 2rem 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    .subheader {
      margin: 0.3rem 0;
      font-weight: 400;
      opacity: 0.9;
    }

    .main-container {
      max-width: 1000px;
      margin: 2rem auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      padding: 0 1rem;
    }

    .card {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      padding: 1.5rem;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .card h3 {
      margin-top: 0;
      color: var(--accent);
    }

    .card p {
      color: var(--muted);
      font-size: 0.9rem;
      line-height: 1.4;
    }

    .btn {
      display: inline-block;
      margin-top: 0.5rem;
      background: var(--accent);
      color: #fff;
      padding: 0.5rem 1rem;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      transition: background 0.2s ease;
    }

    .btn:hover {
      background: var(--accent-hover);
    }

    .site-footer {
      text-align: center;
      padding: 1.5rem;
      font-size: 0.9rem;
      color: var(--muted);
      border-top: 1px solid var(--border);
      margin-top: 2rem;
    }
  </style>
</head>
<body>

  <header class="header">
    <h1>Portal UTS Keamanan Data</h1>
    <p class="subheader">Kumpulan UTS keamanan Data aplikasi web berbasis PHP.</p>
    <p class="subheader">Muhammad Nashir ( C2C023139 )</p>
  </header>

  <main class="main-container">
    <?php if(count($items) === 0): ?>
      <div class="notice">Tidak ada folder praktikum ditemukan.</div>
    <?php endif; ?>

    <?php foreach($items as $folder):
        $defaultTitle = ucwords(str_replace(['-','_'],' ',$folder));
        $title = $meta[$folder]['title'] ?? $defaultTitle;
        $desc  = $meta[$folder]['desc']  ?? 'Buka praktikum ' . $title . '.';
        $href  = build_href($folder, $meta[$folder] ?? []);
    ?>
      <article class="card">
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($desc) ?></p>
        <a class="btn" href="<?= $href ?>">Buka Praktikum</a>
      </article>
    <?php endforeach; ?>
  </main>

  <footer class="site-footer">
    &copy; <?= date('Y') ?> Portal UTS Keamanan Data — Praktikum Keamanan Data
  </footer>

</body>
</html>