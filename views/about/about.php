<div class="container about-section d-flex flex-column-reverse flex-md-row justify-content-center align-items-center mt-4 p-4 shadow rounded animate-on-scroll" data-animate="fade-up">
  <img src="./assets/img/artesanos.jpg" class="about-img img-fluid rounded shadow mt-3 mt-md-0" alt="Acerca de nosotros">

  <div class="about-text ms-md-4 ml-3">
    <h4 class="fw-bold mb-3" style="color: #d38e4a;">Acerca de Nosotros</h4>
    <p class="fw-semibold">
      Somos una tienda 100% salvadoreña fundada en el estado de Nueva York con el propósito de enfatizar nuestra cultura y tradición a través de nuestros productos.
    </p>
    <p class="fw-semibold">
      Contamos con 2 sucursales: el rinconcito 1 en Uniondale NY y el rinconcito en Hempstead NY, las cuales han recibido el apoyo de nuestra gente. Es por eso que nos hemos inspirado en crear el rinconcito online para poder expandir nuestro mercado latino y, con la ayuda de Dios, poder llegar a más personas en todo Estados Unidos, para que puedan obtener y disfrutar de nuestros productos elaborados con amor, nostalgia, talento y dedicación de nuestros compatriotas.
    </p>
  </div>
</div>


<section class="vision_mission_section animate-on-scroll" data-animate="fade-in" style="margin-left: 3.5rem; margin-right: 3.5rem">
  <div class="right_bg">
    <img class="img-fluid vission" src="./assets/img/accesorio1.jpg" alt="">
  </div>
  <div class="left_bg">
    <img class="img-fluid" src="./assets/img/camisa1.jpg" alt="">
  </div>
  <div class="container">
    <div class="row">
      <div class="col-lg-6 animate-on-scroll" data-animate="slide-right">
        <div class="vision">
          <h2 class="m-3">Nuestra Visión</h2>
          <p class="m-3">Nuestra misión es crear productos artesanales auténticos y de alta calidad que no solo embellezcan los espacios, sino que también transmitan historia, identidad y cultura. Nos dedicamos a rescatar técnicas tradicionales, darles vida con un enfoque contemporáneo y compartirlas con el mundo, promoviendo el valor de lo hecho a mano, el respeto por nuestras raíces y el compromiso con el desarrollo sostenible de nuestras comunidades artesanas.</p>
        </div>
      </div>
      <div class="col-lg-6 animate-on-scroll" data-animate="slide-left">
        <div class="mission">
          <h2 class="m-3">Nuestra Misión</h2>
          <p class="m-3">Aspiramos a ser reconocidos como un referente de la artesanía salvadoreña a nivel nacional e internacional, destacándonos por la creatividad, el detalle y la calidez humana que imprimimos en cada pieza. Soñamos con un futuro donde el arte popular sea valorado como patrimonio vivo, y donde más personas elijan productos conscientes, apoyando a los artesanos y fortaleciendo nuestras tradiciones para que perduren en el tiempo.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container my-5 animate-on-scroll" data-animate="fade-up">
  <h2 class="text-center mb-4">Nuestros Valores</h2>
  <div class="row text-center">
    <div class="container d-flex justify-content-center">
      <div class="col-md-5 mb-4 animate-on-scroll" data-animate="fade-up" data-delay="100">
        <div class="value-card border p-4 rounded shadow-sm h-100 bg-light">
          <i class="fa fa-heart value-icon"></i>
          <h5 class="mb-3 mt-3">Pasión por lo artesanal</h5>
          <p class="mb-0">Amamos lo que hacemos y lo reflejamos en cada detalle de nuestras piezas.</p>
        </div>
      </div>
      <div class="col-md-5 mb-4 animate-on-scroll" data-animate="fade-up" data-delay="200">
        <div class="value-card border p-4 rounded shadow-sm h-100 bg-light">
          <i class="fa fa-certificate value-icon"></i>
          <h5 class="mb-3 mt-3">Autenticidad</h5>
          <p class="mb-0">Cada producto es único y representa nuestras raíces culturales.</p>
        </div>
      </div>
    </div>

    <div class="container d-flex justify-content-center">
      <div class="col-md-5 mb-4 animate-on-scroll" data-animate="fade-up" data-delay="300">
        <div class="value-card border p-4 rounded shadow-sm h-100 bg-light">
          <i class="fa fa-handshake-o value-icon"></i>
          <h5 class="mb-3 mt-3">Compromiso</h5>
          <p class="mb-0">Nos comprometemos con la calidad, el respeto y el trabajo justo.</p>
        </div>
      </div>
      <div class="col-md-5 mb-4 animate-on-scroll" data-animate="fade-up" data-delay="400">
        <div class="value-card border p-4 rounded shadow-sm h-100 bg-light">
          <i class="fa fa-users value-icon"></i>
          <h5 class="mb-3 mt-3">Trabajo en comunidad</h5>
          <p class="mb-0">Creemos en la colaboración, el apoyo mutuo y el crecimiento conjunto.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const elements = document.querySelectorAll(".animate-on-scroll");

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const animation = el.dataset.animate;
          const delay = el.dataset.delay || 0;

          setTimeout(() => {
            el.classList.add("animated", animation);
          }, delay);

          observer.unobserve(el);
        }
      });
    }, {
      threshold: 0.15,
      rootMargin: "0px 0px -50px 0px"
    });

    elements.forEach(el => observer.observe(el));
  });
