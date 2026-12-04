<?php

if ( ! class_exists('pages') ) {

    class pages extends assist{

        protected $all;
        protected $page;
        protected $cores;
        protected $access;
        protected $builtin;
        protected $advance;
        protected $extras;
        protected $modals;


        public function create( $pages = array() ) {

            $this->all = $pages;
            add_action('admin_menu', [$this, 'register' ]);
        }


        public function register() {

            foreach ( $this->all as $page ) {

                // based data
                $this->page    = $page;
                $this->cores   = $page['cores'];
                $this->access  = $page['access'];
                $this->builtin = $page['builtin'];
                $this->advance = $page['advance'];
                $this->extras  = $page['extras'];
                $this->modals  = $page['modals'];


                // register data
                $caps     = $page['access']['caps'] ?: 'manage_options';
                $menu     = $page['cores']['menu'];
                $title    = $page['cores']['title'] ?: $menu ;
                $parent   = $page['cores']['parent'];
                $slug     = $page['cores']['slug'] ?: $this->str_slug( $menu );
                $icon     = $page['cores']['icon'] ?: 'dashicons-admin-post' ;
                $position = $page['cores']['position'] ?: 20 ;


                // level 1 - validate render using screen method
                if ( function_exists( 'get_current_screen ') )  {
                    $get_screen = get_current_screen()->id;   // current screen id
                    $set_screen = $page['access']['screen'];  // field screen data

                    if ( ! empty( $set_screen ) && ( $get_screen !== null  && $set_screen !== $get_screen ) ) {
                        // var_dump( $this->cores['label'] .' blocked at screen validation'); // debug
                        continue;
                    }
                }
                

                // level 2 - validate render using uri method
                $set_links  = $page['access']['links'];   // field uri data 
                if ( ! empty( $set_links ) && $this->is_admin_uri( $set_links ) === false ) {
                    // var_dump( $this->cores['label'] .' blocked at uri validation');    // debug
                    continue;
                }


                // level 3 - validate render using user capability method
                $set_caps   = $page['access']['caps'];    // field uri data 
                if ( ! empty( $set_caps ) && current_user_can( $set_caps ) === false ) {
                    // var_dump( $this->cores['label'] .' blocked at caps validation');   // debug
                    continue;
                }


                // register page
                if ( empty( $parent )  ) 
                {
                    add_menu_page ( $title, $menu , $caps, $slug, [ $this, 'renders' ], $icon, $position );
                } 
                else 
                {
                    add_submenu_page ( $parent , $title, $menu, $caps,  $slug , [ $this, 'renders' ], $position );
                }
            }
        }


        public function renders() {

            $page = $this->page;
            $call =  $this->str_keys( $page['builtin']['layout'] );

            if ( $page['cores']['model'] === 'builtin' ) 
            {
                call_user_func(  array( $this, $call  ), ''  );
            }
            else if ( $page['cores']['model'] === 'advance' ) 
            {
                call_user_func(  array( $this, $page['advance']  ), ''  );
            }

            $this->assets();
        }


        public function assets() {
            $assets = new assets;
            $assets->register( $this->modals );
        }


        /** BUILTIN TEMPLATE */
        private function head_nav() {

            $page = $this->page;
            $title  = $page['cores']['title'];
            $slug   = $this->str_slug( $page['cores']['menu'] ) ;
            $class  = $page['cores']['groups']; 
            $block  = $page['builtin']['disable']; 

            echo '<div id="'. $slug .'" class="wrap full '.$class.'">';

                if ( ! in_array("hader", $block)) {
                    echo '<div id="header">';
                        echo '<h1 class="page-title">'.get_admin_page_title().'</h1>';
                        $this->callback( $this->str_keys( $slug ) .'_menu' );
                    echo '</div>';
                }

                echo '<section id="content" class="container ">';
                    $this->callback( $this->str_keys( $slug ) .'_content' );
                echo '</section>';

                if ( ! in_array("footer", $block)) {
                    $this->footer( $slug );
                }

           echo '</div>';

        }


        private function left_nav() {
            
            $page = $this->page;
            $title  = $page['cores']['title'];
            $slug   = $this->str_slug( $page['cores']['menu'] ) ;
            $class  = $page['cores']['groups']; 
            $block  = $page['builtin']['disable']; 

            // render page
            echo '<div id="'. $slug .'" class="wrap left-side '.$class.'" container>';
                echo '<div class="columns">';
                    echo '<asside id="navigation" class="column col-xs-12 col-md-4 col-3">';
                        $this->callback( $this->str_keys( $slug ) .'_menu' );
                    echo '</asside>';
                    echo '<section id="content" class="column col-xs-12 col-md-8 col-9">';
                        if ( ! in_array("header", $block)) {
                            echo '<h1 class="page-title">'.get_admin_page_title().'</h1>';
                        }
                        $this->callback( $this->str_keys( $slug ) .'_content' );
                    echo '</section>';
                echo '</div>';
           echo '</div>';

           if ( ! in_array("footer", $block)) {
               $this->footer( $slug );
           }
        }


        private function right_nav() {
            
            $page = $this->page;
            $title  = $page['cores']['title'];
            $slug   = $this->str_slug( $page['cores']['menu'] ) ;
            $class  = $page['cores']['groups']; 
            $block  = $page['builtin']['disable']; 

            echo '<div id="'. $slug .'" class="wrap left-side '.$class.'" container>';
                echo '<div class="columns">';
                    echo '<section id="content" class="column col-xs-12 col-md-8 col-9">';
                        if ( ! in_array("header", $block)) {
                            echo '<h1 class="page-title">'.get_admin_page_title().'</h1>';
                        }
                        $this->callback( $this->str_keys( $slug ) .'_content' );
                    echo '</section>';
                    echo '<asside id="navigation" class="column col-xs-12 col-md-4 col-3">';
                        $this->callback( $this->str_keys( $slug ) .'_menu' );
                    echo '</asside>';
                echo '</div>';
            echo '</div>';

            if ( ! in_array("footer", $block)) {
                $this->footer( $slug );
            }
        }


        private function footer( $slug ) {
            echo '<div id="footer" class="container">';
                echo '<div class="columns">';
                    echo '<div class="column col-6">';
                        $this->callback( $this->str_keys( $slug ) .'_left_footer' );
                    echo '</div>';
                    echo '<div class="column col-6">';
                        $this->callback( $this->str_keys( $slug ) .'_right_footer' );
                    echo '</div>';
                echo '</div>';
            echo '</div>';
        }
    }
}