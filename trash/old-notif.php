<?php

/*** NOTICE MODULE */
if ( ! class_exists( 'notice' ) ) {

    class notice extends assist {

        protected $type;
        protected $caps;
        protected $urls;
        protected $kill;
        protected $title;
        protected $message;


        public function __construct( $type, $title, $message ) {
            $this->type    = $type;
            $this->title   = $title;
            $this->message = $message;
            $this->notice_hook();
        }


        public function notice_hook() {

            if ( $this->type === 'error') 
            {
                add_action( 'admin_notices', array( $this, 'rozard_notice_error_render' ) );
            }
            else if ( $this->type === 'warning')
            {
                add_action( 'admin_notices', array( $this, 'rozard_notice_warning_render' ) );
            }
            else if ( $this->type === 'success')
            {
                add_action( 'admin_notices', array( $this, 'rozard_notice_success_render' ) );
            } 
            else if ( $this->type === 'info')
            {
                add_action( 'admin_notices', array( $this, 'rozard_notice_info_render' ) );
            } 
            else if ( $this->type === 'confirm')
            {
                add_action( 'admin_notices', array( $this, 'rozard_notice_confirm_render' ) );
            } 

        }

        // error render
        public function rozard_notice_error_render() {


            ?>
                <div class="notice notice-error is-dismissible rozard">
                    <h3><?php _e( $this->title); ?></h3>
                    <p><?php _e(  $this->message ); ?></p>
                </div>
            <?php
        }

        
        // warning render
        public function rozard_notice_warning_render() {

            if ( ! current_user_can('manage_options')  && ! current_user_can( $this->caps )  ) {
                return;
            }

            echo 'warning';
        }

        // success render
        public function rozard_notice_success_render() {

            ?>
                <div class="notice notice-success is-dismissible rozard">
                    <h3><?php _e( $this->title); ?></h3>
                    <p><?php _e(  $this->message ); ?></p>
                </div>
            <?php
        }

        // info render
        public function rozard_notice_info_render() {

            if ( ! current_user_can('manage_options')  && ! current_user_can( $this->caps )  ) {
                return;
            }

            echo 'info';
        }


        // confirm render
        public function rozard_notice_confirm_render() {

            if ( ! current_user_can('manage_options')  && ! current_user_can( $this->caps )  ) {
                return;
            }

            echo 'confirm';
        }
    }
}
