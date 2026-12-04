<?php



function evrock_login_icon_link() {
        
    // Change Logo link if you want user to redirect to other link.
    return "https://lectore.com";
}
add_filter('login_headerurl', 'evrock_login_icon_link' );


function evrock_login_interface_render() 
{ 

    $get_logo = wp_get_attachment_url( get_theme_mod( 'custom-logo' ) );
    
    if ( $get_logo == null )
    {
        $logo = "https://raw.githubusercontent.com/almuhdilkarim/assets/main/default-logo.webp" ;
    } 
    else
    {
        $logo =  $get_logo;
    }

    $get_bg  = get_background_image();

    if ( $get_bg == null )
    {
        $background = "https://raw.githubusercontent.com/almuhdilkarim/assets/main/default-bg-login.webp" ;
    } 
    else
    {
        $background =  $get_bg ;
    }
    

    echo '
    
    <style type="text/css"> 
        body {
            background-size: cover !important;
            background-image: url('.  esc_url(  $background  )  .') !important;
            color: #fff !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        body.login div#login h1 a {
            background-image: url('. esc_url(  $logo  ) .');
            padding-bottom: 20px; 
            width: 60px;
            height: 60px;
            background-size: contain;
        }

        #login{
            width: 320px !important;
            padding: 2% 0 !important;
            margin: auto;
            background-color: rgba(255, 255, 255, .4);
            border-radius: 10px;
            box-shadow: 1px 1px 10px rgba(0, 0, 0, .5);
        }

        .login #login_error, .login .message, .login .success {
            
            text-align: center;
            border-radius: 7px;
        }

        .login .message{
            border: 1px solid #1d5e9b !important;
            background-color: rgba(5, 51, 114, .9) !important;
        }

        .login #login_error{
            border: 1px solid #9b1d1d !important;
            background-color: rgba(114, 5, 5, .9) !important;
        }

        .login form{
            color: #fff;
            margin-top: 0px !important;
            border: 0 !important;
            padding: 2px 24px 3px !important;
            text-shadow: 1px 1px 5px #000;
            background: transparent !important;
            box-shadow: 0 0 0 transparent !important;
        }
        .login form .input, 
        .login form input[type=checkbox], 
        .login input[type=text] {
            font-size: 1em !important;
            background: rgba(29, 35, 39, .7) !important;
            border-width: 0rem !important;
            color: #fff;
            border-radius: 10px;
            margin: 8px 4px 16px 0px !important;
            max-height: none;
        }

        .login form .input, 
        .login input[type=text] {
            min-height: 44px !important;
        }

        .login .button.wp-hide-pw{
            padding: 15px 9px !important;
        }

        .login .button.wp-hide-pw .dashicons {
            width: 1.25rem;
            height: 1.25rem;
            top: 0.25rem;
            color: #fff;
        }

        .login #backtoblog a, 
        .login #nav a {
            float: left;
            color: #fff !important;
            background-color: rgba(46, 46, 46, .9);
            padding: 13px 13px;
            text-transform: uppercase;
            font-size: .8em;
            text-shadow: 1px 1px 5px #000;
            font-weight: 600;
            border-radius: 5px;
        }

        .login #backtoblog a:hover, 
        .login #nav a:hover{
            background-color: rgba(48, 181, 4, .95);
        }


        .login #backtoblog{
            float: right;
            margin-top: -41px;
        }

        .login #nav{
            float : left;
            margin: 15px 0 0 0 !important;
        }

        .wp-core-ui .button.button-large
        {
            min-height: 40px;
            line-height: 2.30769231;
            padding: 8px 12px !important;
            width: 100%;
            border-radius: 7px;
            border-color: transparent !important;
            background-color: #4d21d3;
            text-transform: uppercase;
            font-size: .85em;
            font-weight: 600;
        }

        .wp-core-ui .button.button-large:hover{
            background-color: rgba(46, 197, 19, .95);
        }

    </style>
    ';
}
// init custom backgrount for logina and register
add_action( 'login_enqueue_scripts', 'evrock_login_interface_render' );