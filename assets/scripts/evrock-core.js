window.addEventListener("load", () => {
    
    evrock_migrate_action();
    init_loan_form();
    
    new evrock_circulation();

});


let evrock_migrate_action = () => {

    const elem = document.querySelector(".reporting-form");

    if ( elem !== null ) {

        if ( elem.childNodes.length > 1 ) {
            document.querySelector('.progress .header').classList.remove('hide');
            document.querySelector('.reporting-form').classList.remove('hide');
            document.querySelector('.migrate-animation').classList.add('hide');
        
        } else {
            document.querySelector('.migrate-animation').classList.remove('hide');
            document.querySelector('.progress .header').classList.add('hide');
            document.querySelector('.reporting-form').classList.add('hide');
        }

        document.querySelector('.exit-report').addEventListener('click', ()=> {
            document.querySelector('.progress .header').classList.add('hide');
            document.querySelector('.reporting-form').classList.add('hide');
            document.querySelector('.migrate-animation').classList.remove('hide');
        })
    }
}

let init_loan_form = () => {

    let loan_btn = document.querySelectorAll('.loan-archive');
    let load_arr = Array.prototype.slice.call(loan_btn);
    let exit_btn = document.getElementById('cancel-loan');

    if ( exit_btn != null ) {
       
        
        // time data
        let crt_val = new Date();
        let loan_tm = ( crt_val.getFullYear()  )+'-'+ ("0" + (crt_val.getMonth() + 1)).slice(-2) +'-'+ ("0" + crt_val.getDate()).slice(-2);
        let loan_mn = ( crt_val.getFullYear()  )+'-'+ ("0" + (crt_val.getMonth() + 1)).slice(-2) +'-'+ ("0" + crt_val.getDate()).slice(-2);
        

        // form data
        let head_dt = document.getElementById('archive-title-loan');
        let post_id = document.getElementById('archive-id');
        let user_id = document.getElementById('user-id');
        let loan_dt = document.getElementById('loan-date');
        let sche_dt = document.getElementById('schedule-date');
        let purp_dt = document.getElementById('loan-purposes');


        // form static value
        loan_dt.value = loan_tm;
        sche_dt.setAttribute('min', loan_mn);
        sche_dt.value = loan_mn;
        

        // open loan form and add new
        load_arr.forEach( elem => {

            elem.addEventListener('click', () => {
                
                let parents  = elem.parentNode.parentNode.parentNode;
                let gets_h3  = parents.querySelector('.row-title');

                // clear value
                purp_dt.value= '';
                user_id.value= '';

                // open form method
                document.getElementById('loan-method').classList.add('active');
                
                // form data preparatopm
                head_dt.innerText = gets_h3.innerText;
                post_id.value = elem.dataset.post;
                
            });

        });

        // close loan form
        exit_btn.addEventListener('click', () => {
            document.getElementById('loan-method').classList.remove('active');
        });
    }
}



class evrock_circulation{

    constructor() {

        if ( document.querySelector('.editer_archives') !== null )
        {
            this.parent = document.querySelector('.editer_archives');
            this.action();
        }

    }



    action(){

        let parent  = this.parent;
        let actions = parent.querySelectorAll('.fetching');

        actions.forEach( action => {

            action.addEventListener('click', (event)=> {

                let method = event.currentTarget.dataset.method;
                
                if ( method === 'circulation-serving' ) {
                    this.circulation_loan();
                }else if ( method === 'circulation-tracking' ) {
                    this.circulation_tracking();
                }
                else if ( method === 'circulation-history' ) {
                    circulation_history();
                }
            });
        });
    
    }

    circulation_loan() {
        alert('loan')
    }

    circulation_tracking() {
        alert('tracking')
    }

    circulation_history() {
        alert('history')
    }
}

