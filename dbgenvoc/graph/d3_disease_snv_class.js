function disease_snv_class_graph(arr){
  
      var Total_entries = arr.variant_type.length;
      var color_scheme =  [ '#55C6A9', '#FFA500', '#0F4C81', '#CD212A', '#4A5335', '#798EA4', '#FA7A35', '#00758F', '#EDD59E', '#E8A798', 
                            '#9B4722', '#6B5876', '#B89B72', '#282D3C', '#9B9700', '#A09998', '#8dd3c7', '#ffffb3', '#bebada', '#fb8072',
                            '#80b1d3', '#fdb462', '#b3de69', '#fccde5', '#922329', '#bc80bd', '#ccebc5', '#ffed6f', '#1CE6FF', '#FF4A46', 
                            '#FFFF00', '#A30059', '#0000A6', '#B79762', '#4FC601', '#FF2F80', '#00C2A0', '#300018', '#7900D7', '#A4E804' ];
var single_color_scheme = ["#1f77b4", "#ff7f0e", "#2ca02c", "#d62728", "#9467bd", "#8c564b", "#e377c2", "#7f7f7f", "#bcbd22", "#17becf", '#300018', '#fccde5'];

      var snv_class_data = _.orderBy(_.map(_.groupBy(_.map(_.map(arr.variant_type,(d,i)=>d=='SNP'?i:'').filter(String),d=>arr.genome_change[d].substring(arr.genome_change[d].length-3,arr.genome_change[d].length))),d=>({name: d[0], count:d.length})),'count','desc');
      var genes_name = _.uniq(_.map(arr.gene,d=>d));
      var snv_index = arr.variant_type.map((d,i)=> d=="SNP"?i:'').filter(String);
      var only_snv_data = _.map(snv_index,d=>arr.genome_change[d].substring(arr.genome_change[d].length-3,arr.genome_change[d].length));
      var disease_name = _.sortBy(_.uniq(arr.disease));
      var disease_data = _.orderBy(_.map(_.groupBy(arr.disease),d=>({name:d[0], count:d.length})),'name','asc');
      var snv_name = ['C>T','G>A','C>A','G>T','C>G','G>C','T>A','A>T','T>C','A>G','T>G','A>C'];
      var snv_disease_class = new Array();

      var snv_class_loc = _.map(Array(snv_name.length),(d1,j)=>_.map(only_snv_data,(d,i)=>d==snv_name[j]?i:'').filter(String));

      for(k=0;k<snv_name.length;k++){
      	snv_disease_class[k] = _.map(disease_name,d=>_.assign(..._.map(_.groupBy(_.map(_.map(snv_class_loc[k],(d1,i)=>arr.disease[d1]==d?d1:'').filter(String),d1=>arr.gene[d1])),d1=>({[d1[0]]: d1.length}))));

            for(j=0;j<disease_name.length;j++){
            	for(p=0;p<genes_name.length;p++){
      	      if(typeof snv_disease_class[k][j][genes_name[p]] === 'undefined'){
      	        snv_disease_class[k][j][genes_name[p]]=0;
      	      }
      	  }
          }
      }


      for(z=0;z<disease_name.length;z++){
      	  var diff_snv_class2 = _.map(snv_disease_class,d=>d[z]);
          var count = disease_data[z].count;
          plot_graph(diff_snv_class2, count);
      }

      function plot_graph(diff_snv_class2, count){
          // Graph Plotting
          var Margin = {top: 30, right: 20, bottom: 40, left: 50};
          var InnerWidth = 432 - Margin.left - Margin.right;
          var InnerHeight = 216 - Margin.top - Margin.bottom;
          var stack = d3.stack().keys(genes_name);
          var stack_value = stack(diff_snv_class2);

          var y_to_per = d3.scaleLinear()
                           .domain([0, count])
                           .range([0,100]);

          var y_per_to_axis = d3.scaleLinear()
                                .domain([0, Math.ceil(y_to_per(_.max(_.map(diff_snv_class2,d=>_.sum(_.values(d)))))/10)*10])
                                .rangeRound([InnerHeight,0]);

          var x_axis = d3.scaleBand()
                         .domain(snv_name)
                         .rangeRound([0,InnerWidth])
                         .padding(0.1);

          var x_height = d3.scaleLinear()
                          .domain([0, snv_name.length+1.5])
                          .rangeRound([0,InnerWidth]);

          var svg = d3.select("#graph_for_disease_snv_class").append("svg")
                      .attr("preserveAspectRatio", "xMinYMin meet")
                      .attr("viewBox", `0 0 432 216`)
                      // .style("background","lightblue")
                      .append("g")
                      .attr("transform", `translate(${Margin.left}, ${Margin.top})`);

          // Graph Name
                   svg.append("text")
                      .attr("x", InnerWidth/2)             
                      .attr("y", -Margin.top/2)
                      .attr("text-anchor", "middle")  
                      .style("font", "bold 18px times")    
                      .text(`Proportion of SNV Classes (${disease_name[z]})`);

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
                      .html(function(d,i,p,l) {
                                        var content = "<span style='margin-left: 2.5px;'><b>" + snv_name[i] + "</b></span><br>";
                                        // console.log(d.data,i,p);
                                        // console.log(_.map(diff_snv_class2,(p,c)=>func_gene_name(d.data,p)==1?c:'').filter(String));
                                        var xx0=_.map(stack_value,a=>a[i][0]);
                                        var xx1=_.map(stack_value,a=>a[i][1]);   
                                        // var count = disease_data[z].count;                          
                                        content +=`
                                        <table style="margin-top: 2.5px;">
                                        <tr><td>&nbsp;Gene Name: </td><td style="text-align: center"> &nbsp;` + (genes_name[_.intersection(_.map(xx1,(a,b)=>a===d[1]?b:''),_.map(xx0,(a,b)=>a===d[0]?b:'')).filter(String)]) + `</td></tr>
                                        <tr><td>&nbsp;Count: </td><td style="text-align: center"> &nbsp;` + (d[1]-d[0]) + `</td></tr>
                                        <tr><td>&nbsp;Total Count: </td><td style="text-align: center"> &nbsp;` + (count) + `</td></tr>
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
                            .attr("x", (d,i)=>x_axis(snv_name[i]))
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
                            .style("fill", (d,i)=>single_color_scheme[i])
                            .attr("width",d=>x_height(1))    
                            .attr("x", (d,i)=>x_axis(snv_name[i])) 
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
                      .call(d3.axisBottom(x_axis));

                   svg.append("g")
                      .style("font", "13px times")
                      .call(d3.axisLeft(y_per_to_axis)
                              .tickFormat((d,i)=>i%2==0?d:''));

      }

}
