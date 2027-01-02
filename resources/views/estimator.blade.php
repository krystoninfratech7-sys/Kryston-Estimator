<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><link rel="icon" type="image/jpeg" href="/favicon.jpg">
<title>Kryston Infratech | Construction Estimator</title>
@vite(['resources/css/construction.css'])</head>
<body>


<div id="login" class="loginbox" hidden>
  <img src="/images/asset-ae5f6c189b.jpg" alt="Kryston Infratech">
  <h2 style="border:0;margin:0 0 8px">Construction Estimator</h2>
  <input id="lgUser" placeholder="Username" autocomplete="username">
  <input id="lgPass" type="password" placeholder="Password" autocomplete="current-password">
  <div id="lgErr" class="err"></div>
  <button id="lgBtn" style="width:100%">Login</button>
</div>

<div id="app" hidden>
<div class="noprint" style="background:#fff;border-bottom:3px solid #59143f;padding:8px 16px;display:flex;align-items:center;gap:12px;font:13px Arial,sans-serif">
  <strong style="color:#59143f">KRYSTON INFRATECH</strong>
  <select onchange="if(this.value)window.location.href=this.value" style="width:auto;padding:5px 8px;border:1px solid #cbd3da;border-radius:4px;font-weight:bold;color:#173b5b">
    <option value="/" selected>Construction Estimator</option>
    <option value="/interior">Interior Estimator</option>
  </select>
  <span style="flex:1"></span>
  <span class="who" id="who" style="font-size:12px;color:#68717a"></span>
  <button class="secondary small" id="logoutBtn">Logout</button>
</div>
<header class="top"><img class="logo" src="/images/asset-ae5f6c189b.jpg" alt="Kryston Infratech"><div class="co" id="topCompany"></div></header>
<div class="banner noprint" id="pwBanner" hidden>Default password is in use. Please change it now. <button class="small" data-go="account">Change Password</button></div>
<nav class="noprint" id="mainNav">
  <button data-tab="projects">Projects</button>
  <button data-tab="est">Estimator</button>
  <button data-tab="quotation">Quotation</button>
  <button data-tab="workorder">Work Order</button>
  <button data-tab="boq">BOQ</button>
  <button data-tab="pricelist">Price List</button>
  <button data-tab="documents">Documents</button>
  <button data-tab="admin" id="adminBtn" hidden>Admin</button>
</nav>
<div class="reviewbar" id="reviewbar"><strong id="reviewTitle">PRINT REVIEW</strong><span>Review every page and fill any blank before printing.</span><div><button class="secondary" id="reviewBack">Back</button> <button class="secondary" id="reviewSave">Save Document</button> <button id="reviewPrint">Print</button></div></div>

<main>
<!-- ============ PROJECTS ============ -->
<section id="projects" class="tab"><div class="panel">
  <h1>Projects</h1>
  <div class="actions"><input id="projSearch" placeholder="Search by client, estimate no., mobile or site" style="max-width:380px"><button id="newProjectBtn">+ New Project</button></div>
  <div class="scroll"><table><thead><tr><th>Estimate No.</th><th>Date</th><th>Client</th><th>Site</th><th>Configuration</th><th class="num">Area (sq.ft.)</th><th class="num">Total (₹)</th><th>Status</th><th>By</th><th></th></tr></thead><tbody id="projRows"></tbody></table></div><div id="projPager" class="actions" style="justify-content:flex-end;margin-top:8px"></div>
</div></section>

