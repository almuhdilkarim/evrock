<?php




/*** AJAXS MODULE */
if ( ! class_exists( 'ajaxs' ) ) {

    class ajaxs extends assistant{

        // data
        protected $ajax_data; 
        protected $caps_post = [];
        protected $caps_taxo = [];
        protected $caps_user = []; 

        // object data
        protected $values;
        protected $method;
        protected $reader;
        protected $queries;
      
   

        // module
        protected $set;


        public function __construct() {

            if( ! isset( $_SESSION['ajax_contstruct'] ) ) {
                $_SESSION['ajax_contstruct'] = 1;
                
                // global variable
               
                


            }
        }


        // data
        public function field( $fields ) {

            $this->ajax_data = $fields;
            
            // ajax check dependencies
            $modul  = [ 'user', 'post', 'taxo', 'upload' ];             // module with ajax dependencies
            $loads  = false;
            
          
           // prepare ajax data
            foreach( $fields as $field )                               
            {
                // check ajax dependencies
                if ( in_array( $field['type'], $modul ) && $loads === false  )
                {
                    add_action( 'wp_ajax_ajaxer', [$this, 'ajaxer' ] );
                    add_action( 'admin_enqueue_scripts', [$this, 'asset' ] );
                    $loads = true;
                }

                // prepare field post ajax capabilities
                if ( $field['type'] === 'post' ) 
                {
                    array_push( $this->caps_post, $field['caps'] );
                }

                // prepare field taxo ajax capabilities
                if ( $field['type'] === 'taxo' )
                {
                    array_push( $this->caps_taxo, $field['caps'] );
                }

                // prepare field user ajax capabilities
                if ( $field['type'] === 'user' ) 
                {
                    array_push( $this->caps_user, $field['caps'] );
                }
            }
        }


        public function asset() {

            //  init ajax variable
            wp_localize_script( 'rozard-core', 'rozard', array(
                'url'     => admin_url('admin-ajax.php'),
                'method'  => 'ajaxer',
                'nonce'   => wp_create_nonce('rozard-ajax-nonce'),
            ));
        }


        public function ajaxer() {

            // check nonce 
            if ( ! wp_verify_nonce( $_POST['nonce'], 'rozard-ajax-nonce' ) ) 
            {
                echo json_encode( 'error-validity' );
                die();
            }


            if ( isset( $_POST ) ) { 

                // init request mode
                $mode = $_POST['mode'];


                // extract request data 
                $extract = $_POST['request'];
                $rebase  = base64_decode( $extract );
                $data    = json_decode(stripslashes( $rebase ), true);


                // extract object data 
                $types   =  $data['type'];
                $keyword =  $data['value'] ; 

                
                // extract reader data
                $this->reader =  $data['reader'] ;


                // extract query data
                if ( $mode == 'secure' )    // secured data method
                {
                    $decrypt = $this->decrypt_secure( $data['query'] );
                    $queries = json_decode(stripslashes( $decrypt ), true);
                }
                else if ( $mode == 'plain' ) // plain data method
                {
                    $queries = $data['query'] ;
                    // echo json_encode( $queries);
                }


                // define format method 
                if ( $types === 'user' ) 
                {
                    $this->user( $keyword );
                } 
                else if ( $types  === 'post' ) 
                {
                   
                    $this->post( $queries, $keyword );
                } 
                else if ( $types  === 'taxo' ) 
                {
                    $this->taxo( $queries, $keyword );
                } 
                else 
                {
                    echo json_encode(' Empty or undefined ajax method.');
                }
            }

            die();
        }




        private function user( $value ) {

            // capability validation
            if ( $this->check_capabilities( $this->caps_taxo ) === false )
            {
                echo json_encode('Error : Your need higher level capabilities for access this data.');
                die;
            }
           
           
            // user handler method
            $users  = get_users( array( 'fields' => array( 'ID', 'display_name', 'user_login', 'user_nicename', 'user_email' ) ) );
            $result = array();

            foreach( $users as $user ) {

                $target_0 = strtolower( sanitize_key( $value ) );
                $params_1 = strtolower($user->user_login);
                $params_2 = strtolower($user->display_name);
               
                if ( str_contains( $params_1 , $target_0) || str_contains( $params_2 , $target_0) ) { 

                    // get user data
                    $avatar  = get_avatar_url( $user->id );
                    $userkey = $user;
                   
                    // craft user object
                    $user_objects = [ $avatar, $userkey ];

                    // register user object to result array
                    array_push( $result, $user_objects );
                }
            }

            if ( ! empty( $result ) )             // return result
            {
                echo json_encode( $result );
            } 
            else 
            {
                echo json_encode( 'empty-result' );
            }
        }


        private function taxo( $query, $value ) {

            // capability validation
            if ( $this->check_capabilities( $this->caps_taxo ) === false ) 
            {
                echo json_encode('Error : Your need higher level capabilities for access this data.');
                die;
            }


            // term handler method
            $terms  = get_terms($query);
            $result = [];

            foreach( $terms as $term ) 
            {
                $target_0 = strtolower( sanitize_title( $value ) );
                $params_1 = strtolower($term->name);
                $params_2 = strtolower($term->slug);
               
                if ( str_contains( $params_1 , $target_0) || str_contains( $params_2 , $target_0)  ) { 

                    $terms = [
                        $term_ids  = $term->term_id,
                        $term_name = $term->name,
                        $term_meta = $term->meta,
                    ];

                    array_push( $result,  $terms ); 
                }
            }

            // return result
            if ( ! empty( $result ) ) 
            {
                echo json_encode( $result );
            } 
            else 
            {
                echo json_encode( 'empty-result' );
            }
        }


        private function post( $query, $value ) {

            // capability validation
            if ( $this->check_capabilities( $this->caps_taxo ) === false ) 
            {
                echo json_encode('Error : Your need higher level capabilities for access this data.');
                die;
            }

            // post handler method
            $result = [];

            if ( ! empty( $query['taxname'] )  ) 
            {
                $models = [
                    'post_type' => $query['post_type'],
                    'posts_per_page' => $query['posts_per_page'],
                    'tax_query' => array(
                        array(
                            'taxonomy'  => $query['taxname'],
                            'field'     => $query['taxmeta'],
                            'terms'     => $query['taxterm'],
                        ),
                    ),
                ];
            }
            else
            {
                $models = $query;
            }

            // start querying post
            query_posts( $models );
           
            if( have_posts() ) : while( have_posts() ): the_post();
               
                // post object
                $postid  = get_the_ID();
                $title   = get_the_title( $postid );
                $metas   = get_post_meta( $postid );
                $format  = get_post_type( $postid );
                $create  = get_the_time('Y-m-d', $postid); 
                $restore = htmlspecialchars_decode( wp_nonce_url( 'post.php?post='. $postid .'&action=untrash', "untrash-post_$postid" ));
                $trashs  = htmlspecialchars_decode( get_delete_post_link( $postid ) );
                $delete  = htmlspecialchars_decode( get_delete_post_link( $postid, '', true ) );

                // reader data
                if ( empty( $this->reader ) ) 
                {
                    $preview  = get_the_post_thumbnail_url( $postid );
                } 
                else
                {
                    $preview  = get_post_meta( $postid, $this->reader , true );
                }

                // author data 
                $authid  = get_post_field( 'post_author', $postid );
                $author  = get_the_author_meta( 'display_name', $authid );

                // search param
                $target_0 = strtolower( $value );
                $params_1 = strtolower( $title );
                $params_2 = strtolower( $metas );

                if ( $value !== null  ) 
                {
                    if ( str_contains( $params_1 , $target_0) || str_contains( $params_2 , $target_0) ) 
                    {
                        $post = [ $postid, $preview, $title, $author, $format,  $create, $metas,  $trashs, $delete, $restore  ];
                        array_push( $result, $post ); 
                    }
                }
                else
                {
                    $post = [ $postid, $preview, $title, $author, $format, $create, $metas, $trashs, $delete, $restore ];
                    array_push( $result, $post ); 
                }

            endwhile; endif;

            // return result
            if ( ! empty($result) ) 
            {
                echo json_encode( $result );
            } 
            else 
            {
                echo json_encode( 'not-found' );
            }
        }


        // database
        public function database() {

            if ( isset( $_POST ) ) { 

                // global variable
                global $wpdb;

                // database data
                $method = $_POST['method'];
                $table  = $_POST['table'];
                $query  = $_POST['query'];
                $where  = $_POST['where'];
                $extra  = $_POST['extra'];

                // database method
                if ( $method === 'read' && ! empty( $query ) ) 
                {
                    $actions = $wpdb->get_results( $query );
                    $this->db_result( $actions );
                }
                else if ( $method === 'delete' && ! empty( $table ) && ! empty( $query ) ) 
                {
                    $actions = $wpdb->delete( $table, $query );
                    $this->db_result( $actions );
                }
                else if ( $method === 'update' && ! empty( $table ) && ! empty( $query ) && ! empty( $where ) ) 
                {
                    $actions = $wpdb->update( $table, $query, $where );
                    $this->db_result( $actions );
                }
                else if ( $method === 'insert'  && ! empty( $table ) && ! empty( $query ) ) 
                {
                    $actions = $wpdb->insert( $table, $query );
                    $this->db_result( $actions);
                }
                else
                {
                    echo json_encode('Undefined variable error or unknown database method.');
                }
            }
            die();
        }

        private function result( $actions ) {

            if ( $actions === null ) 
            {
                $result = 'empty';
            }
            else
            {
                $result = $actions;
            }

            echo json_encode( $result );
        }
    }
}



