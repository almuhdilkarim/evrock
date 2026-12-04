
/***  METHOD - AJAX */
class ajax{


    constructor() {

        this.runits();

    }

    runits() {

        // prevent submit button default action
        let submits = Array.prototype.slice.call( document.querySelectorAll('.fetching'));
        submits.forEach( submit => {
            submit.addEventListener( 'click', (event) => {
                event.preventDefault();
            })
        });
    }

    secure( $input ) {

        let data = btoa(JSON.stringify($input));

        return new Promise((resolve) => {
            let http = new XMLHttpRequest();
            http.onreadystatechange = function () 
            {
                if (this.readyState == 4 && this.status == 200) 
                {
                    resolve( JSON.parse( this.response ) ); 
                }
            };
            http.open('POST', rozard.url , true);
            http.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            http.send('action='+rozard.method+'&security='+rozard.key+'&request='+data+'&mode=secure');
        });
    }

    plain( $input ) {

        let data = btoa(JSON.stringify($input));

        return new Promise((resolve) => {
            let http = new XMLHttpRequest();
            http.onreadystatechange = function () 
            {
                if (this.readyState == 4 && this.status == 200) 
                {
                    resolve( JSON.parse( this.response ) ); 
                }
            };
            http.open('POST', rozard.url , true);
            http.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            http.send('action='+rozard.method+'&nonce='+rozard.nonce+'&request='+data+'&mode=plain');
        });
    }


}


/***  METHOD - MODALS */
class modals{

    constructor() {

        let element = Array.prototype.slice.call( document.querySelectorAll('.modal-open') ); 

        element.forEach( init => {
           
            init.addEventListener( 'click', (event)=> {

                let target = event.currentTarget.dataset.target;
                let modal  = document.getElementById(target);
                let close  = modal.querySelector('.btn-clear');
                let clear  = modal.querySelector('.modal-overlay');
                
                // open modal
                modal.classList.add('active');

                // close modal
                close.addEventListener('click', ()=> {
                    modal.classList.remove('active');
                });

                clear.addEventListener('click', ()=> {
                    modal.classList.remove('active');
                });

            });
        });
    }
}



/***  METHOD - COLOR */
class color{

    constructor( data ) {

        if ( data === 'dark' ) 
        {
            this.dark_color();
        }
        else
        {
            this.all_color();
        }
    }

    all_color() {

        return "#" + ("00000" + Math.floor(Math.random() * Math.pow(16, 6)).toString(16)).slice(-6);
    }


    dark_color() {
        let color = "#";
        for (let i = 0; i < 3; i++)
            color += ("0" + Math.floor(Math.random() * Math.pow(16, 2) / 2).toString(16)).slice(-2);
        return color;
    }
}


/***  SECTION - FIELD */
class rozard_field{

    constructor(){

        // core : field post, field user and field term
        this.init_cores   = Array.prototype.slice.call( document.querySelectorAll('.field.post, .field.taxo, .field.user ') );
        
        // upload : field post, field user and field term
        this.init_upload = Array.prototype.slice.call( document.querySelectorAll('.field.upload') );

        // init function
        this.cores();
        this.upload();
    }

