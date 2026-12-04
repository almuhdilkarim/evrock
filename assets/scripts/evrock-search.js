window.addEventListener("load", () => {
    search_side_init();
    search_base_init();
    search_base_load();
    search_term_init();
});


// search sidebar init
let search_side_init = () => {

    let master = document.querySelector('.search-menu');
    let opens  = document.querySelectorAll('.open-menu');
    let open   = Array.prototype.slice.call(opens);
    

    open.forEach( action => { 

        action.addEventListener('click', event => {
            let icons  = event.currentTarget.textContent;
            let target = event.currentTarget.dataset.target;
            master.querySelector('.'+target).classList.toggle('hide');

            if ( icons === '+') {
                action.innerText = '-';
            } else {
                action.innerText = '+';
            }

        });

    });
}


let search_base_init = () => {

    let init = document.querySelector('.load-master');

    init.addEventListener('click', event => {

        let http = new XMLHttpRequest();
        let term = event.currentTarget.dataset.term;

        // remove loadmore
        let panel = document.querySelector('.search-load-more');
        if ( panel != null ) { panel.remove(); }

        http.onreadystatechange = function() 
        {
            if (this.readyState == 4 && this.status == 200) 
            {
                // declare element 
                let base = document.getElementById("list-post"); 
                let node = document.createElement("section");
                
                // clear previous value
                base.innerHTML = '';
                
                // create and asign value 
                node.innerHTML = this.response;
                base.appendChild(node);

                // reset paged value
                search_params.page_now = 1;

                // init loadmore 
                search_base_load();
            }
        };
        http.open('POST', search_params.url , true);
        http.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        http.send('action='+search_params.base_init+'&page_now='+search_params.page_now);

        // clear
        term = null;
        http = null;
    })
}


let search_base_load = () => {
   
    let load = document.querySelector('.search-load-more');

    load.addEventListener('click', () => {
      
        let http = new XMLHttpRequest();
        http.onreadystatechange = function () {
            
            if (this.readyState == 4) {
                   
                load.remove();

                // create element for new post
                let base = document.getElementById("list-post"); 
                let node = document.createElement("div");
                node.innerHTML = this.response;
                base.appendChild(node);
              
                // renew value to paged params
                search_params.page_now++;
              
                search_base_load();
               
            }
        };
    
        http.open('POST', search_params.url , true);
        http.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        http.send('action='+search_params.base_load+'&page_now='+search_params.page_now);
    })
}


let search_term_init = () => {

    let inits = document.querySelectorAll('.load-data');
    let init  = Array.prototype.slice.call(inits);

    init.forEach( action => {

        action.addEventListener('click', event => {

            let http = new XMLHttpRequest();
            let term = event.currentTarget.dataset.term;

            // remove loadmore
            let panel = document.querySelector('.search-load-more');
            if ( panel != null ) { panel.remove(); }

            http.onreadystatechange = function() 
            {
                if (this.readyState == 4 && this.status == 200) 
                {
                    // declare element 
                    let base = document.getElementById("list-post"); 
                    let node = document.createElement("section");
                    
                    // clear previous value
                    base.innerHTML = '';
                   
                    // create and asign value 
                    node.innerHTML = this.response;
                    base.appendChild(node);    

                    // reset paged value
                    search_params.page_now = 1;

                    // init loadmore 
                    search_term_load();
                }
            };
            http.open('POST', search_params.url , true);
            http.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            http.send('action='+search_params.term_init+'&page_now='+search_params.page_now+'&term_id='+term);

            // clear
            term = null;
            http = null;
        })
    });
}


let search_term_load = () => {
   
    let load = document.querySelector('.search-load-more');

    if ( load == null ) {
        return;
    }

    let term = load.dataset.term;
    let page = search_params.page_now;

    load.addEventListener('click', () => {
        
        // remove old button
        document.querySelector('.search-load-more').remove();

        let http = new XMLHttpRequest();
        http.onreadystatechange = function() 
        {
            if (this.readyState == 4 && this.status == 200) 
            {
                // declare element 
                let base = document.getElementById("list-post"); 
                let node = document.createElement("section");
                
                // create and asign value 
                $data = this.response;

                if ( $data != null ) 
                {
                    node.innerHTML = this.response;
                } 
                else 
                {
                    // remove old button
                    document.querySelector('.search-load-more').remove();
                }
                base.appendChild(node);    

                // assign paged
                search_params.page_now++;
      
                // reinit function
                search_term_load();


            }
        };
        http.open('POST', search_params.url , true);
        http.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        http.send('action='+search_params.term_load+'&page_now='+page+'&term_id='+term);

        // init loadmore 
        // page++
    })
}