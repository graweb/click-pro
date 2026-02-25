<?php 
if (!defined('ABSPATH')) exit; 

$customer = get_query_var('clickpro_customer');
$event    = get_query_var('clickpro_event');

// Aqui futuramente você pode puxar as imagens do banco
$gallery_images = [
    'https://picsum.photos/800/600?random=1',
    'https://picsum.photos/800/600?random=2',
    'https://picsum.photos/800/600?random=3',
    'https://picsum.photos/800/600?random=4',
    'https://picsum.photos/800/600?random=5',
    'https://picsum.photos/800/600?random=6'
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo esc_html($customer->name); ?> - Galeria</title>
    <?php wp_head(); ?>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f5f5f5;
    color:#222;
}

.hero{
    background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.6)),
               url('https://picsum.photos/1600/900?blur=2') center/cover;
    padding:120px 20px;
    text-align:center;
    color:#fff;
}

.hero h1{
    font-size:48px;
    margin-bottom:10px;
}

.hero p{
    font-size:20px;
    opacity:0.9;
}

.container{
    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
}

.section-title{
    text-align:center;
    font-size:32px;
    margin-bottom:40px;
}

.gallery{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}

.gallery img{
    width:100%;
    height:300px;
    object-fit:cover;
    border-radius:12px;
    cursor:pointer;
    transition:0.3s ease;
}

.gallery img:hover{
    transform:scale(1.05);
}

.cta-section{
    background:#111;
    color:#fff;
    padding:60px 20px;
    text-align:center;
    margin-top:80px;
}

.cta-section h2{
    font-size:32px;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:15px 30px;
    background:#d4af37;
    color:#000;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    background:#c19b2c;
}

.footer{
    text-align:center;
    padding:30px;
    font-size:14px;
    background:#000;
    color:#aaa;
    margin-top:60px;
}

/* Lightbox */
.lightbox{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.9);
    justify-content:center;
    align-items:center;
    z-index:999;
}

.lightbox img{
    max-width:90%;
    max-height:80%;
    border-radius:10px;
}
</style>

</head>
<body>

<div class="hero">
    <h1><?php echo esc_html($customer->name); ?></h1>
    <p>Seu grande dia foi incrível! Reviva cada momento ✨</p>
</div>

<div class="container">

    <h2 class="section-title">Galeria do Evento</h2>

    <div class="gallery">
        <?php foreach($gallery_images as $img): ?>
            <img src="<?php echo esc_url($img); ?>" onclick="openLightbox(this.src)">
        <?php endforeach; ?>
    </div>

</div>

<div class="cta-section">
    <h2>Transforme suas memórias em um Álbum Premium</h2>
    <p>Veja as opções exclusivas de álbuns com a Frigoletto’s Fotos.</p>
    <a href="#" class="btn">Ver Opções de Álbum</a>
</div>

<div class="footer">
    © <?php echo date('Y'); ?> Frigoletto’s Fotos - Todos os direitos reservados
</div>

<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <img id="lightbox-img">
</div>

<script>
function openLightbox(src){
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').style.display = 'flex';
}

function closeLightbox(){
    document.getElementById('lightbox').style.display = 'none';
}
</script>

<?php wp_footer(); ?>
</body>
</html>