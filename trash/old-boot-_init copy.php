<?php


if ( ! class_exists( 'assist' ) ) { 

    class assist{

        /*** CRYPTOGRAPHY */
        function encrypt($data) {
            $key = key;
            $plaintext = $data;
            $ivlen = openssl_cipher_iv_length($cipher = encryption_method);
            $iv = openssl_random_pseudo_bytes($ivlen);
            $ciphertext_raw = openssl_encrypt($plaintext, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
            $hmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);
            $ciphertext = base64_encode($iv . $hmac . $ciphertext_raw);
            return $ciphertext;
        }


        function decrypt($data) {
            $key = key;
            $c = base64_decode($data);
            $ivlen = openssl_cipher_iv_length($cipher = encryption_method);
            $iv = substr($c, 0, $ivlen);
            $hmac = substr($c, $ivlen, $sha2len = 32);
            $ciphertext_raw = substr($c, $ivlen + $sha2len);
            $original_plaintext = openssl_decrypt($ciphertext_raw, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
            $calcmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);
            if (hash_equals($hmac, $calcmac))
            {
                return $original_plaintext;
            }
        }


        /*** URI / POST */
        public function admin_uri() 
        {
            if ( is_user_logged_in() )
            {
                $base  = $_SERVER['REQUEST_URI'];    
                $url   = str_replace("/wp-admin/", "",$base);
                return $url;
            }
        }

    
        public function type_post() // get admin post type 
        {
        
            global $post, $typenow, $current_screen;
            
            if ($post && $post->post_type) return $post->post_type;
            
            elseif($typenow) return $typenow;
            
            elseif($current_screen && $current_screen->post_type) return $current_screen->post_type;
            
            elseif(isset($_REQUEST['post_type'])) return sanitize_key($_REQUEST['post_type']);
            
            return null;
        }


        /*** DATA SANITIZE  */
        public function sanitize_field( $type, $value ) 
        {

            $url  = [ 'file', 'url', 'upload' ];
            $key  = [ 'checkbox', 'radio', 'hidden', 'number', 'range', 'select' ];
            $text = [ 'email', 'tel', 'text', 'color', 'select', 'user', 'post', 'taxo' ];
            $date = [ 'date', 'datetime-local', 'month', 'time', 'week' ];
    
            if ( in_array( $type, $url )  ) 
            {
                $sanitize = sanitize_url( $value );
                return $sanitize;
            }
            else if ( in_array(  $type, $key ) )
            {
                $sanitize = sanitize_key(  $value );
                return $sanitize;
            }
            else if ( in_array(  $type, $text ) )
            {
                $sanitize = sanitize_text_field( $value );
                return $sanitize;
            }
            else if ( in_array(  $type, $date ) )
            {
                return $value;
            }
        }


        public function sanitize_date( $date ) 
        {
            $date = preg_replace("([^0-9/])", "", $date);
            return $date;
        }
    

        public function sanitize_int( $date ) 
        {
            $date = preg_replace("([^0-9])", "", $date);
            return $date;
        }


        /*** STRING MANIPULATION*/
        public function str_plural(  $string ) {
            $last = $string[strlen( $string ) - 1];
    
            if( $last == 'y' )
            {
                $cut = substr( $string, 0, -1 );
                //convert y to ies
                $plural = $cut . 'ies';
            }
            else if( $last == 's' )
            {
                $cut = substr( $string, 0, -1 );
                //convert y to ies
                $plural = $string . 's';
            }
            else
            {
                // just attach an s
                $plural = $string . 's';
            }
            
            return $plural;
        }
    

        public function str_text( $string ) {
            $string = str_replace( '_', ' ', $string );
            $string = ucwords( str_replace( '-', ' ', $string ) );
            return  $string;
        }
    

        public function str_keys( $string ) {
            $string = str_replace( ' ', '_', $string );
            $string = str_replace( '-', '_', $string );
            $string = strtolower( str_replace( '.', '_', $string ) );
            return $string;
        }
    

        public function str_slug( $string ) {
            $string = str_replace( ' ', '-', $string );
            $string = str_replace( '_', '-', $string );
            $string = str_replace( '/', '-', $string );
            $string = str_replace( '.', '-', $string );
            $string = strtolower( $string );
            return $string;
        }



        /*** ARRAY MANIPULATION */
        public function array_string( $data, $method ) {

            // convert key and array to string ( https://www.parthpatel.net/php-array-to-string/ ) 
            if ( $data !== null &&  $method !== null ) 
            {
                if ( $method === 'html-attr') 
                {
                    array_walk( $data, array( $this, 'walk_html_attr'));
                }
                $string = implode(' ', $data);
                return  $string;
            } 
        }


        // array_string sub method : html attribute
        private function walk_html_attr( &$value ,$key ) {

            if ( $value === false || empty( $value ) )
            {
                $value = null;
            }  
            else if ( $value === true )
            {
                $value = $key;
            }  
            else 
            {
                $value = "{$key}={$value}";
            }
        }
        


        /*** USER */
        public function check_caps( $caps )  // validate user capabilities
        {  

            $validate = [];

            foreach( $caps as $cap ) 
            {
                if ( current_user_can( $cap ) || empty(  $cap ) ) 
                {
                    array_push( $validate, true );
                }
                else
                {
                    array_push( $validate, false );
                }
            }

            if ( in_array( true, $validate )  ) 
            {
                return true;
            }
            else
            {
                return false;
            }
        }


        public function check_role( $role )  // check roles exist 
        {

            if( ! empty( $role ) ) 
            {
              return $GLOBALS['wp_roles']->is_role( $role );
            }
            return false;
        }


        public function get_roles()          // get current user roles
        {
            if( is_user_logged_in() ) 
            {
                $user = wp_get_current_user();
                $roles = ( array ) $user->roles;
                return $roles; // This returns an array, for return a single value use 'return $roles[0];'
            } 
            else 
            {
                return array();
            }
        }


        /**
         *  ACCESS VALIDATION
         *  
         *  @param array triger is initialize function
         *  @param array object
         *  @return array of unique 
         * 
         */


        function access_validator( $triger, $objects ) {

            $allowed_object =  array();

            foreach( $objects as $object ) {


                // validation data
                $unique = $object['cores']['unique'];  // field screen data


                /** level 1 - validate render using screen method */
                if ( function_exists( 'get_current_screen') ) {

                    $targets_screen = $object['access']['screen']; // field screen data
                    $current_screen = get_current_screen()->id;    // current screen id

                    if ( ! empty( $targets_screen ) && ( $current_screen !== null  && $targets_screen !== $current_screen ) ) {
                        
                        if ( productions === false ) 
                        {
                            $message = 'blocked at screen validation';
                            $this->add_notif($triger, 'access_validator', $unique,  $message  );
                        }
                        continue;
                    }
                }


                // level 2 - validate render using uri method
                $targets_links  = $object['access']['links'];  // field screen data
                $current_links  = $this->admin_uri() ;         // current screen id

                if ( ! empty( $targets_links ) && $current_links !== $targets_links ) {
                    
                    if ( productions === false ) 
                    {
                        $message = 'Action blocked at uri validation';
                        $this->add_notif($triger, 'access_validator', $unique,  $message  );
                    }
                    continue;
                }


                // level 3 - validate render using user capability method
                if ( function_exists( 'current_user_can') && ! empty( $object['access']['caps'] ) ) {
                    
                    $targets_caps   = $object['access']['caps'];
                    $current_caps   = current_user_can( $targets_caps );

                    if ( ! empty( $targets_caps ) && $current_caps === false ) {
                        
                        if ( productions === false ) 
                        {
                            $message = 'blocked at caps validation';
                            $this->add_notif( $triger, 'access_validator', $unique,  $message  );
                        }
                        continue;
                    }
                }


                // add allowed object 
                array_push( $allowed_object, $unique);
            }

            return  $allowed_object;
        }



        /*** DEVELOPER HELPER */

        // render developer hook and  callback function 
        public function callback( $module, $scope, $hook )         
        {
            do_action( $hook );
            
            if ( productions === false && devel_mode === true && ( current_user_can('manage_options') || current_user_can('developer')  ) ) 
            {
                $this->add_hook( $module, $scope, $hook );
            }
        }


        // add hook to developer helper context 
        public function add_hook( $module, $scope, $hook ) 
        {
            if ( productions === false && devel_mode === true && ( current_user_can('manage_options') || current_user_can('developer')  )  ) 
            {
                echo '<input type="hidden" class="devel-hooks" data-module="'.$module.'" data-scope="'. $scope .'" data-hook="'. $hook .'">'; 
            }
        }


        // add error to developer helper context
        public function add_notif( $module, $function, $unique, $message ) 
        {
            if ( productions === false && devel_mode === true && ( current_user_can('manage_options') || current_user_can('developer')  )  ) 
            {
                echo '<input type="hidden" class="devel-error" data-module="'.$module.'" data-function="'.$function.'" data-unique="'. $unique .'"  value="'. $message .'">'; 
            }
        }
    }
}