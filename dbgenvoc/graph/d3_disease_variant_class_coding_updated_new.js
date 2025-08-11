function disease_variant_class_coding_graph(arr){

    var Total_entries = arr.variant_type.length;
    // Color scheme based on frequency calculation
    var color_scheme =  [ '#CD212A', '#0F4C81', '#FFA500', '#4A5335', '#798EA4', '#FA7A35', '#00758F', '#EDD59E', '#E8A798', '#9B4722', 
    '#6B5876', '#B89B72', '#282D3C', '#9B9700', '#A09998', '#8dd3c7', '#ffffb3', '#bebada', '#fb8072', '#80b1d3', '#fdb462', '#b3de69', 
    '#fccde5', '#922329', '#bc80bd', '#ccebc5', '#ffed6f', '#1CE6FF', '#FF4A46', '#FFFF00', '#A30059', '#0000A6', '#B79762', '#4FC601', 
    '#FF2F80', '#00C2A0', '#300018', '#7900D7', '#A4E804', '#e6194B', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#42d4f4',
    '#f032e6', '#bfef45', '#fabed4', '#469990', '#dcbeff', '#9A6324', '#fffac8', '#800000', '#aaffc3', '#808000', '#ffd8b1', '#000075',
    '#a9a9a9', '#fafafa', '#000000', '#55C6A9', '#996666', '#663333', '#CC9999', '#993333', '#CC6666', '#CC3333', '#330000', '#660000', 
    '#990000', '#CC0000', '#FF0000', '#FF3333', '#FF6666', '#FF9999', '#FFCCCC', '#FF3300', '#CC3300', '#FF6633', '#CC6633', '#993300', 
    '#FF9966', '#FF6600', '#996633', '#CC9966', '#663300', '#CC6600', '#FF9933', '#FFCC99', '#FF9900', '#CC9933', '#996600', '#FFCC66', 
    '#CC9900', '#FFCC33', '#FFCC00', '#999966', '#666633', '#CCCC99', '#999933', '#CCCC66', '#CCCC33', '#333300', '#666600', '#999900', 
    '#CCCC00', '#FFFF00', '#FFFF33', '#FFFF66', '#FFFF99', '#FFFFCC', '#CCFF00', '#99CC00', '#CCFF33', '#99CC33', '#669900', '#CCFF66', 
    '#99FF00', '#669933', '#99CC66', '#336600', '#66CC00', '#99FF33', '#CCFF99', '#66FF00', '#66CC33', '#339900', '#99FF66', '#33CC00', 
    '#66FF33', '#33FF00', '#669966', '#336633', '#99CC99', '#339933', '#66CC66', '#33CC33', '#003300', '#006600', '#009900', '#00CC00', 
    '#00FF00', '#33FF33', '#66FF66', '#99FF99', '#CCFFCC', '#00FF33', '#00CC33', '#33FF66', '#33CC66', '#009933', '#66FF99', '#00FF66', 
    '#339966', '#66CC99', '#006633', '#00CC66', '#33FF99', '#99FFCC', '#00FF99', '#33CC99', '#009966', '#66FFCC', '#00CC99', '#33FFCC', 
    '#00FFCC', '#669999', '#336666', '#99CCCC', '#339999', '#66CCCC', '#33CCCC', '#003333', '#006666', '#009999', '#00CCCC', '#00FFFF', 
    '#33FFFF', '#66FFFF', '#99FFFF', '#CCFFFF', '#00CCFF', '#0099CC', '#33CCFF', '#3399CC', '#006699', '#66CCFF', '#0099FF', '#336699', 
    '#6699CC', '#003366', '#0066CC', '#3399FF', '#99CCFF', '#0066FF', '#3366CC', '#003399', '#6699FF', '#0033CC', '#3366FF', '#0033FF', 
    '#666699', '#333366', '#9999CC', '#333399', '#6666CC', '#3333CC', '#000033', '#000066', '#000099', '#0000CC', '#0000FF', '#3333FF', 
    '#6666FF', '#9999FF', '#CCCCFF', '#3300FF', '#3300CC', '#6633FF', '#6633CC', '#330099', '#9966FF', '#6600FF', '#663399', '#9966CC', 
    '#330066', '#6600CC', '#9933FF', '#CC99FF', '#9900FF', '#9933CC', '#660099', '#CC66FF', '#9900CC', '#CC33FF', '#CC00FF', '#996699', 
    '#663366', '#CC99CC', '#993399', '#CC66CC', '#CC33CC', '#330033', '#660066', '#990099', '#CC00CC', '#FF00FF', '#FF33FF', '#FF66FF', 
    '#FF99FF', '#FFCCFF', '#FF00CC', '#CC0099', '#FF33CC', '#CC3399', '#990066', '#FF66CC', '#FF0099', '#993366', '#CC6699', '#660033', 
    '#CC0066', '#FF3399', '#FF99CC', '#FF0066', '#CC3366', '#990033', '#FF6699', '#CC0033', '#FF3366', '#FF0033' ];        
    var frequency = _.orderBy(_.map(_.groupBy(arr.gene),d=>({gene:d[0], count:d.length})),'count','desc');
    var frequency_gene_name = _.map(frequency,d=>d.gene);
    var frequency_color_scheme = _.assign(..._.map(frequency_gene_name,(d,i)=>({[d]:i<=color_scheme.length?color_scheme[i]:d3.interpolateSinebow((i-color_scheme.length)/(Total_entries-color_scheme.length))})));
   
    var genes_name = _.uniq(_.map(arr.gene,d=>d));
    var variant_class_data = _.orderBy(_.values(_.groupBy(arr.variant_class)).map(d => ({name: d[0], count: d.length})),'count','desc');
    var variant_class_name_actual = _.map(variant_class_data,d=>d.name);
    var coding = ['In_Frame_Ins', 'De_novo_Start_OutOfFrame', 'Missense_Mutation', 'Silent', 'Nonsense_Mutation', 
                  'Splice_Site', 'De_novo_Start_InFrame', 'Frame_Shift_Del', 'Nonstop_Mutation', 'Frame_Shift_Ins', 
                  'Start_Codon_SNP', 'In_Frame_Del', 'Start_Codon_Del', 'Stop_Codon_Ins', 'Stop_Codon_Del', 'Start_Codon_Ins'];
    var variant_class_name = _.intersection(variant_class_name_actual, coding);

    var disease_name = _.sortBy(_.uniq(arr.disease));
    var disease_data = _.orderBy(_.map(_.groupBy(arr.disease),d=>({name:d[0], count:d.length})),'name','asc');
    var variant_disease_class = new Array();

    var variant_class_loc = _.map(Array(variant_class_name.length),(d1,j)=>_.map(arr.variant_class,(d,i)=>variant_class_name[j]==d?i:'').filter(String));

    for(k=0;k<variant_class_name.length;k++){
    	variant_disease_class[k] = _.map(disease_name,d=>_.assign(..._.map(_.groupBy(_.map(_.map(variant_class_loc[k],(d1,i)=>arr.disease[d1]==d?d1:'').filter(String),d1=>arr.gene[d1])),d1=>({[d1[0]]: d1.length}))));
          for(j=0;j<disease_name.length;j++){
          	for(p=0;p<genes_name.length;p++){
    	      if(typeof variant_disease_class[k][j][genes_name[p]] === 'undefined'){
    	        variant_disease_class[k][j][genes_name[p]]=0;
    	      }
    	  }
        }
    }

    // var variant_class_name = _.map(variant_class_data,d=>d.name.replace(/_/g,' ').replace(/Mutation/g,''));

    for(z=0;z<disease_name.length;z++){
    	  var diff_variant2 = _.map(variant_disease_class,d=>d[z]);

        var diff_variant3 = new Array();
        for (var i = 0; i < diff_variant2.length; i++) { 
          diff_variant3[i] = _.cloneDeep(diff_variant2);
          for(var j = 0; j < diff_variant2.length; j++) {
            if(i != j){
              for(k in genes_name){
                diff_variant3[i][j][genes_name[k]] = 0;
              }
            }
          }
        }        
        // console.log(diff_variant3);
        variant_class_name = _.intersection(variant_class_name_actual, coding);

        var sorted_gene_name = new Array();
        for(v in variant_class_name) {
          sorted_gene_name[v] = _.orderBy(_.map(_.groupBy(_.map(_.map(arr.variant_class,(d,i)=>d==variant_class_name[v]?i:'').filter(String),d=>arr.gene[d])),d=>({'gene': d[0], 'count':d.length})),'count','desc');
        }

        variant_class_name = _.map(variant_class_name,d=>d.replace(/_/g,' ').replace(/Mutation/g,''));

        var total_count = disease_data[z].count;       
        plot_graph(diff_variant3, total_count, sorted_gene_name);
    }


function plot_graph(diff_variant3, total_count, sorted_gene_name){

      var count = variant_class_name.length;
      //------------------------------------------------------------> 
      // If the number of variant is less than 5 then vertical graph
      if(count<=4){
            // For Fixing the sizing issue
            if(count%2==0){
              var count_extra_text = (6 - count);
            }
            else{
              var count_extra_text = (5 - count);
            }
            var random_text = _.map(Array(count_extra_text),(d,i)=>`random_${i}`);
            var for_x_axis_text = _.concat(_.map(Array(_.floor(count_extra_text/2)),(d,i)=>random_text[i]), variant_class_name, _.map(Array(_.ceil(count_extra_text/2)),(d,i)=>random_text[i+_.floor(count_extra_text/2)]));
            
            // Graph Plotting
            var Margin = {top: 30, right: 20, bottom: 40, left: 50};
            var InnerWidth = 432 - Margin.left - Margin.right;
            var InnerHeight = 216 - Margin.top - Margin.bottom;
            // var stack = d3.stack().keys(genes_name);
            // var stack_value = stack(diff_variant2);

            var y_to_per = d3.scaleLinear()
                             .domain([0, total_count])
                             .range([0,100]);

            var y_per_to_axis = d3.scaleLinear()
                                  .domain([0, Math.ceil(y_to_per(_.max(_.map(diff_variant2,d=>_.sum(_.values(d)))))/10)*10])
                                  .rangeRound([InnerHeight,0]);

            var x_axis = d3.scaleBand()
                           .domain(for_x_axis_text)
                           .rangeRound([0,InnerWidth])
                           .padding(0.1);

            var x_height = d3.scaleLinear()
                            .domain([0, for_x_axis_text.length+0.5])
                            .rangeRound([0,InnerWidth]);

            var svg = d3.select("#graph_for_disease_variant_class_coding").append("svg")
                        .attr("preserveAspectRatio", "xMinYMin meet")
                        .attr("viewBox", `0 0 432 216`)
                        .attr("id",`disease_variant_class_${z}`)
                        // .style("background","lightblue")
                        .append("g")
                        .attr("transform", `translate(${Margin.left}, ${Margin.top})`);

            // Graph Name
                     svg.append("text")
                        .attr("x", InnerWidth/2)             
                        .attr("y", -Margin.top/2)
                        .attr("text-anchor", "middle")  
                        .style("font", "bold 18px times")    
                        .text(`Variant Class Coding (${disease_name[z]})`);

            // Percentage Label
                     svg.append("text")
                        .attr("x", (-Margin.left/2)-10)             
                        .attr("y", InnerHeight/2)
                        .attr("text-anchor", "middle")  
                        .style("font", "bold 15px times")    
                        .text("% ↑");

var stack_value = new Array();
for (var ii = 0; ii < diff_variant2.length; ii++) {
        var sorted_genes_list = _.map(sorted_gene_name[ii],d=>d.gene);
        var stack = d3.stack().keys(sorted_genes_list);
        stack_value[ii] = stack(diff_variant3[ii]);
            // Tootltip Definition 
            // This needs to be created before calling
        var tip = new Array();
        tip[ii] = d3.tip()
                        .attr('class', 'd3-tip')
                        .direction('n').offset([-10,0])
                        .html(function(d,i,p) {
                                          var content = "<span style='margin-left: 2.5px;'><b>" + variant_class_name[i].replace(/_/g, " ") + "</b></span><br>";
                                          var xx0=_.map(stack_value[i],a=>a[i][0]);
                                          var xx1=_.map(stack_value[i],a=>a[i][1]);
                                          genes_name_tooltip = _.map(sorted_gene_name[i],d=>d.gene);
                                          content +=`
                                          <table style="margin-top: 2.5px;">
                                          <tr><td>&nbsp;Gene Name: </td><td style="text-align: center"> &nbsp;` + (genes_name_tooltip[_.intersection(_.map(xx1,(a,b)=>a===d[1]?b:''),_.map(xx0,(a,b)=>a===d[0]?b:'')).filter(String)]) + `</td></tr>
                                          <tr><td>&nbsp;Count: </td><td style="text-align: center"> &nbsp;` + (d[1]-d[0]) + `</td></tr>
                                          <tr><td>&nbsp;Total Count: </td><td style="text-align: center"> &nbsp;` + total_count + `</td></tr>
                                          </table>`;                             
                                          return content;
                                          });
                     svg.call(tip[ii]);

            // Main Graph Plotting
            // This is for Multi gene color scheme
            if(genes_name.length>1){
              var group = svg.append("g")

              var series = group.selectAll("g").data(stack_value[ii])
                                .enter().append("g")
                                .style("fill", (d,i)=>frequency_color_scheme[sorted_genes_list[i]])

                          series.selectAll("rect").data(d=>d)
                                .enter().append("rect")
                                .attr("width",d=>x_height(1))
                                .attr("x",(d,i)=>x_axis(variant_class_name[ii]))
                                .on('mouseover', tip[ii].show)
                                .on('mouseout', tip[ii].hide)                    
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
              var group = svg.append("g")

              var series = group.selectAll("g").data(stack_value[ii])
                                .enter().append("g");

                            series.selectAll("rect").data(d=>d)
                                  .enter().append("rect")
                                  .style("fill", (d,i)=>d3.schemeCategory10[i])
                                  .attr("width",d=>x_height(1))
                                  .attr("x",(d,i)=>x_axis(variant_class_name[ii]))
                                  .on('mouseover', tip[ii].show)
                                  .on('mouseout', tip[ii].hide)                      
                                  .attr("y",y_per_to_axis(0))     
                                  .attr("height",0)
                                  .transition().delay(100)
                                  .duration(1000)
                                  .ease(d3.easePolyOut)                  
                                  .attr("y",d=>y_per_to_axis(y_to_per(d[1])))
                                  .attr("height",d=>y_per_to_axis(y_to_per(d[0])) - y_per_to_axis(y_to_per(d[1])));
              }
}
            // Axes Labels
                     svg.append("g")
                        .attr('transform', `translate(0, ${InnerHeight})`)
                        .style("font", "13px times")
                        .call(d3.axisBottom(x_axis)
                                .tickFormat(d=>/random_/.test(d)?'':d));

                                $(`#disease_variant_class_${z} .tick line`).hide();
                                _.map(Array(count),(d,i)=>$($(`#disease_variant_class_${z} .tick line`)[i+_.floor(count_extra_text/2)]).show());

                     svg.append("g")
                        .style("font", "13px times")
                        .call(d3.axisLeft(y_per_to_axis)
                                .tickFormat((d,i)=>i%2==0?d:''));

      }
      //<------------------------------------------------------------ Ends Here 

        //------------------------------------------------------------> 
        // This section is for making horizontal graph
        else{
            // Graph Plotting
            var Margin = {top: 40, right: 40, bottom: 50, left: 100};
            var InnerWidth = 432 - Margin.left - Margin.right;
            var InnerHeight = 216 - Margin.top - Margin.bottom;
            // var stack = d3.stack().keys(genes_name);
            // var stack_value = stack(diff_variant2);
            // console.log(stack_value);
            var x_to_per = d3.scaleLinear()
                             .domain([0, total_count])
                             .range([0,100]);

            var x_per_to_axis = d3.scaleLinear()
                                  .domain([0, Math.ceil(x_to_per(_.max(_.map(diff_variant2,d=>_.sum(_.values(d)))))/10)*10])
                                  .rangeRound([0,InnerWidth]);

            var y_axis = d3.scaleBand()
                           .domain(variant_class_name)
                           .rangeRound([0,InnerHeight])
                           .padding(0.1);

            var y_width = d3.scaleLinear()
                            .domain([0, variant_class_name.length+1.5])
                            .rangeRound([0,InnerHeight]);

            var svg = d3.select("#graph_for_disease_variant_class_coding").append("svg")
                        .attr("preserveAspectRatio", "xMinYMin meet")
                        .attr("viewBox", `0 0 432 216`)
                        .attr("id",`disease_variant_class_${z}`)
                        // .style("background","lightblue")
                        .append("g")
                        .attr("transform", `translate(${Margin.left}, ${Margin.top})`);

            // Graph Name
                     svg.append("text")
                        .attr("x", InnerWidth/2-30)             
                        .attr("y", -Margin.top/2)
                        .attr("text-anchor", "middle")  
                        .style("font", "bold 18px times")    
                        .text(`Variant Class Coding (${disease_name[z]})`);

            // Percentage Label
                     svg.append("text")
                        .attr("x", (InnerWidth/2)-30)             
                        .attr("y", InnerHeight+Margin.bottom/2+10)
                        .attr("text-anchor", "middle")  
                        .style("font", "bold 15px times")    
                        .text("% →");

var stack_value = new Array();
for (var ii = 0; ii < diff_variant2.length; ii++) {
        var sorted_genes_list = _.map(sorted_gene_name[ii],d=>d.gene);
        var stack = d3.stack().keys(sorted_genes_list);
        stack_value[ii] = stack(diff_variant3[ii]);

            // Tootltip Definition 
            // This needs to be created before calling
            var tip = new Array();
            tip[ii] = d3.tip()
                        .attr('class', 'd3-tip')
                        .direction('e').offset([0,20])
                        .html(function(d,i,p) {
                                          var content = "<span style='margin-left: 2.5px;'><b>" + variant_class_name[i].replace(/_/g, " ") + "</b></span><br>";
                                          var xx0=_.map(stack_value[i],a=>a[i][0]);
                                          var xx1=_.map(stack_value[i],a=>a[i][1]);
                                          genes_name_tooltip = _.map(sorted_gene_name[i],d=>d.gene);
                                          content +=`
                                          <table style="margin-top: 2.5px;">
                                          <tr><td>&nbsp;Gene Name: </td><td style="text-align: center"> &nbsp;` + (genes_name_tooltip[_.intersection(_.map(xx1,(a,b)=>a===d[1]?b:''),_.map(xx0,(a,b)=>a===d[0]?b:'')).filter(String)]) + `</td></tr>
                                          <tr><td>&nbsp;Count: </td><td style="text-align: center"> &nbsp;` + (d[1]-d[0]) + `</td></tr>
                                          <tr><td>&nbsp;Total Count: </td><td style="text-align: center"> &nbsp;` + total_count + `</td></tr>
                                          </table>`;                             
                                          return content;
                                          });
                      svg.call(tip[ii]);

            // Main Graph Plotting
            // This is for Multi gene color scheme
            if(genes_name.length>1){
              var group = svg.append("g")

              var series = group.selectAll("g").data(stack_value[ii])
                                .enter().append("g")
                                .style('fill',(d,i)=>frequency_color_scheme[sorted_genes_list[i]]);

                          series.selectAll("rect").data(function(d){return d;})
                                .enter().append("rect")                      
                                .attr("height",d=>y_width(1))
                                .attr("x",d=>x_per_to_axis(x_to_per(d[0])))
                                .attr("y",(d,i)=>y_axis(variant_class_name[ii]))
                                .on('mouseover', tip[ii].show)
                                .on('mouseout', tip[ii].hide)
                                .attr("width",0)
                                .transition().delay(100)
                                .duration(1000)
                                .ease(d3.easePolyOut)                            
                                .attr("width",d=>x_per_to_axis(x_to_per(d[1])) - x_per_to_axis(x_to_per(d[0])));
            }
              // This is for Single gene color scheme
              else{
              var group = svg.append("g")

              var series = group.selectAll("g").data(stack_value[ii])
                                .enter().append("g");

                            series.selectAll("rect").data(function(d){return d;})
                                  .enter().append("rect")
                                  .style('fill',(d,i)=>d3.schemeCategory10[i])
                                  .attr("height",d=>y_width(1))
                                  .attr("x",d=>x_per_to_axis(x_to_per(d[0])))
                                  .attr("y",(d,i)=>y_axis(variant_class_name[ii]))
                                  .on('mouseover', tip[ii].show)
                                  .on('mouseout', tip[ii].hide)   
                                  .attr("width",0)
                                  .transition().delay(100)
                                  .duration(1000)
                                  .ease(d3.easePolyOut)                                                   
                                  .attr("width",d=>x_per_to_axis(x_to_per(d[1])) - x_per_to_axis(x_to_per(d[0])));      
              }
}
            // Axes Labels
                     svg.append("g")
                        .attr('transform', `translate(0, ${InnerHeight})`)
                        .style("font", "13px times")
                        .call(d3.axisBottom(x_per_to_axis));

                     svg.append("g")
                        .style("font", "13px times")
                        .call(d3.axisLeft(y_axis));

        }//<------------------------------------------------------------ Ends Here 

}

}
