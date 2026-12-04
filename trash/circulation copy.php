<?php





require_once( evr_mod . 'circulation/loan.php' );
require_once( evr_mod . 'circulation/return.php' );


function circulation_manage_page() {

    global $wpdb;
    $stats = 'manage';
    $table = $wpdb->prefix . 'loan_record';
    $query = $wpdb->get_results( "SELECT * FROM  $table WHERE complete='0'" );

    circulation_form_template( $stats, $query );
}


function circulation_track_page() {

   
    global $wpdb;
    $stats = 'history';
    $table = $wpdb->prefix . 'loan_record';
    $query = $wpdb->get_results( "SELECT * FROM  $table WHERE complete='1'" );

    circulation_form_template( $stats, $query );

}


function circulation_form_template ( $stats , $query ) {

    if ( $stats == 'manage') {
        $page_title = "Manage Circulation";
    } else {
        $page_title = "Track Circulation";
    }

    echo '<div id="wpbody" role="main">';
        echo '<h1 class="wp-heading-inline">'. esc_html(  $page_title ) .'</h1>';
        echo '<div id="wpbody-content" class="circulation">';    
            echo '<div id="" class="wrap">';        
                echo '<table class="wp-list-table widefat fixed striped table-view-list posts">';            
                    echo '<thead>';
                        echo '<tr>';
                            if ( $stats == 'manage' ) { 
                            echo '<td id="cb" class="manage-column column-cb check-column">';
                                echo '<label class="screen-reader-text" for="cb-select-all-1">Select All</label>';
                                echo '<input id="cb-select-all-1" type="checkbox">';
                            echo '</td>';
                            }
                            echo '<th scope="col" id="title" class="manage-column field-title column-title column-primary sortable desc">';
                                echo '<a href="#">';
                                    echo '<span>Document</span>';
                                    echo '<span class="sorting-indicator"></span>';
                                echo '</a>';
                            echo '</th>';
                            echo '<th scope="col" id="circ-purpose" class="manage-column column-purpose">Purpose</th>';
                            echo '<th scope="col" id="circ-user" class="manage-column column-user">User</th>';
                            echo '<th scope="col" id="circ-Borrowed" class="manage-column column-Borrowed">Borrow</th>';
                           
                            if ( $stats == 'manage' ) { 
                                echo '<th scope="col" id="circ-scheduled" class="manage-column column-scheduled">Schedule</th>';
                                echo '<th scope="col" id="circ-status" class="manage-column column-status">Status</th>';
                                echo '<th scope="col" id="circ-user" class="manage-column column-user">Actions</th>';
                            }  else  { 
                                echo '<th scope="col" id="circ-user" class="manage-column column-user">Return</th>';
            
                            }
                        echo '</tr>';
                    echo '</thead>';
                    echo '<tbody id="the-list">';
                    circulation_form_content( $stats , $query );
                echo '</table>';           
            echo '</div>';        
        echo '</div>';   
    echo '</div>';

}


function circulation_form_content( $stats , $query ) {
    
    foreach ( $query as $data )   { 
        
        $loans_id = $data->loan_ids ;
        $title_id = get_the_title( $data->post_ids );
        $users_id = get_userdata( $data->user_ids )->user_login;
        $purposes = $data->purposes;
        $borrowed = date('Y-m-d', strtotime($data->borrowed));
        $schedule = date('Y-m-d', strtotime($data->schedule));
        $returned = date('Y-m-d', strtotime($data->returned));
        
        ?>
        
        <tr id="post-<?php echo $data->post_ids;?>" class="field-title">
            <?php if ( $stats == 'manage' ) { ;?>
            <th scope="row" class="check-column"> 
                <label class="screen-reader-text" for="cb-select-381">
                    Select <?php echo $title_id;?> 
                </label>
                <input id="cb-select-381" type="checkbox" name="post[]" value="381">
                <div class="locked-indicator">
                    <span class="locked-indicator-icon" aria-hidden="true"></span>
                    <span class="screen-reader-text">“<?php echo $title_id;?>” is locked </span>
                </div>
            </th>
            <?php } ;?>
            <td class="field-col field-title" data-colname="Title">
                <strong>
                    <a class="row-title" href="#detail" aria-label="“<?php echo $title_id;?>” (Edit)"><?php echo $title_id;?></a>
                </strong>
            </td>
            <td class="field-col field-purpose" data-colname="purpose">
                <?php echo $purposes;?>
            </td>
            <td class="field-col field-user" data-colname="user">
                <?php echo $users_id;?>
            </td>
            <td class="field-col field-borrowed" data-colname="borrowed">
                <?php echo $borrowed;?>
            </td>
            <?php
               
                if ( $stats == 'manage' ) {
                    circulation_item_schedule( $schedule );
                    circulation_item_status( $schedule ); 
                    circulation_item_actions( $loans_id );
                } else {
                    circulation_item_returned( $returned );
                }
            ?>
        </tr>
    <?php }
}


function circulation_item_schedule( $schedule ) {
    ?>
        <td class="field-col field-scheduled" data-colname="scheduled">
            <a href=""><?php echo $schedule;?></a>
        </td>
    <?php
}


function circulation_item_returned( $returned ) {
    ?>
        <td class="field-col field-scheduled" data-colname="scheduled">
            <?php echo $returned;?>
        </td>
    <?php

}


function circulation_item_status( $schedule ) {

    $date_data = $schedule;
    $date_nows = date('Y-m-d');


    if ( $date_nows > $date_data) {
        $status  = 'Late';
    } else {
        $status  = 'Normal';
    }
       
    ?>
    <td class="field-col column-status" data-colname="status">
        <?php echo $status;?>
    </td>
    <?php
}


function circulation_item_actions( $loans_id ) {
    ?>
    <td class="field-col field-returned" data-colname="return-actions" data-loan="<?php echo $loans_id;?>">
        <div href="">Return</div>
    </td>
    <?php
    
}