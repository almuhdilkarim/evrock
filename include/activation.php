<?php


if ( ! class_exists('evrock_activation') )
{
    class evrock_activation{

        public static function activate() 
        {
            // rozard method
            if (  class_exists( 'rozard_engine' ) )
            {
                evrock_activation::evrock_roles();
            }

            // evrock method
            evrock_activation::evrock_roles();
            evrock_activation::evrock_table();
        }


        private static function evrock_table() {


            global $wpdb;
            $table_name = $wpdb->prefix . 'rc_loan';
        
            // check circulation table exist
            if( $wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name ) {

                $charset_collate = $wpdb->get_charset_collate();
                $sql = "CREATE TABLE $table_name (
                    loan_ids bigint (255) NOT NULL AUTO_INCREMENT,
                    modulars varchar (255)NOT NULL,
                    post_ids varchar (255)NOT NULL,
                    user_ids bigint NOT NULL,
                    staf_ids bigint NOT NULL,
                    purposes varchar(255) NOT NULL,
                    borrowed datetime NOT NULL,
                    schedule datetime NOT NULL,
                    returned datetime NOT NULL,
                    fine_fee bigint(255) NOT NULL,
                    fine_pay bit NOT NULL,
                    complete bit NOT NULL,
                    PRIMARY KEY (loan_ids)
                ) $charset_collate;";
            
                require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
                dbDelta( $sql );
            }


        }


        private static function evrock_roles() {

            // administrator
            $admin = get_role( 'administrator' );
            $admin->add_cap( 'rc_editer' );
            $admin->add_cap( 'rc_metadata' );
            $admin->add_cap( 'rc_serving' );
            $admin->add_cap( 'rc_tracking' );
            $admin->add_cap( 'rc_history' );
            $admin->add_cap( 'rc_migrate' );  
            $admin->add_cap( 'core_modules' );
            $admin->add_cap( 'development' );
            
            // create principal
            add_role( 'Record Center Principal', 'rc_principal', get_role( 'administrator' )->capabilities );
        }
    }
}
