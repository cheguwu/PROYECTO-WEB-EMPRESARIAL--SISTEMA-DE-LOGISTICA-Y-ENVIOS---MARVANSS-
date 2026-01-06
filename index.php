<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Marvannss - Logística Nacional</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css " rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css "/>
</head>
<style>
  /* Estilo base para las cartas */
  .card {
    width: 100%;
    background-color: #f8f9fa;
    color: #212529;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
  }

  /* Transición al pasar el mouse */
  .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    background-color: #e9ecef;
  }

  /* Estilo base para los enlaces del navbar */
  .nav-link {
    display: block;
    position: relative;
    padding: 10px 15px;
    transition: box-shadow 0.3s ease, color 0.3s ease;
  }

  /* Efecto al pasar el mouse */
  .nav-link:hover {
    box-shadow: 0 4px 10px rgba(0, 123, 255, 0.4);
    color: #0056b3 !important;
  }

  /* Estilo base para botones */
  .btn {
    transition: background-color 0.3s ease, transform 0.2s ease;
  }

  /* Efecto al pasar el mouse */
  .btn:hover {
    transform: scale(1.05);
  }
</style>
<!-- ESTILOS ADICIONALES -->
<style>
.navbar-nav .nav-link:hover,
.navbar-nav .nav-link:focus {
  background-color: #000 !important;
  color: #fff !important;
  border-radius: 5px;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0,0,0,0.3) !important;
}

.navbar .btn-outline-light:hover {
  background-color: #000 !important;
  color: #fd7e14 !important;
  border-color: #000 !important;
}


/* Estilo de carrusel */
  #carouselExampleCaptions {
    height: 90vh;          
    max-height: 100vh;
    overflow: hidden;
    position: relative;
  }

  #carouselExampleCaptions .carousel-item,
  #carouselExampleCaptions .carousel-item img {
    height: 90vh;           
    width: 100%;
    object-fit: cover; 
    object-position: center top;     
  }

  /* Carrusel en MÓVIL: */
  @media (max-width: 767px) {
    #carouselExampleCaptions,
    #carouselExampleCaptions .carousel-item,
    #carouselExampleCaptions .carousel-item img {
      height: auto !important;        
      max-height: none !important;
    }
    
    #carouselExampleCaptions .carousel-item img {
      object-fit: contain;          
    }
  }

</style>
<body>

  <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #fd7e14;">
  <div class="container-fluid">
    <!-- Logo con fondo blanco -->
    <a class="navbar-brand bg-white px-3 py-2 rounded" href="#" style="display: inline-block;">
      <img src="IMG/logo2-removebg-preview.png" alt="Logo Marvannss" width="200" height="70"/>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active fw-semibold px-3" href="#" style="color: white; transition: all 0.3s ease;">
            <i class="bi bi-house-door me-1"></i> Inicio
          </a>
        </li>

        <!-- NAVBAR - Sección Servicios modificada -->
<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle fw-semibold px-3" href="#" role="button" data-bs-toggle="dropdown" style="color: white; transition: all 0.3s ease;">
    <i class="bi bi-box-seam me-1"></i> Servicios
  </a>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalDocumentos">
      <i class="bi bi-envelope me-2"></i> Envío de documentos
    </a></li>
    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalCarga">
      <i class="bi bi-box me-2"></i> Envío de carga
    </a></li>
    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalExpress">
      <i class="bi bi-lightning me-2"></i> Envíos express
    </a></li>
    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalEspecializados">
      <i class="bi bi-shield-check me-2"></i> Envíos especializados
    </a></li>
  </ul>
</li>


        <!-- Envíos -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-semibold px-3" href="#" role="button" data-bs-toggle="dropdown" style="color: white; transition: all 0.3s ease;">
            <i class="bi bi-truck me-1"></i> Envíos
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#trackingModal">
              <i class="bi bi-search me-2"></i> Rastrear envío
            </a></li>
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#quoteModal">
              <i class="bi bi-calculator me-2"></i> Cotizar envío
            </a></li>
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#pedidoModal">
              <i class="bi bi-box-seam me-2"></i> Hacer pedido
            </a></li>
            <li><hr class="dropdown-divider"/></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-clock-history me-2"></i> Historial de envíos</a></li>
          </ul>
        </li>

        <!-- Contacto (solo reemplaza este <li>) -->
<li class="nav-item">
  <a class="nav-link fw-semibold px-3" href="#" data-bs-toggle="modal" data-bs-target="#modalContacto" style="color: white; transition: all 0.3s ease;">
    <i class="bi bi-telephone me-1"></i> Contacto
  </a>
</li>
      </ul>

      <!-- Usuario -->
      <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#loginModal" style="border-width: 2px;">
        <i class="bi bi-person"></i>
      </button>
    </div>
  </div>
