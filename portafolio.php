<?php include("includes/header.php"); ?>
<?php include("db/conexion.php"); ?>

    <section class="heroalt">
        <div class="container">
            <h2>Conoce nuestro portafolio arcano</h2>
        </div>
    </section>

    <section class="services container">

        <div class="grid">

        <?php
        $sql = "SELECT * FROM proyectos ORDER BY fecha DESC";
        $result = $conn->query($sql);

        while($row = $result->fetch_assoc()){
        ?>

            <div class="card">
                <img src="img/<?php echo $row['imagen']; ?>" class="card-img">

                <h3><?php echo $row['nombre']; ?></h3>

                <small><?php echo $row['tecnologias']; ?></small>

                <a href="proyecto.php?id=<?php echo $row['id']; ?>" class="btn" style="margin-top: 15px;">
                    Ver más
                </a>
            </div>

        <?php } ?>

        </div>
    </section>

    
</main>

<?php include("includes/footer.php"); ?>