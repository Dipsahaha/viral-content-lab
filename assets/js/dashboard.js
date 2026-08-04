/* ============================================================
   Viral Content Lab — Dashboard JS (dashboard.js)
   Handles: tool switching, AI generation, history, stats
   ============================================================ */

// ── Tool Configuration ───────────────────────────────────────
const TOOLS = {
  'overview': { label: 'Overview', icon: '🏠' },
  'viral-ideas': {
    label: 'Viral Idea Generator', icon: '⚡',
    fields: [
      { name: 'niche',       label: 'Your Niche / Topic',  type: 'text',   required: true, placeholder: 'e.g. fitness, personal finance, cooking' },
      { name: 'platform',    label: 'Platform',            type: 'select', required: true,
        options: ['TikTok','YouTube Shorts','Instagram Reels','YouTube','Twitter/X','LinkedIn','Pinterest'] },
      { name: 'contentType', label: 'Content Type',        type: 'select',
        options: ['educational','entertainment','controversial','personal story','listicle','challenge','review'] },
      { name: 'tone',        label: 'Tone & Style',        type: 'select',
        options: ['entertaining and energetic','authoritative and educational','relatable and authentic','provocative and bold','funny and humorous','inspirational'] },
      { name: 'count',       label: 'Number of Ideas',     type: 'number', min: 3, max: 10, value: 5 },
    ],
    tips: ['Be specific: "keto for beginners" > "health"', 'Controversial types get higher reach — be bold!', 'Generate multiple batches and pick the best'],
    gradient: 'grad-1',
  },
  'hook-generator': {
    label: 'Hook Generator', icon: '📈',
    fields: [
      { name: 'topic',    label: 'Video / Content Topic', type: 'text',   required: true, placeholder: 'e.g. How I paid off $50k debt in 2 years' },
      { name: 'platform', label: 'Platform',              type: 'select', options: ['TikTok','YouTube Shorts','Instagram Reels','YouTube','Podcast'] },
      { name: 'hookType', label: 'Hook Style',            type: 'select', options: ['mixed','curiosity-driven','controversial','story-based','value-driven','question-based'] },
      { name: 'audience', label: 'Target Audience',       type: 'text',   placeholder: 'e.g. millennials with student debt' },
    ],
    tips: ['Best hooks create a "curiosity gap"', 'Numbers get 2× more clicks (7 reasons, 30 days)', '"POV:" hooks dominate TikTok + Reels'],
    gradient: 'grad-2',
  },
  'script-generator': {
    label: 'Script Generator', icon: '📄',
    fields: [
      { name: 'topic',    label: 'Video Topic or Title', type: 'text',   required: true, placeholder: 'e.g. 5 morning habits that changed my life' },
      { name: 'platform', label: 'Platform',             type: 'select', options: ['TikTok','YouTube Shorts','Instagram Reels','YouTube','Podcast segment'] },
      { name: 'duration', label: 'Target Duration',      type: 'select', options: ['15 seconds','30 seconds','60 seconds','3 minutes','5-7 minutes','10+ minutes'] },
      { name: 'style',    label: 'Script Style',         type: 'select', options: ['educational-entertainment','storytelling','listicle','documentary','comedy','motivational'] },
      { name: 'cta',      label: 'Call to Action',       type: 'text',   placeholder: 'e.g. follow for more, link in bio' },
    ],
    tips: ['First 3 seconds decide everything', 'Write how you talk — contractions are good!', 'End with a comment question to boost engagement 10×'],
    gradient: 'grad-3',
  },
  'thumbnail-ideas': {
    label: 'Thumbnail Ideas', icon: '🖼️',
    fields: [
      { name: 'title',   label: 'Video Title or Topic', type: 'text',   required: true, placeholder: 'e.g. I Quit My $200k Job to Travel' },
      { name: 'niche',   label: 'Channel Niche',        type: 'text',   placeholder: 'e.g. travel vlog, personal finance' },
      { name: 'emotion', label: 'Target Emotion',       type: 'select', options: ['curiosity','shock/surprise','excitement','fear/urgency','inspiration','humor'] },
      { name: 'style',   label: 'Visual Style',         type: 'select', options: ['bold high-contrast','clean minimal','lifestyle authentic','bright colorful','dark dramatic'] },
    ],
    tips: ['Faces with extreme expressions outperform objects 3×', 'Red + yellow = highest contrast on YouTube', 'Text must be readable at 100px wide (mobile)'],
    gradient: 'grad-4',
  },
  'seo-optimizer': {
    label: 'SEO & Description Optimizer', icon: '🔍',
    fields: [
      { name: 'title',    label: 'Video Title or Topic', type: 'text',   required: true, placeholder: 'e.g. My 5 AM Morning Routine' },
      { name: 'platform', label: 'Platform',             type: 'select', required: true, options: ['YouTube','TikTok','Instagram Reels','Pinterest'] },
      { name: 'keywords', label: 'Target Keywords',      type: 'text',   placeholder: 'e.g. morning routine, productivity, 5am club' },
    ],
    tips: ['Include specific keywords you want to rank for', 'YouTube descriptions drive massive SEO value', 'Always pin a comment to double engagement'],
    gradient: 'grad-2',
  },
  'viral-score': {
    label: 'Viral Score Analyzer', icon: '📊',
    fields: [
      { name: 'content',     label: 'Content to Analyze', type: 'textarea', required: true, rows: 6, placeholder: 'Paste your hook, title, description, caption, or script here...' },
      { name: 'platform',    label: 'Target Platform',    type: 'select', options: ['TikTok','YouTube Shorts','Instagram Reels','YouTube','Twitter/X','LinkedIn'] },
      { name: 'contentType', label: 'Content Type',       type: 'select', options: ['hook/title','caption','script','concept','tweet'] },
    ],
    tips: ['Analyze hooks BEFORE scripting', 'Aim for 75+ to post, 90+ to run ads', 'Run the optimized version back through to verify'],
    gradient: 'grad-5',
  },
  'short-form': {
    label: 'Short-form Generator', icon: '📱',
    fields: [
      { name: 'topic',    label: 'Content Topic',  type: 'text',   required: true, placeholder: 'e.g. productivity tips for remote workers' },
      { name: 'platform', label: 'Platform(s)',    type: 'select', options: ['Twitter/X and LinkedIn','Instagram','Twitter/X','LinkedIn','Facebook','all platforms'] },
      { name: 'formats',  label: 'Content Formats',type: 'select', options: ['tweet, caption, LinkedIn post, carousel intro','tweet thread','carousel slide copy','instagram caption','LinkedIn thought leadership'] },
      { name: 'count',    label: 'Number of Posts',type: 'number', min: 3, max: 10, value: 5 },
    ],
    tips: ['Posts should work standalone — no context needed', 'End with a question to maximize comments', 'LinkedIn posts with line breaks get 3× more engagement'],
    gradient: 'grad-6',
  },
};

