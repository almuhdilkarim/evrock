<?php

/**
 *  LOAN METHOD
 */


function loan_render_form() {
    echo '
    <div id="loan-method" class="archive-loan" >
        <div class="wrapper">
            <section id="loan-form" name="archive-loan-form" >
                <div id="form-field">
                    <fieldset class="form-row">
                        <h2>Loan Processing : <span id="archive-title-loan"></h2>
                        <input name="archive-id" id="archive-id" type="hidden" value="">
                    </fieldset>
                    <fieldset class="master form-row">
                        <div class="field user">
                            <label for="user-id">User</label>
                            <input name="user-id" id="user-id" type="text" data-userid="" placeholder="Input User" value="">
                            <ul id="selecting-user"><ul>
                        </div>
                        <div class="field loan">
                            <label for="loan-date">Loan Date</label>
                            <input name="loan-date" id="loan-date" type="date" value="" readonly>
                        </div>
                        <div class="field return">
                            <label for="schedule-date">Return Date</label>
                            <input name="schedule-date" id="schedule-date" type="date" min="" value="">
                        </div>
                    </fieldset>
                    <div class="purpose form-row">
                        <label for="loan-purposes">Purposes</label>
                        <textarea name="loan-purposes" id="loan-purposes" rows="5" cols="50" class="large-text"></textarea>
                    </div>
                </div>
                <div class="form-field button-field">
                    <div id="add-new-loan" class="button btn-primary" type="submit" value="submit">Submit</div>
                    <div id="cancel-loan" class="button btn-primary" type="submit" value="submit">Cancel</div>
                </div>
            </section>
            <section id="loan-success" class="hide" >
                <div class="animation">
                    <lottie-player id="loan-success-animate" src="https://assets8.lottiefiles.com/packages/lf20_jm6uzknd.json"  background="transparent"  speed=".75"  style="width: 300px; height: 300px;"  loop  autoplay></lottie-player>
                </div>
                <div class="success-info">
                    <h1> Successfull </h1>
                    <h3> This document loan is recording on circulation module </h3>
                </div>
            </section>
        </div>
    </div> ';
}
add_action('in_admin_footer', 'loan_render_form' );


function loan_user_request() {
    ?>
    <script>

    jQuery(document).ready(function($) {

        $("#user-id").keyup( function()
        {
            let keywords = $(this).val();
            display_user( keywords );
        });

        function display_user( $keywords )
        {
            $.ajax({
                url: ajaxurl,
                type: 'post',
                data: {
                    'action'  :'loan_user_handler', // This is our PHP function below
                    'keyword' : $keywords,                           // This is the variable we are sending via AJAX
                },
                success:function(data) 
                {
                    $("#selecting-user").addClass('active');
                    $("#selecting-user").html(data);
                    select_user();
                }, 
                error: function(errorThrown)
                {
                    console.log(errorThrown);
                }
            });
        }

        function select_user() {
            let parent = document.getElementById('loan-method');
            let field  = parent.querySelector('#user-id');
            let action = parent.querySelectorAll('.user-select-option');
            let array  = Array.prototype.slice.call(action);
            
            array.forEach( elem => {
                elem.addEventListener( 'click', event => {
                    field.dataset.userid  = event.currentTarget.dataset.userid;
                    field.value = event.currentTarget.innerText;
                    $("#selecting-user").removeClass('active');
                    $("#selecting-user").html('');
                })
            } )

        }
    });

    </script>
    <?php
}
add_action('in_admin_footer', 'loan_user_request');


function loan_user_handler() {

    $users = get_users( array( 'fields' => array( 'user_login', 'display_name', 'ID' ) ) );

    if ( isset( $_POST ) ) { 
        
        $get_keys = esc_attr( $_POST['keyword'] );

        foreach($users as $user) {

            $login   = strtolower($user->user_login);
            $display = strtolower($user->user_login);
            $keyword = strtolower($get_keys);

            if ( str_contains( $login , $keyword) 
                || str_contains( $display , $keyword)
            ) { 
                echo '<li class="user-select-option" data-userid="'. $user->id .'" >' . esc_html( $user->user_login ) . '</li>';
            }
        }
    }
    die();
}
add_action( 'wp_ajax_loan_user_handler', 'loan_user_handler' );


function loan_submit_request() {
    
    ?>
    <script id="loan-ajax">

    jQuery(document).ready(function($) {

        $("#add-new-loan").click( function()
        {
            let post_data = $("#archive-id").val();
            let user_data = $("#user-id").data("userid");
            let purp_data = $("#loan-purposes").val();
            let loan_date = $("#loan-date").val();
            let sche_date = $("#schedule-date").val();

            ajax_loan_method( post_data, user_data, purp_data, loan_date, sche_date  );
        });


        function ajax_loan_method( $post_data, $user_data, $purp_data, $loan_date, $sche_date ) {
            $.ajax({
                url: ajaxurl,
                type: 'post',
                data: {
                    'action' :'loan_submit_handler', // This is our PHP function below
                    'post'   : $post_data,           // This is the variable we are sending via AJAX
                    'user'   : $user_data,
                    'purp'   : $purp_data,
                    'loan'   : $loan_date,
                    'sche'   : $sche_date,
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

            $("#loan-form").addClass('hide');
            $("#loan-success").removeClass('hide');

            setTimeout(function() {
                $("#loan-method").removeClass('active');
                $("#loan-success").addClass('hide');
                $("#loan-form").removeClass('hide');
            }, 3150);
        }
    });

    </script>
    <?php
}
// add_action('in_admin_footer', 'loan_submit_request');


function loan_submit_handler()
{
    // https://gist.github.com/alexmustin/c22b698689ce6caf9a562c3b405e2732

    if ( isset( $_POST ) ) { 

        $post = esc_attr( $_POST['post'] ) ;  // This is the variable we are sending via AJAX
        $user = esc_attr( $_POST['user'] ) ;
        $purp = esc_attr( $_POST['purp'] ) ;
        $loan = esc_attr( $_POST['loan'] ) ;
        $sche = esc_attr( $_POST['sche'] ) ;

        global $wpdb;
        $tablename = $wpdb->prefix.'loan_record';
       
        $wpdb->insert( $tablename, array(
            'post_ids' => $post, 
            'user_ids' => $user,
            'purposes' => $purp, 
            'borrowed' => $loan,
            'schedule' => $sche 
            )
        );
    }
    die();
}
add_action( 'wp_ajax_loan_submit_handler', 'loan_submit_handler' );