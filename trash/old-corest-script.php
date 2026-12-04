<?php

if ( ! trait_exists( 'lib_script' ) ) {

    trait lib_script {

        use lib_assist;


        /** PROPERTY SCRIPT  */
        protected $admin_extension = array( 'js' , 'css' );

        protected $admins_styles = array( 
            array( 'global', 'read', path_css . 'vendor/line-awsome/css/line-awesome.css' ),
            array( 'global', 'read', path_css . 'vendor/spectre/dist/spectre.min.css' ),
            array( 'global', 'read', path_css . 'master/sign.css' ),
            array( 'global', 'read', path_css . 'model/partial/helper.css' ),
        );

        protected $admins_script = array( 
            array( 'global',  'read', path_jsx . 'corest/label.js' ),
            array( 'global',  'read', path_jsx . 'corest/miscs.js' ),
            array( 'global',  'read', path_jsx . 'modul/partial/helper.js' ),
            array( 'profile', 'read', path_jsx . 'modul/rebase/profile.js' ),
        );


        /** PROPERTY LOCALIZE */
        protected $admin_localize = array();



        /** PROPERTY FONTS  */
        protected $fonts_link;
        protected $fonts_name;
       

        
        /** METHOD SCRIPT 
         *   
         *  @param suffix = screen id
         *  @param caps   = minimum capability 
         *  @param path   = asset directory path
         * 
         *  1 . add trait method_assets to target class
         *  2 . create syntax following example bellow
         *  
         *  $path = rzd_dir . 'assets/vendor/line-awsome/css/line-awesome.css';
         *  $this->add_admin_asset( 'toplevel_page_rozard-testing', 'read', $path ); 
         * 
         *  https://www.purcellyoon.com/insights/articles/php-easily-combine-css-javascript-files
         *  https://manas.tungare.name/software/css-compression-in-php
         *  https://wphave.com/minify-compress-javascript-files-php/
        */

        public function add_admin_asset( $suffix, $caps, $path ) {

            

            $extension = $this->extension( $path );
 
            // development 
            if ( empty( $suffix ) || empty( $path ) ) {
                devnote( 'debug', 'screen id or path variable is empty' );
            } 

            if ( ! file_exists( $path ) ) {
                devnote( 'debug', 'File not exist' . $path );
            } 

            if ( ! in_array( $extension, $this->admin_extension  ) )  {
                devnote( 'debug', 'Your file type its not allowed'  );
            }


            // production
            if ( empty( $suffix ) || empty( $path ) || ! file_exists( $path ) || ! in_array( $extension, $this->admin_extension ) ) {
                return;
            }

            $suffix  = sanitize_html_class( $suffix );
            $raw_uri = sanitize_url( $path );
            $raw_cap = sanitize_key( $caps );
            
            if ( $extension === 'css' ) 
            {
                array_push( $this->admins_styles, array( $suffix, $raw_cap, $raw_uri ) );
            } 
            else if ( $extension === 'js' )
            {
                array_push( $this->admins_script, array( $suffix, $raw_cap, $raw_uri ) );
            } 
            else 
            {
                return;
            }
            add_action( 'current_screen' , array( $this,'admin_assets' ), 99  );
        }


        public function admin_assets() {

            if ( is_user_logged_in() === false && is_admin() === false ) {
                return;
            }

            $screen = get_current_screen()->id;

            $stylesdata = array();
            $scriptdata = array();

            // "stylesadm" and "scriptadm registred as constanta on config/module.php

            // style render
            foreach ( $this->admins_styles as $style ) {

                $validatecap = current_user_can( $style[1] );

                // developer
                if (  $style[0] !== 'global' || ! $style[0] === $screen  ) {
                    devnote( 'debug', 'Scope not define' );
                }

                if ( ! file_exists( $style[2] ) ) {
                    devnote( 'debug', 'File not exist : '. $style[2] );
                } 

                if ( $this->extension( $style[2]) !== 'css'  ) {
                    devnote( 'debug', $style[2] .' file extension its not allowed' );
                }

                if ( $validatecap === false ) {
                    devnote( 'debug', 'Your need "'. $style[1] .'" capability to load this style ' );
                }

                // production
                if ( ( $style[0] === 'global' || $style[0] === $screen ) && $this->extension( $style[2]) === 'css' && $validatecap === true ) {
                    array_push(  $stylesdata , $style[2]   );
                } 
            } 
            $this->asset_compose( file_css, $stylesdata );


            // script render
            foreach ( $this->admins_script as $script ) {

    
                // developer debug
                if (  $script[0] !== 'global' || ! $script[0] === $screen  ) {
                    devnote( 'debug', 'Scope not define' );
                  
                }

                if ( ! file_exists( $script[2] ) ) {
                    devnote( 'debug', 'File not exist : '. $script[2] );
                } 

                if ( $this->extension( $script[2]) !== 'js'  ) {
                    devnote( 'debug', $script[2] .' file extension its not allowed' );
                }

                if ( $validatecap ===  false  ) {
                    devnote( 'debug', 'Your need "'. $script[1] .'" capability to load this style ' );
                }

                // production
                if ( ( $script[0] === 'global' || $script[0] === $screen ) && $this->extension( $script[2]) === 'js' && $validatecap === true ) {
                    array_push(  $scriptdata , $script[2]   );
                }
            } 
            $this->asset_compose( file_jsx, $scriptdata  );
        }


        private function asset_compose( $bundlings, $files = array() ) {

            $streamdat = fopen('php://memory','r+');
            foreach ( $files as $key => $file ) {
        
                if ( file_exists( $file ) && $this->extension( $file ) === 'css' )
                {
                    $contents = file_get_contents( $file );

                    if ( strpos( $file, '.min.') === false ) 
                    {
                        $contents = $this->css_minifier( $contents );
                    }
                    fwrite( $streamdat, $contents . PHP_EOL ); 
                }
                else if ( file_exists( $file ) && $this->extension( $file ) === 'js'  )
                {
                    $contents = file_get_contents( $file );

 
                    if ( strpos( $file, '.min.') === false && $key !== 0 ) 
                    {
                        $contents = $this->jsx_minifier( $contents );
                    }
                    fwrite( $streamdat, $contents . PHP_EOL ); 
                }
                else
                {
                    continue;
                }
            }
            rewind($streamdat);
            file_put_contents( $bundlings, $streamdat  );
            fclose($streamdat); 
        }



        /** METHOD LOCALIZE 
         * 
         * @param $screen = target screen hook 
         * @param $caps   = minimum capability to init 
         * @param $locals = localize data
         * 
         *  1 . add trait method_assets to target class
         *  2 . create syntax following example bellow
         *  
         *  example :
         *  
         *  $test = array(
         *      'karim' => 'test',
         *      'test' => 'evi',
         *  )
         *  $this->add_admin_localize( 'options-general',  'manage_options' ,   $test );
         * 
         *  or
         * 
         *  $this->add_admin_localize( 'options-general',  'manage_options' ,  array( 'karim' => 'test' ) );
         * 
        */

        public function add_admin_localize( $screen, $caps,  $locals = array()  ) {

            // development 
            if ( empty( $locals ) || empty( $caps ) || empty( $screen ) ) 
            {
                devnote( 'debug', 'Screen, capability, or localize data is empty' );
            }

            // production
            if ( ! empty( $locals ) || ! empty( $caps ) || ! empty( $screen ) ) 
            {
                array_push( $this->admin_localize, array( $screen, $caps,  $locals ));
            }
            add_action( 'admin_enqueue_scripts', array( $this, 'admin_localize' ), 100, 1 );
        }


        public function admin_localize() {

            if ( is_user_logged_in() === false && is_admin() === false ) {
                return;
            }

            $localize = array();
            $screen   = get_current_screen()->id;

            foreach( $this->admin_localize as $localize ) 
            {
                // development
                if ( empty( $localize[0] ) ) {
                    devnote( 'debug', 'current screen validator is empty' );
                }
                else if ( $screen !== $localize[0] ) {
                    devnote( 'debug', 'Localize cannot load on current screen' );
                } 

                if ( current_user_can( $localize[1] ) === false ) {
                    devnote( 'debug', 'Your need "'.$localize[1].'" capability to access this localize' );
                } 

                if ( empty( $localize[2] ) ) {
                    devnote( 'debug', 'Your current localize data is empty' );
                } 


                // production
                if ( ( ! empty( $localize[0] && ( $screen === $localize[0] || $localize[0] === 'global' ) ) ) && current_user_can( $localize[1] ) ) 
                {
                    foreach( $localize[2] as $key => $value ){
                        $localize[$key] = $value  ;
                    }   
                }
            }
            wp_localize_script( 'rozard-script', 'rozard',   $localize);
        }

        

        /*** HELPER */
        private function extension( $path ) {
            return  pathinfo( $path , PATHINFO_EXTENSION);
        }
    } 
}