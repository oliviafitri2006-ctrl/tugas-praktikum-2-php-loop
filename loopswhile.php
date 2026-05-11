<h2>WHILE</h2>
<?php
//pengulangan while
$hitung = 1;
while ($hitung<10){
if ($hitung == 5 );
echo "angka - ". $hitung;
echo "<br>";
$hitung++;
}
?>
 <br> 
 <h2> CONTINUE</h2>
<?php
//continue 
$hitung =0;
while ($hitung < 6){
$hitung++;
if($hitung == 3) continue;
echo $hitung;
echo "<br>";
}
?>

<br><h2>ALTERNATIF SINTAX</h2>
<?php
$hit = 1;
while( $hit <10):
echo $hit;
$hit++;
endwhile;
?>
<br>
<h2>BREAK</h2>
<?php
$i = 1;
while ($i < 10) {
  if ($i == 8) break;
  echo $i;
  echo "<br>";
  $i++;
}
?>