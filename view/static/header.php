<header class="bg-dark text-white py-3 border-bottom border-warning border-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= $base ?>/resources/imagenes/logo.png" alt="Logo de Cafetería Pléyades"
                class="rounded-circle border border-warning border-2"
                style="height: 55px; width: 55px; object-fit: cover;">
            <h1 class="h4 mb-0 fw-bold text-light">
                Cafetería Pléyades
            </h1>
        </div>
        <nav aria-label="Accesos de sesión">
            <ul class="nav">
                <?php if (empty($_SESSION)) { ?>
                    <li class="nav-item">
                        <a href="<?= $base ?>/user/login" class="nav-link text-white-50 px-2 hover-light">
                            <i class="fa-solid fa-user me-1"></i> Iniciar Sesión
                        </a>
                    </li>
                <?php } else {
                    $username = $_SESSION["userName"];
                ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-white-50 px-2 hover-light">
                            <i class="fa-solid fa-user me-1"></i> <?= $username ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/user/logout" class="nav-link text-white-50 px-2 hover-light">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar Sesión
                        </a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a href="<?= $base ?>/user/login" class="btn btn-sm btn-outline-warning ms-2">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>