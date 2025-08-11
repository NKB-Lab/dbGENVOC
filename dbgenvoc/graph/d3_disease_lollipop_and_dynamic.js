// function lollipop_graph(arr, Structure){
    // The arguments of this function will include arr and Structure
    function disease_openTab(evt, tabName) {
      var i, x, tablinks;
      x = document.getElementsByClassName("disease-content-tab"); 
      for (i = 0; i < x.length; i++) {
          x[i].style.display = "none";
      }
      tablinks = document.getElementsByClassName("disease-tab");
      for (i = 0; i < x.length; i++) {
          tablinks[i].className = tablinks[i].className.replace(" is-active", "");
      }
      document.getElementById(tabName).style.display = "block";
      evt.currentTarget.className += " is-active";

      tabName = tabName.replace('disease_','');
      if(disease_flag[_.map(genes_name,(d,i)=>d==tabName?i:'').filter(String)]==0){  
        disease_lolipop(tabName);
      }

    }


    function disease_lolipop(gene_name){
      var index = _.map(genes_name,(d,i)=>d===gene_name?i:'').filter(String);
      var index2 = _.map(pfam_result.gene,(d,i)=>d===gene_name?i:'').filter(String);
      if(_.isEmpty(index2)){
        d3.select(`#disease_lolipop_${gene_name} > .loader`).remove();
        d3.select(`#disease_lolipop_${gene_name}`).html('<p>Non-annotated gene & uniprot id unavailable</p>')  
        return 0;          
      }

      var ourData = Structure[index2];
      var data = ourData;
      var protein_length = data.length;
      var gene_loc = _.map(arr.gene, (d,i)=>d==gene_name?i:'').filter(String);
      var regions = data.regions;
      var region_color = _.uniq(_.map(regions,d=>d.colour));
      var region_text = _.uniq(_.map(regions,d=>d.text));
      var regions_start = _.map(data.regions,d=>d.aliStart);
      var regions_end = _.map(data.regions,d=>d.aliEnd);
      var tick_values = _.concat(0,regions_start,regions_end,data.length);
      var remove_rows = _.map(diff_lolipop_snp_loc[index],(d,i)=>d.loc>protein_length?i:'').filter(String);
      var snp_data = diff_lolipop_snp_loc[index];  
      disease_flag[index] = 1;
      d3.select(`#disease_lolipop_${gene_name} > .loader`).remove();

      for(i=0;i<remove_rows.length;i++){
        snp_data.splice(remove_rows[i]-i,1);
        for_label[index].splice(remove_rows[i]-i,1);
        type_of_variant[index].splice(remove_rows[i]-i,1);
        lolipop_color_scheme[index].splice(remove_rows[i]-i,1);
      }

      var disease_name = _.sortBy(_.uniq(arr.disease));
      var disease_color = ['#04F757', '#FF2F80', '#9B9700'];
      var disease_color_scheme = _.assign(..._.map(Array(disease_name.length), (d,i)=>({[disease_name[i]]:disease_color[i]})));
      var protein_loc = _.map(arr.protein_change, d=>d.match(/\d+/g)!=null?+d.match(/\d+/g)[0]:NaN);
      var disease_plot = _.map(_.map(snp_data, d=>d.loc), d=>_.assign(..._.map(_.groupBy(_.map(_.map(protein_loc, (d1,i)=>d==d1?i:'').filter(String), d1=>arr.disease[d1])),d1=>({[d1[0]]: d1.length}))));
      var disease_name_legend = _.sortBy(_.uniq(_.map(gene_loc, d=>arr.disease[d])));
      var disease_color_map = _.map(disease_plot, d=>_.map(_.keys(d), d1=>disease_color_scheme[d1]));

      var label_name=_.uniq(_.map(_.map(diff_gene_variant[index],d=>arr.protein_change[d].length>2?(+arr.protein_change[d].match(/\d+/g)[0]>protein_length?'n':d):'n').filter(d=>d!='n'),d=>arr.variant_class[d]));



      var Margin = {top: 50, right: 50, bottom: 50, left:50};
      var InnerWidth = 1344-Margin.left-Margin.right;
      var InnerHeight = 448-Margin.top-Margin.bottom;
      var InnerHeight2 = 60-Margin.top-Margin.bottom;

      var ScaleTotal=d3.scaleLinear()
                       .domain([0,data.length])
                       .range([0,InnerWidth]);

      var Scaleheight=d3.scaleLinear()
                        .domain([d3.min(_.map(diff_lolipop_snp_loc[index],d=>d.count)),d3.max(_.map(diff_lolipop_snp_loc[index],d=>d.count))])
                        .range([250,5])

      var Scaleradius=d3.scaleLinear()
                        .domain([d3.min(_.map(diff_lolipop_snp_loc[index],d=>d.count)),d3.max(_.map(diff_lolipop_snp_loc[index],d=>d.count))])
                        .range([10,25]);
       
      var Scalelegend=d3.scaleLinear()
                        .domain([0,variant_class_data.length+1])
                        .range([0,InnerWidth]);

      for(i=0;i<label_name.length;i++){
               d3.select(`#disease_lolipop_legend_${gene_name}`)
                 .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${d3.schemeCategory10[_.map(variant_class_data,(d,z)=>d.name===label_name[i]?z:'').filter(String)]};"> 
                                ${label_name[i].replace(/_/g,' ')} 
                              </span>`)
      }  

      for(i=0;i<disease_name_legend.length;i++){
               d3.select(`#lolipop_disease_legend_${gene_name}`)
                 .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${disease_color_scheme[disease_name_legend[i]]};"> 
                                ${disease_name_legend[i]} 
                              </span>`)
               }

      if(lolipop_color_scheme[index].filter(d=>d==10).length>0){
               d3.select(`#disease_lolipop_legend_${gene_name}`)
                 .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:rgba(0,0,0,0.8);"> 
                                Mixed 
                              </span>`)                
      }

      if(regions.length>10){
        $(`#disease_legend_text_${index}`).css('display','block');

        for(i=0;i<region_color.length;i++){
                 d3.select(`#disease_lolipop_label_${gene_name}`)
                   .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${region_color[i]};"> 
                                  ${region_text[i]} 
                                </span>`)
        }  
      }

      var svg = d3.select(`#disease_lolipop_${gene_name}`).append("svg")
                  .attr("preserveAspectRatio", "xMinYMin meet")
                  .attr("viewBox", `0 0 ${InnerWidth+Margin.left+Margin.right} ${InnerHeight+Margin.top+Margin.bottom}`)
                  .append("g")
                  .attr("transform", "translate(" + Margin.left + "," + Margin.top + ")");


      var tip = d3.tip()
                  .attr('class', 'd3-tip')
                  .direction('n').offset([0,-10])
                  .html(function(d,i) {
                     var disease_name = _.sortBy(_.keys(disease_plot[i]));
                     var content =`
                     <span style="margin-left: 2.5px;text-align:center;">Location: <b>` + (d.loc) + `</b></span></br>
                     <table style="margin-top: 2.5px;">
                     <tr><td>&nbsp;Count: </td><td> &nbsp;` + (d.count) + `</td></tr>
                     <tr><td>&nbsp;Type: </td><td> &nbsp;` + (_.map(_.uniq(type_of_variant[index][i]),d=>d.replace(/_/g," "))) + `</td></tr>
                     <tr><td>&nbsp;Variations: </td><td> &nbsp;` + (_.uniq(_.map(for_label[index][i],d=>arr.protein_change[d]))) + `</td></tr>
                     <tr><td>&nbsp;</td> <td>&nbsp;</td></tr>
                     ${_.map(disease_name, d=>`<tr><td>&nbsp;`+ (d) +`: </td><td> &nbsp;`+ ((disease_plot[i][d] / _.sum(_.values(disease_plot[i]))).toFixed(2)) +`</td></tr>`).join('')}                     
                     </table>`;                             
                     return content;
                  });

      svg.call(tip);   

      var lines = svg.selectAll("line").data(snp_data);           

                lines.enter().append('line')
                     .attr('x1',d=>ScaleTotal(d.loc))
                     .attr('y1',InnerHeight-Margin.bottom+15)
                     .attr('x2',d=>ScaleTotal(d.loc))
                     .attr('y2',d=>Scaleheight(d.count))
                     .attr('stroke','black')
                     .attr('stroke-width',2);

      for(p=0;p<snp_data.length;p++){
          var segments = d3.arc()
                           .innerRadius(Scaleradius(snp_data[p].count))
                           .outerRadius(Scaleradius(snp_data[p].count) + (snp_data[p].count>2?5:4))
                           .padAngle(.05)
                           .padRadius(100)
                           .cornerRadius(5);

          var sections = svg.append("g")
                            .selectAll("path")
                            .data(d3.pie()(_.values(disease_plot[p])));

          sections.enter().append("path")
                          .attr("transform", `translate(${ScaleTotal(snp_data[p].loc)},${Scaleheight(snp_data[p].count)})`)
                          .attr("fill", (d,i)=>disease_color_map[p][i])
                          .style('opacity',0.8)
                          .attr("stroke", "black")
                          .attr("stroke-width", "0.3px")                   
                          .attr("d", segments);

      }

      var circles = svg.selectAll("circle").data(snp_data);

                circles.enter().append('circle')
                       .attr('cx',d=>ScaleTotal(d.loc))
                       .attr('cy',d=>Scaleheight(d.count))
                       .attr('r',d=>Scaleradius(d.count))
                       .style('fill',(d,i)=>d3.schemeCategory10[lolipop_color_scheme[index][i]])
                       .on('mouseover', tip.show)
                       .on('mouseout', tip.hide)
                       .style('opacity',0.8);


      var main_bar = svg.append('rect')
                        .attr('height',20)
                        .attr('width',ScaleTotal(data.length))
                        .attr('x',0)
                        .attr('y',InnerHeight-Margin.bottom)
                        .attr('rx',10)
                        .attr('ry',10)
                        .attr('fill','#BABDB6');

      var regions = _.map(Array(regions.length),function(d,i){

                        var g_element= svg.append('g');

                                 g_element.append('rect')
                                          .attr('x',ScaleTotal(regions[i].aliStart))
                                          .attr('y',InnerHeight-Margin.bottom-5)                
                                          .attr('height',30)
                                          .attr('width',ScaleTotal(regions[i].aliEnd-regions[i].aliStart))
                                          .attr('rx',10)
                                          .attr('ry',10)                
                                          .attr('fill',regions[i].colour);

                        if(regions.length<=10){
                                g_element.append('text')
                                         .attr('x',ScaleTotal(regions[i].aliStart)+(ScaleTotal(regions[i].aliEnd-regions[i].aliStart))/2)
                                         .attr('y',InnerHeight-Margin.bottom+15)
                                         .text(regions[i].text)
                                         .style('font','bold 13px sans-serif')
                                         .attr('text-anchor','middle')
                                         .attr('fill','#fff');
                        }

                        return g_element;

                  });


      svg.append('g')
         .attr('transform',`translate(0, ${InnerHeight})`)
         .style("font", "13px times")
         .call(d3.axisBottom(ScaleTotal)
                 .tickFormat(d=>d));

    }

console.log("dis", arr);
    var Total_entries = arr.variant_type.length;
    var genes_name = _.uniq(_.map(arr.gene,d=>d)); 
    var variant_class_data = _.orderBy(_.values(_.groupBy(arr.variant_class)).map(d => ({name: d[0], count: d.length})),'count','desc');  
    var diff_lolipop_snp_loc = new Array();
    var lolipop_remove = new Array();
    var diff_gene_variant = new Array();
    var nan_removal = new Array();

    for(i=0;i<genes_name.length;i++){
      diff_lolipop_snp_loc[i] = _.orderBy(_.map(_.groupBy(_.map(_.map(arr.gene,((e, z) => e === genes_name[i] ? z : '')).filter(String),p=>arr.protein_change[p].match(/\d+/g)==null?NaN:+arr.protein_change[p].match(/\d+/g)[0])),d=>({loc:d[0], count:d.length})),'count','desc');
      nan_removal[i] = _.map(diff_lolipop_snp_loc[i], d=>_.isNaN(d.loc)?1:0);
      _.remove(diff_lolipop_snp_loc[i],(d,z)=>nan_removal[i][z]);
      lolipop_remove[i] = _.isEmpty(diff_lolipop_snp_loc[i])?1:0;
      diff_gene_variant[i] = _.map(arr.gene,(e,z)=> e===genes_name[i]?z:'').filter(String);
    }                

    var snp_num = _.map(arr.protein_change,d=>d.match(/\d+/g)==null?'nothing':+d.match(/\d+/g)[0]);
    var for_label = _.map(diff_lolipop_snp_loc,d=>_.map(d,d1=>_.map(snp_num,(d2,i)=>d2==d1.loc?i:'').filter(String)));
    var type_of_variant = _.map(for_label,d=>_.map(d,d1=>_.map(d1,d2=>arr.variant_class[d2])));
    var lolipop_color_scheme = _.map(type_of_variant,d=>_.map(d,d1=>_.uniq(d1).length>1?10:+_.map(variant_class_data,(d2,i)=>d2.name===d1[0]?i:'').filter(String)));
    genes_name = _.map(lolipop_remove,(d,i)=>d?'':genes_name[i]).filter(String);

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
                        <div id="lolipop_disease_legend_${genes_name[i]}" class="d-flex justify-content-center"></div>

                        <div class="columns">
                              <div class="column"><div id="disease_lolipop_${genes_name[i]}"><div class="loader"></div></div></div>
                        </div>


                          <p id="disease_legend_text_${i}" class="subtitle has-text-centered" style="display:none">Protein Domains</p>
                          <div id="disease_lolipop_label_${genes_name[i]}" class="d-flex justify-content-center"></div>                                  
                     </div>`);    
    }

    $( document ).ready(function() {
        if(!_.isEmpty(genes_name)){
          disease_lolipop(genes_name[0]);
        }
    });
// }

