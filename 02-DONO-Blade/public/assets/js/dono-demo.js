/* DONO Laravel: front-end-only demonstration. No PHP API, accounts or payments. */
(() => {
  'use strict';
  const items = [{"id": 1, "name": "Rose Gift Box", "category": "Gift Boxes", "price": 25, "image": "/assets/img/rosebox-BFdSCxmqvYc-unsplash.jpg", "description": "A classic romantic gift for someone special."}, {"id": 2, "name": "Perfume Set", "category": "Perfumes", "price": 33, "image": "/assets/img/laura-chouette-eGBXbKtjbik-unsplash.jpg", "description": "A stylish fragrance selection."}, {"id": 3, "name": "Cozy Gift Basket", "category": "Gift Boxes", "price": 42, "image": "/assets/img/cozy-gift-basket.jpg", "description": "A cozy gift bundle for lovely moments."}, {"id": 4, "name": "Luxury Watch", "category": "Jewelry", "price": 55, "image": "/assets/img/brand-1.jpg", "description": "A thoughtful little touch of elegance."}, {"id": 5, "name": "Flowers & Chocolate", "category": "Flowers", "price": 29, "image": "/assets/img/flower-chocolate-hamper.jpg", "description": "Flowers, chocolate and a lot of love."}, {"id": 6, "name": "Spa Hamper", "category": "Gift Boxes", "price": 38, "image": "/assets/img/spa-hamper.jpg", "description": "Relaxation delivered in a gift box."}, {"id": 7, "name": "Birthday Surprise", "category": "Packages", "price": 35, "image": "/assets/img/pastel-gift-box.jpg", "description": "Everything needed to celebrate a birthday."}, {"id": 8, "name": "Green Gift Set", "category": "Packages", "price": 48, "image": "/assets/img/green-gift-set.jpg", "description": "Modern gift bundle with a fresh twist."}, {"id": 9, "name": "Teddy Gift", "category": "Toys", "price": 20, "image": "/assets/img/teddy-gift.jpg", "description": "An adorable gesture for someone special."}, {"id": 10, "name": "Wedding Bouquet", "category": "Flowers", "price": 45, "image": "/assets/img/bouquet-gift.jpg", "description": "A timeless floral gift."}, {"id": 11, "name": "Snack Box", "category": "Packages", "price": 24, "image": "/assets/img/snack-box.jpg", "description": "A fun assortment of tasty surprises."}, {"id": 12, "name": "Premium Gift Box", "category": "Gift Boxes", "price": 39, "image": "/assets/img/gift-box.jpg", "description": "Beautifully packed, ready to gift."}];
  const $=(s,r=document)=>r.querySelector(s);
  const $$=(s,r=document)=>Array.from(r.querySelectorAll(s));
  const money=x=>Number(x).toFixed(2)+' USD';
  const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const read=(key)=>{try{return JSON.parse(localStorage.getItem('dono_demo_'+key)||'[]')}catch{return []}};
  const write=(key,ids)=>localStorage.setItem('dono_demo_'+key,JSON.stringify(ids));
  const notify=message=>{let el=$('#dono-demo-notice');if(!el){el=document.createElement('div');el.id='dono-demo-notice';el.className='dono-demo-banner';document.body.append(el)}el.textContent=message;clearTimeout(el._timer);el._timer=setTimeout(()=>el.remove(),3000)};
  const add=(key,id)=>{const ids=read(key);if(!ids.includes(id))ids.push(id);write(key,ids);notify(key==='wishlist'?'Saved to wishlist (demo)':'Added to cart (demo)')};
  function demoNav(){
    if($('.dono-public-header')||$('.admin-layout')||$('.scene.s1')||$('.dono-auth-page'))return;
    const links=[['/landing.html','Home'],['/products.html','Explore'],['/cart.html','Cart'],['/wishlist.html','Wishlist'],['/admin/index.html','Admin']];
    const bar=document.createElement('div');bar.className='dono-demo-menu';bar.innerHTML=links.map(([u,t])=>`<a href="${u}">${t}</a>`).join('');document.body.prepend(bar);
  }
  function card(p){return `<article class="dono-demo-product"><img src="${esc(p.image)}" alt="${esc(p.name)}" loading="lazy"><div class="details"><small>${esc(p.category)}</small><h3>${esc(p.name)}</h3><strong>${money(p.price)}</strong><div class="actions"><a href="/product-details.html?id=${p.id}">Details ↗</a><button data-cart-id="${p.id}">+ Bag</button><button data-wish-id="${p.id}" aria-label="Save to wishlist">♡</button></div></div></article>`}
  function explore(){
    const grid=$('#shop-grid');if(!grid)return;
    const search=$('#shop-search'),category=$('#shop-category'),type=$('#shop-type'),tabs=$('#category-tabs');
    const cats=[...new Set(items.map(p=>p.category))];
    if(category)category.innerHTML='<option value="">Every category</option>'+cats.map(c=>`<option value="${esc(c)}">${esc(c)}</option>`).join('');
    if(tabs)tabs.innerHTML='<button type="button" data-category="" class="active">All gifts ✳</button>'+cats.map(c=>`<button type="button" data-category="${esc(c)}">${esc(c)}</button>`).join('');
    function render(){let chosen=category?.value||'',q=search?.value.trim().toLowerCase()||'',format=type?.value||'';
      let results=items.filter(p=>(!chosen||p.category===chosen)&&(!q||(p.name+' '+p.description).toLowerCase().includes(q))&&(!format||(format==='package'?p.category==='Packages':format==='normal'?p.category!=='Packages':false)));
      grid.innerHTML=results.map(card).join('')||'<p>No matching gifts. Try clearing filters.</p>';
      if($('#shop-message'))$('#shop-message').textContent=`${results.length} gifts to discover — demo products`;
      $$('#category-tabs [data-category]').forEach(b=>{b.classList.toggle('active',b.dataset.category===chosen);b.setAttribute('aria-current',b.dataset.category===chosen?'true':'false')});
    }
    search?.addEventListener('input',render);category?.addEventListener('change',render);type?.addEventListener('change',render);
    $('#discovery-form')?.addEventListener('submit',e=>{e.preventDefault();render();$('#shop-products')?.scrollIntoView({behavior:'smooth'})});
    $('#shop-reset')?.addEventListener('click',()=>{if(search)search.value='';if(category)category.value='';if(type)type.value='';render()});
    tabs?.addEventListener('click',e=>{const b=e.target.closest('[data-category]');if(b&&category){category.value=b.dataset.category;render()}});
    render();
  }
  function details(){const box=$('#product-content');if(!box)return;const p=items.find(x=>x.id===Number(new URLSearchParams(location.search).get('id')))||items[0];
    box.innerHTML=`<div class="product-layout dono-product-layout"><div class="product-gallery"><div class="main-image-wrapper"><img class="main-product-image" src="${esc(p.image)}" alt="${esc(p.name)}"></div></div><div class="product-info"><p class="product-category">${esc(p.category)}</p><h1 class="product-title">${esc(p.name)}</h1><p class="product-description">${esc(p.description)}</p><div class="product-price">${money(p.price)}</div><p class="stock-status">Available for demo</p><div style="display:flex;gap:12px;margin:22px 0"><button type="button" data-cart-id="${p.id}">Add to Bag</button><button type="button" data-wish-id="${p.id}">♡ Wishlist</button></div><a href="/products.html">← Back to products</a></div></div>`;
    if($('#product-reviews'))$('#product-reviews').innerHTML='<h2>Customer reviews</h2><p>Reviews require the original backend. This is a frontend-only demo.</p>';
  }
  function wishlist(){const grid=$('#wishlist-grid');if(!grid)return;const selected=items.filter(p=>read('wishlist').includes(p.id));grid.innerHTML=selected.map(card).join('');if($('#wishlist-count'))$('#wishlist-count').textContent=`Your Favorites (${selected.length})`;if($('#empty-wishlist'))$('#empty-wishlist').hidden=!!selected.length}
  function cart(){const box=$('#cart-products');if(!box)return;const selected=items.filter(p=>read('cart').includes(p.id));const sum=selected.reduce((a,p)=>a+p.price,0);
    box.innerHTML=selected.map(p=>`<div class="dono-demo-message" style="display:flex;align-items:center;gap:15px"><img src="${p.image}" width="65" height="65" style="object-fit:cover;border-radius:8px"><strong>${esc(p.name)}</strong><span>${money(p.price)}</span><button type="button" data-remove-cart="${p.id}">Remove</button></div>`).join('')||'<div class="dono-demo-message">Your cart is empty. <a href="/products.html">Explore gifts</a></div>';
    const map={'#cart-count':`Your Items (${selected.length})`,'#cart-subtotal':money(sum),'#cart-total':money(sum)};Object.entries(map).forEach(([sel,v])=>{const el=$(sel);if(el)el.textContent=v});
    if($('#empty-cart'))$('#empty-cart').hidden=!!selected.length;
    $('.checkout-btn')?.addEventListener('click',e=>{e.preventDefault();notify('Checkout requires a backend. Frontend demo only.')});
  }
  function auth(){['#loginForm','#registerForm','#profile-form'].forEach(s=>$(s)?.addEventListener('submit',e=>{e.preventDefault();notify('Demo only: no backend account or database.') }));}
  function admin(){if(!$('.admin-layout'))return;
    const sidebar=$('#adminSidebar'),topbar=$('#adminTopbar');
    const load=(url,target)=>target&&fetch(url).then(r=>r.text()).then(txt=>{target.innerHTML=txt;init()}).catch(()=>{});
    load('/admin/components/sidebar.html',sidebar);load('/admin/components/topbar.html',topbar);
    const names={'index.html':'Dashboard','products.html':'Products Management','categories.html':'Categories Management','reviews.html':'Reviews Management','users.html':'Users Management','orders.html':'Orders','payments.html':'Payments','coupons.html':'Coupons','logs.html':'Logs','custom-box-catalog.html':'Custom Box Catalog'};
    const cur=location.pathname.split('/').pop(),name=names[cur]||'Admin';
    function init(){if($('#adminPageTitle'))$('#adminPageTitle').textContent=name;if($('#adminBreadcrumb'))$('#adminBreadcrumb').textContent='Admin / '+name;
      if($('#adminAccountName'))$('#adminAccountName').textContent='Demo Admin';
      $$('.admin-nav-link').forEach(a=>a.classList.toggle('active',a.getAttribute('href')===cur));
      $('#adminMenuButton')?.addEventListener('click',()=>sidebar?.classList.add('open'));
      $('#adminDrawerClose')?.addEventListener('click',()=>sidebar?.classList.remove('open'));
      $('#adminLogoutBtn')?.addEventListener('click',()=>location.href='/landing.html');
      if(window.lucide)window.lucide.createIcons();
    }
    const map={'#dashboardNetSales':'$2,450','#dashboardTotalOrders':'62','#dashboardAverageOrder':'$39.52','#dashboardPendingOrders':'8'};
    Object.entries(map).forEach(([sel,v])=>{const el=$(sel);if(el)el.textContent=v});
    // Dummy visible admin tables where the old frontend expected asynchronous API data.
    $$('#adminSidebar ~ main [id], .admin-main [id]').forEach(el=>{if(el.tagName==='TBODY'&&!el.children.length){el.innerHTML='<tr><td colspan="12">Frontend demo: connect a backend to load records.</td></tr>'}});
  }
  function setup(){demoNav();explore();details();wishlist();cart();auth();admin();
    document.addEventListener('click',e=>{const bag=e.target.closest('[data-cart-id]'),wish=e.target.closest('[data-wish-id]'),remove=e.target.closest('[data-remove-cart]');if(bag)add('cart',Number(bag.dataset.cartId));if(wish){add('wishlist',Number(wish.dataset.wishId));wishlist()}if(remove){write('cart',read('cart').filter(id=>id!==Number(remove.dataset.removeCart)));cart();notify('Removed from cart')}});
    // Presentation-only notice for advanced features requiring the original PHP server.
    const target=$('#builder-content');if(target)target.innerHTML='<div class="dono-demo-message"><strong>Custom Box Builder</strong><p>This interface originally loads its catalog from the PHP API. The catalog is not connected in this frontend assignment.</p><a href="/products.html">Explore demo gifts →</a></div>';
    const orders=$('#orders-list');if(orders)orders.innerHTML='<div class="dono-demo-message">Orders will be available when a backend is connected.</div>';
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',setup);else setup();
})();
