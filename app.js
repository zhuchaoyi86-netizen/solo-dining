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
  const available = places.filter(p => (!onlySaved || saved.has(p.id)) && (!tag || p.tags.includes(tag)) &&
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
  $("total").textContent = (onlySaved?"我的收藏":sort==="score"?"口碑榜":"为你推荐") + " · " + matches.length;
  $("pick").disabled = !matches.length;
  $("list").innerHTML = matches.map(p=>`
    <article><button data-open="${p.id}"><img loading="lazy" decoding="async" src="${photo(p.menu[0])}" alt="${p.menu[0].name}">
    <div class="info"><div class="row"><b>${p.name}</b><strong>★ ${p.score.toFixed(1)}</strong></div>
    <p>${p.cat} · 人均 ¥${p.price}</p><div class="labels">${p.tags.join("　")}</div><span class="muted">${p.addr}</span></div></button>
    <button class="heart" aria-label="收藏 ${p.name}" aria-pressed="${saved.has(p.id)}" data-save="${p.id}">${saved.has(p.id)?"♥":"♡"}</button></article>`).join("") ||
    '<p id="empty">'+(onlySaved&&!saved.size?'还没有收藏。点击餐厅图片右上角的心形按钮即可收藏。':'没有匹配的餐厅，试试重置筛选。')+'</p>';
}
function show(p){
  $("detail").innerHTML = `<h2 id="title">${p.name}</h2><p>${p.cat} · 人均 ¥${p.price} · ★ ${p.score.toFixed(1)}</p>
    <p class="muted">${p.tags.join(" / ")}</p><h3>菜品</h3>${p.menu.map(d=>`<div class="row"><img src="${photo(d)}" alt=""><div>${d.name}<span class="muted">${d.desc}</span></div><strong>¥${d.price}</strong></div>`).join("")}
    <h3>门店位置</h3><p>${p.addr}</p>
    <img class="map" alt="${p.name}位置示意" src="img/maps/restaurant-${p.id}.jpg">
    <a target="_blank" rel="noopener" href="https://uri.amap.com/marker?position=${p.x},${p.y}&name=${encodeURIComponent(p.name)}">高德地图查看 ↗</a>`;
  addReview(p);dialog.showModal();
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
  document.querySelectorAll("main select").forEach(s=>s.selectedIndex=0);
  onlySaved=false;tag="";markTags();
  render();
};
for(const id of ["query","cat","cost","sort"]) $(id).oninput=render;
let tag="", notes={}
const noteKey='solo:visits:v1'
try{notes=JSON.parse(localStorage.getItem(noteKey))||{}}catch{}
const dims=['综合','私密性','服务舒适度','分量','氛围','性价比']
const safe=s=>String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
function storeNotes(){try{localStorage.setItem(noteKey,JSON.stringify(notes))}catch{$('notice').hidden=false}}
function markTags(){
 $('tags').innerHTML=[...new Set(places.flatMap(p=>p.tags))].map(t=>`<button aria-pressed="${tag===t}">${t}</button>`).join('')
 for(const b of $('tags').children)b.onclick=()=>{tag=tag===b.textContent?'':b.textContent;markTags();render()}
}
function results(){$('total').scrollIntoView({block:'start'})}
$('find').onclick=results
$('query').onkeydown=e=>{if(e.key==='Enter')results()}
$('rank').onclick=()=>{$('sort').value='score';render();results()}
function addReview(p){
 const n=notes[p.id]||{}
 $('detail').insertAdjacentHTML('beforeend',`<div class="visit"><button id="check" aria-pressed="${!!n.day}">${n.day?'取消打卡 · '+n.day:'在这里打卡'}</button><button id="write">${n.text?'编辑评价':'写评价'}</button></div>
 <p class="muted">本机演示 · 评分不计入店铺样本均分</p>
 ${n.text?`<p>我的评价 · ${n.state}</p><p>${safe(n.text)}</p><small>${dims.map((d,i)=>d+' '+n.scores[i]).join('　')}</small>`:''}
 <form hidden id="rating"><div class="stars">${dims.map((d,i)=>`<label>${d}<select aria-label="${d}">${[5,4,3,2,1].map(v=>`<option value="${v}" ${v===(n.scores?.[i]||4)?'selected':''}>${v} 星</option>`).join('')}</select></label>`).join('')}</div><textarea required minlength="10" maxlength="500" placeholder="分享这次体验（10 至 500 字）">${safe(n.text||'')}</textarea><button>提交本机审核</button></form>`)
 $('check').onclick=()=>{n.day=n.day?'':new Date().toLocaleDateString('zh-CN');notes[p.id]=n;storeNotes();$('check').textContent=n.day?'取消打卡 · '+n.day:'在这里打卡';$('check').setAttribute('aria-pressed',!!n.day)}
 $('write').onclick=()=>{$('rating').hidden=false;$('rating').scrollIntoView()}
 $('rating').onsubmit=e=>{
 e.preventDefault();const text=e.target.querySelector('textarea').value.trim()
 if([...text].length<10)return alert('请至少填写 10 个字')
 notes[p.id]={...n,text,scores:[...e.target.querySelectorAll('select')].map(x=>+x.value),state:'待审核'}
 storeNotes();show(p);$('write').scrollIntoView()
 }
}
function sheet(title,body){
 $('detail').innerHTML=`<h2 id="title">${title}</h2>${body}`
 $('detail').querySelectorAll('[data-id]').forEach(b=>b.onclick=()=>show(places.find(p=>p.id===+b.dataset.id)))
 dialog.showModal();dialog.scrollTop=0
}
$('dishes').onclick=()=>sheet('菜品图鉴',matches.flatMap(p=>p.menu.map(d=>`<button class="dish" data-id="${p.id}"><img width="82" src="${photo(d)}" alt=""><span>${d.name}　¥${d.price}<br><small>${p.name}</small></span></button>`)).join('')||'当前筛选无结果')
function records(mode){
 let rows=places.filter(p=>{const n=notes[p.id];return mode==='demo'?n?.text:mode==='map'?n?.day:n?.text||n?.day||saved.has(p.id)})
 sheet({demo:'评价审核 · 仅本机',mine:'我的足迹',map:'打卡地图'}[mode],'<p>本浏览器演示记录，不会发送给商家。</p>'+ (rows.map(p=>{
 const n=notes[p.id]||{}
 return `<div class="entry"><button data-id="${p.id}">${p.name} ↗</button> ${saved.has(p.id)?'♥':''} ${n.day||''}
 ${mode==='map'?`<img class="map" src="img/maps/restaurant-${p.id}.jpg" alt="${p.name}地图">${p.addr}`:''}
 ${n.text?`<p>${n.state} · ${safe(n.text)}</p><small>${dims.map((d,i)=>d+' '+n.scores[i]).join('　')}</small>`:''}
 ${mode==='demo'&&n.state==='待审核'?`<div><button data-audit="${p.id}">通过</button><button data-audit="${p.id}">驳回</button></div>`:''}</div>`
 }).join('')||'暂无记录，请打开餐厅详情打卡或评价。'))
 for(const b of $('detail').querySelectorAll('[data-audit]'))b.onclick=()=>{notes[b.dataset.audit].state='已'+b.textContent;storeNotes();records(mode)}
}
for(const mode of ['mine','map','demo'])$(mode).onclick=()=>records(mode)
markTags();render()
