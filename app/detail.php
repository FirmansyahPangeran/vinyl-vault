<?php
include 'db.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM albums WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) die("Album tidak ditemukan.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($row['title']) ?> — VinylVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#11100e] text-[#f5f3ee] min-h-screen font-sans">
    <nav class="border-b border-amber-500/30 bg-[#181613] px-6 py-4">
        <a href="index.php" class="text-amber-500 hover:text-white font-semibold">← Kembali ke Rak</a>
    </nav>
    <div class="max-w-4xl mx-auto px-6 py-10">
        <div class="bg-[#1c1a16] border border-amber-500/30 rounded-lg overflow-hidden md:flex">
            <img src="assets/covers/<?= htmlspecialchars($row['cover_file']) ?>" alt="<?= htmlspecialchars($row['title']) ?>"
                 class="w-full md:w-80 h-80 md:h-auto object-cover"
                 onerror="this.src='https://via.placeholder.com/400x400/1c1a16/f59e0b?text=VinylVault'">
            <div class="p-8 flex-grow">
                <span class="text-xs uppercase tracking-widest text-amber-500 font-bold"><?= htmlspecialchars($row['genre']) ?> • <?= htmlspecialchars($row['release_year']) ?></span>
                <h1 class="text-3xl font-bold text-white mt-1"><?= htmlspecialchars($row['title']) ?></h1>
                <p class="text-stone-400 text-lg mb-3"><?= htmlspecialchars($row['artist']) ?></p>
                <p class="text-amber-400 text-xl mb-5"><?= str_repeat('★', intval($row['rating'])) . str_repeat('☆', max(0, 5 - intval($row['rating']))) ?></p>

                <?php if ($row['fav_track']): ?>
                <div class="bg-[#11100e] border-l-4 border-amber-500 px-4 py-2 mb-5 text-sm">
                    <span class="text-stone-400">Lagu Favorit:</span> <span class="text-white font-semibold"><?= htmlspecialchars($row['fav_track']) ?></span>
                </div>
                <?php endif; ?>

                <h2 class="text-sm uppercase tracking-wider font-bold text-amber-500 mb-2">Review & Kesan</h2>
                <p class="text-stone-200 leading-relaxed mb-6"><?= nl2br(htmlspecialchars($row['review'])) ?></p>

                <?php if ($row['tracklist']): ?>
                <h2 class="text-sm uppercase tracking-wider font-bold text-amber-500 mb-2">Tracklist Pilihan</h2>
                <p class="text-stone-300 text-sm whitespace-pre-line leading-relaxed"><?= htmlspecialchars(str_replace('\n', "\n", $row['tracklist'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>