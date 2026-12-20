<?php
    // chu thich
    echo "hello <br>";
    $hoten="nguyen cong hoang <br>" ;
    $tuoi =21;
    echo $hoten;
    echo $hoten." ".$tuoi."<br>";
    echo strlen($hoten."br");
    echo strpos($hoten,"o")."<br>";
    echo str_replace("nguyen","do",$hoten)."<br>";
    $sothunhat=1;
    $sothuhai=5;
    echo $sothuhai+$sothunhat."<br>";
    echo $sothuhai-$sothunhat."<br>";
    echo $sothuhai*$sothunhat."<br>";
    echo $sothunhat=$sothuhai."<br>";

    if($sothunhat==$sothuhai){
        echo "bang nhau <br>";
    }
     elseif($sothunhat > $sothuhai){
    echo "so 1 nho hon so 2 <br>";
    }
    else{
        echo "khong bang <br>";
    }
    for($i=0;$i<10;$i++){
        echo $i;
    }
    echo"<br>"
    
?>