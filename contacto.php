<?php

$page_title = 'Contacto';
$page_description = 'Cuéntanos sobre tu proyecto y Soft MYE te contacta con una propuesta técnica.';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';

// Recupera mensajes flash y datos previos guardados por procesar_contacto.php
$exito = $_SESSION['contacto_exito'] ?? null;
$errores = $_SESSION['contacto_errores'] ?? [];
$old = $_SESSION['contacto_old'] ?? [];

// Limpia los mensajes de sesión después de recuperarlos
unset(
    $_SESSION['contacto_exito'],
    $_SESSION['contacto_errores'],
    $_SESSION['contacto_old']
);

/**
 * Escapa y devuelve el valor anterior de un campo.
 */
function old($campo, $old)
{
    return htmlspecialchars(
        $old[$campo] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * Agrega la clase de error al campo cuando corresponde.
 */
function field_class($campo, $errores)
{
    return 'field' . (isset($errores[$campo]) ? ' has-error' : '');
}

?>

<!-- =========================
     HERO DE CONTACTO
========================= -->
<section class="page-hero bg-surface">
    <div class="container">

        <span class="eyebrow">
            Hablemos de tu proyecto
        </span>

        <h1>
            Cuéntanos qué necesitas, nosotros nos encargamos del resto.
        </h1>

        <p>
            Completa el formulario con el mayor detalle posible.
            Nuestro equipo comercial revisa cada solicitud y responde
            en un máximo de 24 horas hábiles.
        </p>

    </div>
</section>


<!-- =========================
     SECCIÓN DE CONTACTO
========================= -->
<section class="section">

    <div class="container contact-grid">

        <!-- =========================
             INFORMACIÓN DE CONTACTO
        ========================== -->
        <div>

            <div class="contact-info-item">

                <div class="ico">✉</div>

                <div>
                    <strong>Correo</strong>
                    <p>contacto@softmye.com</p>
                </div>

            </div>


            <div class="contact-info-item">

                <div class="ico">☎</div>

                <div>
                    <strong>Teléfono</strong>
                    <p>+1 (809) 123-4567</p>
                </div>

            </div>


            <div class="contact-info-item">

                <div class="ico">📍</div>

                <div>
                    <strong>Oficina</strong>
                    <p>
                        UCATECI, La Vega, República Dominicana
                    </p>
                </div>

            </div>


            <div class="contact-info-item">

                <div class="ico">⏱</div>

                <div>
                    <strong>Tiempo de respuesta</strong>

                    <p>
                        Hasta 24 horas hábiles para responderte
                    </p>
                </div>

            </div>

        </div>


        <!-- =========================
             FORMULARIO
        ========================== -->
        <div class="form-card">

            <?php if ($exito): ?>

                <div class="alert alert--success">
                    ✓ ¡Gracias! Recibimos tu solicitud y te contactaremos
                    en menos de 24 horas hábiles.
                </div>

            <?php elseif (!empty($errores)): ?>

                <div class="alert alert--error">
                    Revisa los campos marcados: falta información
                    o el formato no es válido.
                </div>

            <?php endif; ?>


            <form
                action="procesar_contacto.php"
                method="POST"
                id="contactForm"
                novalidate
            >

                <!-- =========================
                     NOMBRE + CORREO
                ========================== -->
                <div class="form-row">

                    <div class="<?= field_class('nombre', $errores) ?>">

                        <label for="nombre">
                            Nombre completo
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="<?= old('nombre', $old) ?>"
                            placeholder="Ej. Ana Pérez"
                            required
                        >

                        <span class="error-msg">
                            <?= htmlspecialchars(
                                $errores['nombre'] ?? 'Ingresa tu nombre.',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                    </div>


                    <div class="<?= field_class('correo', $errores) ?>">

                        <label for="correo">
                            Correo electrónico
                            <span class="required">*</span>
                        </label>

                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            value="<?= old('correo', $old) ?>"
                            placeholder="ana@correo.com"
                            required
                        >

                        <span class="error-msg">
                            <?= htmlspecialchars(
                                $errores['correo'] ?? 'Ingresa un correo válido.',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                    </div>

                </div>


                <!-- =========================
                     TELÉFONO + SERVICIO
                ========================== -->
                <div class="form-row">

                    <div class="<?= field_class('telefono', $errores) ?>">

                        <label for="telefono">
                            Teléfono
                        </label>

                        <input
                            type="tel"
                            id="telefono"
                            name="telefono"
                            value="<?= old('telefono', $old) ?>"
                            placeholder="809-555-0123"
                        >

                        <span class="error-msg">
                            <?= htmlspecialchars(
                                $errores['telefono'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                    </div>


                    <div class="<?= field_class('servicio', $errores) ?>">

                        <label for="servicio">
                            Servicio de interés
                            <span class="required">*</span>
                        </label>

                        <select
                            id="servicio"
                            name="servicio"
                            required
                        >

                            <option
                                value=""
                                disabled
                                <?= empty($old['servicio']) ? 'selected' : '' ?>
                            >
                                Selecciona una opción
                            </option>

                            <?php

                            $opciones = [
                                'Página web',
                                'Aplicación móvil',
                                'Sistema a medida',
                                'E-commerce',
                                'Plataforma institucional',
                                'Mantenimiento y soporte',
                                'Consultoría',
                                'Otro'
                            ];

                            foreach ($opciones as $op):

                            ?>

                                <option
                                    value="<?= htmlspecialchars(
                                        $op,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    <?= (($old['servicio'] ?? '') === $op)
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= htmlspecialchars(
                                        $op,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>


                        <span class="error-msg">
                            <?= htmlspecialchars(
                                $errores['servicio'] ?? 'Selecciona un servicio.',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                    </div>

                </div>


                <!-- =========================
                     PRESUPUESTO
                ========================== -->
                <div class="field">

                    <label for="presupuesto">
                        Presupuesto estimado
                    </label>

                    <select
                        id="presupuesto"
                        name="presupuesto"
                    >

                        <option
                            value=""
                            <?= empty($old['presupuesto'])
                                ? 'selected'
                                : '' ?>
                        >
                            Prefiero no especificar
                        </option>


                        <?php

                        $rangos = [
                            'Menos de $500',
                            '$500 - $1,500',
                            '$1,500 - $5,000',
                            'Más de $5,000'
                        ];

                        foreach ($rangos as $rango):

                        ?>

                            <option
                                value="<?= htmlspecialchars(
                                    $rango,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                <?= (($old['presupuesto'] ?? '') === $rango)
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= htmlspecialchars(
                                    $rango,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- =========================
                     MENSAJE
                ========================== -->
                <div class="<?= field_class('mensaje', $errores) ?>">

                    <label for="mensaje">

                        Cuéntanos sobre tu proyecto

                        <span class="required">*</span>

                    </label>


                    <textarea
                        id="mensaje"
                        name="mensaje"
                        maxlength="600"
                        placeholder="Ej. Necesito una tienda en línea para vender productos artesanales, con pago con tarjeta y catálogo de al menos 50 productos."
                        required
                    ><?= old('mensaje', $old) ?></textarea>


                    <span class="error-msg">
                        <?= htmlspecialchars(
                            $errores['mensaje']
                            ?? 'Cuéntanos brevemente qué necesitas (mínimo 20 caracteres).',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                </div>


                <!-- CONTADOR -->
                <div
                    class="char-count"
                    id="charCount"
                >
                    0 / 600
                </div>


                <!-- BOTÓN -->
                <button
                    type="submit"
                    class="btn btn--primary btn--block"
                    id="submitBtn"
                >
                    Enviar solicitud
                </button>

            </form>

        </div>

    </div>

</section>


<!-- =========================
     MAPA / UBICACIÓN
========================= -->
<section class="section bg-surface">

    <div class="container">

        <div
            style="text-align:center; margin-bottom:30px;"
        >

            <span class="eyebrow">
                Nuestra ubicación
            </span>

            <h2>
                Encuéntranos en La Vega
            </h2>

            <p>
                Nuestra oficina está ubicada en las instalaciones
                de UCATECI, La Vega, República Dominicana.
            </p>

        </div>


        <!-- MAPA -->
        <div class="contact-map">

            <iframe
                src="https://www.google.com/maps?q=UCATECI,+La+Vega,+Republica+Dominicana&output=embed"
                width="100%"
                height="420"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        </div>

    </div>

</section>


<!-- =========================
     FOOTER
========================= -->
<?php require_once __DIR__ . '/includes/footer.php'; ?>


<!-- =========================
     JAVASCRIPT
========================= -->
<script>

document.addEventListener('DOMContentLoaded', function () {

    const mensaje = document.getElementById('mensaje');
    const charCount = document.getElementById('charCount');
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');


    /*
     * CONTADOR DE CARACTERES
     */
    function actualizarContador() {

        if (!mensaje || !charCount) {
            return;
        }

        const cantidad = mensaje.value.length;

        charCount.textContent = cantidad + ' / 600';

    }


    if (mensaje) {

        mensaje.addEventListener(
            'input',
            actualizarContador
        );

        actualizarContador();

    }


    /*
     * VALIDACIÓN DEL FORMULARIO
     */
    if (form) {

        form.addEventListener('submit', function (event) {

            let valido = true;


            /*
             * NOMBRE
             */
            const nombre = document.getElementById('nombre');

            if (nombre && nombre.value.trim().length < 2) {

                nombre.closest('.field')?.classList.add('has-error');

                valido = false;

            }


            /*
             * CORREO
             */
            const correo = document.getElementById('correo');

            if (
                correo &&
                !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(
                    correo.value.trim()
                )
            ) {

                correo.closest('.field')?.classList.add('has-error');

                valido = false;

            }


            /*
             * SERVICIO
             */
            const servicio = document.getElementById('servicio');

            if (
                servicio &&
                !servicio.value
            ) {

                servicio.closest('.field')?.classList.add('has-error');

                valido = false;

            }


            /*
             * MENSAJE
             */
            if (
                mensaje &&
                mensaje.value.trim().length < 20
            ) {

                mensaje.closest('.field')?.classList.add('has-error');

                valido = false;

            }


            /*
             * EVITA ENVIAR SI HAY ERRORES
             */
            if (!valido) {

                event.preventDefault();

                const primerError =
                    document.querySelector('.has-error input, .has-error select, .has-error textarea');

                if (primerError) {

                    primerError.focus();

                }

                return;

            }


            /*
             * CAMBIA EL TEXTO DEL BOTÓN
             */
            if (submitBtn) {

                submitBtn.disabled = true;

                submitBtn.textContent = 'Enviando...';

            }

        });

    }


    /*
     * ELIMINA EL ERROR CUANDO EL USUARIO
     * COMIENZA A CORREGIR EL CAMPO
     */
    const campos = form
        ? form.querySelectorAll('input, select, textarea')
        : [];

    campos.forEach(function (campo) {

        campo.addEventListener('input', function () {

            const field = campo.closest('.field');

            if (field) {

                field.classList.remove('has-error');

            }

        });


        campo.addEventListener('change', function () {

            const field = campo.closest('.field');

            if (field) {

                field.classList.remove('has-error');

            }

        });

    });

});

</script>