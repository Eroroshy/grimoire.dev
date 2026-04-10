<?php include("includes/header.php"); ?>
<?php include("db/conexion.php"); ?>

<?php
$mensaje = "";

if($_POST){
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $tipo = $_POST['tipo'];
    $presupuesto = $_POST['presupuesto'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO formulario(nombre, email, id_tipopro, presupuesto, descripción)
            VALUES ('$nombre', '$email', $tipo, $presupuesto, '$descripcion')";

    if($conn->query($sql)){
        $mensaje = "<p class='success-msg'>Haz enviado tu petición al mar astral. Pronto recibirás respuesta.</p> <br>";
    } else {
        $mensaje = "<p class='error-msg'>Error al invocar la cotización, revisa los componentes de tu hechizo</p> <br>";
    }
}
?>

<!-- HERO -->
<section class="heroalt">
    <h2>Invocación de Proyectos</h2>
</section>


<main>
<div class="container">


    <?php echo $mensaje; ?>

    <form method="POST">

        <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" name="nombre" required placeholder="Tu nombre aquí">
        </div>

        <div class="form-group">
            <label>Correo electrónico</label>
            <input type="email" name="email" required placeholder="correo@ejemplo.com">
        </div>

        <div class="form-group">
            <label>Tipo de proyecto</label>
            <select name="tipo" required>

                <?php
                $sql = "SELECT * FROM tipoproyecto";
                $result = $conn->query($sql);

                while($row = $result->fetch_assoc()){
                    echo "<option value='".$row['id_tipopro']."'>".$row['nombre_tipopro']."</option>";
                }
                ?>

            </select>
        </div>

        <div class="form-group">
            <label>Presupuesto estimado</label>
            <input type="number" name="presupuesto" required placeholder="MXN">
        </div>

        <div class="form-group">
            <label>Descripción del proyecto</label>
            <textarea name="descripcion" required placeholder="Describe tu proyecto en detalle..."></textarea>
        </div>

        <button type="submit">Invocar Cotización</button>

    </form>

</div>
</main>

<?php include("includes/footer.php"); ?>