<?php


/***  ROLES AND CAPABILITIES  */
if ( ! class_exists( 'access' ) )
{
    class access extends assist{

        
        protected $model;


        public function set( $data = [] )
        {
            $this->model = $data;
            $this->method();
        }


        private function method()
        {
            // start operation
            switch ( $this->model['action'] ) 
            {
                case 'invoke':
                    $this->invoke();
                    break;
                case 'revoke':
                    $this->revoke();
                    break;
                case 'rm_role':
                    $this->delete_role();
                    break;
                case 'add_role':
                    $this->create_role();
                    break;
                case 'ed_role':
                    $this->edit_role();
                    break;
                case 'rm_caps':
                    $this->delete_caps();
                    break;
                case 'add_caps':
                    $this->create_caps();
                    break;
                case 'invoke_post':
                    $this->invoke_post();
                    break;
                case 'revoke_post':
                    $this->revoke_post();
                    break;
                case 'invoke_tax':
                    $this->invoke_tax();
                    break;
                case 'revoke_tax':
                    $this->revoke_tax();
                    break;
                default:
                    return false;
            }
        }

        private function invoke()
        {
            // data preparation
            $roles = $this->model['role'];
            $caps  = $this->model['caps'] ;

            foreach ( $roles as $role )
            {
                $current_role = get_role( $this->str_slug( $role ) );

                foreach ( $caps as $cap )
                {
                    $current_role->add_cap( $this->str_slug( $cap ) );
                }
            }
        }

        private function revoke()
        {
            // data preparation
            $roles = $this->model['role'];
            $caps  = $this->model['caps'] ;

            foreach ( $roles as $role )
            {
                $current_role = get_role( $role );
               
                foreach ( $caps as $cap )
                {
                    $current_role->remove_cap( $cap );
                }
            }
        }

        private function delete_role()
        {

            // data preparation
            $roles  = $this->str_slug( $this->model['role'] );

            foreach ( $roles as $role )
            {
                $role_slugs = get_role( $role );
               
                remove_role( $role_slugs );
                
            }
        }

        private function create_role()
        {
            // data preparation
            $roles = $this->model['role'];
            $caps  = $this->model['caps'];

            foreach ( $roles as $role )
            {
                $role_slugs = $this->str_slug( $role );
                $roles = get_role( $role_slugs );

                if ( empty( $roles ) )
                {
                    $role_title = to_text( $role_slugs );
                    add_role( $role_slugs , $role_title, $caps );
                }
            }
        }

        private function edit_role()
        {
            // data preparation
            $roles  = $this->model['role'];

            foreach ( $roles as $role )
            {
                $role_slugs = get_role( $role );
                $role_title = to_text(  $role_slugs );
                $role_caps  = $role_slugs->capabilities;

                // remove role fisrt
                remove_role($role_slugs );

                // add new role with same capability
                add_role( $role_slugs , $role_title , $role_caps);
            }
        }

        private function delete_caps()
        {
            // data preparation
            $caps = $this->str_slug( $this->model['caps'] );

            global $wp_roles;
            foreach ( array_keys( $wp_roles->roles ) as $role ) 
            {
                foreach ( $caps as $cap )
                {
                    $wp_roles->remove_cap($role, $cap );
                }
            }
        }

        private function create_caps()
        {
            // data preparation
            $roles = $this->str_slug( $this->model['role'] );
            $caps  = $this->str_slug( $this->model['caps'] );

            foreach ( $roles as $role )
            {
                $current_role = get_role( $role );

                foreach ( $caps as $cap )
                {
                    $current_role->add_cap( $cap );
                }
            }
        }

        private function invoke_post()
        {
            // data preparation
            
            $roles  = $this->model['role'] ;
            $types  = $this->model['post'] ;  // post type data

            foreach ( $roles as $role )
            {

                $current_role = get_role(  $this->str_slug ( $role ) );
                    
                $single = $this->str_keys( $types );
                $plural = $this->str_plural($single);

                $current_role->add_cap( "edit_{$plural}" ); 
                $current_role->add_cap( "edit_{$plural}" ); 
                $current_role->add_cap( "edit_others_{$plural}" ); 
                $current_role->add_cap( "publish_{$plural}" ); 
                $current_role->add_cap( "read_{$plural}" ); 
                $current_role->add_cap( "read_private_{$plural}" ); 
                $current_role->add_cap( "delete_{$plural}" ); 
                $current_role->add_cap( "delete_{$plural}" );
                $current_role->add_cap( "delete_private_{$plural}" );
                $current_role->add_cap( "delete_others_{$plural}" );
                $current_role->add_cap( "edit_published_{$plural}" );
                $current_role->add_cap( "edit_private_{$plural}" );
                $current_role->add_cap( "delete_published_{$plural}" );

            }
        }

        private function revoke_post()
        {
            // data preparation
            $roles  = $this->model['role'] ;
            $types  = $this->model['post'] ;  // post type data

            foreach ( $roles as $role )
            {

                $current_role = get_role( $this->str_slug( $role ) );


                $single = $this->str_keys( $types );
                $plural = $this->str_plural($single);

                $current_role->remove_cap( "edit_{$plural}" ); 
                $current_role->remove_cap( "edit_{$plural}" ); 
                $current_role->remove_cap( "edit_others_{$plural}" ); 
                $current_role->remove_cap( "publish_{$plural}" ); 
                $current_role->remove_cap( "read_{$plural}" ); 
                $current_role->remove_cap( "read_private_{$plural}" ); 
                $current_role->remove_cap( "delete_{$plural}" ); 
                $current_role->remove_cap( "delete_{$plural}" );
                $current_role->remove_cap( "delete_private_{$plural}" );
                $current_role->remove_cap( "delete_others_{$plural}" );
                $current_role->remove_cap( "edit_published_{$plural}" );
                $current_role->remove_cap( "edit_private_{$plural}" );
                $current_role->remove_cap( "delete_published_{$plural}" );
            }
        }

        private function invoke_tax()
        {
            // data preparation
            $roles = $this->model['role'];
            $taxos = $this->model['taxo'];  // taxonomy slug

            foreach ( $roles as $role )
            {
                if ( $this->role_exists( $this->str_slug( $role ) ) ) 
                {
                    $current_role = get_role( $this->str_slug( $role ) );

                    foreach ( $taxos as $taxo )
                    {
                        $slugs  = $this->str_plural( $this->str_slug( $taxo ) );
        
                        $current_role->add_cap( 'manage_'. $slugs );
                        $current_role->add_cap( 'edit_'. $slugs);
                        $current_role->add_cap( 'delete'. $slugs);
                        $current_role->add_cap( 'assign_'. $slugs );
                    }
                }
            }
        }

        private function revoke_tax()
        {
            // data preparation

            $roles = $this->model['role'];
            $taxos = $this->model['taxo'];  // taxonomy name

            foreach ( $roles as $role )
            {
                if ( $this->role_exists(  $this->str_slug( $role ) ) ) 
                {
                    $current_role = get_role( $this->str_slug( $role ) );

                    foreach ( $taxos as $taxo )
                    {
                        $slugs  = $this->str_plural( $this->str_slug( $taxo ) );
        
                        $current_role->remove_cap( 'manage_'. $slugs );
                        $current_role->remove_cap( 'edit_'. $slugs );
                        $current_role->remove_cap( 'delete'. $slugs );
                        $current_role->remove_cap( 'assign_'. $slugs );
                    }
                }
            }
        }
    }
}