</nav>


  <!-- CARRUSEL REDISEÑADO (sin indicadores) -->
<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
  <!-- Los indicadores han sido eliminados -->

  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="IMG/envios-de-carga.png" class="d-block w-100" alt="Cobertura Nacional" style="filter: brightness(0.7);"/>
      <div class="carousel-caption d-none d-md-block text-center" style="background: rgba(0,0,0,0.5); border-radius: 10px 10px 0 0; padding: 20px; bottom: 0; left: 5%; right: 5%; width: 90%; z-index: 5;">
        <h3 class="fw-bold text-white mb-2">Cobertura Nacional</h3>
        <p class="text-light mb-3">Llegamos a cada rincón del Perú con puntualidad y seguridad</p>
        <button class="btn btn-sm" style="background-color: #fd7e14; border-color: #fd7e14; color: white; position: relative; z-index: 10;" data-bs-toggle="modal" data-bs-target="#modalCobertura">
          <i class="bi bi-info-circle me-1"></i> Saber más
        </button>
      </div>
      <!-- Versión móvil -->
      <div class="carousel-caption d-block d-md-none text-center" style="background: rgba(0,0,0,0.5); border-radius: 8px 8px 0 0; padding: 15px; bottom: 0; left: 5%; right: 5%; width: 90%; z-index: 5;">
        <h5 class="fw-bold text-white mb-1">Cobertura Nacional</h5>
        <p class="text-light small mb-2">Llegamos a cada rincón del Perú</p>
        <button class="btn btn-sm" style="background-color: #fd7e14; border-color: #fd7e14; color: white; padding: 5px 10px; position: relative; z-index: 10;" data-bs-toggle="modal" data-bs-target="#modalCobertura">
          <i class="bi bi-info-circle me-1"></i> Info
        </button>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="IMG/repartidor.png" class="d-block w-100" alt="Entregas Rápidas" style="filter: brightness(0.7);"/>
      <div class="carousel-caption d-none d-md-block text-center" style="background: rgba(0,0,0,0.5); border-radius: 10px 10px 0 0; padding: 20px; bottom: 0; left: 5%; right: 5%; width: 90%; z-index: 5;">
        <h3 class="fw-bold text-white mb-2">Entregas Express</h3>
        <p class="text-light mb-3">Entregas rápidas, sin complicaciones</p>
        <button class="btn btn-sm" style="background-color: #fd7e14; border-color: #fd7e14; color: white; position: relative; z-index: 10;" data-bs-toggle="modal" data-bs-target="#modalEntregas">
          <i class="bi bi-info-circle me-1"></i> Saber más
        </button>
      </div>
      <!-- Versión móvil -->
      <div class="carousel-caption d-block d-md-none text-center" style="background: rgba(0,0,0,0.5); border-radius: 8px 8px 0 0; padding: 15px; bottom: 0; left: 5%; right: 5%; width: 90%; z-index: 5;">
        <h5 class="fw-bold text-white mb-1">Entregas Express</h5>
        <p class="text-light small mb-2">Rápido y sin complicaciones</p>
        <button class="btn btn-sm" style="background-color: #fd7e14; border-color: #fd7e14; color: white; padding: 5px 10px; position: relative; z-index: 10;" data-bs-toggle="modal" data-bs-target="#modalEntregas">
          <i class="bi bi-info-circle me-1"></i> Info
        </button>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="IMG/seguridad-envios.png" class="d-block w-100" alt="Seguridad" style="filter: brightness(0.6);"/>
      <div class="carousel-caption d-none d-md-block text-center" style="background: rgba(0,0,0,0.5); border-radius: 10px 10px 0 0; padding: 20px; bottom: 0; left: 5%; right: 5%; width: 90%; z-index: 5;">
        <h3 class="fw-bold text-white mb-2">Seguridad Garantizada</h3>
        <p class="text-light mb-3">Tu pedido es nuestra prioridad en cada paso</p>
        <button class="btn btn-sm" style="background-color: #fd7e14; border-color: #fd7e14; color: white; position: relative; z-index: 10;" data-bs-toggle="modal" data-bs-target="#modalSeguridad">
          <i class="bi bi-info-circle me-1"></i> Saber más
        </button>
      </div>
      <!-- Versión móvil -->
      <div class="carousel-caption d-block d-md-none text-center" style="background: rgba(0,0,0,0.5); border-radius: 8px 8px 0 0; padding: 15px; bottom: 0; left: 5%; right: 5%; width: 90%; z-index: 5;">
        <h5 class="fw-bold text-white mb-1">Seguridad Garantizada</h5>
        <p class="text-light small mb-2">Tu pedido, nuestra prioridad</p>
        <button class="btn btn-sm" style="background-color: #fd7e14; border-color: #fd7e14; color: white; padding: 5px 10px; position: relative; z-index: 10;" data-bs-toggle="modal" data-bs-target="#modalSeguridad">
          <i class="bi bi-info-circle me-1"></i> Info
        </button>
      </div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 10px;"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 10px;"></span>
  </button>
