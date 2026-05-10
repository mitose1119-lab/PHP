<!-- 
// class Cart//複数いらない場合はインスタンスを作らなくていい
// {
//     private static $items = [];//初期値として配列とする
//     public static function add($product, $count)
//     { //classから直接メソッドを実行する時、$this->〇〇　ではなくself::を使う
//         self::$items[] = ["product" => $product, "count" => $count];
//     }

//     public static function calTotalPrice()
//     {
//         $sum = 0;
//         foreach (self::$items as $item) {
       
//             $price = $item["product"]->calPriceIncludedTax() * $item["count"];
//             $sum = $sum + $price;
//         }
//         return $sum;
//     }

