<?php
require_once "classes/product.php";
//インスタンスを作成
$products = [
    new Product("avocado", "アボカド", "230","./icons/image_1.jpg"),
    new Product("orange", "オレンジ","250","./icons/image_2.jpg"),
    new Product("lemon","レモン","120","./icons/image_3.jpg"),
    new Product("pineapple","パイナップル","700","./icons/image_4.jpg")
];