    cores() {

        this.init_cores.forEach( parent => {

            let list   = parent.querySelector('.select-list');
            let base   = parent.querySelector('.default');
            let value  = parent.querySelector('.value');
            let action = parent.querySelector('.action');
            let search = parent.querySelector('.searching');
            let result = parent.querySelector('.result');
          
            let chips = Array.prototype.slice.call( parent.querySelectorAll('.chip') ); 
            let items = Array.prototype.slice.call( parent.querySelectorAll('.selecting') ); 
            
            parent.querySelector('.action').addEventListener('click', function() {
                
                // open select 
                list.classList.remove('hide');

                // close select
                document.addEventListener('click', function(event) {
                    if ( ! parent.contains(event.target)  ) {
                        list.classList.add('hide');
                    }
                });

                // search value
                search.addEventListener( 'keyup', async ( event ) => {

                    if ( event.currentTarget.value.length >= 3 ) 
                    {

                        let type  = event.currentTarget.dataset.type;
                        let data  = event.currentTarget.dataset.model;
                        let send  = new ajax();
                        let input = {
                            type : event.currentTarget.dataset.type,
                            query: event.currentTarget.dataset.refs,
                            value: event.currentTarget.value,
                        };
                        let rest   = await send.secure( input );
                        console.log(rest);

                        if ( rest !== 'empty-results' ) {

                            // hide base search value
                            base.classList.add('hide');

                            // refresh result element
                            result.innerText = '';

                            // render ajax result to listing
                            rest.forEach( list => {


                                let lister = parent.querySelector('#select-template').content.cloneNode(true);
                                let select = lister.querySelector('.selecting');

                                if ( type === 'post' ) 
                                {
                                    select.dataset.value = list[0];
                                    select.innerText = list[2];
                                }
                                else if ( type === 'taxo' )
                                {
                                    select.dataset.value = list[0];
                                    select.innerText = list[1];
                                } 
                                else if ( type === 'user' )
                                {
                                    select.dataset.value = list[1]['ID'];
                                    select.innerText = list[1]['display_name'];
                                } 
                                result.appendChild(select);
                            })

                            // selecting method
                            let selects  = Array.prototype.slice.call( parent.querySelectorAll('.selecting') ); 
                            
                            selects.forEach( select => { select.addEventListener( 'click', (event)=> {

                                // clear element
                                result.innerText = '';
                                search.value = '';
                                base.classList.remove('hide');
                                list.classList.add('hide');

                                if ( data === 'single' )            // selecting method for single data mode
                                {
                                    value.value  = event.currentTarget.dataset.value;
                                    action.value = event.currentTarget.innerText;
                                }
                                else if (data === 'multiple' )      // selecting method for multiple data mode
                                {
                                    // set value and render choosen item
                                    if ( value.value.length == 0  ) 
                                    {
                                        value.value = event.currentTarget.dataset.value;
                                        render_chips(parent, select);      // render chips
                                    }
                                    else
                                    {
                                        let current_value = event.currentTarget.dataset.value;
                                        let value_before  = value.value;
                                        let array_values  = value_before.split(",");

                                        if ( array_values.includes(current_value) !== true )  
                                        {
                                            value.value = value_before+','+current_value;
                                            render_chips(parent, select);  // render chips
                                        }
                                    }
                                }
                                else
                                {
                                    console.error('Data model is undefined');
                                }
                                
                            }); });
                        }
                        else 
                        {
                            console.error('Data result is empty');
                        }
                    }
                    else
                    {
                        // hide base search value
                        base.classList.remove('hide');

                        // refresh result element
                        result.innerText = '';

                    }
                })

                // select value
                items.forEach( select => { select.addEventListener( 'click', (event)=> {
                    
                    // clear element
                    result.innerText = '';
                    search.value = '';
                    base.classList.remove('hide');
                    list.classList.add('hide');

                    // set choosed value
                    if ( event.currentTarget.dataset.model === 'single' )            // selecting method for single data mode
                    {
                        value.value  = event.currentTarget.dataset.value;
                        action.value = event.currentTarget.innerText;
                    }
                    else if ( event.currentTarget.dataset.model === 'multiple' )      // selecting method for multiple data mode
                    {
                        // set value and render choosen item
                        if ( value.value.length == 0  ) 
                        {
                            value.value = event.currentTarget.dataset.value;
                            render_chips(parent, select);      // render chips
                        }
                        else
                        {
                            let current_value = event.currentTarget.dataset.value;
                            let value_before  = value.value;
                            let array_values  = value_before.split(",");

                            if ( array_values.includes(current_value) !== true )  
                            {
                                value.value = value_before+','+current_value;
                                render_chips(parent, select);  // render chips
                            }
                        }
                    }
                }); });

            });

            // drawing existing chips
            if ( parent.querySelector('.chip') !== null ) 
            {
                chips.forEach( chip => {
                    let getcol  = new color();
                    let becolor = getcol.dark_color();
                    chip.setAttribute( 'style', 'background-color:'+becolor+';' );
                });
            } 
        })

        // displying choosen item on multiple value data 
        function render_chips(parent, select) {

            let choose = parent.querySelector('.choosen');

            // template
            let getcol  = new color();
            let becolor = getcol.dark_color();
            const chips = document.createElement("div");
            const bulps = document.createElement("p");
            const title = document.createElement("p");
            const close = document.createElement("a");
           
            // main chip element 
            chips.classList.add('chip');
            chips.setAttribute( 'style', 'background-color:'+becolor+';' );

            // title chip element 
            title.classList.add('title');
            title.innerText = select.innerText;

            // bulp chip element 
            bulps.classList.add('bulp');
            bulps.innerText = title.innerText .charAt(0);
            
            // button chip close 
            close.classList.add('btn', 'btn-clear');
            close.dataset.id = select.dataset.value;
            close.setAttribute('aria-label', 'Close"');
            close.setAttribute('role', 'button"');

            // generate element
            chips.appendChild(bulps);
            chips.appendChild(title);
            chips.appendChild(close);
            choose.appendChild(chips);

            // remove chipst init
            remove_chips( parent );
            
        }

        function remove_chips( parent ) {

            let chips = Array.prototype.slice.call( parent.querySelectorAll('.chip') );

            chips.forEach( chip => { 

                let action = chip.querySelector('.btn-clear');
                
                action.addEventListener( 'click', () => {

                    let value_element = parent.querySelector('.value');
                    let delete_value  = action.dataset.id;
                    let current_value = value_element.value;
                    let array_values  = current_value.split(",");

                    array_values.forEach( function (value, i) {
                        if ( value === delete_value ) {
                            array_values.splice(i,1);
                        }
                    })

                    value_element.value = array_values;
                    chip.remove();

                }); 
            });
        }
    }


    
}


