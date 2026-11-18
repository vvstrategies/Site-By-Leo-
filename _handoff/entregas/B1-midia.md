# B1 item 4 — conversão de mídia (BY LEO)

Data: 18/11/2026. Escopo: só conversão de mídia (fotos e vídeos) e `site/app/data/midia.php`. Nada de servidor, header ou hero.

## Saídas
- Fotos: `site/public/assets/img/home/f01-*.webp` (1200 px) e `f01-*-sm.webp` (800 px). 21 fotos, ids F01–F21. HEIC lido com pillow-heif e orientação EXIF aplicada (verificado: todas saem em pé; F20 é paisagem).
- Vídeos: `site/public/assets/video/home/v01-*.mp4` (H.264 CRF 28, preset medium, yuv420p, `+faststart`, sem áudio, 720x1280, tonemap HLG→SDR com zscale/hable) e `v01-*-poster.webp` (frame a 0,5 s). 22 vídeos, ids V01–V22.
- Manifesto: `site/app/data/midia.php` (`fotos` e `videos`; chaves `src`, `sm`/`poster`, `w`, `h`, `alt` em inglês, `origem`, `orig`, `papel`, `servico` em slug EN, `duracao`, `corte_s`, `mudo`). Lint PHP ok; todos os arquivos referenciados existem.
- Peso: img/home 11 MB; video/home 44 MB. Disco E: tinha ~11,2 GB livres antes; nenhuma cópia intermediária ficou no projeto (temporários só em scratch).
- Pares antes/depois com `ordem_a_confirmar => true` (ordem inferida pelo visual): sótão F04/F05, sala F08/F10 com V13/V14, escada F11/F12, reclinável V09/V10. Confirmar com o Leo antes de publicar.

## Cortes
- Vídeos maiores que 15 s foram cortados para os primeiros 15 s (V04, V09, V13, V16, V17, V22). V21 ficou com 26 s inteiro.

## Decisões e pendências
1. **Logo Mint nos vídeos do Leo (IMG_5014, 5015, 5019): NÃO usados.** O selo verde fica no peito, em movimento, e o enquadramento muda ao longo do clipe. Testei `delogo` numa caixa fixa (720x1280 de referência): a logo continuou visível em vários quadros e a caixa deixou manchas. Recorte simples também não resolve (cortaria o rosto ou o equipamento). Opções para o usuário: (a) gerar o retrato do Leo via Codex CLI (CLAUDE.md §5) para a seção Meet Leo; (b) gravar um clipe novo sem a polo com logo; (c) usar 5015 com a logo coberta por um elemento de design, se ele aceitar. 5019 também tem uma segunda pessoa parcial; não usado.
2. **F809D006 (Mint Condition/marca d'água) excluído**; IMG_4993 usado no lugar (mesma cena, sem marca).
3. **Sazonais excluídos** (árvore de Natal em 4453, 4460, 4560, 4905/4906 é mantido, 4907–4913 excluídos). Decidir se quer o tema de fim de ano.
4. **Par do colchão (5283 → 5291/5292/5293) não usado**: a ordem está marcada "(?)" no inventário. Foto 5283 entra como ANTES sem par.
5. **Privacidade não verificada em resolução cheia:** só olhei os contact sheets. Conferir placas, endereços e porta-retratos em F08–F10, F16 (quarto de menina, 5359), V01 (fundo), V11 e V12. Nenhum rosto de terceiros nos itens usados. Criança: nenhuma visível.
6. **Vídeos de Mint descartados** por qualidade: F809D006, 4535, 4767, 5016, 5002 (foto), 5282.
7. **Checar.mjs:** o LEIA-ME fala em F1–F11 e V1–V16; o conjunto atual tem 21 fotos e 22 vídeos. Ajustar a expectativa do `--midias` ou o número na documentação.
8. **Sem poster de Leo:** os posters são de frame 0,5 s; nenhum tem logo Mint visível (checado no contact sheet).

## Reprodução
Scripts de trabalho ficaram em scratchpad (`fotos.py`, `videos.py`, `gera_midia.py`), não no projeto. ffmpeg: `Gyan.FFmpeg ... ffmpeg-9.0-full_build\bin`. Python com `-I`.
