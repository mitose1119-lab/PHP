<body>
    <h1>
        <?php echo "Hello World"; ?>
        <br>
        <?php
        echo 1 + 2;
        echo "<br>";
        echo 12 / 3;
        ?>
        <br>
        <?php
        $pai = 3.14;
        $radius = 6;
        $area = $radius * $radius * $pai;
        echo $area;
        echo "<br>";
        $radius = 10; //書き換えることできる
        $area = $radius * $radius * $pai;
        echo $area;
        ?>
        <br>
        <?php function calCircleArea(int $radius): float
        {
            $pai = 3.14;
            $area = $radius * $radius * $pai;
            return $area;
        }
        echo calCircleArea(20);
        ?>
        <br>
        <?php $score = 80;
        if ($score > 100) {
            echo "よくがんばったね";
        } elseif ($score > 80) {
            echo "80より大きい";
        } else {
            echo "scoreは80より下";
        }
        ?>
        <br>
        <?php $scores = [96, 86, 56, 89];
        echo "一つ目：" . $scores[0]; //文字を表示するときは””でくくる
        $scores[2] = 49; //配列を書き換えることできる
        echo "<br>";
        echo $scores["2"];

        echo "<br>";
        array_push($scores, 72); //配列の最後に72を追加
        echo $scores["4"];

        echo "<br>";
        $scores = array_merge($scores, [91, 65]); //複数の要素をまとめてmargeする
        echo $scores["5"] . " : " . $scores["6"];

        echo "<br>";
        foreach ($scores as  $score) { //foreachですべての配列を表示させる
            echo $score . " : ";
        }
        ?>
        <br>

        <?php $scores = [ //連想配列＝キー"国語"=>キーに対応する値96 で値に意味を持たせる（わかりやすくする）
            "国語" => 96,
            "算数" => 70,
            "理科" => 85,
            "社会" => 78,
        ];
        echo $score["算数"];//数字だけ表示

        foreach ($scores as $subject => $score) {
            echo $subject . " : " . $score . "<br>";//国語:96のように見やすく表示
        }

        ?>
    </h1>
</body>