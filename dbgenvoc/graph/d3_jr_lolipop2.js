function jr_lolipop_dynamic_generation(genes_jr){

    for(i=0;i<genes_jr.length;i++){

      d3.select('#jr_lollipop_genes_tab')
        .appendHTML(`<li onclick="jr_openTab(event,'jr_${genes_jr[i]}')" class="jr-tab tab ${i==0?'is-active':''}" id="jr_label_${i+1}">
                        <a>
                          <span class="icon is-small"><i class="fas fa-image" aria-hidden="true"></i></span>
                          <span>${genes_jr[i]}</span>
                        </a>
                     </li>`);

      d3.select('#jr_lollipop_genes_content')
        .appendHTML(`<div id="jr_${genes_jr[i]}" class="jr-content-tab" style="display:${i==0?'block':'none'}">
                        <div id="jr_lolipop_legend_${genes_jr[i]}" class="d-flex justify-content-center"></div>
<br>
                        <div id="lolipop_jr_legend_${genes_jr[i]}" class="d-flex justify-content-center"></div>

                        <div class="columns">
                              <div class="column"><div id="jr_lolipop_${genes_jr[i]}"><div class="loader"></div></div></div>
                        </div>


                          <p id="jr_legend_text_${i}" style="display:none">Protein Domains</p>
                          <div id="jr_lolipop_label_${genes_jr[i]}" class="d-flex justify-content-center"></div>                                  
                     </div>`);    
    }

    $( document ).ready(function() {
        if(!_.isEmpty(genes_jr)){
          jr_lolipop(disjr, genes_jr[0]);
        }
    });

}

