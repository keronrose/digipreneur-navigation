document.querySelectorAll('.dpnav').forEach(nav=>{
  const menu=nav.querySelector('.dp-toggle'),panel=nav.querySelector('.dp-panel');
  const search=nav.querySelector('details'),mobile=matchMedia('(max-width: 860px)');
  const buttons=[];
  function show(button,open){
    button.setAttribute('aria-expanded',String(open));
    document.getElementById(button.getAttribute('aria-controls')).hidden=!open;
  }
  function close(){
    buttons.forEach(b=>show(b,false));
    search.open=false;
  }
  nav.querySelectorAll('.dp-links > li > .sub-menu').forEach((list,i)=>{
    const button=document.createElement('button');
    list.id=panel.id+'-group-'+i;
    button.textContent='⌄';
    button.setAttribute('aria-label','More in '+list.parentNode.querySelector('a').textContent);
    button.setAttribute('aria-controls',list.id);
    list.before(button);
    buttons.push(button);
    button.onclick=()=>{const open=list.hidden;close();show(button,open)};
  });
  search.ontoggle=()=>{if(search.open)buttons.forEach(b=>show(b,false))};
  function reset(){close();menu.hidden=!mobile.matches;show(menu,!mobile.matches)}
  menu.onclick=()=>{close();show(menu,panel.hidden)};
  nav.addEventListener('keydown',e=>{
    if(e.key!=='Escape')return;
    const active=buttons.find(b=>b.getAttribute('aria-expanded')==='true');
    if(active || search.open){close();(active||search.querySelector('summary')).focus()}
    else if(mobile.matches){reset();menu.focus()}
  });
  ['click','focusin'].forEach(event=>document.addEventListener(event,e=>{if(!nav.contains(e.target))reset()}));
  mobile.addEventListener('change',reset);
  nav.classList.add('ready');
  reset();
});
