<?php
for($i = 0; $i<$jitem; $i++){
    if ($recommendation[$iduser][$ditem[$i]] == 0) {
        $nilairekomendasipembilang = 0;
        $nilairekomendasipenyebut = 0;
        for($j = 0; $j<$jitem; $j++){
            if($ditem[$i] <> $ditem[$j]){
                $nilairekomendasipembilang += $recommendation[$iduser][$ditem[$j]] * $kemiripan[$ditem[$i]][$ditem[$j]];
                $nilairekomendasipenyebut += abs($kemiripan[$ditem[$i]][$ditem[$j]]);
            }            
        }
        
        if($nilairekomendasipenyebut == 0){
            $hasilrekomendasi[$ditem[$i]] = 0;
        }
        else{
            $hasilrekomendasi[$ditem[$i]] = $nilairekomendasipembilang/$nilairekomendasipenyebut;
        }
    }
}
?>