<section id="mesas" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= $titleDlg ?></h2>
            <p class="text-muted">Proporciona los datos de la mesa</p>

            <p class="text-error">
                <?php
                foreach ($errors as $error) { ?>
            <h5 style="color: #F54927;"><?= $error ?></h5>
            <?php
                } ?>
            </p>

            <form method="post" action="./new">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="hidden" id="id" name="id" class="form-control" placeholder=""
                            value="<?= $objMesa->getId() ?>" required>
                        <input type="text" id="numero" name="numero" class="form-control"
                            placeholder="Proporciona el número de mesa" value="<?= $objMesa->getNumero() ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="number" id="capacidad" name="capacidad" class="form-control" min="1"
                            placeholder="Proporciona la capacidad" value="<?= $objMesa->getCapacidad() ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="ubicacion" name="ubicacion" class="form-control"
                            placeholder="Proporciona la ubicación (ej. Terraza)" value="<?= $objMesa->getUbicacion() ?>"
                            required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-outline-primary" value="Guardar">
                    </div>
                    <div class="col-md-2">
                        <a href="./main">
                            <input type="button" class="btn btn-outline-secondary" value="Cancelar">
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
