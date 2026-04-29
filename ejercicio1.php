<?php

// Declaramos 2 variables simulando que los datos enviados//
// tiene espacio extra y mal uso de mayuscula//
    $nombre= " jUaN RoSalEs ";
    $correo= " jUan.rOsAlEs@senati.pe ";



//Vamos a limpiar los espacios//
    //Borra los esapcios 
    $nombreCorregido= trim($nombre);
    $correoCorregido= trim($correo);

// Se recomienda por buena practica usar el metodo CamelCase que consiste en escribir la primera palabra en minuscula y//
//Empezar la segunda palabra con mayuscula => holaMundo//

//Ahora vamos a formatear el correo//
// el mb al comienzo de la funcion considera caracteres especiales//
//esta funcion se usa para convertir el texto a minuscula
    $correoFinal = mb_strtolower($correoCorregido);

//Formateamos el nombre//
//la funcion convert case transforma la cadena de texto a tipo titulo, es decir,//
// MB_CASE_TITLE indica a la funcion que ponga la primera palabra de cada palabra en mayuscula y el resto en minuscula//
//UTF-8
    $nombreFinal = mb_convert_case($nombreCorregido, MB_CASE_TITLE, "UTF-8");

// para concatenar(unir) es con punto
    echo "Nombre original : " . $nombre . "<br>"; 
    echo "Nombre procesado : " . $nombreFinal. "<br>"; 
    echo "Correo original : " . $correo . "<br>"; 
    echo "Correo procesado : " . $correoFinal . "<br>"; 

//Vamos a simular que queremos capturar los primeros 4 caracteres del nombre para un codigo de usuario//
// la funcion para extrarer caracteres
// cero indica desde que posicion va a empezar, el 4 para indicar cuantos caracteres va a extraer
$codigoUsuario = substr($nombreFinal, 0, 4) . " 2026";

echo "Codigo de usuario generado : " .$codigoUsuario . "<br>";

$rolUsuario = "Admin";
$estado = "Activo";

// == compara que la informacion sea identica solo el valor
//para poner negrita <b> tiene etiqueta de apertura y cierre//

if ($rolUsuario == "Admin" && $estado = "Activo"){
    echo "<b>Acceso concedido al panel de control </b> <br>" ;
}
    else{
        echo "<b>Acceso denegado. </b> <br>";
    }

    $dominioEmpresa = "@senati.pe";

    //cuenta con 3 argumentos el ultimo es opcional para saber desde donde comienza
    //
    if(strpos($correoFinal, $dominioEmpresa) != false){
        echo "El correo si pertenece a una empresa. <br>";
    }
    else{
        echo "El correo es externo. <br>";
    }

?>