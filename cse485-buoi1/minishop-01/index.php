<?php

declare(strict_types=1);

require __DIR__ . '/data.php';

$categoryMap = [];
foreach ($categories as $category) {
    $categoryMap[$category['id']] = $category['name'];
}

$inventoryValue = 0;
foreach ($products as $product) {
    $inventoryValue += $product['price'] * $product['qty'];
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop — Catalog (Buoi 1)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 32px; color: #1f2937; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #d1d5db; padding: 10px; text-align: left; }
        th { background: #f3f4f6; }
        .number { text-align: right; }
        pre { max-width: 900px; overflow: auto; background: #f9fafb; padding: 16px; }
    </style>
</head>
<body>
    <h1>MiniShop — Catalog (Buoi 1)</h1>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Ten</th>
                <th>Danh muc</th>
                <th>Gia</th>
                <th>So luong</th>
                <th>Thanh tien</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <?php $lineTotal = $product['price'] * $product['qty']; ?>
                <tr>
                    <td><?= e($product['sku']) ?></td>
                    <td><?= e($product['name']) ?></td>
                    <td><?= e($categoryMap[$product['category_id']] ?? 'Chua xac dinh') ?></td>
                    <td class="number"><?= number_format($product['price'], 0, ',', '.') ?></td>
                    <td class="number"><?= $product['qty'] ?></td>
                    <td class="number"><?= number_format($lineTotal, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Tong gia tri kho = <?= $inventoryValue ?></strong></p>
    <p>So san pham = <?= count($products) ?></p>

    <pre><?php var_dump($products); ?></pre>

    <!-- MS_EXPECT product_count=8 inventory_value=41380000 -->
</body>
</html>
