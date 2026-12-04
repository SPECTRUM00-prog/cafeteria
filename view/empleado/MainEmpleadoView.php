<section id="empleados" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Empleados de la Cafetería</h2>
            <p class="text-muted">Listado del personal que atiende la cafetería</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-empleado" class="form-control"
                        placeholder="🔍 Filtrar empleado (ej. Barista)...">
                </div>
                <div class="col-md-3">
                    <a href="./new">
                        <button class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo empleado</button>
                    </a>
                </div>
                <div class="col-md-12">
                    <p class="text-error">
                        <?php foreach ($errors as $error) { ?>
                    <h5 style="color: #F54927;"><?= $error ?></h5><?php } ?>
                </p>
                </div>
            </div>
        </div>

        <div class="row g-4" id="empleado-list">
            <?php
            foreach ($listEmpleado as $empleado) { ?>
                <div class="col-md-4 empleado-card" data-nombre="<?= $empleado->getName() ?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="bg-cafe text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-user-tie fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2"><?= $empleado->getName() ?></h3>
                            <p class="text-muted small mb-1"><?= $empleado->getPuesto() ?></p>
                            <p class="text-muted small"><?= $empleado->getPhone() ?> | <?= $empleado->getEmail() ?></p>

                            <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                                <button class="btn btn-outline-primary btn-sm btn-info-card"
                                    data-info="Empleado: <?= $empleado->getName() ?> | Puesto: <?= $empleado->getPuesto() ?> | Teléfono: <?= $empleado->getPhone() ?>">Ver</button>

                                <form method="post" action="./edit" class="m-0">
                                    <input type="hidden" name="id" value="<?= $empleado->getId() ?>" required>
                                    <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                </form>

                                <form method="post" action="./delete" class="m-0">
                                    <input type="hidden" name="id" value="<?= $empleado->getId() ?>" required>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>