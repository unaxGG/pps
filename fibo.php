<?php

//Unax Gonzalez Garcia

//creacion de funcion
function fibonacci($numero){
    //variables
    $intermedio=1;
    $x=0;
    $i=1;
    $respuesta=array();
    //loop start
    for($cont=1;$cont<=$numero;$cont++){
        $respuesta[]=$x;
        $intermedio=$i;
        $i=$i+$x;
        $x=$intermedio;
    }
    //loop end
    //return
    if($numero>=1){
    return $respuesta;
    }
    else{
        echo("Se ha introducido 0 o menor, se devolvera null <br>");
        return null;
    }
}

//activacion de la funcion
$arr=fibonacci(0);



?> 