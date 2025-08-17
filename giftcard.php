<?php
$amount=$_POST["ant"];
$promo=$_POST["prom"];
if($promo=="IGPEAGLE20"){
    echo $amount*0.8;
}
else if($promo=="FCEAGLE40"){
    echo $amount*0.65;
}
else if($promo=="EAGLEFC35"){
    echo $amount*0.5;
}
else if($promo=="MBREDEAGLEJET"){
    echo $amount*0.75;
   
}
else if($promo=="REDJET"){
    echo $amount*0.75;
}
else if($promo=="ADDON30"){
    $var=$amount*0.75;
    echo $var;
}
else{
    echo "INVALID PROMO CODE";
}
?>