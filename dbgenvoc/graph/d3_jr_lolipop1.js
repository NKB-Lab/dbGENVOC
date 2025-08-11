function jr_openTab(evt, tabName) {
  var i, x, tablinks;
  x = document.getElementsByClassName("jr-content-tab"); 
  for (i = 0; i < x.length; i++) {
      x[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("jr-tab");
  for (i = 0; i < x.length; i++) {
      tablinks[i].className = tablinks[i].className.replace(" is-active", "");
  }
  document.getElementById(tabName).style.display = "block";
  evt.currentTarget.className += " is-active";

  tabName = tabName.replace('jr_','');
  if(jr_flag[_.map(genes_jr,(d,i)=>d==tabName?i:'').filter(String)]==0){  
    jr_lolipop(disjr, tabName);
  }

}
