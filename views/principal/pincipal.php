 <video class="video-fondo" style="width: 100%; height: auto;" autoplay muted loop>
   <source src="./assets/video/video-banner.mp4" type="video/mp4">
   Tu navegador no soporta la reproducción de video.
 </video>
 <hr class="mt-5" style="border: 1px solid #ccc; width: 80%; margin-left: 10%">
 <!-- font awesome cdn -->
 <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.3/css/all.css" integrity="sha384-SZXxX4whJ79/gErwcOYf+zWLeJdY/qpuqC4cAa9rOGUstPomtqpuNWT9wdPEn2fk" crossorigin="anonymous">
 <!-- heading -->
 <h1 class="heading animate-on-scroll" data-animate="animate__flipInY">Productos Destacados</h1>
 <!-- main container -->
 <div class="card-group" >
   <!-- card 1 -->
   <div class="card animate-on-scroll" data-animate="animate__flipInX" id="card1">
     <!--  visible image -->
     <img class="v-image" src="./assets/img/product1.jpg" alt="card-image">
     <!--  card inner section  (visible on hover)-->
     <div class="inner-card">
       <!-- card title -->
       <h2 class="card-title">
         Collar artesanal</h2>
       <!-- card short description -->
       <p class="card-describe">
         Collar elaborado a mano con lana suave y color azul cielo.
       </p>
       <!-- card clickable link -->
       <a href="#" class="card-link"><i class="fa fa-heart"></i></a>
     </div>
   </div>
   <!-- card 2 -->
   <div class="card animate-on-scroll" data-animate="animate__flipInX" id="card2">
     <!--  visible image -->
     <img class="v-image" src="./assets/img/product2.jpg" alt="card-image">
     <!--  card inner section  (visible on hover)-->
     <div class="inner-card">
       <!-- card title -->
       <h2 class="card-title">Camiseta de Tela</h2>
       <!-- card short description -->
       <p class="card-describe">
         Camisas tejidas a base de hilos de algodón, lino, cotoné o seda natural.
       </p>
       <!-- card clickable link -->
       <a href="#" class="card-link"><i class="fa fa-heart" aria-hidden="true"></i></a>
     </div>
   </div>
   <!-- card 3 -->
   <div class="card animate-on-scroll" data-animate="animate__flipInX" id="card3">
     <!--  visible image -->
     <img class="v-image" src="./assets/img/product3.jpg" alt="card-image">
     <!--  card inner section  (visible on hover)-->
     <div class="inner-card">
       <!-- card title -->
       <h2 class="card-title">Jarron de Barro</h2>
       <!-- card short description -->
       <p class="card-describe">
         Elaborado de barro y con tecnicas de secado, pintado y barnizado para un mejor acabado
       </p>
       <!-- card clickable link -->
       <a href="#" class="card-link"><i class="fa fa-heart" aria-hidden="true"></i></a>
     </div>
   </div>
 </div>


 <!-- Seccion>= -->
<section class="vision-section py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4 text-center mb-4 mb-md-0 animate-on-scroll" data-animate="animate__fadeInLeft">
        <img src="./assets/img/gerente.png" alt="Gerente de La Orellana" class="img-fluid gerente-img rounded-circle">
      </div>

      <div class="col-md-8 animate-on-scroll" data-animate="animate__fadeInRight">
        <div class="vision-content p-4 p-lg-5">
          <h2 class="vision-title mb-4">Nuestra Visión</h2>
          <blockquote class="vision-quote">
            <p class="lead">“Nuestra visión es seguir brindando productos elaborados con la más alta calidad en nuestro país, para que puedas tener, regalar o enviar un lindo detalle a esa persona tan especial que tienes.”</p>
            <footer class="vision-author">- Gerente</footer>
          </blockquote>
        </div>
      </div>
    </div>
  </div>
</section>

 <style>
   /* google fonts */
   @import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400;1,600;1,700;1,800&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');

   /*  
  font-family: 'Open Sans', sans-serif;
  font-family: 'Roboto', sans-serif;
    */
   /* varible */
   :root {
     /* fonts */
     --font1: 'Open Sans', sans-serif;
     --font2: 'Roboto', sans-serif;
   }

   /* global styles */
   * {
     box-sizing: border-box;
     margin: 0;
     padding: 0;
   }

   /* heading */
   .heading {
     color: #111;
     font: 800 3.3rem var(--font1);
     margin: 2rem 0;
     text-align: center;
     text-transform: capitalize;
   }

   /* card group */
   .card-group {
     display: flex;
     flex-direction: column;
     justify-content: space-between;
     margin: 2rem auto;
     text-align: center;
     width: 90%;
   }

   /* card */
   .card {
     border-radius: 1.1rem;
     margin: 1rem 1rem;
     position: relative;
     height: 20rem;
     width: 20rem;
   }

   /* card image */
   .card .v-image {
     border-radius: 1.1rem;
     height: 100%;
     width: 100%;
   }

   .card .inner-card {
    backdrop-filter: blur(.3rem);
     -webkit-backdrop-filter: blur(.3rem);
     box-shadow: .1rem .1rem .2rem .1rem #ddd;
     border-radius: 1.1rem;
     display: none;
     position: absolute;
     top: 0;
     left: 0;
     height: 100%;
      transition: all 1s ease-out;
   }
   
   .card:hover>.inner-card {
     display: block;
    
   }

   .inner-card .card-title {
     color: #fff;
     font: 700 1.4rem/1.4 var(--font1);
     padding: 1.5rem .5rem .8rem;
     text-transform: capitalize;
   }

   .inner-card .card-describe {
     color: #ddd;
     font: 500 1.1rem/1.4 var(--font2);
     padding: .8rem .5rem .8rem;
   }

   .inner-card .card-link {
     background: tomato;
     border-radius: 3rem;
     color: #fff;
     display: block;
     margin: .5rem auto;
     text-decoration: none;
     height: 3rem;
     width: 3rem;
   }

   .inner-card .card-link i {
     font-size: 1.4rem;
     padding: .8rem 0;
   }

   /* media query */
   @media only screen and (min-width: 600px) {
     .card-group {
       flex-direction: row;
     }

     .card {
       vertical-align: top;
       height: 25rem;
       width: 25rem;
     }
   }
 </style>

 <script>
  document.addEventListener("DOMContentLoaded", function() {
    const elements = document.querySelectorAll(".animate-on-scroll");

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const animation = el.dataset.animate;
          el.classList.add("animate__animated", animation);
          observer.unobserve(el); // para que solo se anime una vez
        }
      });
    }, {
      threshold: 0.2 // 20% visible para activar animación
    });

    elements.forEach(el => observer.observe(el));
  });
</script>
