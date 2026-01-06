<?php
require_once __DIR__ . '/app/controladores/categoriaControler.php';
//$controller = new CategoriaController();
$categorias = $controller->mostrarCategorias();

include __DIR__ . '/templates/includes/header.php';
?>

<div class="container mt-4 ">
<a href=""></a>
    <!-- 🖼️ Carrusel de categorías -->
    <h2 class="text-center mb-4">Categorías</h2>
    <div id="carouselCategorias" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            $chunks = array_chunk($categorias, 6);
            foreach ($chunks as $index => $grupo) {
                echo '<div class="carousel-item ' . ($index === 0 ? 'active' : '') . '">';
                echo '<div class="d-flex justify-content-center gap-3">';
                foreach ($grupo as $cat) {
                    // nombre del archivo igual al nombre de la categoría
                    $imagen = strtolower(str_replace(' ', '_', $cat['Nombre'])) . '.jpg';
                    $rutaImagen = "../../assets/img/" . $imagen;
                    
                    // si no existe, mostramos una por defecto
                    if (!file_exists($rutaImagen)) {
                        $rutaImagen = "../../assets/img/default.jpg";
                    }

                    echo '
                    <div class="card text-center" style="width: 10rem;">
                        
                        <div class="card-body p-2">
                        
                           <a href="" style="text-decoration: none;"> <p class="card-text fw-bold">' . htmlspecialchars($cat['Nombre']) . '</p> </a>
                        </div>
                    </div>';
                }
                echo '</div></div>';
            }
            ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselCategorias" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselCategorias" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- 🧱 Sección de imágenes destacadas -->
    <div class="row mt-5">
        <div class="col-md-6">
            <img src="templates/imagenes/22753712_Furniture-instagram-Story-17.jpg" class="img-fluid rounded shadow" alt="Sala principal">
        </div>
        <div class="col-md-6 d-flex flex-column justify-content-between">
            <img src="templates/imagenes/10374283_4438519.jpg" class="img-fluid rounded shadow mb-3" alt="Cocina">
            <img src="templates/imagenes/2149103392.jpg" class="img-fluid rounded shadow" alt="Exterior">
        </div>
    </div>

    <!-- 💼 Sección de servicios -->
    <section class="mt-5 text-center" style="margin-bottom: 70px;">
        <h2 class="mb-4">Lo que ofrecemos</h2>
        <div class="row">
            <?php
            $servicios = [
                ["icono" => "🏠", "titulo" => "Aberturas", "desc" => "Diseños de calidad y durabilidad."],
                ["icono" => "🚪", "titulo" => "Placares", "desc" => "Soluciones modernas y funcionales."],
                ["icono" => "🛋️", "titulo" => "Sala", "desc" => "Ambientes cómodos y elegantes."],
                ["icono" => "🍳", "titulo" => "Cocina", "desc" => "Diseños prácticos y estéticos."],
                ["icono" => "🪞", "titulo" => "Interiores", "desc" => "Estilo y confort en cada rincón."],
                ["icono" => "🏡", "titulo" => "Exteriores", "desc" => "Belleza y resistencia al aire libre."]
            ];
            foreach ($servicios as $s) {
                echo '
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h1>' . $s["icono"] . '</h1>
                            <h4>' . $s["titulo"] . '</h4>
                            <p>' . $s["desc"] . '</p>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div>
    </section>

</div>

<?php include __DIR__ .'/templates/includes/footer.php'; ?>
