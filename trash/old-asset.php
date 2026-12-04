<?php


if ( ! class_exists( 'assets' ) ) {


    class assets extends assist {


        protected $extend;


        public function __construct()
        {
            add_action( 'admin_enqueue_scripts', [$this, 'asset_loader' ] );
        }


        public function asset_loader() {

            // vendor assets
            wp_enqueue_style(  'rozard-themify',  rsw_url . 'assets/vendor/themify/themify-icons.css' , '', '0.1.1' );
            wp_enqueue_style(  'rozard-spectre',  rsw_url . 'assets/vendor/spectre/dist/spectre.min.css' , '', '0.5.9' );
            wp_enqueue_script( 'rozard-lottie', rsw_url . 'assets/vendor/lottie/lottie.js', '', '0.0.1');

            // admin assets
            if ( is_user_logged_in() ) {
                wp_enqueue_script( 'admin-script', rsw_url . 'assets/base/admin-core.js', '', '0.0.1');
                wp_enqueue_style( 'admin-styles',  rsw_url . 'assets/base/admin-core.css' , '', '0.0.1' );
            }
        }

        
        /*** REGISTER ASSET  */
        public function register( $data ) {
            $this->extend = $data;
            add_action( 'admin_enqueue_scripts', [$this, 'extend_asset' ], 9999 );
        }


        public function extend_asset() {

            $data = $this->extend ;

            if ( $data['style']['source'] !== null ) 
            { 
                $style = $data['style'];
                wp_enqueue_style( $style['key'], $style['source'] , $style['depends'], $style['version'] );
            }

            if ( $data['script']['source'] !== null  ) 
            {
                $script = $data['script'];
                wp_enqueue_script( $script['key'], $script['source'] , $script['depends'], $script['version'], $script['footer'] );
            }
            
            if ( ! empty ( $data['localize']['data'] ) ) 
            { 
                $local = $data['localize'];
                wp_localize_script( $local['handle'], $local['object'], $local['data']  );
            }
        }
    }

    new assets;
}