/***  SECTION - LOTTIE */
class rozard_lottie{

    constructor (style, target, url  ) {

        this.style  =  style;
        this.target =  target;
        this.url    =  url;
        this.render();
    }

    render() {
     
        // start render element
        let player     = document.querySelector('.'+this.target);
        let container  = document.createElement("div");
        let animater   = document.createElement("lottie-player");

        // clear element to prevent dupilicate render
        player.innerText = '';

        // build lottie element
        animater.setAttribute('src', this.url);
        animater.setAttribute('background', 'transparent');
        animater.setAttribute('speed', '1');
        animater.setAttribute('loop', '');
        animater.setAttribute('autoplay', '');
        container.appendChild(animater);

        // assign lottie element
        container.setAttribute('class', this.style);
        player.appendChild(container);
        
    }
}


/***  SECTION - TABS */
class rozard_tabs {

    constructor(){

        let starter = document.querySelectorAll('.rozard-form');
        let arrster =  Array.prototype.slice.call(starter);

        arrster.forEach( tabs => {

            if ( tabs.querySelector('.tab-content') !== null ) {
                tabs.querySelector('.tab-content').classList.add('active');
                this.action_tab();
            }

            if ( tabs.querySelector('.module-content') !== null ) {
                tabs.querySelector('.module-content').classList.add('active');
                this.module_tab();
            }
        });
    }


    action_tab() {

        let inits = document.querySelectorAll('.rozard-form');
        let array = Array.prototype.slice.call(inits);

        array.forEach( parent => {
            
            let action = parent.querySelectorAll('.tab-item');
            let act_ar = Array.prototype.slice.call(action);

            act_ar.forEach( action => {
                action.addEventListener( 'click', (event)=>  {
                    let target = parent.querySelector('#'+event.currentTarget.dataset.target );

                    this.close_tab( parent );

                    target.classList.add('active');
                    action.classList.add('active');
                })
            });
        });
    }


    close_tab( $parent ) {

        let action = $parent.querySelectorAll('.tab-item');
        let act_ar = Array.prototype.slice.call(action);
        
        act_ar.forEach( action => {
            action.classList.remove('active');
        })

        
        let content = $parent.querySelectorAll('.tab-content');
        let arr_con = Array.prototype.slice.call(content);

        arr_con.forEach( elem => {
            elem.classList.remove('active');
        })
    }

    module_tab() {
        let inits = document.querySelectorAll('.module-tab');
        let array = Array.prototype.slice.call(inits);

        array.forEach( action => {

            action.addEventListener( 'click', (event)=>  {


                let target = document.querySelector('#'+event.currentTarget.dataset.target );

                this.module_close();

                target.classList.add('active');
                action.classList.add('active');
            })

        });
    }

    module_close() {

        let action = document.querySelectorAll('.module-tab');
        let act_ar = Array.prototype.slice.call(action);
        
        act_ar.forEach( action => {
            action.classList.remove('active');
        })

        let content = document.querySelectorAll('.module-content');
        let arr_con = Array.prototype.slice.call(content);

        arr_con.forEach( elem => {
            elem.classList.remove('active');
        })
    }


    
}


/***  PAGES - MODULE  */
class rozard_module {

    constructor() {

        if ( document.querySelector( '.rozard-module' ) !== null )
        {
            let array = Array.prototype.slice.call(document.querySelectorAll('.module-icon'));

            array.forEach( icon => {
                let getcol  = new color();
                let becolor = getcol.dark_color();
                icon.setAttribute( 'style', 'background-color:'+becolor+';' );
    
            })
        }
    }
}


