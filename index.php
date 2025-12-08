<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Blog</h1>
    <?php
    $Thanwa = "สวัสดี! ฉันชื่อ" ;
    $name = "ปฎิพล พลแสน ชื่อเล่น ธันวา" ;
    $floor = "ชั้นปวช2/1" ;
    $Fieldofstudy = "เขียนเว็บphp" ;
    $branch = "เขียนเว็บphp" ;
    $age = "17ปี" ;
    echo "<h1>เขียนเว็บ php ที่แสดงผลชื่อจริง นามสกุล ชั้นวิชาและอายุ</h1>";
    echo "<h1>$Thanwa</h1>";
    echo "<h1>$name</h1>";
    echo "<h1>$floor</h1>";
    echo "<h1>$Fieldofstudy</h1>";
    echo "<h1>$branch</h1>";
    echo "<h1>$age</h1>";
    ?>
    <?php
    $NumbA = "1500";
    $NumbB = "15%";
    $price = (float)$NumbA;
    $percent = (float)substr($NumbB, 0, -1);
    $factor = $percent / 100;
    $amount = $price * $factor;
    $price = $price - $amount;
    echo "<h2>เว็บคำนวณส่วนลด: ราคา $NumbA บาท ลด $NumbB จะเป็นราคากี่บาท</h2>";
    echo "---";
    echo "<h1>ราคาสินค้า: " . number_format($price) . " บาท</h1>";
    echo "<h1>ส่วนลด: $NumbB</h1>";
    echo "<h1>จำนวนส่วนลดที่ได้รับ: " . number_format($amount) . " บาท</h1>";
    echo "<h1> ราคาสุทธิหลังหักส่วนลด: " . number_format($price) . " บาท</h1>";
    echo "<p>การคำนวณ: $price - ($price \times $factor) = $price</p>";
?>   
</body>
</html>