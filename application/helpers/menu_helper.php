<?php
function is_active($menu) {
    $CI =& get_instance();
    return ($CI->uri->segment(1) == $menu) ? 'active' : '';
}

function is_open($menus = []) {
    $CI =& get_instance();
    return in_array($CI->uri->segment(1), $menus) ? 'show' : '';
}

function is_active_sub($menu, $sub) {
    $CI =& get_instance();
    return ($CI->uri->segment(1) == $menu && $CI->uri->segment(2) == $sub) ? 'active' : '';
}