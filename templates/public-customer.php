<?php 
if (!defined('ABSPATH')) exit; 
$customer = get_query_var('clickpro_customer');
$event    = get_query_var('clickpro_event');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo esc_html($customer->name); ?></title>
    <?php wp_head(); ?>

    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
        }

        .portal {
            max-width:900px;
            margin:20px auto;
            background:#fff;
            padding:20px;
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top:0;
            text-align:center;
        }

        .countdown-wrapper {
            margin:20px 0;
            text-align:center;
        }

        .countdown {
            display:flex;
            justify-content:center;
            gap:20px;
            margin-top:20px;
        }

        .time-box {
            background:linear-gradient(135deg,#111,#333);
            color:#fff;
            padding:25px 20px;
            border-radius:12px;
            min-width:110px;
            box-shadow:0 10px 20px rgba(0,0,0,0.15);
        }

        .time-box span {
            font-size:36px;
            font-weight:bold;
            display:block;
        }

        .time-box small {
            font-size:14px;
            opacity:0.8;
        }

        .missions {
            margin-top:40px;
        }

        .missions h3 {
            text-align:center;
        }

        .mission {
            padding:15px;
            border-left:4px solid #111;
            background:#f9f9f9;
            margin-bottom:15px;
            border-radius:6px;
        }

        .event-date {
            font-size:30px;
            color:#555;
            text-align:center;
        }
    </style>
</head>
<body>

<div class="portal">

    <h1><b><?php echo esc_html($customer->name); ?></b></h1>

    <p class="event-date">
        <b><?php echo date_i18n('d/m/Y H:i', strtotime($event->event_date)); ?>hs</b>
    </p>

    <div class="countdown-wrapper">
        <h3>Faltam para o grande dia:</h3>

        <div class="countdown" id="countdown">
            <div class="time-box">
                <span id="days">00</span>
                <small>Dias</small>
            </div>
            <div class="time-box">
                <span id="hours">00</span>
                <small>Horas</small>
            </div>
            <div class="time-box">
                <span id="minutes">00</span>
                <small>Minutos</small>
            </div>
            <div class="time-box">
                <span id="seconds">00</span>
                <small>Segundos</small>
            </div>
        </div>

        <div id="event-status-message" style="margin-top:20px;font-size:20px;font-weight:bold;"></div>
    </div>

    <div class="missions">
        <h3>Missões do Evento</h3>

        <div class="mission">
            📸 Marque seu ensaio
        </div>

        <div class="mission">
            📖 Veja as opções de álbum com a <strong>Frigoletto`s Fotos</strong>
        </div>

        <div class="mission">
            📲 Poste uma foto marcando a <strong>Frigoletto`s Fotos</strong>
        </div>
    </div>

</div>

<script>
(function(){

    const eventDate = new Date("<?php echo esc_js(date('c', strtotime($event->event_date))); ?>").getTime();
    const messageEl = document.getElementById("event-status-message");

    function updateCountdown(){

        const now = new Date().getTime();
        const distance = eventDate - now;

        if(distance <= 0){

            messageEl.innerHTML = "🎉 O evento já começou!";
            document.getElementById("countdown").style.display = "none";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("days").innerText = String(days).padStart(2,'0');
        document.getElementById("hours").innerText = String(hours).padStart(2,'0');
        document.getElementById("minutes").innerText = String(minutes).padStart(2,'0');
        document.getElementById("seconds").innerText = String(seconds).padStart(2,'0');
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

})();
</script>

<?php wp_footer(); ?>
</body>
</html>