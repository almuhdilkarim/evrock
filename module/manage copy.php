<?php 


/*** MANAGE MODULE CONSTRUCTOR */
function evrock_manage_model() {

    global $evrock_terms;

    // MENU
    $content_create_menu = [
        'content_parent_menu' => [ 
            'title' => 'Archives', 
            'menu' => 'Archives', 
            'caps' => 'read', 
            'slug' => 'edit.php?post_type=document', 
            'callback' => '', 
            'icon' => 'dashicons-archive', 
            'position' => 2, 
        ],
    ];
    $content_menus = new menus;
    $content_menus->create( $content_create_menu );


    
    // CUSTOM POST
    $content_document = [ // create custom post only
        'name'      => 'Document',
        'icons'     => '',
        'position'  => 2,
        'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
        'hierarchy' => false,
        'menu_args' => 'edit.php?post_type=document',                        // true, false or parent link
        'admin_bar' => false,
        'taxonomy'  => $evrock_terms,
        'add_roles' => [ 'administrator' ],         // add roles for term custom field ( default : administrator )
        'del_roles' => [],                          // delete roles for term custom field
        'rest_api'  => true,
        'metabox'   => [],                          // create metabox for this new post typem fill blank to create post without metbox  
    ];
    $document_posts = new format;
    $document_posts->create( $content_document );


    $content_record = [ // create custom post only
        'name'      => 'Record',
        'icons'     => '',
        'position'  => 2,
        'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
        'hierarchy' => false,
        'menu_args' => 'edit.php?post_type=document',                        // true, false or parent link
        'admin_bar' => false,
        'taxonomy'  => $evrock_terms,
        'add_roles' => [ 'administrator' ],         // add roles for term custom field ( default : administrator )
        'del_roles' => [],                          // delete roles for term custom field
        'rest_api'  => true,
        'metabox'   => [],                          // create metabox for this new post typem fill blank to create post without metbox  
    ];
    $record_posts = new format;
    $record_posts->create( $content_record );


    $content_archive = [ // create custom post only
        'name'      => 'Archive',
        'icons'     => '',
        'position'  => 2,
        'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
        'hierarchy' => false,
        'menu_args' => 'edit.php?post_type=document',                        // true, false or parent link
        'admin_bar' => false,
        'taxonomy'  => $evrock_terms,
        'add_roles' => [ 'administrator' ],         // add roles for term custom field ( default : administrator )
        'del_roles' => [],                          // delete roles for term custom field
        'rest_api'  => true,
        'metabox'   => [],                          // create metabox for this new post typem fill blank to create post without metbox  
    ];
    $archive_posts = new format;
    $archive_posts->create( $content_archive );



    // CUSTOM PAGE
    $content_loan_page = [
        'caps'    => 'evrock_circulation',
        'layout'  => 'two-column',   // full-width, left-sidebar, right-sidebar, two-column, three-column, four-column,  six-column  
        'page'    => [
            'title'     => '',
            'menu'      => 'Circulation',
            'parent'    => 'edit.php?post_type=document',                  // parent url, if parent null register page as primary menu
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
    $loan_page = new pages();
    $loan_page->create($content_loan_page);



    // CUSTOM TAXONOMY
    $taxonomy_authenticity = [
        'name'      => 'Authenticity',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [ 'authentic' ],    // create default terms
        'rest_api'  => true,
    ];
    $authenticity_taxo = new terms;
    $authenticity_taxo->create( $taxonomy_authenticity );


    $taxonomy_classification = [
        'name'      => 'Classification',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [ 'unclassified' ],    // create default terms
        'rest_api'  => true,
        'fields'    => [
            'taxo_classification_id' =>[
                'type'   => 'text',
                'keys'   => 'class-id',
                'caps'   => '',
                'label'  => 'Class Identifier',
                'value'  => '',
                'desc'   => 'Input classification identifier',
                'attr'   => [
                    'placeholder' => '"sign-term/02"', // always use double qoutes for space support string
                ],
                'error'  => '',
                'table'  => false,                    // display field input as table or block ( use table on option page and any wordpress admin page )
                'crypto' => 'secure',                 // ( secure, normal, none )   
                'screen' => '',
            ],
            'taxo_classification_ret' =>[
                'type'   => 'number',
                'keys'   => 'rentention',
                'caps'   => '',
                'label'  => 'Retention',
                'before' => '',
                'after' => 'year',
                'value'  => '',
                'desc'   => 'Insert classification retention time range.',
                'attr'   => [
                    'placeholder' => '"1"', // always use double qoutes for space support string
                ],
                'error'  => '',
                'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                'crypto' => '',                // ( high, normal, none )   
                'screen' => '',
            ],
        ],
    ];
    $classification_taxo = new terms;
    $classification_taxo->create( $taxonomy_classification );


    $taxonomy_condition = [
        'name'      => 'Condition',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [ 'undetermined' ],    // create default terms
        'rest_api'  => true,
    ];
    $condition_taxo = new terms;
    $condition_taxo->create( $taxonomy_condition );


    $taxonomy_container = [
        'name'      => 'Container',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [ 'disc', 'paper', 'magnetics tape', 'digital' ],    // create default terms
        'rest_api'  => true,
    ];
    $container_taxo = new terms;
    $container_taxo->create( $taxonomy_container );


    $taxonomy_creator = [
        'name'      => 'Creator',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [ 'unknown' ],    // create default terms
        'rest_api'  => true,
    ];
    $creator_taxo = new terms;
    $creator_taxo->create( $taxonomy_creator );


    $taxonomy_deposit = [
        'name'      => 'Deposit',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [ 'unknown' ],    // create default terms
        'rest_api'  => true,
    ];
    $deposit_taxo = new terms;
    $deposit_taxo->create( $taxonomy_deposit );


    $taxonomy_fond = [
        'name'      => 'Fond',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [],    // create default terms
        'rest_api'  => true,
    ];
    $fond_taxo = new terms;
    $fond_taxo->create( $taxonomy_fond );


    $taxonomy_processing = [
        'name'      => 'Processing',
        'hierarchy' => true,
        'menu_args' => true,                                // show in menu or not
        'admin_col' => false,
        'post'      => [ 'document, record', 'archive' ],
        'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
        'del_roles' => [],                                  // delete roles for term custom field
        'terms'     => [],    // create default terms
        'rest_api'  => true,
    ];
    $processing_taxo = new terms;
    $processing_taxo->create( $taxonomy_processing );



    // CONTENT METABOX
    $archive_metabox = [
        'metabox_archive_retrival' => [
            'id'        => 'archive_retrival',                         // metabox id
            'title'     => 'Retrival',                              // metabox title
            'post'      =>  ['document','record','archive'],    // post type 
            'caps'      =>  '',                                 // capabilities 
            'position'  => 'normal',                            // posisition  (normal, side, advanced)
            'priority'  => 'default',                           // priority  (default, low, high, core)
            'fields'    => [
                'metabox_arcnum' =>[
                    'type'   => 'text',
                    'keys'   => 'archive-number',
                    'caps'   => '',
                    'label'  => 'Archive Identifier',
                    'value'  => '',
                    'desc'   => 'Input archive number',
                    'attr'   => [
                        'placeholder' => '"sign-term/02"', // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                    // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => 'none',                 // ( secure, normal, none )   
                    'screen' => '',
                ],
                'metabox_arcid' =>[
                    'type'   => 'text',
                    'keys'   => 'archive-box',
                    'caps'   => '',
                    'label'  => 'Box Number',
                    'value'  => '',
                    'desc'   => 'Input box number',
                    'attr'   => [
                        'placeholder' => '"sign-term/02"', // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                    // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => 'none',                 // ( secure, normal, none )   
                    'screen' => '',
                ],
                'metabox_classification' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-classification',
                    'caps'   => '',
                    'label'  => 'Classification',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'classification',
                        'hide_empty' => false,
                        'number'     => 10,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
                'metabox_deposit' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-deposit',
                    'caps'   => '',
                    'label'  => 'Deposit',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'deposit',
                        'hide_empty' => false,
                        'number'     => 10,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
                'metabox_fond' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-fond',
                    'caps'   => '',
                    'label'  => 'Fond',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'fond',
                        'hide_empty' => false,
                        'number'     => 10,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
            ],
        ],
        'metabox_archive_existence' => [
            'id'        => 'archive_existence',                     // metabox id
            'title'     => 'Existence',                        // metabox title
            'post'      =>  ['document','record','archive'],    // post type 
            'caps'      =>  '',                                 // capabilities 
            'position'  => 'normal',                            // posisition  (normal, side, advanced)
            'priority'  => 'default',                           // priority  (default, low, high, core)
            'fields'    => [
                'metabox_create' =>[
                    'type'   => 'date',
                    'keys'   => 'archive-creation',
                    'caps'   => '',
                    'label'  => 'Creation Date',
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
                'metabox_retention' =>[
                    'type'   => 'date',
                    'keys'   => 'archive-retention',
                    'caps'   => '',
                    'label'  => 'Retention Date',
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
                'metabox_creator' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-creator',
                    'caps'   => '',
                    'label'  => 'Creator',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'creator',
                        'hide_empty' => false,
                        'number'     => -1,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
                'metabox_processing' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-processing',
                    'caps'   => '',
                    'label'  => 'Processing',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'processing',
                        'hide_empty' => false,
                        'number'     => -1,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
            ],
        ],
        'metabox_archive_object' => [
            'id'        => 'archive_object',                    // metabox id
            'title'     => 'Object',                            // metabox title
            'post'      =>  ['document','record','archive'],    // post type 
            'caps'      =>  '',                                 // capabilities 
            'position'  => 'normal',                            // posisition  (normal, side, advanced)
            'priority'  => 'default',                           // priority  (default, low, high, core)
            'fields'    => [
                'metabox_container' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-container',
                    'caps'   => '',
                    'label'  => 'Container',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'container',
                        'hide_empty' => false,
                        'number'     => -1,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
                'metabox_authenticity' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-authenticity',
                    'caps'   => '',
                    'label'  => 'Authenticity',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'authenticity',
                        'hide_empty' => false,
                        'number'     => -1,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
                'metabox_copied' =>[
                    'type'   => 'number',
                    'keys'   => 'archive-copied',
                    'caps'   => '',
                    'label'  => 'Total',
                    'before' => '',
                    'after'  => 'Copied',
                    'value'  => '',
                    'desc'   => 'Input archive copied number',
                    'attr'   => [
                        'placeholder' => '"1"', // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                    // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => 'none',                 // ( secure, normal, none )   
                    'screen' => '',
                ],
                'metabox_condition' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-condition',
                    'caps'   => '',
                    'label'  => 'Condition',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'condition',
                        'hide_empty' => false,
                        'number'     => 10,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
                'metabox_fond' =>[
                    'type'   => 'taxo',
                    'keys'   => 'archive-fond',
                    'caps'   => '',
                    'label'  => 'Fond',
                    'value'  => '',
                    'option' => [                                   // query argument
                        'taxonomy'   => 'fond',
                        'hide_empty' => false,
                        'number'     => 10,
                    ],                                              
                    'desc'   => '',
                    'attr'   => [
                        'data-model'  => 'single',                  // type of input data ( single of multiple)
                        'placeholder' => 'Input search keyword',    // always use double qoutes for space support string
                    ],
                    'error'  => '',
                    'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => '',
                ],
                'metabox_upload' =>[
                    'type'   => 'upload',
                    'keys'   => 'archive-file',
                    'caps'   => '',
                    'label'  => 'Upload Pdf',
                    'value'  => '',
                    'option' => [],
                    'desc'   => '',
                    'attr'   => [
                        'data-type' => 'pdf',
                    ],
                    'error'  => '',
                    'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                    'crypto' => '',                // ( high, normal, none )   
                    'screen' => 'admin.php?page=rozard-testing',
                ],
            ],
        ],
    ];
    $metabox_archive = new metabox;
    $metabox_archive->metabox($archive_metabox);


}
add_action('init', 'evrock_manage_model');



/*** LIST POST MODULE */
function evrock_content_filter( $post_type, $which ) {

    if ( 'archive' === $post_type || 'document' === $post_type || 'record' === $post_type  ) {

        $classifications = get_terms( array(
            'taxonomy' => 'classification',
            'hide_empty' => false,
        ) );
    
        $containers = get_terms( array(
            'taxonomy' => 'container',
            'hide_empty' => false,
        ) );
    
    
        $creators = get_terms( array(
            'taxonomy' => 'creator',
            'hide_empty' => false,
        ) );
    
        // Field classification
        echo "<select name='classification' id='classification' class='postform'>";
        echo '<option value="">Classification</option>';
        foreach ( $classifications as $classification )  {
            echo '<option value="'. $classification->slug .'">'. $classification->name .'</option>';
        }
        echo '</select>';
    
    
        // Field container
        echo "<select name='container' id='container' class='postform'>";
        echo '<option value="">Container</option>';
        foreach ( $containers as $container )  {
            echo '<option value="'. $container->slug .'">'. $container->name .'</option>';
        }
        echo '</select>';
    
    
        // Field Creator
        echo "<select name='creator' id='creator' class='postform'>";
        echo '<option value="">Creator</option>';
        foreach ( $creators as $creator )  {
            echo '<option value="'. $creator->slug .'">'. $creator->name .'</option>';
        }
        echo '</select>';
    }
}
add_action( 'restrict_manage_posts', 'evrock_content_filter' , 10, 2);


function evrock_content_title () {

    $screen = get_current_screen();

    if ( 'document' === $screen->id ) 
    {
        return 'Untitle Document';
    }  
    else if ('record' === $screen->id  ) 
    {
        return 'Untitle Record';
    }
    else if ( 'archive' === $screen->id ){
        return 'Untitle Archive';
    }
   
}
add_filter( 'default_title', 'evrock_content_title' );


function evrock_content_category_filter( $post_type ) {
            
    if ( 'document' === $post_type && 'record' === $post_type && 'archive' === $post_type ) 
    {
        add_filter( 'wp_dropdown_cats', '__return_false' );
    }  
  
}
add_action( 'admin_init',  'evrock_content_category_filter'  );

       
function evrock_content_date_filter( $months ) {

    global $typenow; // use this to restrict it to a particular post type

    if ( $typenow == 'document' || $typenow == 'record' || $typenow == 'archive' ) 
    {
        return array(); // return an empty array
    }

    return $months; // otherwise return the original for other post types
}
add_filter( 'months_dropdown_results',  'evrock_content_date_filter' );


function evrock_content_column_item( $columns ) {
    // remove columns
    unset($columns['tags'], $columns['author'], $columns['categories'], $columns['comments'] , $columns['date']);
    return $columns;
}
add_filter( 'manage_document_posts_columns',  'evrock_content_column_item'  );
add_filter( 'manage_record_posts_columns',  'evrock_content_column_item'  );
add_filter( 'manage_archive_posts_columns',  'evrock_content_column_item'  );


function evrock_content_publishing_status_panel ( $bulk_messages ) {
    
    // https://www.revivemyvote.com/preguntas-wordpress/wordpress-eliminar-el-recuento-de-estado-de-publicacion-de-cms/

    global $locked_post_status;
    $post_type = (isset($_GET['post_type'])) ? $_GET['post_type'] : 'post';
    $excluding = array('');

    if ( ! in_array($post_type, $excluding)) 
    {
        $locked_post_status = TRUE;
    }

    return $bulk_messages;
}
add_filter( 'bulk_post_updated_messages',  'evrock_content_publishing_status_panel' , 10, 2);



/*** CIRCULATION MODULE */
function evrock_loans_header(){

    return false;
}
add_action('manage_circulation_topnavs','evrock_loans_header');


function evrock_loans_report() {

    echo '<div class="loans-report card">';
        echo '<div class="card-image">';
            echo '<img src="https://picturepan2.github.io/spectre/img/macos-sierra.jpg" class="img-responsive">';
        echo '</div>';
        echo '<div class="card-header">';
            echo '<div class="card-title h5">Circulation</div>';
            echo '<div class="card-subtitle text-gray">Loans archive to user</div>';
        echo '</div>';
        echo '<div class="card-body">';
            
        echo '</div>';
        echo '<div class="card-footer">';
            echo '<div class="on-process"></div>';
        echo '</div>';
    echo '</div>';
}
add_action('manage_circulation_col_1','evrock_loans_report');


function evrock_loans_action() {

    global $wpdb;
    $tables = $wpdb->prefix .'circulation';
    $manage = $wpdb->get_results( "SELECT * FROM  $tables WHERE complete='0'" );
    $tracks = $wpdb->get_results( "SELECT * FROM  $tables WHERE complete='1'" );
    
    echo '<section class="rozard-form">';
        echo '
        <ul class="tab tab-block">
            <li class="tab-item active" data-target="process-loans">
                <a href="#"  >Loans</a>
            </li>
            <li class="tab-item" data-target="manage-loans">
                <a href="#" class="badge" data-badge="'. count($manage) .'">Ongoing</a>
            </li>
            <li class="tab-item" data-target="tracks-loans">
                <a href="#" class="badge" data-badge="'. count($tracks) .'">Complete</a>
            </li>
        </ul>';

        echo '<div id="process-loans" class="tab-content">';
            evrock_loans_forms( $wpdb, $tables);
        echo '</div>';
        echo '<div id="manage-loans" class="tab-content">';
            evrock_loans_index( $manage, 'manage' );
        echo '</div>';
        echo '<div id="tracks-loans" class="tab-content">';
            evrock_loans_index( $tracks, 'tracks' );
        echo '</div>';
    echo '<section>';
}
add_action('manage_circulation_col_2','evrock_loans_action');


function evrock_loans_forms( $wpdb, $tables ) {

    global $current_user;
    $field = new field;
    $forms = [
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
        ],
    ];

    echo '<form method="post" class="loaning">';
        $field->create( $forms );
        echo '<input type="submit" id="process-loan" name="process-loan" class="button button-primary" value="Approve">';
    echo '</form>';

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

        // check status
        $lastid = $wpdb->insert_id;

        if($lastid > 0) 
        { 
            echo'success'; 
        } 
        else 
        { 
            echo "error"; 
        }

    }
}


function evrock_loans_index( $datas, $mode ){

    global $wpdb;
    $table = $wpdb->prefix.'circulation';
    $dates = current_time('Y-m-d');


    foreach ( $datas as $data )   
    { 
        // database data
        $loans_id = $data->loan_ids ;
        $datas_id = json_decode( $data->post_ids );
        $users_id = get_userdata( $data->user_ids )->user_login;
        $purposes = $data->purposes;
        $borrowed = date('Y-m-d', strtotime($data->borrowed));
        $schedule = date('Y-m-d', strtotime($data->schedule));
        $returned = $data->complete;

        // date borrowed
        $borrowed_month = date('M', strtotime($data->borrowed));
        $borrowed_dates = date('d', strtotime($data->borrowed));

        echo '<div class="accordion loan-item my-2">';
            echo '<input type="checkbox" id="accordion-'. $loans_id .'" name="accordion-checkbox" hidden>';
            echo '<label class="accordion-header d-flex" for="accordion-'. $loans_id .'">';
                echo '<div class="date">';
                    echo '<div class="dates">'. $borrowed_dates.'</div>';
                    echo '<div class="month">'. $borrowed_month.'</div>';
                echo '</div>';
                echo '<div class="meta">';
                    echo '<h2 class="user">'. esc_html( $users_id ) .'</h2>';
                    echo '<div class="d-flex">';
                        echo '<div class="schedule"> borrow :'. esc_html( $borrowed ) .'</div>';
                        echo '<div class="schedule"> schedule :'. esc_html( $schedule ) .'</div>';
                    echo '</div>';
                echo '</div>';
                echo '<span class="drop-icon ti-angle-down"></span>';
            echo '</label>';
            echo '<div class="accordion-body">';
                echo '<div class="archive">';
                    echo '<ul class="list">';
                        foreach( $datas_id as $id ) 
                        {
                            $title = get_the_title( $id );
                            echo '<li class="post">';
                                echo '<cite class="title">'. esc_html( $title ) .'</cite>';
                            echo '</li">';
                        }
                    echo '</ul>';
                    echo '<p>Purposes</p>';
                    echo '<p class="purpose">'. esc_html( $purposes ) .'</p>';
                echo '</div>';

                if ( $mode === 'manage' ) 
                {   
                echo '<form method="post" class="action">';
                    echo '<input type="hidden" id="post-return" name="post-return" value="'. esc_attr( $loans_id ) .'">';
                    echo '<input type="submit" id="return-loan" name="return-loan" class="button button-primary" value="Return">';
                echo '</form>';
                }
               
            echo '</div>';
        echo '</div>';

        if( isset( $_POST['return-loan'] ) ) 
        {
            $wpdb->update( 
                $table, 
                array( 
                    'loan_ids' => $_POST['post-return'], 
                    'returned' => $dates ,
                    'complete' => 1 
                ),
                array( 
                    'loan_ids' => $_POST['post-return'], 
                ) 
            );
        }
    }
}


class test_aja{
    
    function init() {
        
    }
}