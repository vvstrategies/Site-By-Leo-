# Ambiente (Windows 11, Git Bash/PowerShell)

Já instalados na máquina do usuário: **Node 24, ffmpeg, Python 3.12, PHP 8.3 via winget** (sem admin), Git, Claude in Chrome (navegador deviceId `7635edbc-112d-4c19-bbaf-e5e8f018c883` = "Browser 2"; use `select_browser`).
PHP: `C:\Users\joaov\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe` (defina `PHP_BIN` ou ponha no PATH). Se faltar: `winget install PHP.PHP.8.3`.

## Rodar o site (uma vez, em segundo plano, **pelo orquestrador**; dentro de `site/`)
```bash
export PATH="/c/Users/joaov/AppData/Local/Microsoft/WinGet/Packages/PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe:$PATH"
npm install && npx playwright install chromium        # uma vez
npm run serve                                          # http://localhost:8080
npx tailwindcss -i assets/src/css/app.css -o public/assets/dist/app.css --watch=always
npx esbuild assets/src/js/app.js --bundle --format=iife --target=es2019 --outfile=public/assets/dist/app.js --watch=forever
```
Não use `npm run watch:*` (morrem sem stdin). Build final: `npm run build`. `.env` só com linhas `CHAVE=valor` (`APP_NOINDEX=1` em teste).
Subagentes **não** sobem servidor nem rodam build: o watch recompila.

## Cuidados
- **Memória:** o Windows já derrubou servidor/watchers por falta de RAM. Não deixe vários Chromium abertos; use `--paralelo=2` no `checar.mjs` se a máquina estiver lenta; desligue o servidor ao fim do dia.
- **Git Bash converte `/rota` em `C:/Program Files/Git/rota`:** os scripts corrigem, ou use `MSYS_NO_PATHCONV=1` / PowerShell.
- **Limite de 5 h / semanal:** grave estado a cada tarefa (`PROGRESSO.md`); se o limite cortar, a próxima sessão retoma pelo arquivo. Não relance revisor duplicado.
- Scripts: `tools/LEIA-ME.md` (shot, checar, frames, img.py, og.mjs). Pasta de saída: `_handoff/shots/<tarefa>/`.
- **Disco E: só ~12 GB livres.** Converter mídia direto para `site/public/...`, sem cópias intermediárias grandes. Arquivo morto (nada apagado): `E:\Apps\_arquivo\site-by-leo-kit\`.
- Mídia do cliente: HEIC via `pillow-heif` (`tools/img.py`); vídeo de iPhone provavelmente HDR → tonemap para SDR no ffmpeg.
