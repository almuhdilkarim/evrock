<?php



if ( ! class_exists( 'evrock_main_setting' ) )
{
    class evrock_main_setting{

        public function __construct()
        {
            $this->render_form();
            $this->config_value();
        }

        private function render_form()
        {
            $evrock_main = [
                'mode'       => 'submenu',                    // value "primary", "submenu" or "unassigned" | "primary" create pages and register to admin sidebar, "submenu" threate page as sub menu from another page in admin sidebar | unassigned, do not register page on any menu 
                'menu'       => 'Archive',
                'title'      => 'Evrock Settings',            // page title
                'icons'      => 'dashicons-admin-tools',      // page icon  
                'capability' => 'manage_evrock',              // capability 
                'position'   =>  20,                          // register as sub menu
                'parent'     => 'options-general.php',        // optional, only used when page_mode set as submenu 
                'hook'       => '',                           // register to main configuration using hook
                'layout'     => 'tab',                        // single | tab | menu
                'settings'   => [
                    'archive' => [ 
                        'sections' => [
                            'setting' => [
                                'title'  => __( 'Setting', 'karim_evrock' ),
                                'fields' => [
                                    'record_center_name' => [
                                        'title'  => __( 'Record Center Name', 'karim_evrock' ),
                                        'type'   => 'text',
                                        'desc'   => 'Fill with your record center name',
                                    ],
                                    'institution_logo' => [
                                        'title'  => __( 'Institution Logo', 'karim_evrock' ),
                                        'type'   => 'image',
                                        'desc'   => 'Upload your institution logo',
                                    ],
                                    'background_img' => [
                                        'title'  => __( 'Header Background Image', 'karim_evrock' ),
                                        'type'   => 'image',
                                        'desc'   => 'Upload Application background image',
                                    ],
                                    'full_operation' => [
                                        'title'  => __( 'Full Operation', 'karim_evrock' ),
                                        'type'   => 'toggle',
                                        'desc'   => 'Activate full operation mode, activate this menu will disable a few sites functionality',
                                        'holder' => 'example : hrd, finance, ict, etc ',
                                    ],
                                    'dev_mode' => [
                                        'title'  => __( 'Developer Mode', 'karim_evrock' ),
                                        'type'   => 'toggle',
                                        'desc'   => 'Activate full operation mode, activate this menu will disable a few sites functionality',
                                        'holder' => 'example : hrd, finance, ict, etc ',
                                    ],
                                ],
                            ],
                            'scheme' => [
                                'title'  => __( 'Scheme', 'karim_evrock' ),
                                'fields' => [
                                    'fonds' => [
                                        'title'  => __( 'Fonds', 'karim_evrock' ),
                                        'type'   => 'textarea',
                                        'desc'   => 'Insert archive fonds, separate each of fonds using colon',
                                        'holder' => 'example : hrd, ict, etc ',
                                    ],
                                    'taxonomy' => [
                                        'title'  => __( 'Taxonomy', 'karim_evrock' ),
                                        'type'   => 'textarea',
                                        'desc'   => 'Insert custom taxonomy, separate each of taxonomy using colon',
                                        'holder' => 'example : vat, claimed, etc ',
                                    ],//Can add other fields here
                                ],
                            ],
                        ],
                    ],//Can add other groups here
                ],
            ];
            new mozard_option( $evrock_main );
        } 


        private function config_value()
        {

            $option = get_option( 'evrock_settings', [] );


            /**
             *  SECTION SETTING
             * 
             */

            // evrock institution title 
            global $evset_inst;
            $evset_inst = $option['archive_setting_record_center_name'] ?? 'Evrock | Silver Raven' ;


            // evrock header logo 
            global $evset_logo;
            $fallback = 'https://raw.githubusercontent.com/almuhdilkarim/assets/main/default-logo.webp';
            $evset_logo = $option['archive_setting_institution_logo'] ?? $fallback ;

            // evrock header background 
            global $evset_bghead;
            $fallback = evr_img. 'evrock-archive-header-fallback.webp';
            $evset_bghead = $option['archive_setting_background_img'] ?? $fallback ;


            // evrock operation mode 
            global $evset_opmode;
            $evset_opmode = $option['archive_setting_full_operation'] ?? 'default' ;


            // evrock operation mode 
            global $devmode;
            $devmode = $option['archive_setting_dev_mode'] ?? false;

            
            /**
             *  SECTION SCHEME
             * 
             */

            // fonds 
            global $evset_fonds;
            $evset_fonds = $option ['archive_scheme_fonds'] ?? null ;

            // dynamic terms
            global $evset_dterm;
            $evset_fonds = $option ['archive_scheme_taxonomy'] ?? null ;
        }
    }
    new evrock_main_setting;
}