/*** FIELD MODULE */
if ( ! class_exists( 'field' ) ) {

    class field extends assistant{

        public function create( $fields ) {

            foreach( $fields as $key => $field ) {

                // general - capability
                $keys    = $field['keys']; 
                $caps    = $field['caps']; 
                $type    = $field['type'];

                // check field capabilities
                if ( ! empty( $caps) && $caps !== null  && current_user_can( $caps ) && !empty( $type ) && !empty( $keys )  )  
                {
                    $this->mode( $field );

                }
                else if ( empty( $caps ) && !empty( $type ) && !empty( $keys )  )
                {
                    $this->mode( $field );
                }
                else
                {
                    if ( empty( $keys ) ) 
                    {
                        $this->error(' Field keys its required and value null at <b>'. esc_attr( $keys ).'</b> id ');
                        return false;
                    }
                    else if ( empty( $type ) ) 
                    {
                        $this->error(' Field type keys its required and value null at <b>'. esc_attr( $keys ).'</b> id ');
                        return false;
                    }
                    $this->error(' Field type keys its required and value null at <b>'. esc_attr( $keys ).'</b> id ');
                }
            }
        }


        private function mode( $field ) {

            //  field id *required
            if ( ! empty( $field[ 'keys' ] ) )   // check field id *required
            {
                $id  = sanitize_html_class( $field[ 'keys' ] )   ; 
            }
            else
            {
                $this->error(' Data keys on field id  <b>'. esc_attr( $field[ 'keys' ]).'</b> is empty');
                return false;
            }

            // field type
            $type = $field['type'];  

            // field label
            $label =  sanitize_text_field( $field['label'] ?: null  ); 
            
            // field description
            $description = sanitize_text_field( $field['desc'] );  

            // field error
            $error = sanitize_text_field( $field['error'] ); 

            // render using table layout or block layout
            if (  $field['table'] == true ) 
            {
                echo '<tr id="rozard-'. esc_attr( $id ) .'" class="field '. esc_attr( $type ) .'">';
                    echo '<th scope="row">';
                        echo '<label for="'. esc_attr( $id ) .'">';

                            if (  $label !== null ) 
                            {
                                echo esc_html( $label ) ;
                            }

                        echo '</label>';
                    echo '</th>';
                    echo '<td>';

                        $this->render( $field );

                        if (  $description !== null ) 
                        {
                            echo '<p class="description">'. esc_html( $description ) .'</p>';
                        }

                        if (  $error !== null ) 
                        {
                            echo '<p class="error">'. esc_html( $error ) .'</p>';
                        }

                    echo '</td>';
                echo '</tr>';
            }
            else if ( $field['table'] == false )
            {
                echo '<div id="rozard-'. esc_attr( $id ) .'" class="field '. esc_attr( $type ) .'">';
                    echo '<label for="'. esc_attr( $id ) .'">'.esc_html( $label ).'</label>';
                    
                    $this->render( $field );

                    echo '<div class="info">';

                        if (  $description !== null ) 
                        {
                            echo '<p class="description">'. esc_html( $description ) .'</p>';
                        }
                        
                        if (  $error !== null ) 
                        {
                            echo '<p class="error">'. esc_html( $error ) .'</p>';
                        }

                    echo '</div>';
                echo '</div>';
            }
            else
            {
                $this->error('Data table on field id '. esc_attr( $id ).' is empty');
            }
        }


        private function render( $field ) {

            // all - field id *required
            $id  = sanitize_html_class( $field[ 'keys' ]  )  ; 

            // all - field type
            $type = esc_attr( $field['type'] );  

            // all - field value
            $value = $field['value'] ?? null ;  
           
            // all - field attribute
            $attribute  = $field ['attr'] ?: null ;  

            // single - field before
            $before  =  $field ['before'] ?? null;

            // single - field after
            $after  =  $field ['after'] ?? null ;

            // multiple - field option array
            $option =  $field['option'] ?? null ;

            // field groups
            $native_type = ['text' , 'password', 'date', 'email', 'hidden', 'search', 'number', 'week', 'url', 'tel', 'time', 'range', 'month', 'datetime-local', 'color', 'file' ];
            $extend_type = ['radio', 'checkbox', 'select', 'upload', 'user', 'taxo', 'post', 'textarea'];


            // filed model filter
            if ( in_array( $type , $native_type ) ) 
            {
                $this->native( $id,  $type, $value,  $attribute, $before , $after  );
            }
            else if  ( in_array( $type , $extend_type ) )
            {
                $this->extend(  $id,  $type, $value,  $option,  $attribute );
            }
            else
            {
                if ( developer_mode === true )
                {
                    $this->error(' Field type on <b>'. esc_attr( $id ).'<b> width field id/keys '. esc_attr( $id ).' is undefined');
                }
            }
        }

        
        private function native( $id,  $type, $value,  $attribute, $before, $after  ) {

            $attribute  = $this->array_walkers( $attribute );  

            // default value method
            if ( $type === 'color' && ( empty( $value ) ||  $value === null  ) )
            {
                $value = '#000000';
            }
            else if ( $type === 'date' && ( empty( $value ) ||  $value === null  )  )
            {
                $value = current_time('Y-m-d');
            }
            else if ( $type === 'datetime-local' && ( empty( $value ) ||  $value === null  ) )
            {
                $date = current_time('Y-m-d');
                $time = current_time('h:m:s');
                $value = $date.'T'.$time;
            }
            else if ( $type === 'month' && ( empty( $value ) ||  $value === null  ) )
            {
                $value = current_time('Y-m');
            }
            else if ( $type === 'week' && ( empty( $value ) ||  $value === null  ) )
            {
                $date  = current_time('Y-m-d');
                $week  = date('W', strtotime($date));
                $value = current_time('Y').'-W'.$week;
            }
            else if ( $type === 'time' && ( empty( $value ) ||  $value === null  ) )
            {
                $value = current_time('h:m:s');
            }
            else
            {
                $value = esc_attr(  $value );
            }

            // render single value
            echo '<fieldset class="combine">';

                // render before field element
                if ( ! empty( $before ) ) 
                {
                    echo '<div class="extra before">'. esc_html( $before ).'</div>';
                }
                
                echo '<input type="'. esc_attr( $type ).'" id="'. esc_attr( $id ).'" name="'. esc_attr( $id ).'"  value="'. $value .'" '.$attribute.'/>';
               
                // for search field
                if ( $type === 'search' ) 
                {
                    echo '<div class="button action" id="search-'. esc_attr( $id ).'" name="search-'. esc_attr( $id ).'">Search</div>';
                }
                
                // render after field element
                if ( ! empty( $after ) ) 
                {
                    echo '<div class="extra after">'. esc_html( $after ).'</div>';
                }

            echo '</fieldset>';
        }


        private function extend( $id,  $type, $value,  $option,  $attribute ) {

            $render_attr  = $this->array_walkers( $attribute ); 

            if ( $type === 'checkbox' ) 
            {
                echo '<fieldset class="block">';
                    echo '<input type="checkbox" id="'. esc_attr( $id ) .'" name="'. esc_attr( $id ) .'" value="'. esc_attr( $this->str_slug(  $id ) ) .'" '. checked( $value, $id , false ) .'>';
                echo '</fieldset>';
            }
            else if ( $type === 'radio' ) 
            {
                foreach( $option as $key => $title ) 
                {
                    echo '<fieldset class="block">';
                        echo '<input type="radio" id="'. esc_attr( $key ) .'" name="'. esc_attr( $id ) .'" value="'. esc_attr( $key ) .'" '. checked( $key, $value, false ) .'>';
                        echo '<label for="'. esc_attr( $key ) .'"> '. esc_attr( $title ) .'</label><br>';
                    echo '</fieldset>';
                }
            }
            else if ( $type === 'select'  ) 
            {
                echo '<select id="'. esc_attr( $id ) .'" name="'. esc_attr( $id ) .'"  class="action" '.$render_attr.'  >';

                    foreach( $option as $key => $title ) 
                    {
                        echo ' <option value="'. esc_attr( $key ) .'" '. selected( esc_attr( $key ) , esc_attr( $value ), false ) .'>'.esc_html( sanitize_html_class( $title ) ).'</option>';
                    }
                
                echo '</select>';
            }
            else if ( $type === 'post' || $type === 'taxo' || $type === 'user' &&  ! empty( $attribute ) ) 
            {
                $place  = esc_attr( $attribute['placeholder'] );
                $model  = esc_attr( $attribute['data-model'] ) ;
                $query  = $this->encrypt_secure( json_encode( $option ) );
                $multi  = [];

                echo '<fieldset class="block">';

                    if ( $model === 'multiple' ) 
                    {
                        // render chips
                        echo '<div class="ballon">';
                            echo '<div class="choosen">';

                            if ( ! empty( $value ) ) 
                            {
                                $items = explode( ',' , $value );
                                foreach( $items as $id ) 
                                {
                                    if ( $type === 'post' ) 
                                    {
                                        $post  = get_post( $id );
                                        $title = $post->post_title;
                                    }
                                    else if ( $type === 'taxo' )
                                    {
                                        $taxo  = get_term( $id );
                                        $title =  $taxo->name;
                                    }
                                    else if ( $type === 'user' )
                                    {
                                        $user  = get_user_by('id', $id);
                                        $title = $user->display_name;
                                    }
                                    echo '
                                    <div class="chip" style="">
                                        <p class="bulp">t</p><p class="title">'. $title .'</p>
                                        <a class="btn btn-clear" data-id="'. $id .'" aria-label="Close" role="button">
                                        </a>
                                    </div>';
                                }
                            }

                            echo '</div>';
                        echo '</div>';

                        // display value
                        $display_value = '';
                    } 
                    else 
                    {
                        // display value

                        $display_value = '';
                       
                        if ( $type === 'post' &&  ! empty( $value )  ) 
                        {
                            $post  = get_post( $value );
                            $display_value = $post->post_title;
                        }
                        else if ( $type === 'taxo' &&  ! empty( $value )  )
                        {
                            $taxo  = get_term( $value );
                            $display_value =  $taxo->name;
                        }
                        else if ( $type === 'user' &&  ! empty( $value ) )
                        {
                            $user  = get_user_by('id', $value);
                            $display_value = $user->display_name;
                        }
                    }

                    echo '<div class="combine">';
                        echo '<input type="hidden" name="'. esc_attr( $id ) .'" id="'. esc_attr( $id ) .'" class="value" value="'. esc_attr( $value )  .'"  readonly/>';
                        echo '<input type="text" id="action" class="action" placeholder="'.  $place .'"  value="'. esc_attr( $display_value )  .'"  readonly/>';
                    echo '</div>';
                    echo '<div class="select-list bg-gray hide">';
                        echo '<input type="search" class="searching" data-type="'. $type .'" data-model="'. $model .'" data-refs='. $query .' value="">';
                        echo '<ul class="result"></ul>';
                        echo '<ul class="default">';
                            if ( $type === 'post' ) 
                            {
                                query_posts( $option );

                                if( have_posts() ) : while( have_posts() ): the_post();
            
                                    echo ' <li class="selecting" data-model="'. $model .'" data-value="'. esc_attr( get_the_ID() ) .'" >'.esc_html( sanitize_html_class( get_the_title( get_the_ID() ) ) ).'</li>';
            
                                endwhile; endif;
                            }
                            else if ( $type === 'taxo' ) 
                            {
                                $terms = get_terms( $option );
                                foreach( $terms as $term ) 
                                {
                                    echo ' <li class="selecting" data-model="'. $model .'" data-value="'. esc_attr( $term->term_id ) .'">'.esc_html( sanitize_html_class(  $term->name ) ).'</li>';
                                }
                            }
                            else if ( $type === 'user' ) 
                            {
                                $users = get_users( array( 'fields' => array( 'ID', 'display_name',  ) ) );
                                foreach( $users as $user ) 
                                {
                                    echo ' <li class="selecting" data-model="'. $model .'" data-value="'. esc_attr( $user->id ) .'">'.esc_html( sanitize_html_class( $user->display_name ) ).'</li>';
                                }
                            }
                            echo '</ul>';
                        echo '<template id="select-template"><li class="selecting" data-model="'. $model .'" data-value=""></li></template>';
                    echo '</div>';

                echo '</fieldset>';
            }
            else if ( $type === 'upload' &&  ! empty( $attribute ) ) 
            {
                $action  = ( empty( $value ) ) ? 'Upload' : 'Change'; 
                $preview = ! empty( $value ) ?: 'hide' ;
                $nomedia = empty( $value ) ?: 'hide' ;

                echo '<fieldset class="block">';

                    echo '<div class="nomedia '.  $nomedia .'">
                            <div class="box-upload">
                                <span class="dashicons dashicons-format-aside"></span>
                                <div class="title">
                                    <p>Hei !</p>  
                                    <p class="title">This media is empty.</p>
                                </div>
                            </div>
                        </div> ';

                    // render preview
                    if ( $attribute['data-type'] === 'audio' )
                    {
                        echo '<audio class="preview '. $preview .'" width="320" height="240" src="'. esc_attr( $value ). '" controls controlsList="nodownload noremoteplayback noplaybackrate"></audio>';
                    }
                    else if ( $attribute['data-type'] === 'video' )
                    {
                        echo '<video class="preview '. $preview .'" width="320" height="240" src="'. esc_attr( $value ). '" controls controlsList="nodownload noremoteplayback noplaybackrate" disablePictureInPicture ></video>';
                    }
                    else if ( $attribute['data-type'] === 'image' )
                    {
                        echo '<img  class="preview '. $preview .'" width="320" height="240" src="'. esc_attr( $value ). '">';
                    }
                    else if ( $attribute['data-type'] === 'pdf' )
                    {
                        echo '<iframe class="preview '. $preview .'" width="180" height="240"  src="'. esc_attr( $value ). '"></iframe>';
                    }
                    else if ( $attribute['data-type'] === 'docx' )
                    {
                    echo '<div class="preview hide">
                            <div class="box-upload">
                                <span class="dashicons dashicons-format-aside"></span>
                                <h4 class="title"> Document Uploaded</h4>
                            </div>
                        </div> ';
                    }

                    // wp media load
                    wp_enqueue_media();
                
                    echo '<div class="control">';
                        echo '<input type="hidden" name="'. esc_attr( $id ) .'" id="'. esc_attr( $id ) .'" class="value" value="'. esc_url( $value ) .'" />';
                        echo '<input type="button" class="upload"  '. $render_attr .' value="'. $action .'">';
                        echo '<input type="button" class="remove '. $preview .'" value="remove">';
                    echo '</div>';

                echo '</fieldset>';
            }
            else if ( $type === 'textarea'  )
            {
                echo '<textarea type="'. esc_attr( $type ).'" id="'. esc_attr( $id ).'" name="'. esc_attr( $id ).'"  '.$render_attr.'>'. $value .'</textarea>';
            }
            else
            {
                if ( developer_mode === true )
                {
                    $this->error('Upload data-type attribute on filed '.esc_attr( $id ).' is empty.');
                }
            }
        }


        private function error( $message ) {

            $data = [ 
                'type'    => 'error',
                'caps'    => 'manage_options',
                'kill'    =>  false, 
                'urls'    => 'manage_options',
                'title'   => 'rozard Error ',
                'message' => $message 
            ];
            new notice( $data );
        }
    }
}



