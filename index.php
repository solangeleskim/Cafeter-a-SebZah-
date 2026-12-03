<?php
session_start();
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $_SESSION['carrito'][] = $_POST['id_producto'];
    header('Location: index.php');
    exit();
}

$conexion = new mysqli("localhost", "root", "", "segatec2_tienda");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SebZah · Cafetería | Menú</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --coffee-900:#241407;
      --coffee-800:#2B1A12;
      --coffee-700:#4A2C1A;
      --coffee-600:#6F4E37;
      --coffee-500:#8B5E3C;
      --caramel:#C89B7B;
      --caramel-light:#E8D5C4;
      --cream:#FFF8F0;
      --cream-2:#FDF1E3;
      --cream-3:#F5E6D3;
      --text:#2B1A12;
      --muted:#7A6552;
      --light:#A99A8A;
      --white:#FFFFFF;
      --border:#EAD9C6;
      --border-input:#DCC7B2;
      --btn:#2B1A12;
      --btn-hover:#6F4E37;
      --accent:#C67C2E;
      --green:#2E7D4F;
      --font-display:'Fraunces', Georgia, serif;
      --font-body:'Inter', 'Helvetica Neue', Arial, sans-serif;
      --fs-xs:11px; --fs-sm:13px; --fs-base:15px; --fs-md:16px; --fs-lg:20px; --fs-xl:24px; --fs-2xl:32px; --fs-3xl:44px;
      --radius-sm:10px; --radius-md:16px; --radius-lg:24px; --radius-pill:999px;
      --shadow-card:0 10px 30px rgba(43,26,18,.09);
      --shadow-hover:0 18px 40px rgba(43,26,18,.16);
      --nav-height:72px; --container-max:1240px; --container-pad:28px;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    html{font-size:16px;scroll-behavior:smooth}
    body{font-family:var(--font-body);background:var(--cream);color:var(--text);line-height:1.55;-webkit-font-smoothing:antialiased}
    a{color:inherit;text-decoration:none}
    img{display:block;max-width:100%;max-height:100%;object-fit:cover}
    button{cursor:pointer;font-family:inherit}
    ul,ol{list-style:none}
    .container{max-width:var(--container-max);margin:0 auto;padding:0 var(--container-pad)}

    /* NAVBAR */
    .navbar{background:rgba(255,248,240,.92);backdrop-filter:blur(12px);border-bottom:1px solid var(--border);height:var(--nav-height);position:sticky;top:0;z-index:100}
    .navbar__inner{display:flex;align-items:center;justify-content:space-between;height:100%;max-width:var(--container-max);margin:0 auto;padding:0 var(--container-pad)}
    .navbar__brand{display:flex;align-items:center;gap:12px}
    .navbar__logo-mark{width:44px;height:44px;background:var(--coffee-800);color:var(--cream);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-weight:900;font-size:22px;line-height:1;flex-shrink:0}
    .navbar__logo-mark span{color:var(--caramel)}
    .navbar__brand-text{display:flex;flex-direction:column;line-height:1}
    .navbar__logo{font-family:var(--font-display);font-size:26px;font-weight:900;letter-spacing:-.5px;line-height:1}
    .navbar__logo em{font-style:normal;color:var(--coffee-500)}
    .navbar__tagline{font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--muted);font-weight:600;margin-top:3px}
    .navbar__actions{display:flex;align-items:center;gap:14px}
    .navbar__back-link{display:flex;align-items:center;gap:6px;font-size:14px;font-weight:600;color:var(--muted);padding:9px 14px;border-radius:var(--radius-pill);border:1px solid var(--border);background:#fff;transition:.2s}
    .navbar__back-link:hover{color:var(--coffee-800);border-color:var(--coffee-600)}
    .navbar__back-link svg{width:16px;height:16px}
    .navbar__cart{position:relative;display:flex;align-items:center;justify-content:center;width:46px;height:46px;background:var(--coffee-800);color:#fff;border:none;border-radius:50%;padding:0}
    .navbar__cart:hover{background:var(--coffee-600)}
    .navbar__cart svg{width:22px;height:22px}
    .navbar__cart-badge{position:absolute;top:-4px;right:-4px;background:var(--accent);color:#fff;font-size:11px;font-weight:700;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;border:2px solid var(--cream)}
    .navbar__hamburger{display:none;flex-direction:column;justify-content:center;gap:5px;background:none;border:1px solid var(--border);border-radius:10px;padding:4px;width:42px;height:42px}
    .navbar__hamburger span{display:block;width:20px;height:2px;background:var(--text);border-radius:2px;margin:0 auto;transition:.3s}
    .navbar__hamburger[aria-expanded="true"] span:nth-child(1){transform:translateY(7px) rotate(45deg)}
    .navbar__hamburger[aria-expanded="true"] span:nth-child(2){opacity:0}
    .navbar__hamburger[aria-expanded="true"] span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
    .navbar__mobile-menu{display:none;background:var(--cream);border-top:1px solid var(--border);overflow:hidden;max-height:0;transition:max-height .35s ease}
    .navbar__mobile-menu.is-open{max-height:400px}
    .navbar__mobile-menu a{display:block;padding:14px var(--container-pad);font-size:15px;font-weight:600;border-bottom:1px solid var(--border)}
    .navbar__mobile-menu a:last-child{border-bottom:none}

    /* HERO / PAGE HEADER */
    .page-header{background:radial-gradient(900px 320px at 85% 0%, #E8D5C4 0%, transparent 60%), linear-gradient(180deg, #FFF8F0 0%, #FDF1E3 100%);padding:48px var(--container-pad) 36px;max-width:var(--container-max);margin:0 auto}
    .page-header__eyebrow{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--border);padding:7px 12px;border-radius:var(--radius-pill);font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--coffee-600);margin-bottom:16px}
    .page-header__eyebrow i{width:8px;height:8px;background:#2E7D4F;border-radius:50%;display:inline-block}
    .page-header__title{font-family:var(--font-display);font-size:52px;font-weight:900;line-height:.95;letter-spacing:-1.5px;margin-bottom:12px}
    .page-header__title span{color:var(--coffee-500);font-style:italic;font-weight:700}
    .page-header__subtitle{font-size:16px;color:var(--muted);max-width:620px;line-height:1.6}
    .page-header__meta{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}
    .page-header__chip{background:#fff;border:1px solid var(--border);padding:8px 13px;border-radius:var(--radius-pill);font-size:13px;font-weight:600;color:var(--coffee-700);display:flex;align-items:center;gap:7px}

    /* CATALOGO */
    .catalog{background:var(--cream);padding:0 0 10px}
    .catalog__inner{max-width:var(--container-max);margin:0 auto;padding:28px var(--container-pad) 0}
    .catalog__section-label{display:flex;align-items:center;gap:12px;font-family:var(--font-display);font-size:28px;font-weight:700;letter-spacing:-.5px;text-transform:none;color:var(--coffee-800);margin-bottom:6px}
    .catalog__section-label::after{content:"";height:1px;flex:1;background:var(--border)}
    .catalog__section-count{font-family:var(--font-body);font-size:12px;font-weight:700;background:var(--coffee-800);color:#fff;padding:5px 10px;border-radius:var(--radius-pill);letter-spacing:.05em}
    .catalog__section-title{font-size:14px;color:var(--muted);margin-bottom:22px}
    .catalog__grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}

    /* PRODUCT CARD */
    .product-card{background:#fff;border:1px solid var(--border);border-radius:22px;overflow:hidden;box-shadow:var(--shadow-card);display:flex;flex-direction:column;transition:.25s}
    .product-card:hover{box-shadow:var(--shadow-hover);transform:translateY(-4px);border-color:#DCC7B2}
    .product-card__image-wrap{position:relative;background:var(--cream-3);overflow:hidden}
    .product-card__image{width:100%;aspect-ratio:4/3;object-fit:cover;display:block;transition:transform .5s}
    .product-card:hover .product-card__image{transform:scale(1.05)}
    .product-card__tag{position:absolute;top:12px;left:12px;background:rgba(255,255,255,.95);border:1px solid var(--border);padding:5px 10px;border-radius:var(--radius-pill);font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--coffee-700)}
    .product-card__body{padding:16px 16px 18px;display:flex;flex-direction:column;flex:1}
    .product-card__name{font-family:var(--font-display);font-size:18px;font-weight:700;line-height:1.25;margin-bottom:6px}
    .product-card__desc{font-size:13px;color:var(--muted);line-height:1.5;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .product-card__price-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
    .product-card__price{font-size:20px;font-weight:800;color:var(--coffee-800)}
    .product-card__price small{font-size:12px;color:var(--muted);font-weight:600}
    .product-card__link{font-size:13px;font-weight:600;color:var(--coffee-500);text-decoration:underline;text-underline-offset:3px;margin-bottom:12px;display:inline-block}
    .product-card__btn{display:block;width:100%;padding:12px;border:none;border-radius:12px;background:var(--coffee-800);color:#fff;font-size:14px;font-weight:700;text-align:center;transition:.2s;margin-top:auto}
    .product-card__btn:hover{background:var(--coffee-600);transform:translateY(-1px)}
    .product-card__btn:active{transform:scale(.98)}

    /* CONTACTO */
    .contact-section{background:linear-gradient(180deg,var(--cream) 0%, #F5E6D3 100%);padding:56px 0 60px}
    .contact-section__inner{max-width:760px;margin:0 auto;padding:0 var(--container-pad)}
    .contact-card{background:#fff;border:1px solid var(--border);border-radius:26px;padding:36px 36px 32px;box-shadow:var(--shadow-card);position:relative;overflow:hidden}
    .contact-card::before{content:"";position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,#2B1A12,#C89B7B,#C67C2E)}
    .contact-card__title{font-family:var(--font-display);font-size:30px;font-weight:900;text-align:center;margin-bottom:8px}
    .contact-card__subtitle{font-size:14px;color:var(--muted);text-align:center;margin-bottom:28px;line-height:1.6}
    .contact-card__form{display:flex;flex-direction:column;gap:18px}
    .contact-card__row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .form-group{display:flex;flex-direction:column;gap:7px}
    .form-group__label{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--coffee-700)}
    .form-group__input,.form-group__select,.form-group__textarea{background:#FFF8F0;border:1.5px solid var(--border-input);border-radius:12px;padding:12px 14px;font-family:var(--font-body);font-size:15px;color:var(--text);outline:none;transition:.2s;width:100%}
    .form-group__input::placeholder,.form-group__textarea::placeholder{color:var(--light)}
    .form-group__input:focus,.form-group__select:focus,.form-group__textarea:focus{border-color:var(--coffee-600);box-shadow:0 0 0 4px rgba(111,78,55,.1);background:#fff}
    .form-group__select{appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238B5E3C' stroke-width='1.8' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;padding-right:36px}
    .form-group__textarea{resize:vertical;min-height:110px}
    .contact-card__submit{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:14px 24px;background:var(--coffee-800);color:#fff;border:none;border-radius:14px;font-size:15px;font-weight:700;transition:.2s}
    .contact-card__submit:hover{background:var(--coffee-600)}
    .contact-card__submit:active{transform:scale(.98)}
    .contact-card__submit svg{width:18px;height:18px}

    /* FOOTER */
    .footer{background:#241407;color:#E8D5C4;border-top:1px solid #3A2415;padding:48px 0 28px}
    .footer__inner{max-width:var(--container-max);margin:0 auto;padding:0 var(--container-pad);display:grid;grid-template-columns:1.6fr 1fr 1fr 1.4fr;gap:40px}
    .footer__brand-name{font-family:var(--font-display);font-size:28px;font-weight:900;color:#fff;margin-bottom:10px}
    .footer__brand-name em{font-style:normal;color:var(--caramel)}
    .footer__brand-desc{font-size:14px;color:#CBB9A6;line-height:1.65;margin-bottom:18px}
    .footer__social{display:flex;gap:10px}
    .footer__social a{width:42px;height:42px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:50%;display:flex;align-items:center;justify-content:center;transition:.2s}
    .footer__social a:hover{background:var(--caramel);color:#241407}
    .footer__social img{width:22px;height:22px;object-fit:contain}
    .footer__col-title{font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:16px}
    .footer__links{display:flex;flex-direction:column;gap:10px}
    .footer__links a{font-size:14px;color:#CBB9A6}
    .footer__links a:hover{color:#fff}
    .footer__contact-list{display:flex;flex-direction:column;gap:13px}
    .footer__contact-item{display:flex;align-items:flex-start;gap:10px}
    .footer__contact-item svg{width:16px;height:16px;flex-shrink:0;margin-top:2px;color:var(--caramel)}
    .footer__contact-item span{font-size:14px;color:#CBB9A6;line-height:1.5}
    .footer__bottom{max-width:var(--container-max);margin:36px auto 0;padding:20px var(--container-pad) 0;border-top:1px solid rgba(255,255,255,.12);display:flex;justify-content:space-between;align-items:center;gap:12px}
    .footer__copyright{font-size:12px;color:#A99A8A}
    .footer__legal{display:flex;gap:20px}
    .footer__legal a{font-size:12px;color:#A99A8A}
    .footer__legal a:hover{color:#fff}
    .footer__cta{margin-top:16px;display:inline-flex;align-items:center;gap:8px;background:#25D366;color:#fff;font-size:13px;font-weight:700;padding:9px 14px;border-radius:999px}
    .img-placeholder img{width:100%;height:100%;object-fit:cover}
    .img-placeholder--pc{background:#2B1A12}
    .img-placeholder--chip{background:#4A2C1A}
    .img-placeholder--hand{background:#1c1c1c}
    .img-placeholder--rack{background:#0a0d0f}
    .img-detalle-producto{width:100%;max-height:400px;object-fit:contain;margin:0 auto}

    @media (max-width:1024px){
      :root{--container-pad:22px}
      .navbar__back-link{display:none}
      .navbar__hamburger{display:flex}
      .catalog__grid{grid-template-columns:repeat(2,1fr);gap:16px}
      .footer__inner{grid-template-columns:1fr 1fr;gap:32px}
      .page-header__title{font-size:42px}
    }
    @media (max-width:768px){
      :root{--container-pad:18px;--nav-height:64px}
      .navbar__tagline{display:none}
      .navbar__logo{font-size:22px}
      .page-header{padding:28px var(--container-pad) 24px}
      .page-header__title{font-size:36px}
      .catalog__grid{grid-template-columns:repeat(2,1fr);gap:12px}
      .product-card__body{padding:12px}
      .product-card__name{font-size:16px}
      .product-card__price{font-size:18px}
      .contact-card{padding:26px 18px}
      .contact-card__row{grid-template-columns:1fr}
      .footer__inner{grid-template-columns:1fr;gap:28px}
      .footer__bottom{flex-direction:column;text-align:center}
    }
    @media (max-width:480px){
      .catalog__grid{grid-template-columns:repeat(2,1fr);gap:10px}
      .product-card__btn{padding:10px;font-size:13px}
      .page-header__title{font-size:32px}
    }
  </style>
</head>
<body>

  <header class="navbar">
    <div class="navbar__inner">
      <a href="index.php" class="navbar__brand">
        <span class="navbar__logo-mark">S<span>·</span></span>
        <span class="navbar__brand-text">
          <span class="navbar__logo">Seb<em>Zah</em></span>
          <span class="navbar__tagline">Cafetería · Pachuca</span>
        </span>
      </a>
      <nav class="navbar__actions">
        <a href="carrito.php" class="navbar__back-link" aria-label="Mi pedido">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3L5 8l5 5"/></svg>
          Mi pedido
        </a>
        <a href="carrito.php" style="text-decoration: none;">
          <button class="navbar__cart" aria-label="Mi pedido">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span class="navbar__cart-badge" aria-hidden="true"><?php echo count($_SESSION['carrito']); ?></span>
          </button>
        </a>
        <button class="navbar__hamburger" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="mobile-menu"><span></span><span></span><span></span></button>
      </nav>
    </div>
    <nav class="navbar__mobile-menu" id="mobile-menu" aria-hidden="true">
      <a href="index.php">Inicio</a>
      <a href="carrito.php">Mi Pedido</a>
      <a href="#contacto">Contacto</a>
      <a href="http://www.segatec.com.mx/">Página Web</a>
    </nav>
  </header>

  <main>
    <div class="page-header">
      <span class="page-header__eyebrow"><i></i> Abierto hoy · Café recién hecho</span>
      <h1 class="page-header__title">Café que abraza.<br><span>Menú de SebZah</span></h1>
      <p class="page-header__subtitle">Café de especialidad, postres horneados al momento y antojos dulces. Pide en línea y recógelo calientito o te lo llevamos.</p>
      <div class="page-header__meta">
        <span class="page-header__chip">☕ &nbsp; Espresso · Latte · Capuchino</span>
        <span class="page-header__chip">🍰 &nbsp; Postres del día</span>
        <span class="page-header__chip">🛵 &nbsp; A domicilio y para recoger</span>
      </div>
    </div>

<?php
// 1. Obtener todas las categorías de la base de datos
$sql_categorias = "SELECT * FROM categorias";
$res_categorias = mysqli_query($conexion, $sql_categorias);

// 2. Iterar sobre cada categoría y crear su respectiva sección
while ($categoria = mysqli_fetch_assoc($res_categorias)) {
    $id_cat = $categoria['id'];
    $nombre_cat = htmlspecialchars($categoria['nombre']);
    
    // Obtener los productos que pertenecen a esta categoría específica
    $sql_productos = "SELECT * FROM productos WHERE categoria_id = '$id_cat'";
    $res_productos = mysqli_query($conexion, $sql_productos);
    
    // Solo mostramos la sección en pantalla si tiene al menos un producto adentro
    if ($res_productos && mysqli_num_rows($res_productos) > 0) {
?>
<section class="catalog" id="catalogo-<?php echo $id_cat; ?>" aria-label="<?php echo $nombre_cat; ?>">
    <div class="catalog__inner">
        <p class="catalog__section-label"><?php echo $nombre_cat; ?> <span class="catalog__section-count"><?php echo mysqli_num_rows($res_productos); ?> productos</span></p>
        <p class="catalog__section-title">Elige tu favorito y agrégalo a tu pedido.</p>
        <div class="catalog__grid">
        <?php
        while ($row = mysqli_fetch_assoc($res_productos)) {
            $id_producto_actual = $row['id'];
            $sql_imagen = "SELECT ruta_imagen FROM producto_imagenes WHERE producto_id = '$id_producto_actual' LIMIT 1";
            $res_imagen = mysqli_query($conexion, $sql_imagen);
            $imagen_portada = "img/placeholder.jpg"; 
            if ($res_imagen && mysqli_num_rows($res_imagen) > 0) {
                $fila_imagen = mysqli_fetch_assoc($res_imagen);
                $imagen_portada = $fila_imagen['ruta_imagen']; 
            }
        ?>
            <article class="product-card">
                <a href="producto.php?id=<?php echo $row['id']; ?>" class="product-card__image-wrap">
                    <span class="product-card__tag"><?php echo $nombre_cat; ?></span>
                    <img src="<?php echo $imagen_portada; ?>" alt="<?php echo htmlspecialchars($row['nombre']); ?>" class="product-card__image" onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                </a>
                <div class="product-card__body">
                    <h3 class="product-card__name"><?php echo htmlspecialchars($row['nombre']); ?></h3>
                    <p class="product-card__desc">Hecho al momento en SebZah, con ingredientes frescos.</p>
                    <div class="product-card__price-row">
                      <p class="product-card__price">MX$<?php echo number_format($row['precio'], 2); ?> <small>/ pza</small></p>
                      <span style="font-size:12px;color:#2E7D4F;font-weight:700;">● Disponible</span>
                    </div>
                    <a href="producto.php?id=<?php echo $row['id']; ?>" class="product-card__link">Ver ingredientes →</a>
                    <form action="index.php" method="POST" style="margin: 0; display: inline;">
                        <input type="hidden" name="id_producto" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="accion" value="agregar">
                        <button type="submit" class="product-card__btn">+ Agregar al pedido</button>
                    </form>
                </div>
            </article>
        <?php } ?>
        </div>
    </div>
</section>
<?php
    }
}
$sql_sin_cat = "SELECT * FROM productos WHERE categoria_id IS NULL OR categoria_id = 0";
$res_sin_cat = mysqli_query($conexion, $sql_sin_cat);
if ($res_sin_cat && mysqli_num_rows($res_sin_cat) > 0) {
?>
<section class="catalog" id="catalogo-sin-asignar" aria-label="Otros Productos">
    <div class="catalog__inner">
        <p class="catalog__section-label">Otros Antojos <span class="catalog__section-count">Sin asignar</span></p>
        <p class="catalog__section-title">Productos sin categoría, pero igual de ricos.</p>
        <div class="catalog__grid">
        <?php
        while ($row = mysqli_fetch_assoc($res_sin_cat)) {
            $id_producto_actual = $row['id'];
            $sql_imagen = "SELECT ruta_imagen FROM producto_imagenes WHERE producto_id = '$id_producto_actual' LIMIT 1";
            $res_imagen = mysqli_query($conexion, $sql_imagen);
            $imagen_portada = "img/placeholder.jpg"; 
            if ($res_imagen && mysqli_num_rows($res_imagen) > 0) {
                $fila_imagen = mysqli_fetch_assoc($res_imagen);
                $imagen_portada = $fila_imagen['ruta_imagen']; 
            }
        ?>
            <article class="product-card">
                <a href="producto.php?id=<?php echo $row['id']; ?>" class="product-card__image-wrap">
                    <span class="product-card__tag">SebZah</span>
                    <img src="<?php echo $imagen_portada; ?>" alt="<?php echo htmlspecialchars($row['nombre']); ?>" class="product-card__image" onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                </a>
                <div class="product-card__body">
                    <h3 class="product-card__name"><?php echo htmlspecialchars($row['nombre']); ?></h3>
                    <p class="product-card__desc">Hecho al momento en SebZah, con ingredientes frescos.</p>
                    <div class="product-card__price-row">
                      <p class="product-card__price">MX$<?php echo number_format($row['precio'], 2); ?> <small>/ pza</small></p>
                      <span style="font-size:12px;color:#2E7D4F;font-weight:700;">● Disponible</span>
                    </div>
                    <a href="producto.php?id=<?php echo $row['id']; ?>" class="product-card__link">Ver detalles →</a>
                    <form action="index.php" method="POST" style="margin: 0; display: inline;">
                        <input type="hidden" name="id_producto" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="accion" value="agregar">
                        <button type="submit" class="product-card__btn">+ Agregar al pedido</button>
                    </form>
                </div>
            </article>
        <?php } ?>
        </div>
    </div>
</section>
<?php } ?>

    <section class="contact-section" id="contacto" aria-label="Aclaraciones y dudas técnicas">
  <div class="contact-section__inner">
    <div class="contact-card">
      <h2 class="contact-card__title">¿Quejas o comentarios?</h2>
      <p class="contact-card__subtitle">Escríbenos, te responderemos lo más rápido posible. ¿Quieres algo sin azúcar, extra caliente o un pedido especial? Dínoslo aquí.</p>
      <form action="https://formspree.io/f/xyewazdq" method="POST" class="contact-card__form" aria-label="Formulario de contacto">
        <input type="hidden" name="_next" value="http://tusitio.com/index.php">
        <div class="contact-card__row">
          <div class="form-group">
            <label class="form-group__label" for="nombre">Nombre Completo</label>
            <input class="form-group__input" type="text" id="nombre" name="nombre" placeholder="Juan Pérez" autocomplete="name" required />
          </div>
          <div class="form-group">
            <label class="form-group__label" for="correo">Correo Electrónico</label>
            <input class="form-group__input" type="email" id="correo" name="correo" placeholder="correo@ejemplo.com" autocomplete="email" required />
          </div>
        </div>
        <div class="form-group">
          <label class="form-group__label" for="tipo-equipo">TIPO DE PEDIDO</label>
          <select class="form-group__select" id="tipo-equipo" name="tipo-equipo" required>
                  <option value="laptop">Pedido a domicilio</option>
                  <option value="otro">Pedido para recoger en tienda</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-group__label" for="mensaje">Mensaje</label>
          <textarea class="form-group__textarea" id="mensaje" name="mensaje" placeholder="Describe tu duda o pedido especial..." required></textarea>
        </div>
        <button class="contact-card__submit" type="submit">
          Enviar mensaje
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
      </form>
      </div>
  </div>
</section>
</main>

  <footer class="footer">
    <div class="footer__inner">
      <div class="footer__brand">
        <p class="footer__brand-name">Seb<em>Zah</em></p>
        <p class="footer__brand-desc">Café, postres y antojos hechos al momento. <br>
        Ven o pide y disfruta nuestra selección exclusiva de cafés de alta calidad solo en Cafetería SebZah.</p><br/>
                <div class="footer__social" aria-label="Redes sociales">
          <a href="https://wa.me/527711793002?text=Hola,%20vengo%20de%20su%20web%20." target="_blank" aria-label="WhatsApp"><img src="whatsapp.png" alt="WhatsApp"></a>
        </div>
          <a href="https://wa.me/527711793002?text=Hola,%20vengo%20de%20su%20web%20." class="footer__cta">💬 Comunicate con nosotros</a>
      </div>
      <div>
        <p class="footer__col-title">Navegación</p>
        <nav class="footer__links" aria-label="Navegación del sitio">
          <a href="index.php">Inicio</a>
          <a href="carrito.php">Pedido</a>
          <a href="#contacto">Contacto</a>
        </nav>
      </div>
      <div>
        <p class="footer__col-title">Horario</p>
        <ul class="footer__contact-list">
          <li class="footer__contact-item"><span>Lun - Vie: 8:00 AM - 8:00 PM<br>Sáb - Dom: 9:00 AM - 7:00 PM</span></li>
        </ul>
      </div>
      <div>
        <p class="footer__col-title">Contacto</p>
        <ul class="footer__contact-list">
          <li class="footer__contact-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>CECyTEH Plantel Pachuca Hidalgo Piracantos.</span>
          </li>
          <li class="footer__contact-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            <span>+52 771 179 3002</span>
          </li>
          <li class="footer__contact-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span>codestudiow@gmail.com</span>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer__bottom">
      <p class="footer__copyright">© 2026 Cafetería SebZah. Todos los derechos reservados.</p>
      <div class="footer__legal"><a href="privacidad.php">Política de Privacidad</a></div>
    </div>
  </footer>

  <script>
    (function () {
      var btn  = document.querySelector('.navbar__hamburger');
      var menu = document.getElementById('mobile-menu');
      if (!btn || !menu) return;
      btn.addEventListener('click', function () {
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!expanded));
        menu.setAttribute('aria-hidden', String(expanded));
        menu.classList.toggle('is-open', !expanded);
      });
      menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          btn.setAttribute('aria-expanded', 'false');
          menu.setAttribute('aria-hidden', 'true');
          menu.classList.remove('is-open');
        });
      });
    })();
  </script>
</body>
</html>