<h2>pengulangan do while </h2>
<?php
//pengulangan dowhile
$counter = 0;

do{
echo "hitungan ke - ".$counter . "<hr>";
$counter++;
} while($counter <= 5);
?>
<h2>latihan break </h2>
<?php
$i = 1;
do {
  if ($i == 8) break;
  echo $i;
  $i++;
} while ($i <= 10);
?>

<h2>latihan continue</h2>
<?php
$i = 1;

do {
  $i++;
  if ($i == 8) continue;
  echo $i;
} while ($i < 10);
?>