@php
    $sid   = config('app.server_id');
    $label = $sid && $sid !== '?' ? $sid : gethostname();
    $node  = gethostname();
@endphp

{{-- Etiqueta de entorno (abajo a la izquierda) --}}
<div style="position:fixed;bottom:14px;left:14px;z-index:9999;display:flex;align-items:center;gap:7px;padding:5px 11px;background:#fff;border:1px solid #ece9f5;border-radius:9999px;box-shadow:0 2px 10px rgba(76,29,149,.10);font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;font-weight:600;color:#6d28d9;">
  <span style="width:7px;height:7px;border-radius:50%;background:#7c3aed;"></span>
  {{ $label }}
</div>

{{-- Nodo que atendió la petición — indicador de balanceo (abajo a la derecha) --}}
<div style="position:fixed;bottom:14px;right:14px;z-index:9999;display:flex;align-items:center;gap:9px;padding:7px 13px;background:#1e1b2e;border-radius:9999px;box-shadow:0 6px 16px rgba(0,0,0,.28);font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;font-weight:600;color:#fff;">
  <span style="position:relative;display:inline-flex;width:8px;height:8px;">
    <span style="position:absolute;inset:0;border-radius:50%;background:#34d399;opacity:.65;animation:srvping 1.6s cubic-bezier(0,0,.2,1) infinite;"></span>
    <span style="position:relative;width:8px;height:8px;border-radius:50%;background:#10b981;"></span>
  </span>
  <span style="color:#a78bfa;">node</span> {{ $node }}
</div>

<style>@keyframes srvping{75%,100%{transform:scale(2.3);opacity:0;}}</style>