</div>

  <!-- SERVICIOS EN SLIDE (2 cards por slide en TODOS los dispositivos) -->
<div class="container my-5">
  <h4 class="text-center mb-4 fw-bold" style="color: #fd7e14;">NUESTROS SERVICIOS</h4>
  
  <div id="serviciosCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-inner">
      
      <!-- Slide 1: 2 cards -->
      <div class="carousel-item active">
        <div class="row g-4 justify-content-center">
          <div class="col-6">
            <div class="card h-100">
              <img src="IMG/table3.jpg" class="card-img-top" alt="Cobertura"/>
              <div class="card-body text-center">
                <h5 class="card-title fw-bold text-uppercase text-primary fs-5">Cobertura Nacional</h5>
                <p class="card-text text-muted fs-6">Cobertura en todo el territorio nacional, con entregas seguras y puntuales.</p>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="card h-100">
              <img src="IMG/2.png" class="card-img-top" alt="Logística"/>
              <div class="card-body text-center">
                <h5 class="card-title fw-bold text-uppercase text-success fs-5">Logística Integral</h5>
                <p class="card-text text-muted fs-6">Gestión logística desde el almacenamiento hasta la entrega final.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2: 2 cards -->
      <div class="carousel-item">
        <div class="row g-4 justify-content-center">
          <div class="col-6">
            <div class="card h-100">
              <img src="IMG/table1.webp" class="card-img-top" alt="Atención"/>
              <div class="card-body text-center">
                <h5 class="card-title fw-bold text-uppercase text-warning fs-5">Atención Personalizada</h5>
                <p class="card-text text-muted fs-6">Soluciones diseñadas a la medida de tus necesidades.</p>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="card h-100">
              <img src="IMG/se.jpg" class="card-img-top" alt="Seguimiento"/>
              <div class="card-body text-center">
                <h5 class="card-title fw-bold text-uppercase text-info fs-5">Seguimiento en línea</h5>
                <p class="card-text text-muted fs-6">Rastrea tu envío en tiempo real desde nuestra plataforma.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3: 2 cards -->
      <div class="carousel-item">
        <div class="row g-4 justify-content-center">
          <div class="col-6">
            <div class="card h-100">
              <img src="IMG/24.png" class="card-img-top" alt="Soporte"/>
              <div class="card-body text-center">
                <h5 class="card-title fw-bold text-uppercase text-danger fs-5">Soporte 24/7</h5>
                <p class="card-text text-muted fs-6">Atención personalizada en cualquier momento, todos los días del año.</p>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="card h-100">
              <img src="IMG/ahorro2.png" class="card-img-top" alt="Precios"/>
              <div class="card-body text-center">
                <h5 class="card-title fw-bold text-uppercase text-secondary fs-5">Precios accesibles</h5>
                <p class="card-text text-muted fs-6">Ofrecemos tarifas justas y al alcance de todos, sin comprometer la calidad.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Controles de navegación -->
    <button class="carousel-control-prev" type="button" data-bs-target="#serviciosCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" style="background-color: rgba(253, 126, 20, 0.8); border-radius: 50%; padding: 10px;"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#serviciosCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" style="background-color: rgba(253, 126, 20, 0.8); border-radius: 50%; padding: 10px;"></span>
    </button>
  </div>
</div>

  

  <!-- FOOTER -->
  <footer class="bg-dark text-white pt-4 pb-3">
    <div class="container">
      <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <h6 class="fw-bold text-uppercase">Ayuda al Cliente</h6>
          <ul class="list-unstyled small">
            <li><a href="#" class="text-white-50 text-decoration-none">Preguntas frecuentes</a></li>
            <li><a href="#" class="text-white-50 text-decoration-none">Centro de ayuda</a></li>
            <li><a href="#" class="text-white-50 text-decoration-none">Tutoriales</a></li>
          </ul>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <h6 class="fw-bold text-uppercase">Sobre Marvannss</h6>
          <ul class="list-unstyled small">
            <li><a href="#" class="text-white-50 text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalAcercaDe">Acerca de nosotros</a></li>
<li><a href="#" class="text-white-50 text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalMisionVision">Misión y visión</a></li>
            <li><a href="#" class="text-white-50 text-decoration-none">Historia</a></li>
          </ul>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <h6 class="fw-bold text-uppercase">Herramientas</h6>
          <ul class="list-unstyled small">
            <li><a href="#" class="text-white-50 text-decoration-none">Portal de desarrolladores</a></li>
            <li><a href="#" class="text-white-50 text-decoration-none">API de seguimiento</a></li>
            <li><a href="#" class="text-white-50 text-decoration-none">App móvil</a></li>
          </ul>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <h6 class="fw-bold text-uppercase">Síguenos</h6>
          <div class="d-flex gap-3">
