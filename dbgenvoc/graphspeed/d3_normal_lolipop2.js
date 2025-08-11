function normal_lolipop_dynamic_generation(genes_name){
  for(i=0;i<genes_name.length;i++){

    d3.select('#normal_lollipop_genes_tab')
      .appendHTML(`<li onclick="normal_openTab(event,'normal_${genes_name[i]}')" class="normal-tab tab ${i==0?'is-active':''}" id="normal_label_${i+1}">
                      <a>
                        <span class="icon is-small"><i class="fas fa-image" aria-hidden="true"></i></span>
                        <span>${genes_name[i]}</span>
                      </a>
                   </li>`);

    d3.select('#normal_lollipop_genes_content')
      .appendHTML(`<div id="normal_${genes_name[i]}" class="normal-content-tab" style="display:${i==0?'block':'none'}">
                      <div id="normal_lolipop_legend_${genes_name[i]}" class="d-flex justify-content-center"></div>

                      <div class="columns">
                            <div class="column"><div id="normal_lolipop_${genes_name[i]}"><div class="loader"></div></div></div>
                      </div>


                        <p id="normal_legend_text_${i}" style="display:none">Protein Domains</p>
                        <div id="normal_lolipop_label_${genes_name[i]}" class="d-flex justify-content-center"></div>                                  
                <br>   
		</div>`);    
  }

  $( document ).ready(function() {
      if(!_.isEmpty(genes_name)){
        normal_lolipop(arr, genes_name[0]);
      }
  });

}
