<?php
/* caricare un array ad indicizzazione numerica e verificare la chiave nel ciclo foreach
 caricare un array associativo e mostrare chiave=>valore in un ciclo foreach
 usare l'istruzione print_r per stampare l'array
 usare poi la clausola html <pre> per stampare l'array con print_r
*/
$num = array(1, 2, 3, 4, 5, 6);
foreach ($num as $key => $number ) {
    echo "numero " . $number . " indice " . $key ."<br>";
    $key++;
}
?>
    