<a href="https://www.facebook.com/esparzacancino/?locale=es_LA " class="text-white-50"><i class="bi bi-facebook fs-5"></i></a>
            <a href="https://www.linkedin.com/search/results/all/?keywords=MARVANNSS%20LOGISTIC%20SAC&origin=GLOBAL_SEARCH_HEADER&sid=6Wy " class="text-white-50"><i class="bi bi-linkedin fs-5"></i></a>
          </div>
        </div>
      </div>

      <hr class="bg-white-50 my-3"/>
      <div class="row align-items-center small">
        <div class="col-md-6 text-white-50">© 2025 Desarrollado por Grupo 7</div>
        <div class="col-md-6 text-md-end">
          <a href="#" class="text-white-50 text-decoration-none me-2">Términos</a>
          <a href="#" class="text-white-50 text-decoration-none">Privacidad</a>
        </div>
      </div>
    </div>
  </footer>

 <!-- Modal Rastrear (con colores actualizados) -->
<div class="modal fade" id="trackingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h6 class="modal-title fw-bold text-uppercase"><i class="bi bi-search me-2"></i> Rastrear envío</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form>
          <div class="mb-3">
            <label class="form-label fw-semibold">Código de seguimiento</label>
            <input type="text" class="form-control" placeholder="Ej: MV123456" required>
            <small class="text-muted">El código comienza con "MV" seguido de números</small>
          </div>
        </form>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn fw-semibold" style="background-color: #fd7e14; border-color: #fd7e14; color: white;">
          <i class="bi bi-search me-2"></i> Buscar
        </button>
      </div>
    </div>
  </div>
</div>
<!-- MODAL COTIZAR ENVÍO (MEJORADO) -->
<div class="modal fade" id="quoteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-calculator me-2"></i> Cotizar Envío</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form>
          <div class="row g-3">
            <!-- Origen y Destino -->
            <div class="col-md-6">
              <label class="form-label fw-semibold">Ciudad de origen <span class="text-danger">*</span></label>
              <input type="text" class="form-control" placeholder="Ej: Lima" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Ciudad de destino <span class="text-danger">*</span></label>
              <input type="text" class="form-control" placeholder="Ej: Arequipa" required>
            </div>
            
            <!-- Fecha de envío (NUEVO) -->
            <div class="col-md-6">
              <label class="form-label fw-semibold">Fecha de envío <span class="text-danger">*</span></label>
              <input type="date" class="form-control" required>
              <small class="text-muted">Los fines de semana y feriados tienen recargo del 15%</small>
            </div>
            
            <!-- Peso -->
            <div class="col-md-6">
              <label class="form-label fw-semibold">Peso (kg) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" placeholder="Ej: 10" step="0.1" required>
            </div>
            
            <!-- Dimensiones (NUEVO) -->
            <div class="col-md-4">
              <label class="form-label fw-semibold">Alto (cm)</label>
              <input type="number" class="form-control" placeholder="30">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Ancho (cm)</label>
              <input type="number" class="form-control" placeholder="40">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Largo (cm)</label>
              <input type="number" class="form-control" placeholder="50">
            </div>
            
            <!-- Tipo de producto (NUEVO) -->
            <div class="col-md-6">
              <label class="form-label fw-semibold">Tipo de producto <span class="text-danger">*</span></label>
              <select class="form-select" required>
                <option value="">Seleccione...</option>
                <option>Documentos</option>
                <option>Ropa y textiles</option>
                <option>Electrónicos</option>
                <option>Alimentos</option>
                <option>Productos frágiles</option>
                <option>Muebles</option>
                <option>Otros</option>
              </select>
            </div>
            
            <!-- Servicio con precios variables -->
            <div class="col-md-6">
              <label class="form-label fw-semibold">Tipo de servicio <span class="text-danger">*</span></label>
              <select class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="normal">Normal (5-7 días) - Tarifa estándar</option>
                <option value="express">Express (2-3 días) - +30% recargo</option>
                <option value="urgente">Urgente (24h) - +50% recargo</option>
                <option value="especializado">Especializado - Cotización personalizada</option>
              </select>
            </div>
            
            <!-- Valor declarado  -->
            <div class="col-md-6">
              <label class="form-label fw-semibold">Valor del contenido (S/)</label>
              <input type="number" class="form-control" placeholder="Ej: 500">
              <small class="text-muted">Para cálculo de seguro (opcional)</small>
            </div>
            
            <!-- Opciones adicionales -->
            <div class="col-md-6">
              <label class="form-label fw-semibold">Opciones adicionales</label>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="seguro">
                <label class="form-check-label" for="seguro">
                  Seguro de transporte (+5% del valor)
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="embalaje">
                <label class="form-check-label" for="embalaje">
                  Embalaje especial (+S/ 20)
                </label>
              </div>
            </div>
            
            <!-- Notas adicionales -->
            <div class="col-12">
              <label class="form-label fw-semibold">Notas adicionales</label>
              <textarea class="form-control" rows="2" placeholder="Instrucciones especiales..."></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn fw-semibold" style="background-color: #fd7e14; border-color: #fd7e14; color: white;">
          <i class="bi bi-calculator me-2"></i> Calcular cotización
        </button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL HACER PEDIDO - CORREGIDO (form envuelve todo el modal-body y modal-footer) -->
