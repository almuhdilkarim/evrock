<?php

/*** MENU MODULE */
if ( ! class_exists( 'menu' ) ) {

    class menu extends assist{

        // data
        protected $create;
        protected $change;
        protected $remove;


        public function create( $input = [] ){

            $this->create = $input;
            add_action('admin_menu', [$this, 'create_method']);
        
        }


        public function create_method(){

            $create = $this->create;

            // create method
            if ( ! empty( $create ) && $create !== null  ) {
                
                foreach( $create as $key => $rzdmenu ) {

                    $parent   = $rzdmenu['parent'] ?? null ;
                    $title    = $rzdmenu['title'];
                    $menu     = $rzdmenu['menu'];
                    $caps     = $rzdmenu['caps'] ?: 'manage_options';
                    $slug     = $rzdmenu['slug'] ?? null ;
                    $callback = $rzdmenu['callback'] ?? null ; 
                    $icon     = $rzdmenu['icon'] ?? 'dashicons-admin-post' ; 
                    $position = $rzdmenu['position'] ?? 10;   
                    
                    if ( $parent === null ) {
                        add_menu_page( $title, $menu , $caps ,  $slug , $callback,  $icon , $position );
                    } else {
                        add_submenu_page(  $parent, $title , $menu ,  $caps , $slug,  $callback , $position);
                    }
                }
            }
        }


        public function change( $input = [] ){

            $this->change = $input;
            add_action('admin_menu', [$this, 'change_method']);
        }


        public function change_method(){
            
            global $menu;
            global $submenu;
            $change = $this->change;


            // var_dump($submenu);
            // main menu method
            foreach( $change as $title => $replacer ) {
                
                if ( $replacer['parent'] === null || empty($replacer['parent']) ) 
                {
                    foreach ( $menu as $key => $item ) {
                    
                        if ( $replacer['id'] === $item[0] ) {
    
                            if ( ! empty ( $replacer['title'] )  ) {
                                $menu[$key][0] = $replacer['title'] ;
                            }
                            if ( ! empty ( $replacer['caps'] )  ) {
                                $menu[$key][1] = $replacer['caps'] ;
                            }
                            if ( ! empty ( $replacer['slug'] )  ) {
                                $menu[$key][2] = $replacer['slug'] ;
                            }
                            if ( ! empty ( $replacer['icon'] )  ) {
                                $menu[$key][6] = $replacer['icon'] ;
                            }
                        }
                    }
                }
                else
                {
                    foreach ( $submenu as $parents => $items ) {

                        foreach( $items as $keys => $item ) {

                            if ( $replacer['id'] === $item[0] ) {

                                if ( ! empty ( $replacer['title'] )  ) {
                                    $submenu[$parents][$keys][0] = $replacer['title'] ;
                                }
                                if ( ! empty ( $replacer['caps'] )  ) {
                                    $submenu[$parents][$keys][0] = $replacer['caps'] ;
                                }
                                if ( ! empty ( $replacer['slug'] )  ) {
                                    $submenu[$parents][$keys][0] = $replacer['slug'] ;
                                }
                                if ( ! empty ( $replacer['icon'] )  ) {
                                    $submenu[$parents][$keys][0] = $replacer['icon'] ;
                                }
                            }
                        }
                    }
                }
            }
        }


        public function remove( $input = [] ){
            
            $this->remove = $input;
            add_action('admin_menu', [$this, 'remove_method']);
           
        }

        
        public function remove_method(){
         
            $remove = $this->remove;

            foreach ( $remove as $parent => $menus ) 
            {
                if ( $parent == 'main' ) 
                {
                    foreach ( $menus as $menu ) 
                    {
                        remove_menu_page( $menu );
                    }
                }
                else
                {
                    foreach ( $menus as $ancient => $menu ) 
                    {
                        remove_submenu_page( $ancient, $menu );
                    } 
                }
            }
        }
    }
}