/*** POST MODULE */
if ( ! class_exists( 'post' ) ) {

    class post extends assistant{

        // data
        protected $create;
        protected $fields;
        protected $metabox;
       

        // method
        protected $ajaxs;
        protected $field;
        protected $auths;


        public function __construct() {
            $this->ajaxs = new ajaxs;
            $this->field = new field;
            $this->auths = new access;
        }


        /*** NEW POST TYPE*/
        public function create(  $input = [] ) {

            $this->create = $input;
            add_action('init', [$this, 'create_method' ], 99, 1);
        }

        public function create_method() {
            
            $data   = $this->create;
            $slugs  = $this->str_keys( $data['name'] );
			$single = sanitize_text_field( $data['name'] );
			$plural = $this->str_plural( $single );
			$single_prefix = $slugs;
			$plural_prefix = $this->str_keys( $slugs ) ;


            $labels = array(
				'name'                  => _x( $plural, 'rozard' ),
				'singular_name'         => _x( $single, 'rozard' ),
				'menu_name'             => _x( $single, 'rozard' ),
				'name_admin_bar'        => _x( $single, 'rozard' ),
				'add_new'               => __( 'Add New', 'rozard' ),
				'add_new_item'          => __( 'Add New'. $single, 'rozard' ),
				'new_item'              => __( 'New ' .$single, 'rozard' ),
				'edit_item'             => __( 'Edit '. $single, 'rozard' ),
				'view_item'             => __( 'View'. $single, 'rozard' ),
				'all_items'             => __(  $single, 'rozard' ),
				'search_items'          => __( 'Search '. $plural, 'rozard' ),
				'parent_item_colon'     => __( 'Parent '. $plural.':', 'rozard' ),
				'not_found'             => __( 'No '. $plural.' found.', 'rozard' ),
				'not_found_in_trash'    => __( 'No '. $plural.' found in Trash.', 'rozard' ),
				'featured_image'        => _x(  $single. ' Cover Image', 'rozard' ),
				'set_featured_image'    => _x( 'Set cover image', 'rozard' ),
				'remove_featured_image' => _x( 'Remove cover image', 'rozard' ),
				'use_featured_image'    => _x( 'Use as cover image', 'rozard' ),
				'archives'              => _x( $single. ' archives', 'rozard' ),
				'insert_into_item'      => _x( 'Insert into '. $single, 'rozard' ),
				'uploaded_to_this_item' => _x( 'Uploaded to this '.$single, 'rozard' ),
				'filter_items_list'     => _x( 'Filter '. $single .' list', 'rozard' ),
				'items_list_navigation' => _x( $plural. ' list navigation', 'rozard' ),
				'items_list'            => _x( $plural. ' list', 'rozard' ),
			);
		
			$args = array(
				'labels'             => $labels,
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => $data['menu_args'],
				'show_in_admin_bar'  => $data['admin_bar'],
				'query_var'          => true,
				'rewrite'            => array( 'slug' => $slugs ),
				'show_in_rest'       => $data['rest_api'] ?? false,
				'has_archive'        => true,
				'hierarchical'       => $data['hierarchy'],
				'menu_position'      => $data['position'], 
				'menu_icon'			 => $data['icons'] ?: 'dashicons-welcome-add-page',
				'supports'           => $data['supports'] ?? array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments'  ),
				'taxonomies'         => $data['taxonomy'],
				'capability_type'    => $plural_prefix,
                'map_meta_cap'       => true,
			);
		
            // register new for new custom post type
			register_post_type( $slugs , $args );


            $admin_role_set = get_role( 'administrator' )->capabilities;

            // var_dump( $admin_role_set );

            // assign roles and capabilities for new custom post type
            if ( ! empty( $this->create['add_roles'] ) || ! empty( $this->create['del_roles'] )  ) 
            {
                $this->create_access();
            }

            // create metabox for new custom post type
            if ( ! empty( $this->create['metabox'] ))
            {
                $this->create_metabox();
            }
        }

        private function create_access() {

            // data prepare
            $name = $this->str_keys( $this->create['name'] );
    

            // action filter
            if ( ! empty( $this->create['add_roles'] ) ) 
            {
                $invoke = [ 'action' => 'invoke_post', 'role' => $this->create['add_roles'], 'post' => $name  ];
                $this->auths->set( $invoke );
            } 

            if ( ! empty( $this->create['del_roles'] ) )  
            {
                $revoke = [ 'action' => 'revoke_post', 'role' => $this->create['del_roles'], 'post' => $name ];
                $this->auths->set( $revoke );
            }
        }

        public function create_metabox() {

            // data prepare
            $current_post_type = $this->str_keys( $this->create['name'] );
            $current_metabox   = $this->create['metabox'];

            foreach( $current_metabox as &$metabox ) 
            {
                array_push($metabox['post'], $current_post_type );
            }


            $this->metabox = $current_metabox ;

            // ajax init
            foreach( $this->metabox as $metabox ) 
            {
                $this->ajaxs->field( $metabox['fields'] );
            }


            add_action( 'admin_menu', [$this, 'metabox_new' ] );
            add_action( 'save_post', [ $this, 'metabox_save' ] ); 
        }


        /*** NEW METABOX */
        public function metabox( $input = [] ) {

            $this->metabox = $input;
            
            // ajax init
            foreach( $this->metabox as $metabox ) 
            {
                $this->ajaxs->field( $metabox['fields'] );
            }

            // metabox init
            $this->metabox_init();
        }

        public function metabox_init() {

            add_action( 'admin_menu', [$this, 'metabox_new' ] );
            add_action( 'save_post', [ $this, 'metabox_save' ] ); 
            
        }

        public function metabox_new() {

            if ( ! is_user_logged_in() ) {
                return false;
            }

            $metaboxes = $this->metabox;

            foreach ( $metaboxes as $metabox ) 
            {
                $unique   = sanitize_key( $metabox['id'] );             // metabox ID
                $title    = sanitize_text_field( $metabox['title'] );   // metabox title
                $post     = $metabox['post'];                           // metabox assigned post type
                $caps     = sanitize_key( $metabox['caps'] );           // metabox capabilities 
                $position = sanitize_key( $metabox['position'] );       // metabox position  (normal, side, advanced)
                $priority = sanitize_key( $metabox['priority'] );       // metabox priority (default, low, high, core)
 
                if ( ! empty(  $caps ) || $caps !== null && current_user_can( $caps  ) ) 
                {
                    add_meta_box( $unique, $title,  [ $this, 'metabox_edit'], $post, $position, $priority, $metabox['fields'] );
                }
                else
                {
                    add_meta_box( $unique, $title,  [ $this, 'metabox_edit'], $post, $position, $priority, $metabox['fields'] );
                }
            }
        }

        public function metabox_edit( $post, $field ) {
            
            if ( ! is_user_logged_in() ) {
                return false;
            }


            // metabox nonce declarations
            wp_nonce_field( basename( __FILE__ ), 'rozard_form_nonce' );


            // init and assign value for custom field 
            $fields = $field['args'];
            foreach ( $fields as &$field ) 
            {
                $post_meta =  get_post_meta( $post->ID, $field['keys'], true ) ?? null ;

                if ( $field['crypto'] === 'secure' && $post_meta !== null ) 
                {
                    $decrypted_meta = $this->decrypt_secure( $post_meta );
                    $field['value'] = $decrypted_meta;
                }
                else if ( $field['crypto'] === 'normal' && $post_meta !== null )
                {
                    $decrypted_meta = $this->decrypt_normal( $post_meta );
                    $field['value'] = $decrypted_meta;
                }
                else if ( $post_meta !== null )
                {
                    $field['value'] = $post_meta;
                }
            }


            // render field
            $this->field->create( $fields );
        }

        public function metabox_save( $post_id ){

            // nonce check
            if ( !isset( $_POST['rozard_form_nonce'] ) || !wp_verify_nonce( $_POST['rozard_form_nonce'], basename( __FILE__ ) ) ){
                return;
            }

            // return if autosave
            if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ){
                return;
            }


            // check user capabilities
            if ( ! is_user_logged_in() ){
                return;
            }


            // save metabox value
            $data = $this->metabox;
            foreach ( $data as $section ) 
            {
                foreach( $section['fields'] as $field ) 
                {
                    $post_meta = $this->sanitize_field( $field['type'], $_POST[ $field['keys'] ] );

                    if ( $field['crypto'] === 'secure'  && isset( $_POST[ $field['keys'] ] ) ) 
                    {
                        $encrypted_meta = $this->encrypt_secure( $post_meta );
                        update_post_meta( $post_id, $field['keys'], $encrypted_meta );
                    }
                    else if ( $field['crypto'] === 'normal' && isset( $_POST[ $field['keys'] ] ) ) 
                    {
                        $encrypted_meta = $this->encrypt_normal( $post_meta );
                        update_post_meta( $post_id, $field['keys'], $encrypted_meta );
                    }
                    else if ( isset( $_POST[ $field['keys'] ] ) )
                    {
                        update_post_meta( $post_id, $field['keys'], $post_meta );
                    }
                    else
                    {
                        delete_post_meta( $post_id, $field['keys'] );
                    }

                    // taxonomy field method
                    if ( $field['type'] === 'taxo'  ) 
                    {
                        $taxonomy_slug   = $field['option']['taxonomy'];
                        $get_term_object = wp_get_object_terms( $post_id, $taxonomy_slug , array( 'fields' => 'ids' ) );
                        
                        if ( isset( $_POST[ $field['keys'] ] ) ) 
                        {
                            wp_set_post_terms( $post_id, $_POST[ $field['keys'] ], $taxonomy_slug, false );
                        } 
                        else 
                        {
                            wp_remove_object_terms(  $post_id, $get_term_object, $taxonomy_slug );
                        }
                    }
                }
            }
        }
    }
}



