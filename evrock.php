<?php

/**
 * @package karim_engine
 * @link    https://developer.wordpress.org/themes/basics/theme-functions/
 */
/*
Plugin Name: Evrock - Silver Raven
Plugin URI: https://almuhdilkarim.com/
Description: <strong> Evrock </strong> document and record management system. this module purposes is help an archiver to do their job more easier.</strong>.  
Version: 0.0.4
Author: Al Muhdil Karim
Author URI: https://almuhdilkarim.com/karim-engine/
License: GPLv2 or later
Text Domain: karim
*/



// Make sure we don't expose any info if called directly
if ( ! function_exists( 'add_action' ) ) 
{
    echo 'Hi there!  I\'m just a extended module, not much I can do when called directly.';
    exit;
}

// Abort if this file is called directly
if ( ! defined( 'ABSPATH' ) ) 
{
    die;
}

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}



// VERSIONING
define( 'KARIM_EVROCK', '0.0.4' );
define( 'KARIM_EVROCK_WP_VERSION', '6.0' );



function evrock_activation()
{
    require_once plugin_dir_path( __FILE__ ) . 'include/activation.php';
	evrock_activation::activate();
}
register_activation_hook( __FILE__, 'evrock_activation' );


function evrock_deactivation()
{
    require_once plugin_dir_path( __FILE__ ) . 'include/deactivation.php';
    evrock_deactivation::deactivate();
}
register_deactivation_hook( __FILE__, 'evrock_deactivation' );


function evrock_uninstall()
{
    require_once plugin_dir_path( __FILE__ ) . 'include/uninstall.php';
    evrock_uninstall::uninstall();
}
register_deactivation_hook( __FILE__, 'evrock_uninstall' );



