<section id="contact" class="">

  <h1 class="fw-bold animate-on-scroll" data-animate="fade-down">Contacto</h1>

  <div class="contact-wrapper">

    <!-- Left contact page -->
    <form id="contact-form" class="form-horizontal animate-on-scroll" data-animate="slide-right" role="form">

      <div class="form-group animate-on-scroll" data-animate="fade-up" data-delay="100">
        <div class="col-sm-12">
          <input type="text" class="form-control" id="name" placeholder="NOMBRE" name="name" value="" required>
        </div>
      </div>

      <div class="form-group animate-on-scroll" data-animate="fade-up" data-delay="200">
        <div class="col-sm-12">
          <input type="email" class="form-control" id="email" placeholder="EMAIL" name="email" value="" required>
        </div>
      </div>

      <div class="form-group animate-on-scroll" data-animate="fade-up" data-delay="300">
        <div class="col-sm-12">
          <textarea class="form-control" id="message" rows="10" placeholder="MENSAJE" name="message" required></textarea>
        </div>
      </div>
      
      <div class="form-group animate-on-scroll" data-animate="fade-up" data-delay="400">
        <div class="col-sm-12">
          <button class="btn btn-primary send-button" id="submit" type="submit" value="SEND">
            <div class="alt-send-button">
              <i class="fa fa-paper-plane"></i><span class="send-text">ENVIAR</span>
            </div>
          </button>
        </div>
      </div>

    </form>

    <!-- Right contact info -->
    <div class="direct-contact-container animate-on-scroll" data-animate="slide-left">

      <ul class="contact-list">
        <li class="list-item animate-on-scroll" data-animate="fade-up" data-delay="100">
          <i class="fa fa-map-marker fa-2x"></i>
          <span class="contact-text place">
            <a href="" title="Visitanos!">Carr. a Ilobasco, Ilobasco</a>
          </span>
        </li>
        <li class="list-item animate-on-scroll" data-animate="fade-up" data-delay="200">
          <i class="fa fa-phone fa-2x"></i>
          <span class="contact-text phone">
            <a href="tel:+50372405056" title="Give me a call">(+503) 7240-5056</a>
          </span>
        </li>
        <li class="list-item animate-on-scroll" data-animate="fade-up" data-delay="300">
          <i class="fa fa-envelope fa-2x"></i>
          <span class="contact-text gmail">
            <a href="mailto:karla.carranza@catolica.edu.sv" title="Send me an email">karla.carranza@catolica.edu.sv</a>
          </span>
        </li>
      </ul>

      <hr class="animate-on-scroll" data-animate="fade-in" data-delay="400">
      
      <ul class="social-media-list animate-on-scroll" data-animate="fade-up" data-delay="500">
        <li><a href="#" target="_blank" class="contact-icon">
            <i class="bi bi-github"></i></a>
        </li>
        <li><a href="#" target="_blank" class="contact-icon">
            <i class="bi bi-twitter"></i></a>
        </li>
        <li><a href="#" target="_blank" class="contact-icon">
            <i class="bi bi-instagram"></i></a>
        </li>
      </ul>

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
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px"
  });

  elements.forEach(el => observer.observe(el));
});
</script>

<style>
/* ===== ANIMACIONES PERSONALIZADAS ===== */
.animate-on-scroll {
  opacity: 0;
  transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.animate-on-scroll.animated {
  opacity: 1;
}

/* Fade Down - Para título */
.animate-on-scroll[data-animate="fade-down"] {
  transform: translateY(-30px);
}

.animate-on-scroll[data-animate="fade-down"].animated {
  transform: translateY(0);
}

/* Fade Up - Para elementos individuales */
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
  transform: translateX(-50px);
}

.animate-on-scroll[data-animate="slide-right"].animated {
  transform: translateX(0);
}

/* Slide Left - Desde la derecha */
.animate-on-scroll[data-animate="slide-left"] {
  transform: translateX(50px);
}

.animate-on-scroll[data-animate="slide-left"].animated {
  transform: translateX(0);
}

/* ===== CONTACT SECTION ===== */
#contact {
  position: relative;
  padding: 60px 20px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  overflow: hidden;
}

#contact::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
    background-image: url("./assets/img/contacto.jpg");
   background-size: cover;
  background-position: center;
  filter: blur(8px);
  transform: scale(1.1);
  z-index: -1;
}

#contact::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: -1;
}

#contact h1 {
  text-align: center;
  font-size: 2.5rem;
  margin-bottom: 40px;
  color: white;
  position: relative;
  font-family: 'Times New Roman', Times, serif;
}

