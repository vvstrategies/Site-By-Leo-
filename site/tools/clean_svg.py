"""Remove o 'fundo de página' que o export de nó do Figma inclui no SVG.
Uso: python3 -I tools/clean_svg.py <entrada.svg> <saida.svg>"""
import re, sys
s = open(sys.argv[1]).read()
s = re.sub(r'<rect width="[\d.]+" height="[\d.]+" fill="#1E1E1E"/>\s*', '', s, count=1)
s = re.sub(r'<path d="[^"]*" fill="#444444"/>\s*', '', s)
s = re.sub(r'<path d="[^"]*" fill="white" fill-opacity="0\.1"/>\s*', '', s)
s = re.sub(r'<rect width="(\d{3,}[\d.]*)" height="[\d.]+" transform="[^"]*" fill="[^"]*"/>\s*', '', s)
open(sys.argv[2], 'w').write(s)
