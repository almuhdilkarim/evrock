<?php



function evrock_website_page() {

    global $wp_post_types;

    // page object
    $page = $wp_post_types['page']->labels;
    $page->name = 'Websites';
    $page->singular_name = 'Page';
    $page->add_new = 'Add Page';
    $page->add_new_item = 'Add Page';
    $page->edit_item = 'Edit Page';
    $page->new_item = 'Page';
    $page->view_item = 'View Page';
    $page->search_items = 'Search';
    $page->not_found = 'No Page found';
    $page->not_found_in_trash = 'No Page found in Trash';

    // blog object
    global $wp_post_types;
    $blog = $wp_post_types['post']->labels;
    $blog->name = 'Blogs';
    $blog->singular_name = 'Blog';
    $blog->add_new = 'New Post';
    $blog->add_new_item = 'Add Post';
    $blog->edit_item = 'Edit Post';
    $blog->new_item = 'Post';
    $blog->view_item = 'View Post';
    $blog->search_items = 'Search';
    $blog->not_found = 'No Post found';
    $blog->not_found_in_trash = 'No Page Post in Trash';
}
add_action( 'admin_menu', 'evrock_website_page');



function evrock_website_model() {

        // MENU
        $website_create_menu = [
            'document_parent_menu' => [ 
                'parent' => 'edit.php?post_type=page',
                'title' => 'Blogs', 
                'menu' => 'Blogs', 
                'caps' => 'read', 
                'slug' => 'edit.php?post_type=post', 
                'callback' => '', 
                'icon' => 'dashicons-archive', 
                'position' => 2, 
            ],
            'document_theme_menu' => [ 
                'parent' => 'edit.php?post_type=page',
                'title' => 'Comment', 
                'menu' => 'Comment', 
                'caps' => 'read', 
                'slug' => 'edit-comments.php', 
                'callback' => '', 
                'icon' => '', 
                'position' => 2, 
            ],
        ];
        $website_addmenus = new menu;
        $website_addmenus->create( $website_create_menu );
    
        // Remove Menu
        $website_remove_menu = [
            'main'      => ['edit.php'],               // delete menu ( fill array key and leave array value blank )
            'sub-menu'  => [
                'edit.php' => 'post-new.php',          // delete submenu ( fill array key and array value )
            ],      
        ];
        $website_delmenus = new menu;
        $website_delmenus->remove( $website_remove_menu );
    
    
        // Change Menu
        $website_update_menu = [
            'modif_pages_menu' => [
                'parent' => '',                         // modif existing wordpress menu
                'id'     => 'Pages',                    // menu id 
                'title'  => 'Website',
                'caps'   => '',   
                'slug'   => '',   
                'icon'   => 'dashicons-admin-site-alt2',   
            ],
            'modif_pages_submenu' => [                  // modif existing wordpress submenu
                'parent' => 'edit.php?post_type=page',
                'id'     => 'All Pages',
                'title'  => 'Static',
                'caps'   => '',   
                'slug'   => '',   
                'icon'   => '',   
            ],
        ];
        $webmenu = new menu;
        $webmenu->change( $website_update_menu );

}
add_action( 'admin_menu', 'evrock_website_model' );



