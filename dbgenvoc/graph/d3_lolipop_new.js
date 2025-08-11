function lolipop(gene_name){

        var genes_name = _.uniq(_.map(arr.gene,d=>d));

        var index=_.map(genes_name,(d,i)=>d===gene_name?i:'').filter(String);
        var index2=_.map(pfam_result.gene,(d,i)=>d===gene_name?i:'').filter(String);
console.log(index,index2);
        if(_.isEmpty(index2)){
          d3.select(`#lolipop_${gene_name} > .loader`).remove();
          d3.select(`#lolipop_${gene_name}`).html('<p>Structure unavailable</p>')  
          return 0;          
        }
        var ourData=Structure[index2];
        flag[index]=1;
        d3.select(`#lolipop_${gene_name} > .loader`).remove();
        var data=ourData;
        var protein_length=data.length;
        var regions=data.regions;
        var region_color=_.uniq(_.map(regions,d=>d.colour));
        var region_text=_.uniq(_.map(regions,d=>d.text));
        var regions_start=_.map(data.regions,d=>d.aliStart);
        var regions_end=_.map(data.regions,d=>d.aliEnd);
        var tick_values=_.concat(0,regions_start,regions_end,data.length);
        var remove_rows=_.map(diff_lolipop_snp_loc1[index],(d,i)=>d.loc>protein_length?i:'').filter(String);
        var snp_data=diff_lolipop_snp_loc1[index];
        for(i=0;i<remove_rows.length;i++){
          snp_data.splice(remove_rows[i]-i,1);
          for_label[index].splice(remove_rows[i]-i,1);
          type_of_variant1[index].splice(remove_rows[i]-i,1);
          color_scheme1[index].splice(remove_rows[i]-i,1);
        }
        var label_name=_.uniq(_.map(_.map(diff_gene_variant[index],d=>arr.protein_change[d].length>2?(+arr.protein_change[d].match(/\d+/g)[0]>protein_length?'n':d):'n').filter(d=>d!='n'),d=>arr.variant_class[d]));

        var Margin = {top: 50, right: 50, bottom: 50, left:50};
        var InnerWidth = 1344-Margin.left-Margin.right;
        var InnerHeight = 448-Margin.top-Margin.bottom;
        var InnerHeight2 = 60-Margin.top-Margin.bottom;
        var tooltip = d3.select("body").append("div").attr("class", "tooltip");


        var ScaleTotal=d3.scaleLinear()
                         .domain([0,data.length])
                         .range([0,InnerWidth]);

        var Scaleheight=d3.scaleLinear()
                          .domain([d3.min(_.map(diff_lolipop_snp_loc1[index],d=>d.count)),d3.max(_.map(diff_lolipop_snp_loc1[index],d=>d.count))])
                          .range([250,5])

        var Scaleradius=d3.scaleLinear()
                          .domain([d3.min(_.map(diff_lolipop_snp_loc1[index],d=>d.count)),d3.max(_.map(diff_lolipop_snp_loc1[index],d=>d.count))])
                          .range([10,25]);
         
        var Scalelegend=d3.scaleLinear()
                          .domain([0,data1.length+1])
                          .range([0,InnerWidth]);

              for(i=0;i<label_name.length;i++){
                       d3.select(`#lolipop_legend_${gene_name}`)
                         .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:
                          ${d3.schemeCategory10[_.map(data1_tooltip,(d,z)=>d.name===label_name[i]?z:'').filter(String)]};"> ${label_name[i].replace(/_/g,' ')} </span>`)
                       }
              if(color_scheme1[index].filter(d=>d==10).length>0){
                       d3.select(`#lolipop_legend_${gene_name}`)
                         .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:rgba(0,0,0,0.8);"> Mixed </span>`)                
              }

              if(regions.length>10){
                $(`#legend_text_${index}`).css('display','block');

                for(i=0;i<region_color.length;i++){
                         d3.select(`#lolipop_label_${gene_name}`)
                           .appendHTML(`<span class="badge badge-pill badge-primary mr-1" style="background-color:${region_color[i]};"> ${region_text[i]} </span>`)
                         }  
              }            


               var svg1 = d3.select(`#lolipop_${gene_name}`).append("svg")
                           .attr("preserveAspectRatio", "xMinYMin meet")
                           .attr("viewBox", `0 0 ${InnerWidth+Margin.left+Margin.right} ${InnerHeight+Margin.top+Margin.bottom}`)
                           //.style("background","lightblue")
                           .append("g")
                           .attr("transform", "translate(" + Margin.left + "," + Margin.top + ")");

               var tip = d3.tip()
                           .attr('class', 'd3-tip')
                           .direction('n').offset([0,-10])
                           .html(function(d,i) {
                              var content = "<span style='margin-left: 2.5px;text-align:center;'>Location: <b>" + (d.loc) + "</b></span><br>";
                              content +=`
                              <table style="margin-top: 2.5px;">
                              <tr><td>&nbsp;Count: </td><td> &nbsp;` + (d.count) + `</td></tr>
                              <tr><td>&nbsp;Type: </td><td> &nbsp;` + (_.map(_.uniq(type_of_variant1[index][i]),d=>d.replace(/_/g," "))) + `</td></tr>
                              <tr><td>&nbsp;Variations: </td><td> &nbsp;` + (_.uniq(_.map(for_label[index][i],d=>arr.protein_change[d]))) + `</td></tr>
                              </table>`;                             
                              return content;
                                                  });
                              svg1.call(tip);
         
                                                   var lines=svg1.selectAll("line").data(snp_data);           

                                                            lines.enter().append('line')
                                                                 .attr('x1',d=>ScaleTotal(d.loc))
                                                                 .attr('y1',InnerHeight-Margin.bottom+15)
                                                                 .attr('x2',d=>ScaleTotal(d.loc))
                                                                 .attr('y2',d=>Scaleheight(d.count))
                                                                 .attr('stroke','black')
                                                                 .attr('stroke-width',2);

                                                   var circles=svg1.selectAll("circle").data(snp_data);

                                                            circles.enter().append('circle')
                                                                   .attr('cx',d=>ScaleTotal(d.loc))
                                                                   .attr('cy',d=>Scaleheight(d.count))
                                                                   .attr('r',d=>Scaleradius(d.count))
                                                                   .style('fill',(d,i)=>d3.schemeCategory10[color_scheme1[index][i]])
                                                                   .on('mouseover', tip.show)
                                                                   .on('mouseout', tip.hide)
                                                                   .style('opacity',0.8);

var main_bar=svg1.append('rect')
                 .attr('height',20)
                 .attr('width',ScaleTotal(data.length))
                 .attr('x',0)
                 .attr('y',InnerHeight-Margin.bottom)
                 .attr('rx',10)
                 .attr('ry',10)
                 .attr('fill','#BABDB6');

var regions=_.map(_.map(Array(regions.length),(d,i)=>i),function(d){

                                                var g_element= svg1.append('g');
                                                          g_element.append('rect')
                                                                   .attr('x',ScaleTotal(regions[d].aliStart))
                                                                   .attr('y',InnerHeight-Margin.bottom-5)                
                                                                   .attr('height',30)
                                                                   .attr('width',ScaleTotal(regions[d].aliEnd-regions[d].aliStart))
                                                                   .attr('rx',10)
                                                                   .attr('ry',10)                
                                                                   .attr('fill',regions[d].colour);

                                                          if(regions.length<=10){

                                                                      g_element.append('text')
                                                                               .attr('x',ScaleTotal(regions[d].aliStart)+(ScaleTotal(regions[d].aliEnd-regions[d].aliStart))/2)
                                                                               .attr('y',InnerHeight-Margin.bottom+15)
                                                                               .text(regions[d].text)
                                                                               .style('font','bold 13px sans-serif')
                                                                               .attr('text-anchor','middle')
                                                                               .attr('fill','#fff');
                                                          }

                                                          return g_element;

                                                                    });
                                                                   

      svg1.append('g').attr('transform',`translate(0, ${InnerHeight})`).style("font", "13px times").call(d3.axisBottom(ScaleTotal)
                                                                                                           .tickFormat(d=>d));
 

};
