<?php

if ( ! trait_exists( 'method_assets' ) ) {

    trait method_assets {

        // assets property
        protected $script_file;
        protected $styles_file;
        protected $locals_file;
        

        // fonts property
        protected $fonts_links;
        protected $fonts_names;
       

        /*** METHOD ASSETS */
        public function set_admin_assets( $data = array() ) {

            if ( is_user_logged_in() === false ) {
                return;
            }

            $script_data = $data['script'];
            $styles_data = $data['styles'];
            $locals_data = $data['locals'];
            $this->asset_loader( $script_data, $styles_data, $locals_data );
        }

        /**
         *  REGISTER NEW SCRIPT
         * 
         * @param handle  string : script unique slug
         * @param files   string : script file name without extension
         * @param deps    array  : An array of registered script handles this script depends on.    
         * @param version string | bool | null  : String specifying script version number, set null for production
         * @param footer  bool   : Whether to enqueue the script before </body> instead of in the <head>
         * @param suffix  string : The current admin page  $hook_suffix
         * @param mode    string : custom | default | null
         * @param attr    string : custom attribute for custom script
         */
        public function set_admin_script( $handle, $source, $depend, $version, $footer, $suffix, $mode, $attr ) {

            if ( is_user_logged_in() === false ) {
                return;
            }

            $script_data = array(
                'mode'    => $mode, 
                'handle'  => $handle,
                'source'  => $source,
                'depend'  => $depend,
                'version' => $version,
                'footer'  => $footer,
                'suffix'  => $suffix,
                'attrib'  => $attr,
            );
            if (  is_user_logged_in() ) {

            }
            $this->asset_loader( $script_data, null, null );
        }

        /**
         *  REGISTER NEW STYLE
         * 
         * @param handle  string : style unique slug
         * @param files   string : style file name without extension
         * @param deps    array  : An array of registered script handles this style depends on.    
         * @param version string : bool | null  : String specifying style version number, set null for production
         * @param media   string : Accepts media types like 'all', 'print' and 'screen', or media queries like '(orientation: portrait)' and '(max-width: 640px)'.
         * @param suffix  string : The current admin page  $hook_suffix
         * @param mode    string : custom | default | null
         * @param attr    string : custom attribute for custom element link
         */
        public function set_admin_styles( $handle, $source, $depend, $version, $media, $suffix, $mode, $attr) {

            if ( is_user_logged_in() === false ) {
                return;
            }

            $styles_data = array(
                'mode'    => $mode, 
                'handle'  => $handle,
                'source'  => $source,
                'depend'  => $depend,
                'version' => $version,
                'media'   => $media,
                'suffix'  => $suffix,
                'attrib'  => $attr,
            );
            $this->asset_loader( null, $styles_data, null );
        }

        /**
         *  REGISTER LOCALIZE
         * 
         * @param handle  string : Script handle the data will be attached to.
         * @param objects string : Name for the JavaScript object. Passed directly, so it should be qualified JS variable.
         * @param data    array  : The data itself. The data can be either a single or multi-dimensional array.
         * @param suffix  string : The current admin page  $hook_suffix
         */

        public function set_admin_locals( $handle, $object, $data = array(), $suffix ) {

            if ( is_user_logged_in() === false ) {
                return;
            }
            
            $locals_data = array(
                'handle'  => $handle,
                'object'  => $object,
                'data'    => $data,
                'suffix'  => $suffix,
            );
            $this->asset_loader( null, null, $locals_data );
        }

        private function asset_loader( $script, $styles, $locals ) {

            $this->script_file = ( $script !== null || empty( $script )) ? $script : null ;
            $this->styles_file = ( $styles !== null || empty( $styles )) ? $styles : null ;
            $this->locals_file = ( $locals !== null || empty( $locals )) ? $locals : null ;

            // start loader
            if ( $script['mode']  === 'custom' ) {
                add_filter( 'script_loader_tag', array( $this, 'loader_script' ) );
            }
            if ( $styles['mode'] === 'custom' ) {
                add_filter( 'script_loader_tag', array( $this, 'loader_styles' ) );
            }
            add_action( 'admin_enqueue_scripts', array( $this, 'renders_asset' ) );
        }

        public function renders_asset( $hook_suffix ) {

            $script =  $this->script_file;
            $styles =  $this->styles_file;
            $locals =  $this->locals_file;
            

            // script
            if ( ! empty( $script['handle'] ) &&  ! empty( $script['source'] ) ) {

                if ( ! empty( $script['suffix'] ) &&  $script['suffix'] != $hook_suffix  ) {
                    return;
                }

                $script_ids = $script['handle'];
                $script_src = $script['source'];
                $script_dep = $script['depend'];
                $script_ver = $script['version'];
                $script_end = $script['footer'];
            
                wp_enqueue_script( $script_ids , $script_src , $script_dep, $script_ver, $script_end );
            }


            // style
            if ( ! empty( $styles['handle'] ) &&  ! empty( $styles['source'] ) ) {

                if ( ! empty( $styles['suffix'] ) &&  $styles['suffix'] != $hook_suffix  ) {
                    return;
                }

                $styles_ids = $styles['handle'];
                $styles_src = $styles['source'];
                $styles_dep = $styles['depend'];
                $styles_ver = $styles['version'];
                $styles_med = $styles['media'];

                wp_enqueue_script( $styles_ids ,  $styles_src ,  $styles_dep,  $styles_ver,  $styles_med );
            }
           

            // localize
            if ( ! empty( $locals['handle'] ) &&  ! empty( $locals['object'] )  &&  ! empty( $locals['data'] ) ) {

                if ( ! empty( $locals['suffix'] ) &&  $styles['locals'] != $hook_suffix  ) {
                    return;
                }

                $locals_ids = $locals['handle'];
                $locals_obj = $locals['object'];
                $locals_dat = $locals['data'];

                wp_localize_script( $locals_scr,  $locals_obj,  $locals_dat );
            }
        }

        public function loader_script( $tag, $handle, $src ) {
          
            $script =  $this->script_file;
            $ids    = $script['handle'];
            $attr   = $script['attrib'];

            if ( $ids === $handle) {
                $tag = '<script type="module" src="' . esc_url($src) . '" '.esc_attr( $attr ).' ></script>';
            }
            return $tag;
        }

        public function loader_styles( $tag, $handle, $src ) {
          
            $styles = $this->styles_file;
            $ids    = $styles['handle'];
            $attr   = $styles['attrib'];

            if ( $ids === $handle ) {
                $tag = '<link rel="stylesheet" href="' . esc_url($src) . '" '.esc_attr( $attr ).' />';
            }

            return $tag;
        }

      
        /*** METHOD FONTS */
        public function set_fonts( $uri, $name ) {
            add_action( 'admin_head', array( $this, 'font_admin_general' ) );
            add_action( 'wp_head',    array( $this, 'font_admin_toolbar' ) );
            add_action( 'login_head', array( $this, 'font_login_page' ) );
        }

        public function font_admin_general() {

            $links = sanitize_url( $this->$fonts_links );
            $names = sanitize_title( $this->$fonts_names );

            echo '<link href="'. esc_url( $links ) .'" rel="stylesheet">';
            echo '<style>body, #wpadminbar *:not([class="ab-icon"]), .wp-core-ui, .media-menu, .media-frame *, .media-modal *{font-family:"'. esc_html( $names ) .'",sans-serif !important;}</style>';
        }

        public function font_admin_toolbar() {

            $links = sanitize_url( $this->$fonts_links );
            $names = sanitize_title( $this->$fonts_names );

            echo '<link href="'. esc_url( $links ) .'" rel="stylesheet">';
            echo '<style>#wpadminbar *:not([class="ab-icon"]){font-family:"'. esc_html( $names ) .'",sans-serif !important;}</style>';
        }

        public function font_login_page() {
            
            $links = sanitize_url( $this->$fonts_links );
            $names = sanitize_title( $this->$fonts_names );

            if(stripos($_SERVER["SCRIPT_NAME"], strrchr(wp_login_url(), '/')) !== false) {
                echo '<link href="'. esc_url( $links ) .'" rel="stylesheet">';
                echo '<style>body{font-family:"'. esc_html( $names ) .'",sans-serif !important;}</style>';
            }
        }


        /*** METHOD MEDIA */
    } 
}