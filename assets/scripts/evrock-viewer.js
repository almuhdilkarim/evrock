window.addEventListener("load", () => {
    init_viewer_form();

});

let init_viewer_form = () => {

    let loan_btn = document.querySelectorAll('.view-archive');
    let load_arr = Array.prototype.slice.call(loan_btn);
    let exit_btn = document.getElementById('exit-viewer');

    if ( exit_btn != null ) { 
        // open loan form and add new
        load_arr.forEach( elem => {

            elem.addEventListener('click', () => {
                let post_id = elem.dataset.post;
                let form_id = document.getElementById('view-method');
                // open form method
                form_id.classList.add('active');
                form_id.querySelector('#embed-view').innerText = post_id;


            });

        });

        // close loan form
        exit_btn.addEventListener('click', () => {
            document.getElementById('view-method').classList.remove('active');
        });
    }
}