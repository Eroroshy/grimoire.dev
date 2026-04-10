<?php include("db/conexion.php"); ?>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="imagen" placeholder="Imagen (ej: proyecto1.png)">
    <input type="text" name="tecnologias" placeholder="Tecnologías">
    <input type="text" name="link" placeholder="Link">

    <textarea name="descripcion" placeholder="Descripción"></textarea>

    <button type="submit">Guardar</button>
</form>

<?php
if($_POST){
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $imagen = $_POST['imagen'];
    $tecnologias = $_POST['tecnologias'];
    $link = $_POST['link'];

    $sql = "INSERT INTO proyectos(nombre, descripcion, imagen, tecnologias, link)
            VALUES ('$nombre','$descripcion','$imagen','$tecnologias','$link')";

    $conn->query($sql);

    echo "Proyecto guardado 🔥";
}
?>