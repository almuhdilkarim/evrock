<?php



function karim_evrock_script( $post )
{
    // get screen
    $screen = get_current_screen();


    if ( is_user_logged_in()  ) {
        wp_enqueue_style( 'evrock-core', evr_css . 'evrock-core.css' );
        wp_enqueue_style( 'themify-icons', evr_fon . 'themify/themify-icons.css' );
    } 
   
    if ( $screen->id === "edit-post" ) {
        // editor css
        wp_enqueue_style( 'evrock-editor', evr_css . 'evrock-editor.css' );
    }

 
    if ( is_user_logged_in()  ) {
        wp_enqueue_script( 'evrock-script', evr_jvs . 'evrock-core.js');
    }


    if ( is_user_logged_in() && $screen->id === "edit-post" ) {
        wp_enqueue_script( 'evrock-player', evr_jvs . 'evrock-animator.js');
    }
   
    
    if( is_user_logged_in()  && $screen->id === "post" ) {
        wp_enqueue_script( 'evrock-editor', evr_jvs . 'evrock-editor.js');
    }
}
add_action( 'admin_enqueue_scripts', 'karim_evrock_script');



function evrock_mime_type( $mime_types ){
    
    // allowed mime types.
    $mime_types['xla|xls|xlt|xlw'] = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
    $mime_types['csv'] = 'text/csv';

    return $mime_types;
}
add_filter( 'upload_mimes', 'evrock_mime_type', 1, 1 );



function evrock_menu_scheme() {

    // index
    remove_submenu_page( 'index.php', 'update-core.php' );
 
    // post
    remove_submenu_page( 'edit.php', 'edit.php' );
    remove_submenu_page( 'edit.php', 'edit-tags.php?taxonomy=post_tag' );
    remove_submenu_page( 'edit.php', 'edit-tags.php?taxonomy=category' );

    // page
    remove_submenu_page( 'edit.php?post_type=page', 'post-new.php?post_type=page' );

    // comments
    remove_menu_page( 'edit-comments.php' );

    // themes
    remove_menu_page( 'themes.php' );
    remove_submenu_page( 'themes.php', 'site-editor.php' );

    // upload
    remove_menu_page( 'upload.php' );
    remove_submenu_page( 'upload.php', 'media-new.php' );
    
    // plugins
    remove_menu_page( 'plugins.php' );
    remove_submenu_page( 'plugins.php', 'plugin-install.php' );
    
    // tools
    remove_menu_page( 'tools.php' );
    remove_submenu_page( 'tools.php', 'export-personal-data.php' );
    remove_submenu_page( 'tools.php', 'erase-personal-data.php' );
    remove_submenu_page( 'tools.php', 'theme-editor.php' );
    remove_submenu_page( 'tools.php', 'plugin-editor.php' );

    // user
    remove_menu_page( 'users.php' );
    remove_submenu_page( 'options-general.php', 'options-media.php' );
    remove_submenu_page( 'options-general.php', 'options-discussion.php' );
    remove_submenu_page( 'options-general.php', 'options-reading.php' );
    remove_submenu_page( 'options-general.php', 'options-writing.php' );
    remove_submenu_page( 'options-general.php', 'options-privacy.php' );
    remove_submenu_page( 'options-general.php', 'options-permalink.php' );


    // setting
    remove_menu_page( 'options-general.php' );

    // logout
    add_menu_page( __( 'Logout', 'evrock' ), 'Logout', 'read', wp_logout_url(), '', 'dashicons-arrow-left-alt', 999 );

}
// add_action('admin_menu', 'evrock_menu_scheme');



function evrock_menu_block() {
    
    // SCREEN BLOCKING
    $screen = get_current_screen();

    if ( $screen->id === 'site-editor' 
        //|| $screen->id === 'edit-comments' 
        //|| $screen->id === 'options-media'
        //|| $screen->id === 'options-discussion'
        //|| $screen->id === 'options-reading'
        //|| $screen->id === 'options-writing' 
        //|| $screen->id === 'options-privacy' 
        || $screen->id === 'options-permalink'
        || $screen->id === 'edit-show' 
        // || $screen->id === 'tools'
        // || $screen->id === 'import'
        // || $screen->id === 'export'
        // || $screen->id === 'export-personal-data'
        // || $screen->id === 'erase-personal-data.php'
        || $screen->id === 'theme-editor'
        || $screen->id === 'plugin-editor'
        || $screen->taxonomy === 'post_tag'
        || $screen->taxonomy === 'category'  
    ) 
    {
        wp_redirect( 'index.php' );
    }
}
// add_action('current_screen', 'evrock_menu_block');