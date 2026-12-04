<?php


if ( ! class_exists( 'rozard_editer' ) ) {

    class rozard_editer extends assistant{

        protected $page;


        public function __construct() {

            
        }


        public function create( $data = [] ) {

            $this->page =  $data;

            $taxview_object = [
                'caps'    => $data['caps'],
                'layout'  => 'right-sidebar',   // full-width, left-sidebar, right-sidebar, two-column, three-column, four-column,  six-column  
                'page'    => [
                    'menu'      => $data['menu'],
                    'title'     => $data['title'],
                    'parent'    => $data['parent'],                  // parent url, if parent null register page as primary menu
                    'slug'      => $this->str_keys( 'editer_'. $data['menu'] ),
                    'icon'      => $data['icon'],
                    'position'  => $data['position'],
                    'admin_uri' => $data['admin_uri'],
                ],
                'assets'  => $data['assets'],             
            ];
            $taxview = new page();
            $taxview->create($taxview_object);

            // hooks
            $this->hook();
        }


        private function hook() {

            $page = $this->page;
            $prefix = $this->str_keys( 'editer_'. $page['menu'] );


            add_action( $prefix.'_content', [$this, 'content' ] );
            add_action( $prefix.'_sidebar', [$this, 'sidebar' ] );

            if ( $this->is_admin_uri( $page['admin_uri']  ) ) {
                add_action( 'admin_head' , [$this, 'filters' ] );
            }
  
         
            // localize
            add_action( 'admin_enqueue_scripts', [$this, 'localize' ] );
        }


        function filters() {
            // This makes sure that the positioning is also good for right-to-left languages

             echo "
            <style type='text/css'>
                #page-header{display:none;}
                #page-content {margin-top: 2em; }
                .wrap{ margin-right: 5vw; }
                .rozard-page.right-sidebar { grid-template-columns: auto 305px; }
            </style>
            ";
        }


        public function content() {

            $page  = $this->page;
            $post = $page['post_type'];

            echo '<div class="rozard-form">';

                // header
                echo '<div id="editer-header" class="editer-header d-flex">';
                    echo '<div class="title">';
                        echo '<h1 class="wp-heading-inline">'. $page['title'] .'</h1>';
                        echo '<p class="tagline">Archive and Record Management</h1>';
                    echo '</div>';
                    echo '<div class="container">';
                        echo '<div class="columns ">';
                        foreach( $post as $type )  
                        {
                            $count = wp_count_posts( $type )->publish;
                            echo '<div class="col-md-3 col-4 bottom-margin text-center counter-section " >';
                                echo '<span id="anim-number-pizza" class="counter-number"></span>';
                                echo '<span class="timer counter alt-font appear" >'.$count.'</span>';
                                echo '<p class="counter-title">'.$type.'</p>';
                            echo '</div>';
                        }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
                
                // divider
                echo '<div class="divider list" data-content="HOME"></div>';
            
                // search
                echo '<div id="editer-search" class=" editer-search hide">';
                    echo '<fieldset  class="combine">';
                        echo '<input type="text" name="search" id="search" class="search editer-search" data-query="" placeholder="search" value="" />';
                        echo '<button class="btn btn-primary btn-md action"> <i class="ti-arrow-right"></i> </button>';
                        echo '<button class="btn btn-md search-off" data-target="editer-topnav"> <i class="ti-close"></i> </button>';
                    echo '</fieldset>';
                echo '</div>';

                // main content
                echo '<ul id="module-editer-main" class="editer-module editer-main tab-content">';
                echo '</ul>';

                // reader module
                echo '<div id="editer-reader" class="modal modal-full" >';
                    echo '<a href="#close" class="modal-overlay btn-clear" aria-label="Close"></a>';
                    echo '<div class="modal-container">';
                        echo '<div class="modal-header">';
                            echo '<a href="#close" class="btn btn-clear float-right" aria-label="Close"></a>';
                            echo '<div class="modal-title h5">Data Title | <span class="data-title"></span></div>';
                        echo '</div>';
                        echo '<div class="modal-body columns">';
                            echo '<div class="column col-7 reader-content"></div>';
                            echo '<div class="column col-4 metadata">';
                                echo '<div class="listing-meta"></div>';
                            echo '</div>';
                        echo '</div>';
                        echo '<div class="modal-footer">';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';

                // extended module
                foreach( $page['modules'] as $name => $menus ) 
                {
                    // module menu
                    foreach( $menus as $menu => $caps )  
                    {
                        if ( current_user_can( $caps) ) 
                        {
                            $hooks = $this->str_keys( $page['menu'].'_'.$name.'_'.$menu );
                            echo '<div id="module-'.$name.'-'.$menu.'" class="editer-module tab-content" >';
                                $this->callback( $hooks  );
                            echo '</div>';
                        }
                    }
                }

            echo '</div>';
        }


        public function sidebar() {

            $page    = $this->page;
            $post    = $page['post_type'];
            $taxs    = $page['taxonomy'] ?: get_object_taxonomies( $page['post_type'] );
            $modules = $page['modules'] ;
           
            echo '<div class="panel editer-asside filtering">';
                echo '<div class="panel-header d-flex">';
                    echo '<figure class="avatar avatar-md">';
                        echo '<i class="ti-menu-alt"></i>';
                    echo '</figure>';
                    echo '<h2 class="panel-title">Manage</h2>';
                    echo '<nav id="manage-action" class="manage-action btn-group btn-group-block">';
                        echo '<button class="main-home btn btn-md"><i class="ti-home"></i></button>';
                        echo '<button class="btn btn-md searchs-on " data-target="editer-search"><i class="ti-search"></i></button>';
                    echo '<nav>';
                echo '</div>';
                echo '<div class="panel-body rozard-form">';

                    echo '<ul class="tab tab-block">';
                        echo '<li class="tab-item data-action active" data-target="manage-data">';
                            echo '<a href="#" >Data</a>';
                        echo '</li>';
                        echo '<li class="tab-item" data-target="manage-module">';
                            echo '<a href="#" >Module</a>';
                        echo '</li>';
                    echo '</ul>';


                    echo '<div id="manage-data" class="editer-tab tab-content active">';

                        echo '<div class="divider subtitle" data-content="FORMAT"></div>';
                        foreach( $post as $type )  
                        {
                            echo '<div class="list d-flex" >';
                                echo '<div class="item d-flex" >';
                                    echo '<h3 class="title formats" data-format="'.$type.'">'.$type.'</h3>';
                                    echo '<div class="btn-group btn-group-block d-flex">';
                                        echo '<a href="post-new.php?post_type='.$type.'" class="btn btn-primary btn-sm">Create</a>';
                                        echo '<button class="btn btn-sm trasher" data-format="'.$type.'" data-modal="modal-manage">Trash</button>';
                                    echo '</div>'; 
                                echo '</div>';
                            echo '</div>';
                        }

                        echo '<div class="divider subtitle" data-content="FILTERING"></div>';
                        foreach( $taxs as $taxo ) {

                            $args = array(
                                'taxonomy'     => $taxo,
                                'orderby'      => 'name',
                                'hide_empty'   => 0,
                                'style'        => 'list',
                                'show_count'   => 0,
                                'hierarchical' => 1,
                                'title_li'     =>  $taxo
                            );

                            echo '<ul class="dropmenu taxmenu">';
                                wp_list_categories($args);
                            echo '</ul>';
                        }
                        
                    echo '</div>';


                    echo '<div id="manage-module" class="editer-tab tab-content">';
                    foreach( $modules as $name => $menus ) 
                    {
                        $title = [];

                        // module title
                        foreach( $menus as $menu => $caps )  
                        {
                            if ( current_user_can( $caps) && ! in_array( $name, $title )  ) 
                            {
                                array_push($title , $name);
                                echo '<div class="divider subtitle" data-content="'.$name.'"></div>';
                            }
                        }
                      
                        // module menu
                        foreach( $menus as $menu => $caps )  
                        {
                            if ( current_user_can( $caps) ) 
                            {
                                echo '<div class="list d-flex" >';
                                    echo '<div class="item d-flex" >';
                                        echo '<h3 class="title modules" data-section="'.$name.'" data-module="module-'.$name.'-'.$menu.'">'.$menu.'</h3>';
                                    echo '</div>';
                                echo '</div>';
                            }
                        }
                    }

                   echo '</div>';
                echo '</div>';
            echo '</div>';

        }


        public function localize() {

            $page   = $this->page;
            $ajaxer = admin_url('admin-ajax.php');
            $nonces = wp_create_nonce('rozard-ajax-nonce');

            $localize = [
                'url'     => $ajaxer,
                'nonce'   => $nonces,
                'method'  => 'ajaxer',
                'format'  => $page['post_type'],
                'maxlist' => $page['maxs_list'],
                'lottie'  => rsw_url . 'assets/vendor/lottie/library/',
            ];
            wp_localize_script( 'rozard-core', 'rozard' , $localize );
        }
    }
}


