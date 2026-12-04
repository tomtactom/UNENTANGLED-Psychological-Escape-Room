// Preferences are local, non-sensitive, and independent of the PHP session.
const KEY = 'unentangled.preferences.v1';
export const defaults = Object.freeze({sound:false, volume:35, motion:'system', markers:true});
export function loadPreferences() {
  try {
    const raw = JSON.parse(localStorage.getItem(KEY) || '{}');
    return {sound:raw.sound===true, volume:Number.isFinite(raw.volume)?Math.max(0,Math.min(100,raw.volume)):35,
      motion:raw.motion==='reduced'?'reduced':'system', markers:raw.markers!==false};
  } catch { return {...defaults}; }
}
export function savePreferences(prefs) { try { localStorage.setItem(KEY, JSON.stringify(prefs)); } catch { /* private browsing */ } }
export function applyPreferences(prefs) {
  document.documentElement.dataset.motion=prefs.motion;
  document.documentElement.dataset.markers=prefs.markers?'on':'off';
}