#contact h1::after {
  content: "";
  display: block;
  width: 60px;
  height: 4px;
  background: #e1ad60ff;
  margin: 12px auto 0;
  border-radius: 2px;
  animation: expandLine 1s ease forwards;
  animation-delay: 0.5s;
  transform: scaleX(0);
}

@keyframes expandLine {
  to {
    transform: scaleX(1);
  }
}

.contact-wrapper {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  gap: 40px;
  flex-wrap: nowrap;
}

/* ===== FORM STYLING ===== */
#contact-form {
  flex: 1 1 50%;
  max-width: 500px;
}

#name,
#email,
#message {
  color: white;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  transition: all 0.3s ease;
}

.form-control::placeholder {
  color: #e3dbdbff;
  opacity: 1;
}

#contact-form .form-control {
  border-radius: 8px;
  padding: 12px;
  margin-bottom: 20px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  transition: all 0.3s ease;
}

#contact-form .form-control:hover {
  border-color: #e1ad60ff;
  background: rgba(255, 255, 255, 0.15);
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(225, 173, 96, 0.2);
}

#contact-form .form-control:focus {
  border-color: #e1ad60ff;
  background: rgba(255, 255, 255, 0.15);
  box-shadow: 0 0 20px rgba(225, 173, 96, 0.4);
  transform: translateY(-2px);
}

.send-button {
  width: 100%;
  padding: 18px;
  font-size: 1.1rem;
  border-radius: 10px;
  font-weight: bold;
  text-transform: uppercase;
  background: linear-gradient(135deg, #e1ad60ff, #d89762ff);
  border: none;
  color: #fff;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
}

.send-button::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.3);
  transform: translate(-50%, -50%);
  transition: width 0.6s, height 0.6s;
}

.send-button:hover::before {
  width: 300px;
  height: 300px;
}

.send-button:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 30px rgba(225, 173, 96, 0.5);
}

.send-button:active {
  transform: translateY(-1px);
}

.alt-send-button {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  position: relative;
  z-index: 1;
}

.send-button i {
  transition: transform 0.3s ease;
}

.send-button:hover i {
  transform: translateX(5px) rotate(15deg);
}

/* ===== RIGHT SIDE CONTACT INFO ===== */
.direct-contact-container {
  flex: 1 1 40%;
  max-width: 400px;
}

.contact-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 15px;
  padding: 0;
  margin: 20px 0;
}

.list-item {
  display: flex;
  align-items: center;
  gap: 15px;
  font-size: 1rem;
  color: white;
  padding: 12px;
  border-radius: 8px;
  transition: all 0.3s ease;
  width: 100%;
}

.list-item:hover {
  background: rgba(225, 173, 96, 0.2);
  transform: translateX(10px);
  box-shadow: 0 5px 15px rgba(225, 173, 96, 0.3);
}

.list-item i {
  min-width: 30px;
  text-align: center;
  color: #e1ad60ff;
  transition: transform 0.3s ease;
}

.list-item:hover i {
  transform: scale(1.2) rotate(5deg);
}

.list-item a {
  text-decoration: none;
  color: inherit;
  font-weight: 500;
}

.list-item a:hover {
  color: #e1ad60ff;
}

/* ===== SOCIAL ICONS ===== */
.social-media-list {
  display: flex;
  gap: 15px;
  padding: 0;
  margin: 2px 0;
  list-style: none;
  justify-content: center;
}

.social-media-list li {
  background-color: transparent;
  justify-content: center;
}

.social-media-list li:hover {
  transform: translateY(-5px);
    background-color: transparent;
    list-style: none;
}

.contact-icon {
  font-size: 1.8rem;
  color: #e1ad60ff;
  width: 50px;
  height: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: rgba(225, 173, 96, 0.1);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.contact-icon:hover {
  color: white;
  background: linear-gradient(135deg, #e1ad60ff, #d89762ff);
  transform: rotate(360deg) scale(1.1);
  box-shadow: 0 8px 20px rgba(225, 173, 96, 0.4);
}

.direct-contact-container hr {
  border-color: rgba(225, 173, 96, 0.3);
  margin: 30px 0;
  transition: border-color 0.3s ease;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .contact-wrapper {
    flex-direction: column;
    align-items: center;
  }
  
  #contact-form,
  .direct-contact-container {
    max-width: 100%;
    flex: 1 1 100%;
  }
  
  .contact-list {
    align-items: center;
  }
  
  .list-item {
    justify-content: center;
  }
}
</style>