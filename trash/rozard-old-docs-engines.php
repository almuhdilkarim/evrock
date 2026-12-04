<?php




/***  POST */
// create new post and metabox
$post_normal = [ // create custom post only
	'name'      => 'Testsajo Posting',
	'icons'     => '',
	'position'  => 20,
	'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
	'hierarchy' => true,
	'menu_args' => true,                        // true, false or parent link
	'admin_bar' => true,
	'taxonomy'  => [ 'category', 'post_tag' ],
	'add_roles' => [ 'administrator' ],      // add roles for term custom field ( default : administrator )
    'del_roles' => [],                          // delete roles for term custom field
	'rest_api'  => true,
    'metabox'   => [                            // create metabox for this new post typem fill blank to create post without metbox  
        'testing_1' => [
            'id'        => 'hafidzah_meta',     // metabox id
            'title'     => 'Hafidzah',          // metabox title
            'post'      =>  [],                 // post type 
            'caps'      =>  '',                 // capabilities 
            'position'  => 'normal',            // posisition  (normal, side, advanced)
            'priority'  => 'default',           // priority  (default, low, high, core)
            'fields'    => $all_fields,
        ],
        'testing_2' => [
            'id'        => 'evi_meta',          // metabox id
            'title'     => 'Evi',               // metabox title
            'post'      =>  [],                 // post type 
            'caps'      =>  '',                 // capabilities 
            'position'  => 'normal',            // posisition  (normal, side, advanced)
            'priority'  => 'default',           // priority  (default, low, high, core)
            'fields'    => [
                'field_color' =>[
                    'type'   => 'color',
                    'keys'   => 'color_test_2',
                    'caps'   => '',
                    'label'  => 'Testing 2',
                    'value'  => '',
                    'desc'   => '',
                    'attr'   => [],
                    'error'  => '',
                    'table'  => false,          // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',             // ( high, normal, none )   
                ],
            ],
        ],
        'testing_3' => [
            'id'        => 'karim_meta',        // metabox id
            'title'     => 'Karim',             // metabox title
            'post'      =>  [],                 // post type 
            'caps'      =>  '',                 // capabilities 
            'position'  => 'normal',            // posisition  (normal, side, advanced)
            'priority'  => 'default',           // priority  (default, low, high, core)
            'fields'    => [
                'field_color' =>[
                    'type'   => 'color',
                    'keys'   => 'color_test_3',
                    'caps'   => '',
                    'label'  => 'Testing 3',
                    'value'  => '',
                    'desc'   => '',
                    'attr'   => [],
                    'error'  => '',
                    'table'  => false,           // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',              // ( high, normal, none )   
                    'screen' => '',
                ],
            ],
        ],
    ],
];
// $post = new post;
// $post->create( $post_normal );



/***  METABOX */
// create metabox only
$metabox = [ 
    'testing_5' => [
        'id'        => 'testing_5',       // metabox id
        'title'     => 'Zaza',            // metabox title
        'post'      =>  ['post'],             // post type 
        'caps'      =>  '',                   // capabilities 
        'position'  => 'normal',              // posisition  (normal, side, advanced)
        'priority'  => 'default',             // priority  (default, low, high, core)
        'fields'    => $all_fields,
    ],
    'testing_6' => [
        'id'        => 'testing_6',       // metabox id
        'title'     => 'Evi',            // metabox title
        'post'      =>  ['post'],             // post type 
        'caps'      =>  '',                   // capabilities 
        'position'  => 'normal',              // posisition  (normal, side, advanced)
        'priority'  => 'default',             // priority  (default, low, high, core)
        'fields'    => [
            'field_color' =>[
                'type'   => 'color',
                'keys'   => 'color_test_2',
                'caps'   => '',
                'label'  => 'Testing 2',
                'value'  => '',
                'desc'   => '',
                'attr'   => [],
                'error'  => '',
                'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                'crypto' => '',                // ( high, normal, none )   
                'screen' => '',
            ],
        ],
    ],
    'testing_7' => [
        'id'        => 'testing_7',       // metabox id
        'title'     => 'Karim',            // metabox title
        'post'      =>  ['post'],             // post type 
        'caps'      =>  '',                   // capabilities 
        'position'  => 'normal',              // posisition  (normal, side, advanced)
        'priority'  => 'default',             // priority  (default, low, high, core)
        'fields'    => [
            'field_color' =>[
                'type'   => 'color',
                'keys'   => 'color_test_3',
                'caps'   => '',
                'label'  => 'Testing 3',
                'value'  => '',
                'desc'   => '',
                'attr'   => [],
                'error'  => '',
                'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                'crypto' => '',                // ( high, normal, none )   
                'screen' => '',
            ],
        ],
    ],
];
// $only_box = new post;
// $only_box->metabox( $metabox );



/***  TAXONOMY */
// declare class
$taxonomy = new taxonomy;