<!-- ============ ESTIMATOR ============ -->
<section id="est" class="tab">
  <div class="panel"><h1>Construction Estimator</h1>
    <div class="grid">
      <div><label>Estimate No.</label><input id="fEstNo" readonly></div>
      <div><label>Date</label><input id="fDate" readonly></div>
      <div><label>Status</label><div id="fStatus" style="padding-top:5px"></div></div>
      <div><label>Revision</label><input id="fRev" readonly></div>
      <div><label>Client Name</label><input id="fClient" data-f="client_name" placeholder="Client full name"></div>
      <div><label>Client Mobile</label><input id="fMobile" data-f="client_mobile" placeholder="Mobile number"></div>
      <div><label>Client Address</label><input id="fAddr" data-f="client_address" placeholder="Client address"></div>
      <div><label>Project / Site Location</label><input id="fSite" data-f="site" placeholder="Project site"></div>
      <div><label>Project Type</label><select id="fType" data-f="project_type"><option>Residential Building</option><option>Commercial Building</option><option>Mixed Use Building</option></select></div>
      <div><label>Package</label><select id="fPackage" data-f="package"><option>Standard</option><option>Deluxe (Premium)</option><option>Luxury</option></select></div>
      <div><label>Building Configuration</label><select id="fLevels"><option value="9">Ground + 8 Floors (G+8)</option><option value="8">G+7</option><option value="7">G+6</option><option value="6">G+5</option><option value="5">G+4</option><option value="4">G+3</option><option value="3">G+2</option><option value="2">G+1</option><option value="1">Ground Floor Only</option></select></div>
      <div><label>Estimate Mode</label><select id="fMode"><option value="quick">Quick</option><option value="normal">Normal</option><option value="custom">Floor-wise</option></select></div>
      <div><label>Future Plan (optional)</label><input id="fFuture" data-f="future_plan" placeholder="e.g. G+4"></div>
    </div>
    <label>Client Requirement / Notes (printed on the Quotation)</label><textarea id="fReq" data-f="requirement" placeholder="Anything the client has asked for"></textarea>
    <div class="actions noprint">
      <button id="saveBtn">Save Project</button>
      <button id="approveBtn" class="secondary">Approve &amp; Lock</button>
      <button id="unlockBtn" class="danger" hidden>Unlock for Revision (Admin)</button>
      <span id="saveMsg" class="hint" style="align-self:center"></span>
    </div>
    <div id="estErr" class="err"></div>
  </div>

  <div class="panel" id="areaPanel"><h2>Area</h2>
    <div class="grid"><div><label>Area per Floor (sq.ft.)</label><input id="fFloorArea" type="number" min="0" placeholder="Area of one floor"></div>
      <div><label>Total Covered Area</label><div id="totalAreaNote" class="total" style="font-size:16px;padding-top:4px"></div></div>
      <div id="normalBox" style="grid-column:span 2"><label>Work Included</label><label style="font-weight:normal"><input type="checkbox" id="wSt" class="ck"> Structure</label> <label style="font-weight:normal"><input type="checkbox" id="wCi" class="ck"> Civil</label> <label style="font-weight:normal"><input type="checkbox" id="wFi" class="ck"> Finishing</label></div></div></div>

  <div class="panel" id="floorPanel"><h2>Floor-wise Area &amp; Work Selection</h2>
    <div class="grid"><div><label>Rate Basis</label><select id="fBasis"><option value="components">Structure + Civil + Finishing</option><option value="package">Full Package Rate</option></select></div></div>
    <table class="floorgrid"><thead><tr><th>Floor</th><th>Area (sq.ft.)</th><th>Structure</th><th>Civil</th><th>Finishing</th><th>Floor Amount</th></tr></thead><tbody id="floorRows"></tbody></table>
  </div>

  <div class="panel" id="extrasPanel"><h2>Foundation &amp; Additional Works</h2><p class="hint">Select only what the client needs. Items not selected are not included in the total.</p><div class="grid" id="extrasGrid"></div></div>

  <div class="panel"><h2>Estimate Summary</h2>
    <div class="grid"><div><label>Total Covered Area</label><div id="sumArea" class="total"></div></div><div><label>Construction Amount</label><div id="sumConstruction" class="total"></div></div><div><label>Foundation &amp; Additional Works</label><div id="sumExtras" class="total"></div></div><div><label>Grand Total</label><div id="sumTotal" class="total"></div></div></div>
    <p class="hint">GST extra, if applicable.</p>
    <div class="scroll"><table class="floortable"><thead id="uiFloorHead"></thead><tbody id="uiFloorRows"></tbody><tfoot id="uiFloorFoot"></tfoot></table></div>
  </div>

  <div class="panel noprint" id="costPanel" hidden style="border:2px solid #a32121"><h2 style="color:#a32121">Internal Cost – Admin Only (never printed, not visible to staff)</h2>
    <div class="grid"><div><label>Actual Cost for this Area</label><div id="ccCost" class="total"></div></div><div><label>Actual Cost per sq.ft.</label><div id="ccPer" class="total"></div></div><div><label>Quoted Construction Amount</label><div id="ccQuote" class="total"></div></div><div><label>Company Profit</label><div id="ccProfit" class="total"></div></div></div>
    <p class="hint">Cost is scaled from the material plan set in Admin → Actual Cost. Piling is not included in this comparison.</p></div>

  <div class="panel noprint"><h2>Print Centre</h2>
    <div class="actions">
      <button data-print="estimate">Print Estimate – 1 Page</button>
      <button data-print="quotation">Print Quotation</button>
      <button data-print="workorder">Print Work Order</button>
      <button data-print="boq">Print BOQ</button>
      <button data-print="all">Print All 3 – Quotation + Work Order + BOQ</button>
      <button data-print="pricelist" class="secondary">Print Price List</button>
    </div>
  </div>
