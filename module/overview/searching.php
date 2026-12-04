<?php


function evrock_searching_ponds() {

    $search_ponds = [
        'title'     => 'Record Center',                        // page title
        'parent'    => 'index.php',                            // parent url : parent url / null 
        'menu'      => 'Search',                               // menu title
        'caps'      => 'manage_options',                       // page capabilities
        'icon'      => 'dashicons-feedback',                   // menu Icon
        'position'  => 10,                                     // menu posistion
        'post_type' => [ 'document', 'archive', 'record'],     // custom post type : string or array
        'maxs_list' => 10,                                     // maximum of post list : integrer
        'taxonomy'  => 'pond',                                 // taxonomy slug : string 
        'scren_ids' => 'dashboard_page_record-center-taxmap',  // current screen id : string
        'devels'    => false,                                  // developer mode, show hook or not : bolean
    ];
    new taxmap($search_ponds);

}
add_action('init', 'evrock_searching_ponds');
