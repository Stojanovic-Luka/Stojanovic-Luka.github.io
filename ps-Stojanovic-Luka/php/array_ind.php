


<?php
    $arr = array("Giallo", "Verde", "Rosso", "Blu", "Verde", "Nero", "Bianco");
  for ($i = 0; $i < count($arr); $i++) {
    if ($arr[$i] == "Verde") {
        echo "<span style='color: green;'>" . $arr[$i] . "</span><br>";
    } else {
        echo $arr[$i] . "<br>";
    }

    
    
}