/*** TAXONOMY MODULE*/
if ( ! class_exists( 'taxonomy' ) ){

    class taxonomy extends assistant{

        // data
        protected $create;
        protected $fields;

        // method
        protected $ajaxs;
        protected $field;
        protected $auths;


        public function __construct() {
            $this->ajaxs = new ajaxs;
            $this->field = new field;
            $this->auths = new access;
        }


        /*** NEW TAXONOMY*/
        public function create( $input = [] ) {
            $this->create = $input;
            add_action('init', [$this, 'create_method' ], 99, 1);
        }

        // create method
        public function create_method() {

            $data   = $this->create;
			$single = sanitize_text_field( $data['name'] ) ;
			$plural = $this->str_plural( $single );
			$slugs  = strtolower( sanitize_key( $data['name'] ) );
			$single_prefix = $slugs;
			$plural_prefix = strtolower( sanitize_key( $plural ) );

            $labels = array(
                'name'              => _x( $plural, 'taxonomy general name' ),
                'singular_name'     => _x( $single, 'taxonomy singular name' ),
                'search_items'      => __( 'Search '. $plural ),
                'all_items'         => __( 'All '. $plural ),
                'parent_item'       => __( 'Parent '. $single ),
                'parent_item_colon' => __( 'Parent '.  $single ),
                'edit_item'         => __( 'Edit '.  $single ),
                'update_item'       => __( 'Update '.  $single ),
                'add_new_item'      => __( 'Add New '.  $single ),
                'new_item_name'     => __( 'New '.  $single .' Name' ),
                'menu_name'         => __(  $single ),
            );
    
            $args = array(
                'hierarchical'      => $data['hierarchy'], // make it hierarchical (like categories)
                'labels'            => $labels,
                'show_ui'           => true,
                'show_admin_column' => $data['admin_col'],
                'show_in_menu'      => $data['menu_args'],
                'show_in_rest'      => $data['rest_api'],
                'query_var'         => true,
                'rewrite'           => [ 'slug' => $slugs ],
                'capabilities'      => array(
					'manage_terms'  => 'manage_'.$plural_prefix, 
					'edit_terms'    => 'edit_'.$plural_prefix, 
					'delete_terms'  => 'delete_'.$plural_prefix, 
				)
            );

            // assign taxonomy to post
            register_taxonomy( $slugs , $data['post'] , $args );


            // create default terms for new taxonomy
            if ( ! empty( $this->create['terms'] ))
            {
                $this->create_terms();
            }

            // assign roles and capabilities
            if ( ! empty( $this->create['add_roles'] ) || ! empty( $this->create['del_roles'] )  ) 
            {
                $this->create_access();
            }   
            
            // create custom field for new taxonomy
            if ( ! empty( $this->create['fields'] ))
            {
                $this->create_fields();
            }
        }

        // new taxonomy default term
        private function create_terms(){
            
            $taxos = strtolower( sanitize_key( $this->create['name'] ) );
            $terms = $this->create['terms'];

            foreach( $terms as $term ) {

                $term_slugs = $this->str_keys( $term );

                if ( ! term_exists( $term_slugs, $taxos ) ) 
                {
                    wp_insert_term( $term, $taxos, ['slug' => $term_slugs ] );
                }
            }
        }

        // new taxonomy custom field
        private function create_fields() {
    
            // data prepare
            $this->fields = $this->create['fields'];

            // ajax init
            $this->ajaxs->field( $this->create['fields']);

            // init field
            $name = strtolower( sanitize_key( $this->create['name'] ) );
            $this->field_init( $name );
        }

        // new taxonomy roles and capabilities
        private function create_access() 
        {
            // data prepare
			$name = strtolower( sanitize_key( $this->create['name'] ) );
    

            // action filter
            if ( ! empty( $this->create['add_roles'] ) ) 
            {
                $invoke = [ 'action' => 'invoke_tax', 'role' => $this->create['add_roles'], 'taxo' => [ $name ] ];
                $this->auths->set( $invoke );
            } 

            if ( ! empty( $this->create['del_roles'] ) )  
            {
                $revoke = [ 'action' => 'revoke_tax', 'role' => $this->create['del_roles'], 'taxo' => [ $name ] ];
                $this->auths->set( $revoke );
            }
        }


        /*** TAXONOMY CUSTOM FIELD */
        public function field( $input ) {

            // data prepare
            $name  =  $input['name'];
            $this->fields = $input['fields'];
        
            // ajax init
            $this->ajaxs->field( $this->fields );

            // init field
            $this->field_init( $name );
        }


        public function field_init( $name ) {

            $taxname = strtolower( sanitize_key( $name ) );;

            // field init
            add_action( $taxname  .'_add_form_fields', [ $this, 'field_add'], 10, 2 );
            add_action( $taxname  .'_edit_form_fields', [ $this, 'field_edit'], 10, 2 );
            add_action( 'created_'. $taxname  , [ $this, 'field_save' ] );
            add_action( 'edited_'. $taxname  , [ $this, 'field_save' ] );
        }


        public function field_add( $taxonomy ) {

            if ( ! is_user_logged_in() ) {
                return false;
            }

            // nonce declarations
            wp_nonce_field( basename( __FILE__ ), 'rozard_form_nonce' );

            // render field
            $this->field->create( $this->fields );

        }


        public function field_edit( $term, $taxonomy ) {

            if ( ! is_user_logged_in() ) {
                return false;
            }

            // declare fields
            $edit_field = $this->fields;

            // nonce declarations
            wp_nonce_field( basename( __FILE__ ), 'rozard_form_nonce' );

            // render field
            foreach ( $edit_field as $key => &$field ) 
            {
                $get_term_meta = get_term_meta( $term->term_id, $field['keys'], true  );

                if ( $field['crypto'] === 'secure' && ! empty( $field['value'] ) ) 
                {
                    $decrypted_meta = $this->decrypt_secure( $get_term_meta );
                    $field['value'] = $decrypted_meta;
                }
                else if ( $field['crypto'] === 'normal' && ! empty( $field['value'] ) )
                {
                    $decrypted_meta = $this->decrypt_normal( $get_term_meta );
                    $field['value'] = $decrypted_meta;
                }
                else
                {
                    $field['value'] = $get_term_meta;
                }
            
                // render field as table 
                $field['table'] = true; 
            }

            $this->field->create( $edit_field );
        }


        public function field_save( $term_id ) {

            if ( ! is_user_logged_in() ) {
                return false;
            }

            // declare fields
            $save_field = $this->fields;

            // nonce check
            if ( !isset( $_POST['rozard_form_nonce'] ) || !wp_verify_nonce( $_POST['rozard_form_nonce'], basename( __FILE__ ) ) ){
                return false;
            }

            foreach ( $save_field as $field ) 
            {
                $set_term_meta = $this->sanitize_field( $field['type'], $_POST[ $field['keys'] ] );

                if ( $field['crypto'] === 'secure' ) 
                {
                    $encrypted_meta = $this->encrypt_secure( $set_term_meta );
                    update_term_meta( $term_id, $field['keys'],  $encrypted_meta );
                }
                else if ( $field['crypto'] === 'normal' ) 
                {
                    $encrypted_meta = $this->encrypt_normal( $set_term_meta );
                    update_term_meta( $term_id, $field['keys'], $encrypted_meta );
                }
                else
                {
                    update_term_meta( $term_id, $field['keys'], $set_term_meta );
                }
            }
       }
    }
}



