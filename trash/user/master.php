<?php

// https://gist.github.com/edheltzel/6417906


function rozard_user_config( $subject ) {

    /** PERSONAL OPTION */
    if ( user_personal_option == false || ( user_admin_color === false && user_editor === false && user_syntax === false && user_keyboard === false && user_toolbar === false  ) ) 
    {
        $subject = preg_replace( '#<h2>Personal Options</h2>.+?/table>#s', '', $subject, 1 );
    }
    else
    {
        if ( user_editor == false ) 
        {
            $subject = preg_replace( '#<tr class="user-rich-editing-wrap">.+?/tr>#s', '', $subject, 1 );
        }
        if ( user_syntax == false ) 
        {
            $subject = preg_replace( '#<tr class="user-syntax-highlighting-wrap">.+?/tr>#s', '', $subject, 1 );
        }
        if ( user_keyboard == false ) 
        {
            $subject = preg_replace( '#<tr class="user-comment-shortcuts-wrap">.+?/tr>#s', '', $subject, 1 );
        }
        if ( user_toolbar == false ) 
        {
            $subject = preg_replace( '#<tr class="show-admin-bar user-admin-bar-front-wrap">.+?/tr>#s', '', $subject, 1 );
        }
    }

    /** NAME */

    if ( user_username == false ) 
    {
        $subject = preg_replace( '#<tr class="user-user-login-wrap">.+?/tr>#s', '', $subject, 1 );
    }
    if ( user_firstname == false ) 
    {
        $subject = preg_replace( '#<tr class="user-first-name-wrap">.+?/tr>#s', '', $subject, 1 );
    }
    if ( user_lastname == false ) 
    {
        $subject = preg_replace( '#<tr class="user-last-name-wrap">.+?/tr>#s', '', $subject, 1 );
    }
    if ( user_display_name == false ) 
    {
        $subject = preg_replace( '#<tr class="user-display-name-wrap">.+?/tr>#s', '', $subject, 1 );
    }


    /** CONTACT INFO */
    if ( user_contact_website == false ) 
    {
        $subject = preg_replace( '#<tr class="user-url-wrap">.+?/tr>#s', '', $subject, 1 );
    }


    /** ABOUT */
    if ( user_about == false || (  user_biography === false && user_gravatar === false  ) ) 
    {
        $subject = preg_replace( '#<h2>About Yourself</h2>.+?/table>#s', '', $subject, 1 );
    }
    else
    {
        if ( user_biography == false ) 
        {
            $subject = preg_replace( '#<tr class="user-description-wrap">.+?/tr>#s', '', $subject, 1 );
        }
        if ( user_gravatar == false ) 
        {
            $subject = preg_replace( '#<tr class="user-profile-picture">.+?/tr>#s', '', $subject, 1 );
        }
    }

    /** ACCOUNT MANAGEMENT */
    if ( user_acount == false || (  user_password === false && user_session === false  ) ) 
    {
        $subject = preg_replace( '#<h2>Account Management</h2>.+?/table>#s', '', $subject, 1 );
    }
    else
    {
        if ( user_password == false ) 
        {
            $subject = preg_replace( '#<tr class="user-pass2-wrap ">.+?/tr>#s', '', $subject, 1 );
        }
        if ( user_session == false ) 
        {
            $subject = preg_replace( '#<tr class="user-sessions-wrap">.+?/tr>#s', '', $subject, 1 );
        }
    }


    /** APP PASSWORD */
    if ( user_apps_password == false  ) 
    {
        $subject = preg_replace( '#<div class="application-passwords.+?/div>#s', '', $subject, 1 );
    }

    return $subject;

}

function rozard_user_start() {

    if ( user_admin_color == false && user_personal_option == true ) 
    {
        remove_action( 'admin_color_scheme_picker', 'admin_color_scheme_picker' );
    }

    ob_start( 'rozard_user_config' );
}

function rozard_user_stop() {
    ob_end_flush();
}


add_action( 'admin_head-profile.php', 'rozard_user_start' );
add_action( 'admin_footer-profile.php', 'rozard_user_stop' );