/***  PAGES - TAXVIEW  */
class rozard_editer {


    constructor() {

        if ( document.querySelector( '.editer-main' ) !== null )
        {
            this.runits();
            this.asside();
        }
    }


    titles( title ) {
        let main = document.querySelector('.divider.list');
        main.dataset.content = title ;
    }


    runits() {

        let home = document.querySelector('.main-home');
        let open = document.querySelector('.searchs-on');
        let exit = document.querySelector('.search-off');

        let search = document.querySelector('.editer-search');
        let sinput = search.querySelector('.search');
        let action = search.querySelector('.action');
        let sections = Array.prototype.slice.call (document.querySelectorAll('.editer-module'));


        // load default page
        this.method('based', 'default');


        // home method
        home.addEventListener('click', ()=> {
            
            // set title
            this.titles('HOME');

            // load default content
            this.method('based', 'default');

            // open main module
            sections.forEach( section => {
                section.classList.remove('active');
            })
            document.getElementById('module-editer-main').classList.add('active');

            // hide search element
            if ( ! search.classList.contains('hide') ) {
                search.classList.add('hide');
            }
        });


        // open search panel
        open.addEventListener( 'click', () => {

            // set title
            this.titles('SEARCH');

            // open main module
            sections.forEach( section => {
                section.classList.remove('active');
            })
            document.getElementById('module-editer-main').classList.add('active');

            // clear value
            sinput.value = '';

            if ( search.classList.contains('hide') ) {
                search.classList.remove('hide');
                new rozard_lottie('search-start', 'editer-main', rozard.lottie+'search.json' );
            } else {
                search.classList.add('hide');
                this.method('based', 'default');
            }

        });


        // close search panel
        exit.addEventListener( 'click', () => {
            search.classList.add('hide');
            this.method('based', 'default');
        });
        

        // search using click event
        action.addEventListener( 'click', () => {

            // open main module
            sections.forEach( section => {
                section.classList.remove('active');
            })
            document.getElementById('module-editer-main').classList.add('active');


            this.method('search', sinput.value);
        });


        // search using enter key press
        sinput.addEventListener("keyup", (event)=> {
            if (event.keyCode === 13) {
                action.click();
            }
        });
    }


    asside() {

        let dataact  =  document.querySelector('.data-action');
        let trasher  = Array.prototype.slice.call( document.querySelectorAll('.trasher') ); 
        let formats  = Array.prototype.slice.call( document.querySelectorAll('.formats') );
        let modules  = Array.prototype.slice.call( document.querySelectorAll('.modules') );
        let dropmenu = Array.prototype.slice.call( document.querySelectorAll('.dropmenu') );
        let sections = Array.prototype.slice.call (document.querySelectorAll('.editer-module'));

        //  menu method  
        dropmenu.forEach( dropdown => {
            let taxolist = dropdown.querySelector('li');
            const close  = document.createElement("i");
            close.classList.add('ti-angle-down', 'dropdown');
            taxolist.insertBefore(close, taxolist.firstChild);
        })


        // trash method
        trasher.forEach( remove => {

            remove.addEventListener('click', (event)=> {
              
                let format = event.currentTarget.dataset.format;

                // set title
                this.titles('TRASH - '+ format);

                // open main module
                sections.forEach( section => {
                    section.classList.remove('active');
                })
                document.getElementById('module-editer-main').classList.add('active');

                // start ajax
                this.method( 'trashs', format );
            });
        });


        // data action
        dataact.addEventListener('click', ()=> {
            document.querySelector('.main-home').click();
        })


        // format method 
        formats.forEach( item => {
            item.addEventListener('click', (event)=> {
                // start ajax request
                this.method('format', event.currentTarget.dataset.format);

                // open main module
                sections.forEach( section => {
                    section.classList.remove('active');
                })
                document.getElementById('module-editer-main').classList.add('active');
            });
        });


        // terms method  
        dropmenu.forEach( parent => {

            let taxolist = parent.querySelector('li');
            let dropdown = parent.querySelector('.dropdown');
            let taxoname = taxolist.className;
            let taxosubs = Array.prototype.slice.call( parent.querySelectorAll('a') );
            
            // taxmenu mainmenu method
            dropdown.addEventListener('click', () => {
                if ( dropdown.classList.contains( 'ti-angle-down' ) ) {
                    dropdown.classList.remove('ti-angle-down');
                    dropdown.classList.add('ti-angle-up' );
                    taxolist.querySelector('ul').classList.add('active');
                }else{
                    dropdown.classList.remove('ti-angle-up');
                    dropdown.classList.add('ti-angle-down' );
                    taxolist.querySelector('ul').classList.remove('active');
                }
            });

            // taxmenu submenu method
            taxosubs.forEach( action => {
    
                action.addEventListener( 'click', ( event ) => {
                    
                    // prevent link
                    event.preventDefault();
    
                    // open child menu
                    let next_sibling = event.currentTarget.nextElementSibling;
                    if ( next_sibling !== null ) 
                    {
                        next_sibling.classList.toggle('active');
                    }
                   
                    // get taxonomy slug
                    let regex = new RegExp("^https?:\\/\\/[A-Za-z0-9:.]*([\\/]{1}.*\\/?)$", '')
                    let urls  = event.currentTarget.getAttribute('href');
                    let taxid ; // taxonomy slug name
    
                    if (( taxid = regex.exec(urls)) !== null ) 
                    {
                        // The result can be accessed through the `taxid`-variable.
                        taxid.forEach((match) => {
                            let step_1 = match.replace( '/'+taxoname+'/' ,'');
                            let step_2 = step_1.replace( '/' ,'');
                            taxid = step_2;
                        });
                    }

                    // set title
                    this.titles('FILTER - '+ taxoname +' / '+ taxid );

                    // scroll to top
                    document.getElementById('page-content').scrollIntoView();

                    // start ajax request
                    let taxofield = [taxoname, taxid];
                    this.method('taxact', taxofield );
                });
            });


            // open main module
            sections.forEach( section => {
                section.classList.remove('active');
            })
            document.getElementById('module-editer-main').classList.add('active');
        });


        // modules method
        modules.forEach( module => {

            module.addEventListener('click', (event)=> {

                this.titles(event.currentTarget.dataset.section+' - '+event.currentTarget.textContent);

                // close all module tab
                sections.forEach( section => {
                    section.classList.remove('active');
                })

                // activate tab
                document.getElementById(event.currentTarget.dataset.module).classList.add('active');

            });
        });
    }


