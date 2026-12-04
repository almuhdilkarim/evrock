<?php

/*** layout MODULE */
if ( ! class_exists( 'models' ) ) {

    class models extends assist{

        // master
        protected $data = array();

        // models
        protected $cores;
        protected $render;
        protected $section;
        protected $extras;


        public function create( $data = array() ) {

            if ( empty( $data ) === false &&  $data !== null  ) {
                foreach( $data as $model ) {
                    array_push( $this->data, $model);
                }
            }
            add_action('current_screen', array( $this, 'render' ) );
        }


        public function render() {

            $validate = $this->access_validator( $this->data );
            
            foreach( $this->data as $model ) {

                $assets = new assets;
                $this->cores   = $model['cores'];
                $this->render  = $model['render'];
                $this->section  = $model['section'];
                $this->extras  = $model['extras'];

                if ( in_array( $model['cores']['unique'], $validate ) && empty( $model['cores']['hook'] ) === false ) {
                    add_action( $model['cores']['hook'], array(  $this, 'method' ) );
                    $assets->register( $model['assets'] );
                }
                else if ( in_array( $model['cores']['unique'], $validate ) ) { 
                    // $this->method();
                    $assets->register( $model['assets'] );
                }
            }
        }


        public function method() {

          
            $unique = $this->str_slug( $this->cores['unique'] ); 
            $models = $this->render['model'] ; 
            $heading = [
                'model' => 'heading',
                'data'  => [
                    'layout' => 'default',          // value : default | minimize
                    'title' =>  $this->cores['label'],
                    'icons' =>  $this->cores['icon'],
                    'descs' =>  $this->cores['desc'],
                ],
            ];
            $callbacks = $this->str_keys( 'layout_'. $this->render['layout'] );
            $attribute = $this->array_string( $this->extras['attribute'], 'html-attr' );  

            // layout
            if (  $models === 'form' ) 
            {
                echo '<form id="'. $unique .'" class="form '. $this->str_slug( $unique ) .'"  '. $attribute .' >';
                    new render( $heading);
                    call_user_func( array( $this, $callbacks ),  ''  );
                echo '</form>';
            } 
            else if ( $models === 'block' ) 
            {
                echo '<div id="'. $unique .'" class="block '. $this->str_slug( $unique ) .'"  '. $attribute .'>';
                    new render( $heading);
                    call_user_func( array( $this, $callbacks ),  ''  );   
                echo '</div>';
            }
        } 
        

        /** LAYOUT */
        private function layout_full() {
            
            foreach ( $this->section as $section ) 
            {
                $callback =  'render_'.  $section['type'];
               // render section
               new render( $section['content'] );
            }
        }


        private function layout_step() {

            $unique   = $this->str_slug( $this->cores['unique'] );
            $sections  = $this->section;
            $head_sum = 1;
            $post_sum = 1;
            $total    = count($sections) ;
            $active   = '';
         
            echo '<div class="step-layout">';

                // heading
                echo '<ul class="heading step">';

                    foreach( $sections as $section ) {
                        $label  = $section['legend'];
                        $active = ( $head_sum === 1 ) ? 'active' : null;
                        echo '<li id="'. $unique .'-step-'.$head_sum.'" class="step-item '. $active .'">';
                            echo '<a href="#" class="tooltip" data-tooltip="'. $label .'">Step '. $head_sum .'</a>';
                        echo '</li>';
                        $head_sum++;;
                    }
                echo '</ul>';


                // section
                foreach( $sections as $section ) {

                    $class  = $this->str_slug( $section['title'] );
                    $active = ( $post_sum === 1 ) ? 'active' : null;
                    $callback =  'render_'.  $section['content']['model'];
                    

                    echo '<div id="'. $unique .'-tabs-'.$post_sum.'" class="step-content '. $active .'">';
                        
                        // render section
                        new render( $section['content'] );
     

                        // render navigation
                        $prev_tabs = $unique .'-tabs-'. ( $post_sum - 1 );
                        $next_step = $unique .'-step-'. ( $post_sum + 1 );
                        $next_tabs = $unique .'-tabs-'. ( $post_sum + 1 );
                        $prev_step = $unique .'-step-'. ( $post_sum - 1 );

                        if ( $post_sum === 1 ) 
                        {
                            echo '<div class="btn btn-action step-action" data-step="'.$next_step.'" data-tabs="'.$next_tabs.'"><i class="ti-angle-right"></i></div>';
                        }
                        if ( $post_sum > 1 &&  $post_sum < $total  ) 
                        {
                            echo '<div class="btn btn-action step-action" data-step="'.$prev_step.'" data-tabs="'.$prev_tabs.'"><i class="ti-angle-left"></i></div>';
                            echo '<div class="btn btn-action step-action" data-step="'.$next_step.'" data-tabs="'.$next_tabs.'"><i class="ti-angle-right"></i></div>';
                        }
                        if ( $post_sum ==  $total  ) 
                        {
                            echo '<div class="btn btn-action step-action" data-step="'.$prev_step.'" data-tabs="'.$prev_tabs.'"><i class="ti-angle-left"></i></div>';
                            echo '<button id="" class="btn btn-primary btn-lg">Submit <i class="ti-arrow-right"></i></button>';
                        }

                        // add step
                        $post_sum++;

                    echo '</div>';
                }
            echo '</div>';
        }


        private function layout_head_nav() {
            
        }

        private function layout_left_nav() {
            
        }

        private function layout_right_nav() {
            
        }



    }

}
