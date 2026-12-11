@php
    // Nodo web que atendió la petición (indicador de balanceo)
    $node = gethostname();

    // Base de LECTURA (slave) — se consulta el PDO de lectura real
    try {
        $readNode = DB::connection('mysql')->getReadPdo()->query('select @@hostname')->fetchColumn();
    } catch (\Throwable $e) {
        $readNode = '—';
    }

    // Base de ESCRITURA (master) — se consulta el PDO de escritura real
    try {
        $writeNode = DB::connection('mysql')->getPdo()->query('select @@hostname')->fetchColumn();
    } catch (\Throwable $e) {
        $writeNode = '—';
    }
@endphp

<div style="position:fixed;bottom:14px;left:14px;z-index:9999;display:flex;flex-wrap:wrap;gap:8px;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;font-weight:600;max-width:calc(100% - 28px);">

  {{-- Nodo web (balanceo) --}}
  <span style="display:inline-flex;align-items:center;gap:7px;padding:6px 12px;background:#1e1b2e;color:#fff;border-radius:9999px;box-shadow:0 4px 12px rgba(0,0,0,.2);">
    <span style="position:relative;display:inline-flex;width:8px;height:8px;">
      <span style="position:absolute;inset:0;border-radius:50%;background:#34d399;opacity:.65;animation:srvping 1.6s cubic-bezier(0,0,.2,1) infinite;"></span>
      <span style="position:relative;width:8px;height:8px;border-radius:50%;background:#10b981;"></span>
    </span>
    <span style="color:#a78bfa;">nodo web</span>&nbsp;{{ $node }}
  </span>

  {{-- Base de lectura (slave) --}}
  <span style="display:inline-flex;align-items:center;gap:7px;padding:6px 12px;background:#fff;color:#047857;border:1px solid #d1fae5;border-radius:9999px;box-shadow:0 2px 10px rgba(0,0,0,.06);">
    <span style="color:#059669;">lee de</span>&nbsp;{{ $readNode }}
  </span>

  {{-- Base de escritura (master) --}}
  <span style="display:inline-flex;align-items:center;gap:7px;padding:6px 12px;background:#fff;color:#b45309;border:1px solid #fde68a;border-radius:9999px;box-shadow:0 2px 10px rgba(0,0,0,.06);">
    <span style="color:#d97706;">escribe en</span>&nbsp;{{ $writeNode }}
  </span>

</div>

<style>@keyframes srvping{75%,100%{transform:scale(2.3);opacity:0;}}</style>
