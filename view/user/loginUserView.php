<section id="usuarios" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"> Login de Usuarios</h2>
            <p class="text-muted">Proporciona los datos para autenticarte con tus credenciales de acceso</p>

            <p class="text-error">
                <?php
                foreach ($errors as $error) { ?>
            <h5 style="color: #F54927;"><?= $error ?></h5>
            <?php
                } ?>
            </p>
            <form method="post" action="./login">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="Proporciona el correo electrónico" value="<?= $email ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Proporciona la contraseña" value="<?= $password ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-outline-primary" value="Login">
                    </div>
                    <div class="col-md-2">
                        <a href="../">
                            <input type="button" class="btn btn-outline-secondary" value="Cancelar">
                        </a>
                    </div>
                </div>
            </form>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <p class="mb-0">¿No tienes cuenta? <a href="../user/new" class="fw-bold">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
    </div>
</section>