<?php
for($i = 0; $i<$jitem; $i++){
    for($j = $i+1; $j<$jitem; $j++){
        $pemb   = 0;
        $peny1  = 0;
        $peny2  = 0;
        foreach ($recommendation as $users => $ratings){
            if($recommendation[$users][$ditem[$i]] > 0 and $recommendation[$users][$ditem[$j]] > 0){
                $pemb   += (($recommendation[$users][$ditem[$i]] - $duser[$users]) * ($recommendation[$users][$ditem[$j]] - $duser[$users]));
                $peny1  += (pow(($recommendation[$users][$ditem[$i]] - $duser[$users]), 2));
                $peny2  += (pow(($recommendation[$users][$ditem[$j]] - $duser[$users]), 2));
            }
        }
        
        $akar = (sqrt($peny1)) * (sqrt($peny2));
        if($akar == 0){
            $kemiripan[$ditem[$i]][$ditem[$j]] = 0;
            $kemiripan[$ditem[$j]][$ditem[$i]] = 0;
        }
        else{
            $kemiripan[$ditem[$i]][$ditem[$j]] = $pemb/$akar;
            $kemiripan[$ditem[$j]][$ditem[$i]] = $pemb/$akar;
        }
    }
}
?>