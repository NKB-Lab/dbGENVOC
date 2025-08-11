function variant_class_coding_non_coding_graph(arr)
{
    // Function Starts
    // All Calculations ----=>
        var Total_entries = arr.variant_class.length;
        var variant_class_data = _.orderBy(_.values(_.groupBy(arr.variant_class)).map(d => ({name: d[0], count: d.length})),'count','desc');
        var genes_name = _.uniq(_.map(arr.gene,d=>d));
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

        var diff_variant= new Array();
        // Coding and Non-coding regions name
        var non_coding = ["IGR", "Intron", "3'UTR", "5'Flank", "5'UTR", "ncRNA"];
        var coding = ['In_Frame_Ins', 'De_novo_Start_OutOfFrame', 'Missense_Mutation', 'Silent', 'Nonsense_Mutation', 
                      'Splice_Site', 'De_novo_Start_InFrame', 'Frame_Shift_Del', 'Nonstop_Mutation', 'Frame_Shift_Ins', 
                      'Start_Codon_SNP', 'In_Frame_Del', 'Start_Codon_Del', 'Stop_Codon_Ins', 'Stop_Codon_Del', 'Start_Codon_Ins'];
        var variant_class_name = _.concat(coding,non_coding);
        var diff_variant_coding = new Array();
        var diff_variant_coding2 = new Array();
        var diff_variant_non_coding = new Array();
        var diff_variant_non_coding2 = new Array();
        var uniq_keys_coding = '';
        var uniq_keys_non_coding = '';

        for(i=0;i<genes_name.length;i++){
          diff_variant[i] = _.assign(..._.map(_.groupBy(_.map(_.map(arr.gene,((e, z) => e == genes_name[i] ? z : '')).filter(String),p=>arr.variant_class[p])),d => ({[d[0]]: d.length})));
          for(var j=0;j<variant_class_name.length;j++){
          if(typeof diff_variant[i][variant_class_name[j]] === 'undefined'){
            diff_variant[i][variant_class_name[j]]=0;
          }
        }
        // Separating coding regions from the total gene-wise list
        diff_variant_coding[i] = _.pick(diff_variant[i],coding);
        // Selecting those regions whose values that are grater then zero
        diff_variant_coding[i] = _.pick(diff_variant_coding[i],_.map(diff_variant_coding[i],(d,i)=>d>0?i:'').filter(String));
        // To find out all the keys of coding regions
        uniq_keys_coding = _.concat(uniq_keys_coding, _.keys(diff_variant_coding[i]));
        // Separating non-coding regions from the total gene-wise list
        diff_variant_non_coding[i] = _.pick(diff_variant[i],non_coding);
        // Selecting those regions whose values that are grater then zero
        diff_variant_non_coding[i] = _.pick(diff_variant_non_coding[i],_.map(diff_variant_non_coding[i],(d,i)=>d>0?i:'').filter(String));
        // To find out all the keys of non-coding regions
        uniq_keys_non_coding = _.concat(uniq_keys_non_coding, _.keys(diff_variant_non_coding[i]));
        }

        // Making the list of unique keys of both regions so that we have same amount of regions on either coding and non-coding regions
        uniq_keys_coding = _.uniq(uniq_keys_coding.filter(String));
        uniq_keys_non_coding = _.uniq(uniq_keys_non_coding.filter(String));

        for(i=0;i<genes_name.length;i++){
          for(var j=0;j<uniq_keys_coding.length;j++){
          if(typeof diff_variant_coding[i][uniq_keys_coding[j]] === 'undefined'){
            diff_variant_coding[i][uniq_keys_coding[j]]=0;
          }
        }          

        }

        for(i=0;i<genes_name.length;i++){
          for(var j=0;j<uniq_keys_non_coding.length;j++){
          if(typeof diff_variant_non_coding[i][uniq_keys_non_coding[j]] === 'undefined'){
            diff_variant_non_coding[i][uniq_keys_non_coding[j]]=0;
          }
        }          

        }

        // Making sure the order is descending order
        var coding_order = _.map(variant_class_data,(d,i)=>_.map(uniq_keys_coding,d1=>d1==d.name?i:'').filter(String)).filter(d=>d.length>0);
        var non_coding_order = _.map(variant_class_data,(d,i)=>_.map(uniq_keys_non_coding,d1=>d1==d.name?i:'').filter(String)).filter(d=>d.length>0);
        uniq_keys_coding = _.map(coding_order, d=>variant_class_data[d].name);
        uniq_keys_non_coding = _.map(non_coding_order, d=>variant_class_data[d].name);

        // For the stacking
        for(i=0;i<uniq_keys_coding.length;i++){
          diff_variant_coding2[i] = _.assign(..._.map(_.map(diff_variant_coding,d=>d[uniq_keys_coding[i]]),(d,e)=>({[genes_name[e]]:d})));
        }

        for(i=0;i<uniq_keys_non_coding.length;i++){
          diff_variant_non_coding2[i] = _.assign(..._.map(_.map(diff_variant_non_coding,d=>d[uniq_keys_non_coding[i]]),(d,e)=>({[genes_name[e]]:d})));
        }        

        // For Scaling based on the maximum value of the data on either case
        var max_coding = uniq_keys_coding.length>0?(variant_class_data[coding_order[0]].count):0;
        var max_non_coding = uniq_keys_non_coding.length>0?(variant_class_data[non_coding_order[0]].count):0;

        //uniq_keys_coding = _.map(uniq_keys_coding,d=>d.replace(/_/g,' ').replace(/Mutation/g,''));
        //uniq_keys_non_coding = _.map(uniq_keys_non_coding,d=>d.replace(/_/g,' ').replace(/Mutation/g,''));

        // Final Data Prepration
        var diff_variant_coding3 = new Array();
        var diff_variant_non_coding3 = new Array();
        for (var i = 0; i < diff_variant_coding2.length; i++) { 
          diff_variant_coding3[i] = _.cloneDeep(diff_variant_coding2);
          for(var j = 0; j < diff_variant_coding2.length; j++) {
            if(i != j){
              for(k in genes_name){
                diff_variant_coding3[i][j][genes_name[k]] = 0;
              }
            }
          }
        }
        
       if(!_.isEmpty(uniq_keys_non_coding)){
        for (var i = 0; i < diff_variant_non_coding2.length; i++) { 
          diff_variant_non_coding3[i] = _.cloneDeep(diff_variant_non_coding2);
          for(var j = 0; j < diff_variant_non_coding2.length; j++) {
            if(i != j){
              for(k in genes_name){
                  diff_variant_non_coding3[i][j][genes_name[k]] = 0;
                }
              }
            }
          }
        }
console.log(_.map(_.groupBy(arr.variant_class),d=>({'name':d[0], 'count':d.length})));
	var sorted_gene_name_coding = new Array();
        var sorted_gene_name_non_coding = new Array();
        for(v in uniq_keys_coding) {
          sorted_gene_name_coding[v] = _.orderBy(_.map(_.groupBy(_.map(_.map(arr.variant_class,(d,i)=>d==uniq_keys_coding[v]?i:'').filter(String),d=>arr.gene[d])),d=>({'gene': d[0], 'count':d.length})),'count','desc');
        }

        for(v in uniq_keys_non_coding) {
          sorted_gene_name_non_coding[v] = _.orderBy(_.map(_.groupBy(_.map(_.map(arr.variant_class,(d,i)=>d==uniq_keys_non_coding[v]?i:'').filter(String),d=>arr.gene[d])),d=>({'gene': d[0], 'count':d.length})),'count','desc');
        }
//console.log(diff_variant_coding2, diff_variant_coding3,sorted_gene_name);
        uniq_keys_coding = _.map(uniq_keys_coding,d=>d.replace(/_/g,' ').replace(/Mutation/g,''));
        uniq_keys_non_coding = _.map(uniq_keys_non_coding,d=>d.replace(/_/g,' ').replace(/Mutation/g,''));
        
	var Margin = {top: 30, right: 20, bottom: 35, left: 100};
        var InnerWidth = 432 - Margin.left - Margin.right;
        var InnerHeight_coding = ((!_.isEmpty(uniq_keys_non_coding) && !_.isEmpty(uniq_keys_coding))?216:432) - Margin.top - Margin.bottom;
        var InnerHeight_non_coding = ((!_.isEmpty(uniq_keys_non_coding) && !_.isEmpty(uniq_keys_coding))?216:432) - Margin.top - Margin.bottom;

// ------------------------------------------------------------------------------------------------------------------=>
// This Section is for graph of Coding Region
    // If the coding regions is empty it'll not be shown
    if(!_.isEmpty(uniq_keys_coding)){
        if(uniq_keys_coding.length<=4){
          // For Fixing the sizing issue
          if(uniq_keys_coding.length%2==0){
            var count_extra_text = (6 - uniq_keys_coding.length);
          }
          else{
            var count_extra_text = (5 - uniq_keys_coding.length);
          }
          var random_text = _.map(Array(count_extra_text),(d,i)=>`random_${i}`);
          var for_y_axis_text = _.concat(_.map(Array(_.floor(count_extra_text/2)),(d,i)=>random_text[i]), uniq_keys_coding, _.map(Array(_.ceil(count_extra_text/2)),(d,i)=>random_text[i+_.floor(count_extra_text/2)]));
        }

        var x_to_per1 = d3.scaleLinear()
                         .domain([0, Total_entries])
                         .range([0,100]);

        var x_per_to_axis1 = d3.scaleLinear()
                              .domain([0, Math.ceil(x_to_per1(max_coding)/10)*10])
                              .rangeRound([0,InnerWidth]);

        var y_axis1 = d3.scaleBand()
                       .domain(uniq_keys_coding.length<=4?for_y_axis_text:uniq_keys_coding)
                       .rangeRound([0,InnerHeight_coding])
                       .padding(0.1);

        var y_width1 = d3.scaleLinear()
                        .domain([0, (uniq_keys_coding.length<=4?for_y_axis_text.length:uniq_keys_coding.length)+((!_.isEmpty(uniq_keys_non_coding) && !_.isEmpty(uniq_keys_coding))?9:0.5)])
                        .rangeRound([0,InnerWidth]);

        var svg1 = d3.select("#graph_for_new_variant_class").append("svg")
                     .attr("preserveAspectRatio", "xMinYMin meet")
                     .attr("viewBox", `0 0 432 ${(!_.isEmpty(uniq_keys_non_coding) && !_.isEmpty(uniq_keys_coding))?216:432}`)
                     .attr("id","coding")
                     .append("g")
                     .attr("transform", `translate(${Margin.left}, ${Margin.top})`);

        // Graph Name
                 svg1.append("text")
                     .attr("x", InnerWidth/2-30)             
                     .attr("y", -Margin.top/2)
                     .attr("text-anchor", "middle")  
                     .style("font", "bold 18px times")    
                     .text("Variant Classification Coding");

        // Percentage Label
                 svg1.append("text")
                     .attr("x", (InnerWidth/2)-30)             
                     .attr("y", InnerHeight_coding+Margin.bottom/2+10)
                     .attr("text-anchor", "middle")  
                     .style("font", "bold 15px times")    
                     .text("% →");



var stack_value1 = new Array();
for (var ii = 0; ii < diff_variant_coding2.length; ii++) {
        var sorted_genes_list = _.map(sorted_gene_name_coding[ii],d=>d.gene);
        var stack = d3.stack().keys(sorted_genes_list);
        stack_value1[ii] = stack(diff_variant_coding3[ii]);

        // Tootltip Definition 
        // This needs to be created before calling
        var tip = new Array();
        tip[ii] = d3.tip()
                    .attr('class', 'd3-tip')
                    .direction('e').offset([0,20])
                    .html(function(d,i,p) {
                                      var content = "<span style='margin-left: 2.5px;'><b>" + uniq_keys_coding[i].replace(/_/g, " ") + "</b></span><br>";
                                      var xx0=_.map(stack_value1[i],a=>a[i][0]);
                                      var xx1=_.map(stack_value1[i],a=>a[i][1]);
                                      genes_name_tooltip = _.map(sorted_gene_name_coding[i],d=>d.gene);
                                      content +=`
                                      <table style="margin-top: 2.5px;">
                                      <tr><td>&nbsp;Gene Name: </td><td style="text-align: center"> &nbsp;` + (genes_name_tooltip[_.intersection(_.map(xx1,(a,b)=>a===d[1]?b:''),_.map(xx0,(a,b)=>a===d[0]?b:'')).filter(String)]) + `</td></tr>
                                      <tr><td>&nbsp;Count: </td><td style="text-align: center"> &nbsp;` + (d[1]-d[0]) + `</td></tr>
                                      <tr><td>&nbsp;Total Count: </td><td style="text-align: center"> &nbsp;` + Total_entries + `</td></tr>
                                      </table>`;                             
                                      return content;
                                      });
                svg1.call(tip[ii]);

        // Main Graph Plotting
        // This is for Multi gene color scheme
        if(genes_name.length>1){
        var group = svg1.append("g")

        var series = group.selectAll("g").data(stack_value1[ii])
                             .enter().append("g")
                             .style('fill',(d,i)=>frequency_color_scheme[sorted_genes_list[i]]);

                      series.selectAll("rect").data(function(d){return d;})
                            .enter().append("rect")                      
                            .attr("height",d=>y_width1(1))
                            .attr("x",d=>x_per_to_axis1(x_to_per1(d[0])))
                            .attr("y",(d,i)=>y_axis1(uniq_keys_coding[ii]))
                            .on('mouseover', tip[ii].show)
                            .on('mouseout', tip[ii].hide)
                            .attr("width",0)
                            .transition().delay(100)
                            .duration(1000)
                            .ease(d3.easePolyOut)                            
                            .attr("width",d=>x_per_to_axis1(x_to_per1(d[1])) - x_per_to_axis1(x_to_per1(d[0])));       
        }
          // This is for Single gene color scheme
          else{
              var group = svg1.append("g")

              var series = group.selectAll("g").data(stack_value1[ii])
                               .enter().append("g");

                        series.selectAll("rect").data(function(d){return d;})
                              .enter().append("rect")
                              .style('fill',(d,i)=>d3.schemeCategory10[i])
                              .attr("height",d=>y_width1(1))
                              .attr("x",d=>x_per_to_axis1(x_to_per1(d[0])))
                              .attr("y",(d,i)=>y_axis1(uniq_keys_coding[ii]))
                              .on('mouseover', tip[ii].show)
                              .on('mouseout', tip[ii].hide)   
                              .attr("width",0)
                              .transition().delay(100)
                              .duration(1000)
                              .ease(d3.easePolyOut)                                                   
                              .attr("width",d=>x_per_to_axis1(x_to_per1(d[1])) - x_per_to_axis1(x_to_per1(d[0])));      
          }
}
        // Axes Labels
                 svg1.append("g")
                     .style("font", "13px times")
                     .call(d3.axisLeft(y_axis1)
                             .tickFormat(d=>/random_/.test(d)?'':d));

                 if(uniq_keys_coding.length<=4){      
                    $('#coding .tick line').hide();
                    _.map(Array(uniq_keys_coding.length),(d,i)=>$($('#coding .tick line')[i+_.floor(count_extra_text/2)]).show());
                 }

                 svg1.append("g")
                     .attr('transform', `translate(0, ${InnerHeight_coding})`)
                     .style("font", "13px times")
                     .call(d3.axisBottom(x_per_to_axis1));                     


    }

// console.log(svg1.node());
// ------------------------------------------------------------------------------------------------------------------=>
// This Section is for graph of Non-Coding Region
    if(!_.isEmpty(uniq_keys_non_coding)){
        if(uniq_keys_non_coding.length<=3){
          // For Fixing the sizing issue
          if(uniq_keys_non_coding.length%2==0){
            var count_extra_text = (6 - uniq_keys_non_coding.length);
          }
          else{
            var count_extra_text = (5 - uniq_keys_non_coding.length);
          }
          var random_text = _.map(Array(count_extra_text),(d,i)=>`random_${i}`);
          var for_y_axis_text = _.concat(_.map(Array(_.floor(count_extra_text/2)),(d,i)=>random_text[i]), uniq_keys_non_coding, _.map(Array(_.ceil(count_extra_text/2)),(d,i)=>random_text[i+_.floor(count_extra_text/2)]));
        }


        var x_to_per2 = d3.scaleLinear()
                         .domain([0, Total_entries])
                         .range([0,100]);

        var x_per_to_axis2 = d3.scaleLinear()
                              .domain([0, Math.ceil(x_to_per2(max_non_coding)/10)*10])
                              .rangeRound([0,InnerWidth]);

        var y_axis2 = d3.scaleBand()
                       .domain(uniq_keys_non_coding.length<=3?for_y_axis_text:uniq_keys_non_coding)
                       .rangeRound([0,InnerHeight_non_coding])
                       .padding(0.1);

        var y_width2 = d3.scaleLinear()
                        .domain([0, (uniq_keys_non_coding.length<=3?for_y_axis_text.length:uniq_keys_non_coding.length)+((!_.isEmpty(uniq_keys_non_coding) && !_.isEmpty(uniq_keys_coding))?9:0.5)])
                        .rangeRound([0,InnerWidth]);

        var svg2 = d3.select("#graph_for_new_variant_class").append("svg")
                     .attr("preserveAspectRatio", "xMinYMin meet")
                     .attr("viewBox", `0 0 432 ${(!_.isEmpty(uniq_keys_non_coding) && !_.isEmpty(uniq_keys_coding))?216:432}`)
                     .attr("id","non_coding")
                     .append("g")
                     .attr("transform", `translate(${Margin.left}, ${Margin.top})`);

        // Graph Name
                 svg2.append("text")
                     .attr("x", InnerWidth/2-30)             
                     .attr("y", -Margin.top/2)
                     .attr("text-anchor", "middle")  
                     .style("font", "bold 18px times")    
                     .text("Variant Classification Non-Coding");

        // Percentage Label
                 svg2.append("text")
                     .attr("x", (InnerWidth/2)-30)             
                     .attr("y", InnerHeight_non_coding+Margin.bottom/2+10)
                     .attr("text-anchor", "middle")  
                     .style("font", "bold 15px times")    
                     .text("% →");

var stack_value2 = new Array();
for (var ii = 0; ii < diff_variant_non_coding2.length; ii++) {
        var sorted_genes_list = _.map(sorted_gene_name_non_coding[ii],d=>d.gene);
        var stack = d3.stack().keys(sorted_genes_list);
        stack_value2[ii] = stack(diff_variant_non_coding3[ii]);
        console.log(diff_variant_non_coding3.length,diff_variant_non_coding2.length);
	// Tootltip Definition 
        // This needs to be created before calling
        var tip = new Array();
        tip[ii] = d3.tip()
                    .attr('class', 'd3-tip')
                    .direction('e').offset([0,20])
                    .html(function(d,i,p) {
                                      var content = "<span style='margin-left: 2.5px;'><b>" + uniq_keys_non_coding[i].replace(/_/g, " ") + "</b></span><br>";
                                      var xx0=_.map(stack_value2[i],a=>a[i][0]);
                                      var xx1=_.map(stack_value2[i],a=>a[i][1]);
                                      genes_name_tooltip = _.map(sorted_gene_name_non_coding[i],d=>d.gene);
                                      content +=`
                                      <table style="margin-top: 2.5px;">
                                      <tr><td>&nbsp;Gene Name: </td><td style="text-align: center"> &nbsp;` + (genes_name_tooltip[_.intersection(_.map(xx1,(a,b)=>a===d[1]?b:''),_.map(xx0,(a,b)=>a===d[0]?b:'')).filter(String)]) + `</td></tr>
                                      <tr><td>&nbsp;Count: </td><td style="text-align: center"> &nbsp;` + (d[1]-d[0]) + `</td></tr>
                                      <tr><td>&nbsp;Total Count: </td><td style="text-align: center"> &nbsp;` + Total_entries + `</td></tr>
                                      </table>`;                             
                                      return content;
                                      });
                svg2.call(tip[ii]);

        // Main Graph Plotting
        // This is for Multi gene color scheme
        if(genes_name.length>1){
            var group = svg2.append("g")

            var series = group.selectAll("g").data(stack_value2[ii])
                              .enter().append("g")
                              .style('fill',(d,i)=>frequency_color_scheme[sorted_genes_list[i]]);

                      series.selectAll("rect").data(function(d){return d;})
                            .enter().append("rect")                      
                            .attr("height",d=>y_width2(1))
                            .attr("x",d=>x_per_to_axis2(x_to_per2(d[0])))
                            .attr("y",(d,i)=>y_axis2(uniq_keys_non_coding[ii]))
                            .on('mouseover', tip[ii].show)
                            .on('mouseout', tip[ii].hide)
                            .attr("width",0)
                            .transition().delay(100)
                            .duration(1000)
                            .ease(d3.easePolyOut)                            
                            .attr("width",d=>x_per_to_axis2(x_to_per2(d[1])) - x_per_to_axis2(x_to_per2(d[0])));
        }
          // This is for Single gene color scheme
          else{
              var group = svg2.append("g")

              var series = group.selectAll("g").data(stack_value2[ii])
                                .enter().append("g");

                        series.selectAll("rect").data(function(d){return d;})
                              .enter().append("rect")
                              .style('fill',(d,i)=>d3.schemeCategory10[i])
                              .attr("height",d=>y_width2(1))
                              .attr("x",d=>x_per_to_axis2(x_to_per2(d[0])))
                              .attr("y",(d,i)=>y_axis2(uniq_keys_non_coding[ii]))
                              .on('mouseover', tip[ii].show)
                              .on('mouseout', tip[ii].hide)   
                              .attr("width",0)
                              .transition().delay(100)
                              .duration(1000)
                              .ease(d3.easePolyOut)                                                   
                              .attr("width",d=>x_per_to_axis2(x_to_per2(d[1])) - x_per_to_axis2(x_to_per2(d[0])));      
          }
}

        // Axes Labels
                 svg2.append("g")
                     .style("font", "13px times")
                     .call(d3.axisLeft(y_axis2)
                             .tickFormat(d=>/random_/.test(d)?'':d));

                 if(uniq_keys_coding.length<=4){   
                     $('#non_coding .tick line').hide();
                     _.map(Array(uniq_keys_non_coding.length),(d,i)=>$($('#non_coding .tick line')[i+_.floor(count_extra_text/2)]).show());
                 }

                 svg2.append("g")
                     .attr('transform', `translate(0, ${InnerHeight_non_coding})`)
                     .style("font", "13px times")
                     .call(d3.axisBottom(x_per_to_axis2));

    }

};
