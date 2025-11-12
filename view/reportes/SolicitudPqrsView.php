<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto">
        <h4 class="display-5 fw-normal">Formulario PQRS</h4>
    </div>
</header>

<main>
    <div class="container-fluid">
        <form action="<?= getUrl('reportesUsuario', 'reportesUsuario', 'registrarPQRS') ?>" method="post" class="needs-validation" novalidate>
            <div class="row">
                <!-- Tipo de PQRS -->
                <div class="col-md-6">
                    <input type="hidden" value="<?=$_SESSION['usuario']['id'];?>" name="usuid">
                    <label class="form-label">Tipo de PQRS</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-tag"></i></span>
                        <select name="tip_pqrs_id" class="form-select" required>
                            <option value="">Seleccione un tipo...</option>
                            <?php
                            foreach ($tipos as $t) {
                                echo '<option value="' . $t["tip_pqrs_id"]. '">' . $t["tip_pqrs_descripcion"] . '</option>';
                            }
                            ?>
                        </select>
                        <div class="invalid-feedback">Seleccione el tipo de PQRS.</div>
                    </div>
                </div>

                <!-- Descripción -->
                <div class="col-md-12">
                    <label class="form-label">Descripción</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-pen"></i></span>
                        <textarea class="form-control alfanumerico" name="pqrs_descripcion" rows="4" placeholder="Describa su solicitud..." required></textarea>
                        <div class="invalid-feedback">Ingrese una descripción por favor.</div>
                    </div>
                </div>

                <!-- Botón -->
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm px-5 float-end">
                        Enviar PQRS
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>
<script>
    (() => {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>