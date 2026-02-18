<?php 
 /*
    Ejemplo clase genérica Exception

    Estructura try{} catch{}
 */

function division($valor1,$valor2){
    try{
        if($valor2 == 0){
            throw new Exception("ERROR: Division por cero no permitida");
        }

        return($valor1/$valor2);
    

    }catch(Exception $e){
        echo "Mensaje: ". $e->getMessage();
        echo "<br>";
        echo "<br>";
        echo "Fichero: ". $e->getFile();
        echo "Line: ". $e->getLine();

        exit();
    }
}

echo division(4,2);
echo "Hola";