function evrock_initialize() {
    define( 'evr_dir', plugin_dir_path( __FILE__ ) );
    define( 'evr_url', plugins_url( basename(dirname(__FILE__) ) ) . '/');

    require_once plugin_dir_path( __FILE__ ) . 'include/initialize.php';
    new evrock_loader;
}
evrock_initialize();

 /** TESTING FUNCTION */
    $test_field = array(
        'field_file' => array(
            'type'    => 'file',
            'label'   => 'Files',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Files description',
            'error'   => 'Files Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'accept'       => '',       // value reference : https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input/file#unique_file_type_specifiers  
                'capture'      => true, 
                'multiple'     => true, 
            ),
        ),
    );

    $native_fields = array(
        'field_button' => array(
            'type'    => 'button',
            'label'   => '',
            'caps'    => array ( 'manage_options' ),
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'value'   => 'Test',
            'require' => true,
            'attrib'  => array(
                
            ),
        ),
        'field_color' => array(
            'type'    => 'color',
            'label'   => 'zaza color',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'zaza checkbox',
            'error'   => 'zaza checkbox',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'require' => true,
            ),
        ),
        'field_checkbox' => array(
            'type'    => 'checkbox',
            'label'   => 'zaza checkbox',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'zaza checkbox',
            'error'   => 'zaza checkbox',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'option'  => array(                
                'label'  => 'Option 1',
                'value'  => 'option-1',
            ),
            'attrib'  => array(

            ),
        ),
        'field_date' => array(
            'type'    => 'date',
            'label'   => 'Field Date',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'test date',
            'error'   => 'error date',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'placeholder' => 'insert text please',
                'require' => true,
            ),
        ),
        'field_datetime' => array(
            'type'    => 'datetime',
            'label'   => 'Field Date Time Local',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Test date time local',
            'error'   => 'error date time local',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'placeholder' => 'insert text please',
                'require' => true,
            ),
        ),
        'field_divider' => array(
            'type'    => 'divider',
            'label'   => 'Divider',
            'caps'    => array ( 'manage_options' ),
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => 'test',
            'attrib'  => array(
                'require' => true,
            ),
        ),
        'field_editor' => array(
            'type'    => 'editor',
            'label'   => 'Editor',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Editor description',
            'error'   => 'Editor Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'value'   => '',
            'require' => true,
            'attrib'  => array(
                'wpautop'           => true,
                'media_buttons'     => true,
                'default_editor'    => '',
                'drag_drop_upload'  => false,
                'textarea_name'     => '',
                'textarea_rows'     => 20,
                'tabindex'          => '',
                'editor_css'        => '',
                'editor_class'      => '',
                'teeny'             => false,
                'tinymce'           => true,
                'quicktags'         => true,
            ),
        ),
        'field_email' => array(
            'type'    => 'email',
            'label'   => 'Email',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Email description',
            'error'   => 'Email Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'size'          => '',  
                'maxlength'     => '', 
                'minlength'     => '', 
                'multiple'      => true, 
                'pattern'       => '', 
                'placeholder'   => '', 
                'require'       => true,
                'readonly'      => false, 
                'autocomplete'  => true, 
            ),
        ),
        'field_hidden' => array(
            'type'    => 'hidden',
            'label'   => 'Hidden Fields',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Hidden Fields description',
            'error'   => 'Hidden Fields',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'require' => true,
            'attrib'  => array(
                'placeholder' => 'insert text please',
            ),
        ),
        'field_image' => array(
            'type'    => 'Image',
            'label'   => 'Image',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Image description',
            'error'   => 'Image Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'require' => true,
            'attrib'  => array(
                'alt'            => '',  
                'widht'          => '', 
                'height'         => '', 
                'formaction'     => '', 
                'formenctype'    => '', 
                'formmethod'     => '', 
                'formnovalidate' => '', 
                'formtarget'     => '',
            ),
        ),
        'field_month' => array(
            'type'    => 'month',
            'label'   => 'Month Date',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Month date',
            'error'   => 'Month error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'step'          => '',
                'autocomplete'  => true,   
                'readonly'      => false, 
                'require'       => true,
            ),
        ),
        'field_number' => array(
            'type'    => 'number',
            'label'   => 'Number',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Number description',
            'error'   => 'Number Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'autocomplete'  => true, 
                'readonly'      => false, 
                'require'       => true,
            ),
        ),
        'field_password' => array(
            'type'    => 'password',
            'label'   => 'Password',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Password description',
            'error'   => 'Password Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'size'          => '',  
                'maxlength'     => '', 
                'minlength'     => '', 
                'pattern'       => '', 
                'placeholder'   => '', 
                'readonly'      => false, 
                'required'      => true, 
                'autocomplete'  => true, 
            ),
        ),
        'field_radio' => array(
            'type'    => 'radio',
            'label'   => 'Radio',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Radio desc',
            'error'   => 'Radio error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'option'  => array(                
                'label'  => 'Option 1',
                'value'  => 'option-1',
            ),
            'attrib'  => array(
                'multiple'    => true, 
                'placeholder' => '', 
                'required'    => true,
            ),
        ),
        'field_range' => array(
            'type'    => 'range',
            'label'   => 'Range',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Range description',
            'error'   => 'Range Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'autocomplete'  => false, 
                'max'           => 100,
                'min'           => 1,
                'placeholder'   => '', 
                'require'       => true,
                'step'          => 1,
            ),
        ),
        'field_search' => array(
            'type'    => 'search',
            'label'   => 'Search',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Search description',
            'error'   => 'Search Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'autocomplete' => true, 
                'maxlength'    => '', 
                'minlength'    => '', 
                'pattern'      => '', 
                'placeholder'  => '', 
                'required'     => true, 
                'size'         => '',
            ),
        ),
        'field_phone' => array(
            'type'    => 'phone',
            'label'   => 'Phone',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Phone description',
            'error'   => 'Phone Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'autocomplete'  => true, 
                'maxlength'     => '', 
                'minlength'     => '', 
                'pattern'       => '"[0-9]{4}-[0-9]{5}"', 
                'placeholder'   => '"0752-32456"', 
                'readonly'      => false, 
                'required'      => true,
                'size'          => '',  
            ),
        ),
        'field_switch' => array(
            'type'    => 'switch',
            'label'   => 'Switch',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Switch description',
            'error'   => 'Switch Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(

            ),
        ),
        'field_text' => array(
            'type'    => 'text',
            'label'   => 'Text',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Text description',
            'error'   => 'Text Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'placeholder' => 'insert text please',
                'require'     => true,
            ),
        ),
        'field_textarea' => array(
            'type'    => 'textarea',
            'label'   => 'Textarea',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Textarea description',
            'error'   => 'Textarea Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'autofocus'     => true, 
                'autocomplete'  => true, 
                'cols'          =>  '',     // Specifies the visible width of a text area
                'disabled'      => false,
                'form'          => '',      // form id
                'maxlength'     => '', 
                'name'          => '',      // textarea name 
                'placeholder'   => '', 
                'readonly'      => false, 
                'required'      => true, 
                'rows'          => '',  
                'wrap'          => 'hard',  // value : hard :soft
            ),
        ),
        'field_time' => array(
            'type'    => 'time',
            'label'   => 'Time Date',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Time date',
            'error'   => 'Time error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'autocomplete'  => true,   
                'step'          => '',
            ),
        ),
        'field_url' => array(
            'type'    => 'url',
            'label'   => 'Url',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Url description',
            'error'   => 'Url Error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'autocomplete'  => true, 
                'maxlength'     => '', 
                'minlength'     => '', 
                'pattern'       => 'https://.*', 
                'placeholder'   => '', 
                'readonly'      => false, 
                'required'      => true, 
                'size'          => null,  
            ),
        ),
        'field_week' => array(
            'type'    => 'week',
            'label'   => 'Week Date',
            'caps'    => array ( 'manage_options' ),
            'desc'    => 'Week date',
            'error'   => 'Week error',
            'elm-ids' => '',
            'elm-cls' => '',
            'elm-wid' => 50,
            'after'   => '',
            'before'  => '',
            'value'   => '',
            'attrib'  => array(
                'step'          => '',
                'autocomplete'  => true,   
                'readonly'      => false, 
            ),
        ),
    );

    $test_form  = array(
        'keys'    => 'karim',
        'title'   => 'Testing',
        'object'  => 'metabox',
        'policy'  => true,
        'caps'    => array('karim'),
        'filter'  => array('post'),     // target page for form : post type || screen id
        'context' => 'normal',          // add_query_url arguments or metabox context
    );

	// new input_form_metabox( $test_form, $native_fields );
    // create_metabox( $test_form, $test_field );