// create new taxonomy without custom field
$taxo_normal = [                                        // create taxonomy and custom field
	'name'      => 'Test Term',
	'hierarchy' => true,
	'menu_args' => true,                                // show in menu or not
	'admin_col' => true,
	'post'      => [ 'post' ],
	'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
    'del_roles' => [''],                                // delete roles for term custom field
    'terms'     => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
	'rest_api'  => true,
    'fields'    => [],
];
//$taxonomy->create($taxo_normal);

// create new taxonomy with custom field
$taxo_field = [                                         // create taxonomy and custom field
	'name'      => 'Test Term',
	'hierarchy' => true,
	'menu_args' => true,                                // show in menu or not
	'admin_col' => true,
	'post'      => [ 'post' ],
	'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
    'del_roles' => [],                                  // delete roles for term custom field
    'terms'     => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
	'rest_api'  => true,
    'fields'    => $all_fields,
];
// $taxonomy->create($taxo_field);

// create custom field for existing taxonomy
$taxo_field_only = [ // create taxonomy and custom field
	'name'      => 'category',
    'fields'    => $all_fields,
];
//$taxonomy->field($taxo_field_only);



/***  MENU */
$test_menu = [
    'create' => [
        'create_menu_1' => [                        // add menu template
            'title'    => 'Test',
            'menu'     => 'Test Menu',
            'caps'     => [],
            'slug'     => 'test-menu',
            'callback' => 'test',
            'icon'     => '',
            'position' => 2,
        ],
        'create_menu_1' => [                        // add menu template
            'title'    => 'Test 2',
            'menu'     => 'Test Menu 2',
            'caps'     => [],
            'slug'     => 'test_menu_2',
            'callback' => '',
            'icon'     => '',
            'position' => 2,
        ],
        'create_submenu_1' => [                     // add submenu template
            'parent'   => 'test-menu',
            'title'    => 'Child Test Menu',
            'menu'     => 'Child Test Menu',
            'caps'     => [],
            'slug'     => 'child-test-menu',
            'callback' => '',
            'position' => '',
        ],
    ],
    'remove' => [
        
    ],
    'change' => [
        'modif_core_menu' => [
            'parent' => '',                        // modif existing wordpress menu
            'id'     => 'Dashboard',
            'title'  => 'Index',
            'caps'   => '',   
            'slug'   => '',   
            'icon'   => '',   
        ],
        'modif_core_submenu' => [                  // modif existing wordpress submenu
            'parent' => 'index.php',
            'id'     => 'Home',
            'title'  => 'Index',
            'caps'   => '',   
            'slug'   => '',   
            'icon'   => '',   
        ],
    ],
];
// $testing_menu = new menu();
// $testing_menu->change($test_menu);


$create_menu = [
    'create_menu_1' => [                        // add menu template
        'title'    => 'Test',
        'menu'     => 'Test Menu',
        'caps'     => '',
        'slug'     => 'test-menu',
        'callback' => 'test',
        'icon'     => '',
        'position' => 2,
    ],
    'create_menu_2' => [                        // add menu template
        'title'    => 'Test 2',
        'menu'     => 'Test Menu 2',
        'caps'     => '',
        'slug'     => 'test_menu_2',
        'callback' => '',
        'icon'     => '',
        'position' => 2,
    ],
    'create_submenu_1' => [                     // add submenu template
        'parent'   => 'test-menu',
        'title'    => 'Child Test Menu',
        'menu'     => 'Child Test Menu',
        'caps'     => '',
        'slug'     => 'child-test-menu',
        'callback' => '',
        'position' => '',
    ],
];
// $create_test = new menu;
// $create_test->create( $create_menu );


$remove_menu = [
    'main'      => ['edit.php'],               // delete menu ( fill array key and leave array value blank )
    'sub-menu'  => [
        'edit.php' => 'post-new.php',          // delete submenu ( fill array key and array value )
    ],   
];
// $remove_test = new menu;
// $remove_test->remove( $remove_menu );


$change_menu = [
    'modif_pages_menu' => [
        'parent' => '',                         // modif existing wordpress menu
        'id'     => 'Pages',                    // menu id 
        'title'  => 'Website',
        'caps'   => '',   
        'slug'   => '',   
        'icon'   => '',   
    ],
    'modif_pages_submenu' => [                  // modif existing wordpress submenu
        'parent' => 'edit.php?post_type=page',
        'id'     => 'All Pages',
        'title'  => 'Blog',
        'caps'   => '',   
        'slug'   => '',   
        'icon'   => '',   
    ],
];
 // $change_test = new menu;
 // $change_test->change( $change_menu );


