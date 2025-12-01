<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../model/modelProducto.php';
// No incluir el controlador aquí: controllerProducto.php es un endpoint que espera
// un parámetro 'accion' cuando se le llama directamente vía HTTP. Incluirlo
// desde una vista causa la excepción "No se recibió ninguna acción".
// Si necesitas llamar a acciones del controlador, hazlo por AJAX/HTTP.


$database = new Database();
$db = $database->conectar();
$producto = new Producto($db);

// Obtener productos por categoría
$accesorios = $producto->obtenerPorCategoria('Accesorios');
$hogar      = $producto->obtenerPorCategoria('Hogar');
$ropa       = $producto->obtenerPorCategoria('Ropa');
$zapatos    = $producto->obtenerPorCategoria('Zapatos');

// (Opcional) los más vendidos
$masVendidos = $producto->obtenerMasVendidos(8);
?>

<img src="./assets/img/banerNuevo.png" alt="" style="width: 100%;">

<!-- Cards Accesorios -->
<div class="container my-5">
  <h2 class="vision-title m-3 mb-5">Accesorios</h2>
  <div class="carousel-container">
    <div class="carousel-track">
      <?php foreach ($accesorios as $item): ?>
        <div class="card h-100 shadow-sm" data-id="<?php echo htmlspecialchars($item['id']); ?>">
          <img src="./uploads/<?php echo htmlspecialchars($item['imagen'] ?? 'sin_imagen.png'); ?>"
            class="card-img-top"
            alt="<?php echo htmlspecialchars($item['nombre']); ?>">
          <div class="card-body p-1">
            <div class="product-details">
              <h4><a href=""><?php echo htmlspecialchars($item['nombre']); ?></a></h4>
              <p class="card-text text-muted small"><?php echo htmlspecialchars($item['categoria']); ?></p>
              <p class="card-text"><?php echo htmlspecialchars($item['detalles']); ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="product-price"><span>$<?php echo number_format($item['precio'], 2); ?></span></div>
                <div class="product-links">
                  <a href="" class="likeBtn"><i class="fa fa-heart"></i></a>
                  <a href="" class="carrito"><i class="fa fa-shopping-cart"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>



<!--Cards Hogar -->
<div class="container my-5">
  <h2 class="vision-title m-3 mb-5">Hogar</h2>
  <div class="carousel-container">
    <div class="carousel-track">
      <?php foreach ($hogar as $item): ?>
        <div class="card h-100 shadow-sm" data-id="<?php echo htmlspecialchars($item['id']); ?>">
          <img src="./uploads/<?php echo htmlspecialchars($item['imagen'] ?? 'sin_imagen.png'); ?>"
            class="card-img-top"
            alt="<?php echo htmlspecialchars($item['nombre']); ?>">
          <div class="card-body p-1">
            <div class="product-details">
              <h4><a href=""><?php echo htmlspecialchars($item['nombre']); ?></a></h4>
              <p class="card-text text-muted small"><?php echo htmlspecialchars($item['categoria']); ?></p>
              <p class="card-text"><?php echo htmlspecialchars($item['detalles']); ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="product-price"><span>$<?php echo number_format($item['precio'], 2); ?></span></div>
                <div class="product-links">
                  <a href="" class="likeBtn"><i class="fa fa-heart"></i></a>
                  <a href="" class="carrito"><i class="fa fa-shopping-cart"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!--Cards Ropa -->
<div class="container my-5">
  <h2 class="vision-title m-3 mb-5">Ropa</h2>
  <div class="carousel-container">
    <div class="carousel-track">
      <?php foreach ($ropa as $item): ?>
        <div class="card h-100 shadow-sm" data-id="<?php echo htmlspecialchars($item['id']); ?>">
          <img src="./uploads/<?php echo htmlspecialchars($item['imagen'] ?? 'sin_imagen.png'); ?>"
            class="card-img-top"
            alt="<?php echo htmlspecialchars($item['nombre']); ?>">
          <div class="card-body p-1">
            <div class="product-details">
              <h4><a href=""><?php echo htmlspecialchars($item['nombre']); ?></a></h4>
              <p class="card-text text-muted small"><?php echo htmlspecialchars($item['categoria']); ?></p>
              <p class="card-text"><?php echo htmlspecialchars($item['detalles']); ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="product-price"><span>$<?php echo number_format($item['precio'], 2); ?></span></div>
                <div class="product-links">
                  <a href="" class="likeBtn"><i class="fa fa-heart"></i></a>
                  <a href="" class="carrito"><i class="fa fa-shopping-cart"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!--Cards Zapatos -->