/*** MODULES PAGES */
if ( ! class_exists( 'rozard_modules' ) ) {

    class rozard_modules extends assistant{


        protected $sections = ['setting', 'manage', 'helper'];
        protected $setting = [];
        protected $manages = [];
        protected $helpers = [];


        // Main render
        public function init() 
        {
            $this->generate_page();
            $this->modulate_hook();
        }


        private function generate_page() {

            $module_page = [
                'caps'    => 'rozard_modules',
                'layout'  => 'full-width',   // full-width, left-sidebar, right-sidebar, two-column, three-column, four-column,  six-column  
                'page'    => [
                    'title'     => 'Modules',
                    'menu'      => 'Modules',
                    'parent'    => '',                  // parent url, if parent null register page as primary menu
                    'slug'      => 'rozard-module',
                    'icon'      => 'dashicons-admin-settings',
                    'position'  => 999,
                    'admin_uri' => 'admin.php?page=rozard-module',
                ],
                'assets'  => [                    
                    'style'     => '',                          // base url is plugin url
                    'script'    => '',                          // base url is plugin url    
                    'localize'  => [],                         // localize javascript variable
                ],                  
            ];
            $page = new page();
            $page->create($module_page);
        }


        private function modulate_hook() {

            // init hooks
            add_action('rozard_module_topnavs', [$this, 'module_render_headnav']);
            add_action('rozard_module_content', [$this, 'module_render_content']);
            add_action('rozard_module_left_footer_menu', [$this, 'module_render_footers']);
            add_action('rozard_module_right_footer_menu', [$this, 'module_render_footer']);

            // init default menu
            $this->default_module_menu();

            // init default page
            add_action( 'admin_menu', [$this, 'default_module_page'] );
        }


        public function module_render_headnav(){

            echo ' <ul class="tab tab-block">';
            foreach( $this->sections as $section )
            {
                echo '<li class="module-tab" data-target="module-'. $section .'">';
                    echo '<a href="#" >'. $section .'</a>';
                echo '</li>';
            }
            echo ' </ul>';

        }


        public function module_render_content(){

            echo '<div class="rozard-form container">';
            foreach( $this->sections as $section )
            {
                echo '<section id="module-'. $section .'" class="module-content columns">';
                    $hooks = 'rozard_module_'.$section;
                    do_action($hooks);
                    if ( developer_mode === true )
                    {
                        echo $hooks;
                    }
                echo '</section>';
            }
            echo '</div>';

        }


        public function module_render_footers(){

        }

        public function module_render_footer(){

        }


        // default menu model
        private function default_module_menu() {
            
            $setting_module = [
                [
                    'title' => 'General',
                    'scope' => 'setting',
                    'caps'  => '',
                    'links' => 'options-general.php',
                ],
                [
                    'title' => 'Writing',
                    'scope' => 'setting',
                    'caps'  => '',
                    'links' => 'options-writing.php',
                ],
                [
                    'title' => 'Reading',
                    'scope' => 'setting',
                    'caps'  => '',
                    'links' => 'options-reading.php',
                ],
                [
                    'title' => 'Discussion',
                    'scope' => 'setting',
                    'caps'  => '',
                    'links' => 'options-discussion.php',
                ],
                [
                    'title' => 'Media',
                    'scope' => 'setting',
                    'caps'  => '',
                    'links' => 'options-media.php',
                ],
                [
                    'title' => 'Permalink',
                    'scope' => 'setting',
                    'caps'  => '',
                    'links' => 'options-permalink.php',
                ],
                [
                    'title' => 'Privacy',
                    'scope' => 'setting',
                    'caps'  => '',
                    'links' => 'options-privacy.php',
                ],
              
            ];
            $this->add_module_menu($setting_module);


            $manage_module = [
                [
                    'title' => 'Library',
                    'scope' => 'manage',
                    'caps'  => '',
                    'links' => 'upload.php',
                ],
                [
                    'title' => 'Member',
                    'scope' => 'manage',
                    'caps'  => '',
                    'links' => 'users.php',
                ],
                [
                    'title' => 'Themes',
                    'scope' => 'manage',
                    'caps'  => '',
                    'links' => 'themes.php',
                ],
                [
                    'title' => 'Plugins',
                    'scope' => 'manage',
                    'caps'  => '',
                    'links' => 'plugins.php',
                ],
                [
                    'title' => 'Blocks',
                    'scope' => 'manage',
                    'caps'  => '',
                    'links' => 'edit.php?post_type=wp_block',
                ],

              
            ];
            $this->add_module_menu($manage_module);


            $helper_module = [
                [
                    'title' => 'Healths',
                    'scope' => 'helper',
                    'caps'  => '',
                    'links' => 'site-health.php',
                ],
                [
                    'title' => 'Toolkit',
                    'scope' => 'helper',
                    'caps'  => '',
                    'links' => 'tools.php',
                ],
            ];
            $this->add_module_menu($helper_module);


            $remove_menu = [
                'main'      => ['tools.php'],               // delete menu ( fill array key and leave array value blank )
                'sub-menu'  => [
                    // 'edit.php' => 'post-new.php',          // delete submenu ( fill array key and array value )
                ],   
            ];
            $remove_test = new menu;
            $remove_test->remove( $remove_menu );
        }


        // default blocks module
        public function default_module_page() {

            if ( ! current_user_can('manage_options') && ! current_user_can('manage_evrock')  ) {
                return ;
            } 
        
            // declare varible
            global $wp_post_types;
        
            // block page reinit
            $blocks = &$wp_post_types['wp_block']->labels;
            $blocks->name = 'Blocks Management';
            $blocks->not_found = 'No format schemes found';
        }
 

        // manage rozard module method
        public function add_module_menu( $datas ) {

            foreach( $datas as $data ) 
            {
                if ( $data['scope'] === 'setting' ) 
                {
                    array_push($this->setting ,$data);
                }

                if ( $data['scope'] === 'manage' ) 
                {
                    array_push($this->manages ,$data);
                }

                if ( $data['scope'] === 'helper' ) 
                {
                    array_push($this->helpers ,$data);
                }
            }

            add_action( 'rozard_module_setting', [$this, 'module_setting_page' ] );
            add_action( 'rozard_module_manage', [$this, 'module_manages_page' ] );
            add_action( 'rozard_module_helper', [$this, 'module_helpers_page' ] );
        }


        public function module_setting_page() 
        {
            foreach( $this->setting as $setting ) {
                $this->module_menu_box($setting  );
            }
        }


        public function module_manages_page() 
        {
            foreach( $this->manages as $manage ) {
                $this->module_menu_box($manage  );
            }
        }


        public function module_helpers_page() 
        {
            foreach( $this->helpers as $helper ) 
            {
                $this->module_menu_box($helper  );
            }
        }


        public function module_menu_box( $menu ) {

            $title =  $menu['title'];
            $links =  $menu['links'];
            $icons = substr( $title , 0, 1);

            echo '
            <a  href="'. $links .'" class="module-item column col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-2 col-2 d-flex">
                <figure class="avatar avatar-lg module-icon" data-initial="'. strtoupper( $icons ) .'"  style="background-color: #5755d9;">
                </figure>
                <h6 class="text-ellipsis ">'. $title .'</h6>
            </a>';

        }
    }

    $init = new rozard_modules;
    $init->init();
}