</section>

<section id="estdoc" class="tab"><div class="panel noprint"><h1>Estimate</h1><div class="actions"><button data-print="estimate">Print Estimate – 1 Page</button></div></div><div class="document" id="estdocDoc"></div></section>
<section id="quotation" class="tab"><div class="panel noprint"><h1>Quotation</h1><div class="actions"><button data-print="quotation">Print Quotation</button></div></div><div class="document" id="quotationDoc"></div></section>
<section id="workorder" class="tab"><div class="panel noprint"><h1>Work Order / Agreement</h1><div class="actions"><button data-print="workorder">Print Work Order</button></div></div><div class="document" id="workorderDoc"></div></section>
<section id="boq" class="tab"><div class="panel noprint"><h1>Bill of Quantities (BOQ)</h1><div class="actions"><button data-print="boq">Print BOQ</button></div></div><div class="document" id="boqDoc"></div></section>
<section id="pricelist" class="tab"><div class="panel noprint"><h1>Price List</h1><div class="actions"><button data-print="pricelist">Print Price List</button></div></div><div class="document" id="priceDoc"></div></section>

<section id="documents" class="tab"><div class="panel"><h1>Saved Documents</h1>
  <p class="hint" id="docHint">Every document saved or printed is kept here, section-wise, exactly as it was issued.</p>
  <h3>Work Summary – clients given an Estimate / Quotation</h3>
  <div class="actions"><select id="stRange" style="max-width:200px"><option value="today">Today</option><option value="month">This Month</option><option value="all">All Time</option></select></div>
  <div class="scroll"><table><thead id="stHead"></thead><tbody id="stRows"></tbody></table></div>
  <div class="actions" id="docTypeBtns"><button data-dt="estimate">Estimates</button><button data-dt="quotation">Quotations</button><button data-dt="workorder">Work Orders</button><button data-dt="boq">BOQs</button>
    <select id="docBy" hidden style="max-width:200px;margin-left:auto"><option value="">All staff</option></select><input id="docSearch" placeholder="Search client, mobile, site or document no." style="max-width:340px"></div>
  <div class="scroll"><table><thead><tr><th>Document No.</th><th>Client</th><th>Site</th><th>Rev.</th><th>Saved / Printed</th><th>By</th><th>Date &amp; Time</th><th></th></tr></thead><tbody id="docRows"></tbody></table></div><div id="docPager" class="actions" style="justify-content:flex-end;margin-top:8px"></div></div></section>
<section id="docviewer" class="tab"><div class="panel noprint"><h1 id="dvTitle">Document</h1><div class="actions"><button class="secondary" id="dvBack">Back to Documents</button><button id="dvPrint">Print</button></div></div>
  <iframe id="docFrame" sandbox="allow-same-origin allow-modals" title="Saved document"></iframe></section>

<!-- ============ ACCOUNT ============ -->
<section id="account" class="tab"><div class="panel" style="max-width:480px"><h1>Change Password</h1>
  <label>Current Password</label><input id="pwCur" type="password" autocomplete="current-password">
  <label>New Password (minimum 8 characters)</label><input id="pwNew" type="password" autocomplete="new-password">
  <div id="pwMsg" class="err"></div><div class="actions"><button id="pwSave">Update Password</button></div></div></section>

<!-- ============ ADMIN ============ -->
<section id="admin" class="tab"><div class="panel"><h1>Admin</h1>
  <div class="adminnav" id="adminNav"></div><div id="adminBody"></div></div></section>
</main></div>










<script src="/js/construction.js?v={{ filemtime(public_path('js/construction.js')) }}" defer></script>
</body></html>