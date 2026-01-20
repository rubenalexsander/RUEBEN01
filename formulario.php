<?php
// Definir array de estudios disponibles
$estudios = array(
    "informatica" => "Ingeniería Informática",
    "sistemas" => "Sistemas de Información",
    "desarrollo" => "Desarrollo de Aplicaciones"
);

// Validación de formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['estudio']) && 
        array_key_exists($_POST['estudio'], $estudios)) {

        $seleccion = $_POST['estudio'];
        echo "Has seleccionado: " . $estudios[$seleccion];

    } else {
        echo "Por favor selecciona un estudio válido.";
    }
}
?>

<form method="post" action="">
    <label for="estudio">Selecciona tu estudio:</label>
    <select name="estudio" id="estudio">
         <?php foreach ($estudios as $key => $value) { ?>
            <option value="<?php echo $key; ?>">
                <?php echo $value; ?>
            </option>
         <?php } ?>
    </select>
    <input type="submit" value="Enviar">
</form>