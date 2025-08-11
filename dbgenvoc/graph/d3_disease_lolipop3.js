function disease_lolipop(arr, gene_name){
  var index = _.map(genes_name,(d,i)=>d===gene_name?i:'').filter(String);
  var index2 = _.map(pfam_result_tcga.gene,(d,i)=>d===gene_name?i:'').filter(String);
  if(_.isEmpty(index2)){
    d3.select(`#disease_lolipop_${gene_name} > .loader`).remove();
    d3.select(`#disease_lolipop_${gene_name}`).html('<p>Non-annotated gene & uniprot id unavailable</p>');  
    return 0;          
  }

  var ourData = Structure_tcga[index2];
  var data = ourData;
  var protein_length = data.length;
  var gene_loc = _.map(arr.gene, (d,i)=>d==gene_name?i:'').filter(String);
  var regions = data.regions;
  var region_color = _.uniq(_.map(regions,d=>d.colour));
  var region_text = _.uniq(_.map(regions,d=>d.text));
  var regions_start = _.map(data.regions,d=>d.aliStart);
  var regions_end = _.map(data.regions,d=>d.aliEnd);
  var tick_values = _.concat(0,regions_start,regions_end,data.length);
  var remove_rows = _.map(disease_diff_lolipop_snp_loc[index],(d,i)=>d.loc>protein_length?i:'').filter(String);
  var snp_data = disease_diff_lolipop_snp_loc[index];  
  disease_flag[index] = 1;
  d3.select(`#disease_lolipop_${gene_name} > .loader`).remove();

  for(i=0;i<remove_rows.length;i++){
    snp_data.splice(remove_rows[i]-i,1);
    disease_for_label[index].splice(remove_rows[i]-i,1);
    disease_type_of_variant[index].splice(remove_rows[i]-i,1);
    disease_lolipop_color_scheme[index].splice(remove_rows[i]-i,1);
  }

  var disease_name = _.sortBy(_.uniq(arr.disease));
  var disease_color = ['#04F757', '#FF2F80', '#9B9700'];
  var disease_color_scheme = _.assign(..._.map(Array(disease_name.length), (d,i)=>({[disease_name[i]]:disease_color[i]})));
  var protein_loc = _.map(arr.protein_change, d=>d.match(/\d+/g)!=null?+d.match(/\d+/g)[0]:NaN);
  var disease_plot = _.map(_.map(snp_data, d=>d.loc), d=>_.assign(..._.map(_.groupBy(_.map(_.map(protein_loc, (d1,i)=>d==d1?i:'').filter(String), d1=>arr.disease[d1])),d1=>({[d1[0]]: d1.length}))));
  var disease_name_legend = _.sortBy(_.uniq(_.map(gene_loc, d=>arr.disease[d])));
  var disease_color_map = _.map(disease_plot, d=>_.map(_.keys(d), d1=>disease_color_scheme[d1]));

  var label_name=_.uniq(_.map(_.map(disease_diff_gene_variant[index],d=>arr.protein_change[d].length>2?(+arr.protein_change[d].match(/\d+/g)[0]>protein_length?'n':d):'n').filter(d=>d!='n'),d=>arr.variant_class[d]));



  var Margin = {top: 50, right: 50, bottom: 50, left:50};
  var InnerWidth = 1344-Margin.left-Margin.right;
  var InnerHeight = 448-Margin.top-Margin.bottom;
  var InnerHeight2 = 60-Margin.top-Margin.bottom;

  var ScaleTotal=d3.scaleLinear()
                   .domain([0,data.length])
                   .range([0,InnerWidth]);

  var Scaleheight=d3.scaleLinear()
                    .domain([d3.min(_.map(disease_diff_lolipop_snp_loc[index],d=>d.count)),d3.max(_.map(disease_diff_lolipop_snp_loc[index],d=>d.count))])
                    .range([250,5])

  var Scaleradius=d3.scaleLinear()
                    .domain([d3.min(_.map(disease_diff_lolipop_snp_loc[index],d=>d.count)),d3.max(_.map(disease_diff_lolipop_snp_loc[index],d=>d.count))])
                    .range([10,25]);
   
  var Scalelegend=d3.scaleLinear()
                    .domain([0,disease_variant_class_data.length+1])
                    .range([0,InnerWidth]);

  for(i=0;i<label_name.length;i++){
           d3.select(`#disease_lolipop_legend_${gene_name}`)
             .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${d3.schemeCategory10[_.map(disease_variant_class_data,(d,z)=>d.name===label_name[i]?z:'').filter(String)]};"> 
                            ${label_name[i].replace(/_/g,' ')} 
                          </span>`)
  }  

  for(i=0;i<disease_name_legend.length;i++){
           d3.select(`#lolipop_disease_legend_${gene_name}`)
             .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${disease_color_scheme[disease_name_legend[i]]};"> 
                            ${disease_name_legend[i]} 
                          </span>`)
           }

  if(disease_lolipop_color_scheme[index].filter(d=>d==10).length>0){
           d3.select(`#disease_lolipop_legend_${gene_name}`)
             .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:rgba(0,0,0,0.8);"> 
                            Mixed 
                          </span>`)                
  }

  if(regions.length>10){
    $(`#disease_legend_text_${index}`).css('display','block');
    $(`#disease_legend_text_${index}`).addClass('d-flex justify-content-center');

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
                 <tr><td>&nbsp;Type: </td><td> &nbsp;` + (_.map(_.uniq(disease_type_of_variant[index][i]),d=>d.replace(/_/g," "))) + `</td></tr>
                 <tr><td>&nbsp;Variations: </td><td> &nbsp;` + (_.uniq(_.map(disease_for_label[index][i],d=>arr.protein_change[d]))) + `</td></tr>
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
                   .style('fill',(d,i)=>d3.schemeCategory10[disease_lolipop_color_scheme[index][i]])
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
