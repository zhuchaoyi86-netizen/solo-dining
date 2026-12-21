const $ = id => document.getElementById(id);
const key = "solo-dining:v1";
const dialog = document.querySelector("dialog");
let saved = new Set(), onlySaved = false, matches = [];
try {
  const ids = JSON.parse(localStorage.getItem(key));
  if (Array.isArray(ids)) saved = new Set(places.filter(p => ids.includes(p.id)).map(p => p.id));
} catch { $("notice").hidden = false; }
for (const type of new Set(places.map(p => p.cat))) $("cat").add(new Option(type,type));
const photo = d => "img/recipes/recipe-" + d.id + ".jpg?v=27";
for(const value of [30,40,60,1000]){
 const b=document.createElement("button");
 b.value=value;
 b.innerHTML=(value===1000?"不限":"≤ ¥"+value)+' <span></span><i></i>';
 b.onclick=()=>{$("cost").value=value;render()};
 $("budgets").append(b);
}
function render(){
  const q = $("query").value.trim().toLowerCase();
  const sort = $("sort").value;
  const available = places.filter(p => (!onlySaved || saved.has(p.id)) &&
    (!$("cat").value || p.cat === $("cat").value) &&
    [p.name,p.addr,p.cat,...p.tags,...p.menu.map(d=>d.name)].join(" ").toLowerCase().includes(q));
  const prices=available.map(p=>p.price).sort((a,b)=>a-b), n=prices.length;
  $("mid").textContent=n?"人均中位数 ¥"+(prices[Math.floor(n/2)]+prices[Math.floor((n-1)/2)])/2:"未找到匹配餐厅";
  for(const b of $("budgets").children){
    const count=prices.filter(price=>price<=+b.value).length;
    b.querySelector("i").style.setProperty("--scale",count/(n||1));
    b.querySelector("span").textContent=count+" 家";
    b.setAttribute("aria-pressed",b.value===$("cost").value);
  }
  matches=available.filter(p=>p.price<=+$("cost").value);
  matches.sort((a,b)=>sort==="score"?b.score-a.score:a[sort]-b[sort]);
  $("saved").setAttribute("aria-pressed", onlySaved);
  $("saved").querySelector("i").textContent = saved.size;
  $("total").textContent = (onlySaved?"我的收藏":"餐厅") + " · " + matches.length;
  $("pick").disabled = !matches.length;
  $("list").innerHTML = matches.map(p=>`
    <article><button data-open="${p.id}"><img loading="lazy" decoding="async" src="${photo(p.menu[0])}" alt="${p.menu[0].name}">
    <div class="info"><div class="row"><b>${p.name}</b><strong>★ ${p.score.toFixed(1)}</strong></div>
    <p>${p.cat} · 人均 ¥${p.price}</p><span class="muted">${p.addr}</span></div></button>
    <button class="heart" aria-label="收藏 ${p.name}" aria-pressed="${saved.has(p.id)}" data-save="${p.id}">${saved.has(p.id)?"♥":"♡"}</button></article>`).join("") ||
    '<p id="empty">'+(onlySaved&&!saved.size?'还没有收藏。点击餐厅图片右上角的心形按钮即可收藏。':'没有匹配的餐厅，试试重置筛选。')+'</p>';
}
function show(p){
  $("detail").innerHTML = `<h2 id="title">${p.name}</h2><p>${p.cat} · 人均 ¥${p.price} · ★ ${p.score.toFixed(1)}</p>
    <p class="muted">${p.tags.join(" / ")}</p><h3>菜品</h3>${p.menu.map(d=>`<div class="row"><img src="${photo(d)}" alt=""><div>${d.name}<span class="muted">${d.desc}</span></div><strong>¥${d.price}</strong></div>`).join("")}
    <h3>门店位置</h3><p>${p.addr}</p>
    <img class="map" alt="${p.name}位置示意" src="img/maps/restaurant-${p.id}.jpg">
    <a target="_blank" rel="noopener" href="https://uri.amap.com/marker?position=${p.x},${p.y}&name=${encodeURIComponent(p.name)}">高德地图查看 ↗</a>`;
  dialog.showModal();
  dialog.scrollTop=0;
}
$("list").onclick = e=>{
  const b = e.target.closest("button");
  if (!b) return;
  if (b.dataset.open) return show(places.find(p=>p.id===+b.dataset.open));
  const id = +b.dataset.save;
  saved.has(id) ? saved.delete(id) : saved.add(id);
  try {localStorage.setItem(key, JSON.stringify([...saved]));} catch {$("notice").hidden=false;}
  render();
  document.querySelector('[data-save="'+id+'"]')?.focus({preventScroll:true});
};
$("close").onclick=()=>dialog.close();
$("saved").onclick=()=>{onlySaved=!onlySaved;render();};
$("pick").onclick=()=>show(matches[Math.floor(Math.random()*matches.length)]);
$("reset").onclick=()=>{
  $("query").value="";
  document.querySelectorAll("select").forEach(s=>s.selectedIndex=0);
  onlySaved=false;
  render();
};
for(const id of ["query","cat","cost","sort"]) $(id).oninput=render;
render();
