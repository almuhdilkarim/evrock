<?php

/**
 *  TESTER MODULE
 *  remove comment to activate tester model
 */



    $evrock_access_page = [
        'menu_type'     => 'child',                  // parent | child  | free
        'menu_title'    => 'Evrock Access',          // menu title
        'menu_position' =>  20,                      // menu posisition
        'menu_parent'   => '',                       // parent url slug
        'dash_icon'     => 'dashicons-open-folder',  // menu icons for parent menu_type mode
        'themify_icon'  => '',                       // menu icons for external apps or custom function       
        'page_title'    => 'Evrock Access Manager',  // page title
        'capability'    => 'manage_archives',        // page capability 
        'layout_type'   => 'right-sidebar',          // left-sidebar, right-sidebar, dual-sidebar, full-widht, custom-cols
        'layout_cols'   =>  3,                       // insert number of column, used when custom-cols layout types
    ];
    new mozard_page ( $evrock_access_page );