<div class="modal fade" id="pedidoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <form action="procesar_pedido.php" method="POST" id="formPedido">
        <div class="modal-header" style="background-color: #6c757d; color: white;">
          <h5 class="modal-title fw-bold"><i class="bi bi-box-seam me-2"></i> Hacer Pedido</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <!-- Datos del remitente -->
          <h6 class="fw-bold text-primary mb-3">Datos del remitente</h6>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nombres <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="nombres_remitente" placeholder="Juan" required/>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="apellidos_remitente" placeholder="Pérez" required/>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Teléfono <span class="text-danger">*</span></label>
              <input type="tel" class="form-control" name="telefono" placeholder="987654321" required/>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" placeholder="juan@ejemplo.com" required/>
            </div>
          </div>

          <!-- Datos del envío -->
          <h6 class="fw-bold text-success mb-3 mt-4">Datos del envío</h6>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Producto a enviar <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="producto" placeholder="Ej: Documentos, Ropa, etc." required/>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold">Fecha de envío preferida <span class="text-danger">*</span></label>
              <input type="date" class="form-control" name="fecha_envio" required>
              <small class="text-muted">Recogida entre 9:00 AM - 6:00 PM</small>
            </div>
            
            <div class="col-12">
              <label class="form-label fw-semibold">Dirección de recogida <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="direccion_recogida" placeholder="Av. Principal 123, Lima" required/>
            </div>
            
            <div class="col-12">
              <label class="form-label fw-semibold">Dirección de entrega <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="direccion_entrega" placeholder="Jr. Secundario 456, Arequipa" required/>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold">Ciudad de origen <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="ciudad_origen" placeholder="Lima" required/>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Ciudad de destino <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="ciudad_destino" placeholder="Arequipa" required/>
            </div>
            
            <div class="col-md-3">
              <label class="form-label fw-semibold">Alto (cm)</label>
              <input type="number" class="form-control" name="alto" placeholder="30">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Ancho (cm)</label>
              <input type="number" class="form-control" name="ancho" placeholder="40">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Largo (cm)</label>
              <input type="number" class="form-control" name="largo" placeholder="50">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Peso (kg) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="peso" placeholder="5" step="0.1" required>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold">Tipo de servicio <span class="text-danger">*</span></label>
              <select class="form-select" name="tipo_servicio" required>
                <option value="">Seleccione...</option>
                <option value="normal">Normal (5-7 días hábiles)</option>
                <option value="express">Express (2-3 días hábiles) - +30%</option>
                <option value="urgente">Urgente (24 horas) - +50%</option>
                <option value="especial">Especializado (requiere cotización previa)</option>
              </select>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold">Valor del contenido (S/)</label>
              <input type="number" class="form-control" name="valor_contenido" placeholder="Ej: 500">
              <small class="text-muted">Para seguro opcional</small>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold">Método de pago <span class="text-danger">*</span></label>
              <select class="form-select" name="metodo_pago" required>
                <option value="">Seleccione...</option>
                <option>Contraentrega</option>
                <option>Transferencia bancaria</option>
                <option>Yape/Plin</option>
                <option>Tarjeta de crédito/débito</option>
              </select>
            </div>
            
            <div class="col-12">
              <label class="form-label fw-semibold">Notas o instrucciones especiales</label>
              <textarea class="form-control" name="notas" rows="2" placeholder="Ej: Dejar con la seguridad, llamar antes de llegar..."></textarea>
            </div>
          </div>
        </div>
        
        <!-- Botones DENTRO del form -->
        <div class="modal-footer p-3">
          <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn fw-semibold" style="background-color: #fd7e14; border-color: #fd7e14; color: white;">
            <i class="bi bi-send-check me-2"></i> Enviar pedido
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL PRINCIPAL (elige opción) - BOTONES CORREGIDOS -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold">Acceso a tu cuenta</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="d-grid gap-3">
          <!-- INICIAR SESIÓN arriba -->
          <button class="btn fw-semibold py-3" 
                  data-bs-dismiss="modal" 
                  data-bs-toggle="modal" 
                  data-bs-target="#iniciarSesionModal"
                  style="background-color: #fd7e14; border-color: #fd7e14; color: white; font-size: 1.1rem;">
            <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar sesión
          </button>
          <!-- REGISTRARSE abajo -->
          <button class="btn fw-semibold py-3" 
                  data-bs-dismiss="modal" 
                  data-bs-toggle="modal" 
                  data-bs-target="#registroModal"
                  style="background-color: #fd7e14; border-color: #fd7e14; color: white; font-size: 1.1rem;">
            <i class="bi bi-person-plus me-2"></i> Registrarse
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MODAL INICIAR SESIÓN -->
<div class="modal fade" id="iniciarSesionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold">Iniciar Sesión</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form>
          <div class="mb-3">
            <label class="form-label fw-semibold">Ingresa correo o nombre de usuario</label>
            <input type="text" class="form-control" placeholder="ejemplo@marvannss.com o usuario123" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Contraseña</label>
            <input type="password" class="form-control" placeholder="********" required>
          </div>
        </form>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn fw-semibold" style="background-color: #fd7e14; border-color: #fd7e14; color: white;">
          Ingresar
        </button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL REGISTRARSE - CORREGIDO (añadido ID al form y name al campo confirmar) -->
