CREATE DATABASE IF NOT EXISTS vinyl_vault;
USE vinyl_vault;

CREATE TABLE IF NOT EXISTS albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    artist VARCHAR(120) NOT NULL,
    genre VARCHAR(60) NOT NULL,
    release_year INT,
    rating INT DEFAULT 5,
    fav_track VARCHAR(120),
    review TEXT NOT NULL,
    tracklist TEXT,
    cover_file VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO albums (title, artist, genre, release_year, rating, fav_track, review, tracklist, cover_file) VALUES
(
    'Blonde',
    'Frank Ocean',
    'R&B / Soul',
    2016,
    5,
    'Nights',
    'Album yang terasa sangat intim dan emosional. Transisi di tengah lagu Nights masih jadi salah satu momen terbaik dalam musik modern.',
    '1. Nikes\n2. Ivy\n3. Pink + White\n4. Solo\n5. Nights\n6. Self Control\n7. White Ferrari',
    'blonde.jpg'
),
(
    'In Rainbows',
    'Radiohead',
    'Alternative Rock',
    2007,
    5,
    'Weird Fishes / Arpeggi',
    'Perpaduan sempurna antara melodi hangat, aransemen gitar yang rumit, dan nuansa melankolis yang nggak pernah membosankan diputar ulang.',
    '1. 15 Step\n2. Bodysnatchers\n3. Nude\n4. Weird Fishes / Arpeggi\n5. All I Need\n6. Reckoner\n7. Jigsaw Falling Into Place',
    'in_rainbows.jpg'
),
(
    'Random Access Memories',
    'Daft Punk',
    'Electronic / Disco',
    2013,
    5,
    'Instant Crush',
    'Surat cinta untuk musik disko dan instrumen analog. Kualitas produksinya jernih banget, sangat cocok didengarkan dari awal sampai akhir tanpa skip.',
    '1. Give Life Back to Music\n2. Giorgios by Moroder\n3. Instant Crush\n4. Lose Yourself to Dance\n5. Get Lucky\n6. Touch\n7. Contact',
    'ram.jpg'
),
(
    'Melodrama',
    'Lorde',
    'Pop / Indie',
    2017,
    4,
    'Green Light',
    'Menangkap perasaan euforia sekaligus patah hati di masa muda dengan lirik yang jujur dan produksi piano-synth yang megah.',
    '1. Green Light\n2. Sober\n3. Homemade Dynamite\n4. Liability\n5. Hard Feelings/Loveless\n6. Supercut\n7. Perfect Places',
    'melodrama.jpg'
);