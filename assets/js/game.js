'use strict';
(() => {
  const $ = id => document.getElementById(id);
  let state = null, csrf = '', busy = false;
  function button(label, fn, className = '') {
    const b = document.createElement('button'); b.type = 'button'; b.textContent = label;
    b.className = className; b.disabled = busy; b.addEventListener('click', fn); return b;
  }
  function text(tag, value, cls) { const el = document.createElement(tag); el.textContent = value; if (cls) el.className = cls; return el; }
  function render() {
    if (!state) return;
    $('title').textContent = state.title; $('subtitle').textContent = state.subtitle;
    $('scene-image').src = state.scene; $('scene').dataset.atmosphere = state.atmosphere;
    $('room-label').textContent = '01 / ' + state.title;
    $('speaker').textContent = state.ending ? 'AUSGANG · ' + state.ending : state.speaker;
    $('line').textContent = state.line + (state.feedback ? '\n\n' + state.feedback : '');
    $('leave').disabled = busy || !!state.ending; $('reset').disabled = busy;
    $('choices').replaceChildren(...state.choices.map(c => button(c.label, () => act('choose', c.id))));
    $('hotspots').replaceChildren(...state.objects.map(o => {
      const b = button(o.label, () => act('inspect', o.id), 'hotspot' + (o.found ? ' found' : ''));
      // Coordinates are data-driven; position via CSS variables on stylesheet-free DOM.
      b.style.left = o.x + '%'; b.style.top = o.y + '%';
      return b;
    }));
    $('progress').textContent = state.clues.length + ' Entdeckungen';
    $('clues').replaceChildren(...state.clues.map(c => {
      const d = document.createElement('article'); d.className = 'clue';
      d.append(text('h3', c.title), text('p', c.text)); return d;
    }));
    $('puzzles').replaceChildren(...state.puzzles.map(p => button(p.label, () => act('combine', p.id), 'combine')));
    if (state.notice) $('status').textContent = state.notice;
  }
  async function request(type, id = '') {
    if (busy) return;
    busy = true; render(); $('status').textContent = '…';
    try {
      const options = type ? {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-Token':csrf}, body:JSON.stringify({type,id,revision:state.revision})} : {};
      const response = await fetch('api/game.php', {cache:'no-store', credentials:'same-origin', ...options});
      const data = await response.json();
      if (data.state) { state = data.state; csrf = data.csrf; }
      if (!response.ok) throw new Error(data.error || 'Anfrage fehlgeschlagen.');
      $('status').textContent = data.state.notice || '';
    } catch (e) { $('status').textContent = e.message || 'Verbindung fehlgeschlagen.'; }
    finally { busy = false; const status = $('status').textContent; render(); if (status) $('status').textContent = status; }
  }
  function act(type,id) { if (state) request(type,id); }
  $('leave').addEventListener('click', () => act('leave'));
  $('reset').addEventListener('click', () => { if (window.confirm('Diesen Raum neu beginnen?')) act('reset'); });
  request();
})();
