function disease_variant_type_graph(arr){
  
      var Total_entries = arr.variant_type.length;
      var color_scheme =  [ '#55C6A9', '#FFA500', '#0F4C81', '#CD212A', '#4A5335', '#798EA4', '#FA7A35', '#00758F', '#EDD59E', '#E8A798', 
                            '#9B4722', '#6B5876', '#B89B72', '#282D3C', '#9B9700', '#A09998', '#8dd3c7', '#ffffb3', '#bebada', '#fb8072',
                            '#80b1d3', '#fdb462', '#b3de69', '#fccde5', '#922329', '#bc80bd', '#ccebc5', '#ffed6f', '#1CE6FF', '#FF4A46', 
                            '#FFFF00', '#A30059', '#0000A6', '#B79762', '#4FC601', '#FF2F80', '#00C2A0', '#300018', '#7900D7', '#A4E804' ];
      var genes_name = _.uniq(_.map(arr.gene,d=>d));
      var variant_type_data = _.orderBy(_.values(_.groupBy(arr.variant_type)).map(d => ({name: d[0], count: d.length})),'count','desc');
      var variant_type_name = _.map(variant_type_data,d=>d.name);
      var disease_name = _.sortBy(_.uniq(arr.disease));
      var disease_data = _.orderBy(_.map(_.groupBy(arr.disease),d=>({name:d[0], count:d.length})),'name','asc');
      var variant_disease_type = new Array();

      var variant_type_loc = _.map(Array(variant_type_name.length),(d1,j)=>_.map(arr.variant_type,(d,i)=>variant_type_name[j]==d?i:'').filter(String));

      for(k=0;k<variant_type_name.length;k++){
      	variant_disease_type[k] = _.map(disease_name,d=>_.assign(..._.map(_.groupBy(_.map(_.map(variant_type_loc[k],(d1,i)=>arr.disease[d1]==d?d1:'').filter(String),d1=>arr.gene[d1])),d1=>({[d1[0]]: d1.length}))));

            for(j=0;j<disease_name.length;j++){
            	for(p=0;p<genes_name.length;p++){
        	      if(typeof variant_disease_type[k][j][genes_name[p]] === 'undefined'){
        	        variant_disease_type[k][j][genes_name[p]]=0;
      	      }
      	  }
          }
      }

      for(z=0;z<disease_name.length;z++){
      	var diff_variant_name2 = _.map(variant_disease_type,d=>d[z]);
        var total_count = disease_data[z].count;
        plot_graph(diff_variant_name2, total_count);
      }


      function plot_graph(diff_variant_name2, total_count){

          // For Fixing the sizing issue
          var count = variant_type_name.length;
          if(count%2==0){
            var count_extra_text = (6 - count);
          }
          else{
            var count_extra_text = (5 - count);
          }
          var random_text = _.map(Array(count_extra_text),(d,i)=>`random_${i}`);
          var for_x_axis_text = _.concat(_.map(Array(_.floor(count_extra_text/2)),(d,i)=>random_text[i]), variant_type_name, _.map(Array(_.ceil(count_extra_text/2)),(d,i)=>random_text[i+_.floor(count_extra_text/2)]));
          
          // Graph Plotting
          var Margin = {top: 30, right: 20, bottom: 40, left: 50};
          var InnerWidth = 432 - Margin.left - Margin.right;
          var InnerHeight = 216 - Margin.top - Margin.bottom;
          var stack = d3.stack().keys(genes_name);
          var stack_value = stack(diff_variant_name2);

          var y_to_per = d3.scaleLinear()
                           .domain([0, total_count])
                           .range([0,100]);

          var y_per_to_axis = d3.scaleLinear()
                                .domain([0, Math.ceil(y_to_per(_.max(_.map(diff_variant_name2,d=>_.sum(_.values(d)))))/10)*10])
                                .rangeRound([InnerHeight,0]);

          var x_axis = d3.scaleBand()
                         .domain(for_x_axis_text)
                         .rangeRound([0,InnerWidth])
                         .padding(0.1);

          var x_height = d3.scaleLinear()
                          .domain([0, for_x_axis_text.length+0.5])
                          .rangeRound([0,InnerWidth]);

          var svg = d3.select("#graph_for_disease_variant_type").append("svg")
                      .attr("preserveAspectRatio", "xMinYMin meet")
                      .attr("viewBox", `0 0 432 216`)
                      .attr("id", `disease_variant_type_${z}`)
                      // .style("background","lightblue")
                      .append("g")
                      .attr("transform", `translate(${Margin.left}, ${Margin.top})`);

          // Graph Name
                   svg.append("text")
                      .attr("x", InnerWidth/2)             
                      .attr("y", -Margin.top/2)
                      .attr("text-anchor", "middle")  
                      .style("font", "bold 18px times")    
                      .text(`Proportion of Variant Type (${disease_name[z]})`);

          // Percentage Label
                   svg.append("text")
                      .attr("x", (-Margin.left/2)-10)             
                      .attr("y", InnerHeight/2)
                      .attr("text-anchor", "middle")  
                      .style("font", "bold 15px times")    
                      .text("% ↑");


          // Tootltip Definition 
          // This needs to be created before calling
          var tip = d3.tip()
                      .attr('class', 'd3-tip')
                      .direction('n').offset([-10,0])
                      .html(function(d,i,p) {
                                        var content = "<span style='margin-left: 2.5px;'><b>" + variant_type_name[i] + "</b></span><br>";
                                        var xx0=_.map(stack_value,a=>a[i][0]);
                                        var xx1=_.map(stack_value,a=>a[i][1]);                             
                                        content +=`
                                        <table style="margin-top: 2.5px;">
                                        <tr><td>&nbsp;Gene Name: </td><td style="text-align: center"> &nbsp;` + (genes_name[_.intersection(_.map(xx1,(a,b)=>a===d[1]?b:''),_.map(xx0,(a,b)=>a===d[0]?b:'')).filter(String)]) + `</td></tr>
                                        <tr><td>&nbsp;Count: </td><td style="text-align: center"> &nbsp;` + (d[1]-d[0]) + `</td></tr>
                                        <tr><td>&nbsp;Total Count: </td><td style="text-align: center"> &nbsp;` + (total_count) + `</td></tr>
                                        </table>`;
                                        return content;
                                        });
                         svg.call(tip);

          // Main Graph Plotting
          // This is for Multi gene color scheme
          if(genes_name.length>1){
            var series = svg.selectAll("g")
                            .data(stack_value)
                            .enter().append("g")
                            .style("fill", (d,i)=>color_scheme[i]);

                      series.selectAll("rect").data(d=>d)
                            .enter().append("rect")
                            .attr("width",d=>x_height(1))
                            .attr("x", (d,i)=>x_axis(variant_type_name[i]))
                            .on('mouseover', tip.show)
                            .on('mouseout', tip.hide)                  
                            .attr("y",y_per_to_axis(0))     
                            .attr("height",0)
                            .transition().delay(100)
                            .duration(1000)
                            .ease(d3.easePolyOut) 
                            .attr("y",d=>y_per_to_axis(y_to_per(d[1])))
                            .attr("height",d=>y_per_to_axis(y_to_per(d[0])) - y_per_to_axis(y_to_per(d[1])));
          }
            // This is for Single gene color scheme
            else{
            var series = svg.selectAll("g")
                            .data(stack_value)
                            .enter().append("g");
                            
                      series.selectAll("rect").data(d=>d)
                            .enter().append("rect")
                            .style("fill", (d,i)=>d3.schemeCategory10[i])
                            .attr("width",d=>x_height(1))    
                            .attr("x", (d,i)=>x_axis(variant_type_name[i])) 
                            .attr("y",y_per_to_axis(0))     
                            .attr("height",0)
                            .on('mouseover', tip.show)
                            .on('mouseout', tip.hide)                
                            .transition().delay(100)
                            .duration(1000)
                            .ease(d3.easePolyOut) 
                            .attr("y",d=>y_per_to_axis(y_to_per(d[1])))
                            .attr("height",d=>y_per_to_axis(y_to_per(d[0])) - y_per_to_axis(y_to_per(d[1])));                                          
            }

          // Axes Labels
                   svg.append("g")
                      .attr('transform', `translate(0, ${InnerHeight})`)
                      .style("font", "13px times")
                      .call(d3.axisBottom(x_axis)
                              .tickFormat(d=>/random_/.test(d)?'':d));

                              $(`#disease_variant_type_${z} .tick line`).hide();
                              _.map(Array(count),(d,i)=>$($(`#disease_variant_type_${z} .tick line`)[i+_.floor(count_extra_text/2)]).show());

                   svg.append("g")
                      .style("font", "13px times")
                      .call(d3.axisLeft(y_per_to_axis)
                              .tickFormat((d,i)=>i%2==0?d:''));

      }
}