/*** METADATA PAGES */
if ( ! class_exists( 'rozard_metadata' ) ) {


    class rozard_metadata{


        public function __construct() {

            $this->generate_page();
        }


        private function generate_page() {

            // create page
            $modules_metadata_page = [
                'caps'    => '',
                'layout'  => 'full-width',   // full-width, left-sidebar, right-sidebar, two-column, three-column, four-column,  six-column  
                'page'    => [
                    'title'     => 'Metadata',
                    'menu'      => 'Metadata',
                    'parent'    => 'upload.php',                  // parent url, if parent null register page as primary menu
                    'slug'      => 'module-metadata',
                    'icon'      => '',
                    'position'  => 0,
                ],
                'assets'  => [                    
                    'style'     => '_assets/styles/test.css',   // base url is plugin url
                    'script'    => '',                          // base url is plugin url    
                    'localize'  => [                            // localize javascript variable
                        // 'admin' => 'wpadmin/ajax',              // example format
                    ],
                ],                  
            ];
            $modules_metadata = new page();
            $modules_metadata->create($modules_metadata_page);

            // register metadata to module
            $metadata_menu = [
                [
                    'title' => 'Metadata',
                    'scope' => 'manage',
                    'caps'  => '',
                    'links' => 'admin.php?page=module-metadata',
                ],
            ];
            $meta_menu = new rozard_modules;
            $meta_menu->add_module_menu($metadata_menu);

            // init hooks
            add_action('module_metadata_content', [ $this, 'metadata_page_content' ] );
        }


        public function metadata_page_content(){
            
            $help       = new assistant;
            $args       = [ 'public' => true, ];
            $output     = 'names'; // or objects
            $operator   = 'and'; // 'and' or 'or'
            $taxonomies = get_taxonomies( $args, $output, $operator ); 

            if ( $taxonomies ) 
            {
                echo '<div class="container">';
                    echo '<div class="columns">';
                    foreach ( $taxonomies as $taxonomy ) 
                    {
                        echo '<div class="column col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-2 col-2"><a href="edit-tags.php?taxonomy='.$taxonomy.'" class=" chip"><div class="avatar avatar-md">' . substr( $help->str_text( $taxonomy ), 0, 1) . '</div>' . $help->str_text( $taxonomy ) . '</a></div>';
                    }
                    echo '</div>';
                echo '</div>';		
            }
        }
    }

    new rozard_metadata;
}


