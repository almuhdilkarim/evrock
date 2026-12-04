<?php

/**
 *  MANAGE CIRCULATION
 */

function manage_circulation_topnavs_render() {

    echo '<nav>';
        echo '<button class="button"> Borrow </button>';
        echo '<button class="button"> Return </button>';
    echo '</nav>';
}
add_action('manage_circulation_topnavs','manage_circulation_topnavs_render');



function manage_circulation_content_borrow() {

    // user staff data
    $user = wp_get_current_user();
    $user_id  = $user->ID;
    $username = $user->display_name;

    echo '<section id="loaning">';
        echo '<form method="post" class="card loans">';
            echo '<table class="form-table" role="presentation">';
                echo '<tbody>';
                echo '<div class="title"><h2>Document : <span id="insert-title"></span></h2></div>';
                $circulation_loans_fields = [
                    'post' => [
                        'type'  => 'field-hidden',
                        'mode'  => 'block',
                        'caps'  => '',
                        'keys'  => 'post-id',
                        'label' => '',
                        'value' =>  '',
                        'placeholder' => 'Search document first',
                        'attribute'   => [ '' => 'readonly' ],
                        'description' => '',
                    ],
                    'staf' => [
                        'type'  => 'field-text',
                        'mode'  => 'block',
                        'caps'  => '',
                        'keys'  => 'staff-id',
                        'label' => 'Staff',
                        'value' =>  $username,
                        'placeholder' => 'Choose Archivist',
                        'attribute'   => [ 'data-user' =>  $user_id, '' => 'readonly' ],
                        'description' => 'Choose default archivist authorities',
                    ],
                    'user' => [
                        'type'  => 'field-user',
                        'mode'  => 'block',
                        'caps'  => '',
                        'keys'  => 'user-id',
                        'label' => 'User',
                        'value' => 'null',
                        'placeholder' => 'Choose Archivist',
                        'attribute'   => [],
                        'description' => 'Choose default archivist authorities',
                    ],
                    'purpose' => [
                        'type'   => 'field-select',
                        'mode'   => 'block',
                        'caps'   => '',
                        'keys'   => 'purpose-id',
                        'label'  => 'Purpose',
                        'value'  => 'null',
                        'option' => [
                            '0'  => "Research",
                            '1'  => "Assesment",
                            '2'  => "Law Evidence",
                        ],
                        'placeholder' => 'Choose',
                        'attribute'   => [],
                        'description' => 'Select target importing destination.',
                    ],
                    'loan_date' => [
                        'type'   => 'field-date',
                        'mode'   => 'block',
                        'caps'   => '',
                        'keys'   => 'loan-id',
                        'label'  => 'Loan',
                        'value'  => 'null',
                        'placeholder' => 'Choose',
                        'attribute'   => [],
                        'description' => 'Select target importing destination.',
                    ],
                    'schedule_date' => [
                        'type'   => 'field-date',
                        'mode'   => 'block',
                        'caps'   => '',
                        'keys'   => 'schedule-id',
                        'label'  => 'Return',
                        'value'  => 'null',
                        'placeholder' => 'Choose',
                        'attribute'   => [],
                        'description' => 'Select target importing destination.',
                    ],
                ];
                new field( $circulation_loans_fields );
                echo '</tbody>';
            echo '</table>';
            echo '<input type="submit" id="submit-loan" name="submit-loan" class="button button-primary" value="Process">';
        echo '</form>';
        echo '<div id="search-post">';
            $circulation_search_fields = [
                'search_post' => [
                    'type'  => 'fieldset-search',
                    'mode'  => 'block', // block or table
                    'caps'  => '',
                    'keys'  => 'post-search',
                    'label' => 'Search Document',
                    'placeholder' => 'Input document title',
                    'attribute'   => [
                        'data-term'  => 'test',
                    ],
                    'description' => '',
                ],
            ];
            new field( $circulation_search_fields );
            echo '<div id="list-post">';
            echo '</div>';
        echo '</div>';
    echo '</section>';
}
add_action('manage_circulation_content','manage_circulation_content_borrow');



function manage_circulation_borrow_method() {

    global $wpdb;
    $get_usr = wp_get_current_user();
    $staf_id = $get_usr->ID;


    if( isset( $_POST['submit-loan'] ) ) {

        $tablename = $wpdb->prefix.'circulation';

        $wpdb->insert( $tablename, array(
            'post_ids' => $_POST['post-id'], 
            'staf_ids' => $staf_id,
            'user_ids' => $_POST['user-id'],
            'purposes' => $_POST['purpose-id'], 
            'borrowed' => $_POST['loan-id'],
            'schedule' => $_POST['schedule-id']
            )
        );
    }
}
add_action('manage_circulation_content','manage_circulation_borrow_method');



