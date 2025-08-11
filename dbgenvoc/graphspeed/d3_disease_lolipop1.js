function disease_openTab(evt, tabName) {
  var i, x, tablinks;
  x = document.getElementsByClassName("disease-content-tab"); 
  for (i = 0; i < x.length; i++) {
      x[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("disease-tab");
  for (i = 0; i < x.length; i++) {
      tablinks[i].className = tablinks[i].className.replace(" is-active", "");
  }
  document.getElementById(tabName).style.display = "block";
  evt.currentTarget.className += " is-active";

  tabName = tabName.replace('disease_','');
  if(disease_flag[_.map(genes_name,(d,i)=>d==tabName?i:'').filter(String)]==0){  
    disease_lolipop(dis, tabName);
  }

}
