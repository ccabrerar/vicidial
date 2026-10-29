# optimizations

Versiones optimizadas, para probar por separado del resto del código, de:

| Archivo | Original | Se instala en |
|---|---|---|
| `AST_VDauto_dial.pl` | `bin/AST_VDauto_dial.pl` | `$PATHhome` (normalmente `/usr/share/astguiclient`) |
| `agi-VDAD_ALL_outbound.agi` | `agi/agi-VDAD_ALL_outbound.agi` | `$PATHagi` (normalmente `/var/lib/asterisk/agi-bin`) |

Mismos nombres y mismos argumentos que los originales, así que el plan de marcación (8370, 8369, `agi-set_variables.agi`, etc.) no cambia.
Cada cambio está marcado con `OPT` en el código, y cada optimización tiene un interruptor al inicio del archivo para volver al comportamiento original.

## Lo que NO cambia

- La fórmula de llamadas: `agentes * auto_dial_level` (menos llamadas ya activas, límites de troncales, etc.).
- Estado final `DROP` en `vicidial_log` y `vicidial_list`.
- `length_in_sec` = `drop_call_seconds` (`-1`).
- `stream_file('sip-silence')` antes de transferir la llamada.
- Cambio de CallerID, `vicidial_log_extended`, `vicidial_daily_max_stats` y borrado de `vicidial_auto_calls`.
- Cualquier llamada que no cumpla las condiciones del camino rápido (ver abajo) pasa por el código original del AGI sin modificaciones.

## agi-VDAD_ALL_outbound.agi

**Camino rápido** (`$OPT_FASTPATH = 1`). Se usa cuando se cumple todo esto:

- método `NORMAL`;
- campaña con `drop_call_seconds < 0`, `drop_action = MESSAGE` y `safe_harbor_exten` definido;
- `amd_type` distinto de `KHOMP` y `CPD`;
- sin SIP event logging, sin QueueMetrics y sin Call Quota Lead Ranking activos.

Resultado: 3 lecturas y 4 escrituras (más 1 actualización de máximos si hay un nuevo máximo de llamadas), en lugar de unas 20 consultas. Si falta el registro en `vicidial_auto_calls`, o algo no cumple, continúa con el código original y no se ha escrito nada antes.

Otros cambios:

- `system_settings` y `servers` se leen en una sola consulta.
- El log del AGI (`agi_output = FILE`) se escribe una vez al terminar el proceso en lugar de abrir/cerrar el archivo en cada línea (`$OPT_buffered_logs`).
- En modo log, el AGI atiende `SIGHUP` y sale limpiamente, para no perder el log si el cliente cuelga.

## AST_VDauto_dial.pl

- Logs (`vd_server_logs = Y`): el archivo se mantiene abierto y se vacía una vez por ciclo (`$OPT_buffered_logs`).
- Cache dentro de cada ciclo (`$OPT_cache_per_loop`): overrides de la lista, `dial_timeout`/`drop_call_seconds` de la campaña y canales estacionados (una consulta en lugar de una por llamada).
- Sondeos inactivos cada 10 ciclos (`$OPT_probe_every`): MULTI_LEAD, `na_call_url` y reprogramación automática de callbacks. Si alguno está en uso, se consultan en cada ciclo. Activar uno de ellos puede tardar hasta 10 ciclos (~25 s) en detectarse.
- No escribe `vicidial_lead_24hour_calls` ni `vicidial_(lead|phone_number)_call_daily_counts` mientras `call_limit_24hour` y `daily_call_count_limit` estén en 0 (`$OPT_skip_unused_counts`). Esas tablas solo las consume el hopper cuando esos límites están activos; el reporte de conteos por lista del admin dejará de acumular datos mientras estén apagados.
- Los `print` sin condición del bloque de marcado ahora solo salen con `-debug`.
- `$useJAMdebugFILE` queda vacío (consulta y archivo de depuración en cada ciclo).

## Prueba

Estas versiones se validaron con `perl -c` y con una prueba simulada del AGI (base de datos y Asterisk simulados). **No se han probado contra una base de datos ni un Asterisk reales.** Haz la primera prueba con una campaña de poco volumen.

```bash
# 1. Respaldar los originales
cp $PATHhome/AST_VDauto_dial.pl $PATHhome/AST_VDauto_dial.pl.orig
cp $PATHagi/agi-VDAD_ALL_outbound.agi $PATHagi/agi-VDAD_ALL_outbound.agi.orig

# 2. Instalar
cp optimizations/AST_VDauto_dial.pl $PATHhome/AST_VDauto_dial.pl
cp optimizations/agi-VDAD_ALL_outbound.agi $PATHagi/agi-VDAD_ALL_outbound.agi
chmod 755 $PATHhome/AST_VDauto_dial.pl $PATHagi/agi-VDAD_ALL_outbound.agi

# 3. Reiniciar el marcador de forma segura (ADMIN_keepalive_ALL.pl lo vuelve a levantar)
touch $PATHhome/VDAD.kill
```

El AGI se aplica a las llamadas nuevas sin reiniciar nada. Para volver atrás, restaura los `.orig` y repite el paso 3.

## Verificar

- En `vicidial_log`, las llamadas contestadas deben quedar con `status='DROP'`, `length_in_sec=-1` y `term_reason='QUEUETIMEOUT'`.
- `vicidial_auto_calls` no debe acumular filas `LIVE`.
- El log del dialer (`vdautodial.<fecha>`) debe seguir recibiendo líneas.

## Configuración recomendada (no está en estos archivos)

Tabla `servers`: `vd_server_logs = N` y `agi_output = NONE` quitan por completo la escritura de logs en cada llamada y cada ciclo. Estas versiones reducen su costo, pero no lo eliminan. `outbound_calls_per_second = 9` equivale a ~111 ms de espera entre llamadas; súbelo si el carrier lo permite.
