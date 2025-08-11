function snv_class_graph(arr)
{    
    // Function Starts
    // All Calculations ----=>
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
    var diff_snv_class = new Array();
    var diff_snv_class2 = new Array();
    var snv_name = ['C>T','G>A','C>A','G>T','C>G','G>C','T>A','A>T','T>C','A>G','T>G','A>C'];

    for(i=0;i<genes_name.length;i++){
      diff_snv_class[i]=_.assign(..._.map(_.groupBy(_.map(_.map(_.map(snv_index,l=>arr.gene[l]),((e, z) => e === genes_name[i] ? z : '')).filter(String),p=>only_snv_data[p])),d => ({[d[0]]: d.length})));

      for(var j=0;j<snv_name.length;j++){
      if(typeof diff_snv_class[i][snv_name[j]] === 'undefined'){
        diff_snv_class[i][snv_name[j]]=0;
      }
    }

    }

    for(i=0;i<snv_name.length;i++){
      diff_snv_class2[i]=_.assign(..._.map(_.map(diff_snv_class,d=>d[snv_name[i]]),(d,e)=>({[genes_name[e]]:d})));
    }

    // ----=>

    // Graph Plotting
    var Margin = {top: 30, right: 20, bottom: 40, left: 50};
    var InnerWidth = 432 - Margin.left - Margin.right;
    var InnerHeight = 432 - Margin.top - Margin.bottom;
    var stack = d3.stack().keys(genes_name);
    var stack_value = stack(diff_snv_class2);

    var y_to_per = d3.scaleLinear()
                     .domain([0, Total_entries])
                     .range([0,100]);

    var y_per_to_axis = d3.scaleLinear()
                          .domain([0, Math.ceil(y_to_per(d3.max(snv_class_data,d=>d.count))/10)*10])
                          .rangeRound([InnerHeight,0]);

    var x_axis = d3.scaleBand()
                   .domain(snv_name)
                   .rangeRound([0,InnerWidth])
                   .padding(0.1);

    var x_height = d3.scaleLinear()
                    .domain([0, snv_name.length+1.5])
                    .rangeRound([0,InnerWidth]);

    var svg = d3.select("#graph_for_snv_class").append("svg")
                .attr("preserveAspectRatio", "xMinYMin meet")
                .attr("viewBox", `0 0 ${InnerWidth + Margin.left + Margin.right} ${InnerHeight + Margin.top + Margin.bottom}`)
                // .style("background","lightblue")
                .append("g")
                .attr("transform", `translate(${Margin.left}, ${Margin.top})`);

    // Graph Name
             svg.append("text")
                .attr("x", InnerWidth/2)             
                .attr("y", -Margin.top/2)
                .attr("text-anchor", "middle")  
                .style("font", "bold 18px times")    
                .text("Proportion of SNV Classes");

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
                                  var content = "<span style='margin-left: 2.5px;'><b>" + snv_name[i] + "</b></span><br>";
                                  var xx0=_.map(stack_value,a=>a[i][0]);
                                  var xx1=_.map(stack_value,a=>a[i][1]);                             
                                  content +=`
                                  <table style="margin-top: 2.5px;">
                                  <tr><td>&nbsp;Gene Name: </td><td style="text-align: center"> &nbsp;` + (genes_name[_.intersection(_.map(xx1,(a,b)=>a===d[1]?b:''),_.map(xx0,(a,b)=>a===d[0]?b:'')).filter(String)]) + `</td></tr>
                                  <tr><td>&nbsp;Count: </td><td style="text-align: center"> &nbsp;` + (d[1]-d[0]) + `</td></tr>
                                  <tr><td>&nbsp;Total Count: </td><td style="text-align: center"> &nbsp;` + (Total_entries) + `</td></tr>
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
                .attr('transform', `translate(0, ${InnerWidth})`)
                .style("font", "13px times")
                .call(d3.axisBottom(x_axis));

             svg.append("g")
                .style("font", "13px times")
                .call(d3.axisLeft(y_per_to_axis)
                        .tickFormat((d,i)=>i%2==0?d:''));
}
