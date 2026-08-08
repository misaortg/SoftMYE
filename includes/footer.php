  <footer class="site-footer bg-ink">
    <div class="container">
      <div class="footer-grid">
        <div>
           <a href="index.php" class="brand">
      <img src="assets/img/myelogo.png" alt="Soft MYE" class="brand-logo">
    <span> Soft MYE</span>
         
          </a>
          <p style="max-width:32ch;">Desarrollamos páginas web, aplicaciones móviles y sistemas a la medida que impulsan el crecimiento digital de personas, pymes e instituciones.</p>
        </div>
        <div>
          <h5>Navegación</h5>
          <ul>
            <?php foreach ($nav_items as $href => $label): ?>
              <li><a href="<?= $href ?>"><?= $label ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <h5>Servicios</h5>
          <ul>
            <li><a href="servicios.php#paginas-web">Páginas web</a></li>
            <li><a href="servicios.php#apps-moviles">Apps móviles</a></li>
            <li><a href="servicios.php#sistemas-medida">Sistemas a medida</a></li>
            <li><a href="servicios.php#mantenimiento-soporte">Soporte técnico</a></li>
          </ul>
        </div>
        <div>
          <h5>Contacto</h5>
          <ul>
            <li><a href="mailto:contacto@softmye.com">contacto@softmye.com</a></li>
            <li><a href="tel:+18095550123">+1 (809) 123-4567</a></li>
            <li><a href="#">La Vega, República Dominicana</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© <?= date('Y') ?> Soft MYE. Todos los derechos reservados.</span>
        <span>Misael Ortega, Yariel Placencia y Eduardo Estrella.</span>
      </div>
    </div>
  </footer>

<script src="assets/js/main.js"></script>
</body>
</html>
