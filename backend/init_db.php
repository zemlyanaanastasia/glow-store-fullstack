<?php
declare(strict_types=1);

$databasePath = __DIR__ . DIRECTORY_SEPARATOR . 'database.sqlite';
$products = [
    [
        'id' => 1,
        'name' => 'Гідрофільна олія Rice Water',
        'brand' => 'THE FACE SHOP',
        'category' => 'Очищення',
        'price' => 489,
        'oldPrice' => 560,
        'badge' => 'Хіт продажу',
        'description' => 'Делікатно розчиняє макіяж і сонцезахисний засіб.',
        'image' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=900&q=85',
    ],
    [
        'id' => 2,
        'name' => 'Пінка для вмивання Low pH',
        'brand' => 'COSRX',
        'category' => 'Очищення',
        'price' => 395,
        'oldPrice' => null,
        'badge' => '',
        'description' => 'М’яко очищує шкіру, не порушуючи її захисний бар’єр.',
        'image' => 'https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?auto=format&fit=crop&w=900&q=85',
    ],
    [
        'id' => 3,
        'name' => 'Сироватка з ніацинамідом',
        'brand' => 'ANUA',
        'category' => 'Сироватки',
        'price' => 625,
        'oldPrice' => 710,
        'badge' => '−12%',
        'description' => 'Допомагає вирівняти тон і зробити пори менш помітними.',
        'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=900&q=85',
    ],
    [
        'id' => 4,
        'name' => 'Зволожувальна есенція Snail',
        'brand' => 'COSRX',
        'category' => 'Сироватки',
        'price' => 570,
        'oldPrice' => null,
        'badge' => '',
        'description' => 'Підтримує зволоженість і надає шкірі свіжого вигляду.',
        'image' => 'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=900&q=85',
    ],
    [
        'id' => 5,
        'name' => 'Крем з керамідами',
        'brand' => 'ILLIYOON',
        'category' => 'Креми',
        'price' => 680,
        'oldPrice' => null,
        'badge' => 'Для бар’єра',
        'description' => 'Насичений крем для щоденного догляду та комфорту шкіри.',
        'image' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=900&q=85',
    ],
    [
        'id' => 6,
        'name' => 'Гель-крем з центелою',
        'brand' => 'SKIN1004',
        'category' => 'Креми',
        'price' => 545,
        'oldPrice' => 600,
        'badge' => '',
        'description' => 'Легка текстура для зволоження без відчуття липкості.',
        'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=900&q=85',
    ],
    [
        'id' => 7,
        'name' => 'Сонцезахисний крем SPF 50+',
        'brand' => 'BEAUTY OF JOSEON',
        'category' => 'SPF',
        'price' => 610,
        'oldPrice' => null,
        'badge' => 'Щоденний захист',
        'description' => 'Комфортний сонцезахисний засіб для щоденного використання.',
        'image' => 'https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?auto=format&fit=crop&w=900&q=85',
    ],
    [
        'id' => 8,
        'name' => 'Сонцезахисний стік Matte',
        'brand' => 'TOCOBO',
        'category' => 'SPF',
        'price' => 590,
        'oldPrice' => 650,
        'badge' => 'Зручно брати із собою',
        'description' => 'Компактний формат для оновлення сонцезахисту протягом дня.',
        'image' => 'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=900&q=85',
    ],
];

try {
    $pdo = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY,
            name TEXT NOT NULL,
            brand TEXT NOT NULL,
            category TEXT NOT NULL,
            price INTEGER NOT NULL,
            oldPrice INTEGER NULL,
            badge TEXT NOT NULL,
            description TEXT NOT NULL,
            image TEXT NOT NULL
        )'
    );

    $pdo->beginTransaction();
    $pdo->exec('DELETE FROM products');
    $insert = $pdo->prepare(
        'INSERT INTO products (id, name, brand, category, price, oldPrice, badge, description, image)
         VALUES (:id, :name, :brand, :category, :price, :oldPrice, :badge, :description, :image)'
    );

    foreach ($products as $product) {
        $insert->execute($product);
    }

    $pdo->commit();
    echo 'Initialized database with ' . count($products) . " products.\n";
} catch (Throwable $error) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(STDERR, 'Database initialization failed: ' . $error->getMessage() . "\n");
    exit(1);
}
