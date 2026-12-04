<?php


if ( ! class_exists('rozard') ) {

    class rozard {

        /*** MAIN  */
        public function __construct( $prefix ) {
            
            // runit module
            define( 'rsw_dir', plugin_dir_path( __FILE__ ) );
            define( 'rsw_url', plugins_url( $prefix .'/include/builds/' ) );
            require_once( rsw_dir . 'docs/_config.php' );
            
            $boot = array(
                '_init',
                'ajax',
                'help',
                'load',
                'menu',
                'notif',
                'role',
            );
            $this->load_mods( 'boot', $boot );

               

            $conf = array(
                'general',
                'screens',
                'topbars',
            );
            $this->load_mods( 'conf', $conf );

        
            
            $core = array(
                // 'protos/field',
                // 'protos/head',
                // 'protos/icons',
                // 'protos/forms',
                // 'protos/table',
                // 'page',
            );
            $this->load_mods( 'core', $core );
            

            $main = array(
                // 'blocks',
                // 'metabox',
                // 'option',
                // 'posts',
                // 'terms',
            );
           //  $this->load_modules( 'main', $main );
            

            $page = array(
                // 'config',
                // 'editer',
                // 'metadata',
                // 'sandbox',
                // 'toolkit',
            );
            $this->load_mods( 'page', $page );
           
            // load docs
            $this->load_docs();
        }


        private function load_mods( $type, $modules ) {

            foreach( $modules as $module ) 
            {
                require_once( rsw_dir .  $type .'/'.  $module   .'.php' );
            }
        }


        private function load_docs() {

            require_once( rsw_dir . 'docs/_devels.php' );

            $dev_config = array(
                'stat' => [
                    'devel-mode' => true,
                    'devel-docs' => true,
                    'devel-page' => true,
                ],
                'boot' => [
                    'init'  => true,
                    'ajax'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'help'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'load'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'menu'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'notif' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'role'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                ],
                'core' => [
                    'protos-field' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'protos-forms' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'protos-head'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'protos-icons' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'protos-table' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'mode' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'page' => [
                        'module' => true,
                        'guides' => true,
                    ],
                ],
                'main' => [
                    'blocks'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'metabox' =>[
                        'module' => true,
                        'guides' => true,
                    ],
                    'options' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'posts'   => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'terms'   => [
                        'module' => true,
                        'guides' => true,
                    ],,
                ],
                'page' => [
                    'config'   => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'editer'   => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'metadata' => [
                        'module' => true,
                        'guides' => true,
                    ],
                    'toolkit'  => [
                        'module' => true,
                        'guides' => true,
                    ],
                ],
            );

            new rozard_devels( $dev_config );
        }
    }
    new rozard( 'evrock-raven' ); // add plugin directory prefix
};






/**
 *  NOTES
 *  1. Form step belum selesai
 *  2. Class metabox untuk method taxonomy berlum berfungsi 
 *  3. Class metabox pada function save, validasi caps belum ada 
 *  4. Class format,advance  capability caps dan metacaps belum active 
 *  5. Class terms, advance capability caps dan metacaps  belum active 
 *  6. Class sandbox, belum bisa multiple input menggunakan array 
 *  7. Class options, copy dari yang lama
 *  8  Class page,  module builder untuk versi 2
 */