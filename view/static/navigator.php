<nav class="navbar navbar-expand-lg navbar-dark bg-cafe sticky-top shadow-sm" aria-label="Navegación Principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación Principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="<?= $base ?>/"><img
                src="<?= $base ?>/resources/imagenes/logo.png" alt="" class="rounded-circle me-1"
                style="height: 28px; width: 28px; object-fit: cover;"> Cafetería Pléyades</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item"><a class="nav-link active" href="<?= $base ?>/"><i
                            class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <?php
                if (isset($_SESSION["login"])) { ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/producto/main"><i
                                class="fa-solid fa-mug-hot me-1"></i> Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/categoria/main"><i
                                class="fa-solid fa-tags me-1"></i> Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/empleado/main"><i
                                class="fa-solid fa-user-tie me-1"></i> Empleados</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/mesa/main"><i
                                class="fa-solid fa-chair me-1"></i> Mesas</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/pedido/main"><i
                                class="fa-solid fa-receipt me-1"></i> Pedidos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/user/main"><i
                                class="fa-solid fa-user me-1"></i> Usuarios</a></li><?php
                                                                                } ?>
            </ul>
        </div>
    </div>
</nav>