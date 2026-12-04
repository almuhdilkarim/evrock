<?php

function evrock_editer_model() {

    $fonds_viewer = [
        'title'     => 'Record Center',                         // page title
        'parent'    => '',                                      // parent url : parent url / null 
        'menu'      => 'Archives',                              // menu title 
        'caps'      => 'manage_options',                        // page capabilities
        'icon'      => 'dashicons-archive',                     // menu Icon : dash icon / svg
        'position'  => 2,                                       // menu posistion : integrer
        'post_type' => ['record', 'archive', 'document'],       // custom post type : string or array
        'maxs_list' => 5,                                       // maximum of post list : integrer
        'taxonomy'  => [],                                      // taxonomy slug : array 
        'reader'    => ['archive-file'],
        'admin_uri' => 'admin.php?page=editer_archives',         // current screen id : string
        'modules'   => [                                         // manage module
            'circulation' => [ 
                'serving'    => 'manage_options', 
                'tracking'   => 'manage_options', 
                'histories'  => 'manage_options',
            ], 
            'migration'   => [ 
                'arteri' => 'manage_options',
            ],
        ],
        'assets'    => [
            'style'     => '',                                  // base url is plugin url // default ( fill blank ) 
            'script'    => '',                                  // base url is plugin url // default ( fill blank )   
            'localize'  => [],                                  // localize javascript variable
        ],
       
    ];
    $fonds = new rozard_editer();
    $fonds->create($fonds_viewer);
  
}
add_action('init', 'evrock_editer_model');



/*** CIRCULATION */

