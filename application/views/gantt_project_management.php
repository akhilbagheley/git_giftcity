<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Project Plan – Gantt</title>
  <link href="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.css" rel="stylesheet" />
  <script src="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.js"></script>
  <!-- Export service (needed for v7; harmless for v8+) -->
  <script src="https://export.dhtmlx.com/gantt/api.js"></script>
  <style>
    /* html, body { height:100%; margin:0; padding:0; font-family:system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; } */
    #gantt_here { width:100%; height: 650px; }
    .gbar { display:flex; gap:8px; align-items:center; padding:10px 12px; background:#f7f9ff; border-bottom:1px solid #e5ecfb; }
    .mode-btn { padding:6px 12px; border:1px solid #c8d6f0; background:#fff; border-radius:6px; cursor:pointer; }
    .mode-btn.active { background:#ffb24a; border-color:#ffb24a; color:#000; font-weight:600; }
    /* .gantt_task_progress { text-align:center; color:#fff; font-weight:bold; } */
    /* #rangeLabel { margin-left:8px; color:#6b7a99; font-size:12px; } */
    .gantt_task_line .bar-label{
        
        position: relative;      /* sits above the progress layer */
        z-index: 2;
        pointer-events: none;    /* don’t block tooltip hover */
        color:#fff;
        font-weight:600;
        padding:0 6px;
        white-space:nowrap;
        overflow:hidden;
        text-overflow:ellipsis;
        text-shadow: 0 1px 1px rgba(0,0,0,.35);
    }
    
    
  </style>
</head>
<body>

<!-- Timeline switch + Export buttons -->
<div class="gbar">
  <strong>Timeline:</strong>
  <button class="mode-btn active" data-mode="month">Month</button>
  <button class="mode-btn" data-mode="quarter">Quarter</button>
  <button class="mode-btn" data-mode="year">Year</button>
  <span id="rangeLabel"></span>

  <div style="margin-left:auto; display:flex; gap:8px;">
    <button class="mode-btn" onclick="downloadPDF()">Download PDF</button>
    <button class="mode-btn" onclick="downloadPNG()">Download PNG</button>
    <button class="mode-btn" onclick="downloadExcel()">Download Excel</button>
  </div>
</div>

<div id="gantt_here"></div>



<script>
  // Enable plugins
  if (window.gantt && gantt.plugins) {
    gantt.plugins({ tooltip: true, export_api: true });
  }

  // ===== helpers for labels =====
  function buildBarLabel(task){
    if (task.timeline && task.timeline.text) return task.timeline.text;
    const act = Math.round((task.progress || 0) * 100);
    const req = (task.requiredProgress != null) ? Math.round(task.requiredProgress * 100) : null;

    const startYMD = task.start_date ? `${task.start_date.getFullYear()}-${String(task.start_date.getMonth()+1).padStart(2,'0')}-${String(task.start_date.getDate()).padStart(2,'0')}` : null;
    const endYMD   = task.end_date   ? `${task.end_date.getFullYear()}-${String(task.end_date.getMonth()+1).padStart(2,'0')}-${String(task.end_date.getDate()).padStart(2,'0')}` : null;
    const datePart = (startYMD && endYMD) ? `${fmtPretty(startYMD)} - ${fmtPretty(endYMD)}` : "";
    return `Actual: ${act}%  , Required: ${req == null ? "-" : req + "%"} ${datePart ? "| Timeline: " + datePart : ""}`;
  }

  // ===== controller data =====
//   const RAW = <//?php echo json_encode($projectData ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    const RAW = <?php echo json_encode($projectData, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?>;
//   const RAW_LINKS = <//?php echo json_encode($ganttLinks ?? [], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?>;
  


  // ===== misc helpers =====
  const MS_PER_DAY = 86400000;
  const MONTHS_SHORT = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
  const pad = n => String(n).padStart(2,'0');

  function ymdFromEpoch(ms){
    if (ms == null || isNaN(ms)) return null;
    const d = new Date(Number(ms));
    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
  }
  function toYMD(s){
    if (!s) return null;
    if (/^\d{4}-\d{2}-\d{2}$/.test(s)) return s;
    const m = s.match(/^(\d{2})-(\d{2})-(\d{4})$/);
    if (m) return `${m[3]}-${m[2]}-${m[1]}`;
    const d = new Date(s);
    if (!isNaN(d)) return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
    return null;
  }
  function daysInclusive(ymdStart, ymdEnd){
    if (!ymdStart || !ymdEnd) return null;
    const d1 = new Date(ymdStart + "T00:00:00");
    const d2 = new Date(ymdEnd   + "T00:00:00");
    return Math.round((d2 - d1)/MS_PER_DAY) + 1;
  }
  function fmtPretty(ymd){
    if (!ymd) return "";
    const d = new Date(ymd + "T00:00:00");
    return `${MONTHS_SHORT[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}`;
  }
  function escapeHtml(s){
    return String(s).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;").replace(/'/g,"&#039;");
  }

  // ===== adapt nested tasks + activities =====
  function adaptTasks(nodes, parentId = 0, out = []){
    (nodes || []).forEach(n => {
      const tl = n.timelines || {};

      const startYMD = ymdFromEpoch(tl.start) || toYMD(tl.task_start_date) || toYMD(n.task_start_date);
      const endYMD   = ymdFromEpoch(tl.end)   || toYMD(tl.task_end_date)   || toYMD(n.task_end_date);

      // normalize 0..1 (backend may send 30 or 0.3)
      const rawActual = Number(tl.actualProgress ?? tl.completed ?? 0);
      const act01 = isFinite(rawActual) ? (rawActual > 1 ? rawActual/100 : rawActual) : 0;

      const rawReq = Number(tl.requiredPercentage ?? 0);
      const req01 = isFinite(rawReq) ? (rawReq > 1 ? rawReq/100 : rawReq) : null;

      const taskId = Number(n.project_task_id);
        const statusColorTask = tl.color || colorFromStatus(tl.status);
      out.push({
        id: taskId,
        text: n.task_title,
        start_date: startYMD,
        end_date:   endYMD,
        duration:   daysInclusive(startYMD, endYMD),
        progress:   act01,                 // 0..1 for DHTMLX
        requiredProgress: req01,           // 0..1 for display
        parent: parentId || 0,
        open: true,
        progressColor: statusColorTask || undefined,
        timeline: {
          text: tl.text || "",
          expectedEndDateValue: tl.expectedEndDateValue || "",
          color: tl.color || null,
          status: tl.status || ""
        }
      });

      // activities
     
      if (Array.isArray(n.activityList) && n.activityList.length){
        n.activityList.forEach(a => {
             
          const aStart = toYMD(a.activity_start_date);
          const aEnd   = toYMD(a.activity_end_date);
          const aProgRaw = Number(a.activity_progress || 0);
          const aProg01  = isFinite(aProgRaw) ? (aProgRaw > 1 ? aProgRaw/100 : aProgRaw) : 0;

          const aReqRaw = Number(a.requiredPercentage);
          const aReq01  = isFinite(aReqRaw) ? (aReqRaw > 1 ? aReqRaw/100 : aReqRaw) : null;
            const statusColorAct = a.color || tl.color || colorFromStatus(a.status);
          out.push({
            id: 'A' + a.project_task_activity_id,
            text: a.activity_title || ('Activity #' + a.project_task_activity_id),
            start_date: aStart,
            end_date:   aEnd,
            duration:   daysInclusive(aStart, aEnd),
            progress:   aProg01,
            requiredProgress: aReq01,
            parent: taskId,
            open: true,
            progressColor: statusColorAct || undefined,
            timeline: {
              text: a.text || "",
              expectedEndDateValue: a.expectedEndDateValue || tl.expectedEndDateValue || "",
              color: a.color || tl.color || null,
              status: a.status || ""
            }
          });
        });
      }

      if (Array.isArray(n.subtasks) && n.subtasks.length){
        adaptTasks(n.subtasks, taskId, out);
      }
    });
    return out;
  }
//   const tasks = { data: adaptTasks(RAW) };
const tasks = {
    data:  adaptTasks(RAW)
    // links: RAW_LINKS
  };

  // ===== gantt config =====
  gantt.config.xml_date = "%Y-%m-%d";
  gantt.config.fit_tasks = true;
  gantt.config.show_progress = true;

  gantt.config.columns = [
    { name:"text", label:"Task / Activity", tree:true, width:280 },
    { name:"start_date", label:"Start", align:"center", width:100 },
    { name:"end_date", label:"End", align:"center", width:100 },
    { name:"duration", label:"Days", align:"center", width:70 }
  ];

  // Bar label
  gantt.templates.task_text = function(start, end, task){
    return '<span class="bar-label">' + escapeHtml(buildBarLabel(task)) + '</span>';
  };

  // Tooltip (as %)
  gantt.templates.tooltip_text = function(start, end, task){
    const act = Math.round((task.progress || 0) * 100);
    const req = (task.requiredProgress != null) ? Math.round(task.requiredProgress * 100) : null;
    const diff = (req == null ? null : (req - act));
    const expected = task.timeline && task.timeline.expectedEndDateValue ? task.timeline.expectedEndDateValue : "";
    const parts = [
      `Actual Progress: ${act}%`,
      `Required Progress: ${req == null ? "-" : req + "%"}`,
      `Difference: ${diff == null ? "-" : diff.toFixed(2) + "%"}`
    ];
    if (expected) parts.push(`Expected End Date: ${expected}`);
    return parts.join("<br>");
  };

  // ===== COLORS (bar + progress) =====
  function colorFromStatus(status){
    switch ((status || "").toLowerCase()){
        case "delayed":   return "#ffa3ac";
        case "ontime":    return "#6cc070";
        case "notstart":  return "#c1c1c1";
        case "completed": return "#4caf50";
        default:          return null;
    }
    }
  function shadeColor(hex, percent){
    if (!hex || !/^#([0-9a-f]{3}|[0-9a-f]{6})$/i.test(hex)) return hex || null;
    let h = hex.replace('#','');
    if (h.length === 3) h = h.split('').map(c=>c+c).join('');
    const num = parseInt(h,16);
    let r = (num>>16)&255, g=(num>>8)&255, b=num&255;
    const f = v => Math.min(255, Math.max(0, Math.round(v + (percent/100)*255)));
    r=f(r); g=f(g); b=f(b);
    return '#' + ((1<<24) + (r<<16) + (g<<8) + b).toString(16).slice(1);
  }
  function getBarColors(task){
    const base = (task.timeline && task.timeline.color) || task.color || colorFromStatus(task.timeline && task.timeline.status || task.status);
    if (!base) return { bar:null, progress:null };
    return { bar: base, progress: shadeColor(base, -18) };
  }
  function applyColors(){
    gantt.eachTask(function(t){
      const node = gantt.getTaskNode(t.id);
      if (!node) return;
      const line = node.querySelector(".gantt_task_line");
      const prog = node.querySelector(".gantt_task_progress");
      const { bar, progress } = getBarColors(t);
      if (line && bar){
        line.style.backgroundColor = bar;
        line.style.borderColor     = bar;
      }
      if (prog && progress){
        prog.style.backgroundColor = progress;
      }
    });
  }
  if (gantt.attachEvent){
    gantt.attachEvent("onGanttRender", applyColors);
    gantt.attachEvent("onAfterTaskAdd", applyColors);
    gantt.attachEvent("onAfterTaskUpdate", applyColors);
    gantt.attachEvent("onAfterTaskDelete", applyColors);
  }

  // Improve label readability
  (function(){
    const style = document.createElement("style");
    style.textContent = `
      .gantt_task_line .bar-label{
        position: relative;
        z-index: 2;
        pointer-events: none;
        color: #fff;
        font-weight: 600;
        padding: 0 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-shadow: 0 1px 1px rgba(0,0,0,.35);
      }
    `;
    document.head.appendChild(style);
  })();

  // ===== init & load =====
  gantt.config.show_links = true;
  gantt.init("gantt_here");
  gantt.parse(tasks);
  applyColors();

  // ===== timeline switcher =====
  function setTimeline(mode){
    const yearRow = { unit:"year", step:1, format:"%Y" };
    if (mode === "month"){
      gantt.config.scales = [ yearRow, { unit:"month", step:1, format:"%M" } ];
      gantt.config.scale_height = 52;
    } else if (mode === "quarter"){
      gantt.config.scales = [ yearRow, { unit:"quarter", step:1, format:d => "Q" + (Math.floor(d.getMonth()/3)+1) } ];
      gantt.config.scale_height = 52;
    } else {
      gantt.config.scales = [ yearRow ];
      gantt.config.scale_height = 28;
    }
    gantt.config.fit_tasks = true;
    gantt.render();
  }
  document.querySelectorAll(".mode-btn[data-mode]").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".mode-btn[data-mode]").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      setTimeline(btn.dataset.mode);
    });
  });
  setTimeline("month");
  window.addEventListener("resize", () => gantt.render());

  // ===== export =====
  window.downloadPDF = function(){
    if (!gantt.exportToPDF){ alert("Export API not available."); return; }
    gantt.exportToPDF({
      name:"project_plan.pdf",
      locale:"en",
      config:{ scales:gantt.config.scales, scale_height:gantt.config.scale_height, columns:gantt.config.columns }
    });
  };
  window.downloadPNG = function(){
    if (!gantt.exportToPNG){ alert("Export API not available."); return; }
    gantt.exportToPNG({
      name:"project_plan.png",
      locale:"en",
      config:{ scales:gantt.config.scales, scale_height:gantt.config.scale_height, columns:gantt.config.columns }
    });
  };
  window.downloadExcel = function(){
    if (!gantt.exportToExcel){ alert("Excel export not available."); return; }
    gantt.exportToExcel({
      name:"project_plan.xlsx",
      columns:[
        { id:"text", header:"Task / Activity" },
        { id:"start_date", header:"Start" },
        { id:"end_date", header:"End" },
        { id:"duration", header:"Duration (days)" },
        { id:"progress", header:"Actual %", template:t => Math.round((t.progress||0)*100) },
        { id:"requiredProgress", header:"Planned %", template:t => t.requiredProgress!=null ? Math.round(t.requiredProgress*100) : "" }
      ]
    });
  };
</script>



</body>
</html>
