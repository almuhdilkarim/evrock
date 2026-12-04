<?php


if ( ! class_exists('rozard') ) {

    class rozard {

        public function __construct( $prefix ) {

            /*** DEFINE PATH  */
            define( 'rsw_dir', plugin_dir_path( __FILE__ ) );
            define( 'rsw_url', plugins_url( $prefix .'/include/builds/' ) );
            

            /*** DEFINE CONFIG  */
            require_once( rsw_dir . 'devs/_config.php' );


            /**
             *  ENGINE LOADER 
             * 
             *  0 = Do not load modules or documentation
             *  1 = Only load modules 
             *  2 = Load modules and documentation
             * 
             */

            $rozard_loader = array(
                'boot' => [
                    '_init' => 0,
                    'asset' => 0,
                    'fetch' => 0,
                    'help'  => 0,
                    'menu'  => 0,
                    'notif' => 0,
                    'role'  => 0,
                ],
                'conf' => [
                    'general' => 0,
                    'screens' => 0,
                    'topbars' => 0,
                ],
                'core' => [
                    'bones-field'  => 0,
                    'model-field'  => 0,
                    'model-hero'   => 0,
                    'model-icons'  => 0,
                    'model-table'  => 0,
                    'model-form'   => 0,
                    'model-tabs'   => 0,
                    'object-build' => 0,
                    'mode' => 0,
                    'page' => 0,
                ],
                'main' => [
                    'blocks'  => 0,
                    'metabox' => 0,
                    'options' => 0,
                    'posts'   => 0,
                    'terms'   => 0,
                ],
                'page' => [
                    'config'   => 0,
                    'editer'   => 0,
                    'metadata' => 0,
                    'toolkit'  => 0,
                ],
            );
            $this->engine_loader( $rozard_loader );


            /*** DEFINE DEVELS  */
            require_once( rsw_dir . 'devs/sandbox.php' );
       }


        private function engine_loader( $loaders ) {

            foreach( $loaders as $type => $modules ){

                if ( $type !== 'devs' ) 
                {
                    foreach( $modules as $module => $stat  ) 
                    {
                        $name   = str_replace( '-', '/', $module );
                        $module_file = rsw_dir .  $type .'/'.  $name   .'.php';
                        $guides_file = rsw_dir . 'devs/docs/'. $type .'/'.  $name   .'.php';
                        
                        // main module
                        if ( $stat > 0 && file_exists( $module_file ) ) 
                        {
                            require_once( $module_file );
                        }
                        
                        // documentation module
                        if ( $stat > 1  == true && file_exists( $guides_file )  ) 
                        {
                            require_once(  $guides_file );
                        }
                    }
                }
            }

        }
    }
    new rozard( 'evrock-raven' ); // add plugin directory prefix
};






/**
 *  NOTES
 *  2. Class metabox untuk method taxonomy berlum berfungsi 
 *  3. Class metabox pada function save, validasi caps belum ada 
 *  7. Class options, copy dari yang lama
 *  8  Class page,  module builder untuk versi 2
 */