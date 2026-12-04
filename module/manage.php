<?php 


/*** MANAGE MODULE CONSTRUCTOR */
function evrock_manage_model() {


 // create new post and metabox
 $archive = [ // create custom post only

    'cores' => [
        'name'      => 'Archive',
        'icons'     => '',
        'position'  => 20,
        'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
        'hierarchy' => true,
        'model'     => true,                        // 'true', 'submenu' | for submenu fill with parent url
        'admin_bar' => true,
        'taxonomy'  => [],
        'rest_api'  => true,
    ],
    'access' => [
        'add_roles' => [ 'administrator' ],      // add roles for term custom field ( default : administrator )
        'del_roles' => [],                       // delete roles for term custom field
    ],

];
$new = new format ();
$new->create( $archive );

    // CUSTOM TAXONOMY
    $evrock_metadata = [                                               // create taxonomy and custom field
        'terms_1' => [
            'cores' => [
                'name'      => 'Authenticity',
                'hierarchy' => true,
                'menu'      => true,                                // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ],
        'terms_2' => [
            'cores' => [
                'name'      => 'Classification',
                'hierarchy' => true,
                'menu'      => true,                                // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ],
        'terms_3' => [
            'cores' => [
                'name'      => 'Condition',
                'hierarchy' => true,
                'menu'      => true,                                // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ], 
        'terms_4' => [
            'cores' => [
                'name'      => 'Container',
                'hierarchy' => true,
                'menu'      => true,                                // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ],
        'terms_5' => [
            'cores' => [
                'name'      => 'Creator',
                'hierarchy' => true,
                'menu'      => true,                                // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ],
        'terms_6' => [
            'cores' => [
                'name'      => 'Deposit',
                'hierarchy' => true,
                'menu'      => true,                                // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ],
        'terms_7' => [
            'cores' => [
                'name'      => 'Fond',
                'hierarchy' => true,
                'menu'      => true,                                // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ],
        'terms_8' => [
            'cores' => [
                'name'      => 'processing',
                'hierarchy' => true,
                'menu'      => true,                                 // show_in_menu
                'column'    => false,                                // show_admin_column
                'post'      =>[ 'document, record', 'archive' ],
                'rest'      => true,                                // show_in_rest
            ],
            'access' => [
                'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                'del_roles' => [''],                                // delete roles for term custom field
            ],
            'extras' => [
                'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                'fields'    => [],                        // builtin terms field
            ],
        ],
    ];
    new_term( $evrock_metadata );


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
// add_action( 'restrict_manage_posts', 'evrock_content_filter' , 10, 2);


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
// add_filter( 'default_title', 'evrock_content_title' );


function evrock_content_category_filter( $post_type ) {
            
    if ( 'document' === $post_type && 'record' === $post_type && 'archive' === $post_type ) 
    {
        add_filter( 'wp_dropdown_cats', '__return_false' );
    }  
  
}
// add_action( 'admin_init',  'evrock_content_category_filter'  );

       
function evrock_content_date_filter( $months ) {

    global $typenow; // use this to restrict it to a particular post type

    if ( $typenow == 'document' || $typenow == 'record' || $typenow == 'archive' ) 
    {
        return array(); // return an empty array
    }

    return $months; // otherwise return the original for other post types
}
// add_filter( 'months_dropdown_results',  'evrock_content_date_filter' );


function evrock_content_column_item( $columns ) {
    // remove columns
    unset($columns['tags'], $columns['author'], $columns['categories'], $columns['comments'] , $columns['date']);
    return $columns;
}
// add_filter( 'manage_document_posts_columns',  'evrock_content_column_item'  );
// add_filter( 'manage_record_posts_columns',  'evrock_content_column_item'  );
// add_filter( 'manage_archive_posts_columns',  'evrock_content_column_item'  );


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
// add_filter( 'bulk_post_updated_messages',  'evrock_content_publishing_status_panel' , 10, 2);



/*** CIRCULATION MODULE */
function evrock_loans_header(){

    return false;
}
// add_action('manage_circulation_topnavs','evrock_loans_header');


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
// add_action('manage_circulation_col_1','evrock_loans_report');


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
// add_action('manage_circulation_col_2','evrock_loans_action');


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


class evrock_model {
 
    public function __construct() {
        
        global $evrock_terms;

        $this->archive();
        $this->record();
        $this->document();
        $this->metadata();
    }

    private function archive() {
        // create new post and metabox
        $archive = [ // create custom post only

            'cores' => [
                'name'      => 'Archive',
                'icons'     => '',
                'position'  => 20,
                'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
                'hierarchy' => true,
                'model'     => true,                        // 'true', 'submenu' | for submenu fill with parent url
                'admin_bar' => true,
                'taxonomy'  => [],
                'rest_api'  => true,
            ],
            'access' => [
                'add_roles' => [ 'administrator' ],      // add roles for term custom field ( default : administrator )
                'del_roles' => [],                       // delete roles for term custom field
            ],
        
        ];
        $new = new format ();
        $new->create( $archive );
    }

    private function record() {
        // create new post and metabox
        $record = [ // create custom post only

            'cores' => [
                'name'      => 'Record',
                'icons'     => '',
                'position'  => 20,
                'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
                'hierarchy' => true,
                'model'     => true,                        // 'true', 'submenu' | for submenu fill with parent url
                'admin_bar' => true,
                'taxonomy'  => [],
                'rest_api'  => true,
            ],
            'access' => [
                'add_roles' => [ 'administrator' ],      // add roles for term custom field ( default : administrator )
                'del_roles' => [],                       // delete roles for term custom field
            ],
        
        ];
        $new = new format;
        $new->create( $record );
    }

    private function document() {
        // create new post and metabox
        $document = [ // create custom post only

            'cores' => [
                'name'      => 'Document',
                'icons'     => '',
                'position'  => 20,
                'supports'  => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'page-attributes' ], 
                'hierarchy' => true,
                'model'     => true,                        // 'true', 'submenu' | for submenu fill with parent url
                'admin_bar' => true,
                'taxonomy'  => [],
                'rest_api'  => true,
            ],
            'access' => [
                'add_roles' => [ 'administrator' ],      // add roles for term custom field ( default : administrator )
                'del_roles' => [],                       // delete roles for term custom field
            ],
        
        ];
        $new = new format;
        $new->create( $document );
    }


    private function metadata() {
        // CUSTOM TAXONOMY
        $authenticity = [                                               // create taxonomy and custom field
            'terms_1' => [
                'cores' => [
                    'name'      => 'Authenticity',
                    'hierarchy' => true,
                    'menu'      => true,                                // show_in_menu
                    'column'    => false,                                // show_admin_column
                    'post'      =>[ 'document, record', 'archive' ],
                    'rest'      => true,                                // show_in_rest
                ],
                'access' => [
                    'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                    'del_roles' => [''],                                // delete roles for term custom field
                ],
                'extras' => [
                    'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                    'fields'    => [],                        // builtin terms field
                ],
            ],
            'terms_2' => [
                'cores' => [
                    'name'      => 'Classification',
                    'hierarchy' => true,
                    'menu'      => true,                                // show_in_menu
                    'column'    => false,                                // show_admin_column
                    'post'      =>[ 'document, record', 'archive' ],
                    'rest'      => true,                                // show_in_rest
                ],
                'access' => [
                    'add_roles' => ['administrator'],                   // add roles for term custom field ( default : administrator )
                    'del_roles' => [''],                                // delete roles for term custom field
                ],
                'extras' => [
                    'builtin'   => [ 'test 1', 'test 2', 'test 3' ],    // create default terms
                    'fields'    => [],                        // builtin terms field
                ],
            ],
           
        ];
        $new = new terms;
        $new->create( $authenticity );
    }

}
// new evrock_model;



