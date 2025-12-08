<!--
    Crear una coleccion de numeros
    Mostrar una tabla html en pantalla en la cual muestre los numeros de la coleccion
-->

<?php
var_dump($elements = [1,2,3,4,5]); 
    $elements = [1,2,3,4,5];
echo ("Colección");
?>
<!DOCTYPE html>
<html>
<body>
    <?php
    echo "holamundo";
    ?>
<?php if (count($elements) > 1): ?>
<table>
  <thead>
    <tr>
<?php foreach ($elements as $lista): array_map('htmlentities', $colhead); ?>
      <th><?php  echo implode('</th><th>',$colhead); ?></th>
    </tr>
<?php endforeach; endif;
?>
  </thead>

</body>
</html>