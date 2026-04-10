<?php include("includes/header.php"); ?>
<?php include("db/conexion.php"); ?>

<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM proyectos WHERE id = $id";
    $result = $conn->query($sql);
    $proyecto = $result->fetch_assoc();
}
?>

<section class="heroalt">
        <div class="container">
    <h2><?php echo $proyecto['nombre']; ?></h2>
</section>

<main class="container detalle">


    <p class="detalle-desc">
        <?php echo $proyecto['descripcion']; ?>
    </p>

    <p class="detalle-tech">
        Tecnologías: <?php echo $proyecto['tecnologias']; ?>
    </p>

    <?php if($proyecto['link']){ ?>
        <a href="<?php echo $proyecto['link']; ?>" target="_blank" class="btn">
            Visitar proyecto
        </a>
        <br><br>
    <?php } ?>
    
    <img src="img/<?php echo $proyecto['imagen']; ?>" class="detalle-img">

    <br><br>
    <a href="portafolio.php" class="btn">← Volver al grimorio</a>

</main>


<?php include("includes/footer.php"); ?>