/***  FORM  */
$submit_form = [ // render form using action hook
    'name'     => 'test_ting',                        // form identifier   * Required
    'caps'     => '',                                 // user capabilities * Required
    'hook'     => 'rozard_testing_data',              // action hook callback
    'page'     => 'post',                             // page slug // spesific url        
    'layout'   => 'topnav',                             // layout ( sidenav, topnav, 'normal', 'single'  ) 
    'attr'     => [
        'enctype'   => 'multipart/form-data',       
        'data-test' => 'form-display',
    ],
    'buttons'   => [ 
        [ 
            'icon'   => 'ti-layout-tab',
            'title'  => 'Button 1',
            'action' => 'action-2',
        ], 
        [ 
            'icon'   => 'ti-layout-tab',
            'title'  => 'Button 2',
            'action' => 'action-2' 
        ], 
    ],
    'sections' => [                                             // render field as section or tab mode    
        'section_1'  => [
            'title'  => 'Section 1',
            'desc'   => 'Desc Section 1',
            'caps'   => '',                                 // section capabilities ( default : manage_options )
            'icon'   => '',
            'fields' => $all_fields,                        // data rendered field     
        ],
        'section_2'  => [                                   // section capabilities ( default : manage_options )
            'title'  => 'Section 2', 
            'desc'   => 'DescSection 1',              
            'caps'   => '',
            'icon'   => '',
            'fields' => [],                                 // data rendered field 
        ],
    ],
];
//$submit = new form;
//$submit->submit( $submit_form );

$normal_form = [ // render form using action hook
    'name'     => 'test_normal',                        // form identifier   * Required
    'caps'     => '',                                 // user capabilities * Required
    'hook'     => 'rozard_testing_data',              // action hook callback
    'page'     => 'post',                             // page slug // spesific url        
    'layout'   => 'topnav',                             // layout ( sidenav, topnav, 'normal', 'single' ) 
    'attr'     => [
        'enctype'   => 'multipart/form-data',       
        'data-test' => 'form-display',
    ],
    'buttons'   => [ 
        [ 
            'icon'   => 'ti-layout-tab',
            'title'  => 'Button 1',
            'action' => 'action-2',
        ], 
        [ 
            'icon'   => 'ti-layout-tab',
            'title'  => 'Button 2',
            'action' => 'action-2' 
        ], 
    ],
    'sections' => [                                         // render field as section or tab mode    
        'section_1'  => [
            'title'  => 'Section 1',
            'desc'   => 'Section 1',
            'caps'   => '',                                 // section capabilities ( default : manage_options )
            'icon'   => '',
            'fields' => $all_fields,                        // data rendered field     
        ],
        'section_2'  => [                                   // section capabilities ( default : manage_options )
            'title'  => 'Section 2',
            'desc'   => 'Section 1',               
            'caps'   => '',
            'icon'   => '',
            'fields' => [],                                 // data rendered field 
        ],
    ],
];
// $form_normal = new form;
// $form_normal->normal( $normal_form );



/***  ADMIN PAGE */
$admin_page = [
    'caps'    => '',
    'layout'  => 'right-sidebar',   // full-width, left-sidebar, right-sidebar, two-column, three-column, four-column,  six-column  
    'page'    => [
        'title'     => 'Admin Page',
        'menu'      => 'Admin Page',
        'parent'    => '',                  // parent url, if parent null register page as primary menu
        'slug'      => 'admin-test',
        'icon'      => '',
        'position'  => 10,
        'admin_uri' => 'admin.php?page=rozard-module',
    ],
    'assets'  => [                    
        'style'     => '',                          // base url is plugin url
        'script'    => '',                          // base url is plugin url    
        'localize'  => [                            // localize javascript variable
            'admin' => 'wpadmin/ajax',              // example format
        ],
    ],                  
];
// $page_admin = new page();
// $page_admin->create($admin_page);



/***  NOTICE */
$data = [ 
    'type'    => 'error',
    'caps'    => 'manage_options',
    'kill'    =>  false, 
    'urls'    => 'manage_options',
    'title'   => 'Failed',
    'message' => 'File empty or unsupported format, operation aborted..',
];
// new notice( $data );



$submit_form = [ // render form using action hook
    'name'     => 'test_ting',                        // form identifier   * Required
    'caps'     => '',                                 // user capabilities * Required
    'hook'     => 'rozard_testing_data',              // action hook callback
    'page'     => 'post',                             // page slug // spesific url        
    'layout'   => 'topnav',                           // layout ( sidenav, topnav, 'normal', 'single', 'fields'  ) 
    'attr'     => [
        'enctype'   => 'multipart/form-data',       
        'data-test' => 'form-display',
    ],
    'buttons'   => [ 
        [ 
            'icon'   => 'ti-layout-tab',
            'title'  => 'Button 1',
            'action' => 'action-2',
            'method' => 'fetching',              // action method ( fetching, native ) 
        ], 
        [ 
            'icon'   => 'ti-layout-tab',
            'title'  => 'Button 2',
            'action' => 'action-2',
            'method' => 'native',              // action method ( fetching, native ) 
        ], 
    ],
    'sections' => [                                             // render field as section or tab mode    
        'section_1'  => [
            'title'  => 'Section 1',
            'desc'   => 'Desc Section 1',
            'caps'   => '',                                 // section capabilities ( default : manage_options )
            'icon'   => '',
            'fields' => $all_fields,                        // data rendered field     
        ],
        'section_2'  => [                                   // section capabilities ( default : manage_options )
            'title'  => 'Section 2', 
            'desc'   => 'DescSection 1',              
            'caps'   => '',
            'icon'   => '',
            'fields' => [],                                 // data rendered field 
        ],
    ],
];
//$submit = new form;
//$submit->create( $submit_form );