const State = {
  activeTool: 'overview',
  stats: { total: 0, thisWeek: 0, today: 0, remaining: 30, byTool: {} },
  loading: false,
  historyFilter: 'all', 
  historyItems: [],
};

const $ = id => document.getElementById(id);
const $$ = sel => document.querySelectorAll(sel);

function switchTool(toolId) {
  State.activeTool = toolId;
  $$('.nav-item[data-tool]').forEach(item => item.classList.toggle('active', item.dataset.tool === toolId));
  $$('.tool-panel').forEach(panel => panel.classList.toggle('active', panel.id === 'panel-' + toolId));
  closeMobileSidebar();
  if (toolId !== 'overview') renderToolForm(toolId);
}

function renderToolForm(toolId) {
  const tool      = TOOLS[toolId];
  const container = $('form-' + toolId);
  if (!container || container.dataset.rendered) return;

  let html = '';
  tool.fields.forEach(field => {
    const req = field.required ? '<span style="color:var(--brand)">*</span>' : '';
    html += `<div class="form-group"><label class="field-label">${field.label} ${req}</label>`;

    let defaultVal = field.value || '';
    
    if (window.UserBrand && !defaultVal) {
        if (['niche', 'topic', 'audience', 'title'].includes(field.name)) {
            defaultVal = window.UserBrand;
        } else if (field.name === 'content') {
            defaultVal = `[My Brand Profile: ${window.UserBrand}]\n\n`;
        }
    }

    if (field.type === 'select') {
      html += `<select name="${field.name}" class="field">
        <option value="">Select...</option>
        ${field.options.map(o => `<option value="${o}">${o}</option>`).join('')}
      </select>`;
    } else if (field.type === 'textarea') {
      html += `<textarea name="${field.name}" class="field" rows="${field.rows || 4}" ${field.required ? 'required' : ''} placeholder="${field.placeholder || ''}" style="resize:vertical">${defaultVal}</textarea>`;
    } else if (field.type === 'number') {
      html += `<input type="number" name="${field.name}" class="field" min="${field.min||1}" max="${field.max||100}" value="${defaultVal}" placeholder="${field.placeholder||''}">`;
    } else {
      html += `<input type="text" name="${field.name}" class="field" ${field.required ? 'required' : ''} placeholder="${field.placeholder || ''}" value="${defaultVal}">`;
    }
    html += `</div>`;
  });

  container.innerHTML = html;
  container.dataset.rendered = '1';
}

