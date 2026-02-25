<?php if (!defined('ABSPATH')) exit; ?>

<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap">
    <h1 class="wp-heading-inline">Dashboard</h1>
    <hr class="wp-header-end">

    <div class="clickpro-dashboard-layout">

        <!-- COLUNA ESQUERDA -->
        <div class="clickpro-cards">

            <!-- CARD PRÓXIMO EVENTO -->
            <div class="postbox clickpro-card next">
                <div class="inside">
                    <h3>Próximo Evento</h3>

                    <?php if (!empty($next_event)) : 

                        $event_types = ClickPro_Events::get_event_types();

                        $event_label = isset($event_types[$next_event->title]) 
                            ? $event_types[$next_event->title] 
                            : $next_event->title;

                        $event_date_formatted = date('d/m/Y H:i', strtotime($next_event->event_date));
                    ?>

                        <div class="clickpro-stats">

                            <div>
                                <span class="label"><?php echo esc_html($event_label); ?></span>
                            </div>

                            <div>
                                <span class="label"><?php echo esc_html($next_event->customer_name); ?></span>
                            </div>

                            <div>
                                <span class="label"><?php echo esc_html($event_date_formatted); ?>hs</span>
                            </div>

                        </div>

                    <?php else: ?>

                        <p>Nenhum evento futuro encontrado.</p>

                    <?php endif; ?>
                </div>
            </div>


            <!-- CARD CLIENTES -->
            <div class="postbox clickpro-card">
                <div class="inside">
                    <h3>Clientes</h3>

                    <div class="clickpro-stats">

                        <div>
                            <span class="label status-active">● Ativos</span>
                            <span class="value"><?php echo $customers_active; ?></span>
                        </div>

                        <div>
                            <span class="label status-inactive">● Inativos</span>
                            <span class="value"><?php echo $customers_inactive; ?></span>
                        </div>

                        <div class="total">
                            <span class="label">Total</span>
                            <span class="value">
                                <?php echo $customers_active + $customers_inactive; ?>
                            </span>
                        </div>

                    </div>
                </div>
            </div>


            <!-- CARD EVENTOS -->
            <div class="postbox clickpro-card">
                <div class="inside">
                    <h3>Eventos</h3>

                    <div class="clickpro-stats">

                        <?php 
                        $total_events = 0;
                        $statuses = ClickPro_Events::get_statuses();

                        $color_map = [
                            'em_andamento' => 'status-em_andamento',
                            'remarcado'    => 'status-remarcado',
                            'concluido'    => 'status-concluido',
                            'cancelado'    => 'status-cancelado',
                            'expirado'     => 'status-expirado',
                        ];

                        foreach ($statuses as $key => $label):

                            $count = isset($event_status_counts[$key]) 
                                ? $event_status_counts[$key]->total 
                                : 0;

                            $total_events += $count;

                            $class = isset($color_map[$key]) ? $color_map[$key] : '';
                        ?>
                            <div>
                                <span class="label <?php echo esc_attr($class); ?>">
                                    ● <?php echo esc_html($label); ?>
                                </span>
                                <span class="value"><?php echo $count; ?></span>
                            </div>
                        <?php endforeach; ?>

                        <div class="total">
                            <span class="label">Total</span>
                            <span class="value"><?php echo $total_events; ?></span>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- COLUNA DIREITA -->
        <div class="clickpro-calendar-wrapper">
            <div class="postbox">
                <div class="inside">
                    <div id="clickpro-calendar"></div>
                </div>
            </div>
        </div>

    </div>

    <div id="clickpro-modal" class="clickpro-modal">
        <div class="clickpro-modal-content">

            <span class="clickpro-close" onclick="closeClickProModal()">×</span>

            <h2 id="modal-title"></h2>

            <p><strong>Cliente:</strong> <span id="modal-customer"></span></p>
            <p><strong>Data:</strong> <span id="modal-date"></span></p>

            <br>
            <button class="button button-secondary" onclick="closeClickProModal()">Fechar</button>

        </div>
    </div>
</div>

<style>
.clickpro-dashboard-layout{
    display:flex;
    gap:15px;
    margin-top:10px;
}

.clickpro-cards{
    width:260px;
    display:flex;
    flex-direction:column;
}

.next{
    background-color:lightyellow;
}

.clickpro-card h2{
    margin-bottom:15px;
}

.clickpro-stats{
    display:flex;
    flex-direction:column;
    gap:2px;
}

.clickpro-stats div{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    padding:3px 0;
    border-bottom:1px solid #eee;
}

.clickpro-stats .value{
    font-weight:bold;
    font-size:16px;
}

.clickpro-stats .total{
    border-top:2px solid #ddd;
}

.clickpro-stats .total .value{
    font-size:18px;
}

/* ===== CORES ===== */

/* Clientes */
.status-active{
    color:#1e7e34;
    font-weight:600;
}

.status-inactive{
    color:#c82333;
    font-weight:600;
}

/* Eventos */
.status-em_andamento{
    color:#28a745;
    font-weight:600;
}

.status-remarcado{
    color:#fd7e14;
    font-weight:600;
}

.status-concluido{
    color:#0073aa;
    font-weight:600;
}

.status-cancelado{
    color:#dc3545;
    font-weight:600;
}

.status-expirado{
    color:#6c757d;
    font-weight:600;
}

.clickpro-calendar-wrapper{
    flex:1;
}

.clickpro-modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.6);
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.clickpro-modal-content{
    background:#fff;
    padding:30px;
    width:300px;
    border-radius:8px;
    position:relative;
}

.clickpro-close{
    position:absolute;
    top:10px;
    right:15px;
    font-size:20px;
    cursor:pointer;
}

@media (max-width:1200px){
    .clickpro-dashboard-layout{
        flex-direction:column;
    }

    .clickpro-cards{
        width:100%;
    }
}
</style>


<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const calendarEl = document.getElementById('clickpro-calendar');

    <?php $event_types = ClickPro_Events::get_event_types(); ?>

    const events = [
        <?php foreach($events_calendar as $event): 

            $label = isset($event_types[$event->title]) 
                ? $event_types[$event->title] 
                : $event->title;
            ?>
            {
            id: "<?php echo $event->id; ?>",
            title: "<?php echo esc_js($label); ?>",
            start: "<?php echo esc_js(date('Y-m-d\TH:i:s', strtotime($event->event_date))); ?>",
            extendedProps: {
                customer: "<?php echo esc_js($event->customer_name); ?>",
                status: "<?php echo esc_js($event->status); ?>",
                date: "<?php echo esc_js(date('d/m/Y H:i', strtotime($event->event_date))); ?>"
            }
            },
        <?php endforeach; ?>
    ];

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 700,
        locale: 'pt-br',
        events: events,

        eventClick: function(info){

            const e = info.event;

            document.getElementById('modal-title').innerText = e.title;
            document.getElementById('modal-customer').innerText = e.extendedProps.customer;
            document.getElementById('modal-date').innerText = e.extendedProps.date + "hs";

            document.getElementById('clickpro-modal').style.display = 'flex';
        }

    });

    calendar.render();

});
</script>

<script>
function closeClickProModal(){
    document.getElementById('clickpro-modal').style.display = 'none';
}
</script>