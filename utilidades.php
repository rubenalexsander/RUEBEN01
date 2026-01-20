<?php
function generarCabecera($titulo) {
    // Imprime inicio de documento HTML
    echo '<!DOCTYPE html>';
    echo '<html><head>';
    echo '<title>' . $titulo . '</title>';
    echo '</head><body>';
    echo '<h1>' . $titulo . '</h1>';
}

function generarPiePagina($autor) {
    // Imprime cierre de documento
    echo '<footer>';
    echo 'Creado por: ' . $autor;
    echo '</footer></body></html>';
}
?>