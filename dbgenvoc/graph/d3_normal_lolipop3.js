function normal_lolipop(arr, gene_name){
  console.log(gene_name, normal_genes_name,pfam_result_normal.gene);
  var index = _.map(normal_genes_name,(d,i)=>d===gene_name?i:'').filter(String);
  
var index2 = _.map(pfam_result_normal.gene,(d,i)=>d===gene_name?i:'').filter(String);
 console.log(index,index2);
   if(_.isEmpty(index2)){
    d3.select(`#normal_lolipop_${gene_name} > .loader`).remove();
    d3.select(`#normal_lolipop_${gene_name}`).html('<p>Non-annotated gene & uniprot id unavailable</p>')  
    return 0;          
  }

  var ourData = Structure_normal[index2];
  var data = ourData;
  var protein_length = data.length;
  var regions = data.regions;
  var region_color = _.uniq(_.map(regions,d=>d.colour));
  var region_text = _.uniq(_.map(regions,d=>d.text));
  var regions_start = _.map(data.regions,d=>d.aliStart);
  var regions_end = _.map(data.regions,d=>d.aliEnd);
  var tick_values = _.concat(0,regions_start,regions_end,data.length);
  var remove_rows = _.map(normal_diff_lolipop_snp_loc[index],(d,i)=>d.loc>protein_length?i:'').filter(String);
  var snp_data = normal_diff_lolipop_snp_loc[index];  
  normal_flag[index] = 1;
  d3.select(`#normal_lolipop_${gene_name} > .loader`).remove();

  for(i=0;i<remove_rows.length;i++){
    snp_data.splice(remove_rows[i]-i,1);
    normal_for_label[index].splice(remove_rows[i]-i,1);
    normal_type_of_variant[index].splice(remove_rows[i]-i,1);
    normal_lolipop_color_scheme[index].splice(remove_rows[i]-i,1);
  }
  //console.log(snp_data);
  var label_name = _.uniq(_.map(_.map(normal_diff_gene_variant[index],d=>arr.protein_change[d].length>2?(+arr.protein_change[d].match(/\d+/g)[0]>protein_length?'n':d):'n').filter(d=>d!='n'),d=>arr.variant_class[d]));



  var Margin = {top: 50, right: 50, bottom: 50, left:50};
  var InnerWidth = 1344-Margin.left-Margin.right;
  var InnerHeight = 448-Margin.top-Margin.bottom;
  var InnerHeight2 = 60-Margin.top-Margin.bottom;

  var ScaleTotal=d3.scaleLinear()
                   .domain([0,data.length])
                   .range([0,InnerWidth]);

  var Scaleheight=d3.scaleLinear()
                    .domain([d3.min(_.map(normal_diff_lolipop_snp_loc[index],d=>d.count)),d3.max(_.map(normal_diff_lolipop_snp_loc[index],d=>d.count))])
                    .range([250,5])

  var Scaleradius=d3.scaleLinear()
                    .domain([d3.min(_.map(normal_diff_lolipop_snp_loc[index],d=>d.count)),d3.max(_.map(normal_diff_lolipop_snp_loc[index],d=>d.count))])
                    .range([10,25]);
   
  var Scalelegend=d3.scaleLinear()
                    .domain([0,normal_variant_class_data.length+1])
                    .range([0,InnerWidth]);

  for(i=0;i<label_name.length;i++){
           d3.select(`#normal_lolipop_legend_${gene_name}`)
             .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${d3.schemeCategory10[_.map(normal_variant_class_data,(d,z)=>d.name===label_name[i]?z:'').filter(String)]};"> 
                            ${label_name[i].replace(/_/g,' ')} 
                          </span>`)
  }  

  if(normal_lolipop_color_scheme[index].filter(d=>d==10).length>0){
           d3.select(`#normal_lolipop_legend_${gene_name}`)
             .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:rgba(0,0,0,0.8);"> 
                            Mixed 
                          </span>`)                
  }

  if(regions.length>10){
    $(`#normal_legend_text_${index}`).css('display','block');
    $(`#normal_legend_text_${index}`).addClass('d-flex justify-content-center');

    for(i=0;i<region_color.length;i++){
             d3.select(`#normal_lolipop_label_${gene_name}`)
               .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${region_color[i]};"> 
                              ${region_text[i]} 
                            </span>`)
    }  
  }

  var svg = d3.select(`#normal_lolipop_${gene_name}`).append("svg")
              .attr("preserveAspectRatio", "xMinYMin meet")
              .attr("viewBox", `0 0 ${InnerWidth+Margin.left+Margin.right} ${InnerHeight+Margin.top+Margin.bottom}`)
              .append("g")
              .attr("transform", "translate(" + Margin.left + "," + Margin.top + ")");


  var tip = d3.tip()
              .attr('class', 'd3-tip')
              .direction('n').offset([0,-10])
              .html(function(d,i) {
                 var content =`
                 <span style="margin-left: 2.5px;text-align:center;">Location: <b>` + (d.loc) + `</b></span></br>
                 <table style="margin-top: 2.5px;">
                 <tr><td>&nbsp;Count: </td><td> &nbsp;` + (d.count) + `</td></tr>
                 <tr><td>&nbsp;Type: </td><td> &nbsp;` + (_.map(_.uniq(normal_type_of_variant[index][i]),d=>d.replace(/_/g," "))) + `</td></tr>
                 <tr><td>&nbsp;Variations: </td><td> &nbsp;` + (_.uniq(_.map(normal_for_label[index][i],d=>arr.protein_change[d]))) + `</td></tr>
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

  var circles = svg.selectAll("circle").data(snp_data);

            circles.enter().append('circle')
                   .attr('cx',d=>ScaleTotal(d.loc))
                   .attr('cy',d=>Scaleheight(d.count))
                   .attr('r',d=>Scaleradius(d.count))
                   .style('fill',(d,i)=>d3.schemeCategory10[normal_lolipop_color_scheme[index][i]])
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
