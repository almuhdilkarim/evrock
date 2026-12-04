<?php

if ( ! class_exists ('evrock_loader') )
{
    class evrock_loader {
        
        // use method_object;

        public function __construct()
        {

           
            $this->constanta();
            // $this->class();
            // $this->module();
            // $this->config();
            // $this->viewer();
        }


        private function constanta() 
        {

           // main directory
            define( 'evr_cfg', evr_dir . 'config/' );
            define( 'evr_inc', evr_dir . 'include/' );
            define( 'evr_mas', evr_dir . 'master/' );
            define( 'evr_mod', evr_dir . 'module/' );
            define( 'evr_ven', evr_dir . 'vendor/' );
            define( 'evr_vwr', evr_dir . 'viewer/' );

            // main assets
            define( 'evr_css', evr_url .'assets/styles/' );
            define( 'evr_jvs', evr_url .'assets/scripts/' );
            define( 'evr_img', evr_url .'assets/image/' );
            define( 'evr_fon', evr_url .'assets/fonts/' );
        }



        public function global()
        {
            global $evrock_terms;
            $evrock_terms = [ 'authenticity', 'classification', 'condition', 'container', 'creator', 'deposit', 'kind', 'pond', 'processing' ];

            global $evrock_docs;
            $evrock_docs = [ 'number', 'box', 'creation', 'retention', 'total', 'upload' ];

            global $evrock_metas;
            $evrock_metas = array_merge( $evrock_terms , $evrock_docs);
        }

        
       



        private function vendor()
        {
           
        }




        public function class()
        { 
            // require_once( evr_inc . 'builds/rozard.php' );
            

            // require_once( evr_cls . 'menu.php' );

           
        }


        private function module()
        {
            // require_once( evr_mod . 'general.php' );
            // require_once( evr_mod . 'manage.php' );
            // require_once( evr_mod . 'migrate.php' );
            
            // require_once( evr_mod . 'websites.php' );
            // require_once( evr_mod . 'overview.php' );
            // require_once( evr_mod . 'proficient.php' );

 
        }


        private function config()
        {

        }


        private function viewer()
        {
            // require_once( evr_vwr . 'page-login.php' );
        }
    }
}