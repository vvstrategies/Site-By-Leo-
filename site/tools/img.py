"""Converte imagens exportadas do Figma para WebP (versão grande + -sm de 800px).
Uso: python3 -I tools/img.py <origem> <destino_sem_ext> <largura_max> [qualidade]"""
import sys
from PIL import Image
src, dst, maxw = sys.argv[1], sys.argv[2], int(sys.argv[3])
q = int(sys.argv[4]) if len(sys.argv) > 4 else 78
im = Image.open(src)
im = im.convert('RGBA') if im.mode in ('RGBA', 'LA', 'P') else im.convert('RGB')
if im.mode == 'RGBA' and im.split()[3].getextrema()[0] == 255:
    im = im.convert('RGB')
def save(img, w, path):
    if img.width > w:
        img = img.resize((w, round(img.height * w / img.width)), Image.LANCZOS)
    img.save(path, 'WEBP', quality=q, method=6)
    return img.size
print(dst, save(im, maxw, dst + '.webp'), end=' ')
if maxw > 900:
    print(save(im, 800, dst + '-sm.webp'), end='')
print()
