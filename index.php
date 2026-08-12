<?php
$page_title = 'Inicio';
$page_description = 'Soft MYE: desarrollo de páginas web, aplicaciones móviles y sistemas a la medida con metodologías ágiles y acompañamiento cercano.';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid hero-grid--centered">
    <div>
      <span class="eyebrow">Desarrollo de software a la medida</span>
      <h1>Convertimos tu idea en <em>software</em> que tus clientes usan todos los días.</h1>
      <p class="hero-lead">Diseñamos páginas web, aplicaciones móviles y sistemas a la medida para personas, pymes e instituciones, con metodologías ágiles, calidad técnica y un acompañamiento cercano en cada sprint.</p>
      <div class="hero-actions">
        <a href="contacto.php" class="btn btn--primary">Cuéntanos tu proyecto</a>
        <a href="proyectos.php" class="btn btn--ghost">Ver proyectos realizados</a>
      </div>
      <div class="hero-stats">
        <div><strong>40+</strong><span>clientes en cartera</span></div>
        <div><strong>2 sem.</strong><span>por sprint (Scrum)</span></div>
        <div><strong>24h</strong><span>respuesta de soporte</span></div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-surface">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Quiénes somos</span>
      <h2>Cercanía y agilidad, sin perder el rigor técnico.</h2>
    </div>
    <div class="value-row">
      <div class="v-label">Misión</div>
      <div class="v-text"><p>Desarrollamos páginas web, aplicaciones móviles y sistemas a la medida que impulsan la transformación digital de personas, pymes e instituciones, combinando innovación, calidad técnica y seguridad, mientras brindamos acompañamiento cercano y personalizado durante cada etapa para garantizar soluciones eficientes, funcionales y adaptadas.</p></div>
    </div>
    <div class="value-row">
      <div class="v-label">Visión</div>
      <div class="v-text"><p>Ser la empresa de desarrollo de software de referencia en la región, reconocida por impulsar la transformación digital de personas, pymes e instituciones mediante soluciones innovadoras a la medida y productos tecnológicos propios, respaldados por un equipo altamente capacitado, en constante crecimiento y comprometido con la excelencia y la confianza de nuestros clientes.
</p></div>
    </div>
    <div class="value-row">
      <div class="v-label">Filosofía</div>
      <div class="v-text"><p> En Soft MYE creamos tecnologías a medida que resuelven problemas reales. Mediante agilidad, cercanía y honestidad, diseñamos soluciones funcionales y humanas que transforman ideas en valor real para cada cliente. 
</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Nuestros valores</span>
      <h2>Lo que no negociamos en ningún proyecto.</h2>
    </div>
    <div class="grid grid--3">
      <div class="card reveal">
        <span class="tag">Compromiso</span>
        <p>Cumplimiento de tiempos y acuerdos pactados con cada cliente, respaldado por políticas internas claras (contrato firmado y anticipo antes de iniciar cualquier proyecto).  </p>
      </div>
      <div class="card reveal">
        <span class="tag">Honestidad</span>
        <p>Transparencia en cotizaciones y procesos, sin costos ocultos ni promesas que no se puedan cumplir. 
</p>
      </div>
      <div class="card reveal">
        <span class="tag">Trabajo en equipo</span>
        <p>Colaboración entre ventas, desarrollo y soporte, con revisión cruzada de código (code review) como práctica estándar antes de cada entrega.
</p>
      </div>
      <div class="card reveal">
        <span class="tag">Orientación al cliente</span>
        <p>Soluciones diseñadas a la medida de cada necesidad, con seguimiento quincenal durante el desarrollo y soporte técnico posterior a la entrega. 
</p>
      </div>
      <div class="card reveal">
        <span class="tag">Mejora continua</span>
        <p> Actualización constante de conocimientos y herramientas, mediante capacitaciones internas mensuales y evaluaciones anuales de desempeño. 
</p>
      </div>
      <div class="card reveal">
        <span class="tag">Innovación</span>
        <p>Búsqueda constante de nuevas soluciones tecnológicas, reflejada en  la actualización continua de herramientas y en la meta de desarrollar productos propios (SaaS). 
</p>
      </div>
    </div>
  </div>
</section>

<section class="section bg-surface">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Cómo trabajamos</span>
      <h2>Un sprint típico con Soft MYE.</h2>
    </div>
    <div class="process">
      <div class="process-step reveal"><div class="step-num">1</div><h4>Levantamiento</h4><p>Formato estandarizado de requerimientos y firma de contrato con anticipo del 50%.</p></div>
      <div class="process-step reveal"><div class="step-num">2</div><h4>Sprint de 2 semanas</h4><p>Dailies, desarrollo y revisión cruzada de código (code review) antes de cada entrega.</p></div>
      <div class="process-step reveal"><div class="step-num">3</div><h4>Seguimiento quincenal</h4><p>Reunión con el cliente para validar avances y ajustar el alcance si hace falta.</p></div>
      <div class="process-step reveal"><div class="step-num">4</div><h4>Entrega y soporte</h4><p>Despliegue a producción y soporte técnico con respuesta en 24 horas hábiles.</p></div>
    </div>
  </div>
</section>

<section class="section bg-ink">
  <div class="container" style="text-align:center;">
    <h2 style="max-width:26ch;margin:0 auto 18px;">¿Tienes un proyecto en mente? Hablemos de cómo construirlo.</h2>
    <p style="max-width:50ch;margin:0 auto 28px;">Cuéntanos qué necesitas y te contactamos con una propuesta técnica, sin compromiso.</p>
    <a href="contacto.php" class="btn btn--light">Llenar formulario de contacto</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>