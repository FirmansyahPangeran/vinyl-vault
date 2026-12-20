<?php
include 'db.php';
$genreFilter = isset($_GET['genre']) ? $_GET['genre'] : '';
if ($genreFilter) {
    $stmt = $conn->prepare("SELECT * FROM albums WHERE genre = ? ORDER BY id DESC");
    $stmt->bind_param("s", $genreFilter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM albums ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>VinylVault — Katalog & Review Album</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#11100e] text-[#f5f3ee] min-h-screen font-sans">
    <nav class="border-b border-amber-500/30 bg-[#181613] px-6 py-4 flex justify-between items-center">
        <a href="index.php" class="text-2xl font-bold tracking-wider">
            <span class="text-amber-500">Vinyl</span><span class="text-white">Vault</span>
        </a>
        <a href="add.php" class="bg-amber-500 hover:bg-amber-600 text-black px-4 py-2 rounded font-semibold transition">
            + Tambah Album
        </a>
    </nav>

    <div class="max-w-6xl mx-auto px-6 py-10">
        <h1 class="text-4xl font-bold mb-2">Rak Piringan Hitam & Review Album</h1>
        <p class="text-stone-400 mb-6">Arsip pribadi katalog album, tracklist, rating, dan catatan mendengarkan.</p>

        <div class="flex flex-wrap gap-3 mb-8">
            <a href="index.php" class="px-4 py-1.5 rounded-full border <?= !$genreFilter ? 'bg-amber-500 border-amber-500 text-black font-semibold' : 'border-stone-700 text-stone-300 hover:border-amber-500' ?>">Semua</a>
            <a href="index.php?genre=R%26B+%2F+Soul" class="px-4 py-1.5 rounded-full border <?= $genreFilter == 'R&B / Soul' ? 'bg-amber-500 border-amber-500 text-black font-semibold' : 'border-stone-700 text-stone-300 hover:border-amber-500' ?>">R&B / Soul</a>
            <a href="index.php?genre=Alternative+Rock" class="px-4 py-1.5 rounded-full border <?= $genreFilter == 'Alternative Rock' ? 'bg-amber-500 border-amber-500 text-black font-semibold' : 'border-stone-700 text-stone-300 hover:border-amber-500' ?>">Alt Rock</a>
            <a href="index.php?genre=Electronic+%2F+Disco" class="px-4 py-1.5 rounded-full border <?= $genreFilter == 'Electronic / Disco' ? 'bg-amber-500 border-amber-500 text-black font-semibold' : 'border-stone-700 text-stone-300 hover:border-amber-500' ?>">Electronic</a>
            <a href="index.php?genre=Pop+%2F+Indie" class="px-4 py-1.5 rounded-full border <?= $genreFilter == 'Pop / Indie' ? 'bg-amber-500 border-amber-500 text-black font-semibold' : 'border-stone-700 text-stone-300 hover:border-amber-500' ?>">Pop / Indie</a>
            <a href="index.php?genre=Hip-Hop" class="px-4 py-1.5 rounded-full border <?= $genreFilter == 'Hip-Hop' ? 'bg-amber-500 border-amber-500 text-black font-semibold' : 'border-stone-700 text-stone-300 hover:border-amber-500' ?>">Hip-Hop</a>
            <a href="index.php?genre=Jazz" class="px-4 py-1.5 rounded-full border <?= $genreFilter == 'Jazz' ? 'bg-amber-500 border-amber-500 text-black font-semibold' : 'border-stone-700 text-stone-300 hover:border-amber-500' ?>">Jazz</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="bg-[#1c1a16] border border-stone-800 hover:border-amber-500 rounded-lg overflow-hidden transition flex flex-col">
                <div class="h-60 bg-black overflow-hidden">
                    <img src="assets/covers/<?= htmlspecialchars($row['cover_file']) ?>" alt="<?= htmlspecialchars($row['title']) ?>"
                         class="w-full h-full object-cover"
                         onerror="this.src='https://via.placeholder.com/400x400/1c1a16/f59e0b?text=VinylVault'">
                </div>
                <div class="p-5 flex flex-col flex-grow">
                    <div class="flex justify-between items-center text-xs mb-1">
                        <span class="uppercase tracking-widest text-amber-500 font-semibold"><?= htmlspecialchars($row['genre']) ?></span>
                        <span class="text-stone-400"><?= htmlspecialchars($row['release_year']) ?></span>
                    </div>
                    <h2 class="text-xl font-bold text-white"><?= htmlspecialchars($row['title']) ?></h2>
                    <p class="text-sm text-stone-400 mb-2"><?= htmlspecialchars($row['artist']) ?></p>
                    <p class="text-amber-400 text-sm mb-3"><?= str_repeat('★', intval($row['rating'])) . str_repeat('☆', max(0, 5 - intval($row['rating']))) ?></p>
                    <p class="text-sm text-stone-300 mb-4 flex-grow line-clamp-3"><?= htmlspecialchars($row['review']) ?></p>
                    <div class="flex justify-between items-center pt-3 border-t border-stone-800">
                        <a href="detail.php?id=<?= $row['id'] ?>" class="text-amber-500 hover:text-amber-400 font-semibold text-sm">Lihat Detail →</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus album ini dari rak?')" class="text-stone-500 hover:text-red-500 text-xs">Hapus</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>