    async method( method, keyword ) {

        // ajax variable
        let ajaxer = new ajax();
        let request;
        let results;

        // method initialize
        if ( method === 'based' ) 
        {
            request = { 
                type : 'post', 
                query: {
                    post_type : rozard.format,
                    posts_per_page : rozard.maxlist,
                }, 
            };
        }
        else if ( method === 'search' ) 
        {
            request = { 
                type : 'post', 
                query: {
                    post_type : rozard.format,
                    posts_per_page : rozard.maxlist,
                },
                value : keyword, 
            };
        }
        else if ( method === 'format' )
        {
            request = { 
                type : 'post', 
                query: {
                    post_type : [ keyword ],
                    posts_per_page : rozard.maxlist,
                }, 
            };
        }
        else if ( method === 'taxact' )
        {
            request = { 
                type : 'post', 
                query: {
                    post_type : rozard.format,
                    posts_per_page : rozard.maxlist,
                    taxname : keyword[0],
                    taxmeta : 'slug',
                    taxterm : keyword[1] ,
                }, 
            };
        }
        else if ( method === 'trashs' )
        {
            request = { 
                type : 'post', 
                query: {
                    post_type :  [ keyword ],
                    posts_per_page : rozard.maxlist,
                    post_status : 'trash',
                }, 
            };
        }
        else if ( method === 'loader' )
        {
            this.method_loader( value );
            results = await ajaxer.secure( request );
        }
        else
        {
            console.error('undefined method');
        }

        // result render
        results = await ajaxer.plain( request );
        // console.table(results);
        if ( results === 'not-found' ) {
            this.failed();
        } else {
            this.render( results, method );
        }
    }