/*** FORM MODULE */
if ( ! class_exists( 'form' ) ) {

    class form extends assistant{

        // data
        protected $normal;
        protected $submit;

        // method
        protected $ajaxs;
        protected $field;
        protected $auths;
        

        public function __construct() {
            $this->ajaxs = new ajaxs;
            $this->field = new field;
        }


        /*** FORM : SUBMIT */
        public function create( $input = [] ){
            
            $this->submit = $input;

            $caps      = $input['caps'];
            $sections  = $input['sections'];

            // check ajax dependencies
            $this->ajax_depends( $sections );


            // init submit form
            if (  ! empty( $input['hook'] ) )  
            {
                add_action( $input['hook'], [ $this, 'render'] );
            } 
            else 
            {
                $this->render();
            }
        }


        public function render() {

            $data      =  $this->submit;
            $caps      =  $data['caps'] ?: null;
            $class     =  $this->str_slug( $data['name'] );
            $layout    =  $data['layout'];
            $buttons   =  $data['buttons'];
            $sections  =  $data['sections'];
            $attribute =  $this->array_walkers( $data['attr'] );
            
            // layout capabilities check
            if (  $caps !== null && ! current_user_can( $caps ) || ! is_user_logged_in() )   
            {
                return false;
            }
            else
            {
                echo '<form id="submit-'. $class .'" class="rozard-form submit '. $layout .'" method="post" '. $attribute .' >';
            
                    // layout method
                    $this->layout_init( $layout, $sections );

                    // render button 
                    foreach( $buttons as $button ) 
                    {
                        $icon   = $button['icon'];
                        $title  = esc_attr( $this->str_text( $button['title'] ) ) ;
                        $action = esc_attr( $this->str_slug( $button['action'] ) ) ;
                        $method = ( $button['action'] === 'fetching')  ?: 'fetching' ;
                        echo '<button type="submit" id="'. $action .'" data-method="'. $action .'" class="button button-primary '. $method .'" >';
                            echo '<i class="'. $icon .'"></i>';
                            echo '<span>'. $title .'</span>';
                        echo '</button>';
                    }

                echo '</form>';
            }
        }
        

        /*** FORM : DEFAULT */
        public function normal( $input = [] ) {


            $this->normal = $input;

            $caps      = $input['caps'];
            $sections  = $input['sections'];

            // check ajax dependencies
            $this->ajax_depends( $sections );


            // init submit form
            if (  ! empty( $input['hook'] ) )  
            {
                add_action( $input['hook'], [ $this, 'normal_render'] );
            } 
            else 
            {
                add_action( 'admin_menu' , [ $this, 'normal_render'] );
            }
                        
        }


        public function normal_render() {

            $data      =  $this->normal;
            $caps      =  $data['caps'] ?: null;
            $class     =  $this->str_slug( $data['name'] );
            $layout    =  $data['layout'];
            $buttons   =  $data['buttons'];
            $sections  =  $data['sections'];
            $attribute =  $this->array_walkers( $data['attr'] );


            // layout capabilities check
            if (  $caps !== null && ! current_user_can( $caps ) || ! is_user_logged_in() )
            {
               return false;
            }
            else
            {
                echo '<section id="default" class="rozard-form block '. $layout .'" '. $attribute .'>';
                
                    // layout method
                    $this->layout_init( $layout, $sections );

                    // render button 
                    foreach( $buttons as $button ) 
                    {
                        $icon   = $button['icon'];
                        $title  = esc_attr( $this->str_text( $button['title'] ) ) ;
                        $action = esc_attr( $this->str_slug( $button['action'] ) ) ;
                        echo '<button type="submit" id="'. $action .'" name="'. $action .'" class="button button-primary" >';
                            echo '<i class="'. $icon .'"></i>';
                            echo '<span>'. $title .'</span>';
                        echo '</button>';
                    }

                echo '</section>';
            }
        }


        /*** LAYOUT : METHOD */
        private function layout_init( $layout, $sections ) {

            if ( $layout === 'topnav' )
            {
                $this->heading_mode( $sections );
            } 
            else if ( $layout === 'sidenav' ) 
            {
                $this->sidebar_mode( $sections );
            } 
            else if ( $layout === 'normal' ) 
            {
                $this->normal_mode( $sections );
            } 
            else if ( $layout === 'fields' ) 
            {
                $this->fields_mode( $sections );
            }
            else
            {
                $this->single_mode( $sections );
            }
            
        }

        // heading layout
        private function heading_mode( $sections ) {

            echo '<asside class="asside">';
                echo '<ul class="tab tab-block">';

                foreach( $sections as $key => $section ) 
                {
                    $title =  esc_html( $this->str_text(  $section['title'] ) );
                    $slugs =  esc_attr( $this->str_slug( $key ) );
                    $icons =  esc_attr( $section['icon'] );
                    $caps  =  esc_attr( $section['caps'] );

                    // check capabilities
                    if ( ! empty( $caps ) && current_user_can( $caps ) ) {
                        return false;
                    }

                    echo '<li class="tab-item active" data-target="tab-'. $slugs .'">';
                        echo '<i class="'. $icons .'"></i>';
                        echo '<a href="#" class="badge" data-badge="9">';
                            echo $title;
                        echo '</a>';
                    echo '</li>';
                }

                echo '</ul>';
            echo '</asside>';
            echo '<div class="content">';

                foreach( $sections as $key => $section ) 
                {
                    $title =  esc_html( $this->str_text(  $section['title'] ) );
                    $desc  =  esc_html( $section['desc'] );
                    $slugs =  esc_attr( $this->str_slug( $key ) );
                    $icons =  esc_attr( $section['icon'] );
                    $caps  =  esc_attr( $section['caps'] );

                    // check capabilities
                    if ( ! empty( $caps ) && $caps !== null && current_user_can( $caps ) ) 
                    {
                        echo '<div id="tab-'. $slugs .'" class="tab-content">';
                            echo '<div class="heading">';
                                echo '<i class="'. $icons .'"></i>';
                                echo '<h3 class="title">'. $title .'</h3>';
                                echo '<p class="desc">'. $desc .'</h3>';
                            echo '</div>';
                            echo '<div class="fields">';
                                $this->field->create( $section[ 'fields' ] );
                            echo '</div>';
                        echo '</div>';
                    } 
                    else if ( empty( $caps ) || $caps === null ) 
                    {
                        echo '<div id="tab-'. $slugs .'" class="tab-content">';
                            echo '<div class="heading">';
                                echo '<i class="'. $icons .'"></i>';
                                echo '<h3 class="title">'. $title .'</h3>';
                                echo '<p class="desc">'. $desc .'</h3>';
                            echo '</div>';
                            echo '<div class="fields">';
                                $this->field->create( $section[ 'fields' ] );
                            echo '</div>';
                        echo '</div>';
                    }
                }
            echo '</div>';
        }

        // sidebar layout
        private function sidebar_mode( $sections ) {


            echo '<asside class="asside">';
                echo '<ul class="nav">';

                foreach( $sections as $key => $section ) 
                {
                    $title =  esc_html( $this->str_text(  $section['title'] ) );
                    $desc  =  esc_html( $section['desc'] );
                    $slugs =  esc_attr( $this->str_slug( $key ) );
                    $icons =  esc_attr( $section['icon'] );
                    $caps  =  esc_attr( $section['caps'] );

                    // check capabilities
                    if ( ! empty( $caps ) && current_user_can( $caps ) ) {
                        return false;
                    }

                    echo '<li class="nav-item active" data-target="tab-'. $slugs .'">';
                        echo '<i class="'. $icons .'"></i>';
                        echo '<a href="#" >';
                            echo $title;
                        echo '</a>';
                    echo '</li>';
                }

                echo '</ul>';
            echo '</asside>';
            echo '<div class="content">';

                foreach( $sections as $key => $section ) 
                {
                    $title =  esc_html( $this->str_text(  $section['title'] ) );
                    $slugs =  esc_attr( $this->str_slug( $key ) );
                    $icons =  esc_attr( $section['icon'] );
                    $caps  =  esc_attr( $section['caps'] );

                    // check capabilities
                    if ( ! empty( $caps ) && $caps !== null && current_user_can( $caps ) ) 
                    {
                        echo '<div id="tab-'. $slugs .'" class="tab-content">';
                            echo '<div class="heading">';
                                echo '<i class="'. $icons .'"></i>';
                                echo '<h3 class="title">'. $title .'</h3>';
                                echo '<p class="desc">'. $desc .'</h3>';
                            echo '</div>';
                            echo '<div class="fields">';
                                $this->field->create( $section[ 'fields' ] );
                            echo '</div>';
                        echo '</div>';
                    } 
                    else if ( empty( $caps ) || $caps === null ) 
                    {
                        echo '<div id="tab-'. $slugs .'" class="tab-content">';
                            echo '<div class="heading">';
                                echo '<i class="'. $icons .'"></i>';
                                echo '<h3 class="title">'. $title .'</h3>';
                                echo '<p class="desc">'. $desc .'</h3>';
                            echo '</div>';
                            echo '<div class="fields">';
                                $this->field->create( $section[ 'fields' ] );
                            echo '</div>';
                        echo '</div>';
                    }
                }
            echo '</div>';
        }

        // normal layout
        private function normal_mode( $sections ) {

            echo '<div class="page">';
           
            foreach( $sections as $key => $section  ) 
            {
                $title =  esc_html( $this->str_text( $section['title'] ) );
                $desc  =  esc_html( $section['desc'] );
                $slugs =  esc_attr( $this->str_slug( $key ) );
                $icons =  esc_attr( $section['icon'] );
                $caps  =  esc_attr( $section['caps'] );
                $field =  $section[ 'fields' ];
                
                // check capabilities
                if ( ! empty( $caps ) && $caps !== null && current_user_can( $caps ) ) 
                {
                    echo '<div class="section">';
                        echo '<div class="header">';
                            echo '<i class="'. $icons .'"></i>';
                            echo '<h3 class="title">'. $title .'</h3>';
                            echo '<p class="desc">'. $desc .'</h3>';
                        echo '</div>';
                        echo '<div class="fields">';
                           echo 'test';
                            $this->field->create( $field );
                        echo '</div>';
                    echo '</div>';
                }
                else if ( empty( $caps ) || $caps === null ) 
                {
                    echo '<div class="section">';
                        echo '<div class="header">';
                            echo '<i class="'. $icons .'"></i>';
                            echo '<h3 class="title">'. $title .'</h3>';
                            echo '<p class="desc">'. $desc .'</h3>';
                        echo '</div>';
                        echo '<div class="fields">';
                            $this->field->create( $field );
                        echo '</div>';
                    echo '</div>';
                }
            }

            echo '</div>';
        }

        // fields layout
        private function fields_mode( $sections ) {
            
            $all_fields = [];

            foreach( $sections as $key => $section  ) 
            {
                foreach( $section[ 'fields' ] as $field ){
                    array_push( $all_fields,  $field ) ;
                }
            }


            $this->field->create( $all_fields  );

        }


        // single layout
        private function single_mode( $sections ) {

            echo '<div class="page">';
           
            foreach( $sections as $key => $section  ) 
            {
                $title =  esc_html( $this->str_text( $section['title'] ) );
                $desc =  esc_html( $section['desc'] );
                $slugs =  esc_attr( $this->str_slug( $key ) );
                $icons =  esc_attr( $section['icon'] );
                $caps  =  esc_attr( $section['caps'] );
                $field =  $section[ 'fields' ];
                
                // check capabilities
                if ( ! empty( $caps ) && $caps !== null && current_user_can( $caps ) ) 
                {
                    echo '<div class="section">';
                        echo '<div class="fields">';
                            $this->field->create( $field );
                        echo '</div>';
                    echo '</div>';
                }
                else if ( empty( $caps ) || $caps === null ) 
                {
                    echo '<div class="section">';
                        echo '<div class="fields">';
                            $this->field->create( $field );
                        echo '</div>';
                    echo '</div>';
                }
            }

            echo '</div>';
        }



        /*** MODULE AJAX CHECK */
        private function ajax_depends( $sections ) {

            if ( ! empty( $sections ) || $sections !== null  ) 
            {
                // get all pond data
                $fields = [];

                foreach( $sections as $name => $section )                              // check field at section
                {
                    if ( 'fields' === $name  )
                    {
                        foreach( $sections['fields'] as $field )                       // check field without section
                        {
                            array_push($fields, $field);
                        }
                    }
                    else
                    {
                        foreach( $section['fields'] as $field ) 
                        {
                            array_push($fields, $field);
                        }
                    }
                }

                $this->ajaxs->field( $fields );
            }
        }

        /*** MODULE ERROR */
        private function error( $message ) {

            $data = [ 
                'type'    => 'error',
                'caps'    => 'manage_options',
                'kill'    =>  false, 
                'urls'    => 'manage_options',
                'title'   => 'rozard Error ',
                'message' => $message 
            ];
            new notice( $data );
        }
    }
}



