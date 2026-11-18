#!/usr/bin/env python3
"""Gera folhas de contato de cliente/midia (fotos HEIC e vídeos MOV).

Saída em _handoff/folhas/:
  fotos_NN.jpg   20 fotos por folha (grade 5 x 4), nome rotulado em cada miniatura
  videos_NN.jpg  12 vídeos por folha (grade 2 x 6), 4 quadros por vídeo (25/50/75/90%)
  _log.txt       lista de arquivos, duração, HDR e erros

Não altera nem move os originais. Quadros temporários ficam em _handoff/folhas/_tmp
e são apagados ao final. Uso (raiz do projeto):  python site/tools/folhas.py
"""
import json
import re
import shutil
import subprocess
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont, ImageOps
import pillow_heif

ROOT = Path(__file__).resolve().parents[2]
MIDIA = ROOT / "cliente" / "midia"
OUT = ROOT / "_handoff" / "folhas"
TMP = OUT / "_tmp"

pillow_heif.register_heif_opener()

FONT_REG = "C:/Windows/Fonts/arial.ttf"
FONT_BOLD = "C:/Windows/Fonts/arialbd.ttf"
HDR_TRANSFERS = ("arib-std-b67", "smpte2084")
PERCENTS = (25, 50, 75, 90)


def font(size, bold=False):
    try:
        return ImageFont.truetype(FONT_BOLD if bold else FONT_REG, size)
    except OSError:
        return ImageFont.load_default(size)


def natural_key(p):
    return [int(t) if t.isdigit() else t.lower() for t in re.split(r"(\d+)", p.name)]


def list_media(ext):
    files = [p for p in MIDIA.rglob("*") if p.is_file() and p.suffix.lower() == ext]
    return sorted(files, key=natural_key)


