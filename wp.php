<?php
require 'db.php';

// definisi kriteria & bobot w'
$criteria = [
    'kecepatan'     => ['kode' => 'C1', 'nama' => 'Kecepatan',     'type' => 'benefit', 'w_prime' => 4],
    'bandwidth'     => ['kode' => 'C2', 'nama' => 'Bandwidth',     'type' => 'benefit', 'w_prime' => 4],
    'keamanan'      => ['kode' => 'C3', 'nama' => 'Keamanan',      'type' => 'benefit', 'w_prime' => 4],
    'harga'         => ['kode' => 'C4', 'nama' => 'Harga',         'type' => 'cost',    'w_prime' => 4],
    'jenis_layanan' => ['kode' => 'C5', 'nama' => 'Jenis Layanan', 'type' => 'benefit', 'w_prime' => 4],
];

// normalisasi bobot
$totalWPrime = array_sum(array_column($criteria, 'w_prime'));

foreach ($criteria as $key => $c) {
    $w = $c['w_prime'] / $totalWPrime;  // sama seperti $B$1, $C$1, dst di Excel

    // simpan bobot dinormalisasi
    $criteria[$key]['w'] = $w;

    // tentukan pangkat sesuai rumus Excel: benefit = +w, cost = -w
    $type = strtolower($c['type']);

    if ($type === 'benefit') {
        $criteria[$key]['exp'] = +$w;
    } else {
        $criteria[$key]['exp'] = -$w;
    }
}

// ambil data provider
$providers = $pdo->query("SELECT * FROM providers ORDER BY id ASC")->fetchAll();

// hitung WP
$results = [];
$sumS = 0;

foreach ($providers as $p) {
    $S = 1;

    foreach ($criteria as $field => $c) {
        $nilai = (float)$p[$field];    // nilai 1–5
        $exp   = $c['exp'];            // benefit = +w, cost = -w

        // persis seperti rumus PRODUCT() pada Excel
        $S *= pow($nilai, $exp);
    }

    $results[] = [
        'provider' => $p,
        'S' => $S,
        'V' => 0,
    ];

    $sumS += $S;
}

if ($sumS > 0) {
    foreach ($results as $i => $r) {
        $results[$i]['V'] = $r['S'] / $sumS;   // sesuai rumus Excel: G5 / SUM(G5:G49)
    }
}

// ranking (descending V)
usort($results, function ($a, $b) {
    return $b['V'] <=> $a['V'];
});

require 'header.php';
?>

<h1 class="text-2xl font-semibold mb-4">Perhitungan Weighted Product (WP)</h1>

<!-- Tabel Bobot -->
<div class="bg-white rounded-lg shadow p-4 mb-6 overflow-x-auto">
    <h2 class="font-semibold mb-3">Kriteria dan Bobot</h2>
    <table class="min-w-full text-sm border">
        <thead class="bg-slate-100">
        <tr>
            <th class="border px-2 py-1">Kode</th>
            <th class="border px-2 py-1">Kriteria</th>
            <th class="border px-2 py-1">Tipe</th>
            <th class="border px-2 py-1">Bobot w'</th>
            <th class="border px-2 py-1">Bobot w (dinormalisasi)</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($criteria as $c): ?>
            <tr>
                <td class="border px-2 py-1 text-center"><?php echo $c['kode']; ?></td>
                <td class="border px-2 py-1"><?php echo $c['nama']; ?></td>
                <td class="border px-2 py-1 text-center"><?php echo ucfirst($c['type']); ?></td>
                <td class="border px-2 py-1 text-center"><?php echo $c['w_prime']; ?></td>
                <td class="border px-2 py-1 text-center">
                    <?php echo number_format($c['w'], 2); ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Tabel Ranking -->
<div class="bg-white rounded-lg shadow p-4 overflow-x-auto">
    <div class="flex justify-between items-center mb-3">
        <h2 class="font-semibold">Hasil Perankingan Provider (V)</h2>
        <p class="text-xs text-slate-500">Nilai V terbesar = ranking terbaik.</p>
    </div>

    <?php if (!$results): ?>
        <p class="text-sm text-slate-500">Belum ada data provider. Silakan tambah data di menu "Data Provider".</p>
    <?php else: ?>
        <table class="min-w-full text-sm border">
            <thead class="bg-slate-100">
            <tr>
                <th class="border px-2 py-1">Rank</th>
                <th class="border px-2 py-1">Nama Provider</th>
                <th class="border px-2 py-1">Kec</th>
                <th class="border px-2 py-1">BW</th>
                <th class="border px-2 py-1">Keam</th>
                <th class="border px-2 py-1">Harga</th>
                <th class="border px-2 py-1">Jenis Layanan</th>
                <th class="border px-2 py-1">S</th>
                <th class="border px-2 py-1">V</th>
            </tr>
            </thead>
            <tbody>
            <?php $rank = 1; foreach ($results as $r): ?>
                <?php $p = $r['provider']; ?>
                <tr>
                    <td class="border px-2 py-1 text-center font-semibold"><?php echo $rank++; ?></td>
                    <td class="border px-2 py-1"><?php echo htmlspecialchars($p['name']); ?></td>
                    <td class="border px-2 py-1 text-center"><?php echo $p['kecepatan']; ?></td>
                    <td class="border px-2 py-1 text-center"><?php echo $p['bandwidth']; ?></td>
                    <td class="border px-2 py-1 text-center"><?php echo $p['keamanan']; ?></td>
                    <td class="border px-2 py-1 text-center"><?php echo $p['harga']; ?></td>
                    <td class="border px-2 py-1 text-center"><?php echo $p['jenis_layanan']; ?></td>
                    <td class="border px-2 py-1 text-center"><?php echo number_format($r['S'], 4); ?></td>
                    <td class="border px-2 py-1 text-center font-semibold text-emerald-700">
                        <?php echo number_format($r['V'], 4); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
