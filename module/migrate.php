<?php



function evrock_migrate_module() {

   /** TOOLKIT PAGES */
    $toolkit_menu = [
        'test' => [
            'title'     => 'Arteri Migration',
            'slugs'     => 'arteri-migrate',
            'icon'      => '',
            'caps'      => '',
            'module'    => true,
            'desc'      => 'If you want to convert your archive database from Arteri, please export your database and convert xls format to csv format.',
            'action'    => [
                'action_2' => '',
            ],
        ],
    ];

    $test_toolkit = new build_toolkit;
    $test_toolkit->add_toolkit($toolkit_menu );
}
add_action('init', 'evrock_migrate_module');



function evrock_arteri_module() 
{

    $help = new assist;

    $submit_form = [ // render form using action hook
        'name'     => 'arteri_migrate_form',                        // form identifier   * Required
        'caps'     => '',                                 // user capabilities * Required
        'hook'     => '',              // action hook callback
        'page'     => 'post',                             // page slug // spesific url        
        'layout'   => 'single',                             // layout ( sidenav, topnav, 'normal', 'single'  ) 
        'attr'     => [
            'enctype'   => 'multipart/form-data',       
            'data-test' => 'form-display',
        ],
        'buttons'   => [ 
            [ 
                'icon'   => 'ti-layout-tab',
                'title'  => 'Start',
                'action' => 'submit-import',
            ], 
        ],
        'sections' => [                                             // render field as section or tab mode    
            'section_1'  => [
                'title'  => 'Section 1',
                'desc'   => 'Desc Section 1',
                'caps'   => '',                                 // section capabilities ( default : manage_options )
                'icon'   => '',
                'fields' => [
                    'field_user' =>[
                        'type'   => 'user',
                        'keys'   => 'archivist-id',
                        'caps'   => '',
                        'label'  => 'Archivist',
                        'value'  => '',
                        'option' => [],                                 // roles name
                        'desc'   => 'Choose default archivist authorities',
                        'attr'   => [
                            'data-model'  => 'single',                  // type of input data ( single of multiple)
                            'placeholder' => 'Search archivist',    // always use double qoutes for space support string
                        ],
                        'error'  => '',
                        'table'  => false,                              // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => '',                // ( high, normal, none )   
                        'screen' => 'admin.php?page=rozard-testing',
                    ],
                    'field_select' =>[
                        'type'   => 'select',
                        'keys'   => 'format-id',
                        'caps'   => '',
                        'label'  => 'Import As',
                        'value'  => '',
                        'option' => [
                            'document' => "Document",
                            'record'   => "Record",
                            'archive'  => "Archive",
                        ],
                        'desc'   => 'Select imported format.',
                        'attr'   => [],
                        'error'  => '',
                        'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => '',                // ( high, normal, none )   
                        'screen' => 'admin.php?page=rozard-testing',
                    ],
                    'field_file' =>[
                        'type'   => 'file',
                        'keys'   => 'upload-arteri-csv',
                        'caps'   => '',
                        'label'  => 'Select File',
                        'value'  => '',
                        'desc'   => 'Select Arteri exported file data. Make sure convert arteri data to csv before upload.',
                        'attr'   => [],
                        'error'  => '',
                        'table'  => false,              // display field input as table or block ( use table on option page and any wordpress admin page )
                        'crypto' => '',                // ( high, normal, none )   
                        'screen' => 'admin.php?page=rozard-testing',
                    ],
                ],                        // data rendered field     
            ],
        ],
    ];
    // $submit = new forms;


    echo '<div class="column form">';
        // $submit->submit( $submit_form );
    echo '</div>';
    echo '<div class="column proggress">';
        echo '<div class="card result hide">';
            echo '<div class="header">';
                echo '<span class="dashicons dashicons-database-import"></span>';
                echo '<h3 class="title">Progress Status</h3>';
                echo '<div class="button exit-report">Close</div>';
            echo '</div>';
            echo '<div class="reporting-form hide">';
            if( isset( $_POST['submit-import'] ) ) {

                // upload file
                require_once( ABSPATH . 'wp-admin/includes/file.php' );
                require_once( ABSPATH . 'wp-admin/includes/media.php' );
        
        
                // prepare files data
                $attachment_id = media_handle_upload ( 'upload-arteri-csv', 0, array(), array(
                    'test_form' => false,
                    'mimes'     => array(
                        'csv'   => 'text/csv',
                    ),
                ) );
        
                
                // prepare user data
                $archivist_id = sanitize_key( $_POST[ 'archivist-id' ] );
        
        
                // destination data
                $destination = sanitize_key( $_POST[ 'format-id' ] );
        
        
                // check user exist
                if ( $archivist_id == null || empty( $archivist_id ) ) 
                {
                    $data = [ 
                        'type'    => 'error',
                        'caps'    => 'manage_options',
                        'kill'    =>  false, 
                        'urls'    => 'manage_options',
                        'title'   => 'Archivist Unknown',
                        'message' => 'Please make sure your archivist user is existed.',
                    ];
                    new notice($data);
                }
                else if ( $destination == null || empty( $destination ) ) 
                {
                    $data = [ 
                        'type'    => 'error',
                        'caps'    => 'manage_options',
                        'kill'    =>  false, 
                        'urls'    => 'manage_options',
                        'title'   => 'Empty Destination',
                        'message' => 'Please select destination target before start importing.',
                    ];
                    new notice($data);
                }  
                else if  ( is_wp_error( $attachment_id ) ) // check attachtment file
                {  
                    $data = [ 
                        'type'    => 'error',
                        'caps'    => 'manage_options',
                        'kill'    =>  false, 
                        'urls'    => 'manage_options',
                        'title'   => 'Failed',
                        'message' => 'File empty or unsupported format, operation aborted..',
                    ];
                    new notice( $data );
                }
                else 
                {
                    $file = wp_get_attachment_url( $attachment_id );
                } 
        
                // begin data extracted
                if (  ! empty( $archivist_id ) && ! empty( $file)  && ! empty( $destination ) )  {
        
        
                    if ( ( $handle = fopen($file, 'r')) !== FALSE   )  // Check the resource is valid
                    { 
                            
                        while (( $data = fgetcsv( $handle, 1000, "," )) !== FALSE ) // Check opening the file is OK!
                        { 
            
                            // prepare csv data map
                            $number       = sanitize_text_field( $data[0] );        // number
                            $creation     = sanitize_text_field( $data[1] );        // creation date
                            $class        = sanitize_text_field( $data[2] );        // classification
                            $desciption   = sanitize_text_field( $data[3] );        // content
                            $creator      = sanitize_text_field( $data[4] );        // creator
                            $processing   = sanitize_text_field( $data[5] );        // processing
                            $container    = sanitize_text_field( $data[6] );        // container
                            $deposit      = sanitize_text_field( $data[7] );        // deposit
                            $authenticity = sanitize_text_field( $data[8] );        // authenticity
                            $total        = sanitize_key( $data[9] );               // total
                            $box          = sanitize_key( $data[10] );              // box
                            $archivist    = sanitize_key( $data[11] );              // author
                            $slug         = $help->str_slug( $number );             // slug
                            $archivist    = $help->sanitize_int( $_POST[ 'user-id' ] );    // archivist
                            $post_type    = $destination ;                          // post type
                            $title        = 'Imported - '. $number ;                // post title
                           
        
                            // prepare post metadata
                            $post_meta = [
                                'number'         => $number, 
                                'box'            => $box,
                                'creation'       => date('Y-m-d', strtotime( $creation )),
                                'total'          => $total,
                                'authenticity'   => $authenticity,
                                'classification' => $class,
                                'creator'        => $creator,
                                'container'      => $container,
                                'deposit'        => $deposit,
                                'processing'     => $processing,
                            ];
                            $post_term = [
                                'authenticity'   => $authenticity,
                                'classification' => $class,
                                'creator'        => $creator,
                                'container'      => $container,
                                'deposit'        => $deposit,
                                'processing'     => $processing,
                            ];
                            $post_args = array(
                                'post_type'     => $post_type, 		// post type slug eg: 'page', 'post'
                                'post_title'    => $title,          // title of the content
                                'post_content'  => $desciption ,	// content
                                'post_status'   => 'draft',		    // post Status
                                'post_author'   => $archivist,		// post author id
                                'post_name'     => $slug ,		    // slug of the post
                                'meta_input'    => $post_meta,      // array of post meta
                                'tax_input'     => $post_term       // array of taxonomy
                            );
        
                            // prepare post importing procedure
                            if ( get_page_by_path( $slug, OBJECT,  $post_type ) )  // check is files exist on document
                            { 
                                echo '<b>Error - </b> Importing data number <b> '. esc_attr( $number ) . '</b><br>';
            
                            } 
                            else // start importing procedur
                            {
                                wp_insert_post( $post_args );
                                echo '<b>Success -</b> Importing '. esc_html( $help->str_text( $post_type ) )  .' with number <b>'. esc_attr( $number ) . ' </b>.<br>';
                            }
                        }
                        fclose($handle);
                    }
        
                    // delete csv files
                    wp_delete_attachment( $attachment_id, true );
        
                     // create notice
                    $migration_success = [ 
                        'type'    => 'success',
                        'caps'    => 'manage_options',
                        'kill'    =>  false, 
                        'urls'    => 'manage_options',
                        'title'   => 'Migration Complete',
                        'message' => 'Please check progress status for verifying purpose.',
                    ];
                    new notice( $migration_success );
                }
            }
            echo '</div>';
        echo '</div>';
        echo ' <div class="card animate">';   
            echo '<lottie-player id="return-success-animate" src="https://assets8.lottiefiles.com/packages/lf20_zmyse9dl.json"  background="transparent"  speed=".75"  style="width: 400px; height: 400px;"  loop  autoplay></lottie-player>';    
        echo '</div>';   
    echo '</div>';

}
add_action('arteri_migrate_hook', 'evrock_arteri_module');