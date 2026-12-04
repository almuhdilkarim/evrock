<?php



function rozard_replace_avatar( $avatar, $id_or_email, $size, $default, $alt ) {


    $fallback = rzd_url .'assets/image/backend/default-avatar.webp';
     
    /*
    //If is email, try and find user ID
    if( ! is_numeric( $id_or_email ) && is_email( $id_or_email ) )
    {
        $user  =  get_user_by( 'email', $id_or_email );
        
        if( $user )
        {
            $id_or_email = $user->ID;
        }
    }

    //if not user ID, return
    if( ! is_numeric( $id_or_email ) )
    {
        return $fallback;
    } */

    //Find URL of saved avatar in user meta
    $saved = get_user_meta( $id_or_email, 'rozard_avatar', true );

    if ( !empty( $saved ) || $saved =! null  ) {

        $profile_pic = $fallback;
     
    } else {

        $profile_pic = $saved;
    }

    //check if it is a URL
    if( filter_var( $profile_pic, FILTER_VALIDATE_URL ) ) {
        //return saved image
        return sprintf( '<img src="%s" class="avatar avatar-64 photo" height="64" width="64" loading="lazy" alt="%s" />', esc_url( $profile_pic ), esc_attr( $alt ) );
    }

    //return normal
    return $fallback;
}
add_filter( 'get_avatar', 'rozard_replace_avatar' , 10, 5 );



function wp_kama_get_avatar_url_filter( $url, $id_or_email, $args ){
    

    $fallback = rzd_url .'assets/image/backend/default-avatar.webp';


    /*
    //If is email, try and find user ID

    if( ! is_numeric( $id_or_email ) && is_email( $id_or_email ) )
    {
        $user  =  get_user_by( 'email', $id_or_email );
        
        if( $user )
        {
            $id_or_email = $user->ID;
        }
    }

    //if not user ID, return
    if( ! is_numeric( $id_or_email ) )
    {
        return $fallback;
    } */


    //Find URL of saved avatar in user meta
    $saved = get_user_meta( $id_or_email, 'rozard_avatar', true );

    if ( !empty( $saved ) || $saved =! null  ) {

        $profile_pic = rzd_url .'assets/image/backend/default-avatar.webp';
    
    } else {

        $profile_pic = $saved;
    }
	return $profile_pic;
}
add_filter( 'get_avatar_url', 'wp_kama_get_avatar_url_filter', 10, 3 );