<div class="modal fade" id="registroModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <form action="procesar_registro.php" method="POST" id="formRegistro">
        <div class="modal-header" style="background-color: #6c757d; color: white;">
          <h5 class="modal-title fw-bold">Registro de cuenta</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">* Correo Electrónico</label>
            <input type="email" class="form-control" name="email" placeholder="ejemplo@marvannss.com" required>
          </div>
          
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">* Nombre(s)</label>
              <input type="text" class="form-control" name="nombres" placeholder="Juan" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">* Apellido(s)</label>
              <input type="text" class="form-control" name="apellidos" placeholder="Pérez" required>
            </div>
          </div>
          
          <div class="mb-3 mt-3">
            <label class="form-label fw-semibold">* Teléfono</label>
            <input type="tel" class="form-control" name="telefono" placeholder="987654321" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">* Contraseña</label>
            <input type="password" class="form-control" name="password" id="regPassword" placeholder="********" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">* Confirmar Contraseña</label>
            <input type="password" class="form-control" name="confirm_password" id="regConfirmPassword" placeholder="********" required>
          </div>
          
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="showPasswords" onchange="togglePasswords()">
            <label class="form-check-label" for="showPasswords">
              Mostrar caracteres
            </label>
          </div>
        </div>
        <div class="modal-footer p-3">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn fw-semibold" style="background-color: #fd7e14; border-color: #fd7e14; color: white;">
            Crear cuenta
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL: Envío de Documentos -->
<div class="modal fade" id="modalDocumentos" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-envelope me-2"></i> Envío de Documentos</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-3">Servicio seguro y confiable para el traslado de documentación importante, contratos, facturas y papeles urgentes a nivel nacional.</p>
        <ul class="small mb-0">
          <li>✓ Entrega en 24-48 horas</li>
          <li>✓ Seguimiento en tiempo real</li>
          <li>✓ Confidencialidad garantizada</li>
        </ul>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Envío de Carga -->
<div class="modal fade" id="modalCarga" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-box me-2"></i> Envío de Carga</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-3">Transporte de mercancía y productos de todo tipo con seguimiento en tiempo real y entrega garantizada en todo el Perú.</p>
        <ul class="small mb-0">
          <li>✓ Capacidad de hasta 10 toneladas</li>
          <li>✓ Cobertura nacional</li>
          <li>✓ Manipulado profesional</li>
        </ul>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Envíos Express -->
<div class="modal fade" id="modalExpress" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-lightning me-2"></i> Envíos Express</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-3">Entrega ultra rápida para envíos urgentes. Garantizamos la entrega en el menor tiempo posible a las principales ciudades.</p>
        <ul class="small mb-0">
          <li>✓ Entrega mismo día (ciudades principales)</li>
          <li>✓ Prioridad de despacho</li>
          <li>✓ Actualización constante</li>
        </ul>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Envíos Especializados -->
<div class="modal fade" id="modalEspecializados" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i> Envíos Especializados</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-3">Soluciones personalizadas para transporte de productos delicados, valiosos o que requieren manejo especial y condiciones específicas.</p>
        <ul class="small mb-0">
          <li>✓ Productos frágiles y delicados</li>
          <li>✓ Carga de alto valor</li>
          <li>✓ Condiciones de temperatura controlada</li>
        </ul>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Cobertura Nacional (del carrusel) -->