function manage_circulation_search_method() {

    // https://code.mukto.info/wordpress-ajax-search-without-plugin/

    //validate nonce
    check_ajax_referer( 'loan_search', 'nonce_loan_search' );


    // validate user
    if ( ! is_user_logged_in() || ! current_user_can( 'evrock_circulation' ) ) {
        echo 'Error : Due access level violation .';
        die; 
    }

    // declare variable
    $paged = intval( sanitize_int( $_POST['page_now']) ) + 1;
    $query = array(
        's'              => esc_attr( $_POST['keyword'] ),
        'post_type'      => ['archive', 'record'],
        'posts_per_page' => 1,
        'paged'          => $paged ,
    );

    $chekcs = new WP_Query( $query );
    $button = $chekcs->max_num_pages;


    // start query post
    query_posts( $query );
    if( have_posts() ) : while( have_posts() ): the_post();

        $id = get_the_ID();
        $title = get_the_title( $id );
        $metas = get_post_meta( $id );
        $locks = ['_edit_lock', '_edit_last', '_pingme', '_encloseme' ];


        echo '<div class="select-post" data-id="'. esc_attr($id) .'" >';
            echo '<h2 class="title">'. get_the_title() .'</h2>';
            foreach( $metas as $key => $val )
            {
                if ( ! in_array( $key, $locks ) && $val[0] != null ) 
                {
                    echo '<b>'. $key . '</b> : ' . $val[0] . '<br/>';
                }
            }
        echo '</div>';
    endwhile; endif;


    // create load more button
    if ( $button != $paged && $button > 1  ) {
        echo '<button class="button search-loader">Load More</button>'; 
    }

    die; 

}
add_action('wp_ajax_manage_circulation_search_method', 'manage_circulation_search_method' );



function manage_circulation_content_return() {

    global $wpdb;
    $table = $wpdb->prefix .'circulation';
    $loans = $wpdb->get_results( "SELECT * FROM $table WHERE complete='0'" );

    echo '<section id="returning">';
    
    foreach ( $loans as $data )   { 

        $loans_id = $data->loan_ids ;
        $title_id = get_the_title( $data->post_ids );
        $users_id = get_userdata( $data->user_ids )->user_login;
        $purposes = $data->purposes;
        $borrowed = date('Y-m-d', strtotime($data->borrowed));
        $schedule = date('Y-m-d', strtotime($data->schedule));

        echo '<div class="return-item">
            <div class="post">
                <h2 class="title">'. esc_html( $title_id ) .'</h2>
                <div class="metadata">
                    <div class="user"> user :'. esc_html( $users_id ) .'</div>
                    <div class="purpose"> purposes :'. esc_html( $purposes ) .'</div>
                    <div class="borrow"> borrow :'. esc_html( $borrowed ) .'</div>
                    <div class="schedule"> schedule :'. esc_html( $schedule ) .'</div>
                </div>
            </div>
            <button class="button return-loan" placeholder="return" data-loan="'. esc_attr( $loans_id ) .'"> Return </button>
        </div>';
    }
    echo '</section>';

}
add_action('manage_circulation_content','manage_circulation_content_return');



function manage_circulation_return_method() {

    // validate user
    if ( ! is_user_logged_in() || ! current_user_can( 'evrock_circulation' ) ) {
        echo 'Error : Due access level violation .';
        die; 
    }


    //validate nonce
    check_ajax_referer( 'loan_return', 'nonce_loan_return' );


    // https://gist.github.com/alexmustin/c22b698689ce6caf9a562c3b405e2732

    if ( isset( $_POST ) ) { 

        $loan_id = esc_attr( $_POST['loan_id'] ) ;  // This is the variable we are sending via AJAX

        global $wpdb;
        $tablename = $wpdb->prefix.'circulation';

        $where = [ 'loan_ids' => $loan_id ];
        $dates = current_time('Y-m-d');

        $wpdb->update( $tablename, array( 'loan_ids' => $loan_id, 'returned' => $dates ,'complete' => 1 ), $where );
    }
    die();
}
add_action( 'wp_ajax_manage_circulation_return_method', 'manage_circulation_return_method' );