def fit_into(canvas, im, x, y, w, h):
    """Cola im centralizado dentro da caixa (x, y, w, h), sem cortar."""
    im = im.copy()
    im.thumbnail((w, h), Image.LANCZOS)
    canvas.paste(im, (x + (w - im.width) // 2, y + (h - im.height) // 2))


# ---------------------------------------------------------------- fotos
def sheet_fotos(files, path, errors):
    W, M, G, cols, rows = 1600, 20, 16, 5, 4
    cw = (W - 2 * M - (cols - 1) * G) // cols  # lado da miniatura quadrada
    lab = 34
    ch = cw + lab
    H = 2 * M + rows * ch + (rows - 1) * G
    canvas = Image.new("RGB", (W, H), (18, 18, 18))
    d = ImageDraw.Draw(canvas)
    f_lab = font(20, bold=True)
    f_err = font(22, bold=True)

    for i, p in enumerate(files):
        r, c = divmod(i, cols)
        x = M + c * (cw + G)
        y = M + r * (ch + G)
        d.rectangle([x, y, x + cw - 1, y + cw - 1], fill=(42, 42, 42))
        try:
            with Image.open(p) as im:
                im = ImageOps.exif_transpose(im).convert("RGB")
                fit_into(canvas, im, x, y, cw, cw)
        except Exception as e:  # noqa: BLE001
            errors.append(f"FOTO {p.name}: {e}")
            d.text((x + 10, y + 10), "ERRO", font=f_err, fill=(255, 110, 110))
        label = p.name
        while d.textlength(label, font=f_lab) > cw - 8 and len(label) > 4:
            label = label[:-2] + "."
        tw = d.textlength(label, font=f_lab)
        d.text((x + (cw - tw) / 2, y + cw + 7), label, font=f_lab, fill=(235, 235, 235))

    canvas.save(path, "JPEG", quality=88)


# ---------------------------------------------------------------- vídeos
def probe(p):
    out = subprocess.run(
        ["ffprobe", "-v", "error", "-show_entries",
         "format=duration:stream=codec_type,color_transfer",
         "-of", "json", str(p)],
        capture_output=True, text=True, check=True).stdout
    j = json.loads(out)
    dur = float(j["format"]["duration"])
    transfer = next((s.get("color_transfer") for s in j["streams"]
                     if s.get("codec_type") == "video" and s.get("color_transfer")), "")
    return dur, transfer


def grab(p, t, transfer, out):
    """Extrai um quadro em t segundos. HDR (HLG/PQ) é convertido para SDR com tonemap."""
    if transfer in HDR_TRANSFERS:
        vf = (f"zscale=tin={transfer}:min=bt2020nc:pin=bt2020:rin=tv:t=linear:npl=100,"
              "format=gbrpf32le,zscale=p=bt709,tonemap=tonemap=hable:desat=0:peak=100,"
              "zscale=t=bt709:m=bt709:p=bt709:r=tv,format=yuv420p,scale=-2:540")
    else:
        vf = "scale=-2:540"
    cmd = ["ffmpeg", "-hide_banner", "-loglevel", "error", "-y",
           "-ss", f"{t:.2f}", "-i", str(p), "-frames:v", "1",
           "-vf", vf, "-q:v", "3", str(out)]
    r = subprocess.run(cmd, capture_output=True, text=True)
    if r.returncode == 0 and out.exists():
        return True, ""
    lines = (r.stderr or "").strip().splitlines()
    return False, lines[-1] if lines else "ffmpeg sem quadro"


def sheet_videos(vids, path, log, errors):
    W, M, G, cols, rows = 1600, 20, 16, 2, 6
    cw = (W - 2 * M - (cols - 1) * G) // cols
    band = 44
    fg = 8
    slot_w = (cw - 2 * 8 - 3 * fg) // 4
    slot_h = 340
    ch = band + slot_h + 10
    H = 2 * M + rows * ch + (rows - 1) * G
    canvas = Image.new("RGB", (W, H), (18, 18, 18))
    d = ImageDraw.Draw(canvas)
    f_name = font(22, bold=True)
    f_dur = font(20)
    f_pct = font(16, bold=True)
    f_err = font(18, bold=True)

    for i, p in enumerate(vids):
        r, c = divmod(i, cols)
        x0 = M + c * (cw + G)
        y0 = M + r * (ch + G)
        d.rectangle([x0, y0, x0 + cw - 1, y0 + ch - 1], fill=(30, 30, 30))
        try:
            dur, transfer = probe(p)
        except Exception as e:  # noqa: BLE001
            dur, transfer = 0.0, ""
            errors.append(f"VIDEO {p.name}: ffprobe falhou: {e}")
        mm, ss = divmod(int(round(dur)), 60)
        dur_txt = f"{mm}:{ss:02d}"
        log.append(f"{p.name}\t{dur_txt}\t{'HDR ' + transfer if transfer in HDR_TRANSFERS else 'SDR'}\t{p.relative_to(MIDIA)}")

        name = p.name
        while d.textlength(name, font=f_name) > cw - 130 and len(name) > 4:
            name = name[:-2] + "."
        d.text((x0 + 10, y0 + 10), name, font=f_name, fill=(240, 240, 240))
        dtw = d.textlength(dur_txt, font=f_dur)
        d.text((x0 + cw - 10 - dtw, y0 + 12), dur_txt, font=f_dur, fill=(201, 170, 92))

        for k, pct in enumerate(PERCENTS):
            sx = x0 + 8 + k * (slot_w + fg)
            sy = y0 + band
            d.rectangle([sx, sy, sx + slot_w - 1, sy + slot_h - 1], fill=(44, 44, 44))
            frame = TMP / f"{p.stem}_{p.stat().st_size}_{pct}.jpg"
            ok, msg = (False, "sem duração") if dur <= 0 else grab(p, dur * pct / 100, transfer, frame)
            if ok:
                try:
                    with Image.open(frame) as im:
                        fit_into(canvas, im.convert("RGB"), sx, sy, slot_w, slot_h)
                except Exception as e:  # noqa: BLE001
                    ok, msg = False, str(e)
            if not ok:
                errors.append(f"VIDEO {p.name} @{pct}%: {msg}")
                d.text((sx + 6, sy + 6), "ERRO", font=f_err, fill=(255, 110, 110))
            tag = f"{pct}%"
            d.rectangle([sx + 4, sy + slot_h - 28, sx + 46, sy + slot_h - 6], fill=(0, 0, 0))
            d.text((sx + 9, sy + slot_h - 27), tag, font=f_pct, fill=(255, 255, 255))

    canvas.save(path, "JPEG", quality=88)


# ---------------------------------------------------------------- main
def main():
    OUT.mkdir(parents=True, exist_ok=True)
    TMP.mkdir(parents=True, exist_ok=True)
    errors, log = [], []

    heics = list_media(".heic")
    movs = list_media(".mov")
    log.append(f"FOTOS HEIC: {len(heics)} | VIDEOS MOV: {len(movs)}")
    log.append("--- fotos ---")
    for i in range(0, len(heics), 20):
        chunk = heics[i:i + 20]
        name = OUT / f"fotos_{i // 20 + 1:02d}.jpg"
        print(f"{name.name}: {len(chunk)} fotos", flush=True)
        sheet_fotos(chunk, name, errors)
        log.extend(f"{name.name}\t{p.name}\t{p.relative_to(MIDIA)}" for p in chunk)

    log.append("--- videos (nome, duracao, cor, caminho) ---")
    for i in range(0, len(movs), 12):
        chunk = movs[i:i + 12]
        name = OUT / f"videos_{i // 12 + 1:02d}.jpg"
        print(f"{name.name}: {len(chunk)} videos", flush=True)
        sheet_videos(chunk, name, log, errors)

    shutil.rmtree(TMP, ignore_errors=True)
    log.append("--- erros ---")
    log.extend(errors or ["nenhum"])
    (OUT / "_log.txt").write_text("\n".join(log) + "\n", encoding="utf-8")

    print(f"Fotos: {len(heics)} | Videos: {len(movs)} | Erros: {len(errors)}")
    for e in errors:
        print("  ", e)


if __name__ == "__main__":
    main()