<div class="modal fade" id="modalCobertura" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-geo-alt me-2"></i> Cobertura Nacional</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-3">Con más de 15 años en el mercado, nuestra cobertura abarca todo el territorio peruano:</p>
        <div class="row g-3">
          <div class="col-md-6">
            <ul class="small mb-0">
              <li>• <strong>Lima y Callao:</strong> Entrega en 24h</li>
              <li>• <strong>Costa:</strong> Trujillo, Chiclayo, Piura</li>
              <li>• <strong>Sierra:</strong> Arequipa, Cusco, Huancayo</li>
            </ul>
          </div>
          <div class="col-md-6">
            <ul class="small mb-0">
              <li>• <strong>Selva:</strong> Iquitos, Pucallpa, Tarapoto</li>
              <li>• <strong>+200 localidades</strong> intermedias</li>
              <li>• <strong>98.5%</strong> de puntualidad</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Entregas Express (del carrusel) -->
<div class="modal fade" id="modalEntregas" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-lightning-charge me-2"></i> Entregas Express</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-3">Ideal para envíos urgentes que no pueden esperar. Nuestro servicio express garantiza:</p>
        <div class="row g-3">
          <div class="col-md-6">
            <h6 class="fw-semibold text-success">Ciudades principales:</h6>
            <ul class="small mb-0">
              <li>• Entrega <strong>mismo día</strong></li>
              <li>• Despacho en <strong>2 horas</strong></li>
              <li>• Actualización por WhatsApp</li>
            </ul>
          </div>
          <div class="col-md-6">
            <h6 class="fw-semibold text-info">Otras ciudades:</h6>
            <ul class="small mb-0">
              <li>• Entrega <strong>24-48h</strong></li>
              <li>• Prioridad en ruta</li>
              <li>• Seguimiento GPS en vivo</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Seguridad Garantizada (del carrusel) -->
<div class="modal fade" id="modalSeguridad" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i> Seguridad Garantizada</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-3">Protegemos tu mercancía con nuestro sistema integral de seguridad:</p>
        <div class="row g-3">
          <div class="col-md-4 text-center">
            <i class="bi bi-camera-video-fill fs-1 text-primary mb-2"></i>
            <h6 class="fw-semibold">Videovigilancia</h6>
            <p class="small text-muted">Monitoreo 24/7 en instalaciones</p>
          </div>
          <div class="col-md-4 text-center">
            <i class="bi bi-fingerprint fs-1 text-success mb-2"></i>
            <h6 class="fw-semibold">Control de acceso</h6>
            <p class="small text-muted">Verificación biométrica</p>
          </div>
          <div class="col-md-4 text-center">
            <i class="bi bi-safe2 fs-1 text-warning mb-2"></i>
            <h6 class="fw-semibold">Seguro incluido</h6>
            <p class="small text-muted">Cobertura hasta S/ 50,000</p>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Misión y Visión -->
<div class="modal fade" id="modalMisionVision" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-bullseye me-2"></i> Misión y Visión</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-4">
          <div class="col-md-6">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-rocket-takeoff me-2"></i> MISIÓN</h6>
            <p class="text-muted">En <strong>Marvannss Logística</strong> nos comprometemos a conectar a las personas y empresas de todo el Perú mediante soluciones de transporte seguras, rápidas y accesibles. Buscamos superar las expectativas de nuestros clientes con un servicio personalizado, tecnología de vanguardia y un equipo humano comprometido con la excelencia operativa.</p>
          </div>
          <div class="col-md-6">
            <h6 class="fw-bold text-success mb-3"><i class="bi bi-eye me-2"></i> VISIÓN</h6>
            <p class="text-muted">Ser la empresa líder en logística nacional para el 2028, reconocida por nuestra innovación, cobertura territorial sin precedentes y servicio al cliente excepcional. Aspiramos a ser el socio logístico preferido de las PYMES peruanas, contribuyendo activamente al desarrollo del comercio nacional mediante infraestructura sostenible y digitalización inteligente.</p>
          </div>
        </div>
        <div class="mt-4 p-3 rounded" style="background-color: #fd7e14; color: white;">
          <h6 class="fw-bold mb-2"><i class="bi bi-gem me-2"></i> VALORES</h6>
          <div class="row small">
            <div class="col-md-4"><i class="bi bi-check-circle me-1"></i> Integridad</div>
            <div class="col-md-4"><i class="bi bi-check-circle me-1"></i> Puntualidad</div>
            <div class="col-md-4"><i class="bi bi-check-circle me-1"></i> Innovación</div>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Acerca de Nosotros -->