    render( post_data, method ) {
        
        let loading  = document.querySelector('.editer-main');
        loading.innerText = '';

        post_data.forEach( posting => {

            // element data
            const list   = document.createElement("li"); 
            const dates  = document.createElement("div"); 
            const date   = document.createElement("div"); 
            const month  = document.createElement("div"); 
            const post   = document.createElement("div"); 
            const type   = document.createElement("cite"); 
            const title  = document.createElement("h2"); 
            const action = document.createElement("div"); 
            const edit   = document.createElement("a"); 
            const view   = document.createElement("a"); 
            const trash  = document.createElement("a");
            const restore = document.createElement("a");
            const purge  = document.createElement("a");

            // time data
            let time = new Date(posting[5]);
            let bulan = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

            // class assigment
            list.classList.add('list' ,'d-flex', 'shadow');
            dates.classList.add('dates');
            date.classList.add('date');
            month.classList.add('month');
            post.classList.add('post');
            title.classList.add('title');
            action.classList.add('action' ,'d-flex');
            view.classList.add('exec', 'view', 'ti-layers');
            edit.classList.add('exec', 'edit', 'ti-pencil');
            trash.classList.add('exec', 'trash', 'ti-trash');
            purge.classList.add('exec', 'purge', 'ti-close');
            restore.classList.add('exec', 'restore', 'ti-trash');

            // data assigned
            date.innerText  = time.getDate();
            month.innerText = bulan[time.getMonth()];
            title.innerText = posting[2];
            type.innerText  = posting[4];
            edit.innerText  = 'Edit' ;
            edit.setAttribute('href', 'post.php?post='+ posting[0]+'&action=edit' );
            view.innerText  = 'View';
            view.setAttribute('data-post', posting[0]);
            trash.innerText = 'Trash';
            trash.setAttribute('href', posting[7]);
            purge.innerText = 'Delete';
            purge.setAttribute('href', posting[8]);
            restore.innerText = 'Restore';
            restore.setAttribute('href', posting[9]);

            // element builds
            loading.appendChild(list);
            list.appendChild(dates);
            list.appendChild(post);
            list.appendChild(action);
            dates.appendChild(date);
            dates.appendChild(month);
            post.appendChild(title);
            post.appendChild(type);
            action.appendChild(view);

            // action render
            if ( method === 'trashs' ) 
            {
                action.appendChild(restore);
                action.appendChild(purge);
            }
            else
            {
                action.appendChild(edit);
                action.appendChild(trash);
            }
        });

        // init reader action
        this.reader();
    }


    loader() {

    }


    reader() {

        let readers = Array.prototype.slice.call(document.querySelectorAll('.exec.view'));
        let closes  = Array.prototype.slice.call(document.querySelectorAll('.btn-clear'));   

        let modal  = document.getElementById('editer-reader');
        let metas  = modal.querySelector('.metadata');
        let prevs =  modal.querySelector('.reader-content');

        readers.forEach( reader => {
            reader.addEventListener('click', async (event)=> {

                // open reader
                modal.classList.add('active');

                // prepare reader data
                let ajaxing = new ajax();
                let request = { 
                    type : 'post', 
                    query: {
                        post_type : rozard.format,
                        p         : event.currentTarget.dataset.post,
                    },
                    reader : 'archive-file', 
                };
                let results = await ajaxing.plain( request );

                console.table(results);

                results.forEach( post => {

                    // render data tile
                    modal.querySelector('.data-title').innerText = post[2];

                    // render preview
                   
                    if ( post[1].length > 2 ) {

                        // render pdf
                        if ( post[1].includes("pdf") ) {
                            let player  = document.createElement("iframe");
                            player.src =  post[1];
                            player.classList.add('preview');
                            prevs.appendChild(player);
                        }
                    }
                    else
                    {
                        new rozard_lottie('no-data', 'reader-content',  rozard.lottie+'no-data.json' );
                    }

                    // render post metadata 
                    // https://javascript.plainenglish.io/how-to-loop-through-a-javascript-associative-array-object-da48298da899
                    const post_meta = post[6];
                    Object.entries(post_meta).forEach(( [key, value]) => {

                        
                        if (! key.includes('_') ) {

                            // prepare  elememt
                            let list = document.createElement("li");
                            let name = document.createElement("p");
                            let vals = document.createElement("p");

                            // assign value
                            list.classList.add('meta-item', 'd-flex');
                            name.innerText = key.replace(/-/g, " "); ;
                            name.classList.add('meta-key');
                            vals.innerText = value;

                            // render element
                            metas.appendChild(list);
                            list.appendChild(name);
                            list.appendChild(vals);
                        }
                    });
                })
            });
        });

        closes.forEach( close => {
            close.addEventListener('click', (event)=> {

                // clear reader data
                metas.innerText = '';
                prevs.innerText = '';

                modal.classList.remove('active');
            });
        });

    }

    failed() {
        new rozard_lottie('test', 'editer-main',  rozard.lottie+'404.json' );
    }

}


/***  LOAD ALL MODULE  */
window.addEventListener("load", () => {

   

    // section field
    new rozard_field;


    // module pages
    new rozard_module;

    // taxview pages
    new rozard_editer;


    // method
    new modals;

    // select cores
    new rozard_tabs;

});