/*** ADMIN PAGE MODULE */
if ( ! class_exists( 'page' ) ) {

    class page extends assistant{

        // data
        protected $created;
 

        public function create( $input = [] ) {

            $this->created = $input;

            // rozard create page object 
            add_action('admin_menu', [$this, 'register_page' ]);

            // rozard page asset hook 
            if ( $input['assets']['style'] !== null || $input['assets']['script'] !== null || $input['assets']['localize'] !== null  ) 
            {
                add_action( 'admin_enqueue_scripts', [ $this, 'page_assets' ] );
            }

            // rozard page footer developer mode
            add_action( 'rozard_developer_footer', [ $this, 'developer_footer' ] );
        }


        public function register_page() {

            $data     = $this->created ;
            $caps     = $data['caps'] ?: 'manage_options';
            $menu     = $data['page']['menu'];
            $title    = $data['page']['title'] ?: $menu ;
            $parent   = $data['page']['parent'];
            $slug     = $data['page']['slug'] ?: $this->str_slug( $menu );
            $icon     = $data['page']['icon'] ?: 'dashicons-admin-post' ;
            $position = $data['page']['position'] ?: 20 ;


            // validate user
            if ( ! empty( $caps ) && ! current_user_can( $caps )  ) 
            {
                return false;
            }


            // register page
            if ( empty( $parent )  ) 
            {
                add_menu_page ( $title, $menu , $caps, $slug, [ $this, 'page_method' ], $icon, $position );
            } 
            else 
            {
                add_submenu_page ( $parent , $title, $menu, $caps,  $slug , [ $this, 'page_method' ], $position );
            }
        }


        public function page_method() {

            $data   = $this->created;
            $caps   = $data['caps'] ?: 'manage_options';
            $title  = $data['page']['title'];
            $slug   = $data['page']['slug'] ?: $this->str_slug( $data['menu'] ) ;
            $layout = $data['layout']; 
          
            // validate user
            if ( ! current_user_can( $caps ) || ! is_user_logged_in() ) 
            {
                return false;
            }


            // render page
            echo '<div class="wrap '. esc_attr( $slug ) .'">';

                // header section
                $this->header_model( $slug );

                // content section
                echo '<section id="page-content" class="rozard-page container '. $layout .'">';
                    $this->content_model( $layout, $slug );
                echo '</section>';
 
                // footer section
                $this->footer_model( $slug );

            echo '</div>';
        }


        /*** HEADER */
        private function header_model( $slug ) {
             // header section
             echo '<section id="page-header">';
                echo '<div id="page-title">';
                    echo '<h1 class="wp-heading-inline">'.get_admin_page_title().'</h1>';
                echo '</div>';
                echo '<div id="heading-menu">';
                        $hook = $this->str_keys( $slug ) .'_topnavs';
                        $this->developer_mode( $hook );
                        do_action( $hook );
                echo '</div>';
            echo '</section>';
        }


        /*** FOOTER */
        private function footer_model( $slug ) {
            // footer section
            echo '<section id="page-footer" class="container">';
                echo '<div class="columns">';
                    echo '<div id="left-footer" class="column col-6">';
                        $hook_1 = $this->str_keys( $slug ) .'_left_footer_menu';
                        $this->developer_mode( $hook_1 );
                        do_action( $hook_1 );
                    echo '</div>';
                    echo '<div id="right-footer" class="column col-6">';
                        $hook_2 = $this->str_keys( $slug ) .'_right_footer_menu';
                        $this->developer_mode( $hook_2 );
                        do_action( $hook_2 );
                    echo '</div>';
                echo '</div>';
            echo '</section>';
        }


        /*** CONTENT  */
        private function content_model( $layout, $slug ) {
            if ( $layout === 'left-sidebar' ) 
            {
                $this->page_asside( $slug  );
                $this->page_content( $slug );
            }
            else if ( $layout === 'right-sidebar' ) 
            {
                $this->page_content( $slug  );
                $this->page_asside( $slug );
            }
            else if ( $layout === 'two-column' ) 
            {
                echo '<div class="columns">';
                for ($col = 1; $col <= 2; $col++) {
                    $this->page_column( $col, $slug , 'col-md-12 col-6' );
                }
                echo '</div">';
            }
            else if ( $layout === 'three-column' ) 
            {
                echo '<div class="columns">';
                for ($col = 1; $col <= 3; $col++) {
                    $this->page_column( $col, $slug, 'col-sm-12 col-md-6 col-4' );
                }
                echo '</div">';
            }
            else if ( $layout === 'four-column' ) 
            {
                echo '<div class="columns">';
                for ($col = 1; $col <= 4; $col++) {
                    $this->page_column( $col, $slug, 'col-sm-12 col-md-6 col-lg-4 col-3' );
                }
                echo '</div">';
            }
            else if ( $layout === 'six-column' ) 
            {
                echo '<div class="columns">';
                for ($col = 1; $col <= 6; $col++) {
                    $this->page_column( $col, $slug, 'col-sm-12 col-md-6 col-lg-4 col-2' );
                }
                echo '</div">';
            }
            else 
            {
                $this->page_content( $slug );
            }
        }


        private function page_asside($slug ) {
            echo '<div id="sidebar" class="admin-sidebar">';
                $hook = $this->str_keys( $slug  ) .'_sidebar';
                $this->developer_mode( $hook );
                do_action( $hook );
            echo '</div>';
        }


        private function page_content($slug ) {
            echo '<div id="content" class="admin-content">';
                $hook = $this->str_keys( $slug ) .'_content';
                $this->developer_mode( $hook );
                do_action( $hook );
            echo '</div>';
        }


        private function page_column( $index, $slug, $class ) {

            $cols = $this->str_slug( $slug  );
            echo '<div id="'. esc_attr( $cols) .'" class="column '.$cols.' '.$class.'">';
                $hook = $this->str_keys( $slug  ) .'_col_'.$index;
                $this->developer_mode( $hook );
                do_action( $hook );
            echo '</div>';
        }


        /*** ASSETS */
        public function page_assets() {
            
            $data      = $this->created;
            $caps      = $data['caps'];
            $slug      = $data['page']['slug'] ;
            $style     = $data['assets']['style'] ?:  null;
            $script    = $data['assets']['script'] ?:  null ;
            $admin_uri = $data['page']['admin_uri'] ?? null;

            // localize data preparation
            $cores_ajaxer = admin_url('admin-ajax.php');
            $cores_nonces = wp_create_nonce('rozard-ajax-nonce');
            $add_localize = $data['assets']['localize'] ?: [];
            $def_localize = [ 
                'url'    => $cores_ajaxer,
                'nonce'  => $cores_nonces,
                'method' => 'ajaxer',
            ];
            $localize     = array_merge( $def_localize, $add_localize);
            

            // check page and user capability
            if ( ! empty( $caps ) && ! current_user_can(  $caps ) ) {
                return false;
            }


            // style method
            if ( $style !== null ) 
            {
                wp_enqueue_style( $slug .'-style', rsw_prl .'/'.$style );
            }


            // script method
            if ( $script !== null ) 
            {
                wp_enqueue_script( $slug .'-script', rsw_prl .'/'.$script );
            }
           

            // localize method
            if (  $admin_uri !== null &&  $this->is_admin_uri( $admin_uri )  ) 
            {
                if ( $script !== null && $localize !== null ) 
                {
                    wp_localize_script( $slug .'-script', $this->str_keys(  $slug ) , $localize );
                }
                else
                {
                    wp_localize_script( 'rozard-core', 'rozard' , $localize );
                }
            }
        }



        /*** COMPLEMENT */
        public function developer_footer() {

            $data      = $this->created ;
            $slug      = $data['page']['slug'];
            $script    = $data['assets']['script'] ?:  null ;
            $admin_uri = $data['page']['admin_uri'] ?? null ;

            // localize data preparation
            $cores_ajaxer = admin_url('admin-ajax.php');
            $cores_nonces = wp_create_nonce('rozard-ajax-nonce');
            $add_localize = $data['assets']['localize'] ?: [];
            $def_localize = [ 
                'url'    => $cores_ajaxer,
                'nonce'  => $cores_nonces,
                'method' => 'ajaxer',
            ];
            $localize     = array_merge( $def_localize, $add_localize);

            // show script localize
            if ( developer_mode === true && $localize !== null && ( $admin_uri !== null &&  $this->is_admin_uri( $admin_uri ) ) ) 
            {

                if ( $script !== null && $localize !== null ) 
                {
                    echo '<div><b>localize key = </b>'.  $this->str_keys(  $slug ) .'<div>';
                }
                else
                {
                    echo '<div><b>localize key = </b> rozard <div>';
                }


                echo '<div><b>localize array data = <pre> <code>';
                var_dump( $localize ) .'</code><pre><div><br>';
            }
        }


        private function developer_mode( $hook ) {

            if ( developer_mode === true ) {
                echo '<div>hook = '. $hook .'</div>';
            }
        }
    }
}



