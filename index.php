<?php
require 'db.php';
require 'header.php';

// hitung jumlah provider
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM providers");
$totalProviders = $stmt->fetch()['total'] ?? 0;
?>

<h1 class="text-2xl font-semibold mb-4">Dashboard</h1>

<div class="grid md:grid-cols-3 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-slate-500">Jumlah Provider</div>
        <div class="text-3xl font-bold mt-2"><?php echo $totalProviders; ?></div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-slate-500">Metode</div>
        <div class="text-xl font-semibold mt-2">Weighted Product (WP)</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-slate-500">Kriteria</div>
        <ul class="mt-2 text-sm list-disc list-inside">
            <li>Kecepatan (Benefit)</li>
            <li>Bandwidth (Benefit)</li>
            <li>Keamanan (Benefit)</li>
            <li>Harga (Cost)</li>
            <li>Jenis Layanan (Benefit)</li>
        </ul>
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <a href="providers.php" class="inline-flex items-center px-4 py-2 bg-sky-600 text-white rounded-md text-sm hover:bg-sky-700">
        Kelola Data Provider
    </a>
    <a href="wp.php" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">
        Lihat Perhitungan & Ranking WP
    </a>
</div>

<?php require 'footer.php'; ?>