async function generateContent(toolId) {
  if (State.loading) return;
  const tool    = TOOLS[toolId];
  const formEl  = $('form-' + toolId);

  if (!formEl) return;
  const formData = {};
  
  formEl.querySelectorAll('[name]').forEach(el => {
    if (el.value.trim()) formData[el.name] = el.value.trim();
  });
  
  // Grab the chosen language
  const langEl = $('lang-' + toolId);
  formData.language = langEl ? langEl.value : 'English';
  formData.tool = toolId;

  const missing = tool.fields.filter(f => f.required && !formData[f.name]);
  if (missing.length) { Toast.error(`Please fill in: ${missing.map(f => f.label).join(', ')}`); return; }

  State.loading = true;
  const btn = $('gen-btn-' + toolId);
  if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner spinner-sm" style="display:inline-block;margin-right:6px"></span>Connecting AI...'; }

  showOutputState(toolId, 'loading');

  try {
    const response = await fetch('api/generate.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });

    const contentType = response.headers.get('content-type');
    if (contentType && contentType.includes('application/json')) {
      const errData = await response.json();
      throw new Error(errData.error || 'Generation failed.');
    }

    showOutputState(toolId, 'result');
    const textEl = $('output-text-' + toolId);
    textEl.textContent = ''; 

    const reader = response.body.getReader();
    const decoder = new TextDecoder();
    let fullText = '';
    let buffer = '';

    while (true) {
      const { value, done } = await reader.read();
      if (done) break;
      buffer += decoder.decode(value, { stream: true });

      let boundary = buffer.indexOf('\n\n');
      while (boundary !== -1) {
        const eventStr = buffer.slice(0, boundary).trim();
        buffer = buffer.slice(boundary + 2);

        if (eventStr.startsWith('data: ')) {
          const jsonStr = eventStr.slice(6);
          if (jsonStr === '[DONE]') break;
          try {
            const data = JSON.parse(jsonStr);
            if (data.error) throw new Error(data.error);
            if (data.chunk) {
              fullText += data.chunk;
              textEl.textContent = fullText;
            }
          } catch(e) {}
        }
        boundary = buffer.indexOf('\n\n');
      }
    }

    if (!fullText) throw new Error('AI returned an empty response.');

    State.stats.total++;
    State.stats.today++;
    State.stats.thisWeek++;
    if (State.stats.remaining > 0 && State.stats.remaining !== 'Unlimited') State.stats.remaining--;
    updateStatsDisplay();

    Toast.success('Content generated! ✦');
  } catch (err) {
    showOutputState(toolId, 'empty');
    Toast.error(err.message || 'Generation failed.');
  } finally {
    State.loading = false;
    if (btn) { btn.disabled = false; btn.innerHTML = '✦ Generate'; }
  }
}

function showOutputState(toolId, state) {
  const loading = $('output-loading-' + toolId);
  const result  = $('output-result-' + toolId);
  const empty   = $('output-empty-' + toolId);

  if (loading) { loading.classList.toggle('show', state === 'loading'); loading.style.display = state === 'loading' ? 'flex' : 'none'; }
  if (result)  { result.classList.toggle('show', state === 'result'); result.style.display = state === 'result' ? 'block' : 'none'; }
  if (empty)   { empty.classList.toggle('show', state === 'empty'); empty.style.display = state === 'empty' ? 'flex' : 'none'; }

  ['copy-btn-','csv-btn-','dl-btn-','clear-btn-'].forEach(prefix => {
    const btn = $(prefix + toolId);
    if (btn) btn.style.display = state === 'result' ? '' : 'none';
  });
}

async function loadStats() {
  try {
    const data = await API.get('api/stats.php');
    State.stats = { ...State.stats, ...data };
    updateStatsDisplay();
  } catch (e) {}
}

function updateStatsDisplay() {
  const els = {
    'stat-total':   State.stats.total,
    'stat-week':    State.stats.thisWeek,
    'stat-today':   State.stats.today,
    'stat-remain':  State.stats.remaining,
  };
  Object.entries(els).forEach(([id, val]) => {
    const el = $(id);
    if (el) el.textContent = val ?? '—';
  });
}

async function loadHistory() {
  const container = $('history-list');
  if (!container) return;

  $('tab-all').style.borderColor = State.historyFilter === 'all' ? 'var(--brand)' : 'var(--border)';
  $('tab-all').style.color = State.historyFilter === 'all' ? 'var(--brand)' : 'var(--text2)';
  $('tab-favorites').style.borderColor = State.historyFilter === 'favorites' ? 'var(--brand)' : 'var(--border)';
  $('tab-favorites').style.color = State.historyFilter === 'favorites' ? 'var(--brand)' : 'var(--text2)';

  container.innerHTML = '<div style="color:var(--muted);font-size:0.875rem;padding:1rem">Loading history...</div>';

  try {
    const data = await API.get(`api/history.php?limit=25&filter=${State.historyFilter}`);
    if (!data.history || data.history.length === 0) {
      State.historyItems = [];
      container.innerHTML = `<div style="color:var(--muted);font-size:0.875rem;padding:1rem;text-align:center">${State.historyFilter === 'favorites' ? 'No favorites yet.' : 'No generations yet.'}</div>`;
      return;
    }

    State.historyItems = data.history;

    const toolLabels = {
      'viral-ideas': '⚡ Viral Ideas', 'hook-generator': '📈 Hooks',
      'script-generator': '📄 Script', 'thumbnail-ideas': '🖼️ Thumbnails',
      'seo-optimizer': '🔍 SEO Optimizer', 'viral-score': '📊 Viral Score', 'short-form': '📱 Short-form',
    };

    container.innerHTML = data.history.map(item => {
      let inputData = {};
      try { inputData = (typeof item.input_data === 'string') ? JSON.parse(item.input_data) : (item.input_data || {}); } catch(e) {}
      
      const mainInput = inputData.niche || inputData.topic || inputData.title || inputData.content || '';
      const preview   = mainInput ? mainInput.substring(0, 60) + (mainInput.length > 60 ? '...' : '') : 'No preview';
      
      const safeDateStr = (item.created_at || '').replace(' ', 'T');
      const date      = safeDateStr ? new Date(safeDateStr).toLocaleDateString() : 'Unknown';
      const starIcon  = item.is_favorite == 1 ? '⭐' : '☆';

      return `<div class="card p-3 mb-2 flex items-center justify-between gap-3" style="border-radius:10px">
        <div class="flex items-center gap-3 flex-1 min-width-0">
          <span style="font-size:1.1rem;flex-shrink:0">${(toolLabels[item.tool_type] || item.tool_type).split(' ')[0]}</span>
          <div style="min-width:0">
            <div class="text-sm font-semibold truncate">${toolLabels[item.tool_type] || item.tool_type}</div>
            <div class="text-xs truncate" style="color:var(--muted)">${preview}</div>
          </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <span class="text-xs" style="color:var(--muted)">${date}</span>
          <button onclick="shareGeneration(${item.id}, this)" class="btn btn-ghost btn-sm" style="padding:0.25rem 0.5rem;color:var(--brand)" title="Share Link">🔗</button>
          <button onclick="toggleFavorite(${item.id}, this)" class="btn btn-ghost btn-sm" style="padding:0.25rem 0.5rem;color:#f59e0b;font-size:1.1rem;" title="Favorite">${starIcon}</button>
          <button onclick="downloadHistoryPDF(${item.id}, this)" class="btn btn-ghost btn-sm" style="padding:0.25rem 0.5rem;color:var(--text)" title="Download PDF">💾</button>
        </div>
      </div>`;
    }).join('');
  } catch (e) {
    container.innerHTML = '<div style="color:#ef4444;font-size:0.875rem;padding:1rem">Failed to load history.</div>';
  }
}

async function toggleFavorite(id, btn) {
    try {
        const res = await API.post('api/history.php', { action: 'toggle_favorite', id: id });
        btn.innerHTML = res.is_favorite ? '⭐' : '☆';
        Toast.success(res.is_favorite ? 'Added to favorites' : 'Removed from favorites');
        if (State.historyFilter === 'favorites' && res.is_favorite === 0) {
            btn.closest('.card').remove();
        }
    } catch(e) { Toast.error('Failed to update favorite.'); }
}

async function shareGeneration(id, btn) {
    try {
        const res = await API.post('api/history.php', { action: 'generate_share', id: id });
        navigator.clipboard.writeText(res.share_url);
        Toast.success('Share link copied to clipboard! 🔗');
    } catch(e) { Toast.error('Failed to generate link.'); }
}

function downloadOutput(toolId) {
  const textEl = $('output-text-' + toolId);
  if (!textEl || !textEl.textContent) { Toast.error('Nothing to download.'); return; }
  
  const toolName = TOOLS[toolId] ? TOOLS[toolId].label : 'Tool';

  const element = document.createElement('div');
  element.innerHTML = `
    <div style="font-family: Arial, sans-serif; padding: 30px; color: #111;">
      <div style="border-bottom: 2px solid #ff3d33; padding-bottom: 10px; margin-bottom: 20px;">
        <h1 style="margin: 0; color: #ff3d33; font-size: 22px;">Viral Content Lab</h1>
        <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">Generated with ${toolName}</p>
      </div>
      <div style="font-size: 14px; line-height: 1.7; white-space: pre-wrap; word-break: break-word;">${textEl.textContent}</div>
    </div>
  `;

  const opt = {
    margin:       [0.5, 0.5, 0.5, 0.5],
    filename:     `vcl-${toolId}-${Date.now()}.pdf`,
    image:        { type: 'jpeg', quality: 0.98 },
    html2canvas:  { scale: 2, useCORS: true },
    jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
  };

  Toast.info('Generating beautiful PDF...');
  
  if (typeof html2pdf !== 'undefined') {
      html2pdf().set(opt).from(element).save().then(() => {
        Toast.success('Saved as PDF!');
      }).catch(e => {
        Toast.error('PDF generation failed.');
      });
  } else {
      Toast.error('PDF library not loaded.');
  }
}

// ── NEW: Export to CSV ──────────────────────────────────────
function downloadCSV(toolId) {
  const textEl = $('output-text-' + toolId);
  if (!textEl || !textEl.textContent) { Toast.error('Nothing to download.'); return; }
  
  // Format the text into a single CSV cell to preserve all line breaks perfectly
  let csvContent = "Generated Content\n";
  let safeText = textEl.textContent.replace(/"/g, '""'); // Escape existing quotes
  csvContent += `"${safeText}"`;

  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const url  = URL.createObjectURL(blob);
  const a    = document.createElement('a');
  a.href     = url;
  a.download = `vcl-export-${toolId}-${Date.now()}.csv`;
  a.click();
  URL.revokeObjectURL(url);
  Toast.success('Saved as CSV!');
}

function downloadHistoryPDF(id) {
  const item = State.historyItems.find(i => i.id === id);
  if (!item || !item.output_data) { Toast.error('No content to download.'); return; }

  const toolName = TOOLS[item.tool_type] ? TOOLS[item.tool_type].label : item.tool_type;

  const element = document.createElement('div');
  element.innerHTML = `
    <div style="font-family: Arial, sans-serif; padding: 30px; color: #111;">
      <div style="border-bottom: 2px solid #ff3d33; padding-bottom: 10px; margin-bottom: 20px;">
        <h1 style="margin: 0; color: #ff3d33; font-size: 22px;">Viral Content Lab</h1>
        <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">Generated with ${toolName}</p>
      </div>
      <div style="font-size: 14px; line-height: 1.7; white-space: pre-wrap; word-break: break-word;">${item.output_data}</div>
    </div>
  `;

  const opt = {
    margin:       [0.5, 0.5, 0.5, 0.5],
    filename:     `vcl-history-${item.id}.pdf`,
    image:        { type: 'jpeg', quality: 0.98 },
    html2canvas:  { scale: 2, useCORS: true },
    jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
  };

  Toast.info('Generating beautiful PDF...');
  
  if (typeof html2pdf !== 'undefined') {
      html2pdf().set(opt).from(element).save().then(() => {
        Toast.success('Saved as PDF!');
      }).catch(e => {
        Toast.error('PDF generation failed.');
      });
  } else {
      Toast.error('PDF library not loaded.');
  }
}

async function checkAIStatus() {
  const pill = $('ai-status');
  if (!pill) return;
  pill.className = 'ai-status-pill checking';
  pill.innerHTML = '<span class="status-dot checking"></span> Checking AI...';
  try {
    await API.get('api/stats.php');
    pill.className = 'ai-status-pill online';
    pill.innerHTML = '<span class="status-dot online"></span>AI Online';
  } catch (e) {
    pill.className = 'ai-status-pill offline';
    pill.innerHTML = '<span class="status-dot offline"></span> Not connected';
  }
}

function copyOutput(toolId) {
  const textEl = $('output-text-' + toolId);
  if (!textEl || !textEl.textContent) { Toast.error('Nothing to copy.'); return; }
  const btn = $('copy-btn-' + toolId);
  copyText(textEl.textContent, btn);
}

function clearOutput(toolId) { showOutputState(toolId, 'empty'); }

function openMobileSidebar() {
  $('sidebar').classList.add('open');
  $('sidebar-overlay').classList.add('show');
}
function closeMobileSidebar() {
  const s = $('sidebar');
  const o = $('sidebar-overlay');
  if (s) s.classList.remove('open');
  if (o) o.classList.remove('show');
}

async function doLogout() {
  try { await API.post('api/logout.php', {}); } catch(e) {}
  window.location.href = 'index.php';
}

document.addEventListener('DOMContentLoaded', () => {
  $$('[data-tool]').forEach(item => {
    item.addEventListener('click', () => switchTool(item.dataset.tool));
  });
  $('sidebar-overlay')?.addEventListener('click', closeMobileSidebar);
  $('menu-btn')?.addEventListener('click', openMobileSidebar);

  switchTool('overview');
  loadStats();
  loadHistory();
  checkAIStatus();
});