<div class="container my-5">
  <h2 class="vision-title m-3 mb-5">Zapato</h2>
  <div class="carousel-container">
    <div class="carousel-track">
    <?php foreach ($zapatos as $item): ?>
      <div class="card h-100 shadow-sm" data-id="<?php echo htmlspecialchars($item['id']); ?>">
          <img src="./uploads/<?php echo htmlspecialchars($item['imagen'] ?? 'sin_imagen.png'); ?>"
            class="card-img-top"
            alt="<?php echo htmlspecialchars($item['nombre']); ?>">
          <div class="card-body p-1">
            <div class="product-details">
              <h4><a href=""><?php echo htmlspecialchars($item['nombre']); ?></a></h4>
              <p class="card-text text-muted small"><?php echo htmlspecialchars($item['categoria']); ?></p>
              <p class="card-text"><?php echo htmlspecialchars($item['detalles']); ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="product-price"><span>$<?php echo number_format($item['precio'], 2); ?></span></div>
                <div class="product-links">
                  <a href="" class="likeBtn"><i class="fa fa-heart"></i></a>
                  <a href="" class="carrito"><i class="fa fa-shopping-cart"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
 
    </div>
  </div>
</div>

     <!-- modal de detalles producto-->
     <div class="modal fade" id="detallesModal" tabindex="-1">
         <div class="modal-dialog modal-lg">
             <div class="modal-content">
                 <div class="modal-header bg-warning text-white">
                     <h5 class="modal-title"><i class="bi bi-eye"></i> Detalles del Producto</h5>
                   <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                 </div>
                 <div class="modal-body d-flex ">
                     <div class="container">
                         <p><b>Nombre:</b> <span id="detalleNombre"></span></p>
                         <p><b>Modelo:</b> <span id="detalleModelo"></span></p>
                         <p><b>Categoría:</b> <span id="detalleCategoria"></span></p>
                     </div>
                     <div class="container">
                         <p><b>Precio:</b> $<span id="detallePrecio"></span></p>
                         <p><b>Stock:</b> <span id="detalleStock"></span></p>
                         <p><b>Detalles:</b> <span id="detalleDescripcion"></span></p>

                     </div>
                 </div>
                 <div class="modal-body " style="margin-top: -2rem;">
                     <div class="container">
                         <p><b>Imagenes:</b></p>
                         <div id="detalleImagen"></div>
                     </div>
                 </div>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                  </div>
             </div>
         </div>
     </div>


<!-- SweetAlert2 (already included in links.php) -->


<script>
  // Configuración del Toast
  const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.onmouseenter = Swal.stopTimer;
      toast.onmouseleave = Swal.resumeTimer;
    }
  });

  // Selecciona todos los enlaces con la clase "alert-link"
  // Manejo de favoritos (like) con toggle visual
  document.querySelectorAll(".likeBtn").forEach(el => {
    el.addEventListener("click", function(e) {
      e.preventDefault(); // evita navegación del <a>
      // Alternar estado activo
      const isActive = el.classList.toggle('active');
      Toast.fire({
        icon: "success",
        title: isActive ? "¡Agregado a Favoritos!" : "Eliminado de Favoritos"
      });
    });
  });

  // Manejo de añadir al carrito con toggle visual
  document.querySelectorAll(".carrito").forEach(el => {
    el.addEventListener("click", function(e) {
      e.preventDefault(); // evita navegación del <a>
      const isActive = el.classList.toggle('active');
      Toast.fire({
        icon: "success",
        title: isActive ? "¡Agregado al Carrito!" : "Eliminado del Carrito"
      });
    });
  });
</script>
<script>
  // Manejo de click en cards para mostrar modal de detalles
  (function(){
    // Delegación: escuchar clicks en el documento
    document.addEventListener('click', async function(e){
      const card = e.target.closest('.card[data-id]');
      if (!card) return; // click fuera de una card con data-id

      // Evitar que clicks en botones/links internos (like/carrito) abran el modal
      if (e.target.closest('.likeBtn') || e.target.closest('.carrito') || e.target.tagName === 'A') return;

      e.preventDefault();
      const id = card.dataset.id;
      if (!id) return;

      try {
        const resp = await fetch('./controller/controllerProducto.php?accion=obtener&id=' + encodeURIComponent(id));
        const json = await resp.json();
        if (!json.success) {
          console.error('Error al obtener producto:', json.message || json);
          return;
        }

        const p = json.data;
        // Rellenar campos del modal
        document.getElementById('detalleNombre').textContent = p.nombre || '';
        document.getElementById('detalleModelo').textContent = p.modelo || '';
        document.getElementById('detalleCategoria').textContent = p.categoria || '';
        document.getElementById('detallePrecio').textContent = (p.precio !== undefined) ? parseFloat(p.precio).toFixed(2) : '';
        document.getElementById('detalleStock').textContent = p.stock ?? '';
        document.getElementById('detalleDescripcion').textContent = p.detalles || '';

        // Imágenes: p.imagenes viene como JSON string o como array
        const cont = document.getElementById('detalleImagen');
        cont.innerHTML = '';
        let imgs = [];
        try {
          imgs = (typeof p.imagenes === 'string') ? JSON.parse(p.imagenes || '[]') : (p.imagenes || []);
        } catch(err) {
          imgs = [];
        }

        if (Array.isArray(imgs) && imgs.length) {
          imgs.forEach(src => {
            const img = document.createElement('img');
            img.src = './uploads/' + src;
            img.style.maxWidth = '120px';
            img.style.marginRight = '8px';
            img.className = 'img-thumbnail';
            cont.appendChild(img);
          });
        } else if (p.imagen) {
          const img = document.createElement('img');
          img.src = './uploads/' + p.imagen;
          img.style.maxWidth = '120px';
          img.className = 'img-thumbnail';
          cont.appendChild(img);
        } else {
          cont.textContent = 'Sin imágenes';
        }

        // Mostrar modal (Bootstrap 4)
        $('#detallesModal').modal('show');

      } catch (err) {
        console.error('Error cargando detalles:', err);
      }
    });
  })();