<div class="modal fade" id="modalAcercaDe" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-building me-2"></i> Acerca de Nosotros</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="text-center mb-4">
          <img src="IMG/logo2-removebg-preview.png" alt="Logo Marvannss" width="180" height="60" class="bg-white p-2 rounded"/>
          <h6 class="fw-bold mt-2" style="color: #fd7e14;">MARVANNSS LOGISTIC SAC</h6>
        </div>
        
        <p class="text-muted text-justify">Fundada en 2008, <strong>Marvannss Logistic SAC</strong> es una empresa peruana especializada en servicios de transporte y logística a nivel nacional. Nacimos con el objetivo de solucionar las necesidades de distribución de las micro, pequeñas y medianas empresas, ofreciendo un servicio confiable, transparente y accesible.</p>
        
        <div class="row g-3 mt-3">
          <div class="col-md-4 text-center">
            <i class="bi bi-graph-up-arrow fs-1 text-primary mb-2"></i>
            <h6 class="fw-semibold">+15 Años</h6>
            <p class="small text-muted">De experiencia en el mercado</p>
          </div>
          <div class="col-md-4 text-center">
            <i class="bi bi-geo-alt fs-1 text-success mb-2"></i>
            <h6 class="fw-semibold">+200</h6>
            <p class="small text-muted">Localidades cubiertas</p>
          </div>
          <div class="col-md-4 text-center">
            <i class="bi bi-people fs-1 text-warning mb-2"></i>
            <h6 class="fw-semibold">8,500+</h6>
            <p class="small text-muted">Clientes satisfechos</p>
          </div>
        </div>
        
        <div class="mt-4 p-3 rounded" style="background-color: #fff3cd; border-left: 4px solid #fd7e14;">
          <p class="small mb-0"><i class="bi bi-info-circle me-2"></i> <strong>¿Por qué elegirnos?</strong> Porque entendemos que cada envío es importante para tu negocio. Nuestro equipo humano está capacitado para brindar soluciones rápidas, seguras y personalizadas que se adaptan a tus necesidades específicas.</p>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn fw-semibold" style="background-color: #fd7e14; border-color: #fd7e14; color: white;"
          data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalContacto">
          <i class="bi bi-telephone me-2"></i> Contáctanos
        </button>
      </div>
    </div>
  </div>
</div>
<!-- MODAL CONTACTO (añade esto antes de </body>) -->
<div class="modal fade" id="modalContacto" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background-color: #e9ecef;">
      <div class="modal-header" style="background-color: #6c757d; color: white;">
        <h5 class="modal-title fw-bold"><i class="bi bi-geo-alt me-2"></i> Ubícanos</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <!-- MAPA DE GOOGLE -->
        <div class="mb-4">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3903.892777021359!2d-77.07028728839569!3d-11.912549839369536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105d15876ae52f9%3A0x256eef322b135f9c!2sMARVANNSSLOGISTIC%20S.A.C.!5e0!3m2!1ses-419!2spe!4v1763150292543!5m2!1ses-419!2spe" 
                  width="100%" height="350" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy"></iframe>
        </div>
        
        <!-- INFORMACIÓN DE CONTACTO -->
        <div class="row g-3">
          <div class="col-12">
            <h6 class="fw-bold mb-2" style="color: #fd7e14;">Dirección</h6>
            <p class="text-muted mb-0"><i class="bi bi-geo-alt-fill me-2"></i> 3WPJ+XWF, Comas 15316</p>
          </div>
          
          <div class="col-md-6">
            <h6 class="fw-bold mb-2" style="color: #fd7e14;">Teléfonos</h6>
            <p class="text-muted mb-1"><i class="bi bi-whatsapp me-2"></i> 990 705 330</p>
            <p class="text-muted mb-0"><i class="bi bi-whatsapp me-2"></i> 996 031 480</p>
          </div>
          
          <div class="col-md-6">
            <h6 class="fw-bold mb-2" style="color: #fd7e14;">Correo</h6>
            <p class="text-muted mb-0"><i class="bi bi-envelope-at-fill me-2"></i> Ventas@marvannss.com</p>
          </div>
        </div>
      </div>
      
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cerrar</button>
        <a href="https://wa.me/51990705330 " class="btn fw-semibold" style="background-color: #fd7e14; border-color: #fd7e14; color: white;">
          <i class="bi bi-whatsapp me-2"></i> Escríbenos
        </a>
      </div>
    </div>
  </div>
</div>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js "></script>
</body>
<!-- SCRIPT VALIDACIÓN CONTRASEÑAS - AÑADIDO AL FINAL -->
<script>
function togglePasswords() {
  const password = document.getElementById('regPassword');
  const confirmPassword = document.getElementById('regConfirmPassword');
  const checkbox = document.getElementById('showPasswords');
  
  const type = checkbox.checked ? 'text' : 'password';
  password.type = type;
  confirmPassword.type = type;
}

// Validar formulario de registro
document.getElementById('formRegistro')?.addEventListener('submit', function(e) {
  const password = document.getElementById('regPassword').value;
  const confirmPassword = document.getElementById('regConfirmPassword').value;
  
  if (password !== confirmPassword) {
    e.preventDefault();
    alert('Las contraseñas no coinciden. Por favor, verifica.');
    return false;
  }
  
  if (password.length < 6) {
    e.preventDefault();
    alert('La contraseña debe tener al menos 6 caracteres.');
    return false;
  }
});
</script>
</html>