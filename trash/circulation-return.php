<?php

function circulation_form_return() {
    
    echo '
    <div id="return-method" class="archive-return" >
        <div class="wrapper">
            <section id="return-form" name="archive-return-form" >
                <div id="form-field">
                    <fieldset class="form-row">
                        <h1>Document Returning </h1>
                        <h2>Do You Want To Set This Archive As Returned </h2>
                        <input name="archive-id" id="archive-id" type="hidden" value="">
                    </fieldset>
                </div>
                <div class="form-field button-field">
                    <div id="return-process" class="button btn-primary" type="submit" value="submit">Yes</div>
                    <div id="cancel-process" class="button btn-primary" type="submit" value="submit">No</div>
                </div>
            </section>
            <section id="return-success" class="hide" >
                <div class="animation">
                    <lottie-player id="return-success-animate" src="https://assets8.lottiefiles.com/packages/lf20_jm6uzknd.json"  background="transparent"  speed=".75"  style="width: 300px; height: 300px;"  loop  autoplay></lottie-player>
                </div>
                <div class="success-info">
                    <h1> Document Returned </h1>
                    <h3> Check circulation history module to track this transaction</h3>
                </div>
            </section>
        </div>
    </div> ';
}
add_action('in_admin_footer', 'circulation_form_return' );




function return_submit_request() {
    
    ?>
    <script id="return-ajax">

    jQuery(document).ready(function($) {

        $(".field-returned").click( function(event)
        {
            event.preventDefault();

            let loan_data = $(this).data("loan");
            $("#return-method").addClass('active');
            
            $("#return-process").click( function(event)
            {
                ajax_return_method( loan_data  );
            });

            $("#cancel-process").click( function(event)
            {
                $("#return-method").removeClass('active');
            });

        });


        function ajax_return_method(  $loan_data ) {
            $.ajax({
                url: ajaxurl,
                type: 'post',
                data: {
                    'action' :'return_submit_handler', // This is our PHP function below
                    'loan_id': $loan_data,              // This is the variable we are sending via AJAX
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

            $("#return-form").addClass('hide');
            $("#return-success").removeClass('hide');

            setTimeout(function() {
                $("#return-method").removeClass('active');
                $("#return-success").addClass('hide');
                $("#return-form").removeClass('hide');
                location.reload();
            }, 3150);
        }
    });

    </script>
    <?php
}
add_action('in_admin_footer', 'return_submit_request');


function return_submit_handler()
{
    // https://gist.github.com/alexmustin/c22b698689ce6caf9a562c3b405e2732

    if ( isset( $_POST ) ) { 

        $loan_id = esc_attr( $_POST['loan_id'] ) ;  // This is the variable we are sending via AJAX

        global $wpdb;
        $tablename = $wpdb->prefix.'loan_record';

        $where = [ 'loan_ids' => $loan_id ];
        $dates = current_time('Y-m-d');

        $wpdb->update( $tablename, array( 'loan_ids' => $loan_id, 'returned' => $dates ,'complete' => 1 ), $where );
    }
    die();
}
add_action( 'wp_ajax_return_submit_handler', 'return_submit_handler' );