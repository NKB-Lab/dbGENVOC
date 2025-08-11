function disease_lolipop_dynamic_generation(genes_name){

    for(i=0;i<genes_name.length;i++){

      d3.select('#disease_lollipop_genes_tab')
        .appendHTML(`<li onclick="disease_openTab(event,'disease_${genes_name[i]}')" class="disease-tab tab ${i==0?'is-active':''}" id="disease_label_${i+1}">
                        <a>
                          <span class="icon is-small"><i class="fas fa-image" aria-hidden="true"></i></span>
                          <span>${genes_name[i]}</span>
                        </a>
                     </li>`);

      d3.select('#disease_lollipop_genes_content')
        .appendHTML(`<div id="disease_${genes_name[i]}" class="disease-content-tab" style="display:${i==0?'block':'none'}">
                        <div id="disease_lolipop_legend_${genes_name[i]}" class="d-flex justify-content-center"></div>
<br>
                        <div id="lolipop_disease_legend_${genes_name[i]}" class="d-flex justify-content-center"></div>

                        <div class="columns">
                              <div class="column"><div id="disease_lolipop_${genes_name[i]}"><div class="loader"></div></div></div>
                        </div>


                          <p id="disease_legend_text_${i}" style="display:none">Protein Domains</p>
                          <div id="disease_lolipop_label_${genes_name[i]}" class="d-flex justify-content-center"></div>                                  
                     </div>`);    
    }

    $( document ).ready(function() {
        if(!_.isEmpty(genes_name)){
          disease_lolipop(dis, genes_name[0]);
        }
    });

}

