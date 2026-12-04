// https://wp-qa.com/changing-the-category-for-existing-gutenberg-blocks

function block_list_category(settings, name) {
    if (name === "core/list") {
      // Object.assign can also be used instead of lodash.assign
      return lodash.assign({}, settings, {
        category: "karim-fields",
      });
    }
    return settings;
}
wp.hooks.addFilter( "blocks.registerBlockType", "evrock/filter-list-category", block_list_category );


function block_table_category(settings, name) {
    if (name === "core/table") {
      // Object.assign can also be used instead of lodash.assign
      return lodash.assign({}, settings, {
        category: "karim-fields",
      });
    }
    return settings;
}
wp.hooks.addFilter( "blocks.registerBlockType", "evrock/filter-table-category", block_table_category );


function block_image_category(settings, name) {
    if (name === "core/image") {
      // Object.assign can also be used instead of lodash.assign
      return lodash.assign({}, settings, {
        category: "karim-fields",
      });
    }
    return settings;
}
wp.hooks.addFilter( "blocks.registerBlockType", "evrock/filter-image-category", block_image_category );


function block_audio_category(settings, name) {
    if (name === "core/audio") {
      // Object.assign can also be used instead of lodash.assign
      return lodash.assign({}, settings, {
        category: "karim-fields",
      });
    }
    return settings;
}
wp.hooks.addFilter( "blocks.registerBlockType", "evrock/filter-audio-category", block_audio_category );


function block_video_category(settings, name) {
    if (name === "core/video") {
      // Object.assign can also be used instead of lodash.assign
      return lodash.assign({}, settings, {
        category: "karim-fields",
      });
    }
    return settings;
}
wp.hooks.addFilter( "blocks.registerBlockType", "evrock/filter-video-category", block_video_category );


function block_gallery_category(settings, name) {
    if (name === "core/gallery") {
      // Object.assign can also be used instead of lodash.assign
      return lodash.assign({}, settings, {
        category: "karim-fields",
      });
    }
    return settings;
}
wp.hooks.addFilter( "blocks.registerBlockType", "evrock/filter-video-category", block_gallery_category );


// disable default Guttenberg Side Panel  Editor
wp.data.dispatch('core/edit-post').removeEditorPanel( 'taxonomy-panel-category' ) ; // category
wp.data.dispatch('core/edit-post').removeEditorPanel( 'taxonomy-panel-post_tag' ); // tags
wp.data.dispatch('core/edit-post').removeEditorPanel( 'featured-image' ); // featured image
wp.data.dispatch('core/edit-post').removeEditorPanel( 'post-link' ); // permalink
wp.data.dispatch('core/edit-post').removeEditorPanel( 'page-attributes' ); // page attributes
wp.data.dispatch('core/edit-post').removeEditorPanel( 'post-excerpt' ); // Excerpt
wp.data.dispatch('core/edit-post').removeEditorPanel( 'discussion-panel' ); // Discussion
wp.data.dispatch('core/edit-post').removeEditorPanel( 'post-status' ); // Post status
wp.data.dispatch('core/edit-post').removeEditorPanel( 'template' ); // Template


window.addEventListener("load", () => {
    archive_change();
    archive_upload();
    archive_remove();
    rentention_cal();
    // auto_saved_ids();
});


let archive_upload = () => {
    let upload = document.getElementById('archive-general-file-upload');
    if ( upload != null ) {
        upload.addEventListener("click", general_method);
    }
};


let archive_change = () => {
    let upload = document.getElementById('archive-general-file-change');

    if ( upload != null ) {
        upload.addEventListener("click", general_method);
    }
};


let general_method = () => {
    let karim_uploader;
    let parent = document.getElementById('archive-file-main');
    let values = parent.querySelector('#upload');
    let titles = parent.querySelector('.title');

    if ( karim_uploader ) {
        karim_uploader.open();
        return;
    }

    karim_uploader  = wp.media.frames.file_frame = wp.media({
        frame: 'select',
        title: 'Choose PDF',
        button: {
            text: 'Select PDF'
        },
        library: {
            type:['application/pdf']
        },
        multiple: false
    });

    karim_uploader.on( 'select', function() {
        let attachment = karim_uploader.state().get('selection').first().toJSON();
        values.value = attachment.url;
        titles.innerText = attachment.url;

        if( parent.classList.contains( 'off' ) )
        {
            parent.classList.remove( 'off' );
            parent.classList.add( 'on' );
        }
    } );

    //Open the uploader dialog
    karim_uploader.open();
};

let archive_remove = () => {

    let remove = document.getElementById('archive-general-file-remove');

    if ( remove != null ) {
        remove.addEventListener("click", () => {
            let parent = document.getElementById('archive-file-main');
            let values = parent.querySelector('#upload');
            let titles = parent.querySelector('.title');

            values.value = '';
            if( parent.classList.contains( 'on' ) )
            {
                parent.classList.remove( 'on' );
                parent.classList.add( 'off' );
            }
            titles.innerText = 'Document is empty';
        });
    }
};


let rentention_cal = () => {
    let ret_class = document.getElementById('class');
    let ret_creat = document.getElementById('creation');


    if ( ret_class != null  && ret_creat != null  ) {

      ret_class.addEventListener("change", event => {
          let ret_data = event.target.options[event.target.selectedIndex].dataset.retention;

          if ( ret_class.dataset.retention !=  null ) {
              ret_class.dataset.retention = ret_data ;
              rentention_calculate_method( ret_class,ret_creat );
          } 
          
      });
      ret_creat.addEventListener("change", () => {
          rentention_calculate_method( ret_class,ret_creat );
      });
    }
}


let rentention_calculate_method = ( ret_class,ret_creat ) => {

    let cls_val = Number(ret_class.dataset.retention);
    let crt_val = new Date(ret_creat.value);
    let ret_cal = ( crt_val.getFullYear() + cls_val  )+'-'+ ("0" + (crt_val.getMonth() + 1)).slice(-2) +'-'+ ("0" + crt_val.getDate()).slice(-2);
    document.getElementById('retention').value = ret_cal;
}


let auto_saved_ids = () => {
  let save_btn = document.querySelector('.editor-post-save-draft');

  if ( save_btn != null ) {
    save_btn.click();
  }
}