/** METABOX FORM */

    function register_evrok_metabox( $metabox ) {


        $test = array(
            'karim_text_test' => array(
                'type'    => 'text',
                'label'   => 'karim',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
        );


        $tost = array(
            'field_text_tos' => array(
                'type'    => 'text',
                'label'   => 'Zart',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
        );


        // metabox form
        $metabox['karim']  = array(
            'title'   => 'Karim',
            'policy'  => true,
            'access'  => array('manage_options'),
            'filter'  => array('post'),             // target page for form : post type || screen id
            'context' => 'normal',                  // add_query_url arguments or metabox context
            'fields'  => $test,
        );


        $metabox['evizah']  = array(
            'title'   => 'Zakiyah',
            'policy'  => true,
            'access'  => array('manage_options'),
            'filter'  => array('post'),            // filter by post type 
            'context' => 'normal',                 // add_query_url arguments or metabox context
            'fields'  => $tost,
        );

        return $metabox;
    }

    add_filter( 'metabox_form', 'register_evrok_metabox', 10 );



/** USER FORM */
    function register_evrcok_profile( $user ) {


        $test = array(
            'field_text_test' => array(
                'type'    => 'text',
                'label'   => 'karim',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
        );

        // profile form
        $user['hafidzah'] = array(
            'title'   => 'Hafidzah',
            'policy'  => true,
            'access'  => array('karim'),
            'filter'  => 'private',                 // target page for form : post type || screen id
            'fields'  => $test,
        );


        $user['zaki'] = array(
            'title'   => 'Azki',
            'policy'  => true,
            'access'  => array('karim'),
            'filter'  => 'private',                 // target page for form : post type || screen id
            'fields'  => $test,
        );

        return $user;
    }
    add_filter( 'user_form', 'register_evrcok_profile', 20 );



/** TERM FORM */

    function register_evrock_terms_form( $terms ) {

        $test = array(
            'field_text' => array(
                'type'    => 'text',
                'label'   => 'karim',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
        );


        $test_1 = array(
            'text_file' => array(
                'type'    => 'text',
                'label'   => 'karim',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
        );

        // taxonomy form
        $terms['hafidzah'] = array(
            'title'   => 'Term Hafidzah',
            'policy'  => true,
            'access'  => array('read'),
            'filter'  => 'post_tag',                // taxonomy slug
            'fields'  => $test,
        );


        $terms['zakiyah'] = array(
            'title'   => 'Term Zakiyah',
            'policy'  => true,
            'access'  => array('read'),
            'filter'  => 'post_tag',                // taxonomy slug
            'fields'  => $test,
        );

        return $terms;
    }
    add_filter( 'term_form', 'register_evrock_terms_form' );



/** MEDIA FORM */

    function register_evrock_media_form( $media ) {

        $test = array(
            'field_text_test' => array(
                'type'    => 'text',
                'label'   => 'Zaza',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
        );

        $media['hafidzah'] = array(
            'title'   => 'Hafidzah',
            'policy'  => true,
            'access'  => array('read'),
            'fields'  => $test,
        );

        return $media;
    }
    add_filter( 'media_form', 'register_evrock_media_form', 40 );


/** OPTION FORM */

    function register_evrock_option_form( $options ) {

        $test = array(
            'field_text_test' => array(
                'type'    => 'text',
                'label'   => 'Zaza',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
            'option_2' => array(
                'type'    => 'text',
                'label'   => 'Evi',
                'caps'    => array ( 'manage_options' ),
                'desc'    => 'Text description',
                'error'   => 'Text Error',
                'elm-ids' => '',
                'elm-cls' => '',
                'elm-wid' => 50,
                'after'   => '',
                'before'  => '',
                'value'   => '',
                'attrib'  => array(
                    'placeholder' => 'insert text please',
                    'require'     => true,
                ),
            ),
        );

        $options['test_form'] = array(
            'title'   => 'Hafidzah',
            'policy'  => true,
            'access'  => array('read'),
            'filter'  => 'general',             // options page
            'context' => 'default',             // options section
            'fields'  => $test,
        );

        return $options;
    }
    add_filter( 'option_form', 'register_evrock_option_form', 40 );




function wpdocs__taxonomies() {
	// Add new taxonomy, make it hierarchical (like categories)
	$labels = array(
		'name'              => _x( 'Genres', 'taxonomy general name', 'textdomain' ),
		'singular_name'     => _x( 'Genre', 'taxonomy singular name', 'textdomain' ),
		'search_items'      => __( 'Search Genres', 'textdomain' ),
		'all_items'         => __( 'All Genres', 'textdomain' ),
		'parent_item'       => __( 'Parent Genre', 'textdomain' ),
		'parent_item_colon' => __( 'Parent Genre:', 'textdomain' ),
		'edit_item'         => __( 'Edit Genre', 'textdomain' ),
		'update_item'       => __( 'Update Genre', 'textdomain' ),
		'add_new_item'      => __( 'Add New Genre', 'textdomain' ),
		'new_item_name'     => __( 'New Genre Name', 'textdomain' ),
		'menu_name'         => __( 'Genre', 'textdomain' ),
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => false,
		'query_var'         => true,
		'show_in_rest'		=> true,
		'rewrite'           => array( 'slug' => 'genre' ),
	);

	register_taxonomy( 'genre', array( 'post' ), $args );

}
// hook into the init action and call create_book_taxonomies when it fires
add_action( 'init', 'wpdocs__taxonomies', 99 );

