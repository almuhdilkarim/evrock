<?php


function evrock_document_viewer() {
    echo '
    <div id="view-method" class="archive-return" >
       

    </div> ';
}
add_action('in_admin_footer', 'evrock_document_viewer' );


function evrock_viewer_request() {

    ?>
    <script id="viewer-ajax">

    jQuery(document).ready(function($) {

        $("#the-list tr .view a").click( function(event)
        {
            event.preventDefault();

            // load form
            $("#view-method").addClass('active');

            // get data post
            let post_data = $(this).data("post");

            // init ajax
            ajax_viewer_method( post_data );

        });


        function ajax_viewer_method(  $post_data ) {
            $.ajax({
                url: ajaxurl,
                type: 'post',
                data: {
                    'action' :'evrock_viewer_handler', // This is our PHP function below
                    'post_id': $post_data,              // This is the variable we are sending via AJAX
                },
                success:function(data) 
                {
                    success_input(data);
                }, 
                error: function(errorThrown)
                {
                    console.log(errorThrown);
                }
            });
        }

        function success_input( data ) {

            $("#view-method").html(data);
            $(".wp-admin").addClass('no-scroll');

            // exit
            $("#exit-viewer").click( function(event) {
                $("#view-method").removeClass('active');
                $(".wp-admin").removeClass('no-scroll');
            });
           
        }
    });

    </script>
    <?php
}
add_action('in_admin_footer', 'evrock_viewer_request');

function evrock_viewer_handler() {

     // https://gist.github.com/alexmustin/c22b698689ce6caf9a562c3b405e2732

     if ( isset( $_POST ) ) { 

        $gets_id = esc_attr( $_POST['post_id'] ) ;  // This is the variable we are sending via AJAX
        $view_id = (int)$gets_id;

        $val_01 = get_post_meta( $view_id, 'kind', true ); 
        $val_02 = get_post_meta( $view_id, 'number', true ); 
        $val_03 = get_post_meta( $view_id, 'box', true ); 
        $val_04 = get_post_meta( $view_id, 'creation', true ); 
        $val_05 = get_post_meta( $view_id, 'retention', true ); 
        $val_06 = wp_get_post_terms( $view_id, 'creator', array( 'fields' => 'names' )  ); 
        $val_07 = wp_get_post_terms( $view_id, 'processing', array( 'fields' => 'names') ); 
        $val_08 = wp_get_post_terms( $view_id, 'classification', array( 'fields' => 'names' ) );
        $val_09 = wp_get_post_terms( $view_id, 'deposit', array( 'fields' => 'names' ) ); 
        $val_10 = wp_get_post_terms( $view_id, 'container', array( 'fields' => 'names' )  ); 
        $val_11 = wp_get_post_terms( $view_id, 'authenticity', array( 'fields' => 'names' ) );
        $val_12 = get_post_meta( $view_id, 'total', true ); 
        $val_13 = wp_get_post_terms( $view_id, 'condition',  array( 'fields' => 'names' ) ); 
        $val_14 = wp_get_post_terms( $view_id, 'pond', array( 'fields' => 'names' ) ); ; 
        $val_15 = get_post_meta( $view_id, 'upload', true );  


        echo  '<div id="content-view" class="wrapper full">';
            echo "<section id='embed-view'>";
                if (  $val_15 != null )
                {
                    echo '<iframe id="embed-file" src= "'.  $val_15 .'" width="auto" height="auto"></iframe>';
                } else {
                    echo '<lottie-player id="embed-file" src="https://assets10.lottiefiles.com/packages/lf20_r71cen62.json"  background="transparent"  speed="1"  loop  autoplay></lottie-player>';
                }
               
            echo "</section>";
            echo '<section id="meta-view">';
                echo '<div id="meta-header">';
                    echo '<h2 id="post-title">'. get_the_title($view_id) .'</h2>';
                    echo '<div id="exit-viewer">X</div>';
                echo '</div>';
                echo '<div id="meta-content">';
                    echo '<div class="field-row"><div class="field-desc"> Kind </div>  <span class="field-value"> '.  $view_id .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Number </div> <span class="field-value"> '.  $val_02 .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Box </div> <span class="field-value"> '.  $val_03 .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Creation </div> <span class="field-value"> '.  $val_04 .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Retention </div> <span class="field-value"> '.  $val_05 .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Creator </div> <span class="field-value"> '.  $val_06[0] .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Processing </div> <span class="field-value"> '.  $val_07[0] .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Classification </div> <span class="field-value"> '.  $val_08[0] .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Deposit </div> <span class="field-value"> '.  $val_09[0] .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Container </div> <span class="field-value"> '.  $val_10[0] .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Authenticity </div> <span class="field-value"> '.  $val_11[0] .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Total </div> <span class="field-value"> '.  $val_12 .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Condition </div> <span class="field-value"> '.  $val_13[0] .'  </span></div>';
                    echo '<div class="field-row"><div class="field-desc"> Pond </div> <span class="field-value"> '.  $val_14[0] .'  </span></div>';
                echo '</div>';
            echo "</section>";
        echo  '</div>';
           

    }
    die();
}
add_action( 'wp_ajax_evrock_viewer_handler', 'evrock_viewer_handler' );