/*** TOOLKIT PAGES */

if ( ! class_exists( 'rozard_toolkit' ) ) {


    class rozard_toolkit extends assistant{

        protected $menus;
        protected $pages;


        public function __construct() {

            $this->default_menu();

        }

        private function default_menu(){

            $migrate_content = [
                [
                    'title'     => 'Core Migrate',
                    'slugs'     => 'export-cores',
                    'icon'      => '',
                    'caps'      => '',
                    'module'    => false,
                    'desc'      => 'Export or import content based on wordpress default support',
                    'action'    => [
                        'Export' => 'export.php',
                        'Import' => 'import.php',
                    ],
                ],
                [
                    'title'     => 'Personal Data',
                    'slugs'     => 'personal-data',
                    'icon'      => '',
                    'caps'      => '',
                    'module'    => false,
                    'desc'      => 'Manage user personal data for GDPR compliance.',
                    'action'    => [
                        'Export' => 'export-personal-data.php',
                        'Erase'  => 'erase-personal-data.php',
                    ],
                ],
            ];
            $this->add_toolkit( $migrate_content );

        }

      

        public function add_toolkit( $data ) {

            $this->menus = $data;
           
            // register to tools page
            add_action( 'tool_box', [$this, 'toolkit_menu' ] );
            add_action( 'admin_menu', [$this, 'import_menus' ] );

        }


        public function toolkit_menu() {

            foreach( $this->menus as $menu ) {

                $title  = $menu['title'];
                $slugs  = $menu['slugs'];
                $icon   = $menu['icon'];
                $caps   = $menu['caps'] ?: 'manage_options';
                $desc   = $menu['desc'];
                $links  = admin_url('admin.php?import='.$slugs );
                $action = $menu['action'];
             
    
                if ( ! current_user_can( $caps ) ) 
                {
                    return false;
                }
    
            
                echo '<div class="card">';
                    echo '<h2 class="title">'. $title .'</h2>';
                    echo '<p>'. $desc .' </p>';
                    echo '<p>';
    
                        // main action
                        if (  $menu['module'] === true ) 
                        {
                            echo '<a class="button" href="'.$links.'">Open</a>';
                        }
                       
                        // additional action
                        foreach ( $action as $name => $url  )
                        {
                            echo '<a class="button" href="'.$url.'">'. $this->str_text( $name ) . '</a>';
                        }
                    echo '</p>';
                echo '</div>';
            }
          
        }


        public function import_menus() {

            foreach( $this->menus as $menu ) {

                $title  = $menu['title'];
                $slugs  = $menu['slugs'];
                $icon   = $menu['icon'];
                $caps   = $menu['caps'] ?: 'manage_options';
                $desc   = $menu['desc'];
                $action = $menu['action'];

                if ( ! current_user_can( $caps ) ) 
                {
                    return false;
                }
                
                // register importer menus
                register_importer(  $slugs ,  $title ,  $desc , [$this, 'import_pages'] , 'dispatch' ) ;
            }
        }


        public function import_pages() {

            foreach( $this->menus as $menu ) {
                    
                $title  = $menu['title'];
                $slugs  = $menu['slugs'];

                echo '<div class="wrap toolkit '. $slugs  .'">';
                    echo '<section id="header">';
                        echo '<div id="title">';
                            echo '<h1 class="wp-heading-inline">'. $title .'</h1>';
                        echo '</div>';
                    echo '</section>';
                    echo '<section id="content" class="container">';
                        echo '<div class="columns">';
                            $hook = $this->str_keys( $menu['slugs'] ). '_hook';
                            do_action( $hook );
                            if ( developer_mode === true )
                            {
                                echo 'hook : '. $hook;
                            }
                        echo '</div>';
                    echo '</section>';
                echo '</div>';
            }
        }
    }

    new rozard_toolkit;
}