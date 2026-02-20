<?php

$quants=$_POST['quants'];

$fp = fopen("order.txt",'r');

$tires = 0;
$oil = 0;
$spark = 0;
$preu = 0;
$tipusa = 0;
$tipusb = 0;
$tipusc = 0;
$tipusd = 0;
$preufinal = 0;

while($quants>0){
    $tireqty=fgets($fp,999);
    $oilqty=fgets($fp,999);
    $sparkqty=fgets($fp,999);
    $total=fgets($fp,999);
    $find=fgetc($fp);
    fgets($fp,1024);
    fgets($fp,1024);
    fgets($fp,1024);

    if (!strcmp('a',$find)){
                        $preufinal += chop($total)*(0.7);
                        $tipusa++;
                        $tipus = 'a';
    }
    if (!strcmp('b',$find)){
                        $preufinal += chop($total)*(0.8);
                        $tipusb++;
                        $tipus = 'b';
    }
    if (!strcmp('c',$find)){ 
                        $preufinal += chop($total)*(0.9);
                        $tipusc++;
                        $tipus = 'c';
    }
    if (!strcmp('d',$find)) {
                    $preufinal += chop($total)*(0.95);
                    $tipusd++;
                    $tipus = 'd';
    }
    $tires+= chop($tireqty);
    $oil+= chop($oilqty);
    $spark+= chop($sparkqty);
    $preu+= chop($total);
    $quants=$quants-1;
}

flock($fp,LOCK_UN);
fclose($fp);

if($tipusa > $tipusb && $tipusa > $tipusc && $tipusa > $tipusd){
    $tipus = 'a';
} else if($tipusb > $tipusa && $tipusb > $tipusc && $tipusb > $tipusd){
    $tipus = 'b';
} else if($tipusc > $tipusa && $tipusc > $tipusb && $tipusc > $tipusd){
    $tipus = 'c';
} else if($tipusd > $tipusa && $tipusd > $tipusb && $tipusd > $tipusc){
    $tipus = 'd';
}
echo '<td>'.$tires.'</td><td>'.$oil.'</td><td>'.$spark.'</td><td>'.$preu.'</td><td>'.$tipus.'</td><td>'.$preufinal.'</td>';


?>