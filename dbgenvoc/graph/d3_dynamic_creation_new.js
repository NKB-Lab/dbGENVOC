    d3.selection.prototype.appendHTML =
    function(HTMLString) {
      return this.select(function() {
        return this.appendChild(
          document.importNode(
            new DOMParser().parseFromString(HTMLString, 'text/html').body.childNodes[0], true)
          );
      });
    };

  function cleanArray(actual) {
    var newArray = new Array();
    for (var i = 0; i < actual.length; i++) {
      if (actual[i]) {
        newArray.push(actual[i]);
      }
    }
    return newArray;
  }

  var Total_entries = arr.variant_type.length;
    var color_scheme =  [ '#55C6A9', '#FFA500', '#0F4C81', '#CD212A', '#4A5335', '#798EA4', '#FA7A35', '#00758F', '#EDD59E', '#E8A798', 
                          '#9B4722', '#6B5876', '#B89B72', '#282D3C', '#9B9700', '#A09998', '#8dd3c7', '#ffffb3', '#bebada', '#fb8072',
                          '#80b1d3', '#fdb462', '#b3de69', '#fccde5', '#922329', '#bc80bd', '#ccebc5', '#ffed6f', '#1CE6FF', '#FF4A46', 
                          '#FFFF00', '#A30059', '#0000A6', '#B79762', '#4FC601', '#FF2F80', '#00C2A0', '#300018', '#7900D7', '#A4E804' ]; 
  var genes_name = _.uniq(_.map(arr.gene,d=>d));
  var data1=_.orderBy(_.values(_.groupBy(arr.variant_class)).map(d => ({name: d[0], count: d.length})),'count','desc');
  var data1_tooltip=_.values(_.groupBy(arr.variant_class)).map(d => ({name: d[0], count: d.length}));
  var diff_lolipop_snp_loc=new Array();
  var diff_lolipop_snp_loc1=new Array();
  var lolipop_remove=new Array();
  var diff_gene_variant=new Array();

  for(i=0;i<genes_name.length;i++){
    diff_lolipop_snp_loc[i]=_.map(_.groupBy(_.map(_.map(arr.gene,((e, z) => e === genes_name[i] ? z : '')).filter(String),p=>arr.protein_change[p])),d => ({name:d[0],count: d.length}));
    diff_lolipop_snp_loc1[i]=_.orderBy(_.map(_.groupBy(_.map(cleanArray(_.map(_.map(arr.gene,((e, z) => e === genes_name[i] ? z : '')).filter(String),p=>arr.protein_change[p].match(/\d+/g))),d=>+d[0])),d=>({loc:d[0],count:d.length})),'count','desc');
    lolipop_remove[i]=_.isEmpty(diff_lolipop_snp_loc1[i])?1:0;
    diff_gene_variant[i]=_.map(arr.gene,(e,z)=> e===genes_name[i]?z:'').filter(String);
  }

  var snp_num1=_.map(arr.protein_change,d=>d.match(/\d+/g)==null?'nothing':+d.match(/\d+/g)[0]);
  var for_label=_.map(diff_lolipop_snp_loc1,d=>_.map(d,d1=>_.map(snp_num1,(d2,i)=>d2==d1.loc?i:'').filter(String)));
  var type_of_variant1=_.map(for_label,d=>_.map(d,d1=>_.map(d1,d2=>arr.variant_class[d2])));
  var color_scheme1=_.map(type_of_variant1,d=>_.map(d,d1=>_.uniq(d1).length>1?10:+_.map(data1_tooltip,(d2,i)=>d2.name===d1[0]?i:'').filter(String)));

  for(i=0;i<genes_name.length;i++){
      if(genes_name.length>1){
        d3.select('#gene_color').appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${color_scheme[i]};"> ${genes_name[i]} </span>`);
      }

      d3.select('#lollipop_genes_tab').appendHTML(`<li onclick="openTab(event,'${genes_name[i]}')" class="tab ${i==0?'is-active':''}" id="label_${i+1}">
                                      <a>
                                      <span class="icon is-small"><i class="fas fa-image" aria-hidden="true"></i></span>
                                      <span>${genes_name[i]}</span>
                                      </a>
                                      </li>`);  

      d3.select('#lollipop_genes_content').appendHTML(`<div id="${genes_name[i]}" class="content-tab" style="display:${i==0?'block':'none'}">
                                        <div id="lolipop_legend_${genes_name[i]}" class="d-flex justify-content-center">
                                        </div>

                                        <div class="columns">
                                        <div class="column"><div id="lolipop_${genes_name[i]}"><div class="loader"></div></div></div>
                                        </div>


                                        <p id="legend_text_${i}" class="d-flex justify-content-center" style="display:none">Protein Domains</p>
                                        <div id="lolipop_label_${genes_name[i]}" class="d-flex justify-content-center">
                                        </div>                                  
                                      </div>`);  
  }

    if(!_.isEmpty(lolipop_remove.filter(d=>d))) {
      // var remove = _.map(genes_name,(d,i)=>d==(_.xor(pfam_result.gene,_.uniq(arr.gene)))?i:'').filter(String);
      var row_number=_.map(lolipop_remove,(d,i)=>d==1?i:'').filter(String);
      for(i=0;i<row_number.length;i++){
        $(`#label_${row_number[i]+1}`).remove();
        $(`#${genes_name[row_number[i]]}`).remove();
      }
      genes_name=_.map(lolipop_remove,(d,i)=>d?'':genes_name[i]).filter(String);
      // genes_name=_.intersection(pfam_result.gene,genes_name);
      if(_.isEmpty(genes_name)){
        $('#lollipop_genes_tab').remove();
        $('#lollipop_genes_content').remove();
      }
    }

    $( document ).ready(function() {
        if(!_.isEmpty(genes_name)){
          lolipop(genes_name[0]);
        }
    });

    function openTab(evt, tabName) {
      var i, x, tablinks;
      x = document.getElementsByClassName("content-tab"); 
      for (i = 0; i < x.length; i++) {
          x[i].style.display = "none";
      }
      tablinks = document.getElementsByClassName("tab");
      for (i = 0; i < x.length; i++) {
          tablinks[i].className = tablinks[i].className.replace(" is-active", "");
      }
      document.getElementById(tabName).style.display = "block";
      evt.currentTarget.className += " is-active";

      if(flag[_.map(genes_name,(d,i)=>d==tabName?i:'').filter(String)]==0 || flag[_.map(genes_name,(d,i)=>d==tabName?i:'').filter(String)]==-1){  
        lolipop(tabName);
      }

    }