function evrock_circulation_serving() {

    global $current_user;
    $serving_form = [ // render form using action hook
        'name'     => 'circulation_serving',                // form identifier   * Required
        'caps'     => '',                                   // user capabilities * Required
        'hook'     => 'archives_circulation_serving',       // action hook callback
        'page'     => 'post',                               // page slug // spesific url        
        'layout'   => 'fields',                             // layout ( sidenav, topnav, 'normal', 'single', 'fields'  ) 
        'attr'     => [
            'enctype'   => 'multipart/form-data',       
            'data-test' => 'form-display',
        ],
        'buttons'   => [ 
            [ 
                'icon'   => 'ti-layout-tab',
                'title'  => 'Button 1',
                'action' => 'action-2',
                'method' => 'fetching',         // action method ( fetching, native ) 
            ], 

        ],
        'sections' => [                                             // render field as section or tab mode    
            'section_1'  => [
                'title'  => 'Section 1',
                'desc'   => 'Desc Section 1',
                'caps'   => '',                                 // section capabilities ( default : manage_options )
                'icon'   => '',
                'fields' => [
                    'search_content' =>[
                        'type'   => 'post',
                        'keys'   => 'post-id',
                        'caps'   => '',
                        'label'  => 'Select Archive',
                        'value'  => '',
                        'option' => [                                   // class WP_Query {}
                            'post_type'      => ['archive', 'record', 'document'],
                            'posts_per_page' => 10,
                        ],                                              
                        'desc'   => '',
                        'attr'   => [
                            'data-model'  => 'multiple',              // tipe data input
                            'placeholder' => 'Input search keyword',  // always use double qoutes for space support string
                        ],
                        'error'  => '',
                        'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => '',                // ( high, normal, none )   
                        'screen' => '',
                    ],
                    'loan_purpose' =>[
                        'type'   => 'textarea',
                        'keys'   => 'loan-purpose',
                        'caps'   => '',
                        'label'  => 'Purposes',
                        'value'  => '',
                        'desc'   => '',
                        'attr'   => [
                            'placeholder' => '"Insert text"', // always use double qoutes for space support string
                            'cols'        => 50,
                            'rows'        => 10,
                        ],
                        'error'  => '',
                        'table'  => false,                    // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => 'secure',                 // ( secure, normal, none )   
                        'screen' => '',
                    ],
                    'loan_user' =>[
                        'type'   => 'user',
                        'keys'   => 'user-id',
                        'caps'   => '',
                        'label'  => 'User',
                        'value'  => '',
                        'option' => [],                                 // roles name
                        'desc'   => '',
                        'attr'   => [
                            'data-model'  => 'single',                  // type of input data ( single of multiple)
                            'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                        ],
                        'error'  => '',
                        'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => '',                // ( high, normal, none )   
                        'screen' => 'admin.php?page=rozard-testing',
                    ],
                    'staff_user' =>[
                        'type'   => 'text',
                        'keys'   => 'loan-purposes',
                        'caps'   => '',
                        'label'  => 'Staff',
                        'value'  => $current_user->display_name,
                        'desc'   => '',
                        'attr'   => [
                            'placeholder' => '"Insert text"', // always use double qoutes for space support string
                            'readonly'    => '',
                        ],
                        'error'  => '',
                        'table'  => false,                    // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => 'secure',                 // ( secure, normal, none )   
                        'screen' => '',
                    ],
                    'loan_date' =>[
                        'type'   => 'date',
                        'keys'   => 'loan-date',
                        'caps'   => '',
                        'label'  => 'Loan Date',
                        'before' => '',
                        'after'  => '',
                        'value'  => '',
                        'desc'   => '',
                        'attr'   => [],
                        'error'  => '',
                        'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => '',                // ( high, normal, none )   
                        'screen' => '',
                    ],
                    'return_date' =>[
                        'type'   => 'date',
                        'keys'   => 'return-date',
                        'caps'   => '',
                        'label'  => 'Return Date',
                        'before' => '',
                        'after'  => '',
                        'value'  => '',
                        'desc'   => '',
                        'attr'   => [],
                        'error'  => '',
                        'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => '',                // ( high, normal, none )   
                        'screen' => '',
                    ],                        // data rendered field     
                ],
            ],
        ],
    ];
    $serving_create = new forms;
    $serving_create->create( $serving_form );



    // serving method
    /*
    if( isset( $_POST['process-loan'] ) ) 
    {
        $post_data = json_encode( explode(",", $_POST['post-id'] ));

        $wpdb->insert( $tables, array(
            'post_ids' => $post_data, 
            'staf_ids' => $current_user->ID,
            'user_ids' => $_POST['user-id'],
            'purposes' => $_POST['loan-purpose'], 
            'borrowed' => $_POST['loan-date'],
            'schedule' => $_POST['return-date']
            )
        );

        $lastid = $wpdb->insert_id;

        if( $lastid > 0 ) 
        { 
            $data = [ 
                'type'    => 'success',
                'caps'    => 'manage_options',
                'kill'    =>  false, 
                'urls'    => 'manage_options',
                'title'   => 'Success',
                'message' => 'Archive loan success.',
            ];
            new notice( $data );

        } 
        else 
        { 
            $data = [ 
                'type'    => 'error',
                'caps'    => 'manage_options',
                'kill'    =>  false, 
                'urls'    => 'manage_options',
                'title'   => 'Error',
                'message' => 'Archive loan failed.',
            ];
            new notice( $data );
        }
    }*/

}
add_action('init', 'evrock_circulation_serving', 999);


function evrock_circulation_tracking() {

    echo 'tracking';
}
add_action('archives_circulation_tracking', 'evrock_circulation_tracking');



function evrock_circulation_histories() {

    echo 'history';
}
add_action('archives_circulation_histories', 'evrock_circulation_histories');





// over Menu
/*$overview_update_menu = [
    'modif_index_menu' => [
        'parent' => '',
        'id'     => 'Dashboard',                // menu id 
        'title'  => 'Overview',
        'caps'   => '',   
        'slug'   => '',   
        'icon'   => 'dashicons-chart-area',   
    ],
    'modif_home_menu' => [
        'parent' => 'index.php',
        'id'     => 'Home',                     // menu id 
        'title'  => 'Report',
        'caps'   => '',   
        'slug'   => '',   
        'icon'   => '',   
    ],
];*/
// $overview_updmenus = new menu;
// $overview_updmenus->change( $overview_update_menu );