/*** MENU MODULE */
if ( ! class_exists( 'menu' ) ) {

    class menu extends assistant{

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



/*** BLOCKS MODULE */
if ( ! class_exists( 'blocks' ) ) {

    /**
     *  ROZARD BLOCK METHOD
     * 
     *  https://rudrastyh.com/gutenberg/making-editable-gutenberg-block.html
     *  https://github.com/hrsetyono/gutenberg-tutorial/blob/master/02%20-%20multiple%20fields/02.js
     *  https://wptips.dev/custom-block-without-plugin/
     * 
     */


    class blocks extends assistant{

        protected $set;
        protected $configurations;
        protected $register_block;
        protected $register_group;

        public function __construct( $data ) {

            $this->set = new assistant;
            $this->configurations  =  $data['configurations'];
            $this->register_block  =  $data['register_block'];
            $this->register_group  =  $data['register_group'];

            // declare guttenberg path and variable  
            $this->rozard_block_declare();

            // init block action and function   
            $this->rozard_block_action();

        }

        private function rozard_block_declare() {
            define( 'rzd_block', rsw_url .'assets/block/' );
            define( 'rzd_object', rzd_block .'object/' );
            define( 'rzd_styles', rzd_block .'styles/' );
        }


        private function rozard_block_action() {

            // control block support based on post type
            if ( ! empty(  $this->configurations  )) 
            {
                add_filter( 'allowed_block_types_all', [$this, 'rozard_block_configuration' ] );
            }

            // register new guttenberg blocks
            if ( ! empty(  $this->register_block  )) 
            {
                $this->rozard_block_registration();
            }

            // register new guttenberg blocks category
            if ( ! empty(  $this->register_group  )) 
            {
                add_filter( 'block_categories_all', [$this, 'rozard_block_categories' ] );
            }

        }


        public function rozard_block_configuration( $allowed_blocks ) {

            // control block support based on post type

            $get_type   = $this->set->type_post();
            $set_block  = WP_Block_Type_Registry::get_instance()->get_all_registered(); // 	get all the registered blocks
            $set_type   = $this->configurations['post'];
            $get_blocks = $this->configurations['blocks'];


            if ( in_array( $get_type, $set_type) ) 
            {
                foreach( $get_blocks as $block )             // get all the registered blocks
                {
                    unset( $set_block[ 'core/'. $block  ] ); // disable blocks on array
                }
            }

            return array_keys( $set_block );                 // return the new list of allowed blocks
        }


        public function rozard_block_registration() {

            // register new guttenberg blocks


            global $field_block;


            // if Gutenberg is not active
            if ( ! function_exists( 'register_block_type' ) ) 
            {
                return;
            }

            // declare default rozard block style
            wp_register_style( 'rozard-block-be', rzd_styles . '_back.css', [ 'wp-edit-blocks' ] , '0.0.1') ;
            wp_register_style( 'rozard-block-fe', rzd_styles . '_front.css', [ 'wp-edit-blocks' ] , '0.0.1');

          
            // start block registration
            foreach ($this->register_block as $key => $block ) {

                $name          = $block['name'];
                $script        = $block[ 'script'];
                $scritps_name  = $script['scritps_name']  ?: 'rozard-'. $name;
                $scritps_urls  = $script['scritps_urls']  ?: rzd_object . $name .'.js';
                $backend_name  = $script['backend_name']  ?: 'rozard-block-be';
                $frontend_name = $script['frontend_name'] ?: 'rozard-block-fe';

                               
                // custom style backend generate
                if ( ! empty ( $script[ 'backend_urls'] ) ) 
                {
                    $backend_urls  = $script['backend_urls'];
                    wp_register_style(  $backend_name , rzd_css . $backend_urls, [ 'wp-edit-blocks' ] );
                }

                // custom style frontend generate
                if ( ! empty ( $script[ 'frontend_urls'] ) ) 
                {
                    $frontend_urls = $script['frontend_urls'];
                    wp_register_style(  $frontend_name , rzd_css . $frontend_urls, [ 'wp-edit-blocks' ] );
                }

                // generate new blocks
                if ( $scritps_name !== null && $scritps_urls !== null && $backend_name !== null && $frontend_name !== null  ) {

                    // register using default rozard style and create new script file
                    wp_register_script( 'rozard-'. $name , rzd_object . $name .'.js', [ 'wp-blocks', 'wp-dom' ] , null, true );

                    register_block_type( 'rozard/'. $name , [
                        'editor_style'  => 'rozard-block-be',  // admin only
                        'editor_script' => 'rozard-'. $name,  // admin only
                        'style'         => 'rozard-block-fe',           // admin & public
                        ]
                    );
                }
            }
        }


        public function rozard_block_categories( $categories ) {

            // register new guttenberg blocks category

            $existing = [];

            // get all register block categories and populate to existing array
            foreach ( $categories as $category ) {

                array_push( $existing, $category['slug'] );
            }

            // register new block categories if never register yet
            foreach ( $this->register_group as $kye => $cat ) {

                if ( ! in_array( $cat['slug'], $existing  )) {
                    
                    array_push( $existing, $cat['slug'] );
                    $categories[] = $cat;
                }
            }

            // return value of new block categories
            return $categories;
        }
    }
}



/***  ROLES AND CAPABILITIES  */
if ( ! class_exists( 'access' ) )
{
    class access extends assistant{

        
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


/*** NOTICE MODULE */
if ( ! class_exists( 'notice' ) ) {

    class notice extends assistant {

        protected $type;
        protected $caps;
        protected $urls;
        protected $kill;
        protected $title;
        protected $message;


        public function __construct( $raw ) {

            if ( $raw !== null  ) {
                $this->type    = $raw['type'];
                $this->caps    = $raw['caps'];
                $this->caps    = $raw['urls'];
                $this->kill    = $raw['kill'];
                $this->title   = $raw['title'];
                $this->message = $raw['message'];
    
                $this->notice_hook();
            }
       }


        public function notice_hook() {

            if ( $this->type === 'error') 
            {
                $this->rozard_notice_error_render();
            }
            else if ( $this->type === 'warning')
            {
                $this->rozard_notice_warning_render();
            }
            else if ( $this->type === 'success')
            {
                $this->rozard_notice_success_render();
            } 
            else if ( $this->type === 'info')
            {
                $this->rozard_notice_info_render();
            } 
            else if ( $this->type === 'confirm')
            {
                $this->rozard_notice_confirm_render();
            } 

            // kill the process
            if ( $this->kill === true ) {
                die;
            }
        }

        // error render
        public function rozard_notice_error_render() {

            if ( ! current_user_can('manage_options')  && ! current_user_can( $this->caps )  ) {
                return;
            }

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



/*** VENDOR MODULE */
if  ( ! class_exists( 'vendor' ) ) {

    class vendor {

        public function __construct() {

            add_action( 'admin_enqueue_scripts', [$this, 'rozard_vendor_method' ] );
        }

        public function rozard_vendor_method() {

            $style  = [];
            $icons  = [];
            $fonts  = [];
            $script = [];

            if ( in_array( 'data', $style  ) )
            {
                $this->rozard_vendor_styles();
            }
            else if ( in_array( 'data', $icons  ) )
            {
                $this->rozard_vendor_script();
            }
            else if ( in_array( 'data', $fonts  ) )
            {
                $this->rozard_vendor_icons();
            }
            else if ( in_array( 'data', $script  ) )
            {
                $this->rozard_vendor_styles();
            }
        }

        private function rozard_vendor_styles() {
            
            // spectre
            if ( assets_spectre === true && ! is_user_logged_in() )
            {
                wp_enqueue_style(  'rozard-spectre',  rsw_url . 'assets/vendor/spectre/dist/spectre.min.css' , '', '0.5.9' );
            }
        }


        private function rozard_vendor_script() {
            // chartjs
            if ( assets_chartjs === true )
            {
                wp_enqueue_script(  'rozard-spectre',  rsw_url . 'assets/vendor/chart-js/dist/chart.min.js' , '', '3.9.1' );
            }
        }

        private function rozard_vendor_icons() {
         
            // themify
            if ( assets_themify === true )
            {
                wp_enqueue_style(  'rozard-themify',  rsw_url . 'assets/vendor/themify/themify-icons.css' , '', '0.5.9' );
            }
        }

        private function rozard_vendor_fonts() {
            
        }
    }
}