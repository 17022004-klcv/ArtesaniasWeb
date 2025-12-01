<!-- Site footer -->
<footer class="site-footer">
  <div class="container">
    <div class="row">

      <!-- Sección del mapa -->
      <div class="col-sm-12 col-md-4 footer-section">
        <h6>Mas cerca de ti!</h6>
        <div class="map-container">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5558.796612234895!2d-88.86231252229004!3d13.838613500000006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f635fa8bc641533%3A0xc23ac39bf9bffb12!2sArtesan%C3%ADas%20Ilobasco!5e1!3m2!1ses!2ssv!4v1758202160923!5m2!1ses!2ssv"
            style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
      <!-- Sección de información sobre artesanías -->
      <div class="col-sm-12 col-md-5 footer-section">
        <h6>Sobre Nosotros</h6>
        <p class="text-justify">
          En <strong>Artesanías Ilobasco</strong> nos dedicamos a preservar y promover la rica tradición artesanal
          de El Salvador. Cada pieza es elaborada a mano por talentosos artesanos locales, combinando
          técnicas ancestrales con diseños contemporáneos. Nuestras creaciones reflejan la cultura,
          el color y la pasión de nuestra tierra.
        </p>
        <p class="text-justify">
          Visitanos y descubre piezas únicas que cuentan historias y llevan el alma de nuestras manos salvadoreñas.
        </p>
      </div>

      <!-- Sección de contacto -->
      <div class="col-xs-6 col-md-3 footer-section">
        <h6>Contactanos!</h6>
        <br>
        <ul class="footer-links">
          <li><a href="tel:+50372405056"><i class="bi bi-telephone-fill"></i> +503 7240-5056</a></li> <br>
          <li><a href="mailto:karla.carranza@catolica.edu.sv"><i class="bi bi-envelope-check-fill"></i> karla.carranza@catolica.edu.sv</a></li> <br>
          <li><a href="#"><i class="bi bi-geo-fill"></i> Carr. a Ilobasco, Ilobasco</a></li>
        </ul>
      </div>
    </div>
    <hr>
  </div>

  <div class="container">
    <div class="row">
      <div class="col-md-8 col-sm-6 col-xs-12">
        <p class="copyright-text">Copyright &copy; 2025 All Rights Reserved by
          <a href="#">Karla-Carranza</a>.
        </p>
      </div>

      <div class="col-md-4 col-sm-6 col-xs-12">
        <ul class="social-icons">
          <li><a class="facebook" href="#"><i class="bi bi-facebook"></i></a></li>
          <li><a class="twitter" href="#"><i class="bi bi-twitter"></i></a></li>
          <li><a class="dribbble" href="#"><i class="bi bi-dribbble"></i></a></li>
          <li><a class="linkedin" href="#"><i class="bi bi-linkedin"></i></a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .site-footer {
    background-color: #26272b;
    padding: 45px 0 20px;
    font-size: 15px;
    line-height: 24px;
    color: #737373;
    margin-top: auto;
  }

  .site-footer hr {
    border-top-color: #bbb;
    opacity: 0.5
  }

  .site-footer hr.small {
    margin: 20px 0
  }

  .site-footer h6 {
    color: #fff;
    font-size: 16px;
    text-transform: uppercase;
    margin-top: 5px;
    letter-spacing: 2px;
    margin-bottom: 20px;
    transition: color 0.3s ease;
  }

  .site-footer a {
    color: #737373;
  }

  .site-footer a:hover {
    color: #e1ad60ff;
    text-decoration: none;
  }

  .site-footer p {
    text-align: justify;
    line-height: 1.8;
  }

  /* === ANIMACIÓN HOVER EN SECCIONES DEL FOOTER === */
  .footer-section {
    transition: transform 0.3s ease;
    padding: 15px;
    border-radius: 8px;
  }

  .footer-section:hover {
    transform: translateY(-5px);
  }

  .footer-section:hover h6 {
    color: #e1ad60ff;
  }

  .footer-links {
    padding-left: 0;
    list-style: none
  }

  .footer-links li {
    display: block;
    transition: transform 0.2s ease;
  }

  .footer-links li:hover {
    transform: translateX(5px);
  }

  .footer-links a {
    color: #737373;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .footer-links a i {
    transition: transform 0.3s ease;
  }

  .footer-links a:hover i {
    transform: scale(1.2);
  }

  .footer-links a:active,
  .footer-links a:focus,
  .footer-links a:hover {
    color: #e1ad60ff;
    text-decoration: none;
  }

  .footer-links.inline li {
    display: inline-block
  }

  .site-footer .social-icons {
    text-align: right
  }

  .site-footer .social-icons a {
    width: 40px;
    height: 40px;
    line-height: 40px;
    margin-left: 6px;
    margin-right: 0;
    border-radius: 100%;
    background-color: #33353d
  }

  .copyright-text {
    margin: 0
  }

  /* === MAPA RESPONSIVO === */
  .map-container {
    position: relative;
    width: 100%;
    max-width: 100%;
    padding-bottom: 56.25%;
    height: 0;
    overflow: hidden;
    border-radius: 10px;
    margin-top: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .map-container:hover {
    transform: scale(1.02);
    box-shadow: 0 5px 15px rgba(51, 102, 204, 0.3);
  }

  .map-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
  }

  @media (max-width:991px) {
    .site-footer [class^=col-] {
      margin-bottom: 30px
    }
  }

  @media (max-width:767px) {
    .site-footer {
      padding-bottom: 0
    }

    .site-footer .copyright-text,
    .site-footer .social-icons {
      text-align: center
    }
  }

  .social-icons {
    padding-left: 0;
    margin-bottom: 0;
    list-style: none
  }

  .social-icons li {
    display: inline-block;
    margin-bottom: 4px
  }

  .social-icons li.title {
    margin-right: 15px;
    text-transform: uppercase;
    color: #96a2b2;
    font-weight: 700;
    font-size: 13px
  }

  .social-icons a {
    background-color: #eceeef;
    color: #818a91;
    font-size: 16px;
    display: inline-block;
    line-height: 44px;
    width: 44px;
    height: 44px;
    text-align: center;
    margin-right: 8px;
    border-radius: 100%;
    transition: all .3s ease;
  }

  /* Animación de pulso en hover para iconos sociales */
  .social-icons a:hover {
    color: #fff;
    animation: pulse 0.6s ease;
  }

  @keyframes pulse {
    0% {
      transform: scale(1);
    }
    50% {
      transform: scale(1.1);
    }
    100% {
      transform: scale(1);
    }
  }

  .social-icons a.facebook:hover {
    background-color: #ffc966
  }

  .social-icons a.twitter:hover {
    background-color: #ffb733
  }

  .social-icons a.linkedin:hover {
    background-color: #ffa500

  }

  .social-icons a.dribbble:hover {
    background-color: #cc8400;
  }

  @media (max-width:767px) {
    .social-icons li.title {
      display: block;
      margin-right: 0;
      font-weight: 600
    }
  }
</style>