<?php

if ( ! class_exists('evrock_uninstall') )
{
    class evrock_uninstall{

        
        public static function uninstall()
        {
            // rozard method
            if ( file_exists( plugin_dir_path( __FILE__ ) .'include/rozard/loaders.php') || class_exists( 'rozard' ) )
            {
                
            }

            // evrock method
            // evrock_uninstall::evrock_roles();
        }

        private static function evrock_roles() {

            // administrator
            $admin = get_role( 'administrator' );
            $admin->remove_cap( 'rc_editer' );
            $admin->remove_cap( 'rc_metadata' );
            $admin->remove_cap( 'rc_serving' );
            $admin->remove_cap( 'rc_tracking' );
            $admin->remove_cap( 'rc_history' );
            $admin->remove_cap( 'rc_migrate' );  
            $admin->remove_cap( 'core_modules' );
            $admin->remove_cap( 'development' );
            
            // evrock circulation module
            // remove_role('rc_principal');
        }
    }
}