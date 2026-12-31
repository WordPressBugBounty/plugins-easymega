<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly

$paged = $query->query_vars['paged'];
if (!$paged) {
    $paged = 1;
}
$easymega_next_page = intval($paged) + 1;
if ($easymega_next_page > $query->max_num_pages) {
    $easymega_next_page = 0;
}
$easymega_prev_page = $paged - 1;

if ($easymega_prev_page || $easymega_next_page) {
?>
    <div class="nav-tab-paging">
        <a href="#" data-paged="<?php echo esc_attr($easymega_prev_page); ?>" class="tab-paging back-page <?php echo ($easymega_prev_page > 0) ? 'active' : 'disable'; ?>"><span class="screen-reader-text"><?php esc_html_e('Previous', 'easymega'); ?></span></a>
        <a href="#" data-paged="<?php echo esc_attr($easymega_next_page); ?>" class="tab-paging next-page <?php echo ($easymega_next_page) ? 'active' : 'disable'; ?>"><span class="screen-reader-text"><?php esc_html_e('Next', 'easymega'); ?></span></a>
    </div>
<?php
}
