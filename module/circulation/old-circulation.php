<?php

function evrock_circulation_model() {

    // loan page
    $circulation_loan_page = [
        'caps'    => 'evrock_circulation',
        'layout'  => 'full-width',   // full-width, left-sidebar, right-sidebar, two-column, three-column, four-column,  six-column  
        'page'    => [
            'title'     => 'Manage Circulation',
            'menu'      => 'Circulation',
            'parent'    => '',                  // parent url, if parent null register page as primary menu
            'slug'      => 'manage-circulation',
            'icon'      => 'dashicons-tide',
            'position'  => 11,
        ],
        'assets'  => [                    
            'style'     => '_assets/styles/test.css',   // base url is plugin url
            'script'    => '',                          // base url is plugin url    
            'localize'  => [                            // localize javascript variable
                // 'admin' => 'wpadmin/ajax',              // example format
            ],
        ],                  
    ];
    $circulation_loan = new page();
    $circulation_loan->create($circulation_loan_page);


    // track page
    $circulation_track_page = [
        'caps'    => 'evrock_circulation',
        'layout'  => 'full-width',   // full-width, left-sidebar, right-sidebar, two-column, three-column, four-column,  six-column  
        'page'    => [
            'title'     => 'Track Circulation',
            'menu'      => 'History',
            'parent'    => 'manage-circulation',                  // parent url, if parent null register page as primary menu
            'slug'      => 'track-circulation',
            'icon'      => '',
            'position'  => 11,
        ],
        'assets'  => [                    
            'style'     => '_assets/styles/test.css',   // base url is plugin url
            'script'    => '',                          // base url is plugin url    
            'localize'  => [                            // localize javascript variable
                // 'admin' => 'wpadmin/ajax',              // example format
            ],
        ],                  
    ];
    $circulation_track = new page();
    $circulation_track->create( $circulation_track_page );


    // update Menu
    $circulation_update_menu = [
        'modif_module_menu' => [
            'parent' => 'manage-circulation',                         // modif existing wordpress menu
            'id'     => 'Circulation',                    // menu id 
            'title'  => 'Manage',
            'caps'   => '',   
            'slug'   => '',   
            'icon'   => '',   
        ],
    ];
    $circulation_updmenus = new menu;
    $circulation_updmenus->change( $circulation_update_menu );


    // module load
    require_once( evr_mod . 'circulation/manage.php' );
    require_once( evr_mod . 'circulation/history.php' );
}
add_action( 'init',  'evrock_circulation_model' );



function evrock_circulation_track_assets() {
         
    $help = new assistant;
    $screen = $help->admin_uri();

    if ( is_user_logged_in() && current_user_can( 'evrock_circulation' ) && current_user_can( 'manage_options' ) && $screen === 'admin.php?page=manage-circulation'
        || is_user_logged_in() && current_user_can( 'evrock_circulation' ) && current_user_can( 'manage_options' ) && $screen === 'admin.php?page=track-circulation'
    ){
        wp_enqueue_style( 'evrock-circulation', evr_css . 'evrock-circulation.css' );
        wp_enqueue_script( 'evrock-circulation', evr_jvs . 'evrock-circulation.js');
        wp_enqueue_script( 'evrock-player', evr_jvs . 'evrock-animator.js');


        wp_localize_script( 'evrock-circulation', 'evrock_circulation', array(
                'url'               =>  admin_url('admin-ajax.php'),
                'page_now'          =>  1,
                'loan_search'       => 'manage_circulation_search_method',
                'loan_return'       => 'manage_circulation_return_method',
                'nonce_loan_return' =>  wp_create_nonce( 'loan_return' ),
                'nonce_loan_search' =>  wp_create_nonce( 'loan_search' ),
            ) 
        );
    } 
}
add_action( 'admin_enqueue_scripts', 'evrock_circulation_track_assets' );


