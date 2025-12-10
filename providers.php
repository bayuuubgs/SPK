<?php
require 'db.php';

// tambah / update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id            = $_POST['id'] ?? null;
    $name          = $_POST['name'] ?? '';
    $kecepatan     = (int)($_POST['kecepatan'] ?? 1);
    $bandwidth     = (int)($_POST['bandwidth'] ?? 1);
    $keamanan      = (int)($_POST['keamanan'] ?? 1);
    $harga         = (int)($_POST['harga'] ?? 1);
    $jenis_layanan = (int)($_POST['jenis_layanan'] ?? 1);

    if ($id) {
        // update
        $sql = "UPDATE providers SET 
                    name=?, kecepatan=?, bandwidth=?, keamanan=?, harga=?, jenis_layanan=?
                WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $kecepatan, $bandwidth, $keamanan, $harga, $jenis_layanan, $id]);
    } else {
        // insert
        $sql = "INSERT INTO providers (name, kecepatan, bandwidth, keamanan, harga, jenis_layanan)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $kecepatan, $bandwidth, $keamanan, $harga, $jenis_layanan]);
    }

    header('Location: providers.php');
    exit;
}

// hapus
if (isset($_GET['delete'])) {
    $id   = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM providers WHERE id=?");
    $stmt->execute([$id]);
    header('Location: providers.php');
    exit;
}

// data untuk form edit
$editProvider = null;
if (isset($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM providers WHERE id=?");
    $stmt->execute([$id]);
    $editProvider = $stmt->fetch();
}

// ambil semua provider
$providers = $pdo->query("SELECT * FROM providers ORDER BY id ASC")->fetchAll();

require 'header.php';
?>

<h1 class="text-2xl font-semibold mb-4">Data Provider Internet</h1>

<div class="grid md:grid-cols-2 gap-6">
    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="font-semibold mb-3 text-lg">
            <?php echo $editProvider ? 'Edit Provider' : 'Tambah Provider Baru'; ?>
        </h2>

        <form method="post" class="space-y-3">
            <?php if ($editProvider): ?>
                <input type="hidden" name="id" value="<?php echo $editProvider['id']; ?>">
            <?php endif; ?>

            <div>
                <label class="block text-sm mb-1">Nama Provider</label>
                <input type="text" name="name" required
                       value="<?php echo htmlspecialchars($editProvider['name'] ?? ''); ?>"
                       class="w-full border rounded-md px-3 py-2 text-sm">
            </div>

            <?php
            // helper untuk select 1–5
            function renderSelect($name, $current)
            {
                echo '<select name="'.$name.'" class="w-full border rounded-md px-3 py-2 text-sm">';
                for ($i = 1; $i <= 5; $i++) {
                    $sel = ($i == $current) ? 'selected' : '';
                    echo "<option value='$i' $sel>$i</option>";
                }
                echo '</select>';
            }

            $kp = $editProvider['kecepatan'] ?? 3;
            $bw = $editProvider['bandwidth'] ?? 3;
            $km = $editProvider['keamanan'] ?? 3;
            $hg = $editProvider['harga'] ?? 3;
            $jl = $editProvider['jenis_layanan'] ?? 3;
            ?>

            <div>
                <label class="block text-sm mb-1">Kecepatan (1-5)</label>
                <?php renderSelect('kecepatan', $kp); ?>
            </div>

            <div>
                <label class="block text-sm mb-1">Bandwidth (1-5)</label>
                <?php renderSelect('bandwidth', $bw); ?>
            </div>

            <div>
                <label class="block text-sm mb-1">Keamanan (1-5)</label>
                <?php renderSelect('keamanan', $km); ?>
            </div>

            <div>
                <label class="block text-sm mb-1">Harga (1-5)</label>
                <?php renderSelect('harga', $hg); ?>
                <p class="text-xs text-slate-500 mt-1">Skala 1 = sangat mahal, 5 = sangat murah (Cost).</p>
            </div>

            <div>
                <label class="block text-sm mb-1">Jenis Layanan (1-5)</label>
                <?php renderSelect('jenis_layanan', $jl); ?>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">
                    Simpan
                </button>
                <?php if ($editProvider): ?>
                    <a href="providers.php"
                       class="ml-2 text-sm text-slate-500 hover:underline">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-lg shadow p-4 overflow-x-auto">
        <h2 class="font-semibold mb-3 text-lg">Daftar Provider</h2>
        <table class="min-w-full text-sm border">
            <thead class="bg-slate-100">
            <tr>
                <th class="border px-2 py-1">No</th>
                <th class="border px-2 py-1">Nama</th>
                <th class="border px-2 py-1">Kec</th>
                <th class="border px-2 py-1">BW</th>
                <th class="border px-2 py-1">Keam</th>
                <th class="border px-2 py-1">Harga</th>
                <th class="border px-2 py-1">Jenis Layanan</th>
                <th class="border px-2 py-1">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$providers): ?>
                <tr>
                    <td colspan="8" class="border px-2 py-2 text-center text-slate-500">
                        Belum ada data provider.
                    </td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($providers as $p): ?>
                    <tr>
                        <td class="border px-2 py-1 text-center"><?php echo $no++; ?></td>
                        <td class="border px-2 py-1"><?php echo htmlspecialchars($p['name']); ?></td>
                        <td class="border px-2 py-1 text-center"><?php echo $p['kecepatan']; ?></td>
                        <td class="border px-2 py-1 text-center"><?php echo $p['bandwidth']; ?></td>
                        <td class="border px-2 py-1 text-center"><?php echo $p['keamanan']; ?></td>
                        <td class="border px-2 py-1 text-center"><?php echo $p['harga']; ?></td>
                        <td class="border px-2 py-1 text-center"><?php echo $p['jenis_layanan']; ?></td>
                        <td class="border px-2 py-1 text-center space-x-1">
                            <a href="providers.php?edit=<?php echo $p['id']; ?>"
                               class="text-xs text-sky-600 hover:underline">Edit</a>
                            <a href="providers.php?delete=<?php echo $p['id']; ?>"
                               onclick="return confirm('Yakin ingin menghapus?');"
                               class="text-xs text-red-600 hover:underline">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>
