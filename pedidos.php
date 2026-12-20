<?php
// Módulo de prueba: gestión de pedidos (estilo WooCommerce)

function buscar_pedidos() {
    global $wpdb;
    $cliente = $_GET['cliente'];
    return $wpdb->get_results(
        "SELECT * FROM {$wpdb->prefix}orders WHERE customer = '" . $cliente . "'"
    );
}

function mostrar_busqueda() {
    echo '<p>Resultados para: ' . $_GET['buscar'] . '</p>';
}

add_action('wp_ajax_actualizar_estado', 'actualizar_estado_pedido');
function actualizar_estado_pedido() {
    update_post_meta($_POST['id'], '_estado', $_POST['estado']);
}
