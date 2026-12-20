/* ============================================================
   Bazaar — dependency-free vanilla JS. Guard-claused module inits.
   ============================================================ */
(function () {
  "use strict";
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- toast helper ---------- */
  function toast(msg) {
    var wrap = document.getElementById("toastWrap");
    if (!wrap) return;
    var t = document.createElement("div");
    t.className = "bz-toast";
    t.setAttribute("role", "status");
    t.innerHTML =
      '<span class="ti"><svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></span><span>' +
      msg + "</span>";
    wrap.appendChild(t);
    requestAnimationFrame(function () { t.classList.add("show"); });
    setTimeout(function () {
      t.classList.remove("show");
      setTimeout(function () { t.remove(); }, 260);
    }, 2600);
  }

  /* ---------- mobile nav ---------- */
  function initMobileNav() {
    var toggle = document.getElementById("navToggle");
    var panel = document.getElementById("mnav");
    var backdrop = document.getElementById("mnavBackdrop");
    var closeBtn = document.getElementById("mnavClose");
    if (!toggle || !panel || !backdrop) return;
    function open() {
      panel.classList.add("open"); backdrop.classList.add("open");
      toggle.setAttribute("aria-expanded", "true");
      document.body.style.overflow = "hidden";
    }
    function close() {
      panel.classList.remove("open"); backdrop.classList.remove("open");
      toggle.setAttribute("aria-expanded", "false");
      document.body.style.overflow = "";
    }
    toggle.addEventListener("click", open);
    backdrop.addEventListener("click", close);
    if (closeBtn) closeBtn.addEventListener("click", close);
    panel.querySelectorAll("a").forEach(function (a) { a.addEventListener("click", close); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") close(); });
  }

  /* ---------- hero deal carousel ---------- */
  function initHeroCarousel() {
    var root = document.getElementById("dealCarousel");
    if (!root) return;
    var slides = Array.prototype.slice.call(root.querySelectorAll(".deal-slide"));
    var dotsWrap = root.querySelector(".deal-dots");
    if (slides.length < 2) return;
    var i = 0, timer = null;
    var dots = slides.map(function (_, idx) {
      var b = document.createElement("button");
      b.type = "button";
      b.setAttribute("aria-label", "Go to deal " + (idx + 1));
      b.addEventListener("click", function () { go(idx); reset(); });
      dotsWrap.appendChild(b);
      return b;
    });
    function go(n) {
      i = (n + slides.length) % slides.length;
      slides.forEach(function (s, idx) { s.classList.toggle("active", idx === i); });
      dots.forEach(function (d, idx) { d.setAttribute("aria-selected", idx === i ? "true" : "false"); });
    }
    function next() { go(i + 1); }
    function prev() { go(i - 1); }
    function reset() { if (timer) { clearInterval(timer); start(); } }
    function start() { if (reduceMotion) return; timer = setInterval(next, 5500); }
    var nextBtn = root.querySelector(".deal-arrow.next");
    var prevBtn = root.querySelector(".deal-arrow.prev");
    if (nextBtn) nextBtn.addEventListener("click", function () { next(); reset(); });
    if (prevBtn) prevBtn.addEventListener("click", function () { prev(); reset(); });
    root.addEventListener("mouseenter", function () { if (timer) clearInterval(timer); });
    root.addEventListener("mouseleave", function () { start(); });
    go(0); start();
  }

  /* ---------- flash-sale countdown ---------- */
  function initCountdown() {
    var el = document.getElementById("countdown");
    if (!el) return;
    var hEl = el.querySelector('[data-cd="h"]');
    var mEl = el.querySelector('[data-cd="m"]');
    var sEl = el.querySelector('[data-cd="s"]');
    if (!hEl || !mEl || !sEl) return;
    // target: next time the clock hits an 8h boundary from load (stable demo countdown)
    var end = Date.now() + (7 * 3600 + 42 * 60 + 15) * 1000;
    function pad(n) { return n < 10 ? "0" + n : "" + n; }
    function tick() {
      var diff = Math.max(0, end - Date.now());
      var s = Math.floor(diff / 1000);
      hEl.textContent = pad(Math.floor(s / 3600));
      mEl.textContent = pad(Math.floor((s % 3600) / 60));
      sEl.textContent = pad(s % 60);
      if (diff <= 0) clearInterval(iv);
    }
    tick();
    var iv = setInterval(tick, 1000);
  }

  /* ---------- flash stock bars from data-stock ---------- */
  function initStockBars() {
    document.querySelectorAll(".fi-bar > i[data-fill]").forEach(function (bar) {
      var v = parseInt(bar.getAttribute("data-fill"), 10) || 0;
      bar.style.width = Math.max(4, Math.min(100, v)) + "%";
    });
    document.querySelectorAll(".rs-bar .track > i[data-fill]").forEach(function (bar) {
      var v = parseInt(bar.getAttribute("data-fill"), 10) || 0;
      bar.style.width = Math.max(0, Math.min(100, v)) + "%";
    });
  }

  /* ---------- shared cart state (localStorage, memory fallback) ---------- */
  var CART_KEY = "bazaar-cart-v1";
  var SHIPPING = 10;
  var COUPONS = { BAZAAR10: 0.10 };
  var BASE_LINES = [
    { id: "p1", name: "Product Name", price: 150, img: "assets/img/product-1.jpg" },
    { id: "p2", name: "Product Name", price: 150, img: "assets/img/product-2.jpg" },
    { id: "p3", name: "Product Name", price: 150, img: "assets/img/product-3.jpg" },
    { id: "p4", name: "Product Name", price: 150, img: "assets/img/product-4.jpg" },
    { id: "p5", name: "Product Name", price: 150, img: "assets/img/product-5.jpg" }
  ];
  var memCart = null;

  function readCart() {
    var s = null;
    try { s = JSON.parse(localStorage.getItem(CART_KEY)); } catch (e) { s = memCart; }
    if (!s || typeof s !== "object") s = {};
    s.lines = s.lines || {};      // id -> qty
    s.removed = s.removed || [];  // ids of the starter rows the user removed
    s.extras = s.extras || [];    // items added from other pages: {id,name,price,img}
    s.anon = s.anon || 0;         // add-to-cart clicks on cards without a product id
    s.coupon = s.coupon || null;
    return s;
  }
  function writeCart(s) {
    memCart = s;
    try { localStorage.setItem(CART_KEY, JSON.stringify(s)); } catch (e) { /* storage blocked */ }
  }
  function cartLines(s) {
    var out = [];
    BASE_LINES.forEach(function (b) {
      if (s.removed.indexOf(b.id) > -1) return;
      out.push({ id: b.id, name: b.name, price: b.price, img: b.img, qty: s.lines[b.id] || 1 });
    });
    s.extras.forEach(function (x) {
      out.push({ id: x.id, name: x.name, price: x.price, img: x.img, qty: s.lines[x.id] || 1 });
    });
    return out;
  }
  function cartCount(s) {
    return cartLines(s).reduce(function (n, l) { return n + l.qty; }, s.anon);
  }
  function money(n) {
    var r = Math.round(n * 100) / 100;
    return "$" + (r % 1 === 0 ? r.toFixed(0) : r.toFixed(2));
  }
  function escapeHtml(t) {
    return String(t).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }
  function cartTotals(lines, coupon) {
    var sub = lines.reduce(function (n, l) { return n + l.price * l.qty; }, 0);
    var rate = coupon && COUPONS.hasOwnProperty(coupon) ? COUPONS[coupon] : 0;
    var disc = sub * rate;
    var ship = lines.length ? SHIPPING : 0;
    return { sub: sub, disc: disc, ship: ship, total: sub - disc + ship };
  }
  function syncCartBadges() {
    var n = cartCount(readCart());
    document.querySelectorAll("[data-cart-count]").forEach(function (b) { b.textContent = n; });
    var btn = document.querySelector(".hact.cart");
    if (btn) btn.setAttribute("aria-label", "Cart, " + n + (n === 1 ? " item" : " items"));
    return n;
  }

  /* work out id / name / price / image for an add-to-cart button
     (shop cards carry data-*; index cards and the product page are read from their markup) */
  function productInfo(btn) {
    var name = btn.getAttribute("data-name") || "Item";
    var id = btn.getAttribute("data-id");
    var price = parseFloat(btn.getAttribute("data-price"));
    var img = btn.getAttribute("data-img");
    if (isNaN(price)) {
      var scope = btn.closest(".pcard") || btn.closest(".pdp-info");
      var pe = scope ? scope.querySelector(".pprice .now, .pdp-price .now") : null;
      price = pe ? parseFloat(pe.textContent.replace(/[^0-9.]/g, "")) : NaN;
      if (!img) {
        var ie = btn.closest(".pcard") ? btn.closest(".pcard").querySelector(".pframe img") : document.querySelector("#galleryMain img");
        img = ie ? ie.getAttribute("src") : "";
      }
    }
    if (isNaN(price)) return null;
    if (!id) id = "i-" + name.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");
    return { id: id, name: name, price: price, img: img || "" };
  }

  /* ---------- cart badge + add-to-cart ---------- */
  function initCart() {
    var cartBtn = document.querySelector(".hact.cart");
    syncCartBadges();
    document.querySelectorAll("[data-add-cart]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var qty = 1;
        var row = btn.closest(".buy-row");
        var qi = row ? row.querySelector(".qty-stepper input") : null;
        if (qi) qty = Math.max(1, parseInt(qi.value, 10) || 1);
        var s = readCart();
        var info = productInfo(btn);
        if (info) {
          var found = null;
          s.extras.forEach(function (x) { if (x.id === info.id) found = x; });
          if (found) {
            s.lines[info.id] = (s.lines[info.id] || 1) + qty;
          } else {
            s.extras.push(info);
            s.lines[info.id] = qty;
          }
        } else {
          s.anon += qty; // no price/id to show on the cart page: count only
        }
        writeCart(s);
        syncCartBadges();
        if (cartBtn) {
          cartBtn.classList.add("pop");
          setTimeout(function () { cartBtn.classList.remove("pop"); }, 340);
        }
        toast((btn.getAttribute("data-name") || "Item") + " added to cart");
      });
    });
  }

  /* ---------- wishlist ---------- */
  function initWishlist() {
    var badges = document.querySelectorAll('[data-wish-count]');
    var count = badges.length ? (parseInt(badges[0].textContent, 10) || 0) : 0;
    document.querySelectorAll(".wish").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var on = btn.getAttribute("aria-pressed") === "true";
        btn.setAttribute("aria-pressed", on ? "false" : "true");
        count += on ? -1 : 1;
        if (count < 0) count = 0;
        badges.forEach(function (b) { b.textContent = count; });
        toast(on ? "Removed from wishlist" : "Saved to wishlist");
      });
    });
  }

  /* ---------- best-sellers filter ---------- */
  function initFilter() {
    var tabs = document.querySelectorAll("[data-filter]");
    if (!tabs.length) return;
    var cards = document.querySelectorAll("[data-category]");
    tabs.forEach(function (tab) {
      tab.addEventListener("click", function () {
        tabs.forEach(function (t) { t.setAttribute("aria-selected", "false"); });
        tab.setAttribute("aria-selected", "true");
        var f = tab.getAttribute("data-filter");
        cards.forEach(function (c) {
          var show = f === "all" || c.getAttribute("data-category") === f;
          c.classList.toggle("is-hidden", !show);
        });
      });
    });
  }

  /* ---------- newsletter validation ---------- */
  function initNewsletter() {
    var form = document.getElementById("nlForm");
    if (!form) return;
    var input = form.querySelector('input[type="email"]');
    var msg = document.getElementById("nlMsg");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test((input.value || "").trim());
      if (!ok) {
        form.classList.add("err");
        if (msg) msg.textContent = "Please enter a valid email address.";
        input.focus();
        return;
      }
      form.classList.remove("err");
      if (msg) { msg.style.color = "#fff"; msg.textContent = "You're in! Check your inbox for a 15% welcome code."; }
      input.value = "";
      toast("Subscribed — welcome to Bazaar");
    });
    input.addEventListener("input", function () {
      form.classList.remove("err");
      if (msg) msg.textContent = "";
    });
  }

  /* ---------- scroll reveal ---------- */
  function initReveal() {
    var els = document.querySelectorAll(".reveal");
    if (!els.length) return;
    if (reduceMotion || !("IntersectionObserver" in window)) {
      els.forEach(function (el) { el.classList.add("in"); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); }
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });
    els.forEach(function (el) { io.observe(el); });
  }

  /* ---------- back to top ---------- */
  function initBackTop() {
    var btn = document.getElementById("backTop");
    if (!btn) return;
    window.addEventListener("scroll", function () {
      btn.classList.toggle("show", window.scrollY > 640);
    }, { passive: true });
    btn.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    });
  }

  /* ---------- PDP: gallery ---------- */
  function initGallery() {
    var main = document.getElementById("galleryMain");
    if (!main) return;
    var img = main.querySelector("img");
    var thumbs = document.querySelectorAll(".gallery-thumbs button");
    thumbs.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var src = btn.getAttribute("data-full");
        if (src && img) img.src = src;
        thumbs.forEach(function (t) { t.setAttribute("aria-current", "false"); });
        btn.setAttribute("aria-current", "true");
      });
    });
  }

  /* ---------- PDP: variant option buttons ---------- */
  function initVariants() {
    document.querySelectorAll("[data-variant]").forEach(function (group) {
      var opts = group.querySelectorAll(".opt-btn, .swatch");
      var out = group.querySelector("[data-variant-out]");
      opts.forEach(function (o) {
        o.addEventListener("click", function () {
          if (o.disabled) return;
          opts.forEach(function (x) { x.setAttribute("aria-pressed", "false"); });
          o.setAttribute("aria-pressed", "true");
          if (out) out.textContent = o.getAttribute("data-value") || o.textContent.trim();
        });
      });
    });
  }

  /* ---------- PDP: quantity stepper ---------- */
  function initQty() {
    document.querySelectorAll(".qty-stepper").forEach(function (st) {
      var input = st.querySelector("input");
      var dec = st.querySelector('[data-qty="dec"]');
      var inc = st.querySelector('[data-qty="inc"]');
      if (!input) return;
      var min = parseInt(input.getAttribute("min"), 10) || 1;
      var max = parseInt(input.getAttribute("max"), 10) || 99;
      function clamp() {
        var v = parseInt(input.value, 10);
        if (isNaN(v) || v < min) v = min;
        if (v > max) v = max;
        input.value = v;
      }
      if (dec) dec.addEventListener("click", function () { input.value = (parseInt(input.value, 10) || min) - 1; clamp(); });
      if (inc) inc.addEventListener("click", function () { input.value = (parseInt(input.value, 10) || min) + 1; clamp(); });
      input.addEventListener("change", clamp);
    });
  }

  /* ---------- PDP: tabs ---------- */
  function initTabs() {
    var nav = document.querySelector(".tab-nav");
    if (!nav) return;
    var tabs = nav.querySelectorAll("button");
    var panels = document.querySelectorAll(".tab-panel");
    function activate(id) {
      tabs.forEach(function (t) { t.setAttribute("aria-selected", t.getAttribute("data-tab") === id ? "true" : "false"); });
      panels.forEach(function (p) { p.classList.toggle("active", p.id === "tab-" + id); });
    }
    tabs.forEach(function (t) {
      t.addEventListener("click", function () { activate(t.getAttribute("data-tab")); });
    });
    // deep-link to reviews
    document.querySelectorAll('[data-jump="reviews"]').forEach(function (a) {
      a.addEventListener("click", function (e) {
        e.preventDefault();
        activate("reviews");
        var el = document.querySelector(".pdp-tabs");
        if (el) el.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
      });
    });
  }

  /* ---------- form validation helpers (checkout + contact) ---------- */
  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  function fieldMessage(inp) {
    var v = (inp.value || "").trim();
    if (inp.required && !v) return "This field is required.";
    if (v && inp.type === "email" && !EMAIL_RE.test(v)) return "Enter a valid email address.";
    if (v && inp.type === "tel" && !/^[+(]?\d[\d\s().\-]{5,}$/.test(v)) return "Enter a valid phone number.";
    return "";
  }
  function showFieldError(field, msg) {
    var inp = field.querySelector("input, select, textarea");
    var err = field.querySelector(".field-err");
    field.classList.toggle("invalid", !!msg);
    if (err) err.textContent = msg || "";
    if (inp) inp.setAttribute("aria-invalid", msg ? "true" : "false");
  }
  function validateForm(form) {
    var firstBad = null;
    form.querySelectorAll(".field").forEach(function (f) {
      var inp = f.querySelector("input, select, textarea");
      if (!inp || f.offsetParent === null) return; // skip hidden (collapsed) fields
      var msg = fieldMessage(inp);
      showFieldError(f, msg);
      if (msg && !firstBad) firstBad = inp;
    });
    if (firstBad) firstBad.focus();
    return !firstBad;
  }
  function liveValidate(form) {
    function check(e) {
      var f = e.target.closest ? e.target.closest(".field") : null;
      if (f && f.classList.contains("invalid")) showFieldError(f, fieldMessage(e.target));
    }
    form.addEventListener("input", check);
    form.addEventListener("change", check);
  }

  /* ---------- shop: filters, sorting, paging, grid/list ---------- */
  function initShop() {
    var grid = document.getElementById("shopGrid");
    if (!grid) return;
    var cards = Array.prototype.slice.call(grid.querySelectorAll(".pcard"));
    var sortSel = document.getElementById("shopSort");
    var perSel = document.getElementById("shopPer");
    var countEl = document.getElementById("shopCount");
    var emptyEl = document.getElementById("shopEmpty");
    var pager = document.getElementById("shopPager");
    var page = 1;
    var groups = {};

    document.querySelectorAll("[data-filter-group]").forEach(function (g) {
      var name = g.getAttribute("data-filter-group");
      groups[name] = {
        all: g.querySelector('input[value="all"]'),
        boxes: Array.prototype.slice.call(g.querySelectorAll('input:not([value="all"])'))
      };
      g.addEventListener("change", function (e) {
        var inp = e.target, grp = groups[name];
        if (inp === grp.all) {
          if (inp.checked) grp.boxes.forEach(function (b) { b.checked = false; });
          else inp.checked = true;
        } else {
          grp.all.checked = !grp.boxes.some(function (b) { return b.checked; });
        }
        page = 1;
        render();
      });
    });

    function picked(name) {
      return groups[name].boxes.filter(function (b) { return b.checked; }).map(function (b) { return b.value; });
    }
    function inPrice(price, vals) {
      if (!vals.length) return true;
      return vals.some(function (v) { var r = v.split("-"); return price >= +r[0] && price < +r[1]; });
    }

    function render() {
      var pr = picked("price"), co = picked("color"), sz = picked("size");
      var list = cards.filter(function (c) {
        return inPrice(+c.getAttribute("data-price"), pr) &&
          (!co.length || co.indexOf(c.getAttribute("data-color")) > -1) &&
          (!sz.length || sz.indexOf(c.getAttribute("data-size")) > -1);
      });
      var key = { latest: "data-new", popularity: "data-pop", rating: "data-rating" }[sortSel.value] || "data-new";
      list.sort(function (a, b) {
        return (+b.getAttribute(key) - +a.getAttribute(key)) || (+b.getAttribute("data-pop") - +a.getAttribute("data-pop"));
      });
      var per = parseInt(perSel.value, 10) || 6;
      var pages = Math.max(1, Math.ceil(list.length / per));
      if (page > pages) page = pages;
      var from = (page - 1) * per, to = page * per;

      cards.forEach(function (c) { c.classList.add("is-hidden"); });
      list.forEach(function (c, i) {
        grid.appendChild(c);
        c.classList.toggle("is-hidden", i < from || i >= to);
      });

      emptyEl.hidden = list.length > 0;
      countEl.textContent = list.length
        ? "Showing " + (from + 1) + "–" + Math.min(to, list.length) + " of " + list.length + " products"
        : "No products found";
      renderPager(pages);
    }

    function renderPager(pages) {
      pager.innerHTML = "";
      if (pages <= 1) return;
      function add(label, target, opts) {
        var li = document.createElement("li");
        var b = document.createElement("button");
        b.type = "button";
        b.textContent = label;
        if (opts && opts.disabled) b.disabled = true;
        if (opts && opts.current) b.setAttribute("aria-current", "page");
        b.addEventListener("click", function () {
          page = target;
          render();
          var top = document.querySelector(".shop-toolbar");
          if (top) top.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
        });
        li.appendChild(b);
        pager.appendChild(li);
      }
      add("Previous", page - 1, { disabled: page === 1 });
      for (var i = 1; i <= pages; i++) add(String(i), i, { current: i === page });
      add("Next", page + 1, { disabled: page === pages });
    }

    sortSel.addEventListener("change", function () { page = 1; render(); });
    perSel.addEventListener("change", function () { page = 1; render(); });

    var clear = document.getElementById("clearFilters");
    if (clear) clear.addEventListener("click", function () {
      Object.keys(groups).forEach(function (k) {
        groups[k].boxes.forEach(function (b) { b.checked = false; });
        groups[k].all.checked = true;
      });
      page = 1;
      render();
    });

    // grid / list toggle
    var viewBtns = document.querySelectorAll("[data-view]");
    viewBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var v = btn.getAttribute("data-view");
        viewBtns.forEach(function (x) { x.setAttribute("aria-pressed", x === btn ? "true" : "false"); });
        grid.classList.toggle("is-list", v === "list");
      });
    });

    // compare buttons
    grid.querySelectorAll("[data-compare]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var on = btn.getAttribute("aria-pressed") === "true";
        btn.setAttribute("aria-pressed", on ? "false" : "true");
        toast(on ? "Removed from compare" : "Added to compare");
      });
    });

    // mobile filters drawer
    var ft = document.getElementById("filtersToggle");
    var panel = document.getElementById("shopFilters");
    if (ft && panel) ft.addEventListener("click", function () {
      var open = panel.classList.toggle("open");
      ft.setAttribute("aria-expanded", open ? "true" : "false");
    });

    render();
  }

  /* ---------- cart page ---------- */
  function cartRowHtml(x, qty) {
    var n = escapeHtml(x.name);
    return '<tr data-id="' + escapeHtml(x.id) + '" data-price="' + x.price + '">' +
      '<td data-label="Product"><div class="ct-prod"><img src="' + escapeHtml(x.img) + '" alt="' + n + '"><span>' + n + "</span></div></td>" +
      '<td data-label="Price" class="ct-num">' + money(x.price) + "</td>" +
      '<td data-label="Quantity"><div class="qty-stepper" aria-label="Quantity">' +
        '<button type="button" data-qty="dec" aria-label="Decrease quantity">&minus;</button>' +
        '<input type="number" value="' + qty + '" min="1" max="10" inputmode="numeric" aria-label="Quantity for ' + n + '">' +
        '<button type="button" data-qty="inc" aria-label="Increase quantity">+</button></div></td>' +
      '<td data-label="Total" class="ct-num"><b data-line-total>' + money(x.price * qty) + "</b></td>" +
      '<td data-label="Remove"><button class="ct-remove" type="button" data-remove aria-label="Remove ' + n + ' from cart">' +
        '<svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"></path></svg></button></td></tr>';
  }

  function initCartPage() {
    var table = document.getElementById("cartTable");
    if (!table) return;
    var tbody = table.tBodies[0];
    var s = readCart();

    // restore saved state onto the starter rows, then append items added elsewhere
    Array.prototype.slice.call(tbody.rows).forEach(function (tr) {
      var id = tr.getAttribute("data-id");
      if (s.removed.indexOf(id) > -1) { tr.remove(); return; }
      if (s.lines[id]) tr.querySelector(".qty-stepper input").value = s.lines[id];
    });
    s.extras.forEach(function (x) { tbody.insertAdjacentHTML("beforeend", cartRowHtml(x, s.lines[x.id] || 1)); });

    var sub = document.getElementById("cartSub");
    var wrap = document.getElementById("cartTableWrap");
    var empty = document.getElementById("cartEmpty");
    var go = document.getElementById("toCheckout");
    var msg = document.getElementById("couponMsg");
    var cInput = document.getElementById("couponInput");

    function recalc() {
      var st = readCart(), lines = [];
      Array.prototype.forEach.call(tbody.rows, function (tr) {
        var price = parseFloat(tr.getAttribute("data-price")) || 0;
        var input = tr.querySelector(".qty-stepper input");
        var qty = Math.max(1, Math.min(10, parseInt(input.value, 10) || 1));
        tr.querySelector("[data-line-total]").textContent = money(price * qty);
        st.lines[tr.getAttribute("data-id")] = qty;
        lines.push({ price: price, qty: qty });
      });
      writeCart(st);
      var t = cartTotals(lines, st.coupon);
      document.getElementById("sumSub").textContent = money(t.sub);
      document.getElementById("sumShip").textContent = money(t.ship);
      document.getElementById("sumTotal").textContent = money(t.total);
      document.getElementById("sumDiscRow").hidden = !(t.disc > 0);
      document.getElementById("sumDisc").textContent = "-" + money(t.disc);
      var n = syncCartBadges();
      var items = lines.reduce(function (a, l) { return a + l.qty; }, 0);
      sub.textContent = items ? items + (items === 1 ? " item" : " items") + " in your cart" : "Your cart is empty";
      wrap.hidden = !lines.length;
      empty.hidden = !!lines.length;
      go.setAttribute("aria-disabled", lines.length ? "false" : "true");
      return n;
    }

    tbody.addEventListener("click", function (e) {
      var rm = e.target.closest("[data-remove]");
      if (rm) {
        var tr = rm.closest("tr");
        var id = tr.getAttribute("data-id");
        var st = readCart();
        if (BASE_LINES.some(function (b) { return b.id === id; })) {
          if (st.removed.indexOf(id) < 0) st.removed.push(id);
        } else {
          st.extras = st.extras.filter(function (x) { return x.id !== id; });
        }
        delete st.lines[id];
        writeCart(st);
        tr.remove();
        toast("Item removed from cart");
        recalc();
        return;
      }
      if (e.target.closest(".qty-stepper")) recalc(); // runs after the stepper's own handler
    });
    tbody.addEventListener("change", recalc);

    // coupon
    var form = document.getElementById("couponForm");
    function say(text, cls) { msg.textContent = text; msg.className = "coupon-msg" + (cls ? " " + cls : ""); }
    if (s.coupon && COUPONS.hasOwnProperty(s.coupon)) {
      cInput.value = s.coupon;
      say("Coupon " + s.coupon + " applied — " + Math.round(COUPONS[s.coupon] * 100) + "% off.", "ok");
    }
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var code = (cInput.value || "").trim().toUpperCase();
      if (!code) { say("Enter a coupon code.", "err"); return; }
      if (!COUPONS.hasOwnProperty(code)) { say("That coupon code isn't valid.", "err"); return; }
      var st = readCart();
      st.coupon = code;
      writeCart(st);
      say("Coupon " + code + " applied — " + Math.round(COUPONS[code] * 100) + "% off.", "ok");
      toast("Coupon applied");
      recalc();
    });

    go.addEventListener("click", function (e) {
      if (go.getAttribute("aria-disabled") === "true") e.preventDefault();
    });

    recalc();
  }

  /* ---------- checkout page ---------- */
  function initCheckout() {
    var form = document.getElementById("checkoutForm");
    if (!form) return;
    var s = readCart();
    var lines = cartLines(s);
    var list = document.getElementById("coItems");
    var t = cartTotals(lines, s.coupon);

    list.innerHTML = lines.length
      ? lines.map(function (l) {
          return '<div class="co-line"><span>' + escapeHtml(l.name) + " × " + l.qty + "</span><b>" + money(l.price * l.qty) + "</b></div>";
        }).join("")
      : '<div class="co-line"><span>Your cart is empty.</span></div>';
    document.getElementById("coSub").textContent = money(t.sub);
    document.getElementById("coShip").textContent = money(t.ship);
    document.getElementById("coTotal").textContent = money(t.total);
    document.getElementById("coDiscRow").hidden = !(t.disc > 0);
    document.getElementById("coDisc").textContent = "-" + money(t.disc);

    // ship to a different address
    var shipTo = document.getElementById("shipto");
    var shipBox = document.getElementById("shippingAddress");
    shipTo.addEventListener("change", function () {
      shipBox.classList.toggle("show", shipTo.checked);
    });

    liveValidate(form);
    var payErr = document.getElementById("payErr");
    form.addEventListener("change", function (e) {
      if (e.target.name === "payment") payErr.textContent = "";
    });

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var ok = validateForm(form);
      var pay = form.querySelector('input[name="payment"]:checked');
      if (!pay) {
        payErr.textContent = "Choose a payment method.";
        if (ok) form.querySelector('input[name="payment"]').focus();
        ok = false;
      }
      if (!ok) return;
      if (!lines.length) { toast("Your cart is empty"); return; }

      // order placed: empty the cart
      var st = readCart();
      st.removed = BASE_LINES.map(function (b) { return b.id; });
      st.extras = []; st.lines = {}; st.anon = 0; st.coupon = null;
      writeCart(st);
      syncCartBadges();
      document.getElementById("orderNo").textContent = "BZ-" + (100000 + Math.floor(Math.random() * 900000));
      form.hidden = true;
      var done = document.getElementById("orderDone");
      done.hidden = false;
      done.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
      toast("Order placed");
    });
  }

  /* ---------- contact page ---------- */
  function initContact() {
    var form = document.getElementById("contactForm");
    if (!form) return;
    var ok = document.getElementById("contactOk");
    liveValidate(form);
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      ok.hidden = true;
      if (!validateForm(form)) return;
      form.reset();
      ok.hidden = false;
      toast("Message sent");
    });
  }

  /* ---------- boot ---------- */
  document.addEventListener("DOMContentLoaded", function () {
    initMobileNav();
    initHeroCarousel();
    initCountdown();
    initStockBars();
    initCart();
    initCartPage();
    initWishlist();
    initFilter();
    initNewsletter();
    initReveal();
    initBackTop();
    initGallery();
    initVariants();
    initQty();
    initTabs();
    initShop();
    initCheckout();
    initContact();
  });
})();