</script>

<style>
  /* === ANIMACIONES PERSONALIZADAS === */
  .animate-on-scroll {
    opacity: 0;
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .animate-on-scroll.animated {
    opacity: 1;
  }

  /* Fade Up - Sutil y elegante */
  .animate-on-scroll[data-animate="fade-up"] {
    transform: translateY(30px);
  }

  .animate-on-scroll[data-animate="fade-up"].animated {
    transform: translateY(0);
  }

  /* Fade In - Simple */
  .animate-on-scroll[data-animate="fade-in"].animated {
    opacity: 1;
  }

  /* Slide Right - Desde la izquierda */
  .animate-on-scroll[data-animate="slide-right"] {
    transform: translateX(-40px);
  }

  .animate-on-scroll[data-animate="slide-right"].animated {
    transform: translateX(0);
  }

  /* Slide Left - Desde la derecha */
  .animate-on-scroll[data-animate="slide-left"] {
    transform: translateX(40px);
  }

  .animate-on-scroll[data-animate="slide-left"].animated {
    transform: translateX(0);
  }

  /* === SECCIÓN ABOUT === */
  .about-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-left: 5px solid #d38e4a;
    transition: all 0.4s ease;
  }

  .about-section:hover {
    box-shadow: 0 8px 25px rgba(211, 142, 74, 0.15) !important;
    transform: translateY(-3px);
  }

  .about-img {
    width: 40%;
    max-width: 400px;
    object-fit: cover;
    height: auto;
    transition: transform 0.5s ease, box-shadow 0.5s ease;
  }

  .about-img:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  }

  .about-text {
    flex: 1;
    text-align: justify;
    line-height: 1.8;
  }

  .about-text h4 {
    position: relative;
    display: inline-block;
    padding-bottom: 10px;
  }

  .about-text h4::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background: #d38e4a;
    transition: width 0.4s ease;
  }

  .about-section:hover .about-text h4::after {
    width: 100%;
  }

  /* === VISIÓN Y MISIÓN === */
  .vision_mission_section {
    position: relative;
    padding: 60px 0;
    background: #fff;
  }

  .left_bg,
  .right_bg {
    position: absolute;
    opacity: 0.55;
    z-index: 0;
 
  }

  .left_bg {
    left: 10px;
    top: 0;
    width: 200px;
       border-radius: 15px;
  }

  .right_bg {
    right: -50px;
    bottom: 0;
    width: 200px;
    border-radius: 45px;
  }

  .vision{
    margin-left: 20px;
  }

   .vision,
  .mission {
    background: rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(5px);
    padding: 20px;
    margin: 0;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    z-index: 1;
  }


  .vision::before,
  .mission::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(211, 142, 74, 0.1), transparent);
    transition: left 0.6s ease;
    z-index: 0;
  }

  .vision:hover::before,
  .mission:hover::before {
    left: 100%;
  }

  .vision:hover,
  .mission:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(236, 179, 121, 0.2);
  }

  .vision h2,
  .mission h2 {
    color: #d38e4a;
    font-weight: 700;
    font-size: 1.8rem;
    position: relative;
    z-index: 2;
  }

  .vision p,
  .mission p {
    color: #2c3e50;
    font-weight: 500;
    line-height: 1.8;
    font-size: 1rem;
    position: relative;
    z-index: 2;
  }


  /* === TARJETAS DE VALORES === */
  .value-card {
    background: white;
    border: 2px solid #f0f0f0 !important;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
  }

  .value-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #d38e4a, #f4a460);
    transform: scaleX(0);
    transition: transform 0.4s ease;
  }

  .value-card:hover::before {
    transform: scaleX(1);
  }

  .value-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 40px rgba(211, 142, 74, 0.25) !important;
    border-color: #d38e4a !important;
  }

  .value-icon {
    font-size: 3rem;
    color: #d38e4a;
    transition: all 0.4s ease;
  }

  .value-card:hover .value-icon {
    transform: scale(1.15) rotate(5deg);
    color: #c17d3a;
  }

  .value-card h5 {
    color: #333;
    font-weight: 600;
    transition: color 0.3s ease;
  }

  .value-card:hover h5 {
    color: #d38e4a;
  }

  .value-card p {
    color: #666;
    line-height: 1.6;
  }

  /* === RESPONSIVE === */
  @media (max-width: 768px) {
    .about-section {
      margin-left: 1rem !important;
      margin-right: 1rem !important;
    }

    .vision_mission_section {
      margin-left: 2rem !important;
      margin-right: 1rem !important;
    }

    .about-img {
      width: 100%;
      max-width: 100%;
    }

    .left_bg,
    .right_bg {
      display: none;
    }

    .vision,
    .mission {
      margin-bottom: 20px;
    }
  }
</style>