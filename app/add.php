<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $artist = $_POST['artist'];
    $genre = $_POST['genre'];
    $year = intval($_POST['release_year']);
    $rating = intval($_POST['rating']);
    $fav = $_POST['fav_track'];
    $review = $_POST['review'];
    $tracklist = $_POST['tracklist'];
    $cover = $_POST['cover_file'] ?: 'default.jpg';

    $stmt = $conn->prepare("INSERT INTO albums (title, artist, genre, release_year, rating, fav_track, review, tracklist, cover_file) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiissss", $title, $artist, $genre, $year, $rating, $fav, $review, $tracklist, $cover);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Album — VinylVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#11100e] text-[#f5f3ee] min-h-screen font-sans">
    <nav class="border-b border-amber-500/30 bg-[#181613] px-6 py-4">
        <a href="index.php" class="text-amber-500 hover:text-white font-semibold">← Kembali</a>
    </nav>
    <div class="max-w-2xl mx-auto px-6 py-10">
        <h1 class="text-3xl font-bold mb-6">Tambah Album ke Rak</h1>
        <form method="POST" class="bg-[#1c1a16] border border-stone-800 p-6 rounded-lg space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-stone-300 mb-1">Judul Album</label>
                    <input type="text" name="title" required class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white">
                </div>
                <div>
                    <label class="block text-sm text-stone-300 mb-1">Artis / Band</label>
                    <input type="text" name="artist" required class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm text-stone-300 mb-1">Genre</label>
                    <select name="genre" required class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white">
                        <option>R&B / Soul</option>
                        <option>Alternative Rock</option>
                        <option>Electronic / Disco</option>
                        <option>Pop / Indie</option>
                        <option>Hip-Hop</option>
                        <option>Jazz</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-stone-300 mb-1">Tahun Rilis</label>
                    <input type="number" name="release_year" placeholder="2024" class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white">
                </div>
                <div>
                    <label class="block text-sm text-stone-300 mb-1">Rating (1–5)</label>
                    <select name="rating" class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white">
                        <option value="5">5 - Masterpiece</option>
                        <option value="4">4 - Bagus Banget</option>
                        <option value="3">3 - Lumayan</option>
                        <option value="2">2 - Kurang</option>
                        <option value="1">1 - Skip</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-stone-300 mb-1">Lagu Favorit</label>
                    <input type="text" name="fav_track" class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white">
                </div>
                <div>
                    <label class="block text-sm text-stone-300 mb-1">Nama File Cover (di assets/covers/)</label>
                    <input type="text" name="cover_file" placeholder="contoh: blonde.jpg" class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white">
                </div>
            </div>
            <div>
                <label class="block text-sm text-stone-300 mb-1">Review & Kesan</label>
                <textarea name="review" rows="3" required class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white"></textarea>
            </div>
            <div>
                <label class="block text-sm text-stone-300 mb-1">Tracklist (opsional, pisahkan dengan Enter)</label>
                <textarea name="tracklist" rows="4" placeholder="1. Intro&#10;2. Track Kedua" class="w-full bg-[#11100e] border border-stone-700 rounded p-2.5 text-white"></textarea>
            </div>
            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-black font-bold py-2.5 rounded transition">
                Simpan ke Rak VinylVault
            </button>
        </form>
    </div>
</body>
</html>