<?php

$angka=array(1,2,3,4,5,6,7,8,9,10);
//$angka1=array(a=>1,b=>2,c=>3,d=>4,e=>5,f=>6,g=>7,h=>8,i=>9,j=>10);
$angka1=array(1,2,3,4,5,6,7,8,9,10);

for($i=0; $i < count($angka); $i++){
    for($j=$i+1; $j < count($angka); $j++){
        foreach ($angka1 as $key => $value) {
            //echo "urutan abjad:$key adalah $value ";
        }
        $hasil=$angka[$i] + $angka1[$j];
        echo $angka[$i]. " x ";
        echo $angka1[$j]. " = ";
        echo $hasil. "</br>";
    }
}
