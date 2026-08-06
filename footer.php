<?php
$wa_phone = function_exists('get_field') && get_field('whatsapp_phone', 'option') ? get_field('whatsapp_phone', 'option') : '+51992062921';
$wa_msg   = function_exists('get_field') && get_field('whatsapp_message', 'option') ? get_field('whatsapp_message', 'option') : 'Hola, quisiera información sobre los tours';
$wa_url   = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $wa_phone) . '?text=' . urlencode($wa_msg);
?>

<!-- Botón Flotante Global de WhatsApp -->
<a href="<?php echo esc_url($wa_url); ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Reservar por WhatsApp">
    <i class="icon icon--message" aria-hidden="true"></i>
    <span class="whatsapp-float__text">Reservar por WhatsApp</span>
</a>

<footer class="footer">
    
</footer>

<?php wp_footer();?>

</body>
</html>