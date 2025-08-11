function normal_openTab(evt, tabName) {
  var i, x, tablinks;
  x = document.getElementsByClassName("normal-content-tab"); 
  for (i = 0; i < x.length; i++) {
      x[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("normal-tab");
  for (i = 0; i < x.length; i++) {
      tablinks[i].className = tablinks[i].className.replace(" is-active", "");
  }
  document.getElementById(tabName).style.display = "block";
  evt.currentTarget.className += " is-active";

  tabName = tabName.replace('normal_','');
console.log(tabName);
  if(normal_flag[_.map(normal_genes_name,(d,i)=>d==tabName?i:'').filter(String)]==0){  
    normal_lolipop(arr, tabName);
  }

}