</script>
<style>
  .carousel-container {
    overflow-x: auto;
    /* permite el scroll horizontal */
    white-space: nowrap;
    /* que no bajen de línea */
    padding: 10px;
    scrollbar-width: thin;
    /* Firefox */
    scrollbar-color: #ccc transparent;
  }

  .carousel-container::-webkit-scrollbar {
    height: 8px;
    /* ancho del scroll */
  }

  .carousel-container::-webkit-scrollbar-track {
    background: transparent;
  }

  .carousel-container::-webkit-scrollbar-thumb {
    background-color: #aaa;
    border-radius: 20px;
  }

  .carousel-track {
    display: inline-flex;
    gap: 20px;
  }

  .card {
    flex: 0 0 auto;
    /* que no se reduzcan */
    width: 16rem;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease;
  }

  .card:hover {
    transform: scale(1.05);
  }

  .card img {
    object-fit: cover;
    height: 200px;
  }

  @import url('https://fonts.googleapis.com/css?family=Roboto:400,500,700');

  * {
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }


  body {
    font-family: 'Roboto', sans-serif;
  }

  a {
    text-decoration: none;
  }

  .card-body {
    padding: 0rem !important;
  }

  .product-card {
    width: 380px;
    position: relative;
    box-shadow: 0 2px 7px #dfdfdf;
    margin: 50px auto;
    background: #fafafa;
  }

  .badge {
    position: absolute;
    left: 0;
    top: 20px;
    text-transform: uppercase;
    font-size: 13px;
    font-weight: 700;
    background: red;
    color: #fff;
    padding: 3px 10px;
  }

  .product-tumb {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 300px;
    padding: 50px;
    background: #f0f0f0;
  }

  .product-tumb img {
    max-width: 100%;
    max-height: 100%;
  }

  .product-details {
    padding: 30px;
  }

  .product-catagory {
    display: block;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: #ccc;
    margin-bottom: 18px;
  }

  .product-details h4 a {
    font-weight: 500;
    display: block;
    margin-bottom: 18px;
    text-transform: uppercase;
    color: #363636;
    text-decoration: none;
    transition: 0.3s;
  }

  .product-details h4 a:hover {
    color: #fbb72c;
  }

  .product-details p {
    font-size: 15px;
    line-height: 22px;
    margin-bottom: 18px;
    color: #999;
    margin-right: 5%;
  }

  .product-bottom-details {
    overflow: hidden;
    border-top: 1px solid #eee;
    padding-top: 20px;
  }

  .product-bottom-details div {
    float: left;
    width: 50%;
  }

  .product-price {
    font-size: 18px;
    color: #fbb72c;
    font-weight: 600;
  }

  .product-price small {
    font-size: 80%;
    font-weight: 400;
    text-decoration: line-through;
    display: inline-block;
    margin-right: 5px;
  }

  .product-links {
    text-align: right;
  }

  .product-links a {
    display: inline-block;
    margin-left: 5px;
    color: #e1e1e1;
    transition: 0.3s;
    font-size: 17px;
  }

  .product-links a:hover {
    color: #fbb72c;
  }

  /* Estado activo para like y carrito */
  .likeBtn i, .carrito i {
    transition: color 0.18s ease, transform 0.18s ease;
    color: #e1e1e1; /* color por defecto */
  }

  .likeBtn.active i {
    color: #fbb72c; /* rojo corazón */
    transform: scale(1.08);
  }

  .carrito.active i {
    color: #f0a103ff; /* verde carrito */
    transform: scale(1.08);
  }
</style>