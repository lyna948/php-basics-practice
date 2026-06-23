<?php
$product_name = "ノートパソコン"; //商品名
$price = 80000; //商品単価
$quantity = 2; //購入個数
$tax_rate = 0.05; //消費税率（１０％）

echo "商品名: " . $product_name . "<br>";
echo "単価: " . $price . "<br>";
echo "数量: " . $quantity . "<br>";

//小計を計算
$subtotal = $price * $quantity;
$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $tax_amount;

echo "小計: " . $subtotal . "円<br>";
echo "消費税（10%）： " . $tax_amount . "円<br>";
echo "合計金額: " . $total . "円<br>";

?>