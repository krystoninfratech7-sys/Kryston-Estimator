<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><link rel="icon" type="image/jpeg" href="/favicon.jpg">
<title>Kryston Infratech | Construction Estimator</title>
<style>:root{--plum:#59143f;--purple:#870078;--navy:#173b5b;--gold:#c9a64a;--ink:#222;--muted:#68717a;--line:#cbd3da;--pale:#edf2f6}
*{box-sizing:border-box}
html,body{margin:0}
body{background:#f1f2f4;color:var(--ink);font:13px Arial,Helvetica,sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact}
[hidden]{display:none!important}
.top{background:#fff;border-bottom:4px solid var(--plum);padding:12px 22px;display:flex;justify-content:space-between;align-items:center;gap:20px}
.logo{width:230px;max-height:78px;object-fit:contain}.co{text-align:right;font-size:12px;line-height:1.5}.co b{color:var(--plum);font-size:15px}
nav{position:sticky;top:0;z-index:20;background:#fff;padding:9px 14px;box-shadow:0 2px 5px #0001;display:flex;gap:6px;flex-wrap:wrap;align-items:center}
nav .spacer{flex:1}nav .who{font-size:12px;color:var(--muted);margin-right:6px}
button{border:0;border-radius:4px;background:var(--plum);color:#fff;padding:9px 13px;font-weight:bold;cursor:pointer;font-size:13px}
button:disabled{opacity:.45;cursor:not-allowed}
button.active{background:var(--gold);color:#222}button.secondary{background:#e9e9ed;color:#222;border:1px solid #c9c9cf}
button.danger{background:#a32121}button.small{padding:5px 8px;font-size:11px}
main{max-width:1240px;margin:16px auto;padding:0 14px}.tab{display:none}.tab.active{display:block}
.panel{background:#fff;border:1px solid #ddd;border-radius:7px;padding:16px;margin-bottom:14px}
h1{color:var(--plum);font-size:22px;margin:0 0 12px}h2{font-size:17px;color:var(--plum);border-bottom:2px solid var(--gold);padding-bottom:7px;margin:0 0 12px}
h3{font-size:13px;color:var(--navy);margin:11px 0 6px}
.hint{color:var(--muted);font-size:12px}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:9px}.grid2{grid-template-columns:repeat(2,1fr)}.grid3{grid-template-columns:repeat(3,1fr)}
label{display:block;font-weight:bold;font-size:11px;margin:5px 0 3px}
input,select,textarea{font:inherit;width:100%;border:1px solid #bfc6ce;border-radius:3px;padding:7px;background:#fff;color:#222}
input[readonly]{background:#f3f4f6;color:#444}
textarea{min-height:58px;resize:vertical}
.actions{display:flex;gap:7px;flex-wrap:wrap;margin:9px 0}
table{width:100%;border-collapse:collapse;margin:6px 0;font-size:11px}
th{background:var(--navy)!important;color:#fff!important;text-align:left}
td,th{border:1px solid var(--line);padding:5px 6px;vertical-align:top}
td input,td textarea{border:0;border-bottom:1px dotted #999;border-radius:0;padding:3px;background:transparent}
.num{text-align:right;white-space:nowrap}.total{font-size:18px;color:var(--plum);font-weight:bold}
.note{padding:9px;background:#fff8e7;border-left:4px solid var(--gold);font-size:11px;margin:8px 0}
.chip{display:inline-block;padding:2px 8px;border-radius:10px;font-size:11px;font-weight:bold;background:#e9e9ed}
.chip.approved{background:#d8f1dc;color:#1c6b2a}.chip.draft{background:#fff1c9;color:#7a5a00}
.ck{width:auto;margin-right:3px}
.floorgrid td{text-align:center}.floorgrid td:first-child{text-align:left}.floorgrid input[type=checkbox]{width:auto}
.floorgrid .work-cell{display:inline-flex;align-items:center;justify-content:center;gap:6px}
.floorgrid .work-cell input[type=number]{width:76px;padding:3px 5px;text-align:right;font-size:12px}
.floorgrid .work-cell input[type=number]:disabled{opacity:.45;background:#f5f5f5}
.err{color:#a32121;font-weight:bold;margin:6px 0}
.loginbox{max-width:360px;margin:12vh auto;background:#fff;border:1px solid #ddd;border-radius:8px;padding:24px;text-align:center}
.loginbox img{width:230px;margin-bottom:10px}.loginbox input{margin:6px 0}
.banner{background:#fff1c9;border-bottom:2px solid var(--gold);padding:8px 16px;font-weight:bold;font-size:12px}

/* ---------- A4 documents ---------- */
.document{background:#dfe3e7;padding:14px;border-radius:6px}
.sheet{width:210mm;height:296mm;margin:0 auto 14px;background:#fff;padding:11mm 12mm 22mm;position:relative;box-shadow:0 2px 9px #0002;overflow:hidden;font-size:11px;line-height:1.35}
.dochead{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid var(--navy);padding-bottom:6px;margin-bottom:9px;gap:15px}
.doclogo{width:185px;max-height:56px;object-fit:contain}
.doccontact{text-align:right;font-size:9px;line-height:1.4}
.doctitle{text-align:center;color:var(--navy);font-size:18px;font-weight:bold;margin:5px 0 9px;text-transform:uppercase}
.docfoot{position:absolute;bottom:6mm;left:12mm;right:12mm;border-top:1px solid #bbb;padding-top:4px;font-size:8px;color:#444}
.docfoot .fl1{display:flex;justify-content:space-between;gap:10px}
.docfoot .fl2{margin-top:2px;color:#59143f;font-size:7.5px;line-height:1.3}
.docfoot a,.doccontact a{color:inherit;text-decoration:none}
.meta td:first-child,.meta td:nth-child(3){background:var(--pale);font-weight:bold;width:17%}
.sheet h3{margin:9px 0 4px;text-transform:uppercase;font-size:11.5px;color:var(--navy)}
.sheet p{margin:4px 0}
.sectionbar{background:var(--navy);color:#fff;padding:4px 7px;font-weight:bold;margin:8px 0 4px}
.terms{font-size:10px;line-height:1.35;padding-left:18px;margin:4px 0}.terms li{margin:3px 0}
.signature{display:flex;justify-content:space-between;gap:30px;margin-top:22px;font-size:10px}.signature>div{width:47%;padding-top:6px}
.small{font-size:9px}.center{text-align:center}
.ratecards{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.ratecard{border:1px solid #bca9ba;border-top:5px solid var(--plum);padding:10px;text-align:center}.ratecard strong{font-size:16px;color:var(--plum)}
.sheet tfoot th,.sheet tfoot td{background:var(--pale)!important;color:var(--navy)!important;font-weight:bold}
.floortable td.num,.floortable th.num{text-align:right}
.boqtable{font-size:9px}.boqtable td,.boqtable th{padding:3px 4px}
.boqtable th.sec{background:#e4ebf2!important;color:var(--navy)!important}
.printval{display:none}
.sv{white-space:pre-wrap}
td .sv{display:block}
.review-mode .reviewbar{display:flex}
.reviewbar{display:none;position:sticky;top:0;z-index:40;background:var(--navy);color:#fff;padding:10px;gap:8px;align-items:center;justify-content:space-between}
.review-mode nav,.review-mode .top,.review-mode .tab:not(.review-target),.review-mode .review-target .noprint{display:none!important}
.review-mode main{max-width:none;margin:0;padding:8px}
.review-mode .review-target{display:block!important}
.review-mode .review-target [contenteditable="true"]{outline:1px dashed var(--gold);outline-offset:2px}
.edit-ok{outline:1px dashed #c9a64a}
#marketRateTable input,#marketRateTable select{min-width:90px}
.docbar{display:flex;gap:6px}
#docFrame{display:block;width:232mm;max-width:100%;margin:0 auto;border:0;background:#dfe3e7;min-height:300mm}
.adminnav{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px}
.scroll{overflow-x:auto}
@media(max-width:850px){.grid,.grid3{grid-template-columns:repeat(2,1fr)}.top{display:block}.co{text-align:left;margin-top:8px}}


/* ---------- links strip, payment terms ---------- */
.doclinks{font-size:7.3px;line-height:1.35;color:#59143f;text-align:center;margin:-4px 0 7px;padding-bottom:3px;border-bottom:1px solid #e1d5df}
.doclinks:empty{display:none}.doclinks a{color:inherit;text-decoration:none}
.doccontact a{color:inherit;text-decoration:none}
.paytbl{margin:4px 0;font-size:10.5px}.paytbl td,.paytbl th{padding:4px 7px}
.paytbl th{letter-spacing:.4px}.paytbl tbody tr:nth-child(odd) td{background:#f7f1f6}
.paytbl tfoot td{background:#ecdfeb!important}
.paycmp{font-size:8.5px;margin:3px 0}.paycmp th{background:#59143f!important;color:#fff!important;text-align:center;padding:3px 2px}.paycmp td{text-align:center;padding:3px 3px;line-height:1.25;background:#f7f1f6}
.sheet.est.tight{font-size:9.8px}.sheet.est.tight td,.sheet.est.tight th{padding:1.4px 5px}.sheet.est.tight .meta td{padding:2px 5px}.sheet.est.tight h3{margin:4px 0 2px}.sheet.est.tight .terms li{margin:1px 0}.sheet.est.tight .signature{margin-top:6px}
.sheet.est td,.sheet.est th{padding:2.5px 6px}.sheet.est .doctitle{margin:2px 0 6px}.sheet.est h3{margin:6px 0 3px}.sheet.est .terms{margin:2px 0}.sheet.est .signature{margin-top:12px}

/* ---------- Price list (same design as the approved PDF) ---------- */
.sheet.pl{padding:10mm 10mm 17mm;font-size:10px;line-height:1.35;background:#fff url(/images/asset-8e336a539b.png) no-repeat center 52%/118mm auto}
.pl .dochead{border-bottom:3px solid #59143f;margin-bottom:6px}.pl .doclogo{width:62mm;max-height:20mm}
.pl .doccontact{font-size:8.5px}
.pl .doclinks{margin:-2px 0 6px}
.plfoot{position:absolute;left:0;right:0;bottom:0;height:11mm;background:#59143f;color:#fff;text-align:center;font-size:7.6px;letter-spacing:2.4px;line-height:11mm}
.plshape{position:absolute;right:0;bottom:11mm;width:76%;height:13mm;background:#870078;clip-path:polygon(0 100%,14% 0,100% 0,100% 100%)}
.plbanner{background:#59143f;color:#fff;padding:7mm 8mm 5mm;border-bottom:2mm solid #c9a64a;margin:4mm 0 4mm}
.plbanner h1{color:#fff;font-size:27px;line-height:1.18;margin:0 0 3mm;letter-spacing:.6px}
.plbanner .sub{margin:0 0 2mm;font-size:10.5px}.plbanner .tag{margin:0;color:#e0b84e;font-weight:bold;font-size:10.5px}
.plnote{background:#fdf6e3;border:1px solid #c9a64a;padding:3mm 4mm;margin-bottom:5mm}.plnote p{margin:0 0 2mm;font-size:10px}.plnote p:last-child{margin:0}
.plh2{border-left:1.6mm solid #870078;padding:0 0 0 3mm;margin:4mm 0 2mm;font-weight:bold;font-size:16px;letter-spacing:.7px;color:#59143f;text-transform:uppercase;line-height:1.2}
.plh2 small{display:block;font-size:9px;font-weight:normal;letter-spacing:0;text-transform:none;color:#666;margin-top:1px}
.plh3{font-weight:bold;font-size:11.5px;color:#59143f;margin:5mm 0 2mm}
.plp{margin:1mm 0 3mm;font-size:10px}
.plcards{display:grid;grid-template-columns:repeat(3,1fr);gap:4mm;margin-top:3mm}
.plcard{border:2px solid #a56ca0;background:#fff;text-align:center}
.plcard.c1{border-color:#a56ca0}.plcard.c2{border-color:#870078}.plcard.c3{border-color:#5c1342}
.plcard .hd{background:#a56ca0;color:#fff;font-weight:bold;font-size:13px;padding:3.2mm 2mm;letter-spacing:.3px;line-height:1.2}
.plcard.c2 .hd{background:#870078}.plcard.c3 .hd{background:#5c1342}
.plcard .hd small{display:block;color:#f2cf6b;font-size:8px;margin-top:1px}
.plcard>img{display:block;width:calc(100% - 6mm);margin:3mm auto 2mm}
.plcard .bd{padding:1mm 2mm 3mm;background:#f8f2f7}
.plcard .lbl{font-size:8.5px;color:#666;margin-top:1mm}.plcard .price{font-size:21px;font-weight:bold;color:#a56ca0;line-height:1.15}
.plcard.c2 .price{color:#870078}.plcard.c3 .price{color:#5c1342}.plcard .price small{font-size:9px;font-weight:normal;color:#666}
.plcard .nt{font-size:7.5px;color:#777;margin-top:2mm}.plcard .ntx{font-size:9px;line-height:1.3}
.plcards2{display:grid;grid-template-columns:1fr 1fr;gap:4mm;margin:3mm 0}
.plcards2 .plcard{text-align:left;border-top:2mm solid #870078;border-width:2mm 1px 1px 1px;border-style:solid;border-color:#870078 #dcc3d8 #dcc3d8 #dcc3d8}
.plcards2 .plcard.c1b{border-top-color:#a56ca0}.plcards2 .plcard.gold{border-top-color:#c9a64a}
.plcards2 .hd2{font-weight:bold;font-size:14px;color:#59143f;padding:2mm 3mm 1mm}.plcards2 .hd2 b{font-size:20px;color:#a56ca0;margin-left:3mm}.plcards2 .hd2 b.g{color:#c9a64a}.plcards2 .hd2 small{font-size:8.5px;color:#777}
.plcards2 .plcard>img{width:calc(100% - 6mm);margin:1mm 3mm 2mm}.plcards2 .plcard p{margin:0;padding:0 3mm 3mm;font-size:9.5px}
.plbul{margin:1mm 0 3mm;padding-left:6mm;font-size:10px}.plbul li{margin:1.5mm 0}
.plpos{display:grid;grid-template-columns:repeat(3,1fr);gap:4mm;margin:2mm 0 4mm}
.plpos>div{text-align:center;border:1px solid #dcc3d8;background:#faf5f9;padding:0 3mm 3mm;font-size:9.5px;border-top:1.6mm solid #a56ca0}.plpos b{display:block;padding:2mm 0 1mm;font-size:12px;color:#a56ca0}
.plpos .c2{border-top-color:#870078}.plpos .c2 b{color:#870078}.plpos .c3{border-top-color:#5c1342}.plpos .c3 b{color:#5c1342}
.plimp{border-left:1.6mm solid #870078;background:#f8eff7;border-top:1px solid #e3cce0;border-right:1px solid #e3cce0;border-bottom:1px solid #e3cce0;padding:3mm 4mm;margin:3mm 0;font-size:10px}
.plchart{margin:2mm 0 0}.plchart .chead{display:flex;justify-content:space-between;font-size:9px;margin-left:26mm}.plchart .chead u{display:inline-block;width:3mm;height:3mm;border-radius:1px;margin:0 1mm 0 4mm;vertical-align:-1px;text-decoration:none}
.plchart .cbody{position:relative;margin-left:26mm;margin-top:2mm;padding:1mm 0}
.plchart .cgrid i{position:absolute;top:0;bottom:0;width:1px;background:#ddd}
.plchart .crow{position:relative;display:flex;align-items:center;min-height:11mm;padding:1mm 0}.plchart .crow.pill{min-height:8mm}
.plchart .clab{position:absolute;left:-26mm;width:24mm;font-weight:bold;font-size:9px;letter-spacing:.4px}
.plchart .cbars{width:100%}.plchart .cbar{height:4.6mm;border-radius:0 3mm 3mm 0;margin:.7mm 0;position:relative;min-width:6mm}
.plchart .cbar em{position:absolute;left:calc(100% + 2mm);top:0;line-height:4.6mm;font-style:normal;font-size:8px;font-weight:bold;white-space:nowrap}
.plchart .cpill{border:1px solid #59143f;border-radius:6mm;font-weight:bold;font-size:8px;color:#59143f;padding:.8mm 3mm;white-space:nowrap;background:#fff}
.plchart .caxis{position:relative;height:5mm;margin-left:26mm;font-size:7.5px;color:#777}.plchart .caxis span{position:absolute;transform:translateX(-50%)}
.pltable{width:100%;border-collapse:collapse;font-size:10px;margin:2mm 0}.pltable td,.pltable th{border:1px solid #e3cce0;padding:2.2mm 3mm;vertical-align:middle}
.pltable th{background:#59143f!important;color:#fff!important;font-size:10px}.pltable tbody tr:nth-child(odd) td{background:#f8f2f7}
.pltable td.im{padding:0;width:21%}.pltable td.im img{display:block;width:100%}
.pltable.chk td:first-child{width:24%}.pltable.chk td{background:#fff!important}.pltable.chk tr:nth-child(odd) td{background:#f8f2f7!important}
.pltable.mat th.s1{background:#a56ca0!important}.pltable.mat th.s2{background:#870078!important}
.pltable.mat td.im{width:15%}.pltable.mat td{padding:1.2mm 2.5mm}.pltable.mat td.im{padding:0}
.pltable.scope td{padding:3mm 4mm}.pltable.scope td.im{padding:0}
.plcmp{border:1px solid #59143f;margin-bottom:3.5mm}.plcmp .ch{background:#59143f;color:#fff;font-weight:bold;letter-spacing:1.5px;padding:2mm 3mm;font-size:11px}.plcmp .ch i{color:#c9a64a;font-style:normal;margin-right:2mm}
.plcmp .cr{display:grid;grid-template-columns:repeat(3,1fr)}.plcmp .cr>div{border-right:1px solid #fff}.plcmp .cr img{display:block;width:100%}
.plcmp .cap{text-align:center;padding:1.5mm 2mm;background:#f6f0f6;border-top:2mm solid #a56ca0;min-height:13mm}.plcmp .c2 .cap{border-top-color:#870078}.plcmp .c3 .cap{border-top-color:#5c1342}
.plcmp .cap small{display:block;font-size:7.5px;color:#a56ca0;font-weight:bold;letter-spacing:.4px}.plcmp .c2 .cap small{color:#870078}.plcmp .c3 .cap small{color:#5c1342}.plcmp .cap b{font-size:9.5px;line-height:1.25;display:block}
.plflow{display:grid;grid-template-columns:repeat(5,1fr);border:1px solid #dcc3d8;border-top:2mm solid #59143f}
.plflow>div{padding:2.5mm;border-right:1px solid #e8d8e5;background:#faf5f9;font-size:8.5px}.plflow i{display:block;font-style:normal;font-size:16px;font-weight:bold;color:#870078}.plflow b{display:block;margin:1mm 0 1mm;font-size:9.5px}
.pltable.sep td{padding:2mm 3mm}
.plpay{display:grid;grid-template-columns:repeat(6,1fr);border:1px solid #dcc3d8;border-top:1.4mm solid #59143f;margin-bottom:3mm}
.plpay>div{text-align:center;border-right:1px solid #e8d8e5;padding:0 0 2mm;font-size:8px;background:#faf5f9}.plpay img{display:block;width:100%;margin-bottom:1mm}
.plpay i{font-style:normal;font-weight:bold;color:#59143f}.plpay b{color:#870078;font-size:14px}.plpay small{display:block;padding:0 1mm;line-height:1.2}
.pltable.pay{margin:0}.pltable.pay td,.pltable.pay th{padding:1.8mm 3mm}.pltable.pay tfoot td{background:#ecdfeb!important}
.plfn{font-size:8.5px;color:#555;margin:1.5mm 0}
.plclose{background:#59143f;color:#fff;padding:3.5mm 4mm;border-bottom:1.2mm solid #c9a64a;margin-top:3mm;font-size:11.5px}.plclose span{display:block;color:#e0b84e;font-weight:bold;margin-top:1mm;font-size:10px}


/* ---- price list tuning (match the approved PDF page fit) ---- */
.plbanner{padding:5mm 8mm 4mm;margin:2mm 0 3mm}.plbanner h1{font-size:25px;margin-bottom:2mm}
.plcard>img{height:23mm;object-fit:cover;object-position:center 75%}
.plcards2 .plcard>img{height:auto;object-fit:fill}
.plchart .crow{min-height:9mm;padding:.6mm 0}.plchart .crow.pill{min-height:6.5mm}.plchart .cbar{height:3.8mm;margin:.5mm 0}.plchart .cbar em{line-height:3.8mm}
.plh3{margin:3.5mm 0 1.5mm}.plh2{margin:3mm 0 1.5mm}.plimp{margin:2mm 0;padding:2.4mm 4mm}
.pltable td.im{width:14.5%}.pltable.mat td.im{width:14.5%}
.plcmp{margin-bottom:3mm}.plcmp .cr img{height:25mm;object-fit:cover}.plcmp .cap{min-height:11mm;padding:1mm 2mm}
.plpay img{height:12mm;object-fit:cover}.plpay{margin-bottom:2mm}
.plflow>div{padding:2mm}.pltable.sep td{padding:1.3mm 3mm}.pltable.pay td,.pltable.pay th{padding:1.1mm 3mm}
.plclose{padding:2.6mm 4mm;margin-top:2mm}.plfn{margin:1mm 0}.pltable.chk td{padding:1.6mm 3mm}
.pltable.scope td{padding:2mm 4mm}

input.fill{border:0;border-bottom:1px dotted #555;border-radius:0;background:transparent;padding:1px 2px;display:inline-block;width:auto}
.fill.printval,.sv.fill{display:inline-block;min-width:25mm;border-bottom:1px solid #555;min-height:11px;vertical-align:bottom}

/* ---- price list: single rates, finishing cards, stacked chart ---- */
.plcard .price.single{font-size:22px;padding:2mm 0 1mm}
.plbul.first{margin-top:0}
.plwide{display:grid;grid-template-columns:1fr 1fr;gap:4mm;margin:2mm 0 3mm}.plwide.one{grid-template-columns:1fr}
.plw{display:flex;gap:3mm;align-items:center;border:1.5px solid #c9a64a;border-left-width:2mm;background:#fff8e5;padding:2mm 3mm}
.plw .im{width:23mm;flex:none}.plw .im img{display:block;width:100%}.plw small{display:block;font-size:7px;font-weight:bold;letter-spacing:.8px;color:#8a6d1e}
.plw .t{font-weight:bold;font-size:14px;color:#59143f}.plw .t b{font-size:19px;color:#59143f;margin-left:2mm}.plw .t i{font-style:normal;font-size:8.5px;color:#666}.plw p{margin:1mm 0 0;font-size:9px;line-height:1.3}
.plw .pr{margin-left:auto;text-align:center;flex:none;padding:0 4mm}.plw .pr b{display:block;font-size:22px;color:#59143f}.plw .pr span{font-size:9px;color:#555}
.plcards.fin{margin:2mm 0 3mm}.plcards.fin .plcard>img{width:62%;height:18mm;margin:2.5mm auto 1mm;object-fit:cover;object-position:center}
.plcards.fin .hd small{display:block;font-size:7px;letter-spacing:.8px;margin-top:1px;color:#fff;opacity:.85}.plcards.fin .c2 .hd small{color:#f2cf6b;opacity:1}
.plcards.fin .bd{padding:0 2mm 1mm;background:transparent}.plcards.fin .lbl.up{font-size:7.5px;font-weight:bold;letter-spacing:.8px;color:#a56ca0;margin:0}
.plcards.fin .c2 .lbl.up{color:#870078}.plcards.fin .c3 .lbl.up{color:#c9a64a}
.plcards.fin .price{font-size:20px}.plcards.fin .fl{text-align:left;padding:1mm 3mm 3mm;font-size:8.3px;line-height:1.28}.plcards.fin .fl p{margin:.7mm 0}.plcards.fin .fl b{color:#a56ca0}
.plcards.fin .c2{background:#fbf3fa}.plcards.fin .c2 .fl b{color:#870078}
.plcards.fin .c3.dark{background:#3a0f2c;color:#fff}.plcards.fin .c3.dark .price{color:#f6dd8a}.plcards.fin .c3.dark .price small{color:#e8d3e0}.plcards.fin .c3.dark .fl b{color:#e0b84e}
.plcards.fin .c3.dark>img{background:#fff}
.plchart .crow.tall{min-height:11mm}.plchart .cstack{display:flex;height:6mm;align-items:center;position:relative}
.plchart .cstack div{height:100%;color:#fff;font-size:7.5px;font-weight:bold;line-height:6mm;text-align:center;overflow:hidden;white-space:nowrap}
.plchart .cstack div:first-child{border-radius:3mm 0 0 3mm}.plchart .cstack em{font-style:normal;font-weight:bold;font-size:8px;color:#59143f;margin-left:2mm;white-space:nowrap}
.plchart .cfoot{font-size:7.5px;color:#777;margin:0 0 0 26mm}
/* ---------- print ---------- */
@page{size:A4;margin:0}
@media print{
  html,body{background:#fff}
  nav,.noprint,.reviewbar,.top,.banner,.tab{display:none!important}
  main{margin:0;padding:0;max-width:none}
  body.print-estimate #estdoc,body.print-quotation #quotation,body.print-workorder #workorder,body.print-boq #boq,body.print-pricelist #pricelist,
  body.print-all #quotation,body.print-all #workorder,body.print-all #boq{display:block!important}
  .panel{border:0;border-radius:0;padding:0;margin:0}
  .document{background:#fff;padding:0;border-radius:0}
  .sheet{margin:0;box-shadow:none;break-after:page;page-break-after:always}
  .sheet.lastprint{break-after:auto;page-break-after:auto}
  input,textarea,select{display:none!important}
  .printval{display:inline!important;white-space:pre-wrap}
  .printval.fill{display:inline-block!important}
  td .printval{display:block!important}
  button{display:none!important}
  table{break-inside:avoid}tr{break-inside:avoid}
  .docfoot a{color:#59143f}
}
</style></head>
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
  <div class="scroll"><table><thead><tr><th>Estimate No.</th><th>Date</th><th>Client</th><th>Site</th><th>Configuration</th><th class="num">Area (sq.ft.)</th><th class="num">Total (₹)</th><th>Status</th><th>By</th><th></th></tr></thead><tbody id="projRows"></tbody></table></div>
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
  <div class="scroll"><table><thead><tr><th>Document No.</th><th>Client</th><th>Site</th><th>Rev.</th><th>Saved / Printed</th><th>By</th><th>Date &amp; Time</th><th></th></tr></thead><tbody id="docRows"></tbody></table></div></div></section>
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

<script>window.__SEED__={"company":{"name":"KRYSTON INFRATECH","address":"103, 1st Floor, Adarsh Colony, Saguna More, Danapur Cantt, Bihar – 800010","phones":["9155530217","9155536795"],"tagline":"DESIGN | DEVELOP | DELIVER","gstin":"10ABFFK9625D1ZN","website":"https://krystoninfratech.com/","email":"hello@krystoninfratech.com","socials":[{"label":"Facebook","url":"https://www.facebook.com/krystoninfratech/"},{"label":"Instagram","url":"https://www.instagram.com/krystoninfratech/"},{"label":"Pinterest","url":"https://in.pinterest.com/krystoninfratech/"},{"label":"X","url":"https://x.com/KrystonInfra"},{"label":"YouTube","url":"https://www.youtube.com/results?search_query=kryston+infratech"}]},"rates":{"structureRate":750,"civilRate":300,"finishingRates":{"Standard":715,"Deluxe (Premium)":950,"Luxury":1200}},"extras":[{"id":"foundation","label":"Foundation / Piling","options":[{"id":"piling","label":"Foundation Works","headName":"Foundation Works – Ground Floor","unit":"sq.ft.","basis":"ground","rate":425},{"id":"fnd_g1","label":"Extra Foundation for G+1","unit":"sq.ft.","basis":"ground","rate":200},{"id":"fnd_g2","label":"Extra Foundation for G+2","unit":"sq.ft.","basis":"ground","rate":300},{"id":"fnd_g3","label":"Extra Foundation for G+3","unit":"sq.ft.","basis":"ground","rate":400},{"id":"fnd_g4","label":"Extra Foundation for G+4","unit":"sq.ft.","basis":"ground","rate":500},{"id":"fnd_g5","label":"Extra Foundation for G+5","unit":"sq.ft.","basis":"ground","rate":600},{"id":"fnd_g6","label":"Extra Foundation for G+6","unit":"sq.ft.","basis":"ground","rate":700},{"id":"fnd_g7","label":"Extra Foundation for G+7","unit":"sq.ft.","basis":"ground","rate":800},{"id":"fnd_g8","label":"Extra Foundation for G+8","unit":"sq.ft.","basis":"ground","rate":900}]},{"id":"rcc_tank","label":"RCC Water Tank","options":[{"id":"tank_oh","label":"RCC Overhead Water Tank","unit":"job","basis":"job","rate":0},{"id":"tank_ug","label":"RCC Underground Water Tank","unit":"job","basis":"job","rate":0}]},{"id":"septic","label":"RCC Septic Tank","options":[{"id":"septic_5000","label":"Approx. 5,000 L with Soak Pit","headName":"RCC Septic Tank – approx. 5,000 L + soak pit","unit":"job","basis":"job","rate":125000}]},{"id":"borewell","label":"Borewell","options":[{"id":"borewell_ft","label":"Borewell with casing","unit":"per ft","basis":"rft","rate":0}]},{"id":"boundary","label":"Boundary Wall","options":[{"id":"boundary_10","label":"10-inch wall, 5 ft high","headName":"Boundary Wall – 10-inch, 5 ft high","unit":"sq.ft.","basis":"sqft","rate":550},{"id":"boundary_5","label":"5-inch wall, 5 ft high","headName":"Boundary Wall – 5-inch, 5 ft high","unit":"sq.ft.","basis":"sqft","rate":0}]},{"id":"railing","label":"Roof Railing","options":[{"id":"railing_rft","label":"Roof Railing","unit":"running ft","basis":"rft","rate":0}]}],"specs":[["Cement","Ultra tech super/ Shree / Birla Uttam","UltraTech / ACC / Ambuja","UltraTech Super / ACC Gold"],["TMT","Jindal Panther / Shyam Steel / ISI","Jindal Panther / SAIL","Tata Tiscon / JSW Neosteel"],["Bricks / Blocks","Fly Ash / Class-1 Red","Class-1 Red","Class-1 Red"],["Sand / Aggregate","Red Sand & stone Chips","Red Sand & Stone Chips","Red Sand & Stone Chips"],["Flooring","Standard vitrified 2x2 up to ₹75/sq.ft.","Double charge vitrified 2x4 up to ₹110/sq.ft.","Italian Tiles/ Large Slab Tiles 800x1600"],["Doors / Windows","Flush doors / powder-coated aluminium","Laminated flush / uPVC","Green Ply / Century Ply"],["Kitchen Counter","Black granite + SS sink","Premium B/W granite + branded sink","Stone Granite/Artificial Granite"],["Plumbing","Supreme / Ashirvad CPVC","Astral / Supreme CPVC / Finolex pipe","Astral / CPVC / Finolex CPVC"],["Sanitary","Cera / Hindware basic","Jaquar / Hindware/Cera","Jaquar/Johnson/American Standard"],["Electrical","Anchor wires / Anchor Roma","Polycab / RRcable","Havells / RR Kabel / Anchor"],["Paint","Asian Paints Tractor + 2 coat putty","Asian Paints /JSW/Berger Paint","Asian Paints Royale Luxury + 3 coat Birla Putty"]],"payments":[["Booking & floor-plan finalisation",10],["Excavation, foundation & plinth completion",20],["Slab casting milestone",30],["Brickwork, frames & electrical conduit",20],["Plastering & tile work",10],["Painting, fixtures & handover",10]],"marketRates":[["Material","Cement – 50 kg bag","Bag",365,"₹340–395/bag","Patna market – Dec 2026"],["Material","River Sand","CFT",85,"₹7,900–9,150 per 100 CFT (₹79–91.50/CFT)","Patna market – Dec 2026"],["Material","M-Sand","CFT",60,"₹5,600–6,500 per 100 CFT (₹56–65/CFT)","Patna market – Dec 2026"],["Material","Stone Chips / Aggregate","CFT",47,"₹43–52/CFT","Patna market – Dec 2026"],["Material","Red Clay Brick","Piece",12,"₹11–13/piece","Patna market – Dec 2026"],["Material","TMT Steel – Fe500D","Kg",62.25,"₹57.65–66.25/kg (bulk/retail indicative)","Patna market – Dec 2026"],["Material","CPVC Pipe","Length",405,"₹370–465/length; size/brand to confirm","Patna market – Dec 2026"],["Material","UPVC Pipe","Length",310,"₹285–355/length; size/brand to confirm","Patna market – Dec 2026"],["Material","PVC Pipe","Length",230,"₹210–265/length; size/brand to confirm","Patna market – Dec 2026"],["Material","Electrical Conduit Pipe","Rft",41,"₹37–52/Rft","Patna market – Dec 2026"],["Material","Metal Box – 6 Module","Piece",76,"₹69–97/piece","Patna market – Dec 2026"],["Material","Wire Coil – lower range","Coil",1450,"₹1,300–1,800/coil; size/brand varies","Patna market – Dec 2026"],["Material","Wire Coil – higher range","Coil",5800,"₹5,250–7,350/coil; size/brand varies","Patna market – Dec 2026"],["Material","Switch – lower range","Piece",30,"₹27–38/piece","Patna market – Dec 2026"],["Material","Switch – premium range","Piece",185,"₹170–235/piece","Patna market – Dec 2026"],["Material","Socket","Piece",13,"₹12–17/piece","Patna market – Dec 2026"],["Material","MCB","Piece",290,"₹265–370/piece; rating dependent","Patna market – Dec 2026"],["Labour","Skilled Mason / Raj Mistri","Day",841,"₹721–961/day","Patna market – Dec 2026"],["Labour","Helper / Unskilled Labour","Day",573,"₹483–662/day","Patna market – Dec 2026"],["Labour","Plumber","Day",792,"₹675–909/day","Patna market – Dec 2026"],["Labour","Electrician","Day",792,"₹675–909/day","Patna market – Dec 2026"],["Labour","Painter – Labour Only","Sq.ft.",16,"₹10–22/sq.ft. fresh paint labour","Patna market – 2026"],["Labour","Tile Laying – Labour Only","Sq.ft.",30,"₹16–44/sq.ft.","Patna market – 2026"],["Labour","Wall Plaster – Labour Only","Sq.ft.",14.5,"₹10–19/sq.ft.","Patna market – 2026"],["Labour","Centring / Shuttering Hire + Labour","Sq.ft.",37,"₹26–48/sq.ft.","Patna market – 2026"],["Labour","Fresh Painting – Material + Labour","Sq.ft.",22,"₹16–28/sq.ft.","Patna market – 2026"],["Labour","False Ceiling – Material + Labour","Sq.ft.",98,"₹65–131/sq.ft.","Patna market – 2026"],["Labour","Terrace Waterproofing – Material + Labour","Sq.ft.",58,"₹30–87/sq.ft.","Patna market – 2026"],["Labour","Grey Structure Labour Contract","Sq.ft.",348,"₹261–435/sq.ft. built-up","Patna market – 2026"],["Labour","Bathroom Plumbing (concealed, excl. fittings)","Bathroom",19575,"₹13,050–26,100/bathroom","Patna market – 2026"],["Machinery","JCB / Backhoe with Operator","Hour",1000,"₹783–1,218/hour","Patna market – 2026"],["Machinery","Tractor Trolley – Soil / Debris","Trip",780,"₹522–1,044/trip","Patna market – 2026"],["Extra Work","Septic Tank – complete","Job",0,"As per approved design and quotation","As per quotation"],["Extra Work","Soak Pit","Job",0,"As per approved design and quotation","As per quotation"],["Extra Work","Inspection Chamber / Manhole","Nos.",0,"As per approved design and quotation","As per quotation"],["Extra Work","Underground Water Tank","Litre",0,"As per approved design and quotation","As per quotation"],["Extra Work","Overhead Water Tank","Litre",0,"As per approved design and quotation","As per quotation"],["Extra Work","Borewell Drilling / Casing","Rft",0,"As per approved design and quotation","As per quotation"],["Extra Work","Submersible Pump + Installation","Set",0,"As per approved design and quotation","As per quotation"],["Extra Work","Boundary Wall – 10 inch, 5 ft high","Sq.ft.",550,"Plaster both sides and RCC tie beam included","Company rate"],["Extra Work","Gate – MS / SS","Kg",0,"As per approved design and quotation","As per quotation"],["Extra Work","Paver Block / Parking","Sq.ft.",0,"As per approved design and quotation","As per quotation"],["Extra Work","External Drainage / Pipeline","Rft",0,"As per approved design and quotation","As per quotation"],["Extra Work","Rainwater Harvesting","Job",0,"As per approved design and quotation","As per quotation"]],"boqItems":[{"section":true,"name":"PRELIMINARIES & SITE SETUP"},{"name":"Site inspection, setting out and grid marking","spec":"As per approved architectural / structural drawings","unit":"Job","rate":0},{"name":"Site clearing and debris removal","spec":"Define clearing limits and disposal location","unit":"Sq.ft.","rate":0},{"name":"Temporary site office / material store","spec":"Size, duration and security responsibility","unit":"Job","rate":0},{"name":"Temporary water and electricity arrangement","spec":"Responsibility and consumption allocation","unit":"Job","rate":0},{"name":"Barricading, safety signage and protection","spec":"As per site conditions and agreed safety plan","unit":"Job","rate":0},{"name":"Benchmark, level transfer and reference marking","spec":"Approved datum / survey reference","unit":"Job","rate":0},{"name":"Scaffolding, staging and access arrangement","spec":"Height, duration and included scope","unit":"Sq.ft.","rate":0},{"name":"Routine housekeeping and debris shifting","spec":"Frequency and disposal responsibility","unit":"Job","rate":0},{"section":true,"name":"EARTHWORK & FOUNDATION"},{"name":"Excavation for foundations / trenches","spec":"Dimensions and founding level as per structural drawing","unit":"Cft.","rate":0},{"name":"Dewatering during excavation","spec":"If required; prior approval and rate","unit":"Hour","rate":0},{"name":"Anti-termite treatment","spec":"Chemical, concentration, coverage and warranty","unit":"Sq.ft.","rate":0},{"name":"PCC below foundation","spec":"Grade, thickness and mix / design reference","unit":"Cft.","rate":0},{"name":"Foundation footing reinforcement","spec":"TMT grade, dia, BBS, cutting, bending and fixing","unit":"Kg","rate":0},{"name":"Foundation footing RCC","spec":"Concrete grade and placement method","unit":"Cft.","rate":0},{"name":"Pedestal / column starter RCC","spec":"Concrete grade and reinforcement","unit":"Cft.","rate":0},{"name":"Plinth beam reinforcement","spec":"TMT grade, dia and BBS reference","unit":"Kg","rate":0},{"name":"Plinth beam RCC","spec":"Concrete grade and shuttering scope","unit":"Cft.","rate":0},{"name":"Foundation / retaining masonry","spec":"Brick / block / stone type, thickness and mortar","unit":"Cft.","rate":0},{"name":"Backfilling and compaction","spec":"Approved earth, layer thickness and compaction","unit":"Cft.","rate":0},{"name":"Plinth filling","spec":"Selected earth / sand, layer-wise compaction","unit":"Cft.","rate":0},{"name":"Plinth protection","spec":"Width, thickness, material and finish","unit":"Sq.ft.","rate":0},{"name":"Damp proof course (DPC)","spec":"System, mix / membrane and thickness","unit":"Sq.ft.","rate":0},{"section":true,"name":"RCC STRUCTURE"},{"name":"RCC columns","spec":"Concrete grade, reinforcement and shuttering per drawing","unit":"Cft.","rate":0},{"name":"RCC beams","spec":"Concrete grade, reinforcement and shuttering per drawing","unit":"Cft.","rate":0},{"name":"RCC slabs","spec":"Slab thickness, concrete grade and reinforcement per drawing","unit":"Sq.ft.","rate":0},{"name":"RCC staircase waist slab and steps","spec":"As per approved staircase drawing","unit":"Cft.","rate":0},{"name":"RCC lintels","spec":"Size, reinforcement and concrete grade","unit":"Rft.","rate":0},{"name":"RCC chajjas / sunshades","spec":"Projection, thickness and reinforcement","unit":"Sq.ft.","rate":0},{"name":"RCC balcony / canopy / projections","spec":"As per structural drawing","unit":"Sq.ft.","rate":0},{"name":"RCC parapet / mumty elements","spec":"Height, thickness and reinforcement","unit":"Rft.","rate":0},{"name":"Reinforcement steel supply and fixing","spec":"Approved TMT make / grade; weight and BBS record","unit":"Kg","rate":0},{"name":"Binding wire, cover blocks and chairs","spec":"Specification and consumption record","unit":"Lot","rate":0},{"name":"Centering / shuttering and staging","spec":"Material, support and de-shuttering cycle","unit":"Sq.ft.","rate":0},{"name":"Concrete pumping / placing / vibration","spec":"State included or separately chargeable","unit":"Cft.","rate":0},{"name":"Curing of RCC members","spec":"Method and minimum curing period","unit":"Job","rate":0},{"section":true,"name":"MASONRY & CIVIL"},{"name":"External wall brick / block masonry","spec":"Type, grade, thickness and mortar ratio","unit":"Cft.","rate":0},{"name":"Internal partition masonry","spec":"Type, thickness and mortar ratio","unit":"Cft.","rate":0},{"name":"Parapet wall masonry","spec":"Height, thickness and coping detail","unit":"Rft.","rate":0},{"name":"Door / window opening formation","spec":"Size as per approved opening schedule","unit":"Nos.","rate":0},{"name":"Internal wall plaster","spec":"Thickness, cement-sand ratio and finish","unit":"Sq.ft.","rate":0},{"name":"External wall plaster","spec":"Thickness, mix and finish","unit":"Sq.ft.","rate":0},{"name":"Ceiling plaster","spec":"Thickness and finish","unit":"Sq.ft.","rate":0},{"name":"Sill / jamb plaster and edge finishing","spec":"As per opening schedule","unit":"Rft.","rate":0},{"name":"Floor base / screed","spec":"Thickness, level and mix","unit":"Sq.ft.","rate":0},{"name":"Toilet sunken filling / waterproofing base","spec":"Filling material, slope and level","unit":"Sq.ft.","rate":0},{"name":"Kitchen / toilet counter masonry","spec":"Dimensions and substrate","unit":"Rft.","rate":0},{"name":"Door frame fixing / grouting","spec":"Frame material, size and fixing method","unit":"Nos.","rate":0},{"name":"Waterproofing – toilet / balcony","spec":"System, coats, upturn and pond-test requirement","unit":"Sq.ft.","rate":0},{"name":"Waterproofing – terrace","spec":"System, slope, protection and warranty","unit":"Sq.ft.","rate":0},{"name":"Roof slope / weathering course","spec":"Material, thickness and outlet details","unit":"Sq.ft.","rate":0},{"section":true,"name":"FLOORING, TILING & STONE"},{"name":"Room floor tile / stone laying","spec":"Brand, size, finish, price cap and pattern approval","unit":"Sq.ft.","rate":0},{"name":"Skirting","spec":"Material, height and finish","unit":"Rft.","rate":0},{"name":"Toilet floor anti-skid tiles","spec":"Brand, size, finish and slope","unit":"Sq.ft.","rate":0},{"name":"Toilet wall tiles","spec":"Brand, size, height and price cap","unit":"Sq.ft.","rate":0},{"name":"Kitchen dado tiles","spec":"Brand, size, height and price cap","unit":"Sq.ft.","rate":0},{"name":"Staircase tread and riser finish","spec":"Stone / tile, thickness, nosing and polish","unit":"Sq.ft.","rate":0},{"name":"Threshold / door sill stone","spec":"Stone, thickness and edge profile","unit":"Rft.","rate":0},{"name":"Granite / stone counter top","spec":"Stone, thickness, edge, cut-outs and polish","unit":"Sq.ft.","rate":0},{"name":"Tile grout and spacers","spec":"Colour, type and joint width","unit":"Sq.ft.","rate":0},{"name":"Tile edge trims / profiles","spec":"Material, finish and size","unit":"Rft.","rate":0},{"section":true,"name":"DOORS, WINDOWS & METAL"},{"name":"Main entrance door and frame","spec":"Material, thickness, design, finish and hardware","unit":"Set","rate":0},{"name":"Internal flush doors and frames","spec":"Core, thickness, laminate / paint and hardware","unit":"Set","rate":0},{"name":"Toilet doors","spec":"WPC / PVC / flush, frame, finish and hardware","unit":"Set","rate":0},{"name":"Aluminium / uPVC windows","spec":"Section series, glass thickness, mesh and hardware","unit":"Sq.ft.","rate":0},{"name":"Ventilators","spec":"Frame, louver / glass and hardware","unit":"Nos.","rate":0}],"internal":{"cost1000":1746570,"cost2000":3129180},"costing":{"baseArea":1000,"items":[]}};window.__TPL__={"estimate": "<div class=\"sheet est\"><div class=\"dochead\"><img class=\"doclogo\" src=\"/images/asset-ae5f6c189b.jpg\" alt=\"Kryston Infratech\"><div class=\"doccontact\" data-company=\"head\"><\/div><\/div>\n<div class=\"doctitle\">Construction Estimate<\/div>\n<table class=\"meta\">\n<tr><td>Estimate No.<\/td><td><input data-master=\"refEst\" readonly><\/td><td>Date<\/td><td><input data-master=\"date\"><\/td><\/tr>\n<tr><td>Client<\/td><td><input data-master=\"client\"><\/td><td>Mobile<\/td><td><input data-master=\"mobile\"><\/td><\/tr>\n<tr><td>Project<\/td><td><input data-master=\"projectType\"><\/td><td>Location<\/td><td><input data-master=\"site\"><\/td><\/tr>\n<tr><td>Construction<\/td><td><input data-master=\"configText\" readonly><\/td><td>Package<\/td><td><input data-master=\"package\" readonly><\/td><\/tr>\n<tr><td>Total Covered Area<\/td><td><input data-master=\"areaText\" readonly><\/td><td>Revision<\/td><td><input data-master=\"revisionText\" readonly><\/td><\/tr>\n<\/table>\n<h3>Floor-wise Area &amp; Work Statement<\/h3>\n<table class=\"floortable\"><thead id=\"estFloorHead\"><\/thead><tbody id=\"estFloorRows\"><\/tbody><tfoot id=\"estFloorFoot\"><\/tfoot><\/table>\n<h3>Price Summary<\/h3>\n<table><thead><tr><th>S.No.<\/th><th>Work Head<\/th><th class=\"num\">Area / Qty.<\/th><th class=\"num\">Rate<\/th><th class=\"num\">Amount (\u20b9)<\/th><\/tr><\/thead><tbody id=\"estPriceRows\"><\/tbody><tfoot><tr><th colspan=\"4\">TOTAL ESTIMATED VALUE<\/th><th id=\"estGrand\" class=\"num\">\u20b90<\/th><\/tr><\/tfoot><\/table>\n<p><b>Amount in words:<\/b> <span data-out=\"totalWords\"><\/span><\/p>\n<h3>Payment Terms<\/h3><div id=\"estPayment\"><\/div>\n<h3>Notes<\/h3>\n<ol class=\"terms\"><li>GST charges extra, if applicable. GST is not included in the estimated value.<\/li><li>Based on the floors, areas, work components and package shown above. Final quantities and value are subject to approved drawings, site conditions, joint measurement and signed BOQ.<\/li><li>Boundary wall, septic tank, water tanks, borewell and other additional works are not included unless listed above. This estimate is not a contract.<\/li><\/ol>\n<div class=\"signature\"><div>Prepared for: <b><span data-out=\"client\"><\/span><\/b><\/div><div style=\"text-align:right\">FOR KRYSTON INFRATECH<br><br>Authorised Signatory: __________________<\/div><\/div>\n<div class=\"docfoot\"><\/div><\/div>"};window.__PLI__={"pay4": "/images/asset-ebad8e655f.jpg", "electrical": "/images/asset-e60de3369a.jpg", "kitchen": "/images/asset-194c9fe428.jpg", "house-deluxe": "/images/asset-a795408f56.jpg", "floor-standard": "/images/asset-3ffe2c8983.jpg", "floor-luxury": "/images/asset-e1f75ef469.jpg", "sanitary-standard": "/images/asset-8808139c56.jpg", "finishing": "/images/asset-f9e6b52805.jpg", "pay2": "/images/asset-365977c94f.jpg", "structure": "/images/asset-1710d4e7ac.jpg", "piling": "/images/asset-53b3cd789a.jpg", "doors-luxury": "/images/asset-9fb5953449.jpg", "pay1": "/images/asset-e7bd842fd0.jpg", "waterproofing": "/images/asset-5bf3daeca9.jpg", "cement": "/images/asset-f449c33591.jpg", "sanitary": "/images/asset-3fb6f5d10e.jpg", "pay3": "/images/asset-0bf21c9f5f.jpg", "flooring": "/images/asset-5f5bfc5b5d.jpg", "pay6": "/images/asset-d679f10ffc.jpg", "doors-standard": "/images/asset-c538555564.jpg", "house-standard": "/images/asset-94bd62460f.jpg", "tmt": "/images/asset-0cba988097.jpg", "plumbing": "/images/asset-7b507fab4e.jpg", "sanitary-luxury": "/images/asset-addbdc9e8b.jpg", "kitchen-standard": "/images/asset-5e048f5679.jpg", "pay5": "/images/asset-d8b706b266.jpg", "civil": "/images/asset-b435e76574.jpg", "kitchen-luxury": "/images/asset-bcda256f3f.jpg", "house-luxury": "/images/asset-917998eb6c.jpg", "paint": "/images/asset-ef5c92f452.jpg", "doors": "/images/asset-3fc58d30d5.jpg", "sand": "/images/asset-a500ec0b18.jpg"};</script>
<script>/**
 * Kryston Estimator – shared pricing logic.
 * Loaded by the browser (window.KCalc) and by the server (require).
 * Keep ALL price arithmetic here so the screen, the print and the database always agree.
 *
 * Rates are simple and do not depend on the size of the area:
 *   package rate  = structure + civil + finishing (finishing differs by package)
 *   extra items   = chosen from dropdowns (foundation, septic tank, boundary wall …), rates kept in the "extras" master.
 */
(function (root, factory) {
  if (typeof module === 'object' && module.exports) module.exports = factory();
  else root.KCalc = factory();
})(typeof self !== 'undefined' ? self : this, function () {
  const num = (v) => { const n = Number(v); return Number.isFinite(n) ? n : 0; };
  const PACKAGES = ['Standard', 'Deluxe (Premium)', 'Luxury'];
  const MODES = ['quick', 'normal', 'custom'];
  const MODE_LABEL = { quick: 'Quick', normal: 'Normal', custom: 'Floor-wise' };
  /** How the quantity of an extra item is taken: ground = Ground Floor area, job = lump sum (default 1), others = typed in. */
  const BASIS = { ground: 'sq.ft. (Ground Floor area)', sqft: 'sq.ft.', rft: 'running ft', job: 'job (lump sum)', nos: 'nos.' };

  const floorName = (i) => (i === 0 ? 'Ground Floor' : 'Floor ' + i);
  const configText = (levels) => (levels === 1 ? 'Ground Floor Only' : 'G+' + (levels - 1));
  const levelsOf = (cfg) => Math.min(9, Math.max(1, Math.round(num(cfg.levels) || 1)));

  /**
   * One row per floor.
   *  quick / normal : every floor has the same area (the single "area per floor" box).
   *  custom         : every floor has its own area and its own work (floor-wise grid).
   */
  function effectiveFloors(cfg) {
    const levels = levelsOf(cfg);
    const w = cfg.works || {};
    const src = Array.isArray(cfg.floors) ? cfg.floors : [];
    const out = [];
    for (let i = 0; i < levels; i++) {
      const f = src[i] || {};
      const quick = cfg.mode === 'quick';
      const custom = cfg.mode === 'custom';
      const baseArea = custom
        ? Math.max(0, num(f.area))
        : Math.max(0, f.area != null && f.area !== '' ? num(f.area) : num(cfg.floorArea));
      const st = f.st !== undefined ? f.st !== false : (custom ? true : (quick || w.st !== false));
      const ci = f.ci !== undefined ? f.ci !== false : (custom ? true : (quick || w.ci !== false));
      const fi = f.fi !== undefined ? f.fi !== false : (custom ? true : (quick || w.fi !== false));
      const workArea = (active, raw) => active ? Math.max(0, raw != null && raw !== '' ? num(raw) : baseArea) : 0;
      out.push({
        name: floorName(i),
        area: baseArea,
        st, ci, fi,
        stArea: workArea(st, f.stArea),
        ciArea: workArea(ci, f.ciArea),
        fiArea: workArea(fi, f.fiArea),
      });
    }
    return out;
  }

  const finishingRate = (rates, pkg) => num((rates.finishingRates || {})[pkg] != null ? rates.finishingRates[pkg] : (rates.finishingRates || {}).Standard);
  /** Full package rate per sq.ft. = structure + civil + finishing of that package. */
  const packageRate = (rates, pkg) => num(rates.structureRate) + num(rates.civilRate) + finishingRate(rates, pkg);

  /** Find an extra option by id: returns { group, option } or null. */
  function findExtra(extras, optionId) {
    for (const g of extras || []) for (const o of g.options || []) if (o.id === optionId) return { group: g, option: o };
    return null;
  }

  function compute(cfg, rates, extras) {
    const floors = effectiveFloors(cfg);
    const levels = levelsOf(cfg);
    const pkg = cfg.package || 'Standard';
    const totalArea = floors.reduce((s, f) => s + f.area, 0);
    const byPackage = cfg.mode === 'quick' ? true : cfg.mode === 'normal' ? false : cfg.basis === 'package';
    const R = { st: num(rates.structureRate), ci: num(rates.civilRate), fi: finishingRate(rates, pkg) };
    const pkgRate = R.st + R.ci + R.fi;

    const rows = floors.map((f) => {
      if (byPackage) return { ...f, structure: null, civil: null, finishing: null, amount: f.area * pkgRate };
      const structure = f.st ? f.stArea * R.st : 0, civil = f.ci ? f.ciArea * R.ci : 0, finishing = f.fi ? f.fiArea * R.fi : 0;
      return { ...f, structure, civil, finishing, amount: structure + civil + finishing };
    });
    const construction = rows.reduce((s, r) => s + r.amount, 0);
    const ground = floors[0] ? floors[0].area : 0;

    const heads = [];
    if (byPackage) {
      heads.push({ name: 'Full Construction Package – ' + pkg, area: totalArea, rate: pkgRate, amount: construction });
    } else {
      const defs = [['st', 'Structure Work', R.st, 'structure'], ['ci', 'Civil Work', R.ci, 'civil'], ['fi', pkg + ' Finishing Work', R.fi, 'finishing']];
      defs.forEach(([k, name, rate, amt]) => {
        const a = floors.reduce((s, f) => s + (f[k] ? f[k + 'Area'] : 0), 0);
        if (a > 0) heads.push({ name, area: a, rate, amount: rows.reduce((s, r) => s + r[amt], 0) });
      });
    }

    // Extra items picked from the dropdowns (foundation / septic tank / boundary wall …).
    const lines = [], byId = {};
    const sel = cfg.extras || {};
    (extras || []).forEach((g) => {
      const s = sel[g.id]; if (!s || !s.option) return;
      const o = (g.options || []).find((x) => x.id === s.option);
      if (!o || !(num(o.rate) > 0)) return;
      let qty = num(s.qty);
      if (o.basis === 'ground') qty = qty > 0 ? qty : ground;
      else if (o.basis === 'job') qty = qty > 0 ? qty : 1;
      if (!(qty > 0)) return;
      const amount = qty * num(o.rate);
      const line = {
        groupId: g.id, group: g.label, optionId: o.id, option: o.label, basis: o.basis, unit: o.unit, qty, rate: num(o.rate), amount,
        name: o.headName || `${g.label} – ${o.label}`,
        qtyText: o.basis === 'job' ? (qty === 1 ? '1 Job' : qty + ' Jobs') : `${qty.toLocaleString('en-IN')} ${o.basis === 'ground' ? 'sq.ft.' : (o.unit || '')}`.trim(),
        rateText: o.basis === 'job' ? 'Lump Sum' : `${num(o.rate).toLocaleString('en-IN')}/${(o.unit || 'unit').replace(/^per\s+/i, '')}`,
      };
      lines.push(line); byId[o.id] = line;
      heads.push({ name: line.name, area: qty, rate: num(o.rate), amount, qtyText: line.qtyText, rateText: line.rateText });
    });
    const extrasTotal = lines.reduce((s, l) => s + l.amount, 0);

    return {
      levels, configText: configText(levels), area: totalArea, byPackage, pkgRate, pkg, ground,
      floors: rows, heads, construction, extras: lines, extrasById: byId, extrasTotal, total: construction + extrasTotal,
    };
  }

  const inr = (n) => '₹' + (Math.round(num(n) * 100) / 100).toLocaleString('en-IN', { maximumFractionDigits: 2 });
  const inrPlain = (n) => (Math.round(num(n) * 100) / 100).toLocaleString('en-IN', { maximumFractionDigits: 2 });

  function amountWords(n) {
    n = Math.round(num(n));
    if (!n) return 'Zero Only';
    const o = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const t = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    const two = (x) => (x < 20 ? o[x] : t[Math.floor(x / 10)] + (x % 10 ? ' ' + o[x % 10] : ''));
    const three = (x) => (x >= 100 ? o[Math.floor(x / 100)] + ' Hundred' + (x % 100 ? ' ' : '') : '') + (x % 100 ? two(x % 100) : '');
    const p = [];
    const cr = Math.floor(n / 1e7), lk = Math.floor((n % 1e7) / 1e5), th = Math.floor((n % 1e5) / 1e3), rest = n % 1e3;
    if (cr) p.push(three(cr) + ' Crore');
    if (lk) p.push(two(lk) + ' Lakh');
    if (th) p.push(two(th) + ' Thousand');
    if (rest) p.push(three(rest));
    return 'Rupees ' + p.join(' ') + ' Only';
  }

  return { num, PACKAGES, MODES, MODE_LABEL, BASIS, floorName, configText, effectiveFloors, finishingRate, packageRate, findExtra, compute, inr, inrPlain, amountWords };
});
</script>
<script>/*
 * DEMO ONLY – replaces public/js/api.js in the single-file build.
 * Mimics the server API inside the browser (localStorage) so the whole estimator can be reviewed by opening one HTML file.
 * Real numbering, roles, locking and storage are enforced by the Node server in the project (server/index.js).
 */
window.KE = window.KE || {};
(function () {
  const C = KCalc, KEY = 'kryston_demo_db_v2', ROLE_KEY = 'kryston_demo_role';
  const clone = (o) => JSON.parse(JSON.stringify(o));
  const role = localStorage.getItem(ROLE_KEY) || 'admin';
  const me = role === 'admin' ? { username: 'admin', name: 'Administrator', role: 'admin' } : { username: 'staff1', name: 'Staff One', role: 'staff' };
  let db = null;
  try { db = JSON.parse(localStorage.getItem(KEY) || 'null'); } catch (e) { db = null; }
  if (!db) db = { seq: 1014, docSeq: 0, projects: [], documents: [], master: clone(window.__SEED__), users: [{ id: 1, username: 'admin', name: 'Administrator', role: 'admin', active: 1 }, { id: 2, username: 'staff1', name: 'Staff One', role: 'staff', active: 1 }], audit: [] };
  const save = () => { try { localStorage.setItem(KEY, JSON.stringify(db)); } catch (e) { alert('Browser storage is full – please clear demo data.'); } };
  const audit = (action, entity, id) => { db.audit.unshift({ actor: me.username, action, entity, entity_id: String(id || ''), at: new Date().toISOString().replace('T', ' ').slice(0, 19) }); db.audit = db.audit.slice(0, 200); };
  const err = (status, message) => { const e = new Error(message); e.status = status; return e; };
  const admin = () => me.role === 'admin';
  const STAFF_DOCS = ['estimate', 'quotation'];
  const publicMaster = () => ({ company: db.master.company, rates: db.master.rates, specs: db.master.specs, payments: db.master.payments, boqItems: db.master.boqItems, extras: db.master.extras });
  const today = () => new Date().toISOString().slice(0, 10);

  const nums = (seq) => ({ estimate_no: 'KI-CON-' + seq, quotation_no: 'KI-CON-' + seq, workorder_no: 'KI-CON-' + seq + '-A', boq_no: 'KI-CON-' + seq + '-B' });
  function cleanConfig(c, pkg) {
    c = c || {};
    const levels = Math.min(9, Math.max(1, Math.round(Number(c.levels)) || 1));
    const floors = Array.from({ length: levels }, (_, i) => { const f = (c.floors || [])[i] || {}; return { area: Math.max(0, Number(f.area) || 0), st: f.st !== false, ci: f.ci !== false, fi: f.fi !== false }; });
    const extras = {};
    Object.entries(c.extras && typeof c.extras === 'object' ? c.extras : {}).forEach(([g, v]) => { if (v && typeof v.option === 'string' && v.option) extras[g] = { option: v.option, qty: Math.max(0, Number(v.qty) || 0) }; });
    return { levels, floors, extras, mode: C.MODES.includes(c.mode) ? c.mode : 'quick', basis: c.basis === 'package' ? 'package' : 'components', floorArea: Math.max(0, Number(c.floorArea) || 0),
      works: { st: !(c.works && c.works.st === false), ci: !(c.works && c.works.ci === false), fi: !(c.works && c.works.fi === false) }, package: C.PACKAGES.includes(pkg) ? pkg : 'Standard' };
  }
  function cleanBoq(d) {
    d = d && typeof d === 'object' ? d : {};
    const o = { qty: {}, loc: {}, notes: String(d.notes || '').slice(0, 4000) };
    Object.entries(d.qty || {}).forEach(([k, v]) => { const n = Number(v); if (Number.isFinite(n) && n >= 0) o.qty[k] = n; });
    Object.entries(d.loc || {}).forEach(([k, v]) => { o.loc[k] = String(v).slice(0, 200); });
    return o;
  }
  const totalsFor = (config, rates, extras) => { const r = C.compute(config, rates, extras); return { area: r.area, construction: r.construction, extras: r.extrasTotal, total: r.total }; };
  const shape = (p, full) => { const o = { ...clone(p), ...nums(p.seq) }; if (!full) delete o.snapshot; return o; };
  const visible = (p) => admin() || p.created_by === me.username;
  const find = (id) => { const p = db.projects.find((x) => String(x.id) === String(id) || x.estimate_no === id); if (!p || !visible(p)) throw err(404, 'Project not found'); return p; };

  function createProject(b) {
    const name = String(b.client_name || '').trim();
    if (!name) throw err(400, 'Client name is required');
    const pkg = C.PACKAGES.includes(b.package) ? b.package : 'Standard';
    const config = cleanConfig(b.config, pkg);
    const seq = ++db.seq;
    const p = { id: seq, seq, estimate_no: 'KI-CON-' + seq, client_name: name, client_mobile: String(b.client_mobile || ''), client_address: String(b.client_address || ''), site: String(b.site || ''),
      project_type: String(b.project_type || 'Residential Building'), package: pkg, future_plan: String(b.future_plan || '').slice(0, 60), requirement: String(b.requirement || '').slice(0, 1500),
      config, totals: totalsFor(config, db.master.rates, db.master.extras), boq_data: {}, status: 'draft', revision: 0, quote_date: today(), created_by: me.username, created_at: new Date().toISOString(), updated_at: new Date().toISOString(), snapshot: null };
    db.projects.push(p); audit('project_created', 'project', p.id); save();
    return shape(p, true);
  }

  const DOC_FIELD = { estimate: 'estimate_no', quotation: 'quotation_no', workorder: 'workorder_no', boq: 'boq_no' };
  const docRow = (d) => { const p = db.projects.find((x) => x.id === d.project_id) || {}; return { id: d.id, type: d.type, doc_no: d.doc_no, revision: d.revision, action: d.action, created_by: d.created_by, created_at: d.created_at, project_id: d.project_id, client_name: p.client_name, client_mobile: p.client_mobile, site: p.site, estimate_no: p.estimate_no }; };

  const routes = [];
  const on = (method, re, fn) => routes.push({ method, re, fn });

  on('GET', /^\/api\/bootstrap$/, () => {
    const out = { user: { ...me, mustChange: false }, master: publicMaster() };
    if (admin()) out.admin = { marketRates: db.master.marketRates, internal: db.master.internal, costing: db.master.costing };
    return clone(out);
  });
  on('POST', /^\/api\/(logout|login|password)$/, () => ({ ok: true }));

  on('GET', /^\/api\/projects$/, (m, b, q) => {
    const s = (q.get('q') || '').toLowerCase();
    return db.projects.filter(visible).filter((p) => !s || [p.client_name, p.estimate_no, p.client_mobile, p.site].some((v) => String(v || '').toLowerCase().includes(s))).sort((a, b2) => b2.seq - a.seq).map((p) => shape(p, false));
  });
  on('POST', /^\/api\/projects$/, (m, b) => createProject(b));
  on('GET', /^\/api\/projects\/([^/]+)$/, (m) => shape(find(decodeURIComponent(m[1])), true));
  on('PUT', /^\/api\/projects\/([^/]+)$/, (m, b) => {
    const p = find(m[1]);
    if (p.status === 'approved') throw err(409, 'Approved project is locked. Ask admin to unlock for revision.');
    const name = String(b.client_name ?? p.client_name).trim(); if (!name) throw err(400, 'Client name is required');
    const pkg = C.PACKAGES.includes(b.package) ? b.package : p.package;
    Object.assign(p, { client_name: name, client_mobile: String(b.client_mobile ?? p.client_mobile), client_address: String(b.client_address ?? p.client_address), site: String(b.site ?? p.site),
      project_type: String(b.project_type ?? p.project_type), package: pkg, future_plan: String(b.future_plan ?? p.future_plan).slice(0, 60), requirement: String(b.requirement ?? p.requirement).slice(0, 1500),
      config: cleanConfig(b.config || p.config, pkg), boq_data: cleanBoq(b.boq_data ?? p.boq_data), updated_at: new Date().toISOString() });
    p.totals = totalsFor(p.config, db.master.rates, db.master.extras); audit('project_saved', 'project', p.id); save();
    return shape(p, true);
  });
  on('POST', /^\/api\/projects\/([^/]+)\/approve$/, (m) => {
    const p = find(m[1]);
    if (p.status !== 'approved') { p.snapshot = { ...clone(publicMaster()), approved_at: new Date().toISOString() }; p.status = 'approved'; p.totals = totalsFor(p.config, p.snapshot.rates, p.snapshot.extras); audit('project_approved', 'project', p.id); save(); }
    return shape(p, true);
  });
  on('POST', /^\/api\/projects\/([^/]+)\/unlock$/, (m) => {
    if (!admin()) throw err(403, 'Admin only');
    const p = find(m[1]); p.status = 'draft'; p.snapshot = null; p.revision += 1; audit('project_unlocked', 'project', p.id); save(); return shape(p, true);
  });
  on('POST', /^\/api\/projects\/([^/]+)\/documents$/, (m, b) => {
    const p = find(m[1]);
    if (!DOC_FIELD[b.type]) throw err(400, 'Unknown document type');
    if (!admin() && !STAFF_DOCS.includes(b.type)) throw err(403, 'Staff can issue only Estimate and Quotation');
    if (!['save', 'print'].includes(b.action)) throw err(400, 'Unknown action');
    const d = { id: ++db.docSeq, project_id: p.id, type: b.type, doc_no: nums(p.seq)[DOC_FIELD[b.type]], revision: p.revision, action: b.action, html: String(b.html || ''), created_by: me.username, created_at: new Date().toISOString().replace('T', ' ').slice(0, 19) };
    db.documents.push(d); audit('document_' + b.action, b.type, d.doc_no); save();
    return { id: d.id, doc_no: d.doc_no };
  });
  on('GET', /^\/api\/documents$/, (m, b, q) => {
    const type = q.get('type') || '', by = admin() ? (q.get('by') || '') : me.username, s = (q.get('q') || '').toLowerCase();
    return db.documents.map(docRow).filter((d) => (!type || d.type === type) && (admin() || STAFF_DOCS.includes(d.type)) && (!by || d.created_by === by) &&
      (!s || [d.client_name, d.doc_no, d.client_mobile, d.site].some((v) => String(v || '').toLowerCase().includes(s)))).sort((a, b2) => b2.id - a.id);
  });
  on('GET', /^\/api\/documents\/(\d+)$/, (m) => {
    const d = db.documents.find((x) => x.id === +m[1]);
    if (!d || (!admin() && (d.created_by !== me.username || !STAFF_DOCS.includes(d.type)))) throw err(404, 'Document not found');
    return { ...docRow(d), html: d.html };
  });
  on('GET', /^\/api\/stats$/, (m, b, q) => {
    const range = q.get('range') || 'all', now = new Date(), startDay = new Date(now.getFullYear(), now.getMonth(), now.getDate()), startMonth = new Date(now.getFullYear(), now.getMonth(), 1);
    const since = range === 'today' ? startDay : range === 'month' ? startMonth : new Date(0);
    const map = {};
    db.documents.filter((d) => new Date(d.created_at.replace(' ', 'T') + 'Z') >= since && (admin() || (d.created_by === me.username && STAFF_DOCS.includes(d.type)))).forEach((d) => {
      const k = d.created_by + '|' + d.type; const r = map[k] = map[k] || { user: d.created_by, type: d.type, printed: 0, saved: 0, set: new Set() };
      if (d.action === 'print') r.printed++; else r.saved++; r.set.add(d.project_id);
    });
    return Object.values(map).map((r) => ({ user: r.user, type: r.type, printed: r.printed, saved: r.saved, clients: r.set.size }));
  });
  on('PUT', /^\/api\/admin\/master\/(\w+)$/, (m, b) => { if (!admin()) throw err(403, 'Admin only'); db.master[m[1]] = clone(b); audit('master_update', 'settings', m[1]); save(); return { ok: true }; });
  on('GET', /^\/api\/admin\/users$/, () => { if (!admin()) throw err(403, 'Admin only'); return clone(db.users); });
  on('POST', /^\/api\/admin\/users$/, (m, b) => { if (!admin()) throw err(403, 'Admin only'); db.users.push({ id: db.users.length + 1, username: b.username, name: b.name || b.username, role: b.role, active: 1 }); save(); return { ok: true }; });
  on('PUT', /^\/api\/admin\/users\/(\d+)$/, (m, b) => { if (!admin()) throw err(403, 'Admin only'); const u = db.users.find((x) => x.id === +m[1]); if (u && b.active !== undefined) u.active = b.active ? 1 : 0; save(); return { ok: true }; });
  on('GET', /^\/api\/admin\/audit$/, () => { if (!admin()) throw err(403, 'Admin only'); return clone(db.audit); });

  KE.api = {
    async req(method, url, body) {
      const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
      const opts = {
        method,
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token
        }
      };
      if (body !== undefined && method !== 'GET') opts.body = JSON.stringify(body);
      const res = await fetch(url, opts);
      const data = await res.json().catch(() => ({}));
      if (data && data.csrf_token) {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.content = data.csrf_token;
      }
      if (!res.ok) {
        const e = new Error(data.message || 'Request failed (' + res.status + ')');
        e.status = res.status;
        throw e;
      }
      return data;
    },
    get(u) { return this.req('GET', u); },
    post(u, b) { return this.req('POST', u, b || {}); },
    put(u, b) { return this.req('PUT', u, b); },
    del(u) { return this.req('DELETE', u); }
  };
  KE.demo = { role, reset() { localStorage.removeItem(KEY); location.reload(); }, setRole(r) { localStorage.setItem(ROLE_KEY, r); location.reload(); } };
})();
</script>
<script>/* Document rendering: Estimate (1 page), Quotation (3), Work Order (6), BOQ (dynamic), Price List (8). */
window.KE = window.KE || {};
(function () {
  const C = KCalc;
  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const MM = 96 / 25.4;
  KE.esc = esc;

  KE.activeMaster = () => (KE.project && KE.project.status === 'approved' && KE.project.snapshot ? KE.project.snapshot : KE.master);
  const isAdmin = () => KE.user && KE.user.role === 'admin';
  const locked = () => KE.project && KE.project.status === 'approved';

  function fmtDate(iso) {
    const m = String(iso || '').match(/^(\d{4})-(\d{2})-(\d{2})/);
    return m ? `${m[3]}-${m[2]}-${m[1]}` : String(iso || '');
  }
  KE.fmtDate = fmtDate;

  /* ---------------------------------------------------------- bindings */
  KE.formConfig = () => ({ ...KE.form.config, package: KE.form.package });

  function computeBind() {
    const m = KE.activeMaster(), f = KE.form;
    const calc = C.compute(KE.formConfig(), m.rates, m.extras);
    KE.calc = calc;
    const rt = (n) => C.inr(n) + ' / sq.ft.';
    const pilingOpt = C.findExtra(m.extras, 'piling');
    const pending = '(assigned on save)';
    KE.bind = {
      client: f.client_name, mobile: f.client_mobile, clientAddress: f.client_address, site: f.site, projectType: f.project_type, package: f.package,
      refEst: f.estimate_no || pending, refQuote: f.quotation_no || pending, refWO: f.workorder_no || pending, refBOQ: f.boq_no || pending,
      date: KE.fmtDateLong(f.quote_date), revisionText: String(f.revision || 0).padStart(2, '0'),
      configText: calc.configText, areaText: C.inrPlain(calc.area) + ' sq.ft.',
      configArea: calc.configText + ' / ' + C.inrPlain(calc.area) + ' sq.ft.',
      totalText: C.inr(calc.total), totalWords: C.amountWords(calc.total),
      structureRateText: rt(m.rates.structureRate), civilRateText: rt(m.rates.civilRate),
      finishRateText: rt(C.finishingRate(m.rates, f.package)), finishingRateText: rt(C.finishingRate(m.rates, f.package)),
      pilingRateText: pilingOpt ? rt(pilingOpt.option.rate) : '',
    };
  }

  KE.refreshBindings = function () {
    document.querySelectorAll('[data-master]').forEach((el) => {
      const k = el.dataset.master;
      if (k in KE.bind && el !== document.activeElement) el.value = KE.bind[k] == null ? '' : KE.bind[k];
    });
    document.querySelectorAll('[data-out]').forEach((el) => {
      const k = el.dataset.out;
      if (k in KE.bind) el.textContent = KE.bind[k] == null ? '' : KE.bind[k];
    });
  };

  /* ---------------------------------------------------------- shared tables */
  // Payment terms look the same in every document (and the price list): STAGE # | PAYMENT TERMS | PAYMENT %.
  KE.paymentTable = function (pay, cls) {
    const tot = pay.reduce((t, p) => t + p[1], 0);
    return `<table class="paytbl ${cls || ''}"><thead><tr><th style="width:14%">STAGE #</th><th>PAYMENT TERMS</th><th class="num" style="width:16%">PAYMENT %</th></tr></thead><tbody>${pay.map((p, i) =>
      `<tr><td><b>${String(i + 1).padStart(2, '0')}</b></td><td>${esc(p[0])}</td><td class="num"><b>${p[1]}%</b></td></tr>`).join('')}</tbody><tfoot><tr><td></td><td><b>Total</b></td><td class="num"><b>${tot}%</b></td></tr></tfoot></table>`;
  };
  KE.paymentCompact = (pay) => `<table class="paycmp"><tr>${pay.map((p, i) => `<th>${String(i + 1).padStart(2, '0')} · ${p[1]}%</th>`).join('')}</tr><tr>${pay.map((p) => `<td>${esc(p[0])}</td>`).join('')}</tr></table>`;

  function floorTable(headId, rowsId, footId) {
    const c = KE.calc;
    const head = c.byPackage ? ['Floor', 'Area (sq.ft.)', 'Package Rate', 'Amount (₹)']
      : ['Floor', 'Area (sq.ft.)', 'Structure (₹)', 'Civil (₹)', 'Finishing (₹)', 'Floor Total (₹)'];
    $(headId).innerHTML = '<tr>' + head.map((h, i) => `<th class="${i ? 'num' : ''}">${h}</th>`).join('') + '</tr>';
    const dash = '—';
    const body = c.floors.map((f) => {
      if (!f.area && !f.stArea && !f.ciArea && !f.fiArea) return `<tr><td>${f.name}</td><td class="num">${dash}</td>${head.slice(2).map(() => `<td class="num">${dash}</td>`).join('')}</tr>`;
      if (c.byPackage) return `<tr><td>${f.name}</td><td class="num">${C.inrPlain(f.area)}</td><td class="num">${C.inr(c.pkgRate)}/sq.ft.</td><td class="num">${C.inrPlain(f.amount)}</td></tr>`;
      return `<tr><td>${f.name}</td><td class="num">${C.inrPlain(f.area)}</td><td class="num">${f.st && f.stArea > 0 ? C.inrPlain(f.structure) : dash}</td><td class="num">${f.ci && f.ciArea > 0 ? C.inrPlain(f.civil) : dash}</td><td class="num">${f.fi && f.fiArea > 0 ? C.inrPlain(f.finishing) : dash}</td><td class="num">${C.inrPlain(f.amount)}</td></tr>`;
    });
    c.extras.forEach((l) => {
      const cells = c.byPackage ? `<td class="num">${l.rateText}</td>` : `<td class="num">${dash}</td><td class="num">${dash}</td><td class="num">${dash}</td>`;
      body.push(`<tr><td>${esc(l.name)}</td><td class="num">${l.basis === 'job' ? '1 Job' : C.inrPlain(l.qty)}</td>${cells}<td class="num">${C.inrPlain(l.amount)}</td></tr>`);
    });
    $(rowsId).innerHTML = body.join('');
    const sum = (k) => c.floors.reduce((s, f) => s + (f[k] || 0), 0);
    $(footId).innerHTML = c.byPackage
      ? `<tr><td>TOTAL</td><td class="num">${C.inrPlain(c.area)}</td><td></td><td class="num">${C.inrPlain(c.total)}</td></tr>`
      : `<tr><td>TOTAL</td><td class="num">${C.inrPlain(c.area)}</td><td class="num">${C.inrPlain(sum('structure'))}</td><td class="num">${C.inrPlain(sum('civil'))}</td><td class="num">${C.inrPlain(sum('finishing'))}</td><td class="num">${C.inrPlain(c.total)}</td></tr>`;
  }
  KE.floorTable = floorTable;

  function priceRows(id) {
    $(id).innerHTML = KE.calc.heads.map((h, i) =>
      `<tr><td>${i + 1}</td><td>${esc(h.name)}</td><td class="num">${h.qtyText || C.inrPlain(h.area) + ' sq.ft.'}</td><td class="num">${h.rateText || C.inrPlain(h.rate) + '/sq.ft.'}</td><td class="num">${C.inrPlain(h.amount)}</td></tr>`).join('')
      || '<tr><td colspan="5" class="center">No work selected</td></tr>';
  }

  function specTable(pkg) {
    const m = KE.activeMaster(), idx = Math.max(1, C.PACKAGES.indexOf(pkg) + 1);
    return `<table class="spec-table"><thead><tr><th style="width:28%">Material Category</th><th>${esc(pkg)} – Make / Specification</th></tr></thead><tbody>${m.specs.map((r) => `<tr><td><b>${esc(r[0])}</b></td><td>${esc(r[idx])}</td></tr>`).join('')}</tbody></table>`;
  }



  /* ---------------------------------------------------------- per-document renderers */
  function renderEstimate() {
    floorTable('estFloorHead', 'estFloorRows', 'estFloorFoot');
    priceRows('estPriceRows');
    $('estGrand').textContent = C.inr(KE.calc.total);
    $('estPayment').innerHTML = KE.paymentCompact(KE.activeMaster().payments);
    // keep the estimate on ONE page even with many floors / extra items
    const rowsN = KE.calc.floors.length + KE.calc.extras.length + KE.calc.heads.length;
    document.querySelector('#estdocDoc .sheet').classList.toggle('tight', rowsN > 14);
  }
  function renderQuote() { KE.renderQuotation(); }
  function renderWO() { KE.renderWorkOrder(); }
  function renderPriceList() { $('priceDoc').innerHTML = KE.buildPriceList(KE.activeMaster()); }

  /* ---------------------------------------------------------- BOQ with automatic pagination */
  const HEAD = () => '<div class="dochead"><img class="doclogo" src="/images/asset-ae5f6c189b.jpg" alt="Kryston Infratech"><div class="doccontact" data-company="head"></div></div>';
  const BOQ_COLS = '<thead><tr><th style="width:5%">No.</th><th style="width:22%">Section / Work Item</th><th>Detailed scope &amp; material specification</th><th style="width:11%">Location</th><th style="width:6%">Unit</th><th style="width:7%">Qty.</th><th style="width:8%">Rate (₹)</th><th style="width:10%">Amount (₹)</th></tr></thead>';

  function boqRowHtml(it, no) {
    const d = KE.form.boq_data || {};
    const qty = (d.qty || {})[it.name] ?? '', loc = (d.loc || {})[it.name] ?? 'As per drawings';
    const rate = Number(it.rate) || 0;
    const q = Number(qty) || 0;
    return `<tr data-boq="${esc(it.name)}" data-rate="${rate}"><td>${no}</td><td>${esc(it.name)}</td><td>${esc(it.spec)}</td>` +
      `<td><input data-boqloc value="${esc(loc)}"></td><td>${esc(it.unit)}</td>` +
      `<td><input data-boqqty type="number" min="0" step="any" value="${esc(qty)}" style="text-align:right"></td>` +
      `<td class="num">${rate ? C.inrPlain(rate) : '—'}</td><td class="num" data-boqamt>${q * rate ? C.inrPlain(q * rate) : '—'}</td></tr>`;
  }

  function renderBOQ() {
    const host = $('boqDoc');
    const items = KE.activeMaster().boqItems;
    // measuring host: identical CSS, off-screen
    let mh = $('measureHost');
    if (!mh) { mh = document.createElement('div'); mh.id = 'measureHost'; mh.style.cssText = 'position:absolute;left:-12000px;top:0;visibility:hidden'; document.body.appendChild(mh); }
    mh.innerHTML = '';
    const sheets = [];
    const bodyLimit = (sh) => sh.clientHeight - 24 * MM; // reserved footer zone
    const fits = (sh) => {
      const kids = [...sh.children].filter((k) => !k.classList.contains('docfoot'));
      const last = kids[kids.length - 1];
      const bottom = last.getBoundingClientRect().bottom - sh.getBoundingClientRect().top;
      return bottom <= bodyLimit(sh) + 1;
    };
    const newSheet = (first) => {
      const sh = document.createElement('div');
      sh.className = 'sheet';
      sh.innerHTML = HEAD() + `<div class="doclinks">${KE.socialLine()}</div>` + (first
        ? `<div class="doctitle" style="font-size:15px">Bill of Quantities (BOQ) &amp; Detailed Work Specification</div>
<table class="meta"><tr><td>BOQ Ref. No.</td><td><input data-master="refBOQ" readonly></td><td>Date</td><td><input data-master="date"></td><td>Revision</td><td><input data-master="revisionText" readonly></td></tr>
<tr><td>Client Name</td><td><input data-master="client"></td><td>Contact</td><td><input data-master="mobile"></td><td>Package</td><td><input data-master="package" readonly></td></tr>
<tr><td>Project / Site</td><td><input data-master="site"></td><td>Project Type</td><td><input data-master="projectType"></td><td>Floors / Area</td><td><input data-master="configArea" readonly></td></tr></table>`
        : '<div class="doctitle" style="font-size:13px">BOQ – Detailed Work Specification (Continued)</div>') + '<div class="docfoot"></div>';
      mh.appendChild(sh); sheets.push(sh); return sh;
    };
    let sh = newSheet(true), tbl = null, tb = null;
    const openTable = () => {
      tbl = document.createElement('table'); tbl.className = 'boqtable'; tbl.innerHTML = BOQ_COLS + '<tbody></tbody>';
      tb = tbl.querySelector('tbody'); sh.insertBefore(tbl, sh.querySelector('.docfoot'));
    };
    openTable();
    const addRows = (htmls) => {
      const tmp = document.createElement('tbody');
      const rows = htmls.map((h) => { tmp.innerHTML = h; return tmp.firstElementChild; });
      rows.forEach((r) => tb.appendChild(r));
      if (!fits(sh)) {
        rows.forEach((r) => r.remove());
        if (!tb.children.length) tbl.remove();
        sh = newSheet(false); openTable();
        rows.forEach((r) => tb.appendChild(r));
      }
    };
    let n = 0;
    for (let i = 0; i < items.length; i++) {
      const it = items[i];
      if (it.section) {
        const nxt = items[i + 1];
        const secRow = `<tr><th class="sec" colspan="8">${esc(it.name)}</th></tr>`;
        if (nxt && !nxt.section) { n++; addRows([secRow, boqRowHtml(nxt, n)]); i++; } else addRows([secRow]);
      } else { n++; addRows([boqRowHtml(it, n)]); }
    }
    const block = (html) => {
      const d = document.createElement('div'); d.innerHTML = html;
      const el = d.firstElementChild;
      sh.insertBefore(el, sh.querySelector('.docfoot'));
      if (!fits(sh)) { el.remove(); sh = newSheet(false); sh.insertBefore(el, sh.querySelector('.docfoot')); }
      return el;
    };
    block(`<table class="boqtable"><tfoot><tr><th style="text-align:right">BOQ TOTAL</th><th class="num" id="boqTotal" style="width:14%">₹0</th></tr></tfoot></table>`);
    block(`<div><h3>Package Material Specification – ${esc(KE.form.package)}</h3>${specTable(KE.form.package)}</div>`);
    const notes = (KE.form.boq_data || {}).notes || '';
    block(`<div><h3>Clarifications / Exclusions / Client-supplied Items</h3><textarea id="boqNotes" style="min-height:58px" placeholder="Client-supplied items, exclusions, utility responsibilities, special instructions and approved variations.">${esc(notes)}</textarea>
<p class="small">Final quantities shall be checked against approved drawings and joint site measurements. Brand, grade and thickness are as stated in the approved BOQ. Equivalent substitutions require prior written client approval. GST charges extra, if applicable.</p></div>`);
    block(`<div><h3>Payment Terms</h3>${KE.paymentTable(KE.activeMaster().payments)}</div>`);
    block(`<div class="signature"><div>CLIENT ACCEPTANCE<br><br>Name: <span data-out="client"></span><br><br>Signature: ____________________<br><br>Date: ____________________</div><div>FOR KRYSTON INFRATECH<br><br>Authorised Signatory: ____________________<br><br>Date: ____________________</div></div>`);
    host.innerHTML = '';
    sheets.forEach((s) => host.appendChild(s));
    host.querySelectorAll('[data-boqqty]').forEach((el) => el.addEventListener('input', () => boqChanged(el)));
    host.querySelectorAll('[data-boqloc]').forEach((el) => el.addEventListener('input', () => boqChanged(el)));
    const notesEl = $('boqNotes');
    if (notesEl) notesEl.addEventListener('input', () => { KE.form.boq_data = KE.form.boq_data || {}; KE.form.boq_data.notes = notesEl.value; KE.markDirty(); });
    calcBoq();
  }
  function boqChanged(el) {
    const tr = el.closest('tr'), name = tr.dataset.boq;
    const d = (KE.form.boq_data = KE.form.boq_data || {});
    d.qty = d.qty || {}; d.loc = d.loc || {};
    if (el.hasAttribute('data-boqqty')) { if (el.value === '') delete d.qty[name]; else d.qty[name] = Number(el.value); }
    else d.loc[name] = el.value;
    calcBoq(); KE.markDirty();
  }
  function calcBoq() {
    let sum = 0;
    document.querySelectorAll('#boqDoc tr[data-boq]').forEach((tr) => {
      const q = Number(tr.querySelector('[data-boqqty]').value) || 0, r = Number(tr.dataset.rate) || 0, a = q * r;
      tr.querySelector('[data-boqamt]').textContent = a ? C.inrPlain(a) : '—';
      sum += a;
    });
    const t = $('boqTotal'); if (t) t.textContent = C.inr(sum);
  }

  /* Generic flow layout: blocks [{html, breakBefore}] are placed on A4 sheets; a block that does not fit moves to the next sheet. */
  KE.paginate = function (blocks) {
    let mh = $('measureHost');
    if (!mh) { mh = document.createElement('div'); mh.id = 'measureHost'; mh.style.cssText = 'position:absolute;left:-12000px;top:0;visibility:hidden'; document.body.appendChild(mh); }
    mh.innerHTML = '';
    const sheets = [];
    const fits = (sh) => {
      const kids = [...sh.children].filter((k) => !k.classList.contains('docfoot'));
      const last = kids[kids.length - 1];
      return last.getBoundingClientRect().bottom - sh.getBoundingClientRect().top <= sh.clientHeight - 24 * MM + 1;
    };
    const newSheet = () => {
      const sh = document.createElement('div'); sh.className = 'sheet';
      sh.innerHTML = HEAD() + `<div class="doclinks">${KE.socialLine()}</div><div class="docfoot"></div>`;
      sh._n = 0; mh.appendChild(sh); sheets.push(sh); return sh;
    };
    let sh = newSheet();
    blocks.forEach((b) => {
      if (b.breakBefore && sh._n > 0) {
        // start a new page like the sample, unless the current page is still mostly empty
        const kids = [...sh.children].filter((k) => !k.classList.contains('docfoot'));
        const used = kids[kids.length - 1].getBoundingClientRect().bottom - sh.getBoundingClientRect().top;
        if (used > 110 * MM) sh = newSheet();
      }
      const tmp = document.createElement('div'); tmp.innerHTML = b.html;
      const el = tmp.firstElementChild;
      sh.insertBefore(el, sh.querySelector('.docfoot')); sh._n++;
      if (sh._n > 1 && !fits(sh)) { el.remove(); sh = newSheet(); sh.insertBefore(el, sh.querySelector('.docfoot')); sh._n = 1; }
    });
    return sheets;
  };

  /* ---------------------------------------------------------- company header / footer / page numbers */
  const shortUrl = (u) => String(u).replace(/^https?:\/\//, '').replace(/^www\./, '').replace(/\/$/, '');
  KE.companyHeadHtml = (c) => `<b style="font-size:11px;color:#59143f">${esc(c.name)}</b><br>${esc(c.address)}<br>Contact: ${c.phones.map(esc).join(' | ')}<br>${[c.email ? `<a href="mailto:${esc(c.email)}">${esc(c.email)}</a>` : '', c.website ? `<a href="${esc(/^https?:/.test(c.website) ? c.website : 'https://' + c.website)}">${esc(shortUrl(c.website))}</a>` : ''].filter(Boolean).join(' &nbsp;|&nbsp; ')}${c.tagline ? '<br>' + esc(c.tagline) : ''}`;
  const socialLine = (c) => (c.socials || []).filter((x) => x.url).map((x) => `${esc(x.label)}: <a href="${esc(x.url)}">${esc(shortUrl(x.url))}</a>`).join(' &nbsp;|&nbsp; ');
  KE.socialLine = () => socialLine(KE.activeMaster().company);
  function fillCompany() {
    const c = KE.activeMaster().company;
    document.querySelectorAll('[data-company="head"]').forEach((el) => { el.innerHTML = KE.companyHeadHtml(c); });
    ['estdocDoc', 'quotationDoc', 'workorderDoc', 'boqDoc', 'priceDoc'].forEach((id) => {
      const doc = $(id); if (!doc) return;
      const sheets = [...doc.querySelectorAll('.sheet')];
      sheets.forEach((sh, i) => {
        // social links sit directly under the address block on every page
        let l = sh.querySelector('.doclinks');
        if (!l) { l = document.createElement('div'); l.className = 'doclinks'; const h = sh.querySelector('.dochead'); if (h) h.insertAdjacentElement('afterend', l); }
        l.innerHTML = socialLine(c);
        if (sh.classList.contains('pl')) { const pg = sh.querySelector('.pgno'); if (pg) pg.textContent = i + 1; return; }
        let f = sh.querySelector('.docfoot');
        if (!f) { f = document.createElement('div'); f.className = 'docfoot'; sh.appendChild(f); }
        f.innerHTML = `<div class="fl1"><span>${esc(c.name)} | ${esc(c.tagline)} | Contact: ${c.phones.map(esc).join(', ')}${c.gstin ? ' | GSTIN: ' + esc(c.gstin) : ''}</span><span>Page ${i + 1} of ${sheets.length}</span></div>`;
      });
    });
    const co = $('topCompany');
    if (co) co.innerHTML = `<b>${esc(c.name)}</b><br>${esc(c.address)}<br>Contact: ${c.phones.map(esc).join(' | ')}<br>${socialLine(c)}`;
  }

  /* ---------------------------------------------------------- edit permissions */
  function applyEditRules() {
    const adminEdit = isAdmin() && !locked();
    document.querySelectorAll('.document [contenteditable]').forEach((el) => el.setAttribute('contenteditable', adminEdit ? 'true' : 'false'));
    document.querySelectorAll('.document [data-master]:not([readonly]), .document [data-boqqty], .document [data-boqloc], #boqNotes').forEach((el) => { el.readOnly = !!locked(); });
  }

  /* ---------------------------------------------------------- orchestration */
  KE.renderAll = function () {
    if (!KE.form || !KE.templatesReady) return;
    computeBind();
    renderEstimate(); renderQuote(); renderWO(); renderPriceList(); renderBOQ();
    fillCompany(); KE.refreshBindings(); applyEditRules();
    if (KE.renderEstimatorUI) KE.renderEstimatorUI();
  };
  KE.collectDocField = function (el) {
    KE.bind[el.dataset.master] = el.value;
    document.querySelectorAll('[data-master="' + el.dataset.master + '"],[data-out="' + el.dataset.master + '"]').forEach((o) => {
      if (o === el) return;
      if (o.tagName === 'INPUT') o.value = el.value; else o.textContent = el.value;
    });
  };

  /* ---------------------------------------------------------- printing */
  KE.preparePrint = function () {
    document.querySelectorAll('.document input:not([type=checkbox]), .document textarea').forEach((el) => {
      const s = document.createElement('span'); s.className = 'printval' + (el.classList.contains('fill') ? ' fill' : ''); s.textContent = el.value;
      el.insertAdjacentElement('afterend', s);
    });
    const visible = [...document.querySelectorAll('.tab')].filter((t) => getComputedStyle(t).display !== 'none' || t.classList.contains('review-target'));
    document.querySelectorAll('.sheet.lastprint').forEach((s) => s.classList.remove('lastprint'));
    const order = ['estdoc', 'quotation', 'workorder', 'boq', 'pricelist'];
    const targets = document.body.className.match(/print-(\w+)/);
    let ids = targets ? (targets[1] === 'all' ? ['quotation', 'workorder', 'boq'] : [targets[1] === 'estimate' ? 'estdoc' : targets[1]]) : [];
    const lastId = order.filter((o) => ids.includes(o)).pop();
    if (lastId) { const sheets = $(lastId).querySelectorAll('.sheet'); if (sheets.length) sheets[sheets.length - 1].classList.add('lastprint'); }
    return visible;
  };
  KE.cleanupPrint = function () {
    document.querySelectorAll('.printval').forEach((s) => s.remove());
    document.querySelectorAll('.sheet.lastprint').forEach((s) => s.classList.remove('lastprint'));
  };

  KE.loadTemplates = async function () {
    const map = { estdocDoc: 'estimate' };
    await Promise.all(Object.entries(map).map(async ([id, name]) => {
      const html = window.__TPL__[name];
      $(id).innerHTML = html;
    }));
    KE.templatesReady = true;
    document.querySelectorAll('.document').forEach((doc) => {
      doc.addEventListener('input', (e) => { if (e.target.dataset && e.target.dataset.master) KE.collectDocField(e.target); });
    });
  };
})();
</script>
<script>/*
 * Price List (8 A4 pages) – same layout, text and illustrations as the approved Kryston price list PDF.
 * Every rate, material row and payment stage is read from the admin-controlled master data,
 * so changing a rate in Admin changes this document, the quotation and the estimate together.
 * Images live in public/assets/pricelist/.
 */
window.KE = window.KE || {};
(function () {
  const C = KCalc, esc = (s) => KE.esc(s), IMG = '/assets/pricelist/';
  const rs = (n) => '₹' + C.inrPlain(n);
  const HEAD = '<div class="dochead"><img class="doclogo" src="/images/asset-ae5f6c189b.jpg" alt="Kryston Infratech"><div class="doccontact" data-company="head"></div></div>';
  const FOOT = '<div class="plshape"></div><div class="plfoot"><span>KRYSTON INFRATECH &nbsp;|&nbsp; CONSTRUCTION PRICE LIST &amp; WORK SCOPE &nbsp;|&nbsp; Page <b class="pgno"></b></span></div>';
  const sheet = (body) => `<div class="sheet pl">${HEAD}${body}${FOOT}</div>`;
  const h2 = (t, sub) => `<div class="plh2">${t}${sub ? `<small>${sub}</small>` : ''}</div>`;
  const h3 = (t) => `<div class="plh3">${t}</div>`;
  const img = (n, cls) => `<img class="${cls || ''}" src="${window.__PLI__[n]}" alt="">`;

  /* ---- horizontal bar chart (replaces the picture of the chart in the PDF so it follows live rates) ---- */
  function chart(title, legend, max, step, rows) {
    const ticks = [];
    for (let v = 0; v <= max; v += step) ticks.push(v);
    const pct = (v) => (v / max * 100).toFixed(2) + '%';
    return `<div class="plchart"><div class="chead"><b>${title}</b><span>${legend || ''}</span></div>
      <div class="cbody"><div class="cgrid">${ticks.map((t) => `<i style="left:${pct(t)}"></i>`).join('')}</div>
      ${rows.map((r) => r.pill
        ? `<div class="crow pill"><div class="clab"></div><div class="cbars"><div class="cpill" style="width:${pct(r.pill)}">${r.text}</div></div></div>`
        : `<div class="crow"><div class="clab" style="color:${r.color}">${r.label}</div><div class="cbars">${r.bars.map((b) => `<div class="cbar" style="width:${pct(b.v)};background:${b.color}"><em style="color:${b.color}">${b.text}</em></div>`).join('')}</div></div>`).join('')}
      </div><div class="caxis">${ticks.map((t) => `<span style="left:${pct(t)}">₹${C.inrPlain(t)}</span>`).join('')}</div></div>`;
  }

  const SPEC_IMG = { 'cement': 'cement', 'tmt': 'tmt', 'tmt steel': 'tmt', 'bricks / blocks': 'civil', 'sand / aggregate': 'sand', 'flooring': 'flooring', 'doors / windows': 'doors',
    'kitchen counter': 'kitchen', 'plumbing': 'plumbing', 'sanitary': 'sanitary', 'electrical': 'electrical', 'paint': 'paint' };

  KE.buildPriceList = function (m) {
    const R = m.rates, pilingOpt = C.findExtra(m.extras, 'piling');
    const pilingRate = pilingOpt ? C.num(pilingOpt.option.rate) : 0;
    const fin = (pk) => C.finishingRate(R, pk), pkgRate = (pk) => C.packageRate(R, pk);
    const plus = (pk) => (pk === 'Luxury' ? '+' : '');
    const sum = R.structureRate + R.civilRate;
    const card = (pk, label, cls, imgName, note, star) => `<div class="plcard ${cls}"><div class="hd">${label}${star ? '<small>★ RECOMMENDED ★</small>' : ''}</div>${img(imgName)}
      <div class="bd"><div class="price single">${rs(pkgRate(pk))}${plus(pk)}<small> / sq.ft.</small></div>
      <div class="nt">NOTES</div><div class="ntx">${note}</div></div></div>`;
    const max1 = Math.max(2500, Math.ceil(Math.max(...C.PACKAGES.map(pkgRate)) / 500) * 500);
    const bar = (pk, c1) => ({ label: pk === 'Deluxe (Premium)' ? 'DELUXE' : pk.toUpperCase(), color: c1, bars: [{ v: pkgRate(pk), color: c1, text: rs(pkgRate(pk)) + plus(pk) }] });
    const spec = (name) => (m.specs.find((r) => r[0].toLowerCase() === name) || [name, '', '', '']);
    const specImg = (cat) => { const k = SPEC_IMG[String(cat).toLowerCase()]; return k ? img(k, 'thumb') : ''; };

    /* stacked "rate build-up" chart: structure + civil + finishing for every package */
    const stackMax = max1;
    const stacked = `<div class="plchart"><div class="chead"><b>Rate build-up (₹ per sq.ft.)</b><span><u style="background:#870078"></u>Structure <u style="background:#a56ca0"></u>Civil work <u style="background:#5c1342"></u>Finishing</span></div>
      <div class="cbody"><div class="cgrid">${[0, 500, 1000, 1500, 2000, 2500].filter((t) => t <= stackMax).map((t) => `<i style="left:${(t / stackMax * 100).toFixed(2)}%"></i>`).join('')}</div>
      ${C.PACKAGES.map((pk) => { const seg = [[R.structureRate, '#870078'], [R.civilRate, '#a56ca0'], [fin(pk), '#5c1342']]; return `<div class="crow tall"><div class="clab" style="color:${pk === 'Deluxe (Premium)' ? '#870078' : pk === 'Luxury' ? '#5c1342' : '#a56ca0'}">${pk === 'Deluxe (Premium)' ? 'DELUXE' : pk.toUpperCase()}</div><div class="cbars"><div class="cstack">${seg.map(([v, col]) => `<div style="width:${(v / stackMax * 100).toFixed(2)}%;background:${col}">${rs(v)}</div>`).join('')}<em>${rs(pkgRate(pk))}${plus(pk)}</em></div></div></div>`; }).join('')}
      </div><div class="caxis">${[0, 500, 1000, 1500, 2000, 2500].filter((t) => t <= stackMax).map((t) => `<span style="left:${(t / stackMax * 100).toFixed(2)}%">₹${C.inrPlain(t)}</span>`).join('')}</div>
      <div class="cfoot">Foundation Works ${rs(pilingRate)} / sq.ft. is a separate item (same in all three categories).</div></div>`;

    const finCard = (pk, label, tag, cls, star) => { const i = C.PACKAGES.indexOf(pk) + 1; const s = (n) => esc(spec(n)[i]);
      return `<div class="plcard ${cls}"><div class="hd">${label}<small>${star ? '★ RECOMMENDED ★' : tag}</small></div>${img('finishing')}
        <div class="bd"><div class="lbl up">FINISHING RATE</div><div class="price">${rs(fin(pk))}<small> / sq.ft.</small></div></div>
        <div class="fl"><p><b>Flooring:</b> ${s('flooring')}</p><p><b>Doors / Windows:</b> ${s('doors / windows')}</p><p><b>Kitchen counter:</b> ${s('kitchen counter')}</p><p><b>Paint:</b> ${s('paint')}</p></div></div>`; };

    const p1 = sheet(`<div class="plbanner"><h1>CONSTRUCTION PACKAGE<br>PRICE LIST &amp; WORK SCOPE</h1><p class="sub">Indicative construction rates for residential projects in Bihar</p><p class="tag">Clear package pricing • Defined work scope • Site-specific quotation</p></div>
      <div class="plnote"><p>This brochure is a preliminary rate guide. Final pricing depends on site conditions, floor configuration, approved drawings, measured area and the final work order.</p><p>Rates and inclusions must be confirmed in the project-specific quotation and Bill of Quantities (BOQ) before work begins.</p></div>
      ${h2('01. CONSTRUCTION PACKAGE RATES', 'Indicative sale rates per square foot (sq.ft.)')}
      <div class="plcards">${card('Standard', 'STANDARD', 'c1', 'house-standard', 'Indicative rate; inclusions/specifications to be confirmed in BOQ.')}${card('Deluxe (Premium)', 'DELUXE (PREMIUM)', 'c2', 'house-deluxe', 'Premium selections as per approved BOQ.', true)}${card('Luxury', 'LUXURY', 'c3', 'house-luxury', 'Starting rate; depends on design and selected materials.')}</div>
      ${h3('Rate comparison at a glance')}
      ${chart('Indicative sale rate (₹ per sq.ft.)', '', max1, 500, [bar('Standard', '#a56ca0'), bar('Deluxe (Premium)', '#870078'), bar('Luxury', '#5c1342')])}
      ${h2('Rate application')}<ul class="plbul"><li>These are client-facing sale rates, not internal construction cost rates.</li></ul>`);

    const p2 = sheet(`<ul class="plbul first"><li>Final chargeable area and measurement method must be stated in the project quotation/work order.</li><li>Luxury starts at ${rs(pkgRate('Luxury'))}+ per sq.ft.; custom designs and premium specifications may increase the final rate.</li></ul>
      ${h2('Package positioning')}
      <div class="plpos"><div class="c1"><b>Standard</b>Value-focused specifications and finishes as defined in the approved BOQ.</div><div class="c2"><b>Deluxe (Premium)</b>Upgraded materials, finishes and fittings as defined in the approved BOQ.</div><div class="c3"><b>Luxury</b>Higher-end/custom specifications as defined in the approved BOQ.</div></div>
      <div class="plimp"><b>Important:</b> exact brand, grade, thickness, fittings, allowances, exclusions and quantities must be finalised in the approved BOQ/work order.</div>
      ${h2('02. WORK COMPONENTS &amp; REFERENCE RATES')}
      <p class="plp">Use these reference rates for separate costing/quotation. Do not add them on top of a full-package rate unless the quotation clearly states that the relevant work is excluded from the package. Structure, civil work and Foundation Works rates are the same in all three categories; only the finishing rate changes.</p>
      <div class="plwide"><div class="plw"><div class="im">${img('structure')}</div><div><small>SAME FOR ALL THREE CATEGORIES</small><div class="t">Structure <b>${rs(R.structureRate)}</b><i> / sq.ft.</i></div><p>Structural framework from foundation/piling stage through roof slab casting, subject to approved drawings and agreed scope.</p></div></div>
      <div class="plw"><div class="im">${img('civil')}</div><div><small>SAME FOR ALL THREE CATEGORIES</small><div class="t">Civil work <b>${rs(R.civilRate)}</b><i> / sq.ft.</i></div><p>Brick masonry and plaster only, as stated in the current costing model. Additional civil items must be listed separately.</p></div></div></div>
      <div class="plcards fin">${finCard('Standard', 'STANDARD', 'VALUE-FOCUSED', 'c1')}${finCard('Deluxe (Premium)', 'DELUXE (PREMIUM)', '', 'c2', true)}${finCard('Luxury', 'LUXURY', 'HIGH-END / CUSTOM', 'c3 dark')}</div>
      <div class="plwide one"><div class="plw gold"><div class="im">${img('piling')}</div><div><small>SEPARATE ITEM — SAME FOR ALL THREE CATEGORIES</small><div class="t">Foundation Works</div><p>Charged separately when applicable/selected, so it is not included in the Standard, Deluxe or Luxury totals above. Confirm area and piling design with the project engineer.</p></div><div class="pr"><b>${rs(pilingRate)}</b><span>per sq.ft.</span></div></div></div>
      <div class="plimp"><b>Finishing:</b> reference finishing rate used in the estimator. Items listed in each card are indicative; exact brands, grades and inclusions must be stated in the approved BOQ. Package totals are shown in Section 01.</div>`);

    const p3 = sheet(`${h3('Reference rates at a glance')}${stacked}
      ${h2('Quotation clarity checklist')}
      <table class="pltable chk"><tbody><tr><td><b>Area</b></td><td>Show floor-wise area and the total area used for each work component.</td></tr>
      <tr><td><b>Structure + civil</b></td><td>Combined reference rate: ${rs(R.structureRate)} + ${rs(R.civilRate)} = ${rs(sum)} per sq.ft., before any separately listed items. This is the same in all three categories.</td></tr>
      <tr><td><b>Finishing</b></td><td>Show the agreed rate and quantity. If the client-facing quotation should show only the rate without extending the amount, state this clearly. Finishing reference rates: Standard ${rs(fin('Standard'))}, Deluxe ${rs(fin('Deluxe (Premium)'))}, Luxury ${rs(fin('Luxury'))} per sq.ft.</td></tr>
      <tr><td><b>Piling</b></td><td>Show as a separate line item when selected; do not silently include it in another rate.</td></tr></tbody></table>
      <div class="plimp"><b>Engineering note:</b> structural design, foundation depth, reinforcement and concrete quantities are project-specific. This rate list is not a substitute for approved structural drawings.</div>
      ${h2('03. SCOPE &amp; MATERIAL SPECIFICATION')}<p class="plp">Use the project BOQ to confirm exact brands, grades, thicknesses and quantities before signing the work order.</p>`);

    const scope = [['structure', 'Foundation / structure', 'Foundation type/design basis, steel grade/brand, cement brand/type, concrete grade, aggregate, shuttering, slab/beam/column scope and structural drawings.'],
      ['civil', 'Masonry &amp; plaster', 'Brick/block type and size, mortar mix, internal/external plaster thickness, surface preparation and curing.'],
      ['waterproofing', 'Waterproofing', 'Locations, product/system, treatment layers and testing method.'],
      ['electrical', 'Electrical', 'Wire brand/gauge, conduit, switch/socket series, DB/MCB, earthing, point count and light/fan provisions.'],
      ['plumbing', 'Plumbing', 'Pipe brand/class, hot/cold lines, drainage, sanitaryware/CP fittings, point count, tank/pump scope and testing.'],
      ['doors', 'Doors &amp; windows', 'Frame/shutter material, thickness, finish, hardware, glass type/thickness and opening sizes.'],
      ['flooring', 'Flooring &amp; wall tiles', 'Tile material/size, price allowance per sq.ft., skirting, adhesive/grout and installation scope.'],
      ['paint', 'Paint &amp; finish', 'Putty/primer/paint brand and range, number of coats, internal/external finish and surface preparation.']];
    const p4 = sheet(`<table class="pltable scope"><thead><tr><th style="width:21%"></th><th style="width:19%">Work area</th><th>Items to specify in the project BOQ</th></tr></thead><tbody>${scope.map((r) => `<tr><td class="im">${img(r[0])}</td><td><b>${r[1]}</b></td><td>${r[2]}</td></tr>`).join('')}</tbody></table>
      <div class="plimp"><b>Do not promise</b> a particular brand, grade or thickness unless it is written in the approved BOQ. Equivalent substitutions should be approved by the client in writing.</div>`);

    const p5 = sheet(`${h2('MATERIAL CATEGORY', 'Brand and material reference — Standard vs Deluxe/Premium vs Luxury.')}
      <table class="pltable mat"><thead><tr><th style="width:15%"></th><th style="width:14%">Category</th><th class="s1">Standard</th><th class="s2">Deluxe/Premium</th><th class="s3">Luxury</th></tr></thead>
      <tbody>${m.specs.map((r) => `<tr><td class="im">${specImg(r[0])}</td><td><b>${esc(r[0])}</b></td><td>${esc(r[1])}</td><td>${esc(r[2])}</td><td>${esc(r[3])}</td></tr>`).join('')}</tbody></table>`);

    const cmp = [['01', 'FLOORING', 'flooring', ['floor-standard', 'flooring', 'floor-luxury']], ['02', 'DOORS / WINDOWS', 'doors / windows', ['doors-standard', 'doors', 'doors-luxury']],
      ['03', 'KITCHEN COUNTER', 'kitchen counter', ['kitchen-standard', 'kitchen', 'kitchen-luxury']], ['04', 'SANITARY', 'sanitary', ['sanitary-standard', 'sanitary', 'sanitary-luxury']]];
    const p6 = sheet(`${h3('See the difference — visual comparison')}${cmp.map(([no, t, key, ims]) => { const s = spec(key); return `<div class="plcmp"><div class="ch"><i>${no}</i> ${t}</div><div class="cr">${[['STANDARD', 1], ['DELUXE / PREMIUM', 2], ['LUXURY', 3]].map(([l, i], k) => `<div class="c${k + 1}">${img(ims[k])}<div class="cap"><small>${l}</small><b>${esc(s[i])}</b></div></div>`).join('')}</div></div>`; }).join('')}`);

    const flow = [['01', 'Site review', 'Confirm site condition, access, soil/foundation requirements and proposed floors.'], ['02', 'Area statement', 'Prepare floor-wise area statement and clearly identify the chargeable area.'],
      ['03', 'Package &amp; BOQ', 'Select Standard, Deluxe (Premium) or Luxury; document material grades, allowances, inclusions and exclusions.'], ['04', 'Final quotation', 'List package amount, separately chargeable work, GST note and payment milestones.'],
      ['05', 'Work order', 'Obtain client approval of drawings, BOQ, rate and schedule before starting.']];
    const sep = [['Design, drawings and statutory approvals', 'State what is included, deliverables and approval responsibility.'], ['Soil testing / unusual foundation / retaining wall / dewatering', 'Site-dependent; quote separately if outside the approved scope.'],
      ['Boundary wall, gate, paving, landscaping, borewell, septic tank, external development', 'List separately unless expressly included in the BOQ.'], ['Modular kitchen, wardrobes, loose furniture, decorative lights, AC, appliances, solar/lift', 'Include only if specifically listed with quantity/specification; otherwise quote separately.'],
      ['Utility connections and government fees', 'State responsibility and inclusion/exclusion in the project quotation.']];
    const pay = m.payments;
    const p7 = sheet(`${h2('04. PROJECT PROCESS &amp; TERMS')}${h3('Recommended quotation workflow')}
      <div class="plflow">${flow.map((f) => `<div><i>${f[0]}</i><b>${f[1]}</b><span>${f[2]}</span></div>`).join('')}</div>
      ${h3('Items to confirm / quote separately if not included')}
      <table class="pltable sep"><thead><tr><th style="width:52%">Item</th><th>Quotation treatment</th></tr></thead><tbody>${sep.map((r) => `<tr><td><b>${r[0]}</b></td><td>${r[1]}</td></tr>`).join('')}</tbody></table>
      ${h3('Payment terms')}
      <div class="plpay">${pay.map((p, i) => `<div>${i < 6 ? img('pay' + (i + 1)) : ''}<span><i>${String(i + 1).padStart(2, '0')}</i> <b>${p[1]}%</b></span><small>${esc(p[0])}</small></div>`).join('')}</div>
      ${KE.paymentTable(pay)}
      <p class="plfn">Exact milestone definitions and due dates should be recorded in the signed quotation/work order.</p>
      <div class="plimp"><b>GST:</b> GST will be charged extra, as applicable under prevailing Government of India GST laws and rates. GST amount is not included in displayed rates/totals.</div>
      <div class="plclose"><b>Final scope and price are governed by the signed quotation and approved BOQ.</b><span>KRYSTON INFRATECH &nbsp;•&nbsp; Design &nbsp;•&nbsp; Develop &nbsp;•&nbsp; Deliver</span></div>`);

    return [p1, p2, p3, p4, p5, p6, p7].join('');
  };
})();
</script>
<script>/*
 * Construction Work Quotation – wording, section order and page flow follow the approved Mukesh ji quotation.
 * Only the client's details and the calculation (area, floors, package, piling, septic tank) change.
 * Rates, material specifications and payment terms come from the admin-controlled master data.
 * Pages are filled automatically (blocks are moved to the next page when they do not fit); sections 4 and 6
 * start on a new page, exactly like the sample.
 */
window.KE = window.KE || {};
(function () {
  const C = KCalc, esc = (s) => KE.esc(s);
  const MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  KE.fmtDateLong = (iso) => { const m = String(iso || '').match(/^(\d{4})-(\d{2})-(\d{2})/); return m ? `${m[3]}-${MON[+m[2] - 1]}-${m[1]}` : String(iso || ''); };
  const ord = (n) => n + (n % 100 >= 11 && n % 100 <= 13 ? 'th' : ['th', 'st', 'nd', 'rd'][n % 10 > 3 ? 0 : n % 10]);
  const rs = (n) => '₹' + C.inrPlain(n);
  const sqft = (n) => C.inrPlain(n) + ' sq.ft.';
  const p = (html) => `<p contenteditable="true">${html}</p>`;

  /** "G+4" -> 4 ; anything else -> null */
  const futureFloors = (txt) => { const m = String(txt || '').match(/G\s*\+\s*(\d+)/i); return m ? +m[1] : null; };

  /** Everything both the quotation and the agreement need to word themselves. */
  KE.docCtx = function () {
    const m = KE.activeMaster(), f = KE.form, c = KE.calc, R = m.rates, pkg = f.package;
    const levels = c.levels, ground = levels === 1;
    const futureN = futureFloors(f.future_plan);
    const hasFuture = futureN !== null && futureN >= levels;
    const futureLabel = hasFuture ? (futureN === levels ? `Future Floor (${ord(levels)})` : `Future Floors (${ord(levels)} to ${ord(futureN)})`) : (f.future_plan ? 'Future Floors' : '');
    const col = Math.max(1, C.PACKAGES.indexOf(pkg) + 1);
    // named extras (their rates live in the Extras master; the wording below reads them from here)
    const rateOf = (id) => { const e = C.findExtra(m.extras, id); return e ? C.num(e.option.rate) : 0; };
    const ex = c.extrasById;
    const pil = ex.piling || null, sep = ex.septic_5000 || null;
    const fnd = c.extras.find((l) => /^fnd_/.test(l.optionId)) || null;
    const bnd = c.extras.find((l) => /^boundary_/.test(l.optionId)) || null;
    const others = c.extras.filter((l) => l !== pil && l !== sep && l !== fnd && l !== bnd);
    const R2 = { ...m.rates, finishingRate: C.finishingRate(m.rates, pkg), pilingRate: rateOf('piling'), septicTankRate: rateOf('septic_5000'), boundaryWallRate: bnd ? bnd.rate : rateOf('boundary_10') };
    const specRow = (name) => (m.specs.find((r) => r[0].toLowerCase() === name) || [name, '', '', ''])[col] || '';
    return { m, f, c, R: R2, pkg, levels, ground, futureN, hasFuture, futureLabel, specRow, byPkg: c.byPackage, custom: f.config.mode === 'custom',
      built: ground ? 'Ground Floor Only' : c.configText, rate: (n) => `${rs(n)}/sq.ft.`, pilingOn: !!pil, septicOn: !!sep, pil, sep, fnd, bnd, others, rateOf };
  };
  KE.rs = rs; KE.sqft = sqft; KE.ord = ord; KE.p = p;

  /** Section "1. Floor-wise Area Statement" table (area, status and – in Floor-wise mode – Structure/Civil/Finishing amounts). */
  KE.floorStatement = function (x) {
    const { c, byPkg, futureLabel } = x;
    let head, rows = [], foot = '';
    {
      head = ['Floor', 'Covered Area', 'Status'].concat(byPkg ? ['Amount (₹)'] : ['Structure (₹)', 'Civil (₹)', 'Finishing (₹)']);
      rows = c.floors.map((fl) => fl.area
        ? `<tr><td>${fl.name}</td><td>${sqft(fl.area)}</td><td>Proposed now</td>${byPkg ? `<td class="num">${C.inrPlain(fl.amount)}</td>` : ['structure', 'civil', 'finishing'].map((k, i) => `<td class="num">${fl[['st', 'ci', 'fi'][i]] ? C.inrPlain(fl[k]) : '—'}</td>`).join('')}</tr>`
        : `<tr><td>${fl.name}</td><td>Not included</td><td>Separate quotation</td>${head.slice(3).map(() => '<td class="num">—</td>').join('')}</tr>`);
      const sum = (k) => c.floors.reduce((t, fl) => t + (fl[k] || 0), 0);
      foot = `<tfoot><tr><td>TOTAL</td><td>${sqft(c.area)}</td><td></td>${byPkg ? `<td class="num">${C.inrPlain(c.construction)}</td>` : ['structure', 'civil', 'finishing'].map((k) => `<td class="num">${C.inrPlain(sum(k))}</td>`).join('')}</tr></tfoot>`;
    }
    if (futureLabel) rows.push(`<tr><td>${futureLabel}</td><td>Not included</td><td>Separate quotation</td>${head.slice(3).map(() => '<td></td>').join('')}</tr>`);
    return `<table class="floortable"><thead><tr>${head.map((h, i) => `<th class="${i > 2 ? 'num' : ''}">${h}</th>`).join('')}</tr></thead><tbody>${rows.join('')}</tbody>${foot}</table>`;
  };

  KE.renderQuotation = function () {
    const x = KE.docCtx();
    const { m, f, c, R, pkg, levels, ground, futureN, hasFuture, futureLabel, specRow, built, rate, pilingOn, septicOn, byPkg, pil, sep, fnd, bnd, others } = x;
    const pkgUp = pkg.toUpperCase();
    const finName = `${pkg} Finishing Work`;
    const scopeRate = (n) => (byPkg ? '' : ` – ${rate(n)}`);
    const blocks = [];
    const add = (html, breakBefore) => blocks.push({ html: `<div>${html}</div>`, breakBefore: !!breakBefore });

    /* ---- page 1 ---- */
    const row = (a, b, c2, d) => `<tr><td>${a}</td><td>${b}</td><td>${c2}</td><td>${d}</td></tr>`;
    add(`<div class="doctitle">Construction Work Quotation</div>
      <table class="meta">
        ${row('Estimate No.', esc(f.quotation_no || '(assigned on save)'), 'Date', esc(KE.fmtDateLong(f.quote_date)))}
        ${row('Client', esc(f.client_name), 'Mobile', esc(f.client_mobile))}
        ${f.client_address ? `<tr><td>Client Address</td><td colspan="3">${esc(f.client_address)}</td></tr>` : ''}
        ${row('Project', esc(f.project_type), 'Location', esc(f.site))}
        ${row('Current Construction', esc(built), 'Future Plan', esc(f.future_plan ? f.future_plan + ' (subject to design)' : '—'))}
        ${row('Covered Area', sqft(c.area), 'Package', esc(pkg))}
        ${f.requirement ? `<tr><td>Client Requirement</td><td colspan="3">${esc(f.requirement).replace(/\n/g, '<br>')}</td></tr>` : ''}
      </table>`);

    add(`<h3>1. Floor-wise Area Statement</h3>${KE.floorStatement(x)}`);

    // 2. floor-wise price summary
    let sn = 1;
    const floorBlocks = (c.floors || []).map((fl) => {
      const subRows = [];
      if (fl.structure === null) {
        subRows.push(`<tr><td>${sn++}</td><td>${esc(c.package || 'Standard')} Full Package (Structure + Civil + Finishing)</td><td>${sqft(fl.area)}</td><td>${C.inrPlain(R.packageRate)}/sq.ft.</td><td class="num">${C.inrPlain(fl.amount)}</td></tr>`);
      } else {
        if (fl.structure > 0) subRows.push(`<tr><td>${sn++}</td><td>Structure Work</td><td>${sqft(fl.area)}</td><td>${C.inrPlain(R.structureRate)}/sq.ft.</td><td class="num">${C.inrPlain(fl.structure)}</td></tr>`);
        if (fl.civil > 0) subRows.push(`<tr><td>${sn++}</td><td>Civil Work</td><td>${sqft(fl.area)}</td><td>${C.inrPlain(R.civilRate)}/sq.ft.</td><td class="num">${C.inrPlain(fl.civil)}</td></tr>`);
        if (fl.finishing > 0) subRows.push(`<tr><td>${sn++}</td><td>${esc(finName)}</td><td>${sqft(fl.area)}</td><td>${C.inrPlain(R.finishingRate)}/sq.ft.</td><td class="num">${C.inrPlain(fl.finishing)}</td></tr>`);
      }
      return `<tr style="background:#edf2f6;font-weight:bold;color:var(--navy)"><td colspan="4">${esc(fl.name)} (${sqft(fl.area)})</td><td class="num">${C.inrPlain(fl.amount)}</td></tr>` + subRows.join('');
    }).join('');
    const extraHeads = c.heads.filter((h) => h.qtyText);
    const extraBlock = extraHeads.length
      ? `<tr style="background:#edf2f6;font-weight:bold;color:var(--navy)"><td colspan="4">Foundation &amp; Additional Works</td><td class="num">${C.inrPlain(c.extrasTotal)}</td></tr>` +
        extraHeads.map((h) => `<tr><td>${sn++}</td><td>${esc(h.name)}</td><td>${esc(h.qtyText)}</td><td>${esc(h.rateText || '')}</td><td class="num">${C.inrPlain(h.amount)}</td></tr>`).join('')
      : '';
    add(`<h3>2. Floor-Wise Price Summary – ${ground ? 'Ground Floor Only' : c.configText}</h3>
      <table><thead><tr><th>S.No.</th><th>Work Head</th><th>Area / Qty.</th><th>Rate</th><th class="num">Amount (₹)</th></tr></thead><tbody>${floorBlocks}${extraBlock}</tbody>
      <tfoot><tr><th colspan="4" style="background:var(--navy)!important;color:#fff!important">TOTAL QUOTATION VALUE</th><th class="num" style="background:var(--navy)!important;color:#fff!important">${C.inrPlain(c.total)}</th></tr></tfoot></table>
      <p class="small">Amount in words: ${C.amountWords(c.total)}.<br>GST extra applicable. GST is not included in the above quotation value.</p>
      <p class="small">Boundary Wall (additional): ${rate(R.boundaryWallRate)} 10-inch-thick, 5-ft-high brick masonry wall including ordinary foundation, RCC columns, RCC tie beam, coping and cement plaster on both sides. Measurement will be on one face only: running length × 5-ft height. Boundary wall cost is excluded from the main quotation total.</p>`);

    // 3. detailed scope
    const slab = ground ? 'ground-floor slab' : 'floor slabs';
    const limited = ground ? 'Limited to Ground Floor scope and approved BOQ.' : `Limited to the floors quoted (${c.configText}) and approved BOQ.`;
    add(`<h3>3. Detailed Work Scope</h3>${p(`<b>A. Structure Work${scopeRate(R.structureRate)}</b> Setting out as per approved structural drawings; excavation and foundation-related work included in approved structural BOQ; PCC/footings, columns, beams, plinth beam, ${slab} and staircase RCC work as per approved drawings; reinforcement, shuttering, concreting, vibration and curing. ${limited}`)}`);
    add(p(`<b>B. Civil Work${scopeRate(R.civilRate)}</b> Brick/block masonry for internal and external walls as per approved plan; internal/external plastering included in BOQ; door/window openings, lintel/sill masonry and routine making-good. Limited to masonry and plaster unless separately listed in signed BOQ.`));
    add(p(`<b>C. ${finName}${scopeRate(R.finishingRate)}</b> Flooring (${esc(specRow('flooring'))}), putty and paint (${esc(specRow('paint'))}); electrical and plumbing installation; doors/windows (${esc(specRow('doors / windows'))}), kitchen counter (${esc(specRow('kitchen counter'))}), sanitary and electrical makes as per material schedule and approved BOQ.`));

    /* ---- page 2 ---- */
    const pilingTxt = 'Pile type, number, diameter, depth, reinforcement, pile cap and testing shall follow geotechnical report and approved structural/piling drawings. Final quantities and variations shall be measured and approved through BOQ before execution.';
    const dPara = fnd
      ? p(`<b>D. ${esc(fnd.option)} – ${rate(fnd.rate)}</b> ${sqft(fnd.qty)} × ${rs(fnd.rate)} = ${rs(fnd.amount)}. Additional foundation depth, reinforcement and members required for the intended building height, subject to structural design and soil investigation. Final quantities and variations shall be measured and approved through BOQ before execution.`)
      : pilingOn
        ? p(`<b>D. Foundation Works – Ground Floor Only – ${rate(R.pilingRate)}</b> ${sqft(pil.qty)} × ${rs(R.pilingRate)} = ${rs(pil.amount)}. ${pilingTxt}`)
        : p(`<b>D. Foundation Works – Ground Floor Only (optional) – ${rate(R.pilingRate)}</b> Not included in the quotation total. If required, it is calculated on Ground Floor area only. ${pilingTxt}`);
    add(`<h3>4. Additional Works – Rates &amp; Specifications</h3>${dPara}`, true);
    add(p(`<b>E. RCC Septic Tank – Approx. 5,000 Litre with Soak Pit – ${rs(R.septicTankRate)} (Provisional)${septicOn ? '' : ' – optional'}.</b> ${septicOn ? '' : 'Not included in the quotation total unless selected. '}Provisional lump-sum allowance for one standard RCC/brick-masonry septic tank including excavation in normal soil, PCC bed, tank masonry/RCC components, partition, cover slab/access opening, inlet/outlet connections near tank, internal waterproof plaster/finish, vent pipe and one standard soak pit. Final capacity/design subject to users, soil percolation and approved plumbing design. Rock excavation, dewatering, long external sewer lines, pumping and difficult soil excluded unless approved separately.`));
    const thick = bnd ? ((bnd.option.match(/(\d+)-inch/) || [])[1] || '10') : '10';
    add(p(`<b>F. Boundary Wall – ${rate(R.boundaryWallRate)} (${thick}-inch thickness, 5-ft height)${bnd ? '' : ' – optional'}.</b> ${bnd ? `${sqft(bnd.qty)} × ${rs(bnd.rate)} = ${rs(bnd.amount)}. ` : 'Not included in the quotation total unless selected. '}Construction of ${thick}-inch-thick brick masonry boundary wall with finished height of 5 ft, including ordinary foundation, RCC columns at suitable spacing, RCC tie beam, coping and cement plaster on both sides. Measurement is based on single-face wall area: actual running length × 5 ft height. Plaster on both sides is included and will not be counted twice. Equivalent rate at 5-ft height: ${rs(R.boundaryWallRate * 5)} per running ft. Gate, MS grill, barbed wire, retaining-wall design, special elevation finish, unusually deep foundation and major level differences are excluded and charged separately after approval.`)
      + (bnd ? '' : `<p class="small">Illustration: 100 running ft × 5 ft = 500 sq.ft. × ${rs(R.boundaryWallRate)} = ${rs(R.boundaryWallRate * 500)}. Illustrative only; actual amount depends on joint site measurement. Not included in main quotation total.</p>`));
    others.forEach((l, i) => add(p(`<b>${String.fromCharCode(71 + i)}. ${esc(l.name)} – ${l.basis === 'job' ? 'Lump sum' : rate(l.rate).replace('/sq.ft.', '/' + String(l.unit || 'unit').replace(/^per\s+/i, ''))}</b> ${l.basis === 'job' ? `${l.qty} job × ${rs(l.rate)} = ${rs(l.amount)}` : `${l.qty.toLocaleString('en-IN')} ${esc(l.unit || '')} × ${rs(l.rate)} = ${rs(l.amount)}`}. Scope, specification and final quantities as per approved drawings and BOQ.`)));
    add(`<h3>5. Material Specifications – ${esc(pkgUp)} Package</h3><table><thead><tr><th style="width:28%">Material Category</th><th>Proposed Make / Specification</th></tr></thead><tbody>${m.specs.map((r) => `<tr><td>${esc(r[0])}</td><td>${esc(r[Math.max(1, C.PACKAGES.indexOf(pkg) + 1)])}</td></tr>`).join('')}</tbody></table>`);

    /* ---- page 3 ---- */
    add(hasFuture || f.future_plan
      ? `<h3>6. Future ${esc(f.future_plan.toUpperCase())} Structural Planning – Important</h3>${p(`The present quotation covers ${ground ? 'Ground Floor only' : c.configText} (${sqft(c.area)}). The client's future intention is to construct up to ${esc(f.future_plan)}. Before foundation and structural work begins, the foundation, columns, beams and other structural members must be designed/checked by a qualified structural engineer for the intended ultimate ${esc(f.future_plan)} configuration, subject to soil investigation, geotechnical recommendations, applicable building bye-laws and statutory approvals. Any additional steel, foundation depth, member sizes, special systems, design fees or construction cost required for future ${esc(f.future_plan)} capacity shall be quantified separately through approved drawings and revised BOQ. This quotation does not by itself certify ${esc(f.future_plan)} capacity.`)}`
      : `<h3>6. Structural Design – Important</h3>${p(`The present quotation covers ${ground ? 'Ground Floor only' : c.configText} (${sqft(c.area)}). Before foundation and structural work begins, the foundation, columns, beams and other structural members must be designed/checked by a qualified structural engineer for the intended building configuration, subject to soil investigation, geotechnical recommendations, applicable building bye-laws and statutory approvals. Any additional steel, foundation depth, member sizes, special systems, design fees or construction cost required shall be quantified separately through approved drawings and revised BOQ.`)}`, true);
    add(`<h3>7. Electrical &amp; Plumbing Scope</h3>${p(`Electrical: Concealed conduiting, internal wiring and modular switches/sockets using ${esc(specRow('electrical'))} or equivalent, DB/MCB/RCCB protection as per approved load schedule, earthing and testing. Point counts, cable sizes and dedicated circuits will be frozen in signed point schedule/BOQ. Decorative lights, fans/appliances, inverter/UPS, generator, CCTV and specialized wiring excluded unless priced.`)}${p(`Plumbing &amp; sanitary: Internal water-supply piping using ${esc(specRow('plumbing'))} or equivalent; internal soil, waste and bathroom/kitchen drainage piping; points and installation of ${esc(specRow('sanitary'))} fixtures as listed in fixture schedule; traps and testing. ${septicOn ? 'Septic tank and soak pit included separately under Item E.' : 'Septic tank and soak pit are not included unless listed under Item E.'} Overhead/underground water tanks, pumps, boring/submersible and long external sewer lines excluded unless specified.`)}`);
    add(`<h3>8. Terms &amp; Conditions</h3><ol class="terms" contenteditable="true">
      <li>GST extra applicable; GST is not included in quotation value.</li>
      <li>Current quotation covers only ${sqft(c.area)} ${ground ? 'Ground Floor construction' : c.configText + ' construction'}. ${hasFuture ? `${futureLabel} ${futureN === levels ? 'is' : 'are'} not included and will be quoted separately.` : 'Any other floors are not included and will be quoted separately.'}</li>
      <li>${fnd ? `${esc(fnd.option)} is calculated on Ground Floor area at ${rate(fnd.rate)}` : pilingOn ? `Foundation Works is calculated only on Ground Floor area at ${rate(R.pilingRate)}` : `Foundation Works, if required, is calculated only on Ground Floor area at ${rate(R.pilingRate)}`}; final foundation/pile details and quantities shall follow approved geotechnical and structural design.</li>
      <li>Boundary wall is ${bnd ? 'included for the quantity stated above' : 'an additional item'} at ${rate(R.boundaryWallRate)} for a ${thick}-inch-thick, 5-ft-high wall, including plaster on both sides and RCC tie beam. Measurement is on one face (length × height); amount depends on jointly measured wall area${bnd ? '.' : ' and is excluded from main total.'}</li>
      <li>Septic tank rate is provisional for approx. 5,000-litre tank with one standard soak pit; final capacity/design subject to users and site conditions.</li>
      <li>Final quantities and payable value shall be based on approved drawings, site measurements, site conditions and final BOQ.</li>
      <li>Any work/material outside stated scope shall be charged separately after written approval.</li>
      <li>Execution schedule, quotation validity and handover conditions shall be mutually agreed in final Work Order/Agreement.</li>
      <li>Work commencement is subject to approved drawings, site handover and applicable statutory permissions.</li></ol>`);
    add(`<h3>9. Payment Terms</h3>${KE.paymentTable(m.payments)}`);
    add(`<h3>10. Client Approval &amp; Acceptance</h3>${p('I/We have reviewed the work scope, material schedule, additional-work rates, exclusions and conditions stated in this quotation. Final scope and payable quantities shall be governed by mutually approved drawings, detailed BOQ and signed Work Order/Agreement.')}
      <div class="signature"><div>CLIENT ACCEPTANCE<br><br>Signature: ___________________________<br><br>Name: ${esc(f.client_name)}<br><br>Date: ______________________________</div><div>FOR KRYSTON INFRATECH<br><br>Authorized Signatory: __________________<br><br>KRYSTON INFRATECH<br><br>Date: ______________________________</div></div>`);

    const host = document.getElementById('quotationDoc');
    host.innerHTML = '';
    KE.paginate(blocks).forEach((s) => host.appendChild(s));
  };
})();
</script>
<script>/*
 * Construction Work Agreement (Work Order) – every section, schedule and clause of the approved Mukesh ji agreement,
 * with "Contractor" written as "Company". Client details, area, floors, package, rates and payment terms are filled
 * from the project and the admin master data. Dotted blanks (date, place, witnesses …) are filled at signing.
 */
window.KE = window.KE || {};
(function () {
  const C = KCalc, esc = (s) => KE.esc(s);
  const fill = (w) => `<input class="fill" style="width:${w || 48}mm">`;

  KE.renderWorkOrder = function () {
    const x = KE.docCtx();
    const { m, f, c, R, pkg, levels, ground, futureN, hasFuture, futureLabel, specRow, built, rate, pilingOn, septicOn, byPkg, pil, sep, fnd, bnd, others } = x;
    const { rs, sqft, p } = KE;
    const co = m.company, total = c.total;
    const totalTxt = `${rs(total)}/-`;
    const colSpec = Math.max(1, C.PACKAGES.indexOf(pkg) + 1);
    const workName = ground ? 'Ground Floor' : c.configText;
    const futText = esc(f.future_plan || '');
    const blocks = [];
    const add = (html, breakBefore) => blocks.push({ html: `<div>${html}</div>`, breakBefore: !!breakBefore });
    const sec = (title, ...paras) => add(`<h3>${title}</h3>${paras.map(p).join('')}`);
    const rateTxt = (n) => (byPkg ? '' : ` – ${rate(n)}`);
    const incl = (a) => `${sqft(a)}; included in contract price`;

    /* ---- title ---- */
    add(`<div class="doctitle" style="margin-bottom:2px">Construction Work Agreement</div>
      <p class="center small" style="color:#68717a">${esc(ground ? 'Ground Floor Construction' : c.configText + ' Construction')} – ${esc(pkg)} Package | ${esc(f.site)}</p>
      <p>Agreement Reference: <b>${esc(f.workorder_no || '(assigned on save)')}</b> &nbsp; Date: ${fill(30)}</p>`);

    sec('1. Parties to the Agreement',
      `This Construction Agreement is made on ${fill(28)} at ${fill(40)}, Bihar, between:`,
      `FIRST PARTY / COMPANY: ${esc(co.name)}, having its office at ${esc(co.address)}; Contact: ${co.phones.map(esc).join(', ')}; hereinafter referred to as the “Company”.`,
      `SECOND PARTY / CLIENT: ${esc(f.client_name)}, Mobile: ${esc(f.client_mobile)}, Address: ${f.client_address ? esc(f.client_address) : fill(80)}; hereinafter referred to as the “Client”.`,
      'The Company and Client are individually a “Party” and collectively the “Parties”.');

    sec('2. Project Particulars',
      `Project: ${esc(f.project_type)} | Site Location: ${esc(f.site)} | Present Work: ${esc(workName)} construction only | Quoted covered area: ${sqft(c.area)} | Package: ${esc(pkg)}${f.future_plan ? ` | Future intention: ${futText}, subject to structural design, soil investigation, approvals and a separate agreement/quotation for future floors.` : '.'}${f.requirement ? ` | Client requirement: ${esc(f.requirement)}` : ''}`,
      'Client shall provide the exact site address, plot details, boundary dimensions, access details and ownership/authority documents before commencement. The approved architectural and structural drawings and mutually signed BOQ shall form part of this Agreement.');

    sec('3. Contract Price and Current Work Value',
      `The current quotation value for ${esc(workName)} work only is <b>${totalTxt}</b> (${C.amountWords(total)}), comprising the items in Schedule A.`,
      'GST is extra applicable and is not included in the above amount. Applicable taxes shall be charged as per law against valid tax documentation.',
      bnd ? `The boundary wall (${sqft(bnd.qty)} at ${rs(bnd.rate)} per sq.ft. on single-face wall area) is included in the contract value in Schedule A; final quantity shall be based on actual jointly measured length × 5 ft height, subject to the specification and exclusions in Schedule B.`
        : `The boundary wall is an additional item and is not included in ${totalTxt}. Its rate is ${rs(R.boundaryWallRate)} per sq.ft. on single-face wall area, based on actual jointly measured length × 5 ft height, subject to the specification and exclusions in Schedule B.`,
      'Any variation in measured area, approved drawings, BOQ, soil/site conditions, design, material selection or client-requested scope shall be valued separately and shall be executed only after written approval by both Parties.');

    sec('4. Payment Terms',
      `The Client shall pay the contract amount of ${totalTxt} in the stages set out in Schedule C. Each stage payment shall become due upon completion of the stated stage and submission of the Company’s payment request.`,
      'Payments shall be made by bank transfer, cheque or another traceable method to the account officially notified by the Company. A receipt shall be issued for each payment. Cash payments, if any, must be supported by a signed receipt.',
      'GST, approved extra items, boundary wall, client-requested upgrades and variations are payable in addition to the above contract price. Boundary wall payments shall be based on actual jointly measured quantities and may be billed separately by agreed progress stages.',
      'If a stage payment is delayed due to Client’s failure to make a due payment, the Company may pause the affected work after written notice. The completion schedule shall be extended by the period of delay and reasonable remobilisation.',
      'No deduction, retention or set-off shall be made from a certified stage payment unless mutually agreed in writing.');

    const slab = ground ? 'Ground Floor slab' : 'floor slabs';
    const limited = ground ? 'Limited to Ground Floor scope and approved BOQ.' : `Limited to the floors quoted (${c.configText}) and approved BOQ.`;
    const pilingTail = 'Pile type, number, diameter, depth, reinforcement, pile cap and testing requirements shall follow geotechnical report and approved structural/piling drawings. Final quantities and variations shall be measured and approved through BOQ before execution.';
    sec('5. Company’s Scope of Work',
      `<b>A. STRUCTURE WORK${rateTxt(R.structureRate)} (${incl(c.area)}):</b> setting out and marking as per approved structural drawings; excavation and foundation-related work included in approved structural BOQ; PCC/footings, columns, beams, plinth beam, ${slab} and staircase RCC work as shown in approved drawings; reinforcement steel cutting, bending and placing; shuttering/centering; concrete placing, vibration and curing. ${limited}`,
      `<b>B. CIVIL WORK${rateTxt(R.civilRate)} (${incl(c.area)}):</b> brick/block masonry for internal and external walls as per approved architectural plan; internal and external wall plastering to surfaces included in BOQ; door/window opening formation, lintel/sill-related masonry and routine making-good. Limited to masonry and plaster unless another item is expressly listed in signed BOQ.`,
      `<b>C. ${esc(pkg.toUpperCase())} FINISHING WORK${rateTxt(R.finishingRate)} (${incl(c.area)}):</b> flooring (${esc(specRow('flooring'))}); putty and paint (${esc(specRow('paint'))}); electrical and plumbing installation; doors/windows (${esc(specRow('doors / windows'))}), kitchen counter (${esc(specRow('kitchen counter'))}), sanitary and electrical makes as per material schedule and approved BOQ. Italian marble / 800×1600 large slab tiles, if selected, are subject to final BOQ allowance and any rate difference.`,
      fnd ? `<b>D. ${esc(fnd.option.toUpperCase())} – ${rate(fnd.rate)} (${sqft(fnd.qty)}; included as a separate priced item):</b> ${sqft(fnd.qty)} × ${rs(fnd.rate)} = ${rs(fnd.amount)}/-. Additional foundation depth, reinforcement and members for the intended building height, subject to structural design and soil investigation. Final quantities and variations shall be measured and approved through BOQ before execution.`
      : pilingOn
        ? `<b>D. Foundation Works – ${rate(R.pilingRate)} (${sqft(pil.qty)}; included as a separate priced item):</b> ${sqft(pil.qty)} × ${rs(R.pilingRate)} = ${rs(pil.amount)}/-. ${pilingTail}`
        : `<b>D. Foundation Works – ${rate(R.pilingRate)} (optional – not included in the contract price):</b> if required, calculated on Ground Floor area only. ${pilingTail}`,
      `<b>E. RCC SEPTIC TANK – approximately 5,000 litres with one soak pit – provisional lump sum ${rs(R.septicTankRate)}/-${septicOn ? '' : ' (optional – not included in the contract price)'}:</b> includes excavation in normal soil, PCC bed, tank masonry/RCC components, partition/baffle, cover slab with access opening, inlet/outlet connections near tank, internal waterproof plaster/finish, vent pipe and one standard soak pit. Final size/capacity must be checked against number of users, soil percolation and approved plumbing design.`,
      ...others.map((l, i) => `<b>${String.fromCharCode(70 + i)}. ${esc(l.name.toUpperCase())} – ${l.basis === 'job' ? 'lump sum' : rs(l.rate) + ' per ' + String(l.unit || 'unit').replace(/^per\s+/i, '')} (${l.qtyText}; included as a separate priced item):</b> ${l.qtyText} × ${rs(l.rate)} = ${rs(l.amount)}/-. Scope, specification and final quantities as per approved drawings and BOQ.`));

    sec('6. Boundary Wall – Additional Work',
      `Rate: <b>${rate(R.boundaryWallRate)}</b> | Thickness: 10 inches | Finished height: 5 feet.`,
      'Scope includes ordinary foundation, 10-inch brick masonry wall, RCC columns at suitable spacing, RCC tie beam, coping and cement plaster on both sides. Measurement shall be on one face only: actual running length × 5 ft height. Plaster on both sides is included and shall not be counted as double area.',
      `Equivalent rate at 5-ft height: ${rs(R.boundaryWallRate * 5)} per running foot. Example for illustration: 100 running ft × 5 ft = 500 sq.ft. × ${rs(R.boundaryWallRate)} = ${rs(R.boundaryWallRate * 500)}/-. This is not part of the main contract value and actual amount shall be based on joint site measurement.`,
      'Gate, MS grill, barbed wire, retaining-wall design, special elevation finish, unusually deep foundation, major level differences and any work not expressly listed above are excluded and shall be charged separately after written approval.');

    add(`<h3>7. Material Specifications – ${esc(pkg)} Package</h3>${m.specs.map((r) => p(`${esc(r[0])}: ${esc(r[colSpec])}.`)).join('')}${p('Equivalent makes may be used only with the Client’s prior approval where the specified make/grade is unavailable. Any upgrade or price difference shall be approved in writing before procurement.')}`);

    sec('8. Electrical, Plumbing and Service Limitations',
      `Electrical scope: concealed conduiting, internal wiring and modular switches/sockets using ${esc(specRow('electrical'))} or equivalent, DB/MCB/RCCB protection as per approved load schedule, earthing and testing. Exact point counts, cable sizes and dedicated circuits shall be frozen in the signed point schedule/BOQ.`,
      'Decorative lights, fans/appliances, inverter/UPS, generator, CCTV and specialised wiring are excluded unless specifically priced in the BOQ.',
      `Plumbing and sanitary scope: internal water-supply piping using ${esc(specRow('plumbing'))} or equivalent; internal soil, waste and bathroom/kitchen drainage piping; points and installation of ${esc(specRow('sanitary'))} fixtures as listed in fixture schedule; traps and testing. ${septicOn ? 'Septic tank and soak pit are included separately under Schedule A.' : 'Septic tank and soak pit are not included unless listed in Schedule A.'}`,
      'Overhead/underground water tanks, pumps, boring/submersible, long external sewer lines and municipal connection charges are excluded unless specifically stated in the signed BOQ.');

    sec('9. Client’s Responsibilities',
      'The Client shall provide clear and peaceful access and possession of the site, approved drawings, necessary permissions/approvals, ownership/authority documents and timely decisions on selections.',
      'Electricity connection and consumption at site, and boring / borewell / submersible arrangements, shall be arranged by the Client at the Client’s cost unless expressly included in a signed variation.',
      'The Client shall identify plot boundaries and disclose underground utilities, easements, disputes, encroachments, filled ground, waterlogging or other known site constraints before work begins.',
      'The Client shall make stage payments on time, provide access for material delivery and work execution, and approve samples/selections within a reasonable time.',
      'Any delay caused by late approvals, non-availability of site access, Client-supplied items, utility arrangements or payment default shall extend the project timeline accordingly.');

    sec('10. Drawings, Area, Measurement and Variations',
      'Work shall be executed only against mutually approved architectural/structural drawings and the signed BOQ. Any change requested after approval shall be recorded in a written variation order stating scope, rate, cost and time impact.',
      `The present quotation is for ${sqft(c.area)} ${ground ? 'Ground Floor only' : c.configText}. Final payable quantities shall be based on jointly verified site measurements and approved drawings/BOQ. Any difference from the quoted area shall be reconciled at the agreed applicable rates.`,
      hasFuture ? `${futureLabel.replace(/^Future /, '')} ${futureN === levels ? 'is' : 'are'} not included in this Agreement and shall require separate drawings, BOQ, quotation and written agreement before execution.`
        : 'Any other floors are not included in this Agreement and shall require separate drawings, BOQ, quotation and written agreement before execution.',
      'Work not specifically described in this Agreement or Schedule A/B is excluded unless added by a signed written variation.');

    add(f.future_plan
      ? `<h3>11. Future ${futText.toUpperCase()} Structural Requirement</h3>${p(`The Client has indicated a future intention to construct up to ${futText}. Before foundation and structural work begins, the foundation, columns, beams and other structural members must be designed/checked by a qualified structural engineer for the intended ultimate ${futText} configuration, subject to soil investigation, geotechnical recommendations, applicable building bye-laws and statutory approvals.`)}${p(`Any additional steel, foundation depth, member sizes, special systems, design fees or construction cost required for future ${futText} capacity shall be quantified separately through approved drawings and revised BOQ. This Agreement and present quotation do not by themselves certify ${futText} capacity or include construction of upper floors.`)}`
      : `<h3>11. Structural Design Requirement</h3>${p('Before foundation and structural work begins, the foundation, columns, beams and other structural members must be designed/checked by a qualified structural engineer for the intended building configuration, subject to soil investigation, geotechnical recommendations, applicable building bye-laws and statutory approvals. Any additional steel, foundation depth, member sizes, special systems, design fees or construction cost required shall be quantified separately through approved drawings and revised BOQ.')}`);

    sec('12. Project Schedule, Delay and Force Majeure',
      `Proposed commencement date: ${fill(32)} Target completion period: ${fill(20)} months from site handover, receipt of advance, availability of approved drawings/permissions and confirmation of site readiness.`,
      'The Parties acknowledge that actual progress may be affected by weather, heavy rainfall, flood/waterlogging, force majeure, government restrictions, material shortages, transport disruption, labour unavailability, unforeseen ground conditions, design changes, delayed approvals or delayed payments. The completion period shall be reasonably extended for such causes, including reasonable remobilisation time.',
      'An additional period of up to 1–2 months may be required where weather or other circumstances beyond the Company’s reasonable control affect execution. The Company shall inform the Client of material delays and their likely impact.',
      'Where the Client makes payments on time, provides decisions and ensures site readiness, the Company shall make reasonable efforts to complete the work earlier where practicable. No fixed early-completion guarantee is implied.');

    sec('13. Quality, Inspection and Handover',
      'The Company shall execute the included work in a workmanlike manner in accordance with approved drawings, BOQ and agreed material specifications, subject to normal construction tolerances and site conditions.',
      'The Client or authorised representative may inspect work at reasonable times, without obstructing progress or directing workers outside the agreed scope. Concealed work should be inspected before it is covered, where practicable.',
      'At completion, the Parties shall conduct a joint inspection and prepare a written list of agreed pending/rectification items, if any. The Company shall complete agreed items within a reasonable period, subject to access and availability of materials.',
      'Handover shall take place after completion of contracted scope and payment of all amounts then due, including approved variations and applicable taxes. Any manuals, warranties or manufacturer documents available for supplied products shall be handed over as received.');

    sec('14. Exclusions and Extra-Charge Items',
      `Unless specifically included in the signed BOQ, the following are excluded: ${hasFuture ? futureLabel.toLowerCase().replace('future floors', 'upper floors').replace('future floor', 'upper floor') + '; ' : 'other floors; '}boundary gate/MS grill/barbed wire; retaining wall; special elevation/cladding; unusually deep foundation or rock excavation; dewatering and difficult soil treatment; long external sewer lines; municipal connection/approval charges; overhead/underground tanks; pumps; boring/submersible; decorative lights, fans and appliances; inverter/UPS, generator, CCTV and specialised wiring; furniture and loose items; and any item not expressly listed in the agreed scope.`,
      'Septic tank allowance is provisional for approximately 5,000-litre capacity with one standard soak pit. Final design/capacity depends on number of users, soil percolation and approved plumbing design. Rock excavation, dewatering, pumping and long external sewer lines are excluded unless approved separately.',
      'Any extra or substituted work shall be commenced only after written approval of the cost and any corresponding time extension.');

    sec('15. Suspension, Termination and Account Settlement',
      'If a Party materially breaches this Agreement, the other Party shall give written notice describing the breach and a reasonable opportunity to remedy it. If not remedied, the non-defaulting Party may suspend or terminate the Agreement by further written notice, subject to applicable law.',
      'The Company may suspend work after written notice where a due payment remains unpaid, site access is denied, required approvals are unavailable or execution would be unsafe or unlawful. Time and reasonable remobilisation costs shall be adjusted accordingly.',
      'On suspension or termination, the Parties shall jointly measure and value work executed, materials properly procured for the project, approved variations, amounts already paid and outstanding dues. Any balance shall be settled within 15 days of the jointly prepared statement, subject to reconciliation and applicable law.',
      'Materials specially procured for the project and not reasonably returnable shall be accounted for at actual documented cost, subject to proof and adjustment against payments already made.');

    sec('16. Dispute Resolution and Governing Law',
      'The Parties shall first attempt to resolve disputes through good-faith discussion and written records. If unresolved, the dispute may be referred to a mutually appointed mediator/arbitrator in accordance with applicable Indian law, subject to a separately signed arbitration agreement where required.',
      `This Agreement shall be governed by the laws of India. Subject to applicable law, courts having competent jurisdiction at ${fill(40)}, Bihar shall have jurisdiction.`);

    sec('17. General Conditions and Documents',
      'This Agreement, its schedules, approved drawings, signed BOQ and written variation orders constitute the entire agreement between the Parties and supersede prior oral discussions on the same scope.',
      'No amendment shall be valid unless made in writing and signed/accepted by both Parties. No verbal instruction shall change price, scope or completion period.',
      'If any provision is held unenforceable, the remaining provisions shall continue to the extent permitted by law.',
      'The Parties confirm that they have read and understood this Agreement and have had the opportunity to seek independent legal/technical advice before signing.',
      'Documents forming part of this Agreement: Schedule A – Contract Price and Included Work; Schedule B – Boundary Wall Additional Work; Schedule C – Payment Terms; Annexure 1 – Approved Drawings and BOQ (to be attached and signed); Annexure 2 – Material/Finish Selection and Electrical/Plumbing Point Schedule (to be attached and signed).');

    /* ---- schedules ---- */
    const heads = c.heads.map((h, i) => `<tr><td>${i + 1}</td><td>${esc(h.name)}</td><td>${h.qtyText || sqft(h.area)}</td><td>${h.rateText || C.inrPlain(h.rate) + '/sq.ft.'}</td><td class="num">${C.inrPlain(h.amount)}</td></tr>`).join('');
    add(`<h3>Schedule A – Contract Price and Included Work</h3>
      <table><thead><tr><th>S.No.</th><th>Work Head</th><th>Area / Qty.</th><th>Rate</th><th class="num">Amount (₹)</th></tr></thead><tbody>${heads}</tbody>
      <tfoot><tr><th colspan="4">TOTAL CONTRACT VALUE</th><th class="num">${C.inrPlain(total)}</th></tr></tfoot></table>
      <p>Amount in words: ${C.amountWords(total)}.<br>GST extra applicable. GST is not included in the above contract value.<br>Boundary wall is excluded from the above total and shall be charged separately as per Schedule B.</p>
      <h3>Floor-wise Area Statement</h3>${KE.floorStatement(x)}`, true);

    add(`<h3>Schedule B – Boundary Wall (Additional Work)</h3>
      <p>Rate: <b>${rate(R.boundaryWallRate)}</b> | Thickness: 10 inches | Finished height: 5 feet.</p>
      <p>Included: ordinary foundation, 10-inch brick masonry, RCC columns at suitable spacing, RCC tie beam, coping and cement plaster on both sides.</p>
      <p>Measurement: single-face wall area only = actual running length × 5 ft height. Plaster on both sides is included and shall not be double-counted.</p>
      <p>Equivalent rate: ${rs(R.boundaryWallRate * 5)} per running ft at 5-ft height. Example: 100 running ft × 5 ft = 500 sq.ft. × ${rs(R.boundaryWallRate)} = ${rs(R.boundaryWallRate * 500)}/- (illustrative only).</p>
      <p>Excluded: gate, MS grill, barbed wire, retaining wall, special elevation, unusually deep foundation and major level differences, unless separately approved in writing.</p>`);

    add(`<h3>Schedule C – Payment Terms</h3>${KE.paymentTable(m.payments)}
      <p class="small">All payments are against receipts. GST, approved variations and boundary wall charges are additional. Stage amounts are calculated on the current contract value of ${totalTxt} only.</p>`);

    add(`<h3>Site / Project Details to be Completed before Signing</h3>
      <p>Full site address: ${fill(130)}</p><p>Plot / Khata / Khesra details (if applicable): ${fill(100)}</p><p>Approved drawing / BOQ reference and date: ${fill(100)}</p>
      <p>Commencement date: ${fill(40)} Target completion period: ${fill(40)}</p><p>Company authorised representative: ${fill(100)}</p>`);

    add(`<h3>Signatures and Witnesses</h3><p>The Parties confirm that they have read, understood and accepted this Agreement and its schedules.</p>
      <table><tr><th>FOR ${esc(co.name)} (COMPANY)</th><th>CLIENT</th></tr><tr><td>Authorised Signatory: ____________________<br><br>Signature: ______________________________<br><br>Date: __________________________________</td><td>${esc(f.client_name)}<br><br>Signature: ______________________________<br><br>Date: __________________________________</td></tr></table>
      <p>WITNESS 1: Name ______________________________ Signature ______________________________</p><p>WITNESS 2: Name ______________________________ Signature ______________________________</p>
      <p class="small">Note: The Parties should initial each page and sign/initial all attached drawings, BOQ and schedules. Please review applicable stamp duty, registration and local legal requirements before execution.</p>`);

    const host = document.getElementById('workorderDoc');
    host.innerHTML = '';
    KE.paginate(blocks).forEach((s) => host.appendChild(s));
  };
})();
</script>
<script>/* Admin panel – only visible to role=admin; the server also enforces this on every write. */
(function () {
  const $ = (id) => document.getElementById(id), esc = (s) => KE.esc(s), C = KCalc;
  const SECTIONS = [['company', 'Company & Links'], ['rates', 'Rates & Packages'], ['extras', 'Foundation & Extras'], ['specs', 'Specifications'], ['payments', 'Payment Terms'],
    ['market', 'Rate Master'], ['boq', 'BOQ Items'], ['costing', 'Actual Cost'], ['users', 'Users'], ['audit', 'Audit Log']];
  let section = 'company';

  KE.adminOpen = function () {
    if (!KE.user || KE.user.role !== 'admin') return;
    $('adminNav').innerHTML = SECTIONS.map(([k, l]) => `<button class="${k === section ? 'active' : 'secondary'}" data-sec="${k}">${l}</button>`).join('');
    $('adminNav').querySelectorAll('button').forEach((b) => b.onclick = () => { section = b.dataset.sec; KE.adminOpen(); });
    RENDER[section]();
  };
  const msg = (t, ok) => `<span id="admMsg" class="${ok ? 'hint' : 'err'}">${esc(t || '')}</span>`;
  const setMsg = (t, ok) => { const m = $('admMsg'); if (m) { m.className = ok ? 'hint' : 'err'; m.textContent = t; } };
  async function save(key, value, after) {
    try { await KE.api.put('/api/admin/master/' + key, value); setMsg('Saved.', true); if (after) after(); KE.renderAll(); }
    catch (e) { setMsg(e.message, false); }
  }
  const num = (v) => Number(v) || 0;
  const inp = (attrs, v, type) => `<input ${type ? 'type="' + type + '"' : ''} ${attrs} value="${esc(v)}">`;

  const RENDER = {
    company() {
      const c = JSON.parse(JSON.stringify(KE.master.company));
      const draw = () => {
        $('adminBody').innerHTML = `<h2>Company Details &amp; Links (printed on every page)</h2><div class="grid grid2">
          <div><label>Company Name</label>${inp('data-k="name"', c.name)}</div><div><label>Tagline</label>${inp('data-k="tagline"', c.tagline)}</div>
          <div><label>Address</label>${inp('data-k="address"', c.address)}</div><div><label>Phone Numbers (comma separated)</label>${inp('data-k="phones"', c.phones.join(', '))}</div>
          <div><label>Website</label>${inp('data-k="website" placeholder="www.example.com"', c.website)}</div><div><label>Email</label>${inp('data-k="email"', c.email)}</div>
          <div><label>GSTIN</label>${inp('data-k="gstin"', c.gstin)}</div></div>
          <h3>Social Media Links</h3><table><thead><tr><th>Name</th><th>Link</th><th></th></tr></thead><tbody>${c.socials.map((s, i) => `<tr><td>${inp('data-sl="' + i + '"', s.label)}</td><td>${inp('data-su="' + i + '"', s.url)}</td><td><button class="small danger" data-del="${i}">Delete</button></td></tr>`).join('')}</tbody></table>
          <div class="actions"><button class="secondary" id="addSocial">+ Add Link</button><button id="admSave">Save</button>${msg()}</div>`;
        const b = $('adminBody');
        b.querySelectorAll('[data-k]').forEach((el) => el.oninput = () => { c[el.dataset.k] = el.dataset.k === 'phones' ? el.value.split(',').map((x) => x.trim()).filter(Boolean) : el.value; });
        b.querySelectorAll('[data-sl]').forEach((el) => el.oninput = () => { c.socials[+el.dataset.sl].label = el.value; });
        b.querySelectorAll('[data-su]').forEach((el) => el.oninput = () => { c.socials[+el.dataset.su].url = el.value; });
        b.querySelectorAll('[data-del]').forEach((el) => el.onclick = () => { c.socials.splice(+el.dataset.del, 1); draw(); });
        $('addSocial').onclick = () => { c.socials.push({ label: '', url: '' }); draw(); };
        $('admSave').onclick = () => save('company', c, () => { KE.master.company = c; });
      };
      draw();
    },
    rates() {
      const r = JSON.parse(JSON.stringify(KE.master.rates));
      const draw = () => {
        const pk = (p) => r.structureRate + r.civilRate + (r.finishingRates[p] || 0);
        $('adminBody').innerHTML = `<h2>Construction Rates (₹ per sq.ft.) – same rate for any area</h2>
          <div class="grid3"><div><label>Structure Work</label>${inp('data-r="structureRate"', r.structureRate, 'number')}</div><div><label>Civil Work</label>${inp('data-r="civilRate"', r.civilRate, 'number')}</div></div>
          <h3>Finishing Rate by Package</h3><div class="grid3">${C.PACKAGES.map((p) => `<div><label>${p}</label>${inp('data-f="' + p + '"', r.finishingRates[p], 'number')}</div>`).join('')}</div>
          <h3>Full Package Rate = Structure + Civil + Finishing</h3><table style="max-width:520px"><thead><tr><th>Package</th><th class="num">Rate per sq.ft.</th></tr></thead><tbody>${C.PACKAGES.map((p) => `<tr><td>${p}</td><td class="num" id="pk-${p.replace(/\W/g, '')}"><b>${C.inr(pk(p))}${p === 'Luxury' ? '+' : ''}</b></td></tr>`).join('')}</tbody></table>
          <p class="hint">Foundation / piling, septic tank, boundary wall and other additional works are priced in <b>Foundation &amp; Extras</b>. Changes apply to new and draft projects; approved (locked) projects keep their frozen rates.</p>
          <div class="actions"><button id="admSave">Save Rates</button>${msg()}</div>`;
        const upd = () => C.PACKAGES.forEach((p) => { const c = $('pk-' + p.replace(/\W/g, '')); if (c) c.innerHTML = '<b>' + C.inr(pk(p)) + (p === 'Luxury' ? '+' : '') + '</b>'; });
        $('adminBody').querySelectorAll('[data-r]').forEach((el) => el.oninput = () => { r[el.dataset.r] = num(el.value); upd(); });
        $('adminBody').querySelectorAll('[data-f]').forEach((el) => el.oninput = () => { r.finishingRates[el.dataset.f] = num(el.value); upd(); });
        $('admSave').onclick = () => save('rates', r, () => { KE.master.rates = r; });
      };
      draw();
    },
    extras() {
      const x = JSON.parse(JSON.stringify(KE.master.extras));
      const BASIS = { ground: 'Ground Floor area (sq.ft.)', sqft: 'Quantity in sq.ft.', rft: 'Quantity in running ft', job: 'Lump sum per job', nos: 'Quantity in nos.' };
      const newId = (t) => String(t || 'item').toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '').slice(0, 24) + '_' + Math.random().toString(36).slice(2, 6);
      const draw = () => {
        $('adminBody').innerHTML = `<h2>Foundation &amp; Additional Works – Dropdown Items and Rates</h2>
          <p class="hint">Each group below becomes one dropdown in the Estimator. Add new groups or options and set their rates here. An option with rate 0 cannot be selected until a rate is set.</p>
          ${x.map((g, gi) => `<div class="panel" style="border:1px solid #c9a64a"><div class="actions"><div style="flex:1"><label>Dropdown Name</label>${inp('data-g="' + gi + '"', g.label)}</div><button class="small danger" data-delg="${gi}">Delete Group</button></div>
            <table><thead><tr><th>Option</th><th>Unit</th><th>Quantity Basis</th><th>Rate (₹)</th><th></th></tr></thead><tbody>${g.options.map((o, oi) => `<tr><td>${inp('data-gi="' + gi + '" data-oi="' + oi + '" data-k="label"', o.label)}</td><td style="width:110px">${inp('data-gi="' + gi + '" data-oi="' + oi + '" data-k="unit"', o.unit)}</td>
              <td style="width:210px"><select data-gi="${gi}" data-oi="${oi}" data-k="basis">${Object.entries(BASIS).map(([k, l]) => `<option value="${k}" ${k === o.basis ? 'selected' : ''}>${l}</option>`).join('')}</select></td>
              <td style="width:110px">${inp('data-gi="' + gi + '" data-oi="' + oi + '" data-k="rate" step="any"', o.rate, 'number')}</td><td><button class="small danger" data-delo="${gi}:${oi}">✕</button></td></tr>`).join('')}</tbody></table>
            <div class="actions"><button class="small secondary" data-addo="${gi}">+ Add Option</button></div></div>`).join('')}
          <div class="actions"><button class="secondary" id="addGroup">+ Add Dropdown Group</button><button id="admSave">Save</button>${msg()}</div>`;
        const B = $('adminBody');
        B.querySelectorAll('[data-g]').forEach((el) => el.oninput = () => { x[+el.dataset.g].label = el.value; });
        B.querySelectorAll('[data-k]').forEach((el) => { el.oninput = el.onchange = () => { const o = x[+el.dataset.gi].options[+el.dataset.oi]; o[el.dataset.k] = el.dataset.k === 'rate' ? num(el.value) : el.value; if (o.headName && el.dataset.k !== 'rate') delete o.headName; }; });
        B.querySelectorAll('[data-delg]').forEach((el) => el.onclick = () => { if (confirm('Delete this whole dropdown?')) { x.splice(+el.dataset.delg, 1); draw(); } });
        B.querySelectorAll('[data-delo]').forEach((el) => el.onclick = () => { const [g, o] = el.dataset.delo.split(':').map(Number); x[g].options.splice(o, 1); draw(); });
        B.querySelectorAll('[data-addo]').forEach((el) => el.onclick = () => { x[+el.dataset.addo].options.push({ id: newId('option'), label: 'New option', unit: 'sq.ft.', basis: 'sqft', rate: 0 }); draw(); });
        $('addGroup').onclick = () => { x.push({ id: newId('group'), label: 'New Dropdown', options: [{ id: newId('option'), label: 'New option', unit: 'sq.ft.', basis: 'sqft', rate: 0 }] }); draw(); };
        $('admSave').onclick = () => { x.forEach((g) => g.options.forEach((o) => { if (!o.unit) o.unit = 'unit'; })); save('extras', x, () => { KE.master.extras = x; }); };
      };
      draw();
    },
    specs() {
      const s = JSON.parse(JSON.stringify(KE.master.specs));
      $('adminBody').innerHTML = `<h2>Material Specifications by Package</h2><div class="scroll"><table><thead><tr><th>Category</th><th>Standard</th><th>Deluxe (Premium)</th><th>Luxury</th></tr></thead><tbody>${s.map((r, i) => `<tr>${r.map((c, j) => `<td><textarea data-i="${i}" data-j="${j}" style="min-height:44px">${esc(c)}</textarea></td>`).join('')}</tr>`).join('')}</tbody></table></div><div class="actions"><button id="admSave">Save Specifications</button>${msg()}</div>`;
      $('adminBody').querySelectorAll('textarea').forEach((el) => el.oninput = () => { s[+el.dataset.i][+el.dataset.j] = el.value; });
      $('admSave').onclick = () => save('specs', s, () => { KE.master.specs = s; });
    },
    payments() {
      const p = JSON.parse(JSON.stringify(KE.master.payments));
      const draw = () => {
        $('adminBody').innerHTML = `<h2>Payment Milestones</h2><table><thead><tr><th>Stage</th><th>Milestone</th><th>%</th><th></th></tr></thead><tbody>${p.map((r, i) => `<tr><td>${i + 1}</td><td>${inp('data-d="' + i + '"', r[0])}</td><td style="width:90px">${inp('data-pc="' + i + '"', r[1], 'number')}</td><td><button class="small danger" data-del="${i}">Delete</button></td></tr>`).join('')}</tbody><tfoot><tr><th colspan="2">Total</th><th id="payTot"></th><th></th></tr></tfoot></table>
          <div class="actions"><button class="secondary" id="addPay">+ Add Stage</button><button id="admSave">Save</button>${msg()}</div>`;
        const tot = () => { const t = p.reduce((s, r) => s + num(r[1]), 0); $('payTot').textContent = t + '%'; $('payTot').style.color = t === 100 ? '' : '#ff9'; };
        tot();
        $('adminBody').querySelectorAll('[data-d]').forEach((el) => el.oninput = () => { p[+el.dataset.d][0] = el.value; });
        $('adminBody').querySelectorAll('[data-pc]').forEach((el) => el.oninput = () => { p[+el.dataset.pc][1] = num(el.value); tot(); });
        $('adminBody').querySelectorAll('[data-del]').forEach((el) => el.onclick = () => { p.splice(+el.dataset.del, 1); draw(); });
        $('addPay').onclick = () => { p.push(['New milestone', 0]); draw(); };
        $('admSave').onclick = () => save('payments', p, () => { KE.master.payments = p; });
      };
      draw();
    },
    market() {
      const m = JSON.parse(JSON.stringify(KE.admin.marketRates));
      const draw = () => {
        $('adminBody').innerHTML = `<h2>Rate Master – Material, Labour, Machinery &amp; Extra Work</h2><p class="hint">Internal reference rates. Not printed for clients.</p><div class="scroll"><table id="marketRateTable"><thead><tr><th>Category</th><th>Item</th><th>Unit</th><th>Rate (₹)</th><th>Range / Remarks</th><th>Basis</th><th></th></tr></thead><tbody>${m.map((r, i) => `<tr>${[0, 1, 2].map((j) => `<td>${inp('data-i="' + i + '" data-j="' + j + '"', r[j])}</td>`).join('')}<td>${inp('data-i="' + i + '" data-j="3"', r[3], 'number')}</td>${[4, 5].map((j) => `<td>${inp('data-i="' + i + '" data-j="' + j + '"', r[j])}</td>`).join('')}<td><button class="small danger" data-del="${i}">Delete</button></td></tr>`).join('')}</tbody></table></div>
          <div class="actions"><button class="secondary" id="addRate">+ Add Material / Labour / Work</button><button id="admSave">Save Rate Master</button>${msg()}</div>`;
        $('adminBody').querySelectorAll('[data-j]').forEach((el) => el.oninput = () => { m[+el.dataset.i][+el.dataset.j] = +el.dataset.j === 3 ? num(el.value) : el.value; });
        $('adminBody').querySelectorAll('[data-del]').forEach((el) => el.onclick = () => { m.splice(+el.dataset.del, 1); draw(); });
        $('addRate').onclick = () => { m.push(['Material', 'New item', 'Unit', 0, '', '']); draw(); };
        $('admSave').onclick = () => save('marketRates', m, () => { KE.admin.marketRates = m; });
      };
      draw();
    },
    boq() {
      const b = JSON.parse(JSON.stringify(KE.master.boqItems));
      const draw = () => {
        $('adminBody').innerHTML = `<h2>BOQ Items</h2><p class="hint">Staff enter quantities in the BOQ. Rates and descriptions are controlled here.</p><div class="scroll"><table><thead><tr><th>Type</th><th>Section / Item</th><th>Scope &amp; Specification</th><th>Unit</th><th>Rate (₹)</th><th></th></tr></thead><tbody>${b.map((r, i) => r.section
          ? `<tr><td><b>Section</b></td><td colspan="4">${inp('data-i="' + i + '" data-k="name"', r.name)}</td><td>${rowBtns(i)}</td></tr>`
          : `<tr><td>Item</td><td>${inp('data-i="' + i + '" data-k="name"', r.name)}</td><td><textarea data-i="${i}" data-k="spec" style="min-height:36px">${esc(r.spec)}</textarea></td><td style="width:70px">${inp('data-i="' + i + '" data-k="unit"', r.unit)}</td><td style="width:90px">${inp('data-i="' + i + '" data-k="rate"', r.rate, 'number')}</td><td>${rowBtns(i)}</td></tr>`).join('')}</tbody></table></div>
          <div class="actions"><button class="secondary" id="addItem">+ Add Item</button><button class="secondary" id="addSec">+ Add Section</button><button id="admSave">Save BOQ Items</button>${msg()}</div>`;
        $('adminBody').querySelectorAll('[data-k]').forEach((el) => el.oninput = () => { b[+el.dataset.i][el.dataset.k] = el.dataset.k === 'rate' ? num(el.value) : el.value; });
        $('adminBody').querySelectorAll('[data-del]').forEach((el) => el.onclick = () => { b.splice(+el.dataset.del, 1); draw(); });
        $('adminBody').querySelectorAll('[data-up]').forEach((el) => el.onclick = () => { const i = +el.dataset.up; if (i > 0) { [b[i - 1], b[i]] = [b[i], b[i - 1]]; draw(); } });
        $('addItem').onclick = () => { b.push({ name: 'New item', spec: '', unit: 'Sq.ft.', rate: 0 }); draw(); };
        $('addSec').onclick = () => { b.push({ section: true, name: 'New section' }); draw(); };
        $('admSave').onclick = () => save('boqItems', b, () => { KE.master.boqItems = b; });
      };
      const rowBtns = (i) => `<button class="small secondary" data-up="${i}">↑</button> <button class="small danger" data-del="${i}">✕</button>`;
      draw();
    },
    costing() {
      const cs = JSON.parse(JSON.stringify(KE.admin.costing));
      const market = KE.admin.marketRates || [];
      const base = () => cs.items.reduce((t, i) => t + i.qty * i.rate, 0);
      const draw = () => {
        $('adminBody').innerHTML = `<h2>Actual Cost – Material Plan (Admin only)</h2>
          <p class="hint">Enter everything needed to build the base area below. Staff never see this page, and it is never printed. Type an item name from the Rate Master to pick its unit and rate automatically.</p>
          <div class="grid3"><div><label>Base area this plan is for (sq.ft.)</label>${inp('id="cBase"', cs.baseArea, 'number')}</div><div><label>Plan cost for base area</label><div class="total" id="cTot"></div></div><div><label>Cost per sq.ft.</label><div class="total" id="cPer"></div></div></div>
          <datalist id="mkNames">${market.map((r) => `<option value="${esc(r[1])}">`).join('')}</datalist>
          <div class="scroll"><table><thead><tr><th>Type</th><th>Material / Labour / Work</th><th>Unit</th><th>Qty for base area</th><th>Rate (₹)</th><th>Amount (₹)</th><th></th></tr></thead><tbody>${cs.items.map((it, i) => `<tr>
            <td><select data-i="${i}" data-k="category">${['Material', 'Labour', 'Machinery', 'Extra Work', 'Other'].map((c) => `<option ${c === it.category ? 'selected' : ''}>${c}</option>`).join('')}</select></td>
            <td>${inp('data-i="' + i + '" data-k="name" list="mkNames"', it.name)}</td><td style="width:80px">${inp('data-i="' + i + '" data-k="unit"', it.unit)}</td>
            <td style="width:110px">${inp('data-i="' + i + '" data-k="qty" step="any"', it.qty, 'number')}</td><td style="width:100px">${inp('data-i="' + i + '" data-k="rate" step="any"', it.rate, 'number')}</td>
            <td class="num" id="cAmt${i}"></td><td><button class="small danger" data-del="${i}">✕</button></td></tr>`).join('')}</tbody></table></div>
          <div class="actions"><button class="secondary" id="cAdd">+ Add Item</button><button id="admSave">Save Material Plan</button>${msg()}</div>
          <h3>Quick add from Excel (columns: item, unit, quantity, rate – rate is optional)</h3>
          <textarea id="cPaste" placeholder="Cement\tbag\t450\nTMT Steel\tkg\t3800"></textarea><div class="actions"><button class="secondary" id="cImport">Add pasted rows</button></div>
          <h2 style="margin-top:18px">Calculate Actual Cost</h2>
          <div class="grid3"><div><label>Area (sq.ft.)</label>${inp('id="cArea"', 1000, 'number')}</div><div><label>Or take area &amp; quotation of a project</label><select id="cProj"><option value="">– none –</option></select></div></div>
          <div class="grid"><div><label>Actual Cost</label><div class="total" id="rCost"></div></div><div><label>Per sq.ft.</label><div class="total" id="rPer"></div></div><div><label>Quoted (construction)</label><div class="total" id="rQuote"></div></div><div><label>Profit</label><div class="total" id="rProfit"></div></div></div>`;
        const B = $('adminBody');
        let proj = null;
        const calc = () => {
          const t = base(), per = cs.baseArea ? t / cs.baseArea : 0;
          $('cTot').textContent = C.inr(t); $('cPer').textContent = C.inr(per);
          cs.items.forEach((it, i) => { const c = $('cAmt' + i); if (c) c.textContent = C.inrPlain(it.qty * it.rate); });
          const area = proj ? proj.totals.area : num($('cArea').value), cost = per * area;
          $('rCost').textContent = C.inr(cost); $('rPer').textContent = C.inr(per);
          if (proj) { const q = proj.totals.construction, pr = q - cost; $('rQuote').textContent = C.inr(q); $('rProfit').textContent = C.inr(pr) + ' (' + (q ? (pr / q * 100).toFixed(1) : 0) + '%)'; }
          else { $('rQuote').textContent = '—'; $('rProfit').textContent = '—'; }
        };
        $('cBase').oninput = (e) => { cs.baseArea = num(e.target.value) || 1; calc(); };
        B.querySelectorAll('[data-k]').forEach((el) => {
          const store = () => { const it = cs.items[+el.dataset.i], k = el.dataset.k; it[k] = ['qty', 'rate'].includes(k) ? num(el.value) : el.value; if (k === 'rate' || k === 'qty') calc(); };
          el.oninput = store;
          el.onchange = () => {
            store();
            if (el.dataset.k !== 'name') return;
            const it = cs.items[+el.dataset.i], m = market.find((r) => r[1] === el.value);
            if (m) { it.unit = m[2]; it.rate = num(m[3]); if (['Material', 'Labour', 'Machinery', 'Extra Work'].includes(m[0])) it.category = m[0]; draw(); }
          };
        });
        B.querySelectorAll('[data-del]').forEach((el) => el.onclick = () => { cs.items.splice(+el.dataset.del, 1); draw(); });
        $('cAdd').onclick = () => { cs.items.push({ category: 'Material', name: '', unit: '', qty: 0, rate: 0 }); draw(); };
        $('cImport').onclick = () => {
          $('cPaste').value.split(/\r?\n/).map((l) => l.split(/\t|,/).map((x) => x.trim())).filter((r) => r[0]).forEach((r) => {
            const m = market.find((x) => x[1].toLowerCase() === r[0].toLowerCase());
            cs.items.push({ category: m ? m[0] : 'Material', name: r[0], unit: r[1] || (m ? m[2] : ''), qty: num(r[2]), rate: r[3] !== undefined && r[3] !== '' ? num(r[3]) : (m ? num(m[3]) : 0) });
          });
          draw();
        };
        $('admSave').onclick = () => save('costing', cs, () => { KE.admin.costing = JSON.parse(JSON.stringify(cs)); });
        $('cArea').oninput = () => { proj = null; $('cProj').value = ''; calc(); };
        KE.api.get('/api/projects').then((list) => {
          $('cProj').innerHTML = '<option value="">– none –</option>' + list.map((p) => `<option value="${p.id}">${esc(p.estimate_no)} – ${esc(p.client_name)}</option>`).join('');
          $('cProj').onchange = (e) => { proj = list.find((p) => String(p.id) === e.target.value) || null; if (proj) $('cArea').value = proj.totals.area; calc(); };
        });
        calc();
      };
      draw();
    },
    async users() {
      const list = await KE.api.get('/api/admin/users');
      $('adminBody').innerHTML = `<h2>Users</h2><table><thead><tr><th>Username</th><th>Name</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>${list.map((u) => `<tr><td>${esc(u.username)}</td><td>${esc(u.name)}</td><td>${u.role}</td><td>${u.active ? 'Active' : 'Disabled'}</td><td><button class="small secondary" data-pw="${u.id}">Reset Password</button> <button class="small danger" data-del="${u.id}">Delete</button></td></tr>`).join('')}</tbody></table>
        <h3>Add User</h3><div class="grid"><div><label>Username</label><input id="nuUser"></div><div><label>Name</label><input id="nuName"></div><div><label>Role</label><select id="nuRole"><option value="staff">Staff (no rate changes)</option><option value="admin">Admin</option></select></div><div><label>Password (min 8)</label><input id="nuPass" type="password"></div></div>
        <div class="actions"><button id="nuAdd">Add User</button>${msg()}</div>`;
      $('nuAdd').onclick = async () => { try { await KE.api.post('/api/admin/users', { username: $('nuUser').value, name: $('nuName').value, role: $('nuRole').value, password: $('nuPass').value }); RENDER.users(); } catch (e) { setMsg(e.message); } };
      $('adminBody').querySelectorAll('[data-del]').forEach((b) => b.onclick = async () => { if (!confirm('Permanently delete this user?')) return; try { await KE.api.del('/api/admin/users/' + b.dataset.del); RENDER.users(); } catch (e) { setMsg(e.message); } });
      $('adminBody').querySelectorAll('[data-pw]').forEach((b) => b.onclick = async () => { const pw = prompt('New password (minimum 8 characters):'); if (!pw) return; try { await KE.api.put('/api/admin/users/' + b.dataset.pw, { password: pw }); setMsg('Password reset.', true); } catch (e) { setMsg(e.message); } });
    },
    async audit() {
      const rows = await KE.api.get('/api/admin/audit');
      $('adminBody').innerHTML = `<h2>Audit Log (last 200)</h2><div class="scroll"><table><thead><tr><th>Time</th><th>User</th><th>Action</th><th>Item</th></tr></thead><tbody>${rows.map((r) => `<tr><td>${esc(r.at)}</td><td>${esc(r.actor)}</td><td>${esc(r.action)}</td><td>${esc((r.entity || '') + ' ' + (r.entity_id || ''))}</td></tr>`).join('')}</tbody></table></div>`;
    },
  };
})();
</script>
<script>/* Application shell: login, navigation, projects, estimator form, review + print. */
(function () {
  const C = KCalc, $ = (id) => document.getElementById(id), esc = (s) => KE.esc(s);
  const emptyForm = () => ({
    id: null, estimate_no: '', quotation_no: '', workorder_no: '', boq_no: '', client_name: '', client_mobile: '', client_address: '', site: '',
    project_type: 'Residential Building', package: 'Standard', future_plan: '', requirement: '', status: 'draft', revision: 0, quote_date: new Date().toISOString().slice(0, 10), boq_data: {},
    config: { levels: 1, mode: 'quick', basis: 'components', floorArea: 0, works: { st: true, ci: true, fi: true }, extras: {}, floors: [{ area: 0, st: true, ci: true, fi: true }] },
  });
  KE.dirty = false;
  KE.markDirty = () => { KE.dirty = true; $('saveMsg').textContent = 'Unsaved changes'; };

  /* ------------------------------------------------------------- navigation */
  let current = 'projects';
  function showTab(id, push = true) {
    if (push && id !== current) history.pushState({ tab: id }, '', '#' + id);
    current = id;
    document.querySelectorAll('.tab').forEach((t) => t.classList.toggle('active', t.id === id));
    document.querySelectorAll('#mainNav button[data-tab]').forEach((b) => b.classList.toggle('active', b.dataset.tab === id || (id === 'estdoc' && b.dataset.tab === 'est')));
    window.scrollTo(0, 0);
    if (id === 'projects') loadProjects();
    if (id === 'admin') KE.adminOpen();
    if (id === 'documents') loadDocs();
  }
  window.addEventListener('popstate', (e) => {
    const tab = (e.state && e.state.tab) || (location.hash ? location.hash.slice(1) : 'projects');
    if (document.getElementById(tab)) showTab(tab, false);
  });
  KE.showTab = showTab;
  document.querySelectorAll('[data-tab],[data-go]').forEach((b) => b.addEventListener('click', () => {
    const id = b.dataset.tab || b.dataset.go;
    if (isStaff() && ['workorder', 'boq'].includes(id)) return;
    if (['quotation', 'workorder', 'boq', 'pricelist'].includes(id) && !KE.form) return showTab('projects');
    showTab(id);
  }));

  /* ------------------------------------------------------------- staff limits (the server enforces the same rules) */
  const isStaff = () => KE.user && KE.user.role !== 'admin';
  function applyRole() {
    const staff = isStaff();
    ['workorder', 'boq'].forEach((t) => document.querySelectorAll('#mainNav [data-tab="' + t + '"], [data-print="' + t + '"], #docTypeBtns [data-dt="' + t + '"]').forEach((el) => { el.hidden = staff; }));
    document.querySelectorAll('[data-print="all"]').forEach((el) => { el.hidden = staff; });
    $('docBy').hidden = staff;
    $('docHint').textContent = staff ? 'Your own saved and printed Estimates and Quotations are kept here exactly as issued.'
      : 'Every document saved or printed by any user is kept here, section-wise, exactly as it was issued.';
    if (staff && ['workorder', 'boq'].includes(docType)) docType = 'quotation';
  }

  /* ------------------------------------------------------------- login */
  async function boot() {
    try {
      const data = await KE.api.get('/api/bootstrap');
      KE.user = data.user; KE.master = data.master; KE.admin = data.admin || null;
      $('login').hidden = true; $('app').hidden = false;
      $('who').textContent = data.user.name + ' (' + data.user.role + ')';
      $('adminBtn').hidden = data.user.role !== 'admin';
      $('pwBanner').hidden = !data.user.mustChange || !!data.user.is_sso;
      const acctBtn = document.querySelector('[data-tab="account"]');
      if (acctBtn) acctBtn.hidden = !!data.user.is_sso;
      if (data.user.is_sso && $('account')) $('account').innerHTML = '<div class="panel" style="max-width:480px"><h1>Account</h1><p class="hint">You are signed in via CRM SSO. Password management is handled in your CRM.</p></div>';
      applyRole();
      await KE.loadTemplates();
      KE.form = emptyForm(); KE.project = null;
      KE.renderAll(); KE.renderEstimatorUI();
      showTab('projects');
      handleHash();
    } catch (e) {
      console.error('BOOT ERROR:', e);
      if (!KE.user) { $('app').hidden = true; $('login').hidden = false; }
    }
  }
  $('lgBtn').onclick = async () => {
    $('lgErr').textContent = '';
    try { await KE.api.post('/api/login', { username: $('lgUser').value, password: $('lgPass').value }); location.reload(); }
    catch (e) { $('lgErr').textContent = e.message; }
  };
  $('lgPass').addEventListener('keydown', (e) => { if (e.key === 'Enter') $('lgBtn').click(); });
  $('logoutBtn').onclick = async () => { try { await KE.api.post('/api/logout'); } finally { location.hash = ''; location.reload(); } };
  $('pwSave').onclick = async () => {
    try { await KE.api.post('/api/account/password', { current_password: $('pwCur').value, new_password: $('pwNew').value }); $('pwMsg').style.color = '#1c6b2a'; $('pwMsg').textContent = 'Password updated.'; $('pwBanner').hidden = true; $('pwCur').value = $('pwNew').value = ''; }
    catch (e) { $('pwMsg').style.color = ''; $('pwMsg').textContent = e.message; }
  };

  /* ------------------------------------------------------------- projects list */
  let searchTimer;
  $('projSearch').addEventListener('input', () => { clearTimeout(searchTimer); searchTimer = setTimeout(loadProjects, 250); });
  async function loadProjects() {
    const rows = await KE.api.get('/api/projects?q=' + encodeURIComponent($('projSearch').value.trim()));
    $('projRows').innerHTML = rows.map((p) => `<tr><td><b>${esc(p.estimate_no)}</b></td><td>${KE.fmtDate(p.quote_date)}</td><td>${esc(p.client_name)}<br><span class="hint">${esc(p.client_mobile)}</span></td><td>${esc(p.site)}</td>
      <td>${C.configText(p.config.levels)} · ${esc(p.package)}</td><td class="num">${C.inrPlain(p.totals.area)}</td><td class="num">${C.inrPlain(p.totals.total)}</td>
      <td><span class="chip ${p.status}">${p.status === 'approved' ? 'Approved' : 'Draft'}${p.revision ? ' · Rev ' + String(p.revision).padStart(2, '0') : ''}</span></td><td>${esc(p.created_by)}</td>
      <td><button class="small" data-open="${p.id}">Open</button></td></tr>`).join('') || '<tr><td colspan="10" class="center hint">No projects yet. Click “+ New Project”.</td></tr>';
    $('projRows').querySelectorAll('[data-open]').forEach((b) => b.addEventListener('click', () => openProject(b.dataset.open)));
    if (KE.user && KE.user.role === 'admin') {
      let menu = document.getElementById('projCtxMenu');
      if (!menu) {
        menu = document.createElement('div');
        menu.id = 'projCtxMenu';
        menu.style.cssText = 'position:fixed;z-index:9999;background:#fff;border:1px solid #cbd3da;border-radius:4px;box-shadow:0 4px 12px #0002;padding:4px 0;display:none;min-width:120px';
        menu.innerHTML = '<button id="projCtxDel" class="danger small" style="width:100%;text-align:left;border-radius:0;padding:7px 12px">Delete</button>';
        document.body.appendChild(menu);
        document.addEventListener('click', () => { menu.style.display = 'none'; });
      }
      $('projRows').querySelectorAll('tr').forEach((tr) => {
        const btn = tr.querySelector('[data-open]');
        if (!btn) return;
        tr.addEventListener('contextmenu', (e) => {
          e.preventDefault();
          menu.style.left = e.clientX + 'px';
          menu.style.top = e.clientY + 'px';
          menu.style.display = 'block';
          document.getElementById('projCtxDel').onclick = async () => {
            menu.style.display = 'none';
            if (!confirm('Permanently delete this project?')) return;
            await KE.api.del('/api/projects/' + encodeURIComponent(btn.dataset.open));
            loadProjects();
          };
        });
      });
    }
  }
  async function confirmLeave() { return !KE.dirty || confirm('There are unsaved changes. Leave without saving?'); }
  $('newProjectBtn').onclick = async () => {
    if (!(await confirmLeave())) return;
    KE.project = null; KE.form = emptyForm(); KE.dirty = false; $('saveMsg').textContent = '';
    try { const r = await KE.api.get('/api/projects/next-number'); if (r && r.estimate_no) KE.form.estimate_no = r.estimate_no; } catch (e) {}
    KE.buildFloors(1); KE.renderAll(); showTab('est');
  };
  async function openProject(id) {
    if (!(await confirmLeave())) return;
    const p = await KE.api.get('/api/projects/' + encodeURIComponent(id));
    setProject(p); showTab('est');
  }
  function setProject(p) {
    KE.project = p; KE.form = JSON.parse(JSON.stringify(p));
    KE.dirty = false; $('saveMsg').textContent = '';
    KE.renderAll();
  }
  function handleHash() {
    const m = location.hash.match(/project=([^&]+)(?:&doc=(\w+))?/);
    if (!m) return;
    KE.api.get('/api/projects/' + encodeURIComponent(decodeURIComponent(m[1]))).then((p) => {
      setProject(p);
      const doc = { estimate: 'estdoc', quotation: 'quotation', workorder: 'workorder', boq: 'boq', pricelist: 'pricelist' }[m[2]];
      showTab(doc || 'est');
    }).catch(() => {});
  }

  /* ------------------------------------------------------------- estimator form */
  KE.buildFloors = function (levels) {
    const cfg = KE.form.config, old = cfg.floors || [];
    cfg.levels = levels;
    cfg.floors = Array.from({ length: levels }, (_, i) => old[i] || { area: 0, st: true, ci: true, fi: true });
  };
  let renderTimer;
  function changed() { KE.markDirty(); clearTimeout(renderTimer); renderTimer = setTimeout(() => KE.renderAll(), 120); }

  document.querySelectorAll('[data-f]').forEach((el) => el.addEventListener('input', () => { KE.form[el.dataset.f] = el.value; changed(); }));
  $('fLevels').onchange = (e) => { KE.buildFloors(+e.target.value); changed(); };
  $('fMode').onchange = (e) => { KE.form.config.mode = e.target.value; changed(); };   // floor-wise grid is filled in by the user – nothing is divided automatically
  $('fBasis').onchange = (e) => { KE.form.config.basis = e.target.value; changed(); };
  $('fFloorArea').addEventListener('input', (e) => { KE.form.config.floorArea = Number(e.target.value) || 0; changed(); });
  [['wSt', 'st'], ['wCi', 'ci'], ['wFi', 'fi']].forEach(([id, k]) => { $(id).onchange = (e) => { const c = KE.form.config; c.works = c.works || { st: true, ci: true, fi: true }; c.works[k] = e.target.checked; changed(); }; });

  /* ---- Foundation & additional works: one dropdown per group, rates come from the Extras master ---- */
  function renderExtras() {
    const m = KE.activeMaster(), cfg = KE.form.config, grid = $('extrasGrid');
    cfg.extras = cfg.extras || {};
    const sig = JSON.stringify(m.extras.map((g) => [g.id, g.label, g.options.map((o) => [o.id, o.label, o.rate, o.basis, o.unit])]));
    if (grid.dataset.sig !== sig) {
      grid.dataset.sig = sig;
      const rateTxt = (o) => (o.basis === 'job' ? C.inr(o.rate) + ' lump sum' : C.inr(o.rate) + '/' + String(o.unit || 'unit').replace(/^per\s+/i, ''));
      grid.innerHTML = m.extras.map((g) => `<div><label>${esc(g.label)}</label><select data-xg="${esc(g.id)}"><option value="">Not Included</option>${g.options.map((o) =>
        `<option value="${esc(o.id)}" ${o.rate > 0 ? '' : 'disabled'}>${esc(o.label)} – ${o.rate > 0 ? rateTxt(o) : 'rate not set'}</option>`).join('')}</select>
        <div data-xq="${esc(g.id)}" hidden><label data-xl></label><input type="number" min="0" step="any" data-xi><div class="hint" data-xw></div></div></div>`).join('');
      grid.querySelectorAll('select').forEach((sel) => sel.addEventListener('change', () => {
        const id = sel.dataset.xg;
        const ex = (KE.form.config.extras = KE.form.config.extras || {});   // always the current project (the grid is built once)
        if (!sel.value) delete ex[id]; else ex[id] = { option: sel.value, qty: 0 };
        changed();
      }));
      grid.querySelectorAll('[data-xi]').forEach((inp) => inp.addEventListener('input', () => {
        const id = inp.closest('[data-xq]').dataset.xq, ex = KE.form.config.extras || {}; if (ex[id]) ex[id].qty = Number(inp.value) || 0; changed();
      }));
    }
    m.extras.forEach((g) => {
      const sel = grid.querySelector(`select[data-xg="${g.id}"]`), box = grid.querySelector(`[data-xq="${g.id}"]`); if (!sel) return;
      const s = cfg.extras[g.id]; const o = s && g.options.find((x) => x.id === s.option);
      sel.value = o ? o.id : '';
      box.hidden = !o;
      if (o) {
        const inp = box.querySelector('[data-xi]');
        box.querySelector('[data-xl]').textContent = o.basis === 'ground' ? 'Area (sq.ft.) – default: Ground Floor area' : o.basis === 'job' ? 'Number of jobs – default 1' : 'Quantity (' + (String(o.unit || 'nos').replace(/^per\s+/i, '')) + ')';
        inp.placeholder = o.basis === 'ground' ? C.inrPlain(KE.calc.ground) : o.basis === 'job' ? '1' : 'Enter quantity';
        if (document.activeElement !== inp) inp.value = s.qty || '';
        const mm = /^fnd_g(\d+)$/.exec(o.id);
        box.querySelector('[data-xw]').textContent = mm && +mm[1] !== cfg.levels - 1 ? 'Note: this option is for G+' + mm[1] + ' but the building selected is ' + KE.calc.configText + '.' : '';
      }
    });
  }

  KE.renderEstimatorUI = function () {
    const f = KE.form; if (!f) return;
    const cfg = f.config, lockedNow = f.status === 'approved';
    $('fEstNo').value = f.estimate_no || '(assigned on save)';
    $('fDate').value = KE.fmtDate(f.quote_date);
    $('fRev').value = String(f.revision || 0).padStart(2, '0');
    $('fStatus').innerHTML = `<span class="chip ${f.status}">${f.status === 'approved' ? 'Approved – Locked' : 'Draft'}</span>`;
    document.querySelectorAll('[data-f]').forEach((el) => { if (el !== document.activeElement) el.value = f[el.dataset.f] || ''; });
    $('fLevels').value = cfg.levels; $('fMode').value = cfg.mode; $('fBasis').value = cfg.basis;
    if (document.activeElement !== $('fFloorArea')) $('fFloorArea').value = cfg.floorArea || '';
    $('totalAreaNote').textContent = C.inrPlain(KE.calc.area) + ' sq.ft.  (' + KE.calc.configText + (cfg.levels > 1 ? ' – ' + cfg.levels + ' floors × ' + C.inrPlain(cfg.floorArea || 0) : '') + ')';
    const wk = cfg.works || { st: true, ci: true, fi: true };
    $('wSt').checked = wk.st !== false; $('wCi').checked = wk.ci !== false; $('wFi').checked = wk.fi !== false;
    $('normalBox').hidden = cfg.mode !== 'normal';
    renderExtras();
    $('areaPanel').hidden = cfg.mode === 'custom'; $('floorPanel').hidden = cfg.mode !== 'custom';
    $('estErr').textContent = '';
    // floor grid
    const calc = KE.calc, eff = C.effectiveFloors(cfg);
    const body = $('floorRows');
    if (!body.dataset.sig || body.dataset.sig !== cfg.levels + cfg.mode + lockedNow) {
      body.dataset.sig = cfg.levels + cfg.mode + lockedNow;
      body.innerHTML = eff.map((fl, i) => `<tr><td>${fl.name}</td><td><input type="number" min="0" data-fl="${i}" data-k="area" ${lockedNow ? 'disabled' : ''}></td>` +
        ['st', 'ci', 'fi'].map((k) => `<td><div class="work-cell"><input type="checkbox" data-fl="${i}" data-k="${k}" ${lockedNow ? 'disabled' : ''}><input type="number" min="0" data-fl="${i}" data-k="${k}Area" placeholder="${fl.area || 0}" title="Custom area (sq.ft.) — leave blank to use floor area" ${lockedNow ? 'disabled' : ''}></div></td>`).join('') + `<td class="num" id="flAmt${i}"></td></tr>`).join('');
      body.querySelectorAll('input').forEach((el) => el.addEventListener('input', () => {
        const c = KE.form.config;
        if (!Array.isArray(c.floors)) c.floors = [];
        const idx = +el.dataset.fl;
        if (!c.floors[idx]) c.floors[idx] = {};
        const fl = c.floors[idx];
        const k = el.dataset.k;
        if (el.type === 'checkbox') fl[k] = el.checked;
        else if (k.endsWith('Area')) {
          if (el.value === '') delete fl[k];
          else fl[k] = Math.max(0, Number(el.value) || 0);
        } else {
          fl[k] = Math.max(0, Number(el.value) || 0);
        }
        changed();
      }));
    }
    body.querySelectorAll('input').forEach((el) => {
      const idx = +el.dataset.fl;
      const fl = eff[idx];
      const rawFl = (cfg.floors && cfg.floors[idx]) || {};
      const k = el.dataset.k;
      if (el.type === 'checkbox') {
        el.checked = !!fl[k];
      } else if (k.endsWith('Area')) {
        const wk = k.slice(0, 2);
        el.placeholder = fl.area || 0;
        el.disabled = lockedNow || !fl[wk];
        if (el !== document.activeElement) {
          el.value = rawFl[k] != null && rawFl[k] !== '' ? rawFl[k] : '';
        }
      } else if (el !== document.activeElement) {
        el.value = fl.area;
      }
    });
    calc.floors.forEach((r, i) => { const c = $('flAmt' + i); if (c) c.textContent = C.inr(r.amount); });
    $('sumArea').textContent = C.inrPlain(calc.area) + ' sq.ft.';
    $('sumConstruction').textContent = C.inr(calc.construction);
    $('sumExtras').textContent = C.inr(calc.extrasTotal);
    $('sumTotal').textContent = C.inr(calc.total);
    KE.floorTable('uiFloorHead', 'uiFloorRows', 'uiFloorFoot');
    // lock state of form
    document.querySelectorAll('#est [data-f],#est select,#fFloorArea,.ck,#extrasGrid input').forEach((el) => { el.disabled = lockedNow; });
    $('saveBtn').disabled = lockedNow;
    $('approveBtn').disabled = lockedNow || !f.id;
    $('unlockBtn').hidden = !(lockedNow && KE.user && KE.user.role === 'admin');
    document.querySelectorAll('[data-print]').forEach((b) => { b.disabled = !f.id && b.dataset.print !== 'pricelist'; });   // the price list needs no project
    if (KE.renderCostPanel) KE.renderCostPanel();
  };

  async function saveProject() {
    const f = KE.form;
    if (!String(f.client_name).trim()) { $('estErr').textContent = 'Client name is required.'; throw new Error('client'); }
    const body = { client_name: f.client_name, client_mobile: f.client_mobile, client_address: f.client_address, site: f.site, project_type: f.project_type, package: f.package, future_plan: f.future_plan, requirement: f.requirement, config: f.config, boq_data: f.boq_data };
    const p = f.id ? await KE.api.put('/api/projects/' + f.id, body) : await KE.api.post('/api/projects', body);
    setProject(p); $('saveMsg').textContent = 'Saved ' + p.estimate_no;
    return p;
  }
  $('saveBtn').onclick = () => saveProject().catch((e) => { if (e.message !== 'client') $('estErr').textContent = e.message; });
  $('approveBtn').onclick = async () => {
    if (!confirm('Approve and lock this project? Rates and documents will be frozen until admin unlocks.')) return;
    try { if (KE.dirty) await saveProject(); setProject(await KE.api.post('/api/projects/' + KE.form.id + '/approve')); } catch (e) { $('estErr').textContent = e.message; }
  };
  $('unlockBtn').onclick = async () => {
    if (!confirm('Unlock for revision? The revision number will increase.')) return;
    try { setProject(await KE.api.post('/api/projects/' + KE.form.id + '/unlock')); } catch (e) { $('estErr').textContent = e.message; }
  };

  /* ------------------------------------------------------------- review + print */
  let reviewDoc = null;
  const SECTIONS = { estimate: ['estdoc'], quotation: ['quotation'], workorder: ['workorder'], boq: ['boq'], pricelist: ['pricelist'], all: ['quotation', 'workorder', 'boq'] };
  const TITLES = { estimate: 'ESTIMATE – 1 PAGE', quotation: 'QUOTATION', workorder: 'WORK ORDER / AGREEMENT', boq: 'BILL OF QUANTITIES', pricelist: 'PRICE LIST', all: 'QUOTATION + WORK ORDER + BOQ' };
  async function openReview(which) {
    if (isStaff() && ['workorder', 'boq', 'all'].includes(which)) return;
    try {
      if (which !== 'pricelist' && (KE.dirty || !KE.form.id)) await saveProject();
      else if (which === 'pricelist' && !KE.form.id) { /* price list needs no project */ }
    } catch (e) { if (e.message !== 'client') $('estErr').textContent = e.message; showTab('est'); return; }
    reviewDoc = which;
    document.body.classList.add('review-mode');
    document.querySelectorAll('.tab').forEach((t) => t.classList.remove('review-target', 'active'));
    SECTIONS[which].forEach((id) => $(id).classList.add('review-target'));
    $('reviewTitle').textContent = 'PRINT REVIEW – ' + TITLES[which];
    window.scrollTo(0, 0);
  }
  function closeReview() {
    document.body.classList.remove('review-mode');
    document.querySelectorAll('.tab').forEach((t) => t.classList.remove('review-target'));
    showTab(current);
  }
  document.querySelectorAll('[data-print]').forEach((b) => b.addEventListener('click', () => openReview(b.dataset.print)));
  $('reviewBack').onclick = closeReview;
  /* ---- capture each document exactly as shown, so it can be stored and re-printed later ---- */
  const DOC_SECTION = { estimate: 'estdocDoc', quotation: 'quotationDoc', workorder: 'workorderDoc', boq: 'boqDoc' };
  function captureDoc(type) {
    const src = document.getElementById(DOC_SECTION[type]);
    const clone = src.cloneNode(true);
    clone.querySelectorAll('input:not([type=checkbox]),textarea').forEach((el) => {
      const sp = document.createElement('span'); sp.className = 'sv' + (el.classList.contains('fill') ? ' fill' : ''); sp.textContent = el.value; el.replaceWith(sp);
    });
    clone.querySelectorAll('input,select,button').forEach((x) => x.remove());
    clone.querySelectorAll('[contenteditable]').forEach((x) => x.removeAttribute('contenteditable'));
    clone.querySelectorAll('.lastprint').forEach((x) => x.classList.remove('lastprint'));
    return clone.innerHTML;
  }
  async function storeDocs(which, action) {
    if (!KE.form.id) return 0;
    const types = which === 'all' ? ['quotation', 'workorder', 'boq'] : (DOC_SECTION[which] ? [which] : []);
    let n = 0;
    for (const t of types) {
      try { await KE.api.post('/api/projects/' + KE.form.id + '/documents', { type: t, action, html: captureDoc(t) }); n++; } catch (e) { alert('Could not store ' + t + ': ' + e.message); }
    }
    return n;
  }
  $('reviewSave').onclick = async () => {
    const n = await storeDocs(reviewDoc, 'save');
    if (n) alert(n + ' document' + (n > 1 ? 's' : '') + ' saved. Find ' + (n > 1 ? 'them' : 'it') + ' under Documents.');
  };
  $('reviewPrint').onclick = async () => {
    const which = reviewDoc; if (!which) return;
    await storeDocs(which, 'print');          // every print is also kept in Documents
    document.body.classList.remove('review-mode');
    document.body.classList.add('print-' + which);
    KE.preparePrint();
    const done = () => {
      window.removeEventListener('afterprint', done);
      document.body.classList.remove('print-' + which); KE.cleanupPrint();
      document.querySelectorAll('.tab').forEach((t) => t.classList.remove('review-target'));
      showTab(current);
    };
    window.addEventListener('afterprint', done);
    setTimeout(() => window.print(), 50);
  };

  /* ---- Documents tab (section-wise) ---- */
  var docType = 'quotation', docTimer;
  const TYPE_LABEL = { estimate: 'Estimate', quotation: 'Quotation', workorder: 'Work Order / Agreement', boq: 'BOQ' };
  const when = (s) => new Date(String(s).replace(' ', 'T') + 'Z').toLocaleString('en-IN');
  document.querySelectorAll('#docTypeBtns [data-dt]').forEach((b) => b.addEventListener('click', () => { docType = b.dataset.dt; loadDocs(); }));
  $('docSearch').addEventListener('input', () => { clearTimeout(docTimer); docTimer = setTimeout(loadDocs, 250); });
  async function loadDocs() {
    document.querySelectorAll('#docTypeBtns [data-dt]').forEach((b) => b.classList.toggle('active', b.dataset.dt === docType));
    loadStats();
    const rows = await KE.api.get('/api/documents?type=' + docType + '&q=' + encodeURIComponent($('docSearch').value.trim()) + '&by=' + encodeURIComponent($('docBy').value));
    $('docRows').innerHTML = rows.map((d) => `<tr><td><b>${esc(d.doc_no)}</b></td><td>${esc(d.client_name)}<br><span class="hint">${esc(d.client_mobile)}</span></td><td>${esc(d.site)}</td>
      <td>${String(d.revision).padStart(2, '0')}</td><td>${d.action === 'print' ? 'Printed' : 'Saved'}</td><td>${esc(d.created_by)}</td><td>${when(d.created_at)}</td>
      <td><button class="small" data-view="${d.id}">View / Print</button></td></tr>`).join('') ||
      `<tr><td colspan="8" class="center hint">No ${TYPE_LABEL[docType].toLowerCase()} saved yet.</td></tr>`;
    $('docRows').querySelectorAll('[data-view]').forEach((b) => b.addEventListener('click', () => viewDoc(b.dataset.view)));
    let docMenu = document.getElementById('docCtxMenu');
    if (!docMenu) {
      docMenu = document.createElement('div');
      docMenu.id = 'docCtxMenu';
      docMenu.style.cssText = 'position:fixed;z-index:9999;background:#fff;border:1px solid #cbd3da;border-radius:4px;box-shadow:0 4px 12px #0002;padding:4px 0;display:none;min-width:120px';
      docMenu.innerHTML = '<button id="docCtxDel" class="danger small" style="width:100%;text-align:left;border-radius:0;padding:7px 12px">Delete</button>';
      document.body.appendChild(docMenu);
      document.addEventListener('click', () => { docMenu.style.display = 'none'; });
    }
    $('docRows').querySelectorAll('tr').forEach((tr) => {
      const btn = tr.querySelector('[data-view]');
      if (!btn) return;
      tr.addEventListener('contextmenu', (e) => {
        e.preventDefault();
        docMenu.style.left = e.clientX + 'px';
        docMenu.style.top = e.clientY + 'px';
        docMenu.style.display = 'block';
        document.getElementById('docCtxDel').onclick = async () => {
          docMenu.style.display = 'none';
          if (!confirm('Permanently delete this document?')) return;
          await KE.api.del('/api/documents/' + encodeURIComponent(btn.dataset.view));
          loadDocs();
        };
      });
    });
  }
  $('stRange').onchange = () => loadStats();
  $('docBy').onchange = () => loadDocs();
  async function loadStats() {
    const rows = await KE.api.get('/api/stats?range=' + $('stRange').value);
    const types = isStaff() ? ['estimate', 'quotation'] : ['estimate', 'quotation', 'workorder', 'boq'];
    const users = [...new Set(rows.map((r) => r.user))].sort();
    if (isStaff() && !users.length) users.push(KE.user.username);
    $('stHead').innerHTML = '<tr><th>User</th>' + types.map((t) => `<th>${TYPE_LABEL[t].split(' /')[0]}s – clients (printed / saved)</th>`).join('') + '</tr>';
    $('stRows').innerHTML = users.map((u) => `<tr><td><b>${esc(u)}</b></td>` + types.map((t) => {
      const r = rows.find((x) => x.user === u && x.type === t);
      return `<td>${r ? `<b>${r.clients}</b> (${r.printed} / ${r.saved})` : '0'}</td>`;
    }).join('') + '</tr>').join('') || `<tr><td colspan="${types.length + 1}" class="center hint">No work recorded in this period.</td></tr>`;
    if (!isStaff()) {
      const cur = $('docBy').value, all = [...new Set(users.concat(cur ? [cur] : []))];
      $('docBy').innerHTML = '<option value="">All staff</option>' + all.map((u) => `<option ${u === cur ? 'selected' : ''}>${esc(u)}</option>`).join('');
    }
  }
  async function viewDoc(id) {
    const d = await KE.api.get('/api/documents/' + id);
    $('dvTitle').textContent = TYPE_LABEL[d.type] + ' ' + d.doc_no + ' – ' + d.client_name + ' (' + (d.action === 'print' ? 'printed' : 'saved') + ' ' + when(d.created_at) + ')';
    const f = $('docFrame');
    f.srcdoc = '<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="/css/app.css"><style>body{background:#dfe3e7;margin:0}</style></head><body><div class="document">' + d.html + '</div></body></html>';
    f.onload = () => { f.style.height = (f.contentDocument.documentElement.scrollHeight + 10) + 'px'; };
    showTab('docviewer');
  }
  $('dvBack').onclick = () => showTab('documents');
  $('dvPrint').onclick = () => {
    const w = $('docFrame').contentWindow, sheets = w.document.querySelectorAll('.sheet');
    if (sheets.length) sheets[sheets.length - 1].classList.add('lastprint');
    w.focus(); w.print();
  };

  /* ---- admin-only internal cost for the open project ---- */
  KE.costFor = function (area) {
    const c = KE.admin && KE.admin.costing; if (!c || !c.items.length) return null;
    const base = c.items.reduce((s, i) => s + i.qty * i.rate, 0);
    const per = base / c.baseArea;
    return { per, cost: per * area };
  };
  KE.renderCostPanel = function () {
    const r = KE.user && KE.user.role === 'admin' ? KE.costFor(KE.calc.area) : null;
    $('costPanel').hidden = !r;
    if (!r) return;
    $('ccCost').textContent = C.inr(r.cost); $('ccPer').textContent = C.inr(r.per);
    $('ccQuote').textContent = C.inr(KE.calc.construction);
    const profit = KE.calc.construction - r.cost, pct = KE.calc.construction ? profit / KE.calc.construction * 100 : 0;
    $('ccProfit').textContent = C.inr(profit) + ' (' + pct.toFixed(1) + '%)';
    $('ccProfit').style.color = profit < 0 ? '#a32121' : '';
  };

  window.addEventListener('beforeunload', (e) => { if (KE.dirty) { e.preventDefault(); e.returnValue = ''; } });

  